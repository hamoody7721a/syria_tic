// js/cart.js - محدث
let cart = JSON.parse(localStorage.getItem('cart')) || [];

function updateCartDisplay() {
    const cartItems = document.getElementById('cart-items');
    const emptyCart = document.getElementById('empty-cart');
    const cartSummary = document.getElementById('cart-summary');
    
    console.log('🛒 Cart items:', cart);
    
    if (cart.length === 0) {
        if (emptyCart) emptyCart.style.display = 'block';
        if (cartSummary) cartSummary.style.display = 'none';
        return;
    }
    
    if (emptyCart) emptyCart.style.display = 'none';
    if (cartSummary) cartSummary.style.display = 'block';
    
    let html = '';
    let subtotal = 0;
    
    cart.forEach(item => {
        // استخدام بيانات من localStorage إذا كانت موجودة
        const itemTotal = 0; // سيتم تحديثه لاحقاً
        subtotal += itemTotal;
        
        html += `
            <div class="cart-item">
                <div class="cart-item-info">
                    <h4>${item.name}</h4>
                    <p>الكمية: ${item.quantity}</p>
                </div>
                <div class="cart-item-quantity">
                    <button onclick="updateQuantity(${item.id}, ${item.quantity - 1})">-</button>
                    <span>${item.quantity}</span>
                    <button onclick="updateQuantity(${item.id}, ${item.quantity + 1})">+</button>
                </div>
                <div class="cart-item-remove">
                    <button onclick="removeFromCart(${item.id})" class="btn btn-danger">🗑️</button>
                </div>
            </div>
        `;
    });
    
    if (cartItems) {
        cartItems.innerHTML = html;
    }
    
    // تحديث الملخص
    const shipping = subtotal > 200 ? 0 : 15;
    const total = subtotal + shipping;
    
    if (document.getElementById('subtotal')) {
        document.getElementById('subtotal').textContent = subtotal + ' ليرة';
    }
    if (document.getElementById('shipping')) {
        document.getElementById('shipping').textContent = shipping + ' ليرة';
    }
    if (document.getElementById('total')) {
        document.getElementById('total').textContent = total + ' ليرة';
    }
}

function updateQuantity(productId, newQuantity) {
    if (newQuantity < 1) {
        removeFromCart(productId);
        return;
    }
    
    const item = cart.find(item => item.id == productId);
    if (item) {
        item.quantity = newQuantity;
        localStorage.setItem('cart', JSON.stringify(cart));
        updateCartCount();
        updateCartDisplay();
    }
}

function removeFromCart(productId) {
    cart = cart.filter(item => item.id != productId);
    localStorage.setItem('cart', JSON.stringify(cart));
    updateCartCount();
    updateCartDisplay();
    showNotification('🗑️ تم إزالة المنتج من السلة');
}

function checkout() {
    if (cart.length === 0) {
        showNotification('عربة التسوق فارغة!', 'error');
        return;
    }
    
    window.location.href = 'checkout.php';
}

// وظائف مساعدة
function updateCartCount() {
    const count = cart.reduce((total, item) => total + (item.quantity || 1), 0);
    document.querySelectorAll('#cart-count').forEach(el => {
        el.textContent = count;
    });
}

// تهيئة عند تحميل الصفحة
document.addEventListener('DOMContentLoaded', function() {
    updateCartCount();
    updateCartDisplay();
});