@extends('layouts.app')

@section('content')
<div class="container">
    <div class="section-heading mb-4">
        <div>
            <div class="section-kicker">Profile</div>
            <h1 class="section-title mb-0">Update your details</h1>
        </div>
    </div>

    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm">
                <div class="card-body p-4 p-lg-5">
                    <form method="POST" action="{{ route('profile.update') }}">
                        @csrf
                        @method('PATCH')

                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label">Name</label>
                                <input type="text" name="name" value="{{ old('name', auth()->user()->name) }}" class="form-control form-control-lg rounded-pill" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Email</label>
                                <input type="email" name="email" value="{{ old('email', auth()->user()->email) }}" class="form-control form-control-lg rounded-pill" required>
                            </div>
                            <div class="col-12">
                                <label class="form-label">Phone</label>
                                <input type="text" name="phone" value="{{ old('phone', auth()->user()->phone ?? '') }}" class="form-control form-control-lg rounded-pill" placeholder="Optional">
                            </div>
                        </div>

                        <div class="d-flex flex-wrap gap-2 mt-4">
                            <button type="submit" class="btn btn-brand rounded-pill px-4">Save changes</button>
                            <a href="{{ route('profile.show') }}" class="btn btn-outline-brand rounded-pill px-4">Cancel</a>
                        </div>
                    </form>

                    <hr class="my-4">

                    <form method="POST" action="{{ route('profile.destroy') }}" onsubmit="return confirm('Delete your account? This cannot be undone.');">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-outline-danger rounded-pill">Delete account</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection