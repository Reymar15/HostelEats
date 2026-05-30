@extends('layouts.admin')

@section('title', 'Order Details')

@section('content')
@php($items = collect(data_get($order ?? [], 'items', [])))

<div class="row g-4">
    <div class="col-lg-8">
        <div class="glass-card p-4">
            <div class="section-heading mb-4">
                <div>
                    <div class="section-kicker">Order #{{ data_get($order, 'id') }}</div>
                    <h2 class="h4 mb-1">{{ data_get($order, 'customer') }}</h2>
                    <div class="text-muted small">{{ \Illuminate\Support\Carbon::parse(data_get($order, 'date'))->format('d M Y, h:i A') }}</div>
                </div>
                <span class="status-pill status-{{ data_get($order, 'status') }}">{{ ucfirst(data_get($order, 'status')) }}</span>
            </div>
            <div class="order-foods">
                @foreach($items as $item)
                    <div class="order-food-row">
                        <div>
                            <div class="fw-semibold">{{ data_get($item, 'name') }}</div>
                            <div class="small text-muted">Qty {{ data_get($item, 'quantity') }} x Rs {{ number_format((float) data_get($item, 'price')) }}</div>
                        </div>
                        <div class="fw-semibold">Rs {{ number_format((float) data_get($item, 'price') * (int) data_get($item, 'quantity')) }}</div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
    <div class="col-lg-4">
        <div class="glass-card p-4 sticky-summary">
            <h3 class="h5 mb-3">Summary</h3>
            <div class="detail-card p-3 mb-3">
                <div class="small text-muted">Branch</div>
                <div class="fw-semibold">{{ data_get($order, 'branch') }}</div>
            </div>
            <div class="detail-card p-3 mb-3">
                <div class="small text-muted">Customer email</div>
                <div class="fw-semibold">{{ data_get($order, 'email') }}</div>
            </div>
            <div class="detail-card p-3 mb-3">
                <div class="small text-muted">Order total</div>
                <div class="fw-black h4 mb-0">Rs {{ number_format((float) data_get($order, 'total')) }}</div>
            </div>
            <select class="form-select mb-3 status-select status-{{ data_get($order, 'status') }}">
                @foreach(['pending', 'preparing', 'delivered', 'cancelled'] as $status)
                    <option value="{{ $status }}" {{ data_get($order, 'status') === $status ? 'selected' : '' }}>{{ ucfirst($status) }}</option>
                @endforeach
            </select>
            <a href="{{ route('admin.orders.index') }}" class="btn btn-outline-brand rounded-pill w-100">Back to orders</a>
        </div>
    </div>
</div>
@endsection
