<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>Admin Routing — {{ config('app.name', 'DropPoint') }}</title>

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=dm-sans:400,500,600,700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" integrity="sha256-p4NxAoJBhIIN+hmNHrzRCf9tD/miZyoHS5obTRR9BMY=" crossorigin="">
    <link rel="stylesheet" href="https://unpkg.com/leaflet-routing-machine@latest/dist/leaflet-routing-machine.css">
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
                        <a href="{{ route('admin.chats') }}" title="Chats" class="sidebar__nav_link @if (request()->routeIs('admin.chats')) sidebar__nav_link--active @endif" @if (request()->routeIs('admin.chats')) aria-current="page" @endif>
                            <div class="sidebar__nav_hit">
                                <span class="sidebar__nav_icon" aria-hidden="true"><svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/></svg></span>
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
                    <h1 class="orders_nav_header_title">Routing</h1>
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
                <div class="dashboard_placeholder routing_page_pane">
                    <div id="routingMap" class="routing_map_canvas" aria-label="Routing map"></div>

                    <aside class="routing_deliveries_island" aria-label="Current deliveries">
                        <div class="routing_deliveries_island__header">
                            <h3 class="routing_deliveries_island__title">Current Deliveries</h3>
                            <span class="routing_deliveries_island__badge">{{ count($routing_deliveries) }} Active</span>
                        </div>

                        <div class="routing_deliveries_list">
                            @forelse ($routing_deliveries as $delivery)
                            <details
                                class="delivery_item"
                                data-lat="{{ $delivery['locate_lat'] ?? '' }}"
                                data-lng="{{ $delivery['locate_lng'] ?? '' }}"
                                data-label="{{ $delivery['customer_name'] }}"
                                @if ($loop->first) open @endif
                            >
                                <summary class="delivery_item__summary">
                                    <div class="delivery_item__primary">
                                        <p class="delivery_item__customer">{{ $delivery['customer_name'] }}</p>
                                        <p class="delivery_item__address">{{ $delivery['locate_address'] }}</p>
                                    </div>
                                    <span class="delivery_item__distance">{{ $delivery['distance_km'] !== null ? $delivery['distance_km'].' km' : '—' }}</span>
                                </summary>
                                <div class="delivery_item__details">
                                    <div class="delivery_customer_info">
                                        <div class="delivery_customer_avatar @if (! empty($delivery['customer_profile_photo_url'])) delivery_customer_avatar--image @endif">
                                            @if (! empty($delivery['customer_profile_photo_url']))
                                                <img src="{{ $delivery['customer_profile_photo_url'] }}" alt="" width="32" height="32" loading="lazy" decoding="async" referrerpolicy="no-referrer">
                                            @else
                                                {{ $delivery['customer_initials'] }}
                                            @endif
                                        </div>
                                        <div>
                                            <p class="delivery_detail_label">Customer info</p>
                                            <p class="delivery_detail_text">{{ $delivery['customer_name'] }}</p>
                                        </div>
                                    </div>
                                    <p class="delivery_detail_line"><span class="delivery_detail_label">Contact:</span> {{ $delivery['contact'] }}</p>
                                    <p class="delivery_detail_line"><span class="delivery_detail_label">Payment:</span> {{ $delivery['payment_method'] }}</p>
                                    <p class="delivery_detail_line"><span class="delivery_detail_label">Instructions:</span> {{ $delivery['locate_instructions'] }}</p>
                                </div>
                            </details>
                            @empty
                            <p class="routing_deliveries_empty">No deliveries in transit. Approve orders from the Orders page to start delivery.</p>
                            @endforelse
                        </div>
                    </aside>
                </div>
            </div>
        </main>
    </div>

    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js" integrity="sha256-20nQCchB9co0qIjJZRGuk2/Z9VM+kNiyxNV1lvTlZBo=" crossorigin=""></script>
    <script src="https://unpkg.com/leaflet-routing-machine@latest/dist/leaflet-routing-machine.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            if (typeof L === 'undefined' || typeof L.Routing === 'undefined') return;
            const mapEl = document.getElementById('routingMap');
            if (!mapEl) return;

            const hub = Object.assign(
                { label: 'Hub / Station' },
                @json($adminStationHub ?? ['lat' => 14.5932, 'lng' => 120.9730])
            );
            const map = L.map(mapEl, { zoomControl: true }).setView([hub.lat, hub.lng], 12);
            L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                attribution: '&copy; OpenStreetMap contributors'
            }).addTo(map);

            const deliveryItems = Array.from(document.querySelectorAll('.delivery_item'));

            function firstRoutableItem() {
                return deliveryItems.find(function (item) {
                    const lat = parseFloat(item.dataset.lat);
                    const lng = parseFloat(item.dataset.lng);
                    return !Number.isNaN(lat) && !Number.isNaN(lng);
                });
            }

            let routingControl = null;
            const firstStop = firstRoutableItem();
            if (firstStop) {
                const lat0 = parseFloat(firstStop.dataset.lat);
                const lng0 = parseFloat(firstStop.dataset.lng);
                routingControl = L.Routing.control({
                    waypoints: [L.latLng(hub.lat, hub.lng), L.latLng(lat0, lng0)],
                    routeWhileDragging: false,
                    addWaypoints: false,
                    draggableWaypoints: false,
                    fitSelectedRoutes: true,
                    show: false,
                    lineOptions: {
                        styles: [{ color: '#1d4ed8', opacity: 0.9, weight: 5 }]
                    },
                    createMarker: function (index, waypoint) {
                        const popupLabel = index === 0 ? hub.label : 'Delivery stop';
                        return L.marker(waypoint.latLng).bindPopup(popupLabel);
                    }
                }).addTo(map);
            }

            function focusDelivery(item) {
                const lat = parseFloat(item.dataset.lat);
                const lng = parseFloat(item.dataset.lng);
                if (Number.isNaN(lat) || Number.isNaN(lng)) {
                    map.setView([hub.lat, hub.lng], 12, { animate: true, duration: 0.4 });
                    return;
                }
                if (routingControl) {
                    routingControl.setWaypoints([
                        L.latLng(hub.lat, hub.lng),
                        L.latLng(lat, lng)
                    ]);
                }
                map.setView([lat, lng], 13, { animate: true, duration: 0.5 });
            }

            deliveryItems.forEach(function (item) {
                item.addEventListener('toggle', function () {
                    if (!item.open) return;

                    deliveryItems.forEach(function (otherItem) {
                        if (otherItem !== item) {
                            otherItem.open = false;
                        }
                    });

                    focusDelivery(item);
                });
            });

            const initiallyOpen = deliveryItems.find(function (item) {
                return item.open;
            });
            if (initiallyOpen) {
                focusDelivery(initiallyOpen);
            } else if (deliveryItems.length > 0) {
                deliveryItems[0].open = true;
                focusDelivery(deliveryItems[0]);
            }
        });
    </script>
    @include('partials.firebase-vite')
    <script src="{{ asset('js/admin-dashboard.js') }}" defer></script>
</body>
</html>
