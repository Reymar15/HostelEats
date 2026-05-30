@extends('layouts.app')

@section('content')
@php($user = auth()->user())
<div class="container">
    <div class="section-heading mb-4">
        <div>
            <div class="section-kicker">Profile</div>
            <h1 class="section-title mb-0">Your account details</h1>
        </div>
        <a href="{{ route('profile.edit') }}" class="btn btn-brand rounded-pill">Edit profile</a>
    </div>

    <div class="row g-4">
        <div class="col-lg-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body p-4 text-center">
                    <div class="profile-avatar mx-auto mb-3">{{ strtoupper(substr($user?->name ?? 'U', 0, 1)) }}</div>
                    <h2 class="h4 mb-1">{{ $user?->name ?? 'User' }}</h2>
                    <p class="text-muted mb-0">{{ $user?->email ?? '' }}</p>
                </div>
            </div>
        </div>

        <div class="col-lg-8">
            <div class="card border-0 shadow-sm">
                <div class="card-body p-4">
                    <h2 class="h4 mb-4">Profile information</h2>
                    <div class="row g-3">
                        <div class="col-md-6">
                            <div class="detail-card">
                                <div class="small text-muted">Name</div>
                                <div class="fw-semibold">{{ $user?->name ?? '—' }}</div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="detail-card">
                                <div class="small text-muted">Email</div>
                                <div class="fw-semibold">{{ $user?->email ?? '—' }}</div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="detail-card">
                                <div class="small text-muted">Phone</div>
                                <div class="fw-semibold">{{ $user?->phone ?? 'Not added' }}</div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="detail-card">
                                <div class="small text-muted">Joined</div>
                                <div class="fw-semibold">{{ optional($user?->created_at)->format('d M Y') ?? '—' }}</div>
                            </div>
                        </div>
                    </div>

                    <div class="d-flex flex-wrap gap-2 mt-4">
                        <a href="{{ url('/orders') }}" class="btn btn-outline-brand rounded-pill">View orders</a>
                        <a href="{{ url('/cart') }}" class="btn btn-outline-brand rounded-pill">Open cart</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection