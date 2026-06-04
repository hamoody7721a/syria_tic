<?php
// product-details.php
include 'includes/config.php';

$product_id = $_GET['id'] ?? 0;
$product = getProduct($product_id);

if (!$product) {
    header('Location: products.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $product['name']; ?> - سيرياتيك ستور</title>
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="css/unified-colors.css">
    <style>
        /* الأنماط الحالية - لا تغيرها */
        .product-detail {
            padding: 2rem 5%;
            background: var(--bg-light);
            min-height: 80vh;
        }

        .product-detail-container {
            max-width: 1200px;
            margin: 0 auto;
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 3rem;
            background: var(--bg-white);
            border-radius: var(--radius-xl);
            box-shadow: var(--shadow-xl);
            overflow: hidden;
            border: 1px solid var(--border-color);
        }

        .product-detail-image {
            position: relative;
            background: var(--bg-light);
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 3rem;
            border-left: 1px solid var(--border-color);
        }

        .product-detail-image img {
            max-width: 100%;
            max-height: 500px;
            object-fit: contain;
            border-radius: var(--radius-lg);
            transition: transform 0.3s ease;
        }

        .product-detail-image img:hover {
            transform: scale(1.05);
        }

        .product-detail-info {
            padding: 3rem;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }

        .product-detail-info h1 {
            font-size: 2.5rem;
            margin-bottom: 1rem;
            color: var(--text-dark);
            font-weight: 800;
            line-height: 1.2;
        }

        .product-detail-price {
            display: flex;
            align-items: center;
            gap: 1.5rem;
            margin: 1.5rem 0;
            padding: 1.5rem;
            background: var(--info-light);
            border-radius: var(--radius-lg);
            border: 2px solid var(--info-color);
        }

        .current-price {
            font-size: 2.2rem;
            font-weight: 800;
            color: var(--primary-color);
        }

        .old-price {
            font-size: 1.5rem;
            color: var(--text-light);
            text-decoration: line-through;
        }

        .product-stock {
            display: flex;
            align-items: center;
            gap: 0.8rem;
            padding: 1rem 1.5rem;
            background: var(--success-light);
            border-radius: var(--radius);
            border: 2px solid var(--success-color);
            margin-bottom: 2rem;
            font-weight: 600;
            color: var(--success-dark);
        }

        .product-stock.low-stock {
            background: var(--danger-light);
            border-color: var(--danger-color);
            color: var(--danger-dark);
        }

        .product-detail-description {
            margin: 2rem 0;
            padding: 2rem;
            background: var(--bg-light);
            border-radius: var(--radius-lg);
            border: 1px solid var(--border-color);
        }

        .product-detail-description h3 {
            color: var(--text-dark);
            margin-bottom: 1rem;
            font-size: 1.3rem;
            font-weight: 700;
        }

        .product-detail-description p {
            color: var(--text-medium);
            line-height: 1.8;
            font-size: 1.1rem;
        }

        .quantity-selector {
            display: flex;
            align-items: center;
            gap: 1rem;
            margin: 2rem 0;
            padding: 1.5rem;
            background: var(--bg-light);
            border-radius: var(--radius);
            border: 1px solid var(--border-color);
        }

        .quantity-selector label {
            font-weight: 600;
            color: var(--text-dark);
            font-size: 1.1rem;
        }

        .quantity-btn {
            width: 45px;
            height: 45px;
            border: 2px solid var(--border-light);
            background: var(--bg-white);
            border-radius: var(--radius-sm);
            font-size: 1.2rem;
            font-weight: bold;
            cursor: pointer;
            transition: var(--transition);
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .quantity-btn:hover {
            border-color: var(--primary-color);
            background: var(--bg-lighter);
        }

        .quantity-input {
            width: 80px;
            height: 45px;
            border: 2px solid var(--border-light);
            border-radius: var(--radius-sm);
            text-align: center;
            font-size: 1.1rem;
            font-weight: 600;
        }

        .product-actions {
            display: flex;
            gap: 1.5rem;
            margin-top: 2rem;
            flex-wrap: wrap;
        }

        .btn-cart {
            background: var(--gradient-accent);
            color: white;
            border: none;
            padding: 1.2rem 2.5rem;
            border-radius: var(--radius-md);
            font-size: 1.1rem;
            font-weight: 700;
            cursor: pointer;
            transition: var(--transition);
            display: flex;
            align-items: center;
            gap: 0.8rem;
            box-shadow: 0 4px 15px rgba(37, 211, 102, 0.3);
        }

        .btn-cart:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 25px rgba(37, 211, 102, 0.4);
        }

        .btn-outline {
            background: transparent;
            color: var(--primary-color);
            border: 2px solid var(--primary-color);
            padding: 1.2rem 2.5rem;
            border-radius: var(--radius-md);
            font-size: 1.1rem;
            font-weight: 700;
            text-decoration: none;
            transition: var(--transition);
            display: flex;
            align-items: center;
            gap: 0.8rem;
        }

        .btn-outline:hover {
            background: var(--primary-color);
            color: white;
            transform: translateY(-2px);
        }

        .product-meta {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 1rem;
            margin-top: 2rem;
            padding: 1.5rem;
            background: var(--bg-light);
            border-radius: var(--radius-lg);
            border: 1px solid var(--border-color);
        }

        .meta-item {
            display: flex;
            align-items: center;
            gap: 0.8rem;
            padding: 1rem;
            background: var(--bg-white);
            border-radius: var(--radius);
            border: 1px solid var(--border-color);
        }

        .meta-icon {
            font-size: 1.5rem;
        }

        .meta-text {
            display: flex;
            flex-direction: column;
        }

        .meta-label {
            font-size: 0.9rem;
            color: var(--text-light);
        }

        .meta-value {
            font-weight: 600;
            color: var(--text-dark);
        }

        .discount-badge {
            position: absolute;
            top: 20px;
            left: 20px;
            background: var(--gradient-secondary);
            color: white;
            padding: 0.8rem 1.2rem;
            border-radius: var(--radius-full);
            font-size: 0.9rem;
            font-weight: 700;
            box-shadow: var(--shadow);
        }

        /* تصميم متجاوب */
        @media (max-width: 968px) {
            .product-detail-container {
                grid-template-columns: 1fr;
                gap: 0;
            }

            .product-detail-image {
                border-left: none;
                border-bottom: 1px solid var(--border-color);
                padding: 2rem;
            }

            .product-detail-info {
                padding: 2rem;
            }

            .product-detail-info h1 {
                font-size: 2rem;
            }

            .current-price {
                font-size: 1.8rem;
            }

            .product-actions {
                flex-direction: column;
            }

            .btn-cart, .btn-outline {
                justify-content: center;
            }
        }

        @media (max-width: 480px) {
            .product-detail {
                padding: 1rem;
            }

            .product-detail-info h1 {
                font-size: 1.6rem;
            }

            .product-detail-price {
                flex-direction: column;
                align-items: flex-start;
                gap: 0.8rem;
            }

            .quantity-selector {
                flex-direction: column;
                align-items: flex-start;
            }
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
                <li><a href="cart.php">العربة (<span id="cart-count">0</span>)</a></li>
            </ul>
        </nav>
    </header>

    <section class="product-detail">
        <div class="product-detail-container">
            <div class="product-detail-image">
                <img src="<?php echo $product['image'] ?: 'images/placeholder.jpg'; ?>" 
                     alt="<?php echo $product['name']; ?>" 
                     id="product-main-image">
                <?php if($product['old_price'] && $product['old_price'] > $product['price']): ?>
                <span class="discount-badge">
                    🔥 وفر <?php echo number_format((($product['old_price'] - $product['price']) / $product['old_price']) * 100, 0); ?>%
                </span>
                <?php endif; ?>
            </div>
            
            <div class="product-detail-info">
                <h1><?php echo $product['name']; ?></h1>
                
                <div class="product-detail-price">
                    <span class="current-price"><?php echo formatPrice($product['price']); ?></span>
                    <?php if($product['old_price']): ?>
                    <span class="old-price"><?php echo formatPrice($product['old_price']); ?></span>
                    <?php endif; ?>
                </div>
                
                <div class="product-stock <?php echo $product['stock'] < 10 ? 'low-stock' : ''; ?>">
                    <span>📦</span>
                    <span>
                        <?php echo $product['stock']; ?> قطعة متاحة
                        <?php if($product['stock'] < 10): ?>
                        <small style="display: block; font-size: 0.9rem; opacity: 0.8;">كمية محدودة!</small>
                        <?php endif; ?>
                    </span>
                </div>
                
                <div class="product-detail-description">
                    <h3>📝 الوصف</h3>
                    <p><?php echo nl2br($product['description']); ?></p>
                </div>

                <div class="product-meta">
                    <div class="meta-item">
                        <span class="meta-icon">📂</span>
                        <div class="meta-text">
                            <span class="meta-label">الفئة</span>
                            <span class="meta-value"><?php echo $product['category']; ?></span>
                        </div>
                    </div>
                    <div class="meta-item">
                        <span class="meta-icon">🆔</span>
                        <div class="meta-text">
                            <span class="meta-label">رقم المنتج</span>
                            <span class="meta-value">#<?php echo $product['id']; ?></span>
                        </div>
                    </div>
                    <?php if($product['featured']): ?>
                    <div class="meta-item">
                        <span class="meta-icon">⭐</span>
                        <div class="meta-text">
                            <span class="meta-label">الحالة</span>
                            <span class="meta-value">منتج مميز</span>
                        </div>
                    </div>
                    <?php endif; ?>
                </div>
                
                <div class="quantity-selector">
                    <label for="quantity">الكمية:</label>
                    <button class="quantity-btn" onclick="decreaseQuantity()">-</button>
                    <input type="number" id="quantity" class="quantity-input" value="1" min="1" max="<?php echo $product['stock']; ?>">
                    <button class="quantity-btn" onclick="increaseQuantity()">+</button>
                </div>
                
                <div class="product-actions">
                    <!-- ✅ تم تحديث الدالة لتتضمن الصورة -->
                    <button class="btn-cart" onclick="addToCart(<?php echo $product['id']; ?>, '<?php echo htmlspecialchars($product['name']); ?>', <?php echo $product['price']; ?>)">
                        🛒 إضافة إلى السلة
                    </button>
                    <a href="products.php" class="btn-outline">
                        ↩ العودة للمنتجات
                    </a>
                </div>
            </div>
        </div>
    </section>

    <footer class="footer">
        <div class="footer-content">
            <p>&copy; 2024-<?php echo date('Y'); ?> سيرياتيك ستور. جميع الحقوق محفوظة.</p>
        </div>
    </footer>

    <script>
        // ✅ دالة إضافة للسلة مع حفظ الصورة والسعر
        function addToCart(productId, productName, productPrice) {
            const quantity = parseInt(document.getElementById('quantity').value);
            
            // الحصول على صورة المنتج من الصفحة
            const productImage = document.getElementById('product-main-image')?.src || 
                               'images/placeholder.jpg';
            
            let cart = JSON.parse(localStorage.getItem('cart')) || [];
            const existingItem = cart.find(item => item.id == productId);
            
            if (existingItem) {
                existingItem.quantity += quantity;
            } else {
                cart.push({
                    id: productId,
                    quantity: quantity,
                    name: productName,
                    price: productPrice,
                    image: productImage, // ✅ إضافة الصورة هنا
                    addedAt: new Date().toISOString()
                });
            }
            
            localStorage.setItem('cart', JSON.stringify(cart));
            
            // تحديث العداد
            const cartCount = document.getElementById('cart-count');
            if (cartCount) {
                const totalItems = cart.reduce((sum, item) => sum + item.quantity, 0);
                cartCount.textContent = totalItems;
            }
            
            // إشعار النجاح
            alert(`✅ تم إضافة ${quantity} من "${productName}" إلى السلة\nالسعر: ${formatPrice(productPrice * quantity)}`);
        }

        // دالة لتنسيق السعر بالليرة السورية
        function formatPrice(price) {
            return new Intl.NumberFormat('ar-SY', {
                minimumFractionDigits: 0,
                maximumFractionDigits: 0
            }).format(price) + ' ل.س';
        }

        function increaseQuantity() {
            const input = document.getElementById('quantity');
            const max = <?php echo $product['stock']; ?>;
            if (parseInt(input.value) < max) {
                input.value = parseInt(input.value) + 1;
            }
        }
        
        function decreaseQuantity() {
            const input = document.getElementById('quantity');
            if (parseInt(input.value) > 1) {
                input.value = parseInt(input.value) - 1;
            }
        }

        // تحديث عداد السلة عند التحميل
        document.addEventListener('DOMContentLoaded', function() {
            const cart = JSON.parse(localStorage.getItem('cart')) || [];
            const cartCount = document.getElementById('cart-count');
            if (cartCount) {
                const totalItems = cart.reduce((sum, item) => sum + item.quantity, 0);
                cartCount.textContent = totalItems;
            }
        });
    </script>
    
<!-- نظام الذكاء الاصطناعي -->
<script src="js/chat-ai-simple.js"></script>
<script>
    // مساعدة في تفاصيل المنتج
    document.addEventListener('DOMContentLoaded', function() {
        const addToCartBtn = document.querySelector('.btn-cart');
        if (addToCartBtn) {
            addToCartBtn.addEventListener('click', function() {
                const productName = document.querySelector('h1').textContent;
                console.log(`🤖 المنتج المضاف: ${productName}`);
            });
        }
    });
</script>
</body>
</html>