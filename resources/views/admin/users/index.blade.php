@extends('layouts.admin')

@section('title', 'User Management')

@section('content')
@php($users = collect($users ?? []))

<div class="glass-card p-4 mb-4">
    <div class="section-heading mb-3">
        <div>
            <div class="section-kicker">Hostel accounts</div>
            <h2 class="h4 mb-0">User Management</h2>
        </div>
        <span class="admin-status-badge">{{ $users->where('status', 'active')->count() }} active users</span>
    </div>
    <div class="admin-search-control"><i class="bi bi-search"></i><input class="form-control" data-table-search="#usersTable" placeholder="Search user, email, hostel block, status"></div>
</div>

<div class="glass-card p-0 overflow-hidden">
    <div class="table-responsive admin-table-scroll">
        <table class="table align-middle admin-data-table mb-0" id="usersTable">
            <thead>
                <tr>
                    <th>User</th>
                    <th>Email</th>
                    <th>Hostel Block</th>
                    <th>Status</th>
                    <th class="text-end">Action</th>
                </tr>
            </thead>
            <tbody>
                @foreach($users as $user)
                    <tr data-search-row="{{ strtolower(data_get($user, 'name') . ' ' . data_get($user, 'email') . ' ' . data_get($user, 'hostel_block') . ' ' . data_get($user, 'status')) }}">
                        <td>
                            <div class="d-flex align-items-center gap-3">
                                <img src="{{ data_get($user, 'avatar') }}" class="admin-thumb rounded-circle" alt="{{ data_get($user, 'name') }}">
                                <div class="fw-semibold">{{ data_get($user, 'name') }}</div>
                            </div>
                        </td>
                        <td>{{ data_get($user, 'email') }}</td>
                        <td>{{ data_get($user, 'hostel_block') }}</td>
                        <td><span class="status-pill status-{{ data_get($user, 'status') }}">{{ ucfirst(data_get($user, 'status')) }}</span></td>
                        <td class="text-end">
                            <button class="btn btn-outline-danger btn-sm rounded-pill" data-confirm-action><i class="bi bi-person-x me-1"></i>Disable account</button>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection
