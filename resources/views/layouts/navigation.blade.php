<nav class="navbar navbar-expand-lg navbar-light navbar-card border-bottom sticky-top">
    <div class="container">
        <a class="navbar-brand fw-bold d-flex align-items-center gap-2" href="{{ url('/') }}">
            <span class="brand-mark">H</span>
            <span>HostelEats</span>
        </a>

        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#appNav" aria-controls="appNav" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="appNav">
            <ul class="navbar-nav me-auto mb-2 mb-lg-0 gap-lg-1">
                <li class="nav-item">
                    <a class="nav-link {{ request()->is('/') ? 'active' : '' }}" href="{{ url('/') }}">Home</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->is('menu*') ? 'active' : '' }}" href="{{ url('/menu') }}">Menu</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->is('branches*') ? 'active' : '' }}" href="{{ url('/branches') }}">Branches</a>
                </li>
                <li class="nav-item">
                    <button type="button" class="nav-link cart-nav-button {{ request()->is('cart*') ? 'active' : '' }}" data-cart-open>
                        Cart
                        <span class="cart-badge {{ collect(session('cart', []))->sum(fn ($item) => (int) data_get($item, 'quantity', 0)) ? '' : 'is-empty' }}" data-cart-count>
                            {{ collect(session('cart', []))->sum(fn ($item) => (int) data_get($item, 'quantity', 0)) }}
                        </span>
                    </button>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->is('orders*') ? 'active' : '' }}" href="{{ url('/orders') }}">Orders</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->is('order-history') ? 'active' : '' }}" href="{{ url('/order-history') }}">History</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->is('contact') ? 'active' : '' }}" href="{{ url('/contact') }}">Contact</a>
                </li>
            </ul>

            <div class="d-flex align-items-center gap-2">
                @auth
                    @php
                        $user = auth()->user();
                        $isAdmin = (bool) (data_get($user, 'is_admin') || data_get($user, 'role') === 'admin' || data_get($user, 'type') === 'admin');
                    @endphp

                    <a class="btn btn-outline-brand btn-sm rounded-pill" href="{{ url('/profile') }}">
                        <i class="bi bi-person-circle me-1"></i>Profile
                    </a>
                    @if ($isAdmin)
                        <a class="btn btn-brand btn-sm rounded-pill" href="{{ url('/admin') }}">
                            <i class="bi bi-speedometer2 me-1"></i>Admin
                        </a>
                    @else
                        <a class="btn btn-brand btn-sm rounded-pill" href="{{ url('/dashboard') }}">
                            <i class="bi bi-grid me-1"></i>Dashboard
                        </a>
                    @endif
                    <form method="POST" action="{{ route('logout') }}" class="ms-1">
                        @csrf
                        <button type="submit" class="btn btn-dark btn-sm rounded-pill px-3">
                            <i class="bi bi-box-arrow-right me-1"></i>Logout
                        </button>
                    </form>
                @else
                    <a class="btn btn-outline-brand btn-sm rounded-pill" href="{{ route('login') }}">Log in</a>
                    @if (Route::has('register'))
                        <a class="btn btn-brand btn-sm rounded-pill" href="{{ route('register') }}">Register</a>
                    @endif
                @endauth
            </div>
        </div>
    </div>
</nav>
