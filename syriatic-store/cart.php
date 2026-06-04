<?php
// cart.php - تصميم جديد موحد بالليرة السورية
include 'includes/config.php';
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>عربة التسوق - سيرياتيك ستور</title>
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="css/unified-colors.css">
    <style>
        /* الأنماط الحالية - لا تغيرها */
        .cart-page {
            padding: 2rem 5%;
            background: var(--bg-light);
            min-height: 80vh;
        }

        .cart-container {
            max-width: 1200px;
            margin: 0 auto;
            display: grid;
            grid-template-columns: 2fr 1fr;
            gap: 2rem;
        }

        .cart-card {
            background: var(--bg-white);
            border-radius: var(--radius-lg);
            box-shadow: var(--shadow);
            padding: 2rem;
            border: 1px solid var(--border-color);
        }

        .cart-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 2rem;
            padding-bottom: 1.5rem;
            border-bottom: 2px solid var(--bg-lighter);
        }

        .cart-header h1 {
            color: var(--primary-color);
            font-size: 2.2rem;
            margin: 0;
            display: flex;
            align-items: center;
            gap: 1rem;
        }

        .cart-badge {
            background: var(--gradient-primary);
            color: white;
            padding: 0.6rem 1.2rem;
            border-radius: var(--radius-full);
            font-weight: 700;
            font-size: 0.9rem;
        }

        .cart-items-container {
            max-height: 500px;
            overflow-y: auto;
            padding-right: 1rem;
        }

        .cart-item {
            display: grid;
            grid-template-columns: auto 1fr auto auto;
            gap: 1.5rem;
            align-items: center;
            padding: 1.5rem;
            margin-bottom: 1rem;
            background: var(--bg-lighter);
            border-radius: var(--radius-md);
            border: 1px solid var(--border-color);
            transition: var(--transition);
        }

        .cart-item:hover {
            transform: translateY(-3px);
            box-shadow: var(--shadow-sm);
            border-color: var(--border-light);
        }

        /* ✅ تم تعديل تصميم الصورة ليكون أفضل */
        .item-image {
            width: 100px;
            height: 100px;
            border-radius: var(--radius);
            overflow: hidden;
            border: 2px solid var(--border-color);
            background: var(--bg-white);
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            position: relative;
        }

        .item-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.3s ease;
        }

        .item-image:hover img {
            transform: scale(1.05);
        }

        .item-image::before {
            content: '📦';
            position: absolute;
            font-size: 2rem;
            opacity: 0.1;
            transition: opacity 0.3s ease;
        }

        .item-image:hover::before {
            opacity: 0.05;
        }

        /* في حالة عدم تحميل الصورة */
        .item-image img[src=""] {
            opacity: 0;
        }

        .item-image img:not([src]) {
            opacity: 0;
        }

        .item-details {
            flex: 1;
        }

        .item-details h3 {
            margin: 0 0 0.5rem 0;
            color: var(--text-dark);
            font-size: 1.2rem;
            font-weight: 700;
        }

        .item-price {
            color: var(--primary-color);
            font-weight: 700;
            font-size: 1.1rem;
            margin-bottom: 0.5rem;
        }

        .quantity-controls {
            display: flex;
            align-items: center;
            gap: 1rem;
            background: var(--bg-white);
            padding: 0.5rem;
            border-radius: var(--radius);
            border: 1px solid var(--border-light);
        }

        .qty-btn {
            width: 35px;
            height: 35px;
            border: none;
            background: var(--primary-color);
            color: white;
            border-radius: var(--radius-sm);
            cursor: pointer;
            font-weight: bold;
            font-size: 1.2rem;
            transition: var(--transition);
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .qty-btn:hover {
            background: var(--primary-light);
            transform: scale(1.1);
        }

        .qty-value {
            font-weight: 700;
            color: var(--text-dark);
            min-width: 30px;
            text-align: center;
        }

        .item-total {
            font-size: 1.3rem;
            font-weight: 800;
            color: var(--success-color);
            min-width: 120px;
            text-align: left;
        }

        .item-remove {
            background: var(--danger-color);
            color: white;
            border: none;
            padding: 0.8rem;
            border-radius: var(--radius);
            cursor: pointer;
            transition: var(--transition);
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .item-remove:hover {
            background: var(--danger-dark);
            transform: scale(1.1);
        }

        /* ملخص الطلب */
        .summary-card {
            background: var(--bg-white);
            border-radius: var(--radius-lg);
            box-shadow: var(--shadow);
            padding: 2rem;
            border: 1px solid var(--border-color);
            height: fit-content;
            position: sticky;
            top: 2rem;
        }

        .summary-card h2 {
            color: var(--primary-color);
            margin-bottom: 1.5rem;
            padding-bottom: 1rem;
            border-bottom: 2px solid var(--bg-lighter);
            font-size: 1.8rem;
        }

        .summary-row {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 1rem 0;
            border-bottom: 1px solid var(--border-color);
        }

        .summary-row.total {
            border-bottom: none;
            border-top: 2px solid var(--border-color);
            margin-top: 1rem;
            padding-top: 1.5rem;
            font-size: 1.4rem;
            font-weight: 800;
            color: var(--text-dark);
        }

        .summary-label {
            color: var(--text-light);
            font-weight: 600;
        }

        .summary-value {
            color: var(--text-dark);
            font-weight: 700;
        }

        .summary-row.total .summary-value {
            color: var(--success-color);
            font-size: 1.5rem;
        }

        /* أزرار خاصة */
        .whatsapp-btn {
            background: var(--gradient-accent);
            color: white;
            width: 100%;
            border: none;
            padding: 1.2rem;
            border-radius: var(--radius-md);
            font-size: 1.1rem;
            font-weight: 700;
            cursor: pointer;
            transition: var(--transition);
            margin-top: 1.5rem;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 0.8rem;
            box-shadow: 0 4px 15px rgba(37, 211, 102, 0.3);
        }

        .whatsapp-btn:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 30px rgba(37, 211, 102, 0.4);
        }

        .clear-cart-btn {
            background: var(--danger-color);
            color: white;
            width: 100%;
            border: none;
            padding: 1rem;
            border-radius: var(--radius);
            font-size: 1rem;
            font-weight: 600;
            cursor: pointer;
            transition: var(--transition);
            margin-top: 1rem;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 0.5rem;
        }

        .clear-cart-btn:hover {
            background: var(--danger-dark);
            transform: translateY(-2px);
        }

        .continue-btn {
            background: var(--primary-color);
            color: white;
            padding: 1rem 2rem;
            border-radius: var(--radius);
            text-decoration: none;
            font-weight: 600;
            transition: var(--transition);
            display: flex;
            align-items: center;
            gap: 0.5rem;
            text-align: center;
            justify-content: center;
            margin-top: 1rem;
        }

        .continue-btn:hover {
            background: var(--primary-light);
            transform: translateY(-2px);
        }

        /* عربة فارغة */
        .empty-cart {
            text-align: center;
            padding: 4rem 2rem;
            grid-column: 1 / -1;
        }

        .empty-cart-icon {
            font-size: 5rem;
            margin-bottom: 1.5rem;
            opacity: 0.3;
        }

        .empty-cart h2 {
            color: var(--text-dark);
            margin-bottom: 1rem;
            font-size: 2rem;
        }

        .empty-cart p {
            color: var(--text-light);
            margin-bottom: 2rem;
            font-size: 1.1rem;
        }

        /* معلومات الشحن */
        .shipping-info {
            background: var(--info-light);
            border: 2px solid var(--info-color);
            border-radius: var(--radius);
            padding: 1rem;
            margin-top: 1rem;
            text-align: center;
            color: var(--info-color);
            font-weight: 600;
        }

        .free-shipping {
            color: var(--success-color);
            font-weight: 700;
        }

        /* تصميم متجاوب */
        @media (max-width: 968px) {
            .cart-container {
                grid-template-columns: 1fr;
                gap: 1.5rem;
            }

            .summary-card {
                position: static;
            }

            .cart-item {
                grid-template-columns: 100px 1fr auto;
                gap: 1rem;
                padding: 1rem;
            }

            .item-image {
                width: 80px;
                height: 80px;
            }

            .quantity-controls {
                grid-column: 2;
                justify-self: start;
            }

            .item-total {
                grid-column: 3;
            }

            .item-remove {
                grid-column: 1 / -1;
                justify-self: start;
            }
        }

        @media (max-width: 480px) {
            .cart-page {
                padding: 1rem;
            }

            .cart-item {
                grid-template-columns: 1fr;
                text-align: center;
            }

            .item-image {
                justify-self: center;
            }

            .quantity-controls {
                justify-self: center;
            }

            .item-total {
                grid-column: 1;
                justify-self: center;
            }

            .item-remove {
                grid-column: 1;
                justify-self: center;
            }
        }

        /* شريط التمرير */
        .cart-items-container::-webkit-scrollbar {
            width: 8px;
        }

        .cart-items-container::-webkit-scrollbar-track {
            background: var(--bg-lighter);
            border-radius: var(--radius);
        }

        .cart-items-container::-webkit-scrollbar-thumb {
            background: var(--border-light);
            border-radius: var(--radius);
        }

        .cart-items-container::-webkit-scrollbar-thumb:hover {
            background: var(--border-dark);
        }
    </style>
</head>
<body>
    <header class="header">
        <nav class="nav">
            <div class="nav-brand">
                <h2>⚡ سيرياتيك ستور</h2>
            </div>
            <ul class="nav-links">
                <li><a href="index.php">الرئيسية</a></li>
                <li><a href="products.php">المنتجات</a></li>
                <li><a href="cart.php" class="active">العربة (<span id="cart-count">0</span>)</a></li>
            </ul>
        </nav>
    </header>

    <section class="cart-page">
        <div class="cart-container">
            <!-- قسم المنتجات -->
            <div class="cart-card">
                <div class="cart-header">
                    <h1>🛒 عربة التسوق</h1>
                    <span class="cart-badge" id="items-count">0 منتج</span>
                </div>
                
                <div class="cart-items-container" id="cart-items">
                    <!-- سيتم ملؤها بالجافاسكريبت -->
                </div>

                <div class="empty-cart" id="empty-cart" style="display: none;">
                    <div class="empty-cart-icon">🛒</div>
                    <h2>عربة التسوق فارغة</h2>
                    <p>لم تقم بإضافة أي منتجات إلى عربة التسوق بعد</p>
                    <a href="products.php" class="continue-btn">
                        🛍️ متابعة التسوق
                    </a>
                </div>
            </div>
            
            <!-- ملخص الطلب -->
            <div class="summary-card" id="summary-card" style="display: none;">
                <h2>ملخص الطلب</h2>
                
                <div class="summary-row">
                    <span class="summary-label">المجموع الجزئي:</span>
                    <span class="summary-value" id="subtotal">0 ل.س</span>
                </div>
                
                <div class="summary-row">
                    <span class="summary-label">رسوم الشحن:</span>
                    <span class="summary-value" id="shipping">0 ل.س</span>
                </div>
                
                <div class="summary-row total">
                    <span class="summary-label">الإجمالي:</span>
                    <span class="summary-value" id="total">0 ل.س</span>
                </div>

                <div class="shipping-info" id="shipping-info">
                    🚚 التوصيل مجاني للطلبات فوق 500,000 ل.س
                </div>

                <!-- زر واتساب -->
                <button class="whatsapp-btn" onclick="proceedToWhatsApp()">
                    💬 إتمام الشراء عبر واتساب
                </button>

                <!-- زر تفريغ العربة -->
                <button class="clear-cart-btn" onclick="clearCart()">
                    🗑️ تفريغ العربة
                </button>

                <!-- زر متابعة التسوق -->
                <a href="products.php" class="continue-btn">
                    ↩ العودة للمنتجات
                </a>
            </div>
        </div>
    </section>

    <footer class="footer">
        <div class="footer-content">
            <p>&copy; 2024-<?php echo date('Y'); ?> سيرياتيك ستور. جميع الحقوق محفوظة.</p>
        </div>
    </footer>

    <script>
        // ✅ المنتجات الافتراضية مع الصور (يجب تحديثها من قاعدة البيانات)
        const productsData = {
            1: { name: "هاتف سامسونج جالكسي S24", price: 4500000, image: "images/products/samsung-s24.jpg" },
            2: { name: "لابتوب ديل XPS 13", price: 12500000, image: "images/products/dell-xps13.jpg" },
            3: { name: "ساعة أبل الذكية Series 9", price: 3200000, image: "images/products/apple-watch9.jpg" },
            4: { name: "سماعات ايربودز برو 3", price: 1800000, image: "images/products/airpods-pro3.jpg" },
            5: { name: "آيباد برو 12.9 بوصة", price: 9800000, image: "images/products/ipad-pro.jpg" },
            6: { name: "كيبورد لاسلكي مايكروسوفت", price: 850000, image: "images/products/microsoft-keyboard.jpg" }
        };

        // ✅ تحديث عرض العربة
        function updateCartDisplay() {
            const cart = JSON.parse(localStorage.getItem('cart')) || [];
            const cartItems = document.getElementById('cart-items');
            const emptyCart = document.getElementById('empty-cart');
            const summaryCard = document.getElementById('summary-card');
            const itemsCount = document.getElementById('items-count');

            if (cart.length === 0) {
                emptyCart.style.display = 'block';
                summaryCard.style.display = 'none';
                cartItems.innerHTML = '';
                itemsCount.textContent = '0 منتج';
                return;
            }

            emptyCart.style.display = 'none';
            summaryCard.style.display = 'block';

            let html = '';
            let subtotal = 0;
            let totalItems = 0;

            cart.forEach(item => {
                // ✅ استخدام صورة المنتج من localStorage أولاً، ثم من productsData
                const productImage = item.image || 
                                   (productsData[item.id]?.image || 'images/placeholder.jpg');
                const productName = item.name || (productsData[item.id]?.name || 'منتج');
                const productPrice = item.price || (productsData[item.id]?.price || 0);
                
                const itemTotal = productPrice * item.quantity;
                subtotal += itemTotal;
                totalItems += item.quantity;

                html += `
                    <div class="cart-item">
                        <div class="item-image">
                            <img src="${productImage}" 
                                 alt="${productName}" 
                                 onerror="this.src='images/placeholder.jpg'">
                        </div>
                        <div class="item-details">
                            <h3>${productName}</h3>
                            <div class="item-price">${formatPrice(productPrice)}</div>
                        </div>
                        <div class="quantity-controls">
                            <button class="qty-btn" onclick="updateQuantity(${item.id}, ${item.quantity - 1})">-</button>
                            <span class="qty-value">${item.quantity}</span>
                            <button class="qty-btn" onclick="updateQuantity(${item.id}, ${item.quantity + 1})">+</button>
                        </div>
                        <div class="item-total">
                            ${formatPrice(itemTotal)}
                        </div>
                        <button class="item-remove" onclick="removeFromCart(${item.id})">
                            🗑️ إزالة
                        </button>
                    </div>
                `;
            });

            cartItems.innerHTML = html;
            itemsCount.textContent = `${totalItems} منتج`;

            // تحديث الملخص
            const shipping = subtotal > 500000 ? 0 : 50000;
            const total = subtotal + shipping;

            document.getElementById('subtotal').textContent = formatPrice(subtotal);
            document.getElementById('shipping').textContent = shipping === 0 ? 'مجاني' : formatPrice(shipping);
            document.getElementById('total').textContent = formatPrice(total);

            // تحديث معلومات الشحن
            const shippingInfo = document.getElementById('shipping-info');
            if (subtotal > 500000) {
                shippingInfo.innerHTML = '<span class="free-shipping">🎉 مبروك! التوصيل مجاني</span>';
            } else {
                const remaining = 500000 - subtotal;
                shippingInfo.innerHTML = `🚚 أضف ${formatPrice(remaining)} أخرى للحصول على توصيل مجاني`;
            }
        }

        // دالة لتنسيق السعر بالليرة السورية
        function formatPrice(price) {
            return new Intl.NumberFormat('ar-SY', {
                minimumFractionDigits: 0,
                maximumFractionDigits: 0
            }).format(price) + ' ل.س';
        }

        // الانتقال للواتساب
        function proceedToWhatsApp() {
            const cart = JSON.parse(localStorage.getItem('cart')) || [];
            if (cart.length === 0) {
                alert('🛒 عربة التسوق فارغة!');
                return;
            }

            let subtotal = 0;
            let itemsText = '\n';
            
            cart.forEach((item, index) => {
                const product = productsData[item.id] || { 
                    name: item.name, 
                    price: item.price,
                    image: item.image 
                };
                const itemTotal = product.price * item.quantity;
                subtotal += itemTotal;
                itemsText += `${index + 1}. 📦 ${product.name}\n`;
                itemsText += `   الكمية: ${item.quantity}\n`;
                itemsText += `   السعر: ${formatPrice(product.price)}\n`;
                itemsText += `   الإجمالي: ${formatPrice(itemTotal)}\n\n`;
            });

            const shipping = subtotal > 500000 ? 0 : 50000;
            const total = subtotal + shipping;

            // رسالة واتساب محسنة
            const message = `
🛍️ **طلب جديد من سيرياتيك ستور** 
─────────────────────

**📋 قائمة المنتجات المطلوبة:**
${itemsText}
─────────────────────
💰 **المجموع الجزئي:** ${formatPrice(subtotal)}
🚚 **رسوم الشحن:** ${shipping === 0 ? 'مجاني 🎉' : formatPrice(shipping)}
💵 **الإجمالي النهائي:** ${formatPrice(total)}
─────────────────────

📍 **معلومات الطلب:**
• طريقة الدفع: 💳 نقداً عند الاستلام
• حالة الطلب: ⏳ قيد الانتظار
• رقم الطلب: #SYR-${Date.now().toString().slice(-6)}
─────────────────────

📞 **للتواصل:**
• واتساب: +963987415935
• البريد: info@syriatic-store.com
─────────────────────

شكراً لثقتكم بنا! ⚡
نتمنى لكم تجربة تسوق ممتعة 😊
            `.trim();

            const phone = "963987415935";
            const whatsappUrl = `https://wa.me/${phone}?text=${encodeURIComponent(message)}`;
            
            // تفريغ العربة بعد الإرسال
            localStorage.setItem('cart', '[]');
            updateCartDisplay();
            updateCartCount();
            
            // الانتقال لواتساب
            window.open(whatsappUrl, '_blank');
            
            // إشعار النجاح
            alert('✅ تم إرسال الطلب إلى واتساب وتم تفريغ العربة');
        }

        function updateQuantity(productId, newQuantity) {
            if (newQuantity < 1) {
                removeFromCart(productId);
                return;
            }
            
            let cart = JSON.parse(localStorage.getItem('cart')) || [];
            const item = cart.find(item => item.id == productId);
            
            if (item) {
                item.quantity = newQuantity;
                localStorage.setItem('cart', JSON.stringify(cart));
                updateCartCount();
                updateCartDisplay();
                showNotification('تم تحديث الكمية');
            }
        }

        function removeFromCart(productId) {
            let cart = JSON.parse(localStorage.getItem('cart')) || [];
            cart = cart.filter(item => item.id != productId);
            localStorage.setItem('cart', JSON.stringify(cart));
            updateCartCount();
            updateCartDisplay();
            showNotification('تم إزالة المنتج من العربة');
        }

        function clearCart() {
            if (confirm('هل أنت متأكد من تفريغ عربة التسوق؟')) {
                localStorage.setItem('cart', '[]');
                updateCartCount();
                updateCartDisplay();
                showNotification('تم تفريغ عربة التسوق');
            }
        }

        function showNotification(message) {
            alert(message);
        }

        function updateCartCount() {
            const cart = JSON.parse(localStorage.getItem('cart')) || [];
            const count = cart.reduce((total, item) => total + item.quantity, 0);
            document.querySelectorAll('#cart-count').forEach(el => {
                el.textContent = count;
            });
        }

        // تهيئة عند تحميل الصفحة
        document.addEventListener('DOMContentLoaded', function() {
            updateCartCount();
            updateCartDisplay();
        });
    </script>
    
<!-- نظام الذكاء الاصطناعي -->
<script src="js/chat-ai-simple.js"></script>
<script>
    // مساعدة في عملية الشراء
    document.addEventListener('DOMContentLoaded', function() {
        const whatsappBtn = document.querySelector('.whatsapp-btn');
        if (whatsappBtn) {
            whatsappBtn.addEventListener('click', function() {
                // تسجيل تفاعل مع الذكاء الاصطناعي
                console.log('🤖 المستخدم بدأ عملية الشراء عبر واتساب');
            });
        }
    });
</script>
</body>
</html>