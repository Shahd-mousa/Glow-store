<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Glow Store - Skincare & Beauty</title>
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <!-- Custom CSS -->
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>

    <!-- Navigation -->
    <nav class="navbar navbar-expand-lg navbar-light fixed-top glow-nav shadow-sm">
        <div class="container">
            <a class="navbar-brand fw-bold" href="{{ route('home') }}">
                <i class="bi bi-stars text-primary"></i> Glow Store
            </a>
            <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#navbarContent">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarContent">
                <ul class="navbar-nav ms-auto mb-2 mb-lg-0 align-items-lg-center">
                    <li class="nav-item">
                        <a class="nav-link nav-hover {{ request()->is('/') ? 'active' : '' }}" href="{{ route('home') }}">Home</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link nav-hover {{ request()->is('category/skincare') ? 'active' : '' }}" href="{{ route('category.show', 'skincare') }}">Skincare</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link nav-hover {{ request()->is('category/body-care') ? 'active' : '' }}" href="{{ route('category.show', 'body-care') }}">Body Care</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link nav-hover {{ request()->is('category/makeup') ? 'active' : '' }}" href="{{ route('category.show', 'makeup') }}">Makeup</a>
                    </li>
                </ul>
                <form class="d-flex ms-lg-3 mt-3 mt-lg-0" action="{{ route('home') }}#products" method="GET">
                    <div class="input-group">
                        <input class="form-control rounded-start-pill py-2 shadow-sm border-light" type="search" name="search" placeholder="Search skincare, body care..." aria-label="Search" value="{{ request('search') }}">
                        <button class="btn btn-primary rounded-end-pill px-3 shadow-none" type="submit"><i class="bi bi-search"></i></button>
                    </div>
                </form>
                <div class="d-flex align-items-center ms-lg-3 mt-3 mt-lg-0">
                    <button class="btn btn-outline-primary d-flex align-items-center gap-2 cart-btn rounded-pill border-0 shadow-sm" data-bs-toggle="offcanvas" data-bs-target="#cartOffcanvas">
                        <i class="bi bi-cart3"></i>
                        <span class="cart-count badge bg-primary text-white rounded-pill">0</span>
                    </button>
                </div>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <main class="content-wrapper">
        @yield('content')
    </main>

    <!-- Footer -->
    <footer class="glow-footer text-center py-4 mt-5">
        <div class="container">
            <p class="mb-0 text-muted">&copy; 2026 Glow Store. All rights reserved.</p>
        </div>
    </footer>

    <!-- Cart Offcanvas -->
    <div class="offcanvas offcanvas-end shadow" tabindex="-1" id="cartOffcanvas" aria-labelledby="cartOffcanvasLabel">
        <div class="offcanvas-header border-bottom">
            <h5 class="offcanvas-title fw-bold" id="cartOffcanvasLabel">Your Cart</h5>
            <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Close"></button>
        </div>
        <div class="offcanvas-body d-flex flex-column">
            <!-- Cart Items List -->
            <ul id="cartItems" class="list-group list-group-flush flex-grow-1 overflow-auto mb-3">
                <!-- Items will be injected by JS here -->
                <div class="text-center text-muted my-auto cart-empty-msg">
                    <i class="bi bi-bag-x fs-1"></i>
                    <p class="mt-2">Your cart is empty</p>
                </div>
            </ul>
            
            <!-- Cart Total & Checkout -->
            <div class="border-top pt-3 mt-auto">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <span class="fw-bold text-muted">Total:</span>
                    <span class="fs-4 fw-bold text-primary" id="cartTotal">$0.00</span>
                </div>
                <a href="{{ route('checkout') }}" class="btn btn-primary w-100 py-2 fw-semibold checkout-btn d-none">
                    Proceed to Checkout
                </a>
            </div>
        </div>
    </div>

    <!-- Bootstrap JS Bundle -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Global asset helper for image fallbacks if needed, though unneeded right now
        const APP_URL = "{{ url('/') }}";
    </script>
    <!-- Custom JS -->
    <script src="{{ asset('js/script.js') }}"></script>
</body>
</html>
