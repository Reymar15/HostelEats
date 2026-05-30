@extends('layouts.admin')

@section('title', 'Edit Food')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="card border-0 shadow-sm">
            <div class="card-body p-4 p-lg-5">
                <form method="POST" action="{{ url('/admin/foods/' . data_get($food, 'id')) }}">
                    @csrf
                    @method('PUT')
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label">Name</label>
                            <input type="text" name="name" class="form-control form-control-lg rounded-pill" value="{{ old('name', data_get($food, 'name')) }}">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Price</label>
                            <input type="number" step="0.01" name="price" class="form-control form-control-lg rounded-pill" value="{{ old('price', data_get($food, 'price')) }}">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Branch ID</label>
                            <input type="text" name="branch_id" class="form-control form-control-lg rounded-pill" value="{{ old('branch_id', data_get($food, 'branch_id')) }}">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Image URL</label>
                            <input type="url" name="image" class="form-control form-control-lg rounded-pill" value="{{ old('image', data_get($food, 'image')) }}">
                        </div>
                        <div class="col-12">
                            <label class="form-label">Description</label>
                            <textarea name="description" class="form-control rounded-4" rows="5">{{ old('description', data_get($food, 'description')) }}</textarea>
                        </div>
                    </div>

                    <div class="d-flex gap-2 mt-4">
                        <button class="btn btn-brand rounded-pill px-4" type="submit">Update food</button>
                        <a href="{{ url('/admin/foods') }}" class="btn btn-outline-brand rounded-pill px-4">Back</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection