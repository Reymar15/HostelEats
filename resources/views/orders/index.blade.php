@extends('layouts.app')

@section('content')
@php($orders = collect($orders ?? []))

<div class="container">
    @if(session('success'))
        <div class="order-success-popup" role="alert">
            <i class="bi bi-check-circle-fill"></i>
            <span>{{ session('success') }}</span>
        </div>
    @endif

    <div class="section-heading mb-4">
        <div>
            <div class="section-kicker">My Orders</div>
            <h1 class="section-title mb-0">Active orders</h1>
        </div>
        <div class="d-flex gap-2">
            <a href="{{ route('orders.history') }}" class="btn btn-outline-brand rounded-pill">Order history</a>
            <a href="{{ url('/menu') }}" class="btn btn-brand rounded-pill">Order again</a>
        </div>
    </div>

    <div class="row g-4">
        @forelse($orders as $order)
            <div class="col-lg-6">
                <div class="card border-0 shadow-sm h-100 order-card">
                    <div class="card-body p-4">
                        <div class="d-flex justify-content-between align-items-start gap-3 mb-3">
                            <div>
                                <h2 class="h5 mb-1">Order {{ data_get($order, 'order_number') }}</h2>
                                <div class="text-muted small">{{ \Illuminate\Support\Carbon::parse(data_get($order, 'created_at'))->format('d M Y, h:i A') }}</div>
                            </div>
                            <span class="badge rounded-pill text-bg-warning">{{ ucfirst((string) data_get($order, 'status', 'pending')) }}</span>
                        </div>

                        <div class="order-foods">
                            @foreach(collect(data_get($order, 'items', [])) as $item)
                                <div class="order-food-row">
                                    <span>{{ data_get($item, 'name') }}</span>
                                    <strong>x{{ data_get($item, 'quantity') }}</strong>
                                </div>
                            @endforeach
                        </div>

                        <div class="summary-row mt-3">
                            <span>Status</span>
                            <strong>{{ data_get($order, 'delivery_status', 'Preparing') }}</strong>
                        </div>
                        <div class="summary-row grand-total">
                            <span>Total</span>
                            <strong>PHP {{ number_format((float) data_get($order, 'total', 0), 2) }}</strong>
                        </div>

                        <a href="{{ route('orders.show', data_get($order, 'id')) }}" class="btn btn-outline-brand rounded-pill mt-3">View details</a>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12">
                <div class="empty-state">
                    <h3 class="h5 mb-2">No active orders yet</h3>
                    <p class="mb-0">Place an order from the menu and it will appear here after checkout.</p>
                </div>
            </div>
        @endforelse
    </div>
</div>
@endsection
