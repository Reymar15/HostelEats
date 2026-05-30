@extends('layouts.admin')

@section('title', 'Reports')

@section('content')
<div class="admin-hero-panel mb-4">
    <div>
        <div class="section-kicker">Exports</div>
        <h2 class="h3 fw-black mb-2">Sales and order reports</h2>
        <p class="text-muted mb-0">Generate professional summaries for daily sales, order performance, and revenue trends.</p>
    </div>
    <button class="btn btn-brand rounded-pill" onclick="window.print()"><i class="bi bi-file-earmark-pdf me-1"></i>Download PDF report</button>
</div>

<div class="row g-4">
    <div class="col-md-4">
        <div class="glass-card p-4 h-100">
            <div class="stat-icon-box mb-3"><i class="bi bi-calendar2-day"></i></div>
            <h2 class="h5">Daily sales report</h2>
            <p class="text-muted mb-3">Today generated Rs {{ number_format((float) $orders->where('date', '>=', '2026-05-29')->sum('total')) }} from active branches.</p>
            <button class="btn btn-outline-brand rounded-pill">Download CSV</button>
        </div>
    </div>
    <div class="col-md-4">
        <div class="glass-card p-4 h-100">
            <div class="stat-icon-box mb-3"><i class="bi bi-receipt"></i></div>
            <h2 class="h5">Order summary report</h2>
            <p class="text-muted mb-3">{{ $stats['orders'] }} total orders with {{ $stats['pendingOrders'] }} pending kitchen confirmations.</p>
            <button class="btn btn-outline-brand rounded-pill">Download CSV</button>
        </div>
    </div>
    <div class="col-md-4">
        <div class="glass-card p-4 h-100">
            <div class="stat-icon-box mb-3"><i class="bi bi-graph-up-arrow"></i></div>
            <h2 class="h5">Revenue report</h2>
            <p class="text-muted mb-3">Session revenue is Rs {{ number_format((float) $stats['revenue']) }} across {{ $branches->count() }} branches.</p>
            <button class="btn btn-outline-brand rounded-pill">Download CSV</button>
        </div>
    </div>
</div>

<div class="glass-card p-4 mt-4">
    <div class="section-heading mb-3">
        <h2 class="h5 mb-0">Report preview</h2>
        <span class="admin-status-badge">Printable</span>
    </div>
    <div class="table-responsive admin-table-scroll">
        <table class="table align-middle admin-data-table">
            <thead><tr><th>Order</th><th>Customer</th><th>Branch</th><th>Status</th><th>Total</th></tr></thead>
            <tbody>
                @foreach($orders as $order)
                    <tr>
                        <td>#{{ data_get($order, 'id') }}</td>
                        <td>{{ data_get($order, 'customer') }}</td>
                        <td>{{ data_get($order, 'branch') }}</td>
                        <td><span class="status-pill status-{{ data_get($order, 'status') }}">{{ ucfirst(data_get($order, 'status')) }}</span></td>
                        <td>Rs {{ number_format((float) data_get($order, 'total')) }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection
