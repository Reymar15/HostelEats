@extends('layouts.guest')

@section('content')
<div class="container py-5">
    <div class="section-heading mb-4">
        <div>
            <div class="section-kicker">Contact</div>
            <h1 class="section-title mb-0">Talk to the HostelEats team</h1>
        </div>
    </div>

    <div class="row g-4">
        <div class="col-lg-5">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body p-4">
                    <h2 class="h4 mb-3">Get in touch</h2>
                    <p class="text-muted">Questions about your order, branch timings, or food quality? Reach out anytime.</p>

                    <div class="info-list">
                        <div class="info-item">
                            <i class="bi bi-telephone"></i>
                            <div>
                                <div class="fw-semibold">Phone</div>
                                <div class="text-muted">+91 98765 43210</div>
                            </div>
                        </div>
                        <div class="info-item">
                            <i class="bi bi-envelope"></i>
                            <div>
                                <div class="fw-semibold">Email</div>
                                <div class="text-muted">support@hosteleats.test</div>
                            </div>
                        </div>
                        <div class="info-item">
                            <i class="bi bi-geo-alt"></i>
                            <div>
                                <div class="fw-semibold">Office</div>
                                <div class="text-muted">Campus food court, Hostel block A</div>
                            </div>
                        </div>
                    </div>

                    <div class="d-flex flex-wrap gap-2 mt-4">
                        <a href="{{ url('/menu') }}" class="btn btn-brand rounded-pill">Browse menu</a>
                        <a href="{{ url('/branches') }}" class="btn btn-outline-brand rounded-pill">View branches</a>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-7">
            <div class="card border-0 shadow-sm">
                <div class="card-body p-4 p-lg-5">
                    <h2 class="h4 mb-3">Send a message</h2>
                    <form>
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label">Your name</label>
                                <input type="text" class="form-control form-control-lg rounded-pill" placeholder="Enter your name">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Email address</label>
                                <input type="email" class="form-control form-control-lg rounded-pill" placeholder="you@example.com">
                            </div>
                            <div class="col-12">
                                <label class="form-label">Subject</label>
                                <input type="text" class="form-control form-control-lg rounded-pill" placeholder="How can we help?">
                            </div>
                            <div class="col-12">
                                <label class="form-label">Message</label>
                                <textarea rows="6" class="form-control rounded-4" placeholder="Write your message..."></textarea>
                            </div>
                            <div class="col-12">
                                <button type="button" class="btn btn-brand btn-lg rounded-pill px-4">Send message</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection