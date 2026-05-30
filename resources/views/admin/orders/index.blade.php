@extends('layouts.admin')

@section('title', 'Order Management')

@section('content')
@php($orders = collect($orders ?? []))

<div class="glass-card p-4 mb-4">
    <div class="section-heading mb-3">
        <div>
            <div class="section-kicker">Track kitchen flow</div>
            <h2 class="h4 mb-0">Order Management</h2>
        </div>
        <select class="form-select admin-sort-select" data-sort-date="#ordersTable">
            <option value="desc">Newest first</option>
            <option value="asc">Oldest first</option>
        </select>
    </div>
    <div class="admin-search-control"><i class="bi bi-search"></i><input class="form-control" data-table-search="#ordersTable" placeholder="Search order ID, customer, branch, status"></div>
</div>

<div class="glass-card p-0 overflow-hidden">
    <div class="table-responsive admin-table-scroll">
        <table class="table align-middle admin-data-table mb-0" id="ordersTable">
            <thead>
                <tr>
                    <th>Order ID</th>
                    <th>Customer</th>
                    <th>Branch</th>
                    <th>Date</th>
                    <th>Status</th>
                    <th>Total</th>
                    <th class="text-end">Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach($orders as $order)
                    <tr data-date="{{ \Illuminate\Support\Carbon::parse(data_get($order, 'date'))->timestamp }}" data-search-row="{{ strtolower(data_get($order, 'id') . ' ' . data_get($order, 'customer') . ' ' . data_get($order, 'branch') . ' ' . data_get($order, 'status')) }}">
                        <td class="fw-semibold">#{{ data_get($order, 'id') }}</td>
                        <td>
                            <div class="fw-semibold">{{ data_get($order, 'customer') }}</div>
                            <div class="small text-muted">{{ data_get($order, 'email') }}</div>
                        </td>
                        <td>{{ data_get($order, 'branch') }}</td>
                        <td>{{ \Illuminate\Support\Carbon::parse(data_get($order, 'date'))->format('d M, h:i A') }}</td>
                        <td>
                            <select class="form-select form-select-sm status-select status-{{ data_get($order, 'status') }}">
                                @foreach(['pending', 'preparing', 'delivered', 'cancelled'] as $status)
                                    <option value="{{ $status }}" {{ data_get($order, 'status') === $status ? 'selected' : '' }}>{{ ucfirst($status) }}</option>
                                @endforeach
                            </select>
                        </td>
                        <td class="fw-semibold">Rs {{ number_format((float) data_get($order, 'total')) }}</td>
                        <td class="text-end">
                            <a href="{{ route('admin.orders.show', data_get($order, 'id')) }}" class="btn btn-outline-brand btn-sm rounded-pill"><i class="bi bi-eye me-1"></i>View Details</a>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection
