<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>Gallon Management — {{ config('app.name', 'DropPoint') }}</title>

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=dm-sans:400,500,600,700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.8/css/jquery.dataTables.min.css">
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" integrity="sha256-p4NxAoJBhIIN+hmNHrzRCf9tD/miZyoHS5obTRR9BMY=" crossorigin="">
    <link rel="stylesheet" href="{{ asset('css/admin-dashboard.css') }}">
</head>
<body>
    <div class="dashboard_shell" id="dashboard_shell">
        <aside class="sidebar" id="sidebar" aria-label="Main navigation">
            <div class="sidebar__brand_row">
                <span class="sidebar__brand_text">DropPoint</span>
                <button type="button" class="sidebar_toggle icon_btn" id="sidebar_toggle" aria-controls="sidebar_nav" aria-expanded="true" title="Collapse sidebar">
                    <svg class="sidebar_toggle__icon sidebar_toggle__icon--when_expanded" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M15 18l-6-6 6-6"/></svg>
                    <svg class="sidebar_toggle__icon sidebar_toggle__icon--when_collapsed" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M9 18l6-6-6-6"/></svg>
                </button>
            </div>
            <nav class="sidebar__nav" id="sidebar_nav">
                <ul>
                    <li><a href="{{ route('admin.dashboard') }}" title="Dashboard" class="sidebar__nav_link @if (request()->routeIs('admin.dashboard')) sidebar__nav_link--active @endif" @if (request()->routeIs('admin.dashboard')) aria-current="page" @endif><div class="sidebar__nav_hit"><span class="sidebar__nav_icon" aria-hidden="true"><svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/><polyline points="9 22 9 12 15 12 15 22"/></svg></span><span class="sidebar__nav_text">Dashboard</span></div></a></li>
                    <li><a href="{{ route('admin.routing') }}" title="Routing" class="sidebar__nav_link @if (request()->routeIs('admin.routing')) sidebar__nav_link--active @endif" @if (request()->routeIs('admin.routing')) aria-current="page" @endif><div class="sidebar__nav_hit"><span class="sidebar__nav_icon" aria-hidden="true"><svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="6.5" cy="6.5" r="2.5"/><circle cx="17.5" cy="17.5" r="2.5"/><path d="M8.7 7.7 15.3 16.3"/><path d="M10 5h8a3 3 0 0 1 3 3v8"/></svg></span><span class="sidebar__nav_text">Routing</span></div></a></li>
                    <li><a href="{{ route('admin.orders') }}" title="Orders" class="sidebar__nav_link @if (request()->routeIs('admin.orders')) sidebar__nav_link--active @endif" @if (request()->routeIs('admin.orders')) aria-current="page" @endif><div class="sidebar__nav_hit"><span class="sidebar__nav_icon" aria-hidden="true"><svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M16 4h2a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2H6a2 2 0 0 1-2-2V6a2 2 0 0 1 2-2h2"/><rect x="8" y="2" width="8" height="4" rx="1" ry="1"/></svg></span><span class="sidebar__nav_text">Orders</span></div></a></li>
                    <li><a href="{{ route('admin.gallon-management') }}" title="Gallon Management" class="sidebar__nav_link @if (request()->routeIs('admin.gallon-management')) sidebar__nav_link--active @endif" @if (request()->routeIs('admin.gallon-management')) aria-current="page" @endif><div class="sidebar__nav_hit"><span class="sidebar__nav_icon" aria-hidden="true"><svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M7 3h10v6a5 5 0 0 1-10 0z"/><path d="M12 14v7"/><path d="M8 21h8"/></svg></span><span class="sidebar__nav_text">Gallon Management</span></div></a></li>
                    <li><a href="{{ route('admin.chats') }}" title="Chats" class="sidebar__nav_link @if (request()->routeIs('admin.chats')) sidebar__nav_link--active @endif" @if (request()->routeIs('admin.chats')) aria-current="page" @endif><div class="sidebar__nav_hit"><span class="sidebar__nav_icon" aria-hidden="true"><svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/></svg></span><span class="sidebar__nav_text">Chats</span></div></a></li>
                    <li><a href="{{ route('admin.registrations') }}" title="Registrations" class="sidebar__nav_link @if (request()->routeIs('admin.registrations')) sidebar__nav_link--active @endif" @if (request()->routeIs('admin.registrations')) aria-current="page" @endif><div class="sidebar__nav_hit"><span class="sidebar__nav_icon" aria-hidden="true"><svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><polyline points="16 11 18 13 22 9"/></svg></span><span class="sidebar__nav_text">Registrations</span></div></a></li>
                </ul>
            </nav>
            @include('partials.admin_sidebar_footer')
        </aside>

        <main class="main_content" id="main_content">
            <header class="main_content__header">
                <div class="main_content__header_row">
                    <h1 class="orders_nav_header_title">Gallon Management</h1>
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
                <div class="dashboard_placeholder gallon_page_pane">
                    <div class="orders_table_actions">
                        <h3 class="orders_table_actions__title">Unreturned Gallons</h3>
                        <div class="orders_table_actions__controls">
                            <div class="orders_table_filters" role="group" aria-label="Filter gallon records">
                                <label class="orders_table_filter" for="gallonFilterStatus">
                                    <span class="orders_table_filter__label">Status</span>
                                    <select id="gallonFilterStatus" class="orders_table_filter_select">
                                        <option value="">All</option>
                                        <option value="uncollected" selected>Uncollected</option>
                                        <option value="collected">Collected</option>
                                    </select>
                                </label>
                            </div>
                            <label class="sr_only" for="gallonTableSearch">Search gallon records</label>
                            <div class="orders_table_search_wrap">
                                <span class="orders_table_search_icon" aria-hidden="true">
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="11" cy="11" r="8"/><path d="m21 21-4.35-4.35"/></svg>
                                </span>
                                <input type="search" id="gallonTableSearch" class="orders_table_search_input" placeholder="Search records...">
                            </div>
                        </div>
                    </div>

                    <div class="orders_table_wrap">
                        <table id="gallonManagementTable" class="orders_table">
                            <thead>
                                <tr>
                                    <th>Name</th>
                                    <th>Contact Num</th>
                                    <th>Location</th>
                                    <th>Date Delivered</th>
                                    <th>Gallons Delivered</th>
                                    <th>Days Since Delivery</th>
                                    <th>Return Due</th>
                                    <th>Status</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($gallons as $row)
                                <tr data-gallon-status="{{ $row['is_collected'] ? 'collected' : 'uncollected' }}">
                                    <td>{{ $row['customer_name'] }}</td>
                                    <td>{{ $row['contact'] }}</td>
                                    <td>{{ $row['location'] }}</td>
                                    <td>{{ $row['delivered_at_display'] }}</td>
                                    <td>{{ $row['gallons_delivered'] }}</td>
                                    <td>{{ $row['days_since_delivery'] }}</td>
                                    <td><span class="order_status gallon_status--{{ $row['status'] }}">{{ ucfirst($row['status']) }}</span></td>
                                    <td>
                                        @if ($row['is_collected'])
                                            <span class="delivery_status delivery_status--delivered">Collected</span>
                                        @else
                                            <span class="delivery_status delivery_status--pending">Uncollected</span>
                                        @endif
                                    </td>
                                    <td>
                                        <div class="orders_action_group">
                                            <button class="orders_action_btn orders_action_btn--locate gallon_locate_btn"
                                                data-customer-name="{{ $row['customer_name'] }}"
                                                data-contact="{{ $row['contact'] }}"
                                                data-location="{{ $row['location'] }}"
                                                data-delivered-date="{{ $row['delivered_at_display'] }}"
                                                data-gallons="{{ $row['gallons_delivered'] }}"
                                                data-days="{{ $row['days_since_delivery'] }}"
                                                data-collected-at="{{ $row['gallon_collected_at_display'] ?? '' }}"
                                                data-lat="{{ $row['lat'] ?? '' }}"
                                                data-lng="{{ $row['lng'] ?? '' }}"
                                                aria-label="View location">
                                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/><circle cx="12" cy="10" r="3"/></svg>
                                            </button>
                                            <button class="orders_action_btn orders_action_btn--approve gallon_approve_btn"
                                                data-customer-name="{{ $row['customer_name'] }}"
                                                data-doc-id="{{ $row['doc_id'] }}"
                                                aria-label="Approve return">
                                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M20 6 9 17l-5-5"/></svg>
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="9" class="orders_table__empty">No unreturned gallon records found.</td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </main>
    </div>

    <div class="orders_modal_backdrop" id="gallonApproveModal" aria-hidden="true">
        <div class="orders_modal">
            <h3 class="orders_modal__title">Confirm Gallons Returned</h3>
            <p class="orders_modal__text">Mark gallons as returned for <span id="gallonApproveName"></span>?</p>
            <div class="orders_modal__actions">
                <button type="button" class="orders_modal_btn orders_modal_btn--secondary" data-close-modal>Cancel</button>
                <button type="button" class="orders_modal_btn orders_modal_btn--primary" id="gallonApproveConfirmBtn">Confirm</button>
            </div>
        </div>
    </div>

    <div class="orders_modal_backdrop" id="gallonLocationModal" aria-hidden="true">
        <div class="orders_modal orders_modal--lg">
            <div class="orders_modal__header">
                <h3 class="orders_modal__title">Customer Location</h3>
                <button type="button" class="orders_modal_close_btn" data-close-modal aria-label="Close">×</button>
            </div>
            <div class="orders_location_grid">
                <div id="gallonLocationMap" class="orders_location_map"></div>
                <div class="orders_location_details">
                    <h4 class="orders_location_details__title">Details</h4>
                    <p class="orders_location_detail_line"><span class="orders_location_detail_icon" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg></span><strong>Name:</strong> <span id="gallonLocCustomerName"></span></p>
                    <p class="orders_location_detail_line"><span class="orders_location_detail_icon" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.8 19.8 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6A19.8 19.8 0 0 1 2.11 4.18 2 2 0 0 1 4.1 2h3a2 2 0 0 1 2 1.72c.12.9.33 1.79.62 2.64a2 2 0 0 1-.45 2.11L8 9.99a16 16 0 0 0 6 6l1.52-1.27a2 2 0 0 1 2.11-.45c.85.29 1.74.5 2.64.62A2 2 0 0 1 22 16.92z"/></svg></span><strong>Contact:</strong> <span id="gallonLocCustomerContact"></span></p>
                    <p class="orders_location_detail_line"><span class="orders_location_detail_icon" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/><circle cx="12" cy="10" r="3"/></svg></span><strong>Location:</strong> <span id="gallonLocAddress"></span></p>
                    <p class="orders_location_detail_line"><span class="orders_location_detail_icon" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="4" width="18" height="18" rx="2" ry="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg></span><strong>Date Delivered:</strong> <span id="gallonLocDeliveredDate"></span></p>
                    <p class="orders_location_detail_line"><span class="orders_location_detail_icon" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M7 3h10v6a5 5 0 0 1-10 0z"/><path d="M12 14v7"/><path d="M8 21h8"/></svg></span><strong>Gallons Delivered:</strong> <span id="gallonLocGallons"></span></p>
                    <p class="orders_location_detail_line"><span class="orders_location_detail_icon" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg></span><strong>Days Since Delivery:</strong> <span id="gallonLocDays"></span></p>
                    <p class="orders_location_detail_line" id="gallonLocCollectedAtLine" style="display:none"><span class="orders_location_detail_icon" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20 6 9 17l-5-5"/></svg></span><strong>Gallon Collected At:</strong> <span id="gallonLocCollectedAt"></span></p>
                </div>
            </div>
        </div>
    </div>

    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.8/js/jquery.dataTables.min.js"></script>
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js" integrity="sha256-20nQCchB9co0qIjJZRGuk2/Z9VM+kNiyxNV1lvTlZBo=" crossorigin=""></script>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            var locationModal = document.getElementById('gallonLocationModal');
            var approveModal = document.getElementById('gallonApproveModal');
            var mapInstance = null;
            var locationMarker = null;
            var radiusCircle = null;
            var greenPinIcon = null;
            var pendingApproveDocId = null;
            var pendingApproveRow = null;
            var gallonTable = null;
            var activeStatusFilter = 'uncollected';

            var csrfToken = (document.querySelector('meta[name="csrf-token"]') || {}).content || '';

            if (window.jQuery && jQuery.fn.DataTable) {
                jQuery.fn.dataTable.ext.search.push(function (settings, data, dataIndex, rowData, counter) {
                    if (settings.nTable.id !== 'gallonManagementTable') return true;
                    if (activeStatusFilter === '') return true;
                    var tr = settings.aoData[dataIndex].nTr;
                    return tr && tr.getAttribute('data-gallon-status') === activeStatusFilter;
                });

                gallonTable = jQuery('#gallonManagementTable').DataTable({
                    pageLength: 8,
                    lengthChange: false,
                    dom: 'tip',
                    order: [],
                    autoWidth: false,
                    language: {
                        paginate: { previous: 'Prev', next: 'Next' }
                    }
                });

                var searchInput = document.getElementById('gallonTableSearch');
                if (searchInput) {
                    searchInput.addEventListener('input', function () {
                        gallonTable.search(searchInput.value).draw();
                    });
                }

                var filterSelect = document.getElementById('gallonFilterStatus');
                if (filterSelect) {
                    filterSelect.addEventListener('change', function () {
                        activeStatusFilter = filterSelect.value;
                        gallonTable.draw();
                    });
                }
            }

            function openModal(modalEl) {
                if (!modalEl) return;
                modalEl.setAttribute('aria-hidden', 'false');
                modalEl.classList.add('is-open');
            }

            function closeModal(modalEl) {
                if (!modalEl) return;
                modalEl.setAttribute('aria-hidden', 'true');
                modalEl.classList.remove('is-open');
            }

            function ensureMap() {
                if (mapInstance || typeof L === 'undefined') return;
                var hub = @json($adminStationHub ?? ['lat' => 14.5932, 'lng' => 120.9730]);
                mapInstance = L.map('gallonLocationMap', { zoomControl: true }).setView([hub.lat, hub.lng], 13);
                L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                    attribution: '&copy; OpenStreetMap contributors'
                }).addTo(mapInstance);
                greenPinIcon = L.divIcon({
                    className: 'gallon_map_pin',
                    html: '<span></span>',
                    iconSize: [16, 16],
                    iconAnchor: [8, 8]
                });
            }

            var confirmBtn = document.getElementById('gallonApproveConfirmBtn');
            if (confirmBtn) {
                confirmBtn.addEventListener('click', function () {
                    if (!pendingApproveDocId) return;
                    confirmBtn.disabled = true;
                    confirmBtn.textContent = 'Processing…';

                    fetch('{{ route("admin.gallon-management.mark-returned") }}', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': csrfToken,
                            'Accept': 'application/json',
                        },
                        body: JSON.stringify({ doc_id: pendingApproveDocId }),
                    })
                    .then(function (r) { return r.json(); })
                    .then(function (data) {
                        confirmBtn.disabled = false;
                        confirmBtn.textContent = 'Confirm';
                        if (data.ok) {
                            closeModal(approveModal);
                            if (gallonTable && pendingApproveRow) {
                                gallonTable.row(pendingApproveRow).remove().draw();
                            }
                            pendingApproveDocId = null;
                            pendingApproveRow = null;
                        } else {
                            alert(data.message || 'Could not mark as returned.');
                        }
                    })
                    .catch(function () {
                        confirmBtn.disabled = false;
                        confirmBtn.textContent = 'Confirm';
                        alert('Network error. Please try again.');
                    });
                });
            }

            document.addEventListener('click', function (event) {
                var target = event.target;
                var locateBtn = target.closest('.gallon_locate_btn');
                var approveBtn = target.closest('.gallon_approve_btn');
                var closeBtn = target.closest('[data-close-modal]');

                if (locateBtn) {
                    var name = locateBtn.getAttribute('data-customer-name') || '';
                    var contact = locateBtn.getAttribute('data-contact') || '';
                    var location = locateBtn.getAttribute('data-location') || '';
                    var deliveredDate = locateBtn.getAttribute('data-delivered-date') || '';
                    var gallons = locateBtn.getAttribute('data-gallons') || '';
                    var days = locateBtn.getAttribute('data-days') || '';
                    var collectedAt = locateBtn.getAttribute('data-collected-at') || '';
                    var lat = parseFloat(locateBtn.getAttribute('data-lat'));
                    var lng = parseFloat(locateBtn.getAttribute('data-lng'));

                    document.getElementById('gallonLocCustomerName').textContent = name;
                    document.getElementById('gallonLocCustomerContact').textContent = contact;
                    document.getElementById('gallonLocAddress').textContent = location;
                    document.getElementById('gallonLocDeliveredDate').textContent = deliveredDate;
                    document.getElementById('gallonLocGallons').textContent = gallons;
                    document.getElementById('gallonLocDays').textContent = days;

                    var collectedAtLine = document.getElementById('gallonLocCollectedAtLine');
                    if (collectedAt) {
                        document.getElementById('gallonLocCollectedAt').textContent = collectedAt;
                        collectedAtLine.style.display = '';
                    } else {
                        collectedAtLine.style.display = 'none';
                    }

                    openModal(locationModal);

                    setTimeout(function () {
                        ensureMap();
                        if (!mapInstance || Number.isNaN(lat) || Number.isNaN(lng)) return;

                        mapInstance.invalidateSize();

                        if (locationMarker) mapInstance.removeLayer(locationMarker);
                        if (radiusCircle) mapInstance.removeLayer(radiusCircle);

                        locationMarker = L.marker([lat, lng], { icon: greenPinIcon }).addTo(mapInstance);
                        radiusCircle = L.circle([lat, lng], {
                            radius: 120,
                            color: '#16a34a',
                            fillColor: '#16a34a',
                            fillOpacity: 0.18,
                            weight: 2
                        }).addTo(mapInstance);

                        mapInstance.setView([lat, lng], 16, { animate: true, duration: 0.4 });
                    }, 30);
                    return;
                }

                if (approveBtn) {
                    document.getElementById('gallonApproveName').textContent = approveBtn.getAttribute('data-customer-name') || 'this customer';
                    pendingApproveDocId = approveBtn.getAttribute('data-doc-id') || null;
                    pendingApproveRow = approveBtn.closest('tr');
                    openModal(approveModal);
                    return;
                }

                if (closeBtn) {
                    var parentModal = closeBtn.closest('.orders_modal_backdrop');
                    closeModal(parentModal);
                    return;
                }

                if (target.classList.contains('orders_modal_backdrop')) {
                    closeModal(target);
                }
            });
        });
    </script>
    @include('partials.firebase-vite')
    <script src="{{ asset('js/admin-dashboard.js') }}" defer></script>
</body>
</html>
