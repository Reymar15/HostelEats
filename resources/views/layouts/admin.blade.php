<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'HostelEats') }} - Admin</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('styles')
</head>
@php
    $adminData = \App\Support\AdminSampleData::all();
    $adminNotifications = collect($adminData['activity'] ?? [])->take(4);
@endphp
<body class="bg-cream admin-shell">
    <div class="admin-layout min-vh-100">
        <aside class="admin-sidebar" id="adminSidebar">
            <div class="p-3 p-lg-4 border-bottom border-white border-opacity-10">
                <a class="navbar-brand fw-bold d-flex align-items-center gap-2 text-white text-decoration-none" href="{{ url('/admin') }}">
                    <span class="brand-mark">H</span>
                    <span>HostelEats Admin</span>
                </a>
                <div class="text-white-50 small mt-2">Manage branches, foods, users, and orders.</div>
            </div>

            <nav class="p-3">
                <div class="admin-nav-title">Overview</div>
                <a href="{{ route('admin.dashboard') }}" class="admin-nav-link {{ request()->is('admin/dashboard') ? 'active' : '' }}">
                    <i class="bi bi-speedometer2"></i>Dashboard
                </a>
                <a href="{{ route('admin.analytics') }}" class="admin-nav-link {{ request()->is('admin/analytics') ? 'active' : '' }}">
                    <i class="bi bi-graph-up-arrow"></i>Analytics
                </a>
                <a href="{{ route('admin.reports') }}" class="admin-nav-link {{ request()->is('admin/reports') ? 'active' : '' }}">
                    <i class="bi bi-file-earmark-bar-graph"></i>Reports
                </a>

                <div class="admin-nav-title mt-4">Management</div>
                <a href="{{ url('/admin/users') }}" class="admin-nav-link {{ request()->is('admin/users*') ? 'active' : '' }}">
                    <i class="bi bi-people"></i>Users
                </a>
                <a href="{{ url('/admin/branches') }}" class="admin-nav-link {{ request()->is('admin/branches*') ? 'active' : '' }}">
                    <i class="bi bi-shop"></i>Branches
                </a>
                <a href="{{ url('/admin/foods') }}" class="admin-nav-link {{ request()->is('admin/foods*') ? 'active' : '' }}">
                    <i class="bi bi-basket"></i>Foods
                </a>
                <a href="{{ url('/admin/orders') }}" class="admin-nav-link {{ request()->is('admin/orders*') ? 'active' : '' }}">
                    <i class="bi bi-receipt"></i>Orders
                </a>
                <a href="{{ route('admin.settings') }}" class="admin-nav-link {{ request()->is('admin/settings') ? 'active' : '' }}">
                    <i class="bi bi-sliders"></i>Settings
                </a>

                <div class="admin-nav-title mt-4">Public</div>
                <a href="{{ url('/') }}" class="admin-nav-link">
                    <i class="bi bi-house"></i>View Site
                </a>
                <a href="{{ url('/dashboard') }}" class="admin-nav-link">
                    <i class="bi bi-grid"></i>User Dashboard
                </a>

                <form method="POST" action="{{ route('logout') }}" class="mt-4">
                    @csrf
                    <button type="submit" class="btn btn-light w-100 rounded-pill fw-semibold">
                        <i class="bi bi-box-arrow-right me-1"></i>Logout
                    </button>
                </form>
            </nav>
        </aside>

        <div class="admin-content">
            <header class="admin-topbar">
                <button class="btn btn-outline-brand admin-menu-button" type="button" data-admin-sidebar>
                    <i class="bi bi-list"></i>
                </button>
                <div class="admin-title-block">
                    <div class="small text-muted text-uppercase fw-semibold">Admin Panel</div>
                    <h1 class="h4 mb-0">@yield('title', 'Dashboard')</h1>
                </div>
                <div class="admin-global-search">
                    <i class="bi bi-search"></i>
                    <input type="search" class="form-control" data-global-search placeholder="Search foods, orders, users, branches">
                    <div class="admin-search-results" data-global-results></div>
                </div>
                <div class="d-flex align-items-center gap-2 ms-auto">
                    <div class="dropdown">
                        <button class="btn btn-light admin-icon-button position-relative" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                            <i class="bi bi-bell"></i>
                            <span class="notification-dot"></span>
                        </button>
                        <div class="dropdown-menu dropdown-menu-end admin-dropdown p-2">
                            <div class="px-2 py-1 small fw-bold text-muted">Notifications</div>
                            @foreach($adminNotifications as $notice)
                                <button class="dropdown-item rounded-3 py-2" type="button">
                                    <div class="fw-semibold">{{ data_get($notice, 'message') }}</div>
                                    <div class="small text-muted">{{ data_get($notice, 'time') }}</div>
                                </button>
                            @endforeach
                        </div>
                    </div>
                    <div class="dropdown">
                        <button class="btn btn-light admin-profile-button" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                            <span class="admin-avatar">A</span>
                            <span class="d-none d-md-inline">Admin</span>
                            <i class="bi bi-chevron-down small"></i>
                        </button>
                        <div class="dropdown-menu dropdown-menu-end admin-dropdown p-2">
                            <a class="dropdown-item rounded-3" href="{{ url('/profile') }}"><i class="bi bi-person me-2"></i>My Profile</a>
                            <a class="dropdown-item rounded-3" href="{{ route('admin.settings') }}"><i class="bi bi-sliders me-2"></i>Settings</a>
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit" class="dropdown-item rounded-3"><i class="bi bi-box-arrow-right me-2"></i>Logout</button>
                            </form>
                        </div>
                    </div>
                </div>
            </header>

            <main class="p-3 p-lg-4">
                @if(session('success'))
                    <div class="alert alert-success border-0 shadow-sm rounded-4">{{ session('success') }}</div>
                @endif
                {{ $slot ?? '' }}
                @yield('content')
            </main>
        </div>
    </div>
    <div class="admin-sidebar-backdrop" data-admin-sidebar></div>

    <div class="quick-actions">
        <button class="quick-action-btn" type="button" data-bs-toggle="modal" data-bs-target="#foodModal" title="Add Food"><i class="bi bi-plus-lg"></i></button>
        <button class="quick-action-btn" type="button" data-bs-toggle="modal" data-bs-target="#branchModal" title="Add Branch"><i class="bi bi-shop"></i></button>
        <a class="quick-action-btn" href="{{ route('admin.reports') }}" title="Generate Report"><i class="bi bi-download"></i></a>
    </div>

    <div class="modal fade" id="foodModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content admin-modal">
                <div class="modal-header border-0">
                    <h2 class="h5 mb-0">Add Food</h2>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="row g-3">
                        <div class="col-md-6"><input class="form-control" placeholder="Food name"></div>
                        <div class="col-md-6"><input class="form-control" placeholder="Price"></div>
                        <div class="col-md-6"><input class="form-control" placeholder="Category"></div>
                        <div class="col-md-6"><input class="form-control" placeholder="Image URL"></div>
                        <div class="col-12"><textarea class="form-control" rows="3" placeholder="Short description"></textarea></div>
                    </div>
                </div>
                <div class="modal-footer border-0">
                    <button type="button" class="btn btn-outline-brand rounded-pill" data-bs-dismiss="modal">Cancel</button>
                    <button type="button" class="btn btn-brand rounded-pill" data-bs-dismiss="modal">Save food</button>
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade" id="branchModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content admin-modal">
                <div class="modal-header border-0">
                    <h2 class="h5 mb-0">Add Branch</h2>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="row g-3">
                        <div class="col-md-6"><input class="form-control" placeholder="Branch name"></div>
                        <div class="col-md-6"><input class="form-control" placeholder="Hostel block"></div>
                        <div class="col-12"><input class="form-control" type="file"></div>
                        <div class="col-12"><textarea class="form-control" rows="3" placeholder="Branch notes"></textarea></div>
                    </div>
                </div>
                <div class="modal-footer border-0">
                    <button type="button" class="btn btn-outline-brand rounded-pill" data-bs-dismiss="modal">Cancel</button>
                    <button type="button" class="btn btn-brand rounded-pill" data-bs-dismiss="modal">Save branch</button>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        window.adminSearchIndex = @json(collect($adminData)->only(['foods', 'orders', 'users', 'branches']));
    </script>
    <script>
        document.querySelectorAll('[data-admin-sidebar]').forEach((trigger) => {
            trigger.addEventListener('click', () => {
                document.getElementById('adminSidebar')?.classList.toggle('open');
                document.querySelector('.admin-sidebar-backdrop')?.classList.toggle('open');
            });
        });

        document.querySelectorAll('[data-counter]').forEach((counter) => {
            const target = Number(counter.dataset.value || 0);
            const prefix = counter.dataset.prefix || '';
            const duration = 900;
            const start = performance.now();
            const tick = (now) => {
                const progress = Math.min((now - start) / duration, 1);
                const value = Math.floor(target * (1 - Math.pow(1 - progress, 3)));
                counter.textContent = prefix + value.toLocaleString();
                if (progress < 1) requestAnimationFrame(tick);
            };
            requestAnimationFrame(tick);
        });

        const applyTableFilters = (table) => {
            const term = (table.dataset.search || '').toLowerCase();
            const filters = JSON.parse(table.dataset.filters || '{}');
            table.querySelectorAll('tbody tr').forEach((row) => {
                const matchesSearch = !term || (row.dataset.searchRow || '').includes(term);
                const matchesFilters = Object.entries(filters).every(([key, value]) => !value || row.dataset[key] === value);
                row.style.display = matchesSearch && matchesFilters ? '' : 'none';
            });
        };

        document.querySelectorAll('[data-table-search]').forEach((input) => {
            const table = document.querySelector(input.dataset.tableSearch);
            input.addEventListener('input', () => {
                table.dataset.search = input.value;
                applyTableFilters(table);
            });
        });

        document.querySelectorAll('[data-filter-select]').forEach((select) => {
            const table = document.querySelector(select.dataset.filterSelect);
            select.addEventListener('change', () => {
                const filters = JSON.parse(table.dataset.filters || '{}');
                filters[select.dataset.filterKey] = select.value;
                table.dataset.filters = JSON.stringify(filters);
                applyTableFilters(table);
            });
        });

        document.querySelectorAll('[data-sort-date]').forEach((select) => {
            const table = document.querySelector(select.dataset.sortDate);
            select.addEventListener('change', () => {
                const tbody = table.querySelector('tbody');
                [...tbody.querySelectorAll('tr')]
                    .sort((a, b) => select.value === 'asc' ? a.dataset.date - b.dataset.date : b.dataset.date - a.dataset.date)
                    .forEach((row) => tbody.appendChild(row));
            });
        });

        document.querySelectorAll('.status-select').forEach((select) => {
            select.addEventListener('change', () => {
                select.className = 'form-select form-select-sm status-select status-' + select.value;
            });
        });

        document.querySelectorAll('[data-confirm-action]').forEach((button) => {
            button.addEventListener('click', () => {
                button.closest('tr')?.classList.add('loading-shimmer');
                setTimeout(() => button.closest('tr')?.remove(), 450);
            });
        });

        const globalInput = document.querySelector('[data-global-search]');
        const globalResults = document.querySelector('[data-global-results]');
        const flattenSearch = () => {
            const groups = window.adminSearchIndex || {};
            return Object.entries(groups).flatMap(([type, items]) => Object.values(items).map((item) => ({ type, item })));
        };
        globalInput?.addEventListener('input', () => {
            const term = globalInput.value.trim().toLowerCase();
            if (!term) {
                globalResults.classList.remove('show');
                globalResults.innerHTML = '';
                return;
            }
            const results = flattenSearch().filter(({ item }) => JSON.stringify(item).toLowerCase().includes(term)).slice(0, 8);
            globalResults.innerHTML = results.length ? results.map(({ type, item }) => {
                const label = item.name || item.customer || ('Order #' + item.id);
                return `<a class="admin-search-result" href="/admin/${type === 'orders' ? 'orders' : type}"><div class="fw-semibold">${label}</div><div class="small text-muted">${type}</div></a>`;
            }).join('') : '<div class="px-3 py-2 text-muted small">No results found</div>';
            globalResults.classList.add('show');
        });

        document.querySelector('[data-dark-mode]')?.addEventListener('change', (event) => {
            document.body.classList.toggle('admin-dark', event.target.checked);
        });

        document.querySelector('[data-theme-color]')?.addEventListener('input', (event) => {
            document.documentElement.style.setProperty('--he-orange', event.target.value);
        });

        const chartData = window.dashboardCharts;
        if (window.Chart && chartData) {
            const labels = ['Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat', 'Sun'];
            const chartColor = getComputedStyle(document.documentElement).getPropertyValue('--he-orange').trim() || '#f97316';
            const makeChart = (id, config) => {
                const canvas = document.getElementById(id);
                if (canvas) new Chart(canvas, config);
            };
            makeChart('dailyOrdersChart', {
                type: 'line',
                data: { labels, datasets: [{ label: 'Orders', data: chartData.dailyOrders, borderColor: chartColor, backgroundColor: 'rgba(249, 115, 22, .13)', tension: .38, fill: true }] },
                options: { responsive: true, animation: { duration: 1000 }, plugins: { legend: { display: false } } }
            });
            makeChart('revenueChart', {
                type: 'bar',
                data: { labels, datasets: [{ label: 'Revenue', data: chartData.revenue, backgroundColor: 'rgba(22, 163, 74, .72)', borderRadius: 10 }] },
                options: { responsive: true, animation: { duration: 1000 }, plugins: { legend: { display: false } } }
            });
            makeChart('foodsChart', {
                type: 'doughnut',
                data: { labels: chartData.foodLabels, datasets: [{ data: chartData.foodOrders, backgroundColor: ['#f97316', '#2563eb', '#16a34a', '#7c3aed', '#ef4444'] }] },
                options: { responsive: true, animation: { animateRotate: true }, plugins: { legend: { position: 'bottom' } } }
            });
            makeChart('branchesChart', {
                type: 'bar',
                data: { labels: chartData.branchLabels, datasets: [{ label: 'Orders', data: chartData.branchOrders, backgroundColor: ['#f97316', '#0f766e', '#2563eb', '#ca8a04'], borderRadius: 10 }] },
                options: { indexAxis: 'y', responsive: true, animation: { duration: 1000 }, plugins: { legend: { display: false } } }
            });
        }
    </script>
    @stack('scripts')
</body>
</html>
