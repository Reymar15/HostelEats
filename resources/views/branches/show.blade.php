@extends('layouts.app')

@section('content')
@php
    $foods = collect(data_get($branch ?? null, 'foods', $foods ?? []));
@endphp

<div class="container">
    <div class="card border-0 shadow-sm mb-4 overflow-hidden">
        <div class="branch-hero p-4 p-lg-5">
            <div class="row align-items-center g-4">
                <div class="col-lg-8">
                    <div class="section-kicker text-white-75">Branch Details</div>
                    <h1 class="display-6 fw-bold text-white mb-2">{{ data_get($branch ?? null, 'name', 'Branch') }}</h1>
                    <p class="text-white-75 mb-0">{{ data_get($branch ?? null, 'location', data_get($branch ?? null, 'address', 'Fresh food close to your hostel.')) }}</p>
                </div>
                <div class="col-lg-4 text-lg-end">
                    <a href="{{ url('/menu') }}" class="btn btn-light rounded-pill px-4 fw-semibold">See menu items</a>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-4">
        <div class="col-lg-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body p-4">
                    <h2 class="h5 mb-3">Branch info</h2>
                    <div class="detail-card mb-3">
                        <div class="small text-muted">Address</div>
                        <div class="fw-semibold">{{ data_get($branch ?? null, 'address', data_get($branch ?? null, 'location', 'N/A')) }}</div>
                    </div>
                    <div class="detail-card mb-3">
                        <div class="small text-muted">Phone</div>
                        <div class="fw-semibold">{{ data_get($branch ?? null, 'phone', data_get($branch ?? null, 'contact', 'Available on request')) }}</div>
                    </div>
                    <div class="detail-card mb-3">
                        <div class="small text-muted">Hours</div>
                        <div class="fw-semibold">{{ data_get($branch ?? null, 'hours', '10:00 AM - 11:00 PM') }}</div>
                    </div>
                    <button type="button" class="btn btn-brand rounded-pill mt-2" data-cart-open>Go to cart</button>
                </div>
            </div>
        </div>

        <div class="col-lg-8">
            <div class="card border-0 shadow-sm">
                <div class="card-body p-4">
                    <div class="section-heading mb-3">
                        <div>
                            <div class="section-kicker">Foods</div>
                            <h2 class="h4 mb-0">Top items from this branch</h2>
                        </div>
                    </div>

                    <div class="row g-4">
                        @forelse($foods->take(5) as $food)
                            @php($image = data_get($food, 'image') ?: data_get($food, 'image_url') ?: 'https://images.unsplash.com/photo-1504674900247-0877df9cc836?auto=format&fit=crop&w=800&q=80')
                            <div class="col-md-6">
                                <div class="card food-card h-100 border-0 shadow-sm">
                                    <img src="{{ $image }}" class="card-img-top food-image" alt="{{ data_get($food, 'name', 'Food') }}">
                                    <div class="card-body d-flex flex-column">
                                        <div class="d-flex justify-content-between align-items-start gap-3 mb-2">
                                            <h3 class="h5 mb-0">{{ data_get($food, 'name', 'Food') }}</h3>
                                            <span class="price-tag">PHP {{ number_format((float) data_get($food, 'price', 0), 2) }}</span>
                                        </div>
                                        <p class="text-muted small mb-3 flex-grow-1">{{ data_get($food, 'description', 'Delicious and hostel-friendly.') }}</p>
                                        <form action="{{ url('/cart') }}" method="POST" class="mt-auto js-add-to-cart">
                                            @csrf
                                            <input type="hidden" name="food_id" value="{{ data_get($food, 'id') }}">
                                            <input type="hidden" name="quantity" value="1">
                                            <button class="btn btn-brand w-100 rounded-pill" type="submit">Add to Cart</button>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        @empty
                            <div class="col-12">
                                <div class="empty-state">
                                    <h3 class="h5 mb-2">No foods yet</h3>
                                    <p class="mb-0">Add foods in admin to show branch specials here.</p>
                                </div>
                            </div>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
