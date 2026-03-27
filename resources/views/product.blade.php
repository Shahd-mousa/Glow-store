@extends('layouts.app')

@section('content')
<div class="container mt-5 pt-5 pb-5">
    <!-- Breadcrumb -->
    <nav aria-label="breadcrumb" class="mb-4">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ route('home') }}" class="text-decoration-none text-muted">Home</a></li>
            <li class="breadcrumb-item"><a href="{{ route('home') }}#products" class="text-decoration-none text-muted">Shop</a></li>
            <li class="breadcrumb-item active text-dark fw-medium" aria-current="page">{{ $product['name'] }}</li>
        </ol>
    </nav>

    <div class="row align-items-center g-5">
        <!-- Product Image -->
        <div class="col-md-6 mb-4 mb-md-0 position-relative">
            <!-- decorative background -->
            <div class="bg-shape position-absolute end-0 bottom-0 rounded-circle bg-primary opacity-10" style="width: 80%; height: 80%; z-index: -1;"></div>
            <img src="{{ $product['image'] }}" alt="{{ $product['name'] }}" class="img-fluid rounded-4 shadow-lg w-100 object-fit-cover" style="max-height: 500px; transform: scale(1.02);">
        </div>

        <!-- Product Details -->
        <div class="col-md-6">
            <div class="p-lg-4 p-0">
                <span class="badge bg-soft-primary text-primary px-3 py-2 rounded-pill mb-3 fw-medium">Best Seller</span>
                <h1 class="display-5 fw-bold mb-3">{{ $product['name'] }}</h1>
                <h2 class="text-primary fw-bold mb-4">${{ number_format($product['price'], 2) }}</h2>
                <div class="mb-4 text-muted pt-2 pb-4 border-bottom border-top mt-4 border-light">
                    <p class="lead mb-0" style="line-height: 1.8;">{{ $product['description'] }}</p>
                </div>
                
                <!-- Features list -->
                <ul class="list-unstyled mb-5 text-muted">
                    <li class="mb-2 d-flex align-items-center gap-2">
                        <i class="bi bi-check-circle-fill text-success"></i> 100% Organic Ingredients
                    </li>
                    <li class="mb-2 d-flex align-items-center gap-2">
                        <i class="bi bi-check-circle-fill text-success"></i> Cruelty-free
                    </li>
                    <li class="mb-2 d-flex align-items-center gap-2">
                        <i class="bi bi-check-circle-fill text-success"></i> Dermatologically tested
                    </li>
                </ul>
                
                <div class="d-flex flex-column flex-sm-row gap-3">
                    <div class="input-group w-sm-25 me-0 me-sm-2 shadow-sm rounded-pill overflow-hidden bg-white">
                        <button class="btn btn-outline-light text-dark px-3" type="button" id="btnMinus" onclick="updateQty(-1)">-</button>
                        <input type="text" class="form-control text-center border-0 fw-bold" id="productQty" value="1" readonly>
                        <button class="btn btn-outline-light text-dark px-3" type="button" id="btnPlus" onclick="updateQty(1)">+</button>
                    </div>
                    <button 
                        class="btn btn-primary flex-grow-1 shadow-primary rounded-pill py-3 fw-bold fs-5 btn-add"
                        onclick="addMultipleToCart({{ $product['id'] }}, '{{ addslashes($product['name']) }}', {{ $product['price'] }}, '{{ $product['image'] }}')"
                    >
                        Add to Cart - $<span id="btnPrice">{{ number_format($product['price'], 2) }}</span>
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Related Products -->
    <div class="mt-5 pt-5 pb-4 text-center">
        <h3 class="fw-bold mb-4">You May Also Like</h3>
        <div class="row g-4 justify-content-center">
            @foreach(collect($products)->where('id', '!=', $product['id'])->random(3) as $related)
                <div class="col-sm-6 col-md-4">
                    <div class="card h-100 border-0 shadow-sm rounded-4 overflow-hidden product-card">
                        <a href="{{ route('product.show', $related['id']) }}" class="text-decoration-none text-dark d-block">
                            <img src="{{ $related['image'] }}" class="card-img-top object-fit-cover" style="height: 200px;">
                            <div class="card-body text-center p-3">
                                <h6 class="fw-semibold">{{ $related['name'] }}</h6>
                                <p class="text-primary fw-bold mb-0">${{ number_format($related['price'], 2) }}</p>
                            </div>
                        </a>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</div>

<script>
    const basePrice = {{ $product['price'] }};
    function updateQty(change) {
        let input = document.getElementById('productQty');
        let newVal = parseInt(input.value) + change;
        if (newVal >= 1) {
            input.value = newVal;
            document.getElementById('btnPrice').innerText = (basePrice * newVal).toFixed(2);
        }
    }
    function addMultipleToCart(id, name, price, img) {
        const qty = parseInt(document.getElementById('productQty').value);
        for(let i=0; i<qty; i++) {
            addToCart(id, name, price, img);
        }
    }
</script>
@endsection
