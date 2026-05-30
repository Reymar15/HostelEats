@extends('layouts.app')

@section('content')
@php($items = collect($cartItems ?? []))

<div class="container">
    <div class="section-heading mb-4">
        <div>
            <div class="section-kicker">Checkout</div>
            <h1 class="section-title mb-0">Complete your order</h1>
        </div>
        <a href="{{ url('/cart') }}" class="btn btn-outline-brand rounded-pill">Back to cart</a>
    </div>

    <form method="POST" action="{{ route('orders.store') }}">
        @csrf
        <div class="row g-4">
            <div class="col-lg-7">
                <div class="card border-0 shadow-sm">
                    <div class="card-body p-4 p-lg-5">
                        <div class="section-kicker">Customer Information</div>
                        <div class="row g-3 mt-1">
                            <div class="col-md-6">
                                <label class="form-label">Full Name</label>
                                <input type="text" name="full_name" class="form-control form-control-lg rounded-pill" value="{{ old('full_name', auth()->user()->name ?? '') }}" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Contact Number</label>
                                <input type="text" name="contact_number" class="form-control form-control-lg rounded-pill" value="{{ old('contact_number') }}" placeholder="09xxxxxxxxx" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Hostel Block</label>
                                <input type="text" name="hostel_block" class="form-control form-control-lg rounded-pill" value="{{ old('hostel_block') }}" placeholder="Block A" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Room Number</label>
                                <input type="text" name="room_number" class="form-control form-control-lg rounded-pill" value="{{ old('room_number') }}" placeholder="Room 204" required>
                            </div>
                            <div class="col-12">
                                <label class="form-label">Notes</label>
                                <textarea name="notes" class="form-control rounded-4" rows="4" placeholder="Any delivery instruction?">{{ old('notes') }}</textarea>
                            </div>
                        </div>

                        <div class="payment-option mt-4">
                            <input type="radio" name="payment_method" id="cod" value="cash_on_delivery" checked>
                            <label for="cod">
                                <span class="payment-icon"><i class="bi bi-cash-stack"></i></span>
                                <span>
                                    <strong>Cash on Delivery</strong>
                                    <small>Pay when your food arrives at your hostel room.</small>
                                </span>
                            </label>
                        </div>

                        <button type="submit" class="btn btn-brand btn-lg rounded-pill px-5 mt-4">Place Order</button>
                    </div>
                </div>
            </div>

            <div class="col-lg-5">
                <div class="card border-0 shadow-sm sticky-summary">
                    <div class="card-body p-4">
                        <div class="section-kicker">Order Summary</div>
                        <div class="checkout-items mt-3">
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

                        <hr>
                        <div class="summary-row">
                            <span>Subtotal</span>
                            <strong>PHP {{ number_format((float) $subtotal, 2) }}</strong>
                        </div>
                        <div class="summary-row text-muted">
                            <span>Delivery Fee</span>
                            <span>PHP {{ number_format((float) $deliveryFee, 2) }}</span>
                        </div>
                        <div class="summary-row grand-total mt-2">
                            <span>Total Amount</span>
                            <strong>PHP {{ number_format((float) $grandTotal, 2) }}</strong>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </form>
</div>
@endsection
