@extends('layouts.admin')

@section('title', 'Food Management')

@section('content')
@php($foods = collect($foods ?? []))
@php($branches = collect($branches ?? []))
@php($categories = collect($categories ?? []))

<div class="glass-card p-4 mb-4">
    <div class="section-heading mb-3">
        <div>
            <div class="section-kicker">Manage menu</div>
            <h2 class="h4 mb-0">Food Management</h2>
        </div>
        <button class="btn btn-brand rounded-pill" data-bs-toggle="modal" data-bs-target="#foodModal"><i class="bi bi-plus-lg me-1"></i>Add Food</button>
    </div>
    <div class="row g-3">
        <div class="col-lg-5">
            <div class="admin-search-control"><i class="bi bi-search"></i><input class="form-control" data-table-search="#foodsTable" placeholder="Search food name, category, branch"></div>
        </div>
        <div class="col-md-6 col-lg-3">
            <select class="form-select" data-filter-select="#foodsTable" data-filter-key="branch">
                <option value="">All branches</option>
                @foreach($branches as $branch)
                    <option value="{{ strtolower(data_get($branch, 'name')) }}">{{ data_get($branch, 'name') }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-6 col-lg-3">
            <select class="form-select" data-filter-select="#foodsTable" data-filter-key="category">
                <option value="">All categories</option>
                @foreach($categories as $category)
                    <option value="{{ strtolower($category) }}">{{ $category }}</option>
                @endforeach
            </select>
        </div>
    </div>
</div>

<div class="glass-card p-0 overflow-hidden">
    <div class="table-responsive admin-table-scroll">
        <table class="table align-middle admin-data-table mb-0" id="foodsTable">
            <thead>
                <tr>
                    <th>Food</th>
                    <th>Branch</th>
                    <th>Category</th>
                    <th>Stock</th>
                    <th>Availability</th>
                    <th class="text-end">Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach($foods as $food)
                    <tr data-search-row="{{ strtolower(data_get($food, 'name') . ' ' . data_get($food, 'branch') . ' ' . data_get($food, 'category')) }}" data-branch="{{ strtolower(data_get($food, 'branch')) }}" data-category="{{ strtolower(data_get($food, 'category')) }}">
                        <td>
                            <div class="d-flex align-items-center gap-3">
                                <img src="{{ data_get($food, 'image') }}" class="admin-thumb" alt="{{ data_get($food, 'name') }}">
                                <div>
                                    <div class="fw-semibold">{{ data_get($food, 'name') }}</div>
                                    <div class="small text-muted">Rs {{ number_format((float) data_get($food, 'price')) }} · {{ data_get($food, 'orders') }} orders</div>
                                </div>
                            </div>
                        </td>
                        <td>{{ data_get($food, 'branch') }}</td>
                        <td><span class="chip">{{ data_get($food, 'category') }}</span></td>
                        <td>
                            <span class="{{ data_get($food, 'stock') <= 5 ? 'text-danger fw-semibold' : 'text-muted' }}">{{ data_get($food, 'stock') }} left</span>
                        </td>
                        <td>
                            <label class="admin-switch">
                                <input type="checkbox" {{ data_get($food, 'status') === 'available' ? 'checked' : '' }}>
                                <span></span>
                            </label>
                        </td>
                        <td class="text-end">
                            <button class="btn btn-outline-brand btn-sm rounded-pill" data-bs-toggle="modal" data-bs-target="#foodModal"><i class="bi bi-pencil me-1"></i>Edit</button>
                            <button class="btn btn-outline-danger btn-sm rounded-pill" data-confirm-action><i class="bi bi-trash me-1"></i>Delete</button>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection
