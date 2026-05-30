@extends('layouts.app')

@section('content')
@php
    $user = auth()->user();
    $orders = collect($recentOrders ?? $orders ?? []);
    $featuredBranches = collect($branches ?? []);
@endphp

<div class="container">
    <div class="row g-4">
        <div class="col-lg-8">
            <div class="welcome-panel p-4 p-lg-5 mb-4">
                <div class="d-flex flex-wrap justify-content-between align-items-center gap-3">
                    <div>
                        <div class="section-kicker">Welcome back</div>
                        <h2 class="display-6 fw-bold mb-2">{{ $user?->name ?? 'Hostel guest' }}</h2>
                        <p class="mb-0 text-muted">Track your latest orders, discover new dishes, and keep your cravings one tap away.</p>
                    </div>
                    <a href="{{ url('/menu') }}" class="btn btn-brand btn-lg rounded-pill px-4">Order now</a>
                </div>
            </div>

            <div class="row g-3 mb-4">
                <div class="col-md-4">
                    <div class="metric-card">
                        <div class="metric-label">Active cart</div>
                        <div class="metric-value">{{ $cartCount ?? 0 }}</div>
                        <div class="metric-note">Items ready for checkout</div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="metric-card">
                        <div class="metric-label">Orders placed</div>
                        <div class="metric-value">{{ $orders->count() }}</div>
                        <div class="metric-note">Order history this session</div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="metric-card">
                        <div class="metric-label">Branches nearby</div>
                        <div class="metric-value">{{ $featuredBranches->count() }}</div>
                        <div class="metric-note">More kitchens to explore</div>
                    </div>
                </div>
            </div>

            <div class="card shadow-sm border-0 mb-4">
                <div class="card-body p-4">
                    <div class="section-heading mb-3">
                        <div>
                            <div class="section-kicker">Recent Orders</div>
                            <h3 class="h4 mb-0">Your latest meals</h3>
                        </div>
                        <a href="{{ url('/orders') }}" class="btn btn-outline-brand btn-sm rounded-pill">View history</a>
                    </div>

                    <div class="list-group list-group-flush">
                        @forelse($orders->take(5) as $order)
                            <div class="list-group-item px-0">
                                <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
                                    <div>
                                        <div class="fw-semibold">Order #{{ data_get($order, 'id', '—') }}</div>
                                        <div class="small text-muted">{{ data_get($order, 'created_at', 'Recently placed') }}</div>
                                    </div>
                                    <div class="d-flex align-items-center gap-2">
                                        <span class="badge rounded-pill text-bg-warning">{{ ucfirst((string) data_get($order, 'status', 'pending')) }}</span>
                                        <span class="fw-bold">PHP {{ number_format((float) data_get($order, 'total', 0), 2) }}</span>
                                    </div>
                                </div>
                            </div>
                        @empty
                            <div class="empty-state">
                                <h4 class="h5">No orders yet</h4>
                                <p class="mb-0">Once you place your first meal order, it will appear here.</p>
                            </div>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="card shadow-sm border-0 mb-4">
                <div class="card-body p-4">
                    <div class="section-kicker">Quick Actions</div>
                    <div class="d-grid gap-2 mt-3">
                        <a href="{{ url('/menu') }}" class="btn btn-brand rounded-pill">Browse menu</a>
                        <a href="{{ url('/cart') }}" class="btn btn-outline-brand rounded-pill">Open cart</a>
                        <a href="{{ url('/branches') }}" class="btn btn-outline-brand rounded-pill">Find branches</a>
                        <a href="{{ url('/profile') }}" class="btn btn-dark rounded-pill">Profile settings</a>
                    </div>
                </div>
            </div>

            <div class="card shadow-sm border-0">
                <div class="card-body p-4">
                    <div class="section-kicker">Need a recommendation?</div>
                    <h3 class="h5">Study-night picks</h3>
                    <p class="text-muted mb-3">Choose warm, filling meals that travel well and keep you focused.</p>
                    <div class="d-flex flex-wrap gap-2">
                        <span class="chip">Pasta</span>
                        <span class="chip">Burgers</span>
                        <span class="chip">Rice bowls</span>
                        <span class="chip">Wraps</span>
                        <span class="chip">Snacks</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
