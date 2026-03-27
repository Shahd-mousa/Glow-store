@extends('layouts.app')

@section('content')
<div class="container mt-5 pt-5 pb-5 z-index-1">
    
    <!-- Breadcrumb -->
    <nav aria-label="breadcrumb" class="mb-5 pt-3">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ route('home') }}" class="text-decoration-none text-muted">Home</a></li>
            <li class="breadcrumb-item active text-dark fw-medium" aria-current="page">{{ $categoryName }}</li>
        </ol>
    </nav>

    <div class="text-center mb-5">
        <h2 class="fw-bold section-title"><i class="bi bi-stars text-primary"></i> {{ $categoryName }} Products</h2>
        <div class="underline-glow mx-auto mt-2"></div>
        <p class="text-muted mt-3">Explore our curated collection for {{ $categoryName }}.</p>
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
@endsection
