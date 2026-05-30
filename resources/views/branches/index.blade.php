@extends('layouts.app')

@section('content')
@php($branchList = collect($branches ?? []))
<div class="container">
    <div class="section-heading mb-4">
        <div>
            <div class="section-kicker">Branches</div>
            <h1 class="section-title mb-0">Choose your nearest kitchen</h1>
        </div>
        <a href="{{ url('/menu') }}" class="btn btn-brand rounded-pill">Browse menu</a>
    </div>

    <div class="row g-4">
        @forelse($branchList as $branch)
            <div class="col-md-6 col-lg-4">
                <div class="card branch-card h-100 border-0 shadow-sm">
                    <div class="branch-banner">
                        <i class="bi bi-shop"></i>
                    </div>
                    <div class="card-body">
                        <h2 class="h5">{{ data_get($branch, 'name', 'Branch') }}</h2>
                        <p class="text-muted mb-2">{{ data_get($branch, 'location', data_get($branch, 'address', 'Hostel campus area')) }}</p>
                        <div class="d-flex flex-wrap gap-2 mb-3 small">
                            <span class="chip">Open today</span>
                            <span class="chip">{{ data_get($branch, 'foods_count', data_get($branch, 'foods', collect())->count() ?: '5+') }} foods</span>
                        </div>
                        <a href="{{ url('/branches/' . data_get($branch, 'id')) }}" class="btn btn-outline-brand rounded-pill">View branch</a>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12">
                <div class="empty-state">
                    <h3 class="h5">No branches available</h3>
                    <p class="mb-0">Add branch records to start showing hostel kitchen options.</p>
                </div>
            </div>
        @endforelse
    </div>
</div>
@endsection