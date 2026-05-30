@extends('layouts.app')

@section('content')
@php($orders = collect($orders ?? []))

<div class="container">
    <div class="section-heading mb-4">
        <div>
            <div class="section-kicker">Order History</div>
            <h1 class="section-title mb-0">Completed fake orders</h1>
        </div>
        <a href="{{ route('orders.index') }}" class="btn btn-outline-brand rounded-pill">Active orders</a>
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
                            <span class="badge rounded-pill text-bg-success">{{ data_get($order, 'delivery_status', 'Delivered') }}</span>
                        </div>

                        <div class="order-foods">
                            @foreach(collect(data_get($order, 'items', [])) as $item)
                                <div class="order-food-row">
                                    <span>{{ data_get($item, 'name') }}</span>
                                    <strong>x{{ data_get($item, 'quantity') }}</strong>
                                </div>
                            @endforeach
                        </div>

                        <div class="summary-row grand-total mt-3">
                            <span>Total Amount</span>
                            <strong>PHP {{ number_format((float) data_get($order, 'total', 0), 2) }}</strong>
                        </div>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12">
                <div class="empty-state">
                    <h3 class="h5 mb-2">No completed orders yet</h3>
                    <p class="mb-0">Completed fake orders saved in this session will appear here.</p>
                </div>
            </div>
        @endforelse
    </div>
</div>
@endsection
