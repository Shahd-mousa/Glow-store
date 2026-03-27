@extends('layouts.app')

@section('content')
<div class="container mt-5 pt-5 pb-5 checkout-container">
    <div class="py-5 text-center mb-4">
        <h2 class="fw-bold display-6">Checkout</h2>
        <p class="lead text-muted">Complete your purchase quickly and securely.</p>
    </div>

    <div class="row g-5">
        <div class="col-md-5 col-lg-4 order-md-last">
            <h4 class="d-flex justify-content-between align-items-center mb-3">
                <span class="text-primary fw-semibold">Order Summary</span>
                <span class="badge bg-primary rounded-pill checkout-count">0</span>
            </h4>
            <ul class="list-group mb-3 shadow-sm rounded-4 overflow-hidden border-0" id="checkoutCartItems">
                <!-- Items populated via JS -->
            </ul>

            <form class="card p-4 border-0 shadow-sm rounded-4 bg-white">
                <div class="input-group">
                    <input type="text" class="form-control rounded-start-pill py-2" placeholder="Promo code">
                    <button type="button" class="btn btn-secondary rounded-end-pill px-4">Redeem</button>
                </div>
            </form>
        </div>
        
        <div class="col-md-7 col-lg-8">
            <div class="card border-0 shadow-sm rounded-4 p-4 p-lg-5 bg-white mb-5">
                <h4 class="mb-4 fw-bold">Billing address</h4>
                <form class="needs-validation" novalidate id="checkoutForm">
                    <div class="row g-3">
                        <div class="col-sm-6">
                            <label for="firstName" class="form-label text-muted fw-medium">First name</label>
                            <input type="text" class="form-control py-2 shadow-none border-light" id="firstName" placeholder="" value="" required>
                            <div class="invalid-feedback">
                                Valid first name is required.
                            </div>
                        </div>

                        <div class="col-sm-6">
                            <label for="lastName" class="form-label text-muted fw-medium">Last name</label>
                            <input type="text" class="form-control py-2 shadow-none border-light" id="lastName" placeholder="" value="" required>
                            <div class="invalid-feedback">
                                Valid last name is required.
                            </div>
                        </div>

                        <div class="col-12 mt-4">
                            <label for="email" class="form-label text-muted fw-medium">Email</label>
                            <input type="email" class="form-control py-2 shadow-none border-light" id="email" placeholder="you@example.com" required>
                            <div class="invalid-feedback">
                                Please enter a valid email address for shipping updates.
                            </div>
                        </div>

                        <div class="col-12 mt-4">
                            <label for="address" class="form-label text-muted fw-medium">Address</label>
                            <input type="text" class="form-control py-2 shadow-none border-light" id="address" placeholder="1234 Main St" required>
                            <div class="invalid-feedback">
                                Please enter your shipping address.
                            </div>
                        </div>

                    </div>

                    <hr class="my-4 border-light">

                    <h4 class="mb-3 fw-bold">Payment Method</h4>
                    <div class="my-3">
                        <div class="form-check mb-2">
                            <input id="credit" name="paymentMethod" type="radio" class="form-check-input" value="visa" required checked onchange="togglePaymentDetails()">
                            <label class="form-check-label fw-medium" for="credit">Visa / Mastercard</label>
                        </div>
                        <div class="form-check mb-2">
                            <input id="vodafone" name="paymentMethod" type="radio" class="form-check-input" value="vodafone_cash" required onchange="togglePaymentDetails()">
                            <label class="form-check-label fw-medium" for="vodafone">Vodafone Cash</label>
                        </div>
                        <div class="form-check mb-2">
                            <input id="cash" name="paymentMethod" type="radio" class="form-check-input" value="cash" required onchange="togglePaymentDetails()">
                            <label class="form-check-label fw-medium" for="cash">Cash on Delivery</label>
                        </div>
                    </div>

                    <!-- Visa Details -->
                    <div class="row gy-3 mt-3 payment-details" id="visaDetails">
                        <div class="col-md-6 mb-3">
                            <label for="cc-name" class="form-label text-muted">Name on card</label>
                            <input type="text" class="form-control" id="cc-name" placeholder="">
                            <small class="text-muted">Full name as displayed on card</small>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="cc-number" class="form-label text-muted">Credit card number</label>
                            <input type="text" class="form-control" id="cc-number" placeholder="">
                        </div>
                        <div class="col-md-3 mb-3">
                            <label for="cc-expiration" class="form-label text-muted">Expiration</label>
                            <input type="text" class="form-control" id="cc-expiration" placeholder="MM/YY">
                        </div>
                        <div class="col-md-3 mb-3">
                            <label for="cc-cvv" class="form-label text-muted">CVV</label>
                            <input type="text" class="form-control" id="cc-cvv" placeholder="">
                        </div>
                    </div>

                    <!-- Vodafone Cash Details -->
                    <div class="row gy-3 mt-3 payment-details d-none" id="vodafoneDetails">
                        <div class="col-md-6 mb-3">
                            <label for="vf-number" class="form-label text-muted">Vodafone Cash Number</label>
                            <input type="text" class="form-control border-light shadow-none" id="vf-number" placeholder="010...">
                            <small class="text-muted">Enter the number you will transfer from</small>
                        </div>
                    </div>

                    <hr class="my-4 border-light">

                    <button class="w-100 btn btn-primary btn-lg rounded-pill shadow-primary py-3 fw-bold fs-5 mt-3" type="button" onclick="placeOrder()">Place Order</button>
                </form>
            </div>
            
            <!-- Success Message (Hidden by default) -->
            <div id="orderSuccess" class="alert alert-success d-none p-4 rounded-4 shadow-sm text-center">
                <i class="bi bi-check-circle-fill fs-1 text-success mb-3 d-block"></i>
                <h4 class="alert-heading fw-bold">Thank you for your order!</h4>
                <p>Your order has been placed successfully and is being processed.</p>
                <hr class="border-success opacity-25">
                <a href="{{ route('home') }}" class="btn btn-outline-success rounded-pill mt-2">Continue Shopping</a>
            </div>
        </div>
    </div>
</div>

<script>
    // Load cart items on checkout page load
    document.addEventListener('DOMContentLoaded', () => {
        let cart = JSON.parse(localStorage.getItem('glowCart')) || [];
        const checkoutItems = document.getElementById('checkoutCartItems');
        const count = document.querySelector('.checkout-count');
        
        if (cart.length === 0) {
            checkoutItems.innerHTML = '<li class="list-group-item text-center text-muted py-4">Your cart is empty</li>';
            count.innerText = '0';
            return;
        }

        let total = 0;
        let html = '';
        cart.forEach(item => {
            const itemTotal = item.price * item.quantity;
            total += itemTotal;
            html += `
                <li class="list-group-item d-flex justify-content-between lh-sm p-3 border-light">
                    <div>
                        <h6 class="my-0 fw-semibold text-dark">${item.name}</h6>
                        <small class="text-muted">Qty: ${item.quantity}</small>
                    </div>
                    <span class="text-muted fw-medium">$${itemTotal.toFixed(2)}</span>
                </li>
            `;
        });
        
        html += `
            <li class="list-group-item d-flex justify-content-between p-3 bg-light border-0">
                <span class="fw-bold">Total (USD)</span>
                <strong class="text-primary fs-5">$${total.toFixed(2)}</strong>
            </li>
        `;
        
        checkoutItems.innerHTML = html;
        count.innerText = cart.length;
    });

    function placeOrder() {
        const form = document.getElementById('checkoutForm');
        if (!form.checkValidity()) {
            form.classList.add('was-validated');
            return;
        }
        
        // Ensure cart is not empty
        let cart = JSON.parse(localStorage.getItem('glowCart')) || [];
        if (cart.length === 0) {
            alert('Your cart is empty!');
            return;
        }

        // Show success
        form.classList.add('d-none');
        document.getElementById('orderSuccess').classList.remove('d-none');
        
        // Clear cart
        localStorage.removeItem('glowCart');
        updateCartUI(); // This will reset the nav cart count
    }

    function togglePaymentDetails() {
        const method = document.querySelector('input[name="paymentMethod"]:checked').value;
        document.getElementById('visaDetails').classList.add('d-none');
        document.getElementById('vodafoneDetails').classList.add('d-none');
        
        if (method === 'visa') {
            document.getElementById('visaDetails').classList.remove('d-none');
        } else if (method === 'vodafone_cash') {
            document.getElementById('vodafoneDetails').classList.remove('d-none');
        }
    }
</script>
@endsection
