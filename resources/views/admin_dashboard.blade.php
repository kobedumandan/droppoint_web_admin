<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>Admin — {{ config('app.name', 'DropPoint') }}</title>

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
                        <a
                            href="{{ route('admin.dashboard') }}"
                            title="Dashboard"
                            class="sidebar__nav_link @if (request()->routeIs('admin.dashboard')) sidebar__nav_link--active @endif"
                            @if (request()->routeIs('admin.dashboard')) aria-current="page" @endif
                        >
                            <div class="sidebar__nav_hit">
                                <span class="sidebar__nav_icon" aria-hidden="true">
                                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/><polyline points="9 22 9 12 15 12 15 22"/></svg>
                                </span>
                                <span class="sidebar__nav_text">Dashboard</span>
                            </div>
                        </a>
                    </li>
                    <li>
                        <a
                            href="{{ route('admin.routing') }}"
                            title="Routing"
                            class="sidebar__nav_link @if (request()->routeIs('admin.routing')) sidebar__nav_link--active @endif"
                            @if (request()->routeIs('admin.routing')) aria-current="page" @endif
                        >
                            <div class="sidebar__nav_hit">
                                <span class="sidebar__nav_icon" aria-hidden="true">
                                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="6.5" cy="6.5" r="2.5"/><circle cx="17.5" cy="17.5" r="2.5"/><path d="M8.7 7.7 15.3 16.3"/><path d="M10 5h8a3 3 0 0 1 3 3v8"/></svg>
                                </span>
                                <span class="sidebar__nav_text">Routing</span>
                            </div>
                        </a>
                    </li>
                    <li>
                        <a
                            href="{{ route('admin.orders') }}"
                            title="Orders"
                            class="sidebar__nav_link @if (request()->routeIs('admin.orders')) sidebar__nav_link--active @endif"
                            @if (request()->routeIs('admin.orders')) aria-current="page" @endif
                        >
                            <div class="sidebar__nav_hit">
                                <span class="sidebar__nav_icon" aria-hidden="true">
                                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M16 4h2a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2H6a2 2 0 0 1-2-2V6a2 2 0 0 1 2-2h2"/><rect x="8" y="2" width="8" height="4" rx="1" ry="1"/></svg>
                                </span>
                                <span class="sidebar__nav_text">Orders</span>
                            </div>
                        </a>
                    </li>
                    <li>
                        <a
                            href="{{ route('admin.gallon-management') }}"
                            title="Gallon Management"
                            class="sidebar__nav_link @if (request()->routeIs('admin.gallon-management')) sidebar__nav_link--active @endif"
                            @if (request()->routeIs('admin.gallon-management')) aria-current="page" @endif
                        >
                            <div class="sidebar__nav_hit">
                                <span class="sidebar__nav_icon" aria-hidden="true">
                                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M7 3h10v6a5 5 0 0 1-10 0z"/><path d="M12 14v7"/><path d="M8 21h8"/></svg>
                                </span>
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
                        <a
                            href="{{ route('admin.registrations') }}"
                            title="Registrations"
                            class="sidebar__nav_link @if (request()->routeIs('admin.registrations')) sidebar__nav_link--active @endif"
                            @if (request()->routeIs('admin.registrations')) aria-current="page" @endif
                        >
                            <div class="sidebar__nav_hit">
                                <span class="sidebar__nav_icon" aria-hidden="true">
                                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><polyline points="16 11 18 13 22 9"/></svg>
                                </span>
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
                    <div class="main_content__search_wrap">
                        <label class="sr_only" for="dashboard_search">Search</label>
                        <div class="main_content__search_field">
                            <input
                                type="search"
                                id="dashboard_search"
                                class="main_content__search"
                                placeholder="Search…"
                                autocomplete="off"
                            >
                            <span class="main_content__search_icon" aria-hidden="true">
                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="11" cy="11" r="8"/><path d="m21 21-4.35-4.35"/></svg>
                            </span>
                        </div>
                    </div>
                    <div class="main_content__header_meta">
                        <time class="main_content__date" datetime="{{ now()->toIso8601String() }}">
                            {{ now()->format('l, F j, Y') }}
                        </time>
                        <div class="main_content__toolbar" role="toolbar" aria-label="Quick actions">
                            <button type="button" class="icon_btn" aria-label="Notifications">
                                <svg class="icon_btn__svg" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M18 8A6 6 0 0 0 6 8c0 7-3 9-3 9h18s-3-2-3-9"/><path d="M13.73 21a2 2 0 0 1-3.46 0"/></svg>
                            </button>
                            <button type="button" class="icon_btn" aria-label="Settings">
                                <svg class="icon_btn__svg" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M9.594 3.94c.09-.542.56-.94 1.11-.94h2.593c.55 0 1.02.398 1.11.94l.213 1.281c.063.374.313.686.645.87.074.04.147.083.22.127.324.196.72.257 1.075.124l1.217-.456a1.125 1.125 0 011.37.49l1.296 2.247a1.125 1.125 0 01-.26 1.431l-1.003.827c-.293.24-.438.613-.431.992a6.759 6.759 0 010 .255c-.007.378.138.75.43.99l1.005.828c.424.35.534.954.26 1.43l-1.298 2.247a1.125 1.125 0 01-1.369.491l-1.217-.456c-.355-.133-.75-.072-1.076.124a6.57 6.57 0 01-.22.128c-.331.183-.581.495-.644.869l-.213 1.28c-.09.543-.56.941-1.11.941h-2.594c-.55 0-1.02-.398-1.11-.94l-.213-1.281c-.062-.374-.312-.686-.644-.87a6.52 6.52 0 01-.22-.127c-.325-.196-.72-.257-1.076-.124l-1.217.456a1.125 1.125 0 01-1.369-.49l-1.297-2.247a1.125 1.125 0 01.26-1.431l1.004-.827c.292-.24.437-.613.43-.992a6.932 6.932 0 010-.255c.007-.378-.138-.75-.43-.99l-1.004-.828a1.125 1.125 0 01-.26-1.43l1.297-2.247a1.125 1.125 0 011.37-.491l1.216.456c.356.133.751.072 1.076-.124.072-.044.146-.087.22-.128.332-.183.582-.495.644-.869l.214-1.281z"/><path d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                            </button>
                            @include('partials.admin_toolbar_account')
                        </div>
                    </div>
                </div>
            </header>
            <div class="main_content__body">
                <div class="dashboard_placeholder">
                    <section class="dashboard_greeting_card">
                        <h2 class="dashboard_greeting_title">Good day, Admin.</h2>
                        <p class="dashboard_greeting_text">
                            Welcome Back to DropPoint!
                        </p>
                    </section>

                    <hr class="dashboard_divider daily_metrics_divider">
                    <p class="dashboard_section_subtext">Daily Metrics</p>
                    <section class="daily_metrics_grid" aria-label="Daily metrics summary">
                        <article class="metric_card">
                            <h3 class="metric_card__title">Gallons Refilled/Delivered Today</h3>
                            <div class="metric_card__row">
                                <span class="metric_card__value">
                                    <span class="metric_card__value_number">127</span>
                                    <span class="metric_card__value_unit">gallons</span>
                                </span>
                            </div>
                            <hr class="metric_card__divider">
                            <p class="metric_card__trend">
                                <span class="metric_card__trend_value">+5%</span> than yesterday
                            </p>
                        </article>

                        <article class="metric_card">
                            <h3 class="metric_card__title">Sales Today</h3>
                            <div class="metric_card__row">
                                <span class="metric_card__value">
                                    <span class="metric_card__value_unit">₱</span>
                                    <span class="metric_card__value_number">3175.21</span>
                                </span>
                            </div>
                            <hr class="metric_card__divider">
                            <p class="metric_card__trend">
                                <span class="metric_card__trend_value">+5%</span> than yesterday
                            </p>
                        </article>

                        <article class="metric_card daily_metrics_spacer_card" aria-hidden="true"></article>
                        <article class="metric_card daily_metrics_spacer_card" aria-hidden="true"></article>
                        <article class="metric_card daily_metrics_spacer_card" aria-hidden="true"></article>
                    </section>

                    <hr class="dashboard_divider">
                    <p class="dashboard_section_subtext">Results of Drinking Water Analysis</p>

                    @php
                        $lab = session('admin_lab_results', []);
                        $num = fn ($k) => isset($lab[$k]) && $lab[$k] !== null && is_numeric($lab[$k]) ? (float) $lab[$k] : null;
                        $phVal = $num('ph');
                        $tdsVal = $num('tds');
                        $turbidityVal = $num('turbidity');
                        $temperatureVal = $num('temperature');
                        $uvVal = $num('uvIntensity');
                        $flowVal = $num('volumetricFlowRate');
                        $W = \App\Support\WaterAnalysisMetrics::class;
                        $phBand = $phVal !== null ? $W::phBand($phVal) : null;
                        $tdsBand = $tdsVal !== null ? $W::tdsBand($tdsVal) : null;
                        $turbidityBand = $turbidityVal !== null ? $W::turbidityBand($turbidityVal) : null;
                        $temperatureBand = $temperatureVal !== null ? $W::temperatureBand($temperatureVal) : null;
                        $uvBand = $uvVal !== null ? $W::uvIntensityBand($uvVal) : null;
                        $flowBand = $flowVal !== null ? $W::volumetricFlowRateBand($flowVal) : null;
                    @endphp

                    <section class="dashboard_metrics_grid" aria-label="Sensor results summary">
                        <article class="metric_card">
                            <h3 class="metric_card__title">pH Level Results</h3>
                            <div class="metric_card__row">
                                <span class="metric_card__value">
                                    <span class="metric_card__value_number">{{ $phVal !== null ? number_format($phVal, 1) : '—' }}</span>
                                    <span class="metric_card__value_unit">pH</span>
                                </span>
                                @if ($phBand !== null)
                                    <span class="metric_status {{ $W::statusClass($phBand) }}">{{ $W::statusLabel($phBand) }}</span>
                                @else
                                    <span class="metric_status metric_status--warning">N/A</span>
                                @endif
                            </div>
                            <hr class="metric_card__divider">
                            <p class="metric_card__meta">2 minutes ago</p>
                        </article>

                        <article class="metric_card">
                            <h3 class="metric_card__title">Total Dissolved Solids</h3>
                            <div class="metric_card__row">
                                <span class="metric_card__value">
                                    <span class="metric_card__value_number">{{ $tdsVal !== null ? number_format($tdsVal, 0) : '—' }}</span>
                                    <span class="metric_card__value_unit">ppm</span>
                                </span>
                                @if ($tdsBand !== null)
                                    <span class="metric_status {{ $W::statusClass($tdsBand) }}">{{ $W::statusLabel($tdsBand) }}</span>
                                @else
                                    <span class="metric_status metric_status--warning">N/A</span>
                                @endif
                            </div>
                            <hr class="metric_card__divider">
                            <p class="metric_card__meta">3 minutes ago</p>
                        </article>

                        <article class="metric_card">
                            <h3 class="metric_card__title">Turbidity Results</h3>
                            <div class="metric_card__row">
                                <span class="metric_card__value">
                                    <span class="metric_card__value_number">{{ $turbidityVal !== null ? number_format($turbidityVal, 1) : '—' }}</span>
                                    <span class="metric_card__value_unit">NTU</span>
                                </span>
                                @if ($turbidityBand !== null)
                                    <span class="metric_status {{ $W::statusClass($turbidityBand) }}">{{ $W::statusLabel($turbidityBand) }}</span>
                                @else
                                    <span class="metric_status metric_status--warning">N/A</span>
                                @endif
                            </div>
                            <hr class="metric_card__divider">
                            <p class="metric_card__meta">2 minutes ago</p>
                        </article>

                        <article class="metric_card">
                            <h3 class="metric_card__title">Temperature</h3>
                            <div class="metric_card__row">
                                <span class="metric_card__value">
                                    <span class="metric_card__value_number">{{ $temperatureVal !== null ? number_format($temperatureVal, 1) : '—' }}</span>
                                    <span class="metric_card__value_unit">°C</span>
                                </span>
                                @if ($temperatureBand !== null)
                                    <span class="metric_status {{ $W::statusClass($temperatureBand) }}">{{ $W::statusLabel($temperatureBand) }}</span>
                                @else
                                    <span class="metric_status metric_status--warning">N/A</span>
                                @endif
                            </div>
                            <hr class="metric_card__divider">
                            <p class="metric_card__meta">1 minute ago</p>
                        </article>

                        <article class="metric_card">
                            <h3 class="metric_card__title">UV Intensity Results</h3>
                            <div class="metric_card__row">
                                <span class="metric_card__value">
                                    <span class="metric_card__value_number">{{ $uvVal !== null ? number_format($uvVal, 1) : '—' }}</span>
                                    <span class="metric_card__value_unit">mW/cm²</span>
                                </span>
                                @if ($uvBand !== null)
                                    <span class="metric_status {{ $W::statusClass($uvBand) }}">{{ $W::statusLabel($uvBand) }}</span>
                                @else
                                    <span class="metric_status metric_status--warning">N/A</span>
                                @endif
                            </div>
                            <hr class="metric_card__divider">
                            <p class="metric_card__meta">4 minutes ago</p>
                        </article>

                        <article class="metric_card">
                            <h3 class="metric_card__title">Volumetric Flow Rate</h3>
                            <div class="metric_card__row">
                                <span class="metric_card__value">
                                    <span class="metric_card__value_number">{{ $flowVal !== null ? number_format($flowVal, 1) : '—' }}</span>
                                    <span class="metric_card__value_unit">L/min</span>
                                </span>
                                @if ($flowBand !== null)
                                    <span class="metric_status {{ $W::statusClass($flowBand) }}">{{ $W::statusLabel($flowBand) }}</span>
                                @else
                                    <span class="metric_status metric_status--warning">N/A</span>
                                @endif
                            </div>
                            <hr class="metric_card__divider">
                            <p class="metric_card__meta">2 minutes ago</p>
                        </article>
                    </section>  

                    <hr class="dashboard_divider report_divider">

                    <section class="monthly_report_section" aria-label="Station monthly report">
                        <div class="monthly_report_section__header">
                            <h3 class="monthly_report_section__title">Station's Monthly Report</h3>
                            <label class="monthly_report_filter">
                                <span class="monthly_report_filter__label">Month</span>
                                <select id="monthly_report_month" class="monthly_report_filter__select">
                                    <option value="january">January</option>
                                    <option value="february">February</option>
                                    <option value="march" selected>March</option>
                                    <option value="april">April</option>
                                    <option value="may">May</option>
                                    <option value="june">June</option>
                                    <option value="july">July</option>
                                    <option value="august">August</option>
                                    <option value="september">September</option>
                                    <option value="october">October</option>
                                    <option value="november">November</option>
                                    <option value="december">December</option>
                                </select>
                            </label>
                        </div>

                        <div class="monthly_report_charts">
                            <article class="report_chart_card">
                                <h4 class="report_chart_card__title">Number of Orders per Week</h4>
                                <div class="report_chart_canvas_wrap">
                                    <canvas id="ordersWeeklyLineChart"></canvas>
                                </div>
                            </article>

                            <article class="report_chart_card">
                                <h4 class="report_chart_card__title">Monthly Payment Method Distribution</h4>
                                <div class="report_chart_canvas_wrap">
                                    <canvas id="paymentMethodPieChart"></canvas>
                                </div>
                            </article>
                        </div>
                    </section>
                </div>
            </div>
        </main>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            if (typeof Chart === 'undefined') return;

            const lineCtx = document.getElementById('ordersWeeklyLineChart');
            const pieCtx = document.getElementById('paymentMethodPieChart');

            if (lineCtx) {
                new Chart(lineCtx, {
                    type: 'line',
                    data: {
                        labels: ['Week 1', 'Week 2', 'Week 3', 'Week 4'],
                        datasets: [
                            {
                                label: 'Orders',
                                data: [124, 168, 153, 181],
                                borderColor: '#112659',
                                backgroundColor: 'rgba(71, 149, 198, 0.15)',
                                fill: true,
                                tension: 0.35,
                                pointRadius: 3,
                                pointHoverRadius: 4
                            }
                        ]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        plugins: {
                            legend: {
                                display: false
                            }
                        },
                        scales: {
                            y: {
                                beginAtZero: true,
                                ticks: {
                                    stepSize: 50
                                }
                            }
                        }
                    }
                });
            }

            if (pieCtx) {
                new Chart(pieCtx, {
                    type: 'pie',
                    data: {
                        labels: ['Online Payment', 'Cash on Delivery'],
                        datasets: [
                            {
                                data: [2442, 1496],
                                backgroundColor: ['#4795c6', '#112659'],
                                borderColor: '#ffffff',
                                borderWidth: 2
                            }
                        ]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        plugins: {
                            legend: {
                                position: 'bottom'
                            }
                        }
                    }
                });
            }
        });
    </script>
    @include('partials.firebase-vite')
    <script src="{{ asset('js/admin-dashboard.js') }}" defer></script>
</body>
</html>
