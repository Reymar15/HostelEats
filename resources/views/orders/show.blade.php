@extends('layouts.app')

@section('content')
@php($items = collect(data_get($order, 'items', [])))

<div class="container">
    <div class="section-heading mb-4">
        <div>
            <div class="section-kicker">Order Details</div>
            <h1 class="section-title mb-0">{{ data_get($order, 'order_number') }}</h1>
        </div>
        <a href="{{ route('orders.index') }}" class="btn btn-outline-brand rounded-pill">Back to orders</a>
    </div>

    <div class="row g-4">
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm">
                <div class="card-body p-4">
                    <div class="order-foods">
                        @foreach($items as $item)
                            <div class="checkout-line">
                                <img src="{{ data_get($item, 'image') }}" alt="{{ data_get($item, 'name') }}">
                                <div>
                                    <div class="fw-bold">{{ data_get($item, 'name') }}</div>
                                    <div class="small text-muted">{{ data_get($item, 'branch_name') }} x {{ data_get($item, 'quantity') }}</div>
                                </div>
                                <strong>PHP {{ number_format((float) data_get($item, 'price', 0) * (int) data_get($item, 'quantity', 0), 2) }}</strong>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="card border-0 shadow-sm sticky-summary">
                <div class="card-body p-4">
                    <div class="section-kicker">Summary</div>
                    <div class="summary-row mt-3">
                        <span>Status</span>
                        <strong>{{ data_get($order, 'delivery_status') }}</strong>
                    </div>
                    <div class="summary-row">
                        <span>Payment</span>
                        <strong>{{ data_get($order, 'payment_method') }}</strong>
                    </div>
                    <div class="summary-row">
                        <span>Delivery Fee</span>
                        <span>PHP {{ number_format((float) data_get($order, 'delivery_fee', 0), 2) }}</span>
                    </div>
                    <div class="summary-row grand-total">
                        <span>Total</span>
                        <strong>PHP {{ number_format((float) data_get($order, 'total', 0), 2) }}</strong>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
