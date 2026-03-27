@extends('layouts.app')

@section('content')
<div class="container-fluid px-lg-4 pb-5 pt-4" style="margin-top: 80px;">
    
    <!-- Breadcrumb -->
    <nav aria-label="breadcrumb" class="mb-4">
        <ol class="breadcrumb bg-white p-3 rounded-2 shadow-sm border mb-0">
            <li class="breadcrumb-item"><a href="{{ route('home') }}" class="text-decoration-none text-muted">Home</a></li>
            <li class="breadcrumb-item active fw-bold text-dark" aria-current="page">{{ $categoryName }}</li>
        </ol>
    </nav>

    <div class="row">
        <!-- Dashboard / Sidebar -->
        <aside class="col-lg-2 d-none d-lg-block mb-4">
            <div class="category-dashboard p-3 bg-white rounded-2 shadow-sm border h-100">
                <h6 class="fw-bold mb-3 text-uppercase" style="font-size: 0.8rem; color: #7e859b;">Categories</h6>
                <ul class="nav flex-column mb-4 category-list" style="font-size: 0.9rem;">
                    <li class="nav-item mb-1"><a class="nav-link text-dark py-1 px-2 rounded" href="{{ route('home') }}">All Products</a></li>
                    <li class="nav-item mb-1"><a class="nav-link text-dark py-1 px-2 rounded {{ request()->is('category/skincare') ? 'fw-bold bg-light' : '' }}" href="{{ route('category.show', 'skincare') }}">Skincare</a></li>
                    <li class="nav-item mb-1"><a class="nav-link text-dark py-1 px-2 rounded {{ request()->is('category/body-care') ? 'fw-bold bg-light' : '' }}" href="{{ route('category.show', 'body-care') }}">Body Care</a></li>
                    <li class="nav-item mb-1"><a class="nav-link text-dark py-1 px-2 rounded {{ request()->is('category/makeup') ? 'fw-bold bg-light' : '' }}" href="{{ route('category.show', 'makeup') }}">Makeup</a></li>
                    <li class="nav-item mb-1"><a class="nav-link text-dark py-1 px-2 rounded {{ request()->is('category/electronics') ? 'fw-bold bg-light' : '' }}" href="{{ route('category.show', 'electronics') }}">Electronics</a></li>
                    <li class="nav-item mb-1"><a class="nav-link text-dark py-1 px-2 rounded {{ request()->is('category/fashion') ? 'fw-bold bg-light' : '' }}" href="{{ route('category.show', 'fashion') }}">Fashion</a></li>
                    <li class="nav-item mb-1"><a class="nav-link text-dark py-1 px-2 rounded {{ request()->is('category/fragrances') ? 'fw-bold bg-light' : '' }}" href="{{ route('category.show', 'fragrances') }}">Fragrances</a></li>
                    <li class="nav-item mb-1"><a class="nav-link text-dark py-1 px-2 rounded {{ request()->is('category/home-kitchen') ? 'fw-bold bg-light' : '' }}" href="{{ route('category.show', 'home-kitchen') }}">Home & Kitchen</a></li>
                </ul>

                <h6 class="fw-bold mb-3 text-uppercase" style="font-size: 0.8rem; color: #7e859b;">Filters</h6>
                <div class="mb-3 border-bottom pb-3">
                    <strong class="d-block mb-2 text-dark" style="font-size:0.9rem;">Price</strong>
                    <div class="form-check">
                        <input class="form-check-input shadow-none" type="checkbox" value="" id="price1">
                        <label class="form-check-label text-muted" style="font-size:0.85rem;" for="price1">Under $50</label>
                    </div>
                    <div class="form-check">
                        <input class="form-check-input shadow-none" type="checkbox" value="" id="price2">
                        <label class="form-check-label text-muted" style="font-size:0.85rem;" for="price2">$50 to $150</label>
                    </div>
                    <div class="form-check">
                        <input class="form-check-input shadow-none" type="checkbox" value="" id="price3">
                        <label class="form-check-label text-muted" style="font-size:0.85rem;" for="price3">$150+</label>
                    </div>
                </div>
            </div>
        </aside>

        <!-- Product Listing Area -->
        <main class="col-lg-10">
            <div class="category-section mb-5">
                <div class="d-flex align-items-center mb-3 bg-white p-3 rounded-2 shadow-sm border">
                    <h4 class="fw-bold mb-0 text-dark">
                        {{ $categoryName }}
                    </h4>
                    <span class="ms-3 text-muted small">{{ count($products) }} Products</span>
                </div>

                <!-- Products Grid -->
                <div class="row g-2 g-md-3 row-cols-2 row-cols-sm-3 row-cols-md-4 row-cols-lg-5">
        @foreach($products as $product)
            <div class="col product-item">
                <div class="card h-100 product-card border-0 shadow-sm overflow-hidden position-relative rounded-3 bg-white">
                    <a href="{{ route('product.show', $product['id']) }}" class="text-decoration-none text-dark d-block flex-grow-1">
                        <div class="img-wrapper position-relative overflow-hidden group bg-light">
                            <img src="{{ $product['image'] }}" class="card-img-top object-fit-cover" alt="{{ $product['name'] }}" style="height: 200px;">
                            <span class="badge position-absolute top-0 start-0 m-2 rounded-1 fw-bold" style="background-color: var(--secondary); color:#fff; font-size:0.7rem;">-35% OFF</span>
                        </div>
                        <div class="card-body p-2 p-md-3 text-start d-flex flex-column">
                            <h6 class="card-title fw-medium text-truncate mb-1" style="font-size: 0.9rem;">{{ $product['name'] }}</h6>
                            
                            <div class="d-flex align-items-center flex-wrap mb-2" style="font-size: 0.75rem;">
                                <div class="text-warning me-1">
                                    <i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-half"></i>
                                </div>
                                <span class="text-muted ms-1">{{ 10 + $product['id'] }}k+ sold</span>
                            </div>
                            
                            <div class="mt-auto d-flex align-items-center gap-1">
                                <span class="fw-bold" style="color: var(--secondary); font-size: 1.1rem">${{ number_format($product['price'], 2) }}</span>
                                <span class="text-muted text-decoration-line-through" style="font-size: 0.75rem;">${{ number_format($product['price'] * 1.35, 2) }}</span>
                            </div>
                        </div>
                    </a>
                    
                    <div class="card-footer bg-white border-0 pt-0 pb-2 px-2 p-md-3 mt-auto">
                        <button 
                            class="btn btn-primary w-100 rounded-pill fw-bold shadow-none py-1 py-md-2"
                            style="font-size:0.85rem;"
                            onclick="addToCart({{ $product['id'] }}, '{{ addslashes($product['name']) }}', {{ $product['price'] }}, '{{ $product['image'] }}')"
                        >
                            <i class="bi bi-cart-plus d-none d-sm-inline"></i> Add to Cart
                        </button>
                    </div>
                </div>
            </div>
                @endforeach
                </div>
            </div>
        </main>
    </div>
</div>
@endsection
