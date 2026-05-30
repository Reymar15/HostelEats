@extends('layouts.app')

@section('content')
@php
    $items = collect($cartItems ?? []);
    $subtotal = (float) ($subtotal ?? 0);
    $deliveryFee = (float) ($deliveryFee ?? ($items->isEmpty() ? 0 : 15));
    $grandTotal = (float) ($grandTotal ?? ($subtotal + $deliveryFee));
@endphp

<div class="container">
    <div class="section-heading mb-4">
        <div>
            <div class="section-kicker">Cart</div>
            <h1 class="section-title mb-0">Your pending order</h1>
        </div>
        <div class="d-flex gap-2">
            <a href="{{ url('/menu') }}" class="btn btn-outline-brand rounded-pill">Continue shopping</a>
            <button type="button" class="btn btn-brand rounded-pill" data-cart-open>Open sidebar</button>
        </div>
    </div>

    <div class="row g-4">
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm overflow-hidden">
                <div class="card-body p-0">
                    @forelse($items as $item)
                        <div class="cart-item p-4 border-bottom">
                            <div class="row align-items-center g-3">
                                <div class="col-md-2">
                                    <img src="{{ data_get($item, 'image') }}" class="cart-thumb" alt="{{ data_get($item, 'name', 'Food') }}">
                                </div>
                                <div class="col-md-4">
                                    <h2 class="h5 mb-1">{{ data_get($item, 'name', 'Food') }}</h2>
                                    <div class="text-muted small">{{ data_get($item, 'branch_name', 'Branch') }}</div>
                                </div>
                                <div class="col-md-2">
                                    <div class="fw-semibold">PHP {{ number_format((float) data_get($item, 'price', 0), 2) }}</div>
                                </div>
                                <div class="col-md-2">
                                    <div class="cart-qty">
                                        <button type="button" data-cart-decrease="{{ data_get($item, 'id') }}" aria-label="Decrease quantity">-</button>
                                        <span>{{ data_get($item, 'quantity', 1) }}</span>
                                        <button type="button" data-cart-increase="{{ data_get($item, 'id') }}" aria-label="Increase quantity">+</button>
                                    </div>
                                </div>
                                <div class="col-md-2 text-md-end">
                                    <div class="fw-bold">PHP {{ number_format((float) data_get($item, 'price', 0) * (int) data_get($item, 'quantity', 1), 2) }}</div>
                                    <button type="button" class="btn btn-sm btn-link text-danger p-0 mt-2" data-cart-remove="{{ data_get($item, 'id') }}">Remove</button>
                                </div>
                            </div>
                        </div>
                    @empty
                        <div class="empty-state m-4">
                            <h3 class="h5 mb-2">Your cart is empty</h3>
                            <p class="mb-0">Add some comfort food from the menu to get started.</p>
                        </div>
                    @endforelse
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="card border-0 shadow-sm sticky-summary">
                <div class="card-body p-4">
                    <div class="section-kicker">Summary</div>
                    <div class="summary-row mt-3">
                        <span>Subtotal</span>
                        <strong>PHP {{ number_format($subtotal, 2) }}</strong>
                    </div>
                    <div class="summary-row text-muted">
                        <span>Delivery Fee</span>
                        <span>PHP {{ number_format($deliveryFee, 2) }}</span>
                    </div>
                    <hr>
                    <div class="summary-row grand-total mb-4">
                        <span>Grand Total</span>
                        <strong>PHP {{ number_format($grandTotal, 2) }}</strong>
                    </div>
                    <a href="{{ url('/checkout') }}" class="btn btn-brand w-100 rounded-pill {{ $items->isEmpty() ? 'disabled' : '' }}">Proceed to Checkout</a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
