@php
    $sidebarItems = collect(session('cart', []))->values();
    $sidebarSubtotal = $sidebarItems->sum(fn ($item) => (float) data_get($item, 'price', 0) * (int) data_get($item, 'quantity', 0));
    $sidebarDelivery = $sidebarItems->isEmpty() ? 0 : 15;
    $sidebarTotal = $sidebarSubtotal + $sidebarDelivery;
    $sidebarCount = $sidebarItems->sum(fn ($item) => (int) data_get($item, 'quantity', 0));
@endphp

<div class="cart-backdrop" data-cart-close></div>
<aside class="cart-sidebar" aria-label="Shopping cart">
    <div class="cart-sidebar-header">
        <div>
            <div class="section-kicker">Your Cart</div>
            <h2 class="h4 mb-0">Hostel basket</h2>
        </div>
        <button type="button" class="btn btn-outline-brand btn-sm cart-icon-btn" data-cart-close aria-label="Close cart">
            <i class="bi bi-x-lg"></i>
        </button>
    </div>

    <div class="cart-sidebar-body" data-cart-items>
        @forelse($sidebarItems as $item)
            <div class="cart-line" data-cart-line="{{ data_get($item, 'id') }}">
                <img src="{{ data_get($item, 'image') }}" class="cart-line-image" alt="{{ data_get($item, 'name', 'Food') }}">
                <div class="cart-line-content">
                    <div class="d-flex justify-content-between gap-2">
                        <div>
                            <div class="fw-bold">{{ data_get($item, 'name') }}</div>
                            <div class="small text-muted">{{ data_get($item, 'branch_name') }}</div>
                        </div>
                        <button type="button" class="btn btn-sm cart-remove" data-cart-remove="{{ data_get($item, 'id') }}" aria-label="Remove {{ data_get($item, 'name') }}">
                            <i class="bi bi-trash"></i>
                        </button>
                    </div>
                    <div class="d-flex align-items-center justify-content-between mt-3">
                        <div class="cart-qty">
                            <button type="button" data-cart-decrease="{{ data_get($item, 'id') }}" aria-label="Decrease quantity">-</button>
                            <span>{{ data_get($item, 'quantity') }}</span>
                            <button type="button" data-cart-increase="{{ data_get($item, 'id') }}" aria-label="Increase quantity">+</button>
                        </div>
                        <div class="fw-bold">PHP {{ number_format((float) data_get($item, 'price', 0) * (int) data_get($item, 'quantity', 0), 2) }}</div>
                    </div>
                </div>
            </div>
        @empty
            <div class="empty-state m-3">
                <h3 class="h6 mb-2">Your cart is empty</h3>
                <p class="mb-0">Add a meal and it will appear here instantly.</p>
            </div>
        @endforelse
    </div>

    <div class="cart-sidebar-footer">
        <div class="summary-row">
            <span>Subtotal</span>
            <strong data-cart-subtotal>PHP {{ number_format($sidebarSubtotal, 2) }}</strong>
        </div>
        <div class="summary-row text-muted">
            <span>Delivery Fee</span>
            <span data-cart-delivery>PHP {{ number_format($sidebarDelivery, 2) }}</span>
        </div>
        <div class="summary-row grand-total">
            <span>Grand Total</span>
            <strong data-cart-total>PHP {{ number_format($sidebarTotal, 2) }}</strong>
        </div>
        <a href="{{ route('checkout') }}" class="btn btn-brand w-100 rounded-pill mt-3 {{ $sidebarItems->isEmpty() ? 'disabled' : '' }}" data-cart-checkout>
            Proceed to Checkout
        </a>
    </div>
</aside>

<template id="cartItemTemplate">
    <div class="cart-line">
        <img class="cart-line-image" alt="">
        <div class="cart-line-content">
            <div class="d-flex justify-content-between gap-2">
                <div>
                    <div class="fw-bold" data-name></div>
                    <div class="small text-muted" data-branch></div>
                </div>
                <button type="button" class="btn btn-sm cart-remove" data-remove aria-label="Remove item">
                    <i class="bi bi-trash"></i>
                </button>
            </div>
            <div class="d-flex align-items-center justify-content-between mt-3">
                <div class="cart-qty">
                    <button type="button" data-decrease aria-label="Decrease quantity">-</button>
                    <span data-quantity></span>
                    <button type="button" data-increase aria-label="Increase quantity">+</button>
                </div>
                <div class="fw-bold" data-line-total></div>
            </div>
        </div>
    </div>
</template>
