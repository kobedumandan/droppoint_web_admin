<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>Registrations — {{ config('app.name', 'DropPoint') }}</title>

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=dm-sans:400,500,600,700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.8/css/jquery.dataTables.min.css">
    <link rel="stylesheet" href="{{ asset('css/admin-dashboard.css') }}">
</head>

<body>
    <div class="dashboard_shell" id="dashboard_shell">
        <aside class="sidebar" id="sidebar" aria-label="Main navigation">
            <div class="sidebar__brand_row">
                <span class="sidebar__brand_text">DropPoint</span>
                <button type="button" class="sidebar_toggle icon_btn" id="sidebar_toggle" aria-controls="sidebar_nav" aria-expanded="true" title="Collapse sidebar">
                    <svg class="sidebar_toggle__icon sidebar_toggle__icon--when_expanded" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M15 18l-6-6 6-6" />
                    </svg>
                    <svg class="sidebar_toggle__icon sidebar_toggle__icon--when_collapsed" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M9 18l6-6-6-6" />
                    </svg>
                </button>
            </div>
            <nav class="sidebar__nav" id="sidebar_nav">
                <ul>
                    <li><a href="{{ route('admin.dashboard') }}" title="Dashboard" class="sidebar__nav_link @if (request()->routeIs('admin.dashboard')) sidebar__nav_link--active @endif" @if (request()->routeIs('admin.dashboard')) aria-current="page" @endif><div class="sidebar__nav_hit"><span class="sidebar__nav_icon" aria-hidden="true"><svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                        <path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z" />
                                        <polyline points="9 22 9 12 15 12 15 22" />
                                    </svg></span><span class="sidebar__nav_text">Dashboard</span></div></a></li>
                    <li><a href="{{ route('admin.routing') }}" title="Routing" class="sidebar__nav_link @if (request()->routeIs('admin.routing')) sidebar__nav_link--active @endif" @if (request()->routeIs('admin.routing')) aria-current="page" @endif><div class="sidebar__nav_hit"><span class="sidebar__nav_icon" aria-hidden="true"><svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                        <circle cx="6.5" cy="6.5" r="2.5" />
                                        <circle cx="17.5" cy="17.5" r="2.5" />
                                        <path d="M8.7 7.7 15.3 16.3" />
                                        <path d="M10 5h8a3 3 0 0 1 3 3v8" />
                                    </svg></span><span class="sidebar__nav_text">Routing</span></div></a></li>
                    <li><a href="{{ route('admin.orders') }}" title="Orders" class="sidebar__nav_link @if (request()->routeIs('admin.orders')) sidebar__nav_link--active @endif" @if (request()->routeIs('admin.orders')) aria-current="page" @endif><div class="sidebar__nav_hit"><span class="sidebar__nav_icon" aria-hidden="true"><svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                        <path d="M16 4h2a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2H6a2 2 0 0 1-2-2V6a2 2 0 0 1 2-2h2" />
                                        <rect x="8" y="2" width="8" height="4" rx="1" ry="1" />
                                    </svg></span><span class="sidebar__nav_text">Orders</span></div></a></li>
                    <li><a href="{{ route('admin.gallon-management') }}" title="Gallon Management" class="sidebar__nav_link @if (request()->routeIs('admin.gallon-management')) sidebar__nav_link--active @endif" @if (request()->routeIs('admin.gallon-management')) aria-current="page" @endif><div class="sidebar__nav_hit"><span class="sidebar__nav_icon" aria-hidden="true"><svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                        <path d="M7 3h10v6a5 5 0 0 1-10 0z" />
                                        <path d="M12 14v7" />
                                        <path d="M8 21h8" />
                                    </svg></span><span class="sidebar__nav_text">Gallon Management</span></div></a></li>
                    <li><a href="{{ route('admin.chats') }}" title="Chats" class="sidebar__nav_link @if (request()->routeIs('admin.chats')) sidebar__nav_link--active @endif" @if (request()->routeIs('admin.chats')) aria-current="page" @endif><div class="sidebar__nav_hit"><span class="sidebar__nav_icon" aria-hidden="true"><svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                        <path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z" />
                                    </svg></span><span class="sidebar__nav_text">Chats</span></div></a></li>
                    <li><a href="{{ route('admin.registrations') }}" title="Registrations" class="sidebar__nav_link @if (request()->routeIs('admin.registrations')) sidebar__nav_link--active @endif" @if (request()->routeIs('admin.registrations')) aria-current="page" @endif><div class="sidebar__nav_hit"><span class="sidebar__nav_icon" aria-hidden="true"><svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                        <path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2" />
                                        <circle cx="9" cy="7" r="4" />
                                        <polyline points="16 11 18 13 22 9" />
                                    </svg></span><span class="sidebar__nav_text">Registrations</span></div></a></li>
                </ul>
            </nav>
            @include('partials.admin_sidebar_footer')
        </aside>

        <main class="main_content" id="main_content">
            <header class="main_content__header">
                <div class="main_content__header_row">
                    <h1 class="orders_nav_header_title">Registrations</h1>
                    <div class="main_content__header_meta">
                        <time class="main_content__date" datetime="{{ now()->toIso8601String() }}">{{ now()->format('l, F j, Y') }}</time>
                        <div class="main_content__toolbar" role="toolbar" aria-label="Quick actions">
                            <button type="button" class="icon_btn" aria-label="Notifications"><svg class="icon_btn__svg" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <path d="M18 8A6 6 0 0 0 6 8c0 7-3 9-3 9h18s-3-2-3-9" />
                                    <path d="M13.73 21a2 2 0 0 1-3.46 0" />
                                </svg></button>
                            <button type="button" class="icon_btn" aria-label="Settings"><svg class="icon_btn__svg" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <path d="M9.594 3.94c.09-.542.56-.94 1.11-.94h2.593c.55 0 1.02.398 1.11.94l.213 1.281c.063.374.313.686.645.87.074.04.147.083.22.127.324.196.72.257 1.075.124l1.217-.456a1.125 1.125 0 011.37.49l1.296 2.247a1.125 1.125 0 01-.26 1.431l-1.003.827c-.293.24-.438.613-.431.992a6.759 6.759 0 010 .255c-.007.378.138.75.43.99l1.005.828c.424.35.534.954.26 1.43l-1.298 2.247a1.125 1.125 0 01-1.369.491l-1.217-.456c-.355-.133-.75-.072-1.076.124a6.57 6.57 0 01-.22.128c-.331.183-.581.495-.644.869l-.213 1.28c-.09.543-.56.941-1.11.941h-2.594c-.55 0-1.02-.398-1.11-.94l-.213-1.281c-.062-.374-.312-.686-.644-.87a6.52 6.52 0 01-.22-.127c-.325-.196-.72-.257-1.076-.124l-1.217.456a1.125 1.125 0 01-1.369-.49l-1.297-2.247a1.125 1.125 0 01.26-1.431l1.004-.827c.292-.24.437-.613.43-.992a6.932 6.932 0 010-.255c.007-.378-.138-.75-.43-.99l-1.004-.828a1.125 1.125 0 01-.26-1.43l1.297-2.247a1.125 1.125 0 011.37-.491l1.216.456c.356.133.751.072 1.076-.124.072-.044.146-.087.22-.128.332-.183.582-.495.644-.869l.214-1.281z" />
                                    <path d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                </svg></button>
                            @include('partials.admin_toolbar_account')
                        </div>
                    </div>
                </div>
            </header>

            <div class="main_content__body">
                <div class="dashboard_placeholder orders_page_pane">

                    <hr class="orders_section_divider">

                    <div class="orders_table_actions">
                        <h3 class="orders_table_actions__title">Rider Registration Requests</h3>
                        <div class="orders_table_actions__controls">
                            <label class="sr_only" for="regsTableSearch">Search registrations</label>
                            <div class="orders_table_search_wrap">
                                <span class="orders_table_search_icon" aria-hidden="true">
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                        <circle cx="11" cy="11" r="8" />
                                        <path d="m21 21-4.35-4.35" />
                                    </svg>
                                </span>
                                <input type="search" id="regsTableSearch" class="orders_table_search_input" placeholder="Search registrations...">
                            </div>
                            <div class="orders_table_filters" role="group" aria-label="Filter registrations">
                                <label class="orders_table_filter" for="regsFilterStatus">
                                    <span class="orders_table_filter__label">Status</span>
                                    <select id="regsFilterStatus" class="orders_table_filter_select">
                                        <option value="">All</option>
                                        <option value="pending">Pending</option>
                                        <option value="approved">Approved</option>
                                    </select>
                                </label>
                            </div>
                        </div>
                    </div>

                    <div class="orders_table_wrap">
                        <table id="regsDataTable" class="orders_table">
                            <thead>
                                <tr>
                                    <th>Name</th>
                                    <th>Email</th>
                                    <th>Station Name</th>
                                    <th>Station Address</th>
                                    <th>Status</th>
                                    <th>Date Requested</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($registrations as $reg)
                                @php
                                $isApproved = $reg['status'] === 'approved';
                                @endphp
                                <tr data-status="{{ $reg['status_badge'] }}">
                                    <td>{{ $reg['full_name'] }}</td>
                                    <td>{{ $reg['email'] }}</td>
                                    <td>{{ $reg['station_name'] }}</td>
                                    <td>{{ $reg['station_address'] }}</td>
                                    <td>
                                        <span class="delivery_status delivery_status--{{ $isApproved ? 'delivered' : 'pending' }}">
                                            {{ $reg['status_label'] }}
                                        </span>
                                    </td>
                                    <td>{{ $reg['created_at_display'] }}</td>
                                    <td>
                                        <div class="orders_action_group">
                                            @if (!$isApproved)
                                                <button type="button" class="orders_action_btn orders_action_btn--approve regs_approve_btn" data-doc-id="{{ $reg['doc_id'] }}" data-rider-name="{{ $reg['full_name'] }}" aria-label="Approve registration" title="Approve">
                                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                                        <path d="M20 6 9 17l-5-5" />
                                                    </svg>
                                                </button>
                                            @endif
                                            <button type="button" class="orders_action_btn orders_action_btn--remove regs_remove_btn" data-doc-id="{{ $reg['doc_id'] }}" data-rider-name="{{ $reg['full_name'] }}" aria-label="Remove registration request" title="Remove">
                                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                                    <path d="M3 6h18" />
                                                    <path d="M8 6V4h8v2" />
                                                    <path d="M19 6l-1 14H6L5 6" />
                                                    <path d="M10 11v6" />
                                                    <path d="M14 11v6" />
                                                </svg>
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                                @empty
                                <tr class="regs_table_skip_filter">
                                    <td colspan="7" class="orders_table_empty_cell">No registration requests for this station yet.</td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </main>
    </div>

    <div class="orders_modal_backdrop" id="regsApproveModal" aria-hidden="true">
        <div class="orders_modal">
            <h3 class="orders_modal__title">Approve Registration</h3>
            <p class="orders_modal__text">Approve registration request for <strong id="regsApproveModalName"></strong>? This will affiliate the rider with your station.</p>
            <div class="orders_modal__actions">
                <button type="button" class="orders_modal_btn orders_modal_btn--secondary" data-close-modal>Cancel</button>
                <button type="button" class="orders_modal_btn orders_modal_btn--primary" id="regsApproveConfirmBtn">Approve</button>
            </div>
        </div>
    </div>

    <div class="orders_modal_backdrop" id="regsRemoveModal" aria-hidden="true">
        <div class="orders_modal">
            <h3 class="orders_modal__title">Remove Request</h3>
            <p class="orders_modal__text">Remove the registration request for <strong id="regsRemoveModalName"></strong>? This action cannot be undone.</p>
            <div class="orders_modal__actions">
                <button type="button" class="orders_modal_btn orders_modal_btn--secondary" data-close-modal>Cancel</button>
                <button type="button" class="orders_modal_btn orders_modal_btn--primary" id="regsRemoveConfirmBtn" style="background:#dc2626;border-color:#dc2626;">Remove</button>
            </div>
        </div>
    </div>

    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.8/js/jquery.dataTables.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            var approveUrl = @json(route('admin.registrations.approve'));
            var removeUrl = @json(route('admin.registrations.remove'));
            var csrfToken = document.querySelector('meta[name="csrf-token"]');
            csrfToken = csrfToken ? csrfToken.getAttribute('content') : '';

            var approveModal = document.getElementById('regsApproveModal');
            var removeModal = document.getElementById('regsRemoveModal');
            var approveConfirmBtn = document.getElementById('regsApproveConfirmBtn');
            var removeConfirmBtn = document.getElementById('regsRemoveConfirmBtn');

            if (window.jQuery && jQuery.fn.DataTable) {
                var filterStatus = '';

                jQuery.fn.dataTable.ext.search.push(function(settings, data, dataIndex) {
                    if (settings.nTable.id !== 'regsDataTable') {
                        return true;
                    }
                    var api = new jQuery.fn.dataTable.Api(settings);
                    var node = api.row(dataIndex).node();
                    if (!node) {
                        return true;
                    }
                    var $row = jQuery(node);
                    if ($row.hasClass('regs_table_skip_filter')) {
                        return true;
                    }
                    var status = $row.attr('data-status') || '';
                    if (filterStatus && status !== filterStatus) {
                        return false;
                    }
                    return true;
                });

                var regsTable = jQuery('#regsDataTable').DataTable({
                    pageLength: 8,
                    lengthChange: false,
                    dom: 'tip',
                    order: [],
                    autoWidth: false,
                    language: {
                        paginate: {
                            previous: 'Prev',
                            next: 'Next'
                        }
                    }
                });

                var searchInput = document.getElementById('regsTableSearch');
                if (searchInput) {
                    searchInput.addEventListener('input', function() {
                        regsTable.search(searchInput.value).draw();
                    });
                }

                var statusSel = document.getElementById('regsFilterStatus');
                if (statusSel) {
                    statusSel.addEventListener('change', function() {
                        filterStatus = statusSel.value || '';
                        regsTable.draw();
                    });
                }
            }

            function openModal(modalEl) {
                modalEl.setAttribute('aria-hidden', 'false');
                modalEl.classList.add('is-open');
            }

            function closeModal(modalEl) {
                modalEl.setAttribute('aria-hidden', 'true');
                modalEl.classList.remove('is-open');
            }

            document.addEventListener('click', function(event) {
                var target = event.target;
                var approveBtn = target.closest('.regs_approve_btn');
                var removeBtn = target.closest('.regs_remove_btn');
                var closeBtn = target.closest('[data-close-modal]');

                if (approveBtn) {
                    var docId = approveBtn.getAttribute('data-doc-id') || '';
                    var riderName = approveBtn.getAttribute('data-rider-name') || 'this rider';
                    var nameEl = document.getElementById('regsApproveModalName');
                    if (nameEl) nameEl.textContent = riderName;
                    if (approveModal) approveModal.dataset.pendingDocId = docId;
                    openModal(approveModal);
                    return;
                }

                if (removeBtn) {
                    var docId = removeBtn.getAttribute('data-doc-id') || '';
                    var riderName = removeBtn.getAttribute('data-rider-name') || 'this rider';
                    var nameEl = document.getElementById('regsRemoveModalName');
                    if (nameEl) nameEl.textContent = riderName;
                    if (removeModal) removeModal.dataset.pendingDocId = docId;
                    openModal(removeModal);
                    return;
                }

                if (closeBtn) {
                    var parentModal = closeBtn.closest('.orders_modal_backdrop');
                    if (parentModal) closeModal(parentModal);
                    return;
                }

                if (target.classList.contains('orders_modal_backdrop')) {
                    closeModal(target);
                }
            });

            function postAction(url, docId, btn, onSuccess) {
                btn.disabled = true;
                fetch(url, {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'Accept': 'application/json',
                            'X-CSRF-TOKEN': csrfToken,
                            'X-Requested-With': 'XMLHttpRequest'
                        },
                        credentials: 'same-origin',
                        body: JSON.stringify({ doc_id: docId })
                    })
                    .then(function(res) {
                        if (!res.ok) {
                            return res.json().then(function(data) {
                                throw new Error(data.message || 'Request failed');
                            });
                        }
                        return res.json();
                    })
                    .then(function() {
                        onSuccess();
                    })
                    .catch(function(err) {
                        btn.disabled = false;
                        alert(err.message || 'Something went wrong. Please try again.');
                    });
            }

            if (approveConfirmBtn && approveModal) {
                approveConfirmBtn.addEventListener('click', function() {
                    var docId = approveModal.dataset.pendingDocId || '';
                    if (!docId || !csrfToken) return;
                    postAction(approveUrl, docId, approveConfirmBtn, function() {
                        window.location.reload();
                    });
                });
            }

            if (removeConfirmBtn && removeModal) {
                removeConfirmBtn.addEventListener('click', function() {
                    var docId = removeModal.dataset.pendingDocId || '';
                    if (!docId || !csrfToken) return;
                    postAction(removeUrl, docId, removeConfirmBtn, function() {
                        window.location.reload();
                    });
                });
            }
        });
    </script>
    @include('partials.firebase-vite')
    <script src="{{ asset('js/admin-dashboard.js') }}" defer></script>
</body>

</html>
