@extends('layouts.admin')

@section('title', 'Analytics')

@section('content')
<div class="row g-4">
    <div class="col-lg-6">
        <div class="glass-card p-4">
            <div class="section-kicker">Volume</div>
            <h2 class="h5 mb-3">Daily orders</h2>
            <canvas id="dailyOrdersChart" height="150"></canvas>
        </div>
    </div>
    <div class="col-lg-6">
        <div class="glass-card p-4">
            <div class="section-kicker">Sales</div>
            <h2 class="h5 mb-3">Revenue analytics</h2>
            <canvas id="revenueChart" height="150"></canvas>
        </div>
    </div>
    <div class="col-lg-6">
        <div class="glass-card p-4">
            <div class="section-kicker">Menu</div>
            <h2 class="h5 mb-3">Most ordered foods</h2>
            <canvas id="foodsChart" height="170"></canvas>
        </div>
    </div>
    <div class="col-lg-6">
        <div class="glass-card p-4">
            <div class="section-kicker">Branches</div>
            <h2 class="h5 mb-3">Top branches</h2>
            <canvas id="branchesChart" height="170"></canvas>
        </div>
    </div>
</div>

@push('scripts')
<script>
    window.dashboardCharts = @json($analytics);
</script>
@endpush
@endsection
