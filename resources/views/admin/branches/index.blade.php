@extends('layouts.admin')

@section('title', 'Branch Management')

@section('content')
@php($branches = collect($branches ?? []))

<div class="glass-card p-4 mb-4">
    <div class="section-heading mb-3">
        <div>
            <div class="section-kicker">Kitchen network</div>
            <h2 class="h4 mb-0">Branch Management</h2>
        </div>
        <button class="btn btn-brand rounded-pill" data-bs-toggle="modal" data-bs-target="#branchModal"><i class="bi bi-plus-lg me-1"></i>Add Branch</button>
    </div>
    <div class="admin-search-control"><i class="bi bi-search"></i><input class="form-control" data-table-search="#branchesTable" placeholder="Search branches, hostel blocks, status"></div>
</div>

<div class="glass-card p-0 overflow-hidden">
    <div class="table-responsive admin-table-scroll">
        <table class="table align-middle admin-data-table mb-0" id="branchesTable">
            <thead>
                <tr>
                    <th>Branch</th>
                    <th>Contact</th>
                    <th>Foods</th>
                    <th>Status</th>
                    <th>Logo Upload</th>
                    <th class="text-end">Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach($branches as $branch)
                    <tr data-search-row="{{ strtolower(data_get($branch, 'name') . ' ' . data_get($branch, 'address') . ' ' . data_get($branch, 'status')) }}">
                        <td>
                            <div class="d-flex align-items-center gap-3">
                                <img src="{{ data_get($branch, 'logo') }}" class="admin-thumb rounded-circle" alt="{{ data_get($branch, 'name') }}">
                                <div>
                                    <div class="fw-semibold">{{ data_get($branch, 'name') }}</div>
                                    <div class="small text-muted">{{ data_get($branch, 'address') }}</div>
                                </div>
                            </div>
                        </td>
                        <td>
                            <div>{{ data_get($branch, 'phone') }}</div>
                            <div class="small text-muted">{{ data_get($branch, 'email') }}</div>
                        </td>
                        <td>{{ data_get($branch, 'foods_count') }}</td>
                        <td><span class="status-pill status-{{ data_get($branch, 'status') }}">{{ ucfirst(data_get($branch, 'status')) }}</span></td>
                        <td><input class="form-control form-control-sm" type="file"></td>
                        <td class="text-end">
                            <button class="btn btn-outline-brand btn-sm rounded-pill" data-bs-toggle="modal" data-bs-target="#branchModal"><i class="bi bi-pencil me-1"></i>Edit</button>
                            <button class="btn btn-outline-danger btn-sm rounded-pill" data-confirm-action><i class="bi bi-trash me-1"></i>Delete</button>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection
