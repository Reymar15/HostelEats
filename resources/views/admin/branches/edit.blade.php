@extends('layouts.admin')

@section('title', 'Edit Branch')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="card border-0 shadow-sm">
            <div class="card-body p-4 p-lg-5">
                <form method="POST" action="{{ url('/admin/branches/' . data_get($branch, 'id')) }}">
                    @csrf
                    @method('PUT')
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label">Name</label>
                            <input type="text" name="name" class="form-control form-control-lg rounded-pill" value="{{ old('name', data_get($branch, 'name')) }}">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Location</label>
                            <input type="text" name="location" class="form-control form-control-lg rounded-pill" value="{{ old('location', data_get($branch, 'location')) }}">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Address</label>
                            <input type="text" name="address" class="form-control form-control-lg rounded-pill" value="{{ old('address', data_get($branch, 'address')) }}">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Phone</label>
                            <input type="text" name="phone" class="form-control form-control-lg rounded-pill" value="{{ old('phone', data_get($branch, 'phone')) }}">
                        </div>
                        <div class="col-12">
                            <label class="form-label">Hours</label>
                            <input type="text" name="hours" class="form-control form-control-lg rounded-pill" value="{{ old('hours', data_get($branch, 'hours')) }}">
                        </div>
                    </div>

                    <div class="d-flex gap-2 mt-4">
                        <button class="btn btn-brand rounded-pill px-4" type="submit">Update branch</button>
                        <a href="{{ url('/admin/branches') }}" class="btn btn-outline-brand rounded-pill px-4">Back</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection