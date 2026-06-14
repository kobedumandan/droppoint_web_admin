import { db } from './firebase-client';
import {
    collection,
    onSnapshot,
    addDoc,
    serverTimestamp,
    updateDoc,
    doc,
} from 'firebase/firestore';

const root = document.getElementById('chats_root');
const stationId = root?.dataset?.stationId ?? '';

let activeUnsubscribe = null;
let activeChatId = null;

const threadPanel = document.getElementById('chats_thread_panel');
const emptyState = document.getElementById('chats_empty_state');
const messagesList = document.getElementById('chats_messages_list');
const sendForm = document.getElementById('chats_send_form');
const sendInput = document.getElementById('chats_send_input');
const threadName = document.getElementById('chats_thread_name');

function showPanel(panel) {
    [threadPanel, emptyState].forEach(el => {
        if (el) el.classList.toggle('chats__hidden', el !== panel);
    });
}

function openConversation(chatId, displayName) {
    if (activeUnsubscribe) {
        activeUnsubscribe();
        activeUnsubscribe = null;
    }
    activeChatId = chatId;

    document.querySelectorAll('[data-chat-id]').forEach(el => {
        el.classList.toggle('chats_conv_item--active', el.dataset.chatId === chatId);
    });

    if (threadName) threadName.textContent = displayName ?? 'Conversation';
    showPanel(threadPanel);

    if (!db) {
        if (messagesList) {
            messagesList.innerHTML = '<p class="chats_error">Firebase is not configured. Check VITE_FIREBASE_* environment variables.</p>';
        }
        return;
    }

    const messagesRef = collection(db, 'chats', chatId, 'messages');

    activeUnsubscribe = onSnapshot(messagesRef, (snapshot) => {
        if (!messagesList) return;

        const docs = [];
        snapshot.forEach(msgDoc => docs.push(msgDoc.data()));

        docs.sort((a, b) => resolveTimestampMillis(a) - resolveTimestampMillis(b));

        messagesList.innerHTML = '';
        buildBundles(docs).forEach(bundle => {
            messagesList.appendChild(renderBundle(bundle));
        });

        messagesList.scrollTop = messagesList.scrollHeight;
    }, (err) => {
        console.error('[DropPoint Chats] Snapshot error:', err);
        if (messagesList) {
            messagesList.innerHTML = '<p class="chats_error">Could not load messages. Check browser console for details.</p>';
        }
    });
}

function resolveTimestampMillis(data) {
    const raw = data.timestamp ?? data.createdAt ?? data.created_at ?? data.time ?? data.sentAt ?? data.sent_at ?? null;
    if (!raw) return 0;
    if (typeof raw.toMillis === 'function') return raw.toMillis();
    if (raw instanceof Date) return raw.getTime();
    if (typeof raw === 'number') return raw > 1e12 ? raw : raw * 1000;
    return 0;
}

function resolveDate(data) {
    const raw = data.timestamp ?? data.createdAt ?? data.created_at ?? data.time ?? data.sentAt ?? data.sent_at ?? null;
    if (!raw) return null;
    if (typeof raw.toDate === 'function') return raw.toDate();
    if (raw instanceof Date) return raw;
    if (typeof raw === 'number') return new Date(raw > 1e12 ? raw : raw * 1000);
    return null;
}

const TWO_MINUTES_MS = 2 * 60 * 1000;

function buildBundles(docs) {
    const bundles = [];
    let current = null;

    for (const data of docs) {
        const text = String(data.text ?? data.message ?? data.content ?? '').trim();
        if (!text) continue;

        const senderId = String(data.senderId ?? data.sender_id ?? '');
        const senderType = String(data.senderType ?? data.sender_type ?? '');
        const isAdmin = senderType === 'admin' || (stationId !== '' && senderId === stationId);
        const millis = resolveTimestampMillis(data);
        const ts = resolveDate(data);

        if (!current || current.isAdmin !== isAdmin || millis - current.lastMillis >= TWO_MINUTES_MS) {
            current = { isAdmin, messages: [], lastMillis: millis };
            bundles.push(current);
        }

        current.messages.push({ text, ts });
        current.lastMillis = millis;
    }

    return bundles;
}

function renderBundle(bundle) {
    const wrap = document.createElement('div');
    wrap.className = `chats_bundle ${bundle.isAdmin ? 'chats_bundle--admin' : 'chats_bundle--user'}`;

    bundle.messages.forEach(({ text }) => {
        const bubble = document.createElement('div');
        bubble.className = 'chats_message__bubble';
        bubble.textContent = text;
        wrap.appendChild(bubble);
    });

    const last = bundle.messages[bundle.messages.length - 1];
    const time = document.createElement('time');
    time.className = 'chats_message__time';
    if (last?.ts) {
        time.textContent = last.ts.toLocaleTimeString([], { hour: '2-digit', minute: '2-digit' });
        time.dateTime = last.ts.toISOString();
    }
    wrap.appendChild(time);

    return wrap;
}

document.querySelectorAll('[data-chat-id]').forEach(el => {
    el.addEventListener('click', () => {
        openConversation(el.dataset.chatId, el.dataset.chatName ?? 'Conversation');
    });
});

sendForm?.addEventListener('submit', async (e) => {
    e.preventDefault();
    if (!activeChatId || !db) return;

    const text = sendInput?.value?.trim() ?? '';
    if (!text) return;

    if (sendInput) {
        sendInput.value = '';
        sendInput.disabled = true;
    }

    try {
        await addDoc(collection(db, 'chats', activeChatId, 'messages'), {
            text,
            senderId: stationId,
            senderType: 'admin',
            timestamp: serverTimestamp(),
            read: false,
        });

        try {
            await updateDoc(doc(db, 'chats', activeChatId), {
                lastMessage: text,
                lastMessageAt: serverTimestamp(),
            });
        } catch {
            // non-critical
        }
    } catch (err) {
        console.error('[DropPoint Chats] Send failed:', err);
        if (sendInput) sendInput.value = text;
    } finally {
        if (sendInput) {
            sendInput.disabled = false;
            sendInput.focus();
        }
    }
});

showPanel(emptyState);
