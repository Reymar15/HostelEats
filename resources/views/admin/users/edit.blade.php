@extends('layouts.admin')

@section('title', 'Edit User')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="card border-0 shadow-sm">
            <div class="card-body p-4 p-lg-5">
                <form method="POST" action="{{ url('/admin/users/' . data_get($user, 'id')) }}">
                    @csrf
                    @method('PUT')

                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label">Name</label>
                            <input type="text" name="name" class="form-control form-control-lg rounded-pill" value="{{ old('name', data_get($user, 'name')) }}">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Email</label>
                            <input type="email" name="email" class="form-control form-control-lg rounded-pill" value="{{ old('email', data_get($user, 'email')) }}">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Role</label>
                            <select name="role" class="form-select form-select-lg rounded-pill">
                                <option value="user" @selected(old('role', data_get($user, 'role')) === 'user')>User</option>
                                <option value="admin" @selected(old('role', data_get($user, 'role')) === 'admin')>Admin</option>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Status</label>
                            <select name="status" class="form-select form-select-lg rounded-pill">
                                <option value="active">Active</option>
                                <option value="disabled">Disabled</option>
                            </select>
                        </div>
                    </div>

                    <div class="d-flex flex-wrap gap-2 mt-4">
                        <button type="submit" class="btn btn-brand rounded-pill px-4">Save changes</button>
                        <a href="{{ url('/admin/users') }}" class="btn btn-outline-brand rounded-pill px-4">Back</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection