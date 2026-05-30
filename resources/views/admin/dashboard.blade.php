@extends('layouts.admin')

@section('title', 'Dashboard')

@section('content')
@php
    $cards = [
        ['label' => 'Total Orders', 'value' => $stats['orders'], 'icon' => 'bi-receipt-cutoff', 'description' => 'Across all hostel branches', 'badge' => '+12% today', 'class' => 'orange'],
        ['label' => 'Total Revenue', 'value' => $stats['revenue'], 'prefix' => 'Rs ', 'icon' => 'bi-cash-stack', 'description' => 'Session sample sales', 'badge' => '+18% week', 'class' => 'green'],
        ['label' => 'Total Foods', 'value' => $stats['foods'], 'icon' => 'bi-basket2', 'description' => 'Available menu records', 'badge' => '6 live', 'class' => 'blue'],
        ['label' => 'Total Users', 'value' => $stats['users'], 'icon' => 'bi-people', 'description' => 'Registered hostel users', 'badge' => '5 active', 'class' => 'violet'],
        ['label' => 'Active Branches', 'value' => $stats['branches'], 'icon' => 'bi-shop-window', 'description' => 'Serving orders now', 'badge' => 'Online', 'class' => 'teal'],
        ['label' => 'Pending Orders', 'value' => $stats['pendingOrders'], 'icon' => 'bi-hourglass-split', 'description' => 'Need kitchen attention', 'badge' => 'Review', 'class' => 'yellow'],
    ];
@endphp

<div class="admin-hero-panel mb-4">
    <div>
        <div class="section-kicker">Live operations</div>
        <h2 class="h3 fw-black mb-2">HostelEats command center</h2>
        <p class="text-muted mb-0">Track orders, branches, foods, users, revenue, and alerts from one professional admin workspace.</p>
    </div>
    <div class="d-flex flex-wrap gap-2">
        <button class="btn btn-brand rounded-pill" data-bs-toggle="modal" data-bs-target="#foodModal"><i class="bi bi-plus-lg me-1"></i>Add Food</button>
        <a href="{{ route('admin.reports') }}" class="btn btn-outline-brand rounded-pill"><i class="bi bi-file-earmark-arrow-down me-1"></i>Report</a>
    </div>
</div>

<div class="row g-3 g-xl-4">
    @foreach($cards as $card)
        <div class="col-sm-6 col-xl-4">
            <div class="admin-stat-card glass-card stat-{{ $card['class'] }}">
                <div class="d-flex justify-content-between gap-3">
                    <div class="stat-icon-box"><i class="bi {{ $card['icon'] }}"></i></div>
                    <span class="admin-status-badge">{{ $card['badge'] }}</span>
                </div>
                <div class="admin-stat-label mt-3">{{ $card['label'] }}</div>
                <div class="admin-stat-value" data-counter data-prefix="{{ $card['prefix'] ?? '' }}" data-value="{{ $card['value'] }}">0</div>
                <div class="metric-note">{{ $card['description'] }}</div>
            </div>
        </div>
    @endforeach
</div>

<div class="row g-4 mt-1">
    <div class="col-xl-8">
        <div class="glass-card p-4 h-100">
            <div class="section-heading mb-3">
                <div>
                    <div class="section-kicker">Orders</div>
                    <h2 class="h4 mb-0">Recent orders</h2>
                </div>
                <a href="{{ route('admin.orders.index') }}" class="btn btn-outline-brand btn-sm rounded-pill">View all</a>
            </div>
            <div class="table-responsive admin-table-scroll">
                <table class="table align-middle admin-data-table" data-filter-table>
                    <thead>
                        <tr>
                            <th>Order</th>
                            <th>Customer</th>
                            <th>Branch</th>
                            <th>Status</th>
                            <th>Total</th>
                            <th class="text-end">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($recentOrders as $order)
                            <tr data-search-row="{{ strtolower(data_get($order, 'id') . ' ' . data_get($order, 'customer') . ' ' . data_get($order, 'branch') . ' ' . data_get($order, 'status')) }}">
                                <td class="fw-semibold">#{{ data_get($order, 'id') }}</td>
                                <td>{{ data_get($order, 'customer') }}</td>
                                <td>{{ data_get($order, 'branch') }}</td>
                                <td><span class="status-pill status-{{ data_get($order, 'status') }}">{{ ucfirst(data_get($order, 'status')) }}</span></td>
                                <td class="fw-semibold">Rs {{ number_format((float) data_get($order, 'total')) }}</td>
                                <td class="text-end"><a href="{{ route('admin.orders.show', data_get($order, 'id')) }}" class="btn btn-outline-brand btn-sm rounded-pill">Details</a></td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="col-xl-4">
        <div class="glass-card p-4 h-100">
            <div class="section-kicker">Alerts</div>
            <h2 class="h4 mb-3">Recent activity</h2>
            <div class="activity-list">
                @foreach($activity as $item)
                    <div class="activity-item">
                        <span class="activity-icon activity-{{ data_get($item, 'type') }}"><i class="bi bi-lightning-charge"></i></span>
                        <div>
                            <div class="fw-semibold">{{ data_get($item, 'message') }}</div>
                            <div class="small text-muted">{{ data_get($item, 'time') }}</div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
</div>

<div class="row g-4 mt-1">
    <div class="col-lg-6">
        <div class="glass-card p-4">
            <div class="section-heading mb-3">
                <h2 class="h5 mb-0">Daily orders</h2>
                <span class="admin-status-badge">Animated</span>
            </div>
            <canvas id="dailyOrdersChart" height="130"></canvas>
        </div>
    </div>
    <div class="col-lg-6">
        <div class="glass-card p-4">
            <div class="section-heading mb-3">
                <h2 class="h5 mb-0">Revenue analytics</h2>
                <span class="admin-status-badge">Rs</span>
            </div>
            <canvas id="revenueChart" height="130"></canvas>
        </div>
    </div>
</div>

@push('scripts')
<script>
    window.dashboardCharts = @json($analytics);
</script>
@endpush
@endsection
