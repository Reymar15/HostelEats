<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'HostelEats') }}</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('styles')
</head>
<body class="guest-shell bg-cream">
    <div class="min-vh-100 d-flex flex-column">
        <nav class="navbar navbar-expand-lg navbar-dark navbar-hero sticky-top">
            <div class="container">
                <a class="navbar-brand fw-bold d-flex align-items-center gap-2" href="{{ url('/') }}">
                    <span class="brand-mark">H</span>
                    <span>HostelEats</span>
                </a>
                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#guestNav" aria-controls="guestNav" aria-expanded="false" aria-label="Toggle navigation">
                    <span class="navbar-toggler-icon"></span>
                </button>
                <div class="collapse navbar-collapse" id="guestNav">
                    <ul class="navbar-nav ms-auto align-items-lg-center gap-lg-2">
                        <li class="nav-item"><a class="nav-link {{ request()->is('/') ? 'active' : '' }}" href="{{ url('/') }}">Home</a></li>
                        <li class="nav-item"><a class="nav-link {{ request()->is('menu*') ? 'active' : '' }}" href="{{ url('/menu') }}">Menu</a></li>
                        <li class="nav-item"><a class="nav-link {{ request()->is('branches*') ? 'active' : '' }}" href="{{ url('/branches') }}">Branches</a></li>
                        <li class="nav-item"><a class="nav-link {{ request()->is('contact') ? 'active' : '' }}" href="{{ url('/contact') }}">Contact</a></li>
                        @if (Route::has('login'))
                            @auth
                                <li class="nav-item">
                                    <a class="btn btn-light btn-sm rounded-pill px-3" href="{{ url('/dashboard') }}">Dashboard</a>
                                </li>
                            @else
                                <li class="nav-item">
                                    <a class="btn btn-outline-light btn-sm rounded-pill px-3" href="{{ route('login') }}">Log in</a>
                                </li>
                                @if (Route::has('register'))
                                    <li class="nav-item">
                                        <a class="btn btn-brand btn-sm rounded-pill px-3" href="{{ route('register') }}">Register</a>
                                    </li>
                                @endif
                            @endauth
                        @endif
                    </ul>
                </div>
            </div>
        </nav>

        <main class="flex-grow-1">
            {{ $slot ?? '' }}
            @yield('content')
        </main>

        <footer class="site-footer mt-auto">
            <div class="container py-4">
                <div class="row g-4">
                    <div class="col-md-6">
                        <div class="d-flex align-items-center gap-2 mb-2">
                            <div class="brand-mark">H</div>
                            <div class="fw-bold fs-5 text-white">HostelEats</div>
                        </div>
                        <p class="text-white-50 mb-0">Creamy comfort food, curated branches, and a smooth ordering flow for hostel residents.</p>
                    </div>
                    <div class="col-md-3">
                        <div class="text-uppercase small text-white-50 mb-2">Quick Links</div>
                        <ul class="list-unstyled mb-0 small">
                            <li><a class="footer-link" href="{{ url('/menu') }}">Menu</a></li>
                            <li><a class="footer-link" href="{{ url('/cart') }}">Cart</a></li>
                            <li><a class="footer-link" href="{{ url('/orders') }}">Orders</a></li>
                        </ul>
                    </div>
                    <div class="col-md-3">
                        <div class="text-uppercase small text-white-50 mb-2">Support</div>
                        <ul class="list-unstyled mb-0 small">
                            <li><a class="footer-link" href="{{ url('/contact') }}">Contact</a></li>
                            <li><a class="footer-link" href="{{ url('/profile') }}">Profile</a></li>
                            <li><a class="footer-link" href="{{ url('/dashboard') }}">Dashboard</a></li>
                        </ul>
                    </div>
                </div>
            </div>
        </footer>
    </div>

    @auth
        @include('partials.cart-sidebar')
    @endauth

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    @stack('scripts')
</body>
</html>
