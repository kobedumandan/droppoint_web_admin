<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>Admin Orders — {{ config('app.name', 'DropPoint') }}</title>

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=dm-sans:400,500,600,700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.8/css/jquery.dataTables.min.css">
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" integrity="sha256-p4NxAoJBhIIN+hmNHrzRCf9tD/miZyoHS5obTRR9BMY=" crossorigin="">
    <link rel="stylesheet" href="https://unpkg.com/leaflet-routing-machine@latest/dist/leaflet-routing-machine.css">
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
                    <h1 class="orders_nav_header_title">Orders</h1>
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

                    <section class="orders_kpi_grid" aria-label="Daily orders summary">
                        <article class="orders_kpi_card orders_kpi_card--total">
                            <p class="orders_kpi_card__label">Total Request Orders for Today</p>
                            <p class="orders_kpi_card__value">{{ $orders_kpi_total }}</p>
                            <hr class="orders_kpi_card__divider">
                            <p class="orders_kpi_card__trend"><span class="orders_kpi_card__trend_value">Live</span> from Firestore</p>
                        </article>
                        <article class="orders_kpi_card orders_kpi_card--pending">
                            <p class="orders_kpi_card__label">Pending Transit Requests</p>
                            <p class="orders_kpi_card__value">{{ $orders_kpi_pending }}</p>
                            <hr class="orders_kpi_card__divider">
                            <p class="orders_kpi_card__trend">Unpaid orders</p>
                        </article>
                        <article class="orders_kpi_card orders_kpi_card--confirmed">
                            <p class="orders_kpi_card__label">Confirmed Gallon Orders Today</p>
                            <p class="orders_kpi_card__value">{{ $orders_kpi_confirmed }}</p>
                            <hr class="orders_kpi_card__divider">
                            <p class="orders_kpi_card__trend">Paid orders</p>
                        </article>
                    </section>

                    <hr class="orders_section_divider">

                    <div class="orders_table_actions">
                        <h3 class="orders_table_actions__title">Delivery Request Orders</h3>
                        <div class="orders_table_actions__controls">
                            <label class="sr_only" for="ordersTableSearch">Search orders</label>
                            <div class="orders_table_search_wrap">
                                <span class="orders_table_search_icon" aria-hidden="true">
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                        <circle cx="11" cy="11" r="8" />
                                        <path d="m21 21-4.35-4.35" />
                                    </svg>
                                </span>
                                <input type="search" id="ordersTableSearch" class="orders_table_search_input" placeholder="Search orders...">
                            </div>
                            <div class="orders_table_filters" role="group" aria-label="Filter orders">
                                <label class="orders_table_filter" for="ordersFilterTransit">
                                    <span class="orders_table_filter__label">Delivery</span>
                                    <select id="ordersFilterTransit" class="orders_table_filter_select">
                                        <option value="">All</option>
                                        <option value="pending">Pending</option>
                                        <option value="in_transit">In transit</option>
                                        <option value="delivered">Delivered</option>
                                        <option value="other">Other</option>
                                    </select>
                                </label>
                                <label class="orders_table_filter" for="ordersFilterPayment">
                                    <span class="orders_table_filter__label">Payment</span>
                                    <select id="ordersFilterPayment" class="orders_table_filter_select">
                                        <option value="">All</option>
                                        <option value="paid">Paid</option>
                                        <option value="unpaid">Unpaid</option>
                                    </select>
                                </label>
                            </div>
                        </div>
                    </div>

                    <div class="orders_table_wrap">
                        <table id="ordersDataTable" class="orders_table">
                            <thead>
                                <tr>
                                    <th>Name</th>
                                    <th>Contact Number</th>
                                    <th>Gallons Ordered</th>
                                    <th>Bottles Ordered</th>
                                    <th>Amount Due</th>
                                    <th>Payment Status</th>
                                    <th>Delivery Status</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($orders as $order)
                                @php
                                $inTransit = strtolower(trim($order['transit_status'] ?? '')) === 'in_transit';
                                $delivered = strtolower(trim($order['transit_status'] ?? '')) === 'delivered';
                                @endphp
                                <tr data-transit="{{ $order['transit_status_badge'] }}" data-paid="{{ $order['payment_status_paid'] ? '1' : '0' }}">
                                    <td>{{ $order['customer_name'] }}</td>
                                    <td>{{ $order['contact'] }}</td>
                                    <td>{{ $order['gallons_ordered'] !== null ? rtrim(rtrim(number_format($order['gallons_ordered'], 2), '0'), '.') : '—' }}</td>
                                    <td>{{ $order['bottled_qty'] !== null ? rtrim(rtrim(number_format($order['bottled_qty'], 2), '0'), '.') : '—' }}</td>
                                    <td>@if ($order['total_amount'] !== null)₱ {{ number_format($order['total_amount'], 2) }}@else—@endif</td>
                                    <td>
                                        @if ($order['payment_status_paid'])
                                        <span class="order_status order_status--paid">Paid</span>
                                        @else
                                        <span class="order_status order_status--unpaid">Unpaid</span>
                                        @endif
                                    </td>
                                    <td>
                                        <span class="delivery_status delivery_status--{{ $order['transit_status_badge'] }}">{{ $order['transit_status_label'] }}</span>
                                    </td>
                                    <td>
                                        <div class="orders_action_group">
                                            @if (!$delivered)
                                                <button type="button" class="orders_action_btn orders_action_btn--approve" data-order-name="{{ $order['customer_name'] }}" data-order-id="{{ $order['order_id'] }}" @if ($inTransit) disabled title="Already in transit" @endif aria-label="Approve order">
                                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                                        <path d="M20 6 9 17l-5-5" />
                                                    </svg>
                                                </button>
                                            @endif

                                            <button type="button" class="orders_action_btn orders_action_btn--locate" data-order-name="{{ $order['customer_name'] }}" data-customer-type="regular" data-contact="{{ $order['contact'] }}" data-payment-method="{{ $order['payment_method'] }}" data-address="{{ $order['locate_address'] }}" data-instructions="{{ $order['locate_instructions'] }}" data-order-timestamp="{{ $order['order_timestamp_display'] }}" data-lat="{{ $order['locate_lat'] ?? '' }}" data-lng="{{ $order['locate_lng'] ?? '' }}" aria-label="View location">
                                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                                    <path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z" />
                                                    <circle cx="12" cy="10" r="3" />
                                                </svg>
                                            </button>
                                            <button type="button" class="orders_action_btn orders_action_btn--remove" aria-label="Remove order">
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
                                <tr class="orders_table_skip_filter">
                                    <td colspan="8" class="orders_table_empty_cell">No request orders in Firestore yet.</td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </main>
    </div>

    <div class="orders_modal_backdrop" id="approveOrderModal" aria-hidden="true">
        <div class="orders_modal">
            <h3 class="orders_modal__title">Approve Order</h3>
            <p class="orders_modal__text">Confirm order approval for <span id="approveOrderName"></span>?</p>
            <div class="orders_modal__field">
                <label class="orders_modal__label" for="approveRiderSelect">Assign Rider</label>
                <select id="approveRiderSelect" class="orders_modal__select">
                    <option value="">— No rider assigned —</option>
                    @forelse ($riders as $rider)
                    <option value="{{ $rider['id'] }}">{{ $rider['name'] }}</option>
                    @empty
                    @endforelse
                </select>
            </div>
            <div class="orders_modal__actions">
                <button type="button" class="orders_modal_btn orders_modal_btn--secondary" data-close-modal>Cancel</button>
                <button type="button" class="orders_modal_btn orders_modal_btn--primary" id="approveOrderConfirmBtn">Confirm</button>
            </div>
        </div>
    </div>

    <div class="orders_modal_backdrop" id="locationOrderModal" aria-hidden="true">
        <div class="orders_modal orders_modal--lg">
            <div class="orders_modal__header">
                <h3 class="orders_modal__title">Delivery Route</h3>
                <button type="button" class="orders_modal_close_btn" data-close-modal aria-label="Close">×</button>
            </div>
            <div class="orders_location_grid">
                <div id="orderLocationMap" class="orders_location_map"></div>
                <div class="orders_location_details">
                    <h4 class="orders_location_details__title">Details</h4>
                    <p class="orders_location_detail_line">
                        <span class="orders_location_detail_icon" aria-hidden="true">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2" />
                                <circle cx="12" cy="7" r="4" />
                            </svg>
                        </span>
                        <strong>Name:</strong> <span id="locCustomerName"></span> <span id="locCustomerRegularBadge" class="order_status order_status--paid" hidden>Regular customer</span>
                    </p>
                    <p class="orders_location_detail_line">
                        <span class="orders_location_detail_icon" aria-hidden="true">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.8 19.8 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6A19.8 19.8 0 0 1 2.11 4.18 2 2 0 0 1 4.1 2h3a2 2 0 0 1 2 1.72c.12.9.33 1.79.62 2.64a2 2 0 0 1-.45 2.11L8 9.99a16 16 0 0 0 6 6l1.52-1.27a2 2 0 0 1 2.11-.45c.85.29 1.74.5 2.64.62A2 2 0 0 1 22 16.92z" />
                            </svg>
                        </span>
                        <strong>Contact:</strong> <span id="locCustomerContact"></span>
                    </p>
                    <p class="orders_location_detail_line">
                        <span class="orders_location_detail_icon" aria-hidden="true">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <rect x="1" y="4" width="22" height="16" rx="2" ry="2" />
                                <line x1="1" y1="10" x2="23" y2="10" />
                            </svg>
                        </span>
                        <strong>Payment method:</strong> <span id="locPaymentMethod"></span>
                    </p>
                    <p class="orders_location_detail_line">
                        <span class="orders_location_detail_icon" aria-hidden="true">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <circle cx="12" cy="12" r="10" />
                                <path d="M12 6v6l4 2" />
                            </svg>
                        </span>
                        <strong>Order timestamp:</strong> <span id="locOrderTimestamp"></span>
                    </p>
                    <p class="orders_location_detail_line">
                        <span class="orders_location_detail_icon" aria-hidden="true">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z" />
                                <circle cx="12" cy="10" r="3" />
                            </svg>
                        </span>
                        <strong>Address:</strong> <span id="locCustomerAddress"></span>
                    </p>
                    <p class="orders_location_detail_line">
                        <span class="orders_location_detail_icon" aria-hidden="true">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z" />
                            </svg>
                        </span>
                        <strong>Specific Details/Instructions:</strong> <span id="locCustomerInstructions"></span>
                    </p>
                </div>
            </div>
        </div>
    </div>

    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.8/js/jquery.dataTables.min.js"></script>
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js" integrity="sha256-20nQCchB9co0qIjJZRGuk2/Z9VM+kNiyxNV1lvTlZBo=" crossorigin=""></script>
    <script src="https://unpkg.com/leaflet-routing-machine@latest/dist/leaflet-routing-machine.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            var hub = @json($adminStationHub ?? ['lat' => 14.5932, 'lng' => 120.9730]);
            var approveTransitUrl = @json(route('admin.orders.approve-transit'));
            var csrfToken = document.querySelector('meta[name="csrf-token"]');
            csrfToken = csrfToken ? csrfToken.getAttribute('content') : '';
            var locationModal = document.getElementById('locationOrderModal');
            var approveModal = document.getElementById('approveOrderModal');
            var approveConfirmBtn = document.getElementById('approveOrderConfirmBtn');
            var mapInstance = null;
            var routeControl = null;

            if (window.jQuery && jQuery.fn.DataTable) {
                var filterTransit = '';
                var filterPaid = '';

                jQuery.fn.dataTable.ext.search.push(function(settings, data, dataIndex) {
                    if (settings.nTable.id !== 'ordersDataTable') {
                        return true;
                    }
                    var api = new jQuery.fn.dataTable.Api(settings);
                    var node = api.row(dataIndex).node();
                    if (!node) {
                        return true;
                    }
                    var $row = jQuery(node);
                    if ($row.hasClass('orders_table_skip_filter')) {
                        return true;
                    }
                    var transit = $row.attr('data-transit') || '';
                    var paid = $row.attr('data-paid') || '';
                    if (filterTransit && transit !== filterTransit) {
                        return false;
                    }
                    if (filterPaid === 'paid' && paid !== '1') {
                        return false;
                    }
                    if (filterPaid === 'unpaid' && paid !== '0') {
                        return false;
                    }

                    return true;
                });

                var ordersTable = jQuery('#ordersDataTable').DataTable({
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

                var searchInput = document.getElementById('ordersTableSearch');
                if (searchInput) {
                    searchInput.addEventListener('input', function() {
                        ordersTable.search(searchInput.value).draw();
                    });
                }

                var transitSel = document.getElementById('ordersFilterTransit');
                var paymentSel = document.getElementById('ordersFilterPayment');
                if (transitSel) {
                    transitSel.addEventListener('change', function() {
                        filterTransit = transitSel.value || '';
                        ordersTable.draw();
                    });
                }
                if (paymentSel) {
                    paymentSel.addEventListener('change', function() {
                        filterPaid = paymentSel.value || '';
                        ordersTable.draw();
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
                if (modalEl.id === 'approveOrderModal') {
                    var riderSelect = document.getElementById('approveRiderSelect');
                    if (riderSelect) riderSelect.value = '';
                }
            }

            function ensureLocationMap() {
                if (mapInstance || typeof L === 'undefined' || typeof L.Routing === 'undefined') return;
                mapInstance = L.map('orderLocationMap', {
                    zoomControl: true
                }).setView([hub.lat, hub.lng], 12);
                L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                    attribution: '&copy; OpenStreetMap contributors'
                }).addTo(mapInstance);

                routeControl = L.Routing.control({
                    waypoints: [L.latLng(hub.lat, hub.lng), L.latLng(hub.lat, hub.lng)],
                    routeWhileDragging: false,
                    addWaypoints: false,
                    draggableWaypoints: false,
                    fitSelectedRoutes: true,
                    show: false,
                    lineOptions: {
                        styles: [{
                            color: '#1d4ed8',
                            opacity: 0.9,
                            weight: 5
                        }]
                    },
                    createMarker: function(index, waypoint) {
                        var label = index === 0 ? 'Station' : 'Customer';
                        return L.marker(waypoint.latLng).bindPopup(label);
                    }
                }).addTo(mapInstance);
            }

            document.addEventListener('click', function(event) {
                var target = event.target;
                var approveBtn = target.closest('.orders_action_btn--approve');
                var locateBtn = target.closest('.orders_action_btn--locate');
                var closeBtn = target.closest('[data-close-modal]');

                if (approveBtn) {
                    if (approveBtn.disabled) {
                        return;
                    }
                    var orderName = approveBtn.getAttribute('data-order-name') || 'this customer';
                    var orderId = approveBtn.getAttribute('data-order-id') || '';
                    var approveNameEl = document.getElementById('approveOrderName');
                    if (approveNameEl) approveNameEl.textContent = orderName;
                    if (approveModal) approveModal.dataset.pendingOrderId = orderId;
                    openModal(approveModal);
                    return;
                }

                if (locateBtn) {
                    var name = locateBtn.getAttribute('data-order-name') || '';
                    var contact = locateBtn.getAttribute('data-contact') || '';
                    var paymentMethod = locateBtn.getAttribute('data-payment-method') || '—';
                    var address = locateBtn.getAttribute('data-address') || '';
                    var instructions = locateBtn.getAttribute('data-instructions') || '';
                    var orderTs = locateBtn.getAttribute('data-order-timestamp') || '—';
                    var customerType = (locateBtn.getAttribute('data-customer-type') || '').toLowerCase();
                    var lat = parseFloat(locateBtn.getAttribute('data-lat'));
                    var lng = parseFloat(locateBtn.getAttribute('data-lng'));
                    var regularBadge = document.getElementById('locCustomerRegularBadge');

                    document.getElementById('locCustomerName').textContent = name;
                    document.getElementById('locCustomerContact').textContent = contact;
                    var payEl = document.getElementById('locPaymentMethod');
                    if (payEl) payEl.textContent = paymentMethod;
                    var orderTsEl = document.getElementById('locOrderTimestamp');
                    if (orderTsEl) orderTsEl.textContent = orderTs;
                    document.getElementById('locCustomerAddress').textContent = address;
                    document.getElementById('locCustomerInstructions').textContent = instructions;
                    if (regularBadge) {
                        regularBadge.hidden = customerType !== 'regular';
                    }

                    openModal(locationModal);

                    setTimeout(function() {
                        ensureLocationMap();
                        if (mapInstance) mapInstance.invalidateSize();
                        if (routeControl && !Number.isNaN(lat) && !Number.isNaN(lng)) {
                            routeControl.setWaypoints([L.latLng(hub.lat, hub.lng), L.latLng(lat, lng)]);
                            mapInstance.setView([lat, lng], 13, {
                                animate: true,
                                duration: 0.4
                            });
                        }
                    }, 30);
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

            if (approveConfirmBtn && approveModal) {
                approveConfirmBtn.addEventListener('click', function() {
                    var orderId = approveModal.dataset.pendingOrderId || '';
                    if (!orderId || !csrfToken) {
                        return;
                    }
                    var riderSelect = document.getElementById('approveRiderSelect');
                    var riderId = riderSelect ? riderSelect.value : '';
                    approveConfirmBtn.disabled = true;
                    fetch(approveTransitUrl, {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json',
                                'Accept': 'application/json',
                                'X-CSRF-TOKEN': csrfToken,
                                'X-Requested-With': 'XMLHttpRequest'
                            },
                            credentials: 'same-origin',
                            body: JSON.stringify({
                                order_id: orderId,
                                rider_id: riderId || null
                            })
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
                            window.location.reload();
                        })
                        .catch(function() {
                            approveConfirmBtn.disabled = false;
                            alert('Could not update delivery status. Try again.');
                        });
                });
            }
        });
    </script>
    @include('partials.firebase-vite')
    <script src="{{ asset('js/admin-dashboard.js') }}" defer></script>
</body>

</html>