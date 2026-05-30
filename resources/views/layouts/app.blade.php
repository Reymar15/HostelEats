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
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-9ndCyUa6mY5Y8n0B3QzFQ6b4w+oQ1pA7M7z5c5l5q5z5Yx3f0eV0DgJp3C2u7kC2F" crossorigin="anonymous">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('styles')
</head>
<body class="app-shell bg-cream">
    <div class="min-vh-100 d-flex flex-column">
        @include('layouts.navigation')

        @isset($header)
            <div class="bg-white border-bottom">
                <div class="container py-4">
                    {{ $header }}
                </div>
            </div>
        @endisset

        <main class="flex-grow-1 py-4">
            {{ $slot ?? '' }}
            @yield('content')
        </main>

        <footer class="site-footer mt-auto">
            <div class="container py-4">
                <div class="row g-4 align-items-center">
                    <div class="col-md-6">
                        <div class="d-flex align-items-center gap-2">
                            <div class="brand-mark">H</div>
                            <div>
                                <div class="fw-bold fs-5">HostelEats</div>
                                <div class="text-white-50 small">Good food for hostel life.</div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6 text-md-end">
                        <div class="small text-white-50">Fresh meals, fast checkout, and friendly service.</div>
                    </div>
                </div>
            </div>
        </footer>
    </div>

    @auth
        @include('partials.cart-sidebar')
    @endauth

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
    @stack('scripts')
</body>
</html>
