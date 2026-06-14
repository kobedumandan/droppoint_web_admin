<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>Admin Chats — {{ config('app.name', 'DropPoint') }}</title>

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=dm-sans:400,500,600,700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/admin-dashboard.css') }}">
</head>
<body>
    <div class="dashboard_shell" id="dashboard_shell">
        <aside class="sidebar" id="sidebar" aria-label="Main navigation">
            <div class="sidebar__brand_row">
                <span class="sidebar__brand_text">DropPoint</span>
                <button
                    type="button"
                    class="sidebar_toggle icon_btn"
                    id="sidebar_toggle"
                    aria-controls="sidebar_nav"
                    aria-expanded="true"
                    title="Collapse sidebar"
                >
                    <svg class="sidebar_toggle__icon sidebar_toggle__icon--when_expanded" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M15 18l-6-6 6-6"/></svg>
                    <svg class="sidebar_toggle__icon sidebar_toggle__icon--when_collapsed" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M9 18l6-6-6-6"/></svg>
                </button>
            </div>
            <nav class="sidebar__nav" id="sidebar_nav">
                <ul>
                    <li>
                        <a href="{{ route('admin.dashboard') }}" title="Dashboard" class="sidebar__nav_link @if (request()->routeIs('admin.dashboard')) sidebar__nav_link--active @endif" @if (request()->routeIs('admin.dashboard')) aria-current="page" @endif>
                            <div class="sidebar__nav_hit">
                                <span class="sidebar__nav_icon" aria-hidden="true"><svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/><polyline points="9 22 9 12 15 12 15 22"/></svg></span>
                                <span class="sidebar__nav_text">Dashboard</span>
                            </div>
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('admin.routing') }}" title="Routing" class="sidebar__nav_link @if (request()->routeIs('admin.routing')) sidebar__nav_link--active @endif" @if (request()->routeIs('admin.routing')) aria-current="page" @endif>
                            <div class="sidebar__nav_hit">
                                <span class="sidebar__nav_icon" aria-hidden="true"><svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="6.5" cy="6.5" r="2.5"/><circle cx="17.5" cy="17.5" r="2.5"/><path d="M8.7 7.7 15.3 16.3"/><path d="M10 5h8a3 3 0 0 1 3 3v8"/></svg></span>
                                <span class="sidebar__nav_text">Routing</span>
                            </div>
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('admin.orders') }}" title="Orders" class="sidebar__nav_link @if (request()->routeIs('admin.orders')) sidebar__nav_link--active @endif" @if (request()->routeIs('admin.orders')) aria-current="page" @endif>
                            <div class="sidebar__nav_hit">
                                <span class="sidebar__nav_icon" aria-hidden="true"><svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M16 4h2a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2H6a2 2 0 0 1-2-2V6a2 2 0 0 1 2-2h2"/><rect x="8" y="2" width="8" height="4" rx="1" ry="1"/></svg></span>
                                <span class="sidebar__nav_text">Orders</span>
                            </div>
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('admin.gallon-management') }}" title="Gallon Management" class="sidebar__nav_link @if (request()->routeIs('admin.gallon-management')) sidebar__nav_link--active @endif" @if (request()->routeIs('admin.gallon-management')) aria-current="page" @endif>
                            <div class="sidebar__nav_hit">
                                <span class="sidebar__nav_icon" aria-hidden="true"><svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M7 3h10v6a5 5 0 0 1-10 0z"/><path d="M12 14v7"/><path d="M8 21h8"/></svg></span>
                                <span class="sidebar__nav_text">Gallon Management</span>
                            </div>
                        </a>
                    </li>
                    <li>
                        <a
                            href="{{ route('admin.chats') }}"
                            title="Chats"
                            class="sidebar__nav_link @if (request()->routeIs('admin.chats')) sidebar__nav_link--active @endif"
                            @if (request()->routeIs('admin.chats')) aria-current="page" @endif
                        >
                            <div class="sidebar__nav_hit">
                                <span class="sidebar__nav_icon" aria-hidden="true">
                                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/></svg>
                                </span>
                                <span class="sidebar__nav_text">Chats</span>
                            </div>
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('admin.registrations') }}" title="Registrations" class="sidebar__nav_link @if (request()->routeIs('admin.registrations')) sidebar__nav_link--active @endif" @if (request()->routeIs('admin.registrations')) aria-current="page" @endif>
                            <div class="sidebar__nav_hit">
                                <span class="sidebar__nav_icon" aria-hidden="true"><svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><polyline points="16 11 18 13 22 9"/></svg></span>
                                <span class="sidebar__nav_text">Registrations</span>
                            </div>
                        </a>
                    </li>
                </ul>
            </nav>
            @include('partials.admin_sidebar_footer')
        </aside>

        <main class="main_content" id="main_content">
            <header class="main_content__header">
                <div class="main_content__header_row">
                    <h1 class="orders_nav_header_title">Chats</h1>
                    <div class="main_content__header_meta">
                        <time class="main_content__date" datetime="{{ now()->toIso8601String() }}">{{ now()->format('l, F j, Y') }}</time>
                        <div class="main_content__toolbar" role="toolbar" aria-label="Quick actions">
                            <button type="button" class="icon_btn" aria-label="Notifications"><svg class="icon_btn__svg" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M18 8A6 6 0 0 0 6 8c0 7-3 9-3 9h18s-3-2-3-9"/><path d="M13.73 21a2 2 0 0 1-3.46 0"/></svg></button>
                            <button type="button" class="icon_btn" aria-label="Settings"><svg class="icon_btn__svg" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M9.594 3.94c.09-.542.56-.94 1.11-.94h2.593c.55 0 1.02.398 1.11.94l.213 1.281c.063.374.313.686.645.87.074.04.147.083.22.127.324.196.72.257 1.075.124l1.217-.456a1.125 1.125 0 011.37.49l1.296 2.247a1.125 1.125 0 01-.26 1.431l-1.003.827c-.293.24-.438.613-.431.992a6.759 6.759 0 010 .255c-.007.378.138.75.43.99l1.005.828c.424.35.534.954.26 1.43l-1.298 2.247a1.125 1.125 0 01-1.369.491l-1.217-.456c-.355-.133-.75-.072-1.076.124a6.57 6.57 0 01-.22.128c-.331.183-.581.495-.644.869l-.213 1.28c-.09.543-.56.941-1.11.941h-2.594c-.55 0-1.02-.398-1.11-.94l-.213-1.281c-.062-.374-.312-.686-.644-.87a6.52 6.52 0 01-.22-.127c-.325-.196-.72-.257-1.076-.124l-1.217.456a1.125 1.125 0 01-1.369-.49l-1.297-2.247a1.125 1.125 0 01.26-1.431l1.004-.827c.292-.24.437-.613.43-.992a6.932 6.932 0 010-.255c.007-.378-.138-.75-.43-.99l-1.004-.828a1.125 1.125 0 01-.26-1.43l1.297-2.247a1.125 1.125 0 011.37-.491l1.216.456c.356.133.751.072 1.076-.124.072-.044.146-.087.22-.128.332-.183.582-.495.644-.869l.214-1.281z"/><path d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/></svg></button>
                            @include('partials.admin_toolbar_account')
                        </div>
                    </div>
                </div>
            </header>

            <div class="main_content__body">
                <div
                    class="dashboard_placeholder chats_page_pane"
                    id="chats_root"
                    data-station-id="{{ session('admin_station_id', '') }}"
                >
                    {{-- Left: conversation list --}}
                    <div class="chats_list_panel">
                        <div class="chats_list_header">
                            <h2 class="chats_list_title">Conversations</h2>
                        </div>

                        <div class="chats_conv_list" id="chats_conv_list" role="list">
                            @forelse ($conversations as $conv)
                                <button
                                    type="button"
                                    class="chats_conv_item"
                                    role="listitem"
                                    data-chat-id="{{ $conv['id'] }}"
                                    data-chat-name="{{ $conv['user_name'] }}"
                                    aria-label="Open conversation with {{ $conv['user_name'] }}"
                                >
                                    <div class="chats_conv_avatar" aria-hidden="true">
                                        @if ($conv['user_photo'])
                                            <img src="{{ $conv['user_photo'] }}" alt="" loading="lazy">
                                        @else
                                            {{ mb_strtoupper(mb_substr($conv['user_name'], 0, 1)) }}
                                        @endif
                                    </div>
                                    <div class="chats_conv_info">
                                        <span class="chats_conv_name">{{ $conv['user_name'] }}</span>
                                        @if ($conv['last_message'])
                                            <span class="chats_conv_last_msg">{{ $conv['last_message'] }}</span>
                                        @else
                                            <span class="chats_conv_last_msg">No messages yet</span>
                                        @endif
                                    </div>
                                    @if ($conv['last_message_at'])
                                        <time class="chats_conv_time">{{ $conv['last_message_at'] }}</time>
                                    @endif
                                </button>
                            @empty
                                <p class="chats_conv_empty">No conversations found.</p>
                            @endforelse
                        </div>
                    </div>

                    {{-- Right: empty state (shown by default via JS) --}}
                    <div class="chats_empty_state" id="chats_empty_state" aria-label="No conversation selected">
                        <svg class="chats_empty_state__icon" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/></svg>
                        <p class="chats_empty_state__text">Select a conversation</p>
                    </div>

                    {{-- Right: thread panel (hidden until conversation selected) --}}
                    <div class="chats_thread_panel chats__hidden" id="chats_thread_panel">
                        <div class="chats_thread_header">
                            <!-- <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg> -->
                            <h2 class="chats_thread_name" id="chats_thread_name">Conversation</h2>
                        </div>

                        <div class="chats_messages_list" id="chats_messages_list" aria-live="polite" aria-label="Messages"></div>

                        <form class="chats_send_bar" id="chats_send_form" autocomplete="off">
                            @csrf
                            <label class="sr_only" for="chats_send_input">Message</label>
                            <input
                                type="text"
                                id="chats_send_input"
                                class="chats_send_input"
                                placeholder="Type a message…"
                                maxlength="2000"
                                required
                            >
                            <button type="submit" class="chats_send_btn" aria-label="Send message">
                                <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M22 2 11 13"/><path d="M22 2 15 22 11 13 2 9l20-7z"/></svg>
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </main>
    </div>

    @include('partials.firebase-vite')
    @vite(['resources/js/admin-chats.js'])

    <script>
        // Sidebar toggle (same logic as other pages)
        (function () {
            const shell = document.getElementById('dashboard_shell');
            const toggle = document.getElementById('sidebar_toggle');
            const COLLAPSED_CLASS = 'dashboard_shell--sidebar_collapsed';
            const STORAGE_KEY = 'dp_sidebar_collapsed';

            if (!shell || !toggle) return;

            if (localStorage.getItem(STORAGE_KEY) === '1') {
                shell.classList.add(COLLAPSED_CLASS);
                toggle.setAttribute('aria-expanded', 'false');
            }

            toggle.addEventListener('click', function () {
                const isCollapsed = shell.classList.toggle(COLLAPSED_CLASS);
                toggle.setAttribute('aria-expanded', isCollapsed ? 'false' : 'true');
                localStorage.setItem(STORAGE_KEY, isCollapsed ? '1' : '0');
            });
        })();
    </script>
</body>
</html>
