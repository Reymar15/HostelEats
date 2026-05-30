@extends('layouts.app')

@section('content')
    <section class="branch-menu-section">
        <div class="branch-banner">
            <img src="{{ $selectedBranch['banner'] }}" alt="{{ $selectedBranch['name'] }} banner" loading="lazy">
            <div class="branch-banner-content">
                <span class="branch-banner-logo">
                    <img src="{{ $selectedBranch['logo'] }}" alt="{{ $selectedBranch['name'] }} logo" loading="lazy">
                </span>
                <div>
                    <p>{{ $selectedBranch['status'] }}</p>
                    <h2>{{ $selectedBranch['name'] }}</h2>
                    <span>{{ $selectedBranch['description'] }}</span>
                </div>
            </div>
        </div>

        <div class="menu-grid branch-food-grid">
            @foreach ($selectedFoods as $food)
                @include('pages.partials.food-card', ['food' => $food])
            @endforeach
        </div>
    </section>

    <div class="branch-detail-actions">
        <a class="secondary-action" href="{{ route('branches.index') }}">Back to Branches</a>
        <a class="primary-action" href="{{ route('menu.index') }}">View All Menu</a>
    </div>
@endsection
