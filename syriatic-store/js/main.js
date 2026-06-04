// js/main.js
document.addEventListener('DOMContentLoaded', function() {
    initStore();
    updateCartCount();
    initScrollEffects();
});

function initStore() {
    console.log('🛍️ متجر الإلكترونيات جاهز!');
}

function updateCartCount() {
    const cart = JSON.parse(localStorage.getItem('cart') || '[]');
    const cartCount = document.getElementById('cart-count');
    if (cartCount) {
        const totalItems = cart.reduce((sum, item) => sum + item.quantity, 0);
        cartCount.textContent = totalItems;
    }
}

function initScrollEffects() {
    const scrollButton = document.createElement('a');
    scrollButton.href = '#';
    scrollButton.className = 'scroll-to-top';
    scrollButton.innerHTML = '⬆';
    scrollButton.addEventListener('click', function(e) {
        e.preventDefault();
        window.scrollTo({ top: 0, behavior: 'smooth' });
    });
    document.body.appendChild(scrollButton);

    window.addEventListener('scroll', function() {
        if (window.pageYOffset > 300) {
            scrollButton.classList.add('visible');
        } else {
            scrollButton.classList.remove('visible');
        }
    });
}

function addToCart(productId, productName = 'منتج') {
    let cart = JSON.parse(localStorage.getItem('cart') || '[]');
    
    const existingItem = cart.find(item => item.id === productId);
    
    if (existingItem) {
        existingItem.quantity += 1;
    } else {
        cart.push({
            id: productId,
            quantity: 1,
            name: productName,
            addedAt: new Date().toISOString()
        });
    }
    
    localStorage.setItem('cart', JSON.stringify(cart));
    updateCartCount();
    showNotification(`✅ تم إضافة ${productName} إلى السلة`);
}

function showNotification(message, type = 'success') {
    const notification = document.createElement('div');
    notification.className = `notification notification-${type}`;
    notification.innerHTML = `
        <div class="notification-content">
            <span>${message}</span>
            <button class="notification-close">×</button>
        </div>
    `;
    
    notification.style.cssText = `
        position: fixed;
        top: 20px;
        left: 20px;
        background: white;
        padding: 15px 20px;
        border-radius: 10px;
        box-shadow: 0 10px 25px rgba(0,0,0,0.2);
        border-right: 4px solid #10b981;
        z-index: 10000;
        animation: slideInLeft 0.3s ease;
        max-width: 400px;
        border: 1px solid #e2e8f0;
    `;
    
    document.body.appendChild(notification);
    
    // إغلاق الإشعار
    notification.querySelector('.notification-close').onclick = () => notification.remove();
    
    setTimeout(() => {
        if (notification.parentElement) {
            notification.remove();
        }
    }, 3000);
}

// إضافة أنميشن للإشعارات
const style = document.createElement('style');
style.textContent = `
    @keyframes slideInLeft {
        from { transform: translateX(-100%); opacity: 0; }
        to { transform: translateX(0); opacity: 1; }
    }
    
    .scroll-to-top {
        position: fixed;
        bottom: 80px;
        left: 25px;
        background: #7c3aed;
        color: white;
        width: 50px;
        height: 50px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        text-decoration: none;
        box-shadow: 0 10px 25px rgba(0,0,0,0.2);
        transition: all 0.3s ease;
        z-index: 9999;
        opacity: 0;
        visibility: hidden;
        font-size: 18px;
        border: 2px solid white;
    }
    
    .scroll-to-top.visible {
        opacity: 1;
        visibility: visible;
    }
    
    .scroll-to-top:hover {
        transform: translateY(-3px);
        background: #6d28d9;
    }
    
    .notification-close {
        background: none;
        border: none;
        font-size: 18px;
        cursor: pointer;
        color: #64748b;
        padding: 0;
        width: 25px;
        height: 25px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
    }
    
    .notification-close:hover {
        background: #f1f5f9;
    }
`;
document.head.appendChild(style);