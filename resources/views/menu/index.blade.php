@extends('layouts.app')

@section('content')
@php
    $branchCollection = collect($branches ?? []);
@endphp

<div class="container">
    <div class="section-heading mb-4">
        <div>
            <div class="section-kicker">Menu</div>
            <h1 class="section-title mb-0">Five favorites from every branch</h1>
        </div>
        <div class="d-flex gap-2">
            <button type="button" class="btn btn-outline-brand rounded-pill" data-cart-open>View cart</button>
            <a href="{{ url('/branches') }}" class="btn btn-brand rounded-pill">Explore branches</a>
        </div>
    </div>

    <form action="{{ url('/menu') }}" method="GET" class="search-box mb-4">
        <div class="input-group input-group-lg">
            <span class="input-group-text bg-white border-0"><i class="bi bi-search text-orange"></i></span>
            <input type="search" name="q" class="form-control border-0" value="{{ request('q') }}" placeholder="Search foods, branches, or cravings...">
            <button class="btn btn-brand px-4" type="submit">Search</button>
        </div>
    </form>

    @forelse($branchCollection as $branch)
        @php
            $foods = collect(data_get($branch, 'foods', []))->take(5);
        @endphp

        <div class="card border-0 shadow-sm mb-4 overflow-hidden">
            <div class="card-header bg-white border-0 py-3 px-4 d-flex justify-content-between align-items-center flex-wrap gap-2">
                <div>
                    <h2 class="h4 mb-1">{{ data_get($branch, 'name', 'Branch') }}</h2>
                    <div class="text-muted small">{{ data_get($branch, 'location', data_get($branch, 'address', 'Campus area')) }}</div>
                </div>
                <a href="{{ url('/branches/' . data_get($branch, 'id')) }}" class="btn btn-outline-brand btn-sm rounded-pill">Branch details</a>
            </div>

            <div class="card-body p-4">
                <div class="row g-4">
                    @forelse($foods as $food)
                        @php($image = data_get($food, 'image') ?: data_get($food, 'image_url') ?: 'https://images.unsplash.com/photo-1473093295043-cdd812d0e601?auto=format&fit=crop&w=800&q=80')
                        <div class="col-md-6 col-lg-4">
                            <div class="card food-card h-100 border-0 shadow-sm">
                                <img src="{{ $image }}" class="card-img-top food-image" alt="{{ data_get($food, 'name', 'Food') }}">
                                <div class="card-body d-flex flex-column">
                                    <div class="d-flex justify-content-between align-items-start gap-3 mb-2">
                                        <h3 class="h5 mb-0">{{ data_get($food, 'name', 'Signature dish') }}</h3>
                                        <span class="price-tag">PHP {{ number_format((float) data_get($food, 'price', 0), 2) }}</span>
                                    </div>
                                    <p class="text-muted small mb-3 flex-grow-1">{{ data_get($food, 'description', 'Freshly prepared and perfect for hostel evenings.') }}</p>
                                    <form action="{{ url('/cart') }}" method="POST" class="mt-auto js-add-to-cart">
                                        @csrf
                                        <input type="hidden" name="food_id" value="{{ data_get($food, 'id') }}">
                                        <input type="hidden" name="quantity" value="1">
                                        <button type="submit" class="btn btn-brand w-100 rounded-pill">
                                            <i class="bi bi-bag-plus me-1"></i>Add to Cart
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    @empty
                        <div class="col-12">
                            <div class="empty-state">
                                <h3 class="h5 mb-2">No foods listed for this branch</h3>
                                <p class="mb-0">Branch foods will appear here once they are created in admin.</p>
                            </div>
                        </div>
                    @endforelse
                </div>
            </div>
        </div>
    @empty
        <div class="empty-state">
            <h3 class="h5 mb-2">Menu is empty right now</h3>
            <p class="mb-0">Add branches and foods to start serving hostel favorites.</p>
        </div>
    @endforelse
</div>
@endsection
