@extends('layouts.guest')

@section('content')
@php
    $heroFeaturedFoods = collect($featuredFoods ?? $foods ?? []);
    $popularBranches = collect($popularBranches ?? $branches ?? []);
@endphp

<section class="hero-section py-5">
    <div class="container py-4">
        <div class="row align-items-center g-5">
            <div class="col-lg-6">
                <span class="badge rounded-pill text-bg-light text-orange fw-semibold px-3 py-2 mb-3">Fresh hostel meals, delivered fast</span>
                <h1 class="display-4 fw-black lh-1 text-white mb-3">Crave it. Order it. Eat it. Repeat.</h1>
                <p class="lead text-white-75 mb-4">Discover nearby branches, browse daily specials, and checkout in a few taps with a Bootstrap-styled experience built for hostel life.</p>

                <form action="{{ url('/menu') }}" method="GET" class="search-box mb-4">
                    <div class="input-group input-group-lg">
                        <span class="input-group-text bg-white border-0"><i class="bi bi-search text-orange"></i></span>
                        <input type="search" name="q" class="form-control border-0" placeholder="Search dishes, branches, or cravings...">
                        <button class="btn btn-brand px-4" type="submit">Search menu</button>
                    </div>
                </form>

                <div class="d-flex flex-wrap gap-3">
                    <a href="{{ url('/menu') }}" class="btn btn-light btn-lg rounded-pill px-4 fw-semibold">Browse Menu</a>
                    <a href="{{ url('/branches') }}" class="btn btn-outline-light btn-lg rounded-pill px-4 fw-semibold">Explore Branches</a>
                </div>

                <div class="d-flex flex-wrap gap-4 mt-4 text-white-75 small">
                    <div><i class="bi bi-check-circle-fill me-1 text-warning"></i>5-star comfort food</div>
                    <div><i class="bi bi-check-circle-fill me-1 text-warning"></i>Fast checkout</div>
                    <div><i class="bi bi-check-circle-fill me-1 text-warning"></i>Hostel-friendly pricing</div>
                </div>
            </div>

            <div class="col-lg-6">
                <div class="hero-showcase card shadow-lg border-0">
                    <div class="card-body p-4 p-lg-5">
                        <div class="row g-3">
                            <div class="col-sm-6">
                                <div class="stat-card">
                                    <div class="stat-icon"><i class="bi bi-basket"></i></div>
                                    <div class="fw-bold fs-4">{{ $heroFeaturedFoods->count() ?: '24' }}</div>
                                    <div class="small text-muted">Featured dishes</div>
                                </div>
                            </div>
                            <div class="col-sm-6">
                                <div class="stat-card">
                                    <div class="stat-icon"><i class="bi bi-shop"></i></div>
                                    <div class="fw-bold fs-4">{{ $popularBranches->count() ?: '12' }}</div>
                                    <div class="small text-muted">Popular branches</div>
                                </div>
                            </div>
                            <div class="col-12">
                                <div class="promo-panel">
                                    <div class="d-flex align-items-center justify-content-between">
                                        <div>
                                            <div class="text-uppercase small text-muted fw-semibold">Today's special</div>
                                            <div class="fw-bold fs-4 mb-1">Creamy pasta night</div>
                                            <p class="text-muted mb-0">Warm, rich, and ready for your late-night study sessions.</p>
                                        </div>
                                        <div class="promo-badge">30% Off</div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="py-5">
    <div class="container">
        <div class="section-heading mb-4">
            <div>
                <div class="section-kicker">Featured Foods</div>
                <h2 class="section-title">Favorites everyone keeps ordering</h2>
            </div>
            <a href="{{ url('/menu') }}" class="btn btn-outline-brand rounded-pill">View all</a>
        </div>

        <div class="row g-4">
            @forelse($heroFeaturedFoods->take(6) as $food)
                @php($image = data_get($food, 'image') ?: data_get($food, 'image_url') ?: 'https://images.unsplash.com/photo-1504674900247-0877df9cc836?auto=format&fit=crop&w=800&q=80')
                <div class="col-md-6 col-lg-4">
                    <div class="card food-card h-100 border-0 shadow-sm">
                        <img src="{{ $image }}" class="card-img-top food-image" alt="{{ data_get($food, 'name', 'Food') }}">
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-start gap-3 mb-2">
                                <h3 class="h5 mb-0">{{ data_get($food, 'name', 'Signature Meal') }}</h3>
                                <span class="price-tag">PHP {{ number_format((float) data_get($food, 'price', 0), 2) }}</span>
                            </div>
                            <p class="text-muted small mb-3">{{ data_get($food, 'description', 'A comforting favorite prepared with fresh ingredients.') }}</p>
                            <form action="{{ url('/cart') }}" method="POST" class="d-flex gap-2 js-add-to-cart">
                                @csrf
                                <input type="hidden" name="food_id" value="{{ data_get($food, 'id') }}">
                                <input type="hidden" name="quantity" value="1">
                                <button type="submit" class="btn btn-brand flex-grow-1 rounded-pill">Add to Cart</button>
                            </form>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-12">
                    <div class="empty-state">
                        <h3 class="h5 mb-2">No featured foods yet</h3>
                        <p class="mb-0">Once the menu is seeded, the freshest hostel dishes will appear here.</p>
                    </div>
                </div>
            @endforelse
        </div>
    </div>
</section>

<section class="py-5 bg-white">
    <div class="container">
        <div class="section-heading mb-4">
            <div>
                <div class="section-kicker">Popular Branches</div>
                <h2 class="section-title">Nearby kitchens you can trust</h2>
            </div>
            <a href="{{ url('/branches') }}" class="btn btn-outline-brand rounded-pill">Explore branches</a>
        </div>

        <div class="row g-4">
            @forelse($popularBranches->take(4) as $branch)
                <div class="col-md-6 col-lg-3">
                    <div class="card branch-card h-100 border-0 shadow-sm">
                        <div class="branch-banner">
                            <i class="bi bi-shop"></i>
                        </div>
                        <div class="card-body">
                            <h3 class="h5">{{ data_get($branch, 'name', 'Branch') }}</h3>
                            <p class="text-muted small mb-3">{{ data_get($branch, 'location', data_get($branch, 'address', 'Close by and ready to serve.')) }}</p>
                            <a href="{{ url('/branches/' . data_get($branch, 'id')) }}" class="btn btn-sm btn-brand rounded-pill">View branch</a>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-12">
                    <div class="empty-state">
                        <h3 class="h5 mb-2">No branches available yet</h3>
                        <p class="mb-0">Add your hostel partner branches and they will appear here.</p>
                    </div>
                </div>
            @endforelse
        </div>
    </div>
</section>
@endsection
