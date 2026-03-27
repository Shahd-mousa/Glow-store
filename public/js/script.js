// Cart State Management
let cart = JSON.parse(localStorage.getItem('glowCart')) || [];

// Initialize Cart UI
document.addEventListener('DOMContentLoaded', () => {
    updateCartUI();
});

function addToCart(id, name, price, image) {
    const existingItem = cart.find(item => item.id === id);
    if (existingItem) {
        existingItem.quantity += 1;
    } else {
        cart.push({ id, name, price, image, quantity: 1 });
    }
    saveCart();
    updateCartUI();
    showCartToast(name);
}

function updateQuantity(id, change) {
    const item = cart.find(item => item.id === id);
    if (item) {
        item.quantity += change;
        if (item.quantity <= 0) {
            removeFromCart(id);
            return;
        }
        saveCart();
        updateCartUI();
    }
}

function removeFromCart(id) {
    cart = cart.filter(item => item.id !== id);
    saveCart();
    updateCartUI();
}

function saveCart() {
    localStorage.setItem('glowCart', JSON.stringify(cart));
}

function updateCartUI() {
    const cartCountNodes = document.querySelectorAll('.cart-count');
    const cartItemsWrapper = document.getElementById('cartItems');
    const cartTotalNode = document.getElementById('cartTotal');
    const checkoutBtn = document.querySelector('.checkout-btn');
    const emptyMsg = document.querySelector('.cart-empty-msg');
    
    // total count
    const totalCount = cart.reduce((sum, item) => sum + item.quantity, 0);
    cartCountNodes.forEach(node => node.textContent = totalCount);

    if (cartItemsWrapper && emptyMsg) {
        // clear items except for the empty msg
        cartItemsWrapper.innerHTML = '';
        
        let total = 0;
        
        if (cart.length === 0) {
            cartItemsWrapper.appendChild(emptyMsg);
            emptyMsg.classList.remove('d-none');
            checkoutBtn.classList.add('d-none');
        } else {
            emptyMsg.classList.add('d-none');
            checkoutBtn.classList.remove('d-none');
            
            cart.forEach(item => {
                total += item.price * item.quantity;
                const li = document.createElement('li');
                li.className = 'list-group-item d-flex p-3 border-light align-items-center gap-3 bg-white position-relative hover-scale-slight';
                li.innerHTML = `
                    <div class="rounded-3 overflow-hidden shadow-sm" style="width: 60px; height: 60px;">
                        <img src="${item.image}" alt="${item.name}" class="w-100 h-100 object-fit-cover">
                    </div>
                    <div class="flex-grow-1">
                        <h6 class="mb-1 fw-semibold text-truncate" style="max-width: 150px;">${item.name}</h6>
                        <div class="text-primary fw-bold">$${(item.price * item.quantity).toFixed(2)}</div>
                    </div>
                    <div class="d-flex flex-column align-items-center bg-light rounded-pill p-1">
                        <button class="btn btn-sm btn-link p-0 text-dark text-decoration-none" onclick="updateQuantity(${item.id}, 1)">
                            <i class="bi bi-plus-circle-fill"></i>
                        </button>
                        <span class="fs-7 fw-medium my-1">${item.quantity}</span>
                        <button class="btn btn-sm btn-link p-0 text-dark text-decoration-none" onclick="updateQuantity(${item.id}, -1)">
                            <i class="bi bi-dash-circle-fill"></i>
                        </button>
                    </div>
                `;
                cartItemsWrapper.appendChild(li);
            });
        }
        
        if(cartTotalNode) {
            cartTotalNode.textContent = '$' + total.toFixed(2);
        }
    }
}

// Simple toast notification system
function showCartToast(itemName) {
    let toastContainer = document.getElementById('toastWrapper');
    if (!toastContainer) {
        toastContainer = document.createElement('div');
        toastContainer.id = 'toastWrapper';
        toastContainer.className = 'position-fixed bottom-0 end-0 p-3';
        toastContainer.style.zIndex = '1100';
        document.body.appendChild(toastContainer);
    }
    
    const toastHtml = `
        <div class="toast show align-items-center text-bg-primary border-0 rounded-pilled shadow mb-2" role="alert" aria-live="assertive" aria-atomic="true">
            <div class="d-flex p-2">
                <div class="toast-body fw-medium">
                    <i class="bi bi-check-circle-fill me-2 bg-white text-primary rounded-circle"></i> Added ${itemName} to Cart!
                </div>
                <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast" aria-label="Close" onclick="this.parentElement.parentElement.remove()"></button>
            </div>
        </div>
    `;
    
    const wrapper = document.createElement('div');
    wrapper.innerHTML = toastHtml;
    const newToast = wrapper.firstElementChild;
    toastContainer.appendChild(newToast);
    
    // Auto remove
    setTimeout(() => {
        newToast.remove();
    }, 3000);
}
