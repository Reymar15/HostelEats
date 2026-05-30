@extends('layouts.admin')

@section('title', 'Settings')

@section('content')
<div class="row g-4">
    <div class="col-lg-7">
        <div class="glass-card p-4 mb-4">
            <div class="section-kicker">Appearance</div>
            <h2 class="h5 mb-3">System theme</h2>
            <div class="d-flex align-items-center justify-content-between gap-3 py-2">
                <div>
                    <div class="fw-semibold">Dark mode</div>
                    <div class="small text-muted">Switch admin pages to a darker workspace.</div>
                </div>
                <label class="admin-switch">
                    <input type="checkbox" data-dark-mode>
                    <span></span>
                </label>
            </div>
            <hr>
            <label class="form-label fw-semibold">Theme color</label>
            <div class="d-flex align-items-center gap-3">
                <input type="color" class="form-control form-control-color" value="#f97316" data-theme-color>
                <span class="small text-muted">Applies to buttons, badges, and focus states.</span>
            </div>
        </div>

        <div class="glass-card p-4">
            <div class="section-kicker">Security</div>
            <h2 class="h5 mb-3">Change admin password</h2>
            <div class="row g-3">
                <div class="col-md-6"><input type="password" class="form-control" placeholder="Current password"></div>
                <div class="col-md-6"><input type="password" class="form-control" placeholder="New password"></div>
                <div class="col-12"><input type="password" class="form-control" placeholder="Confirm new password"></div>
                <div class="col-12"><button class="btn btn-brand rounded-pill">Update password</button></div>
            </div>
        </div>
    </div>

    <div class="col-lg-5">
        <div class="glass-card p-4">
            <div class="section-kicker">Notifications</div>
            <h2 class="h5 mb-3">Alert preferences</h2>
            @foreach(['New order alerts', 'Low stock alerts', 'Daily revenue report', 'Branch status changes'] as $setting)
                <div class="d-flex align-items-center justify-content-between gap-3 py-3 border-bottom">
                    <div class="fw-semibold">{{ $setting }}</div>
                    <label class="admin-switch">
                        <input type="checkbox" checked>
                        <span></span>
                    </label>
                </div>
            @endforeach
        </div>
    </div>
</div>
@endsection
