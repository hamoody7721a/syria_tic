<?php
// products.php - صفحة محسنة بالليرة السورية
include 'includes/config.php';

$category = $_GET['category'] ?? '';
$search = $_GET['search'] ?? '';
$products = getProducts(null, $category ?: null);

if ($search) {
    $products = array_filter($products, function($product) use ($search) {
        return stripos($product['name'], $search) !== false || 
               stripos($product['description'], $search) !== false;
    });
}
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>جميع المنتجات - سيرياتيك ستور</title>
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="css/unified-colors.css">
    <style>
    /* تحسينات لشريط البحث والفلاتر */
    .filters {
        background: var(--gradient-primary);
        padding: 2.5rem;
        border-radius: var(--radius-xl);
        margin-bottom: 3rem;
        box-shadow: var(--shadow-xl);
        border: 1px solid rgba(255,255,255,0.2);
        position: relative;
        overflow: hidden;
    }

    .filters::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1000 1000"><polygon fill="rgba(255,255,255,0.05)" points="0,1000 1000,0 1000,1000"/></svg>');
        background-size: cover;
    }

    .filter-form {
        display: grid;
        grid-template-columns: 2fr 1fr auto auto;
        gap: 1.5rem;
        align-items: end;
        position: relative;
        z-index: 2;
    }

    .filter-group {
        display: flex;
        flex-direction: column;
    }

    .filter-group label {
        color: white;
        margin-bottom: 0.8rem;
        font-weight: 600;
        font-size: 1rem;
        text-shadow: 0 2px 4px rgba(0,0,0,0.3);
    }

    .filter-group input,
    .filter-group select {
        padding: 1rem 1.2rem;
        border: 2px solid rgba(255,255,255,0.3);
        border-radius: var(--radius-lg);
        font-size: 1rem;
        background: rgba(255,255,255,0.9);
        backdrop-filter: blur(10px);
        transition: var(--transition);
        color: var(--text-dark);
        font-family: inherit;
    }

    .filter-group input:focus,
    .filter-group select:focus {
        outline: none;
        border-color: white;
        background: white;
        box-shadow: 0 0 0 3px rgba(255,255,255,0.3);
        transform: translateY(-2px);
    }

    .filter-group input::placeholder {
        color: var(--text-lighter);
    }

    /* تحسينات للأزرار */
    .filter-form .btn {
        padding: 1rem 2rem;
        border-radius: var(--radius-lg);
        font-weight: 700;
        transition: var(--transition);
        border: none;
        cursor: pointer;
        font-size: 1rem;
        height: fit-content;
    }

    .filter-form .btn-primary {
        background: rgba(255,255,255,0.2);
        color: white;
        border: 2px solid rgba(255,255,255,0.3);
        backdrop-filter: blur(10px);
    }

    .filter-form .btn-primary:hover {
        background: white;
        color: var(--primary-color);
        transform: translateY(-3px);
        box-shadow: var(--shadow-lg);
    }

    .filter-form .btn-outline {
        background: transparent;
        color: white;
        border: 2px solid white;
    }

    .filter-form .btn-outline:hover {
        background: white;
        color: var(--primary-color);
        transform: translateY(-3px);
    }

    /* تصميم متجاوب */
    @media (max-width: 1024px) {
        .filter-form {
            grid-template-columns: 1fr 1fr;
            gap: 1rem;
        }
    }

    @media (max-width: 768px) {
        .filter-form {
            grid-template-columns: 1fr;
            gap: 1rem;
        }
        
        .filters {
            padding: 2rem 1.5rem;
            border-radius: var(--radius-lg);
        }
        
        .filter-form .btn {
            width: 100%;
        }
    }

    /* تحسينات إضافية للبحث */
    .search-container {
        position: relative;
    }

    .search-icon {
        position: absolute;
        left: 1rem;
        top: 50%;
        transform: translateY(-50%);
        color: var(--text-lighter);
        font-size: 1.2rem;
    }

    .filter-group input {
        padding-right: 1.2rem;
        padding-left: 3rem;
    }

    /* تحسينات للعنوان */
    .products-page {
        max-width: 1400px;
        margin: 0 auto;
        padding: 2rem 1rem;
    }

    .page-title {
        text-align: center;
        margin-bottom: 3rem;
        color: var(--text-dark);
    }

    .page-title h1 {
        font-size: 2.5rem;
        margin-bottom: 0.5rem;
        background: var(--gradient-primary);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
    }

    .page-title p {
        color: var(--text-light);
        font-size: 1.1rem;
    }

    /* حالة عدم وجود منتجات */
    .no-products {
        text-align: center;
        padding: 4rem 2rem;
        background: var(--bg-white);
        border-radius: var(--radius-lg);
        box-shadow: var(--shadow);
        margin: 2rem 0;
    }

    .no-products h3 {
        color: var(--text-dark);
        margin-bottom: 1rem;
        font-size: 1.5rem;
    }

    .no-products p {
        color: var(--text-light);
        margin-bottom: 2rem;
    }

    /* عدادات المنتجات */
    .products-count {
        text-align: center;
        margin: 2rem 0;
        color: var(--text-light);
        font-size: 1.1rem;
    }

    .products-count strong {
        color: var(--primary-color);
        font-size: 1.2rem;
    }

    /* تحسينات لكروت المنتجات بدون أزرار سلة */
    .product-actions {
        display: flex;
        gap: 0.8rem;
        margin-top: 1.5rem;
        justify-content: center;
    }

    .product-actions .btn {
        padding: 10px 20px;
        font-size: 0.9rem;
    }

    .view-details-btn {
        background: var(--gradient-primary);
        color: white;
        border: none;
        border-radius: var(--radius);
        padding: 10px 20px;
        text-decoration: none;
        font-weight: 600;
        transition: var(--transition);
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
    }

    .view-details-btn:hover {
        transform: translateY(-2px);
        box-shadow: 0 5px 15px rgba(13, 71, 161, 0.4);
    }
    
    /* شبكة المنتجات */
    .products-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
        gap: 2rem;
        padding: 2rem 0;
    }
    
    .product-card {
        background: var(--bg-white);
        border-radius: var(--radius-lg);
        overflow: hidden;
        box-shadow: var(--shadow);
        border: 1px solid var(--border-color);
        transition: var(--transition);
    }
    
    .product-card:hover {
        transform: translateY(-5px);
        box-shadow: var(--shadow-md);
        border-color: var(--primary-color);
    }
    
    .product-image {
        height: 200px;
        overflow: hidden;
        position: relative;
        background: var(--bg-light);
    }
    
    .product-image img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        transition: transform 0.5s ease;
    }
    
    .product-card:hover .product-image img {
        transform: scale(1.05);
    }
    
    .discount-badge {
        position: absolute;
        top: 15px;
        left: 15px;
        background: var(--danger-color);
        color: white;
        padding: 5px 12px;
        border-radius: var(--radius-full);
        font-size: 0.8rem;
        font-weight: 700;
        box-shadow: var(--shadow-sm);
    }
    
    .product-info {
        padding: 1.5rem;
    }
    
    .product-info h3 {
        margin: 0 0 0.8rem 0;
        color: var(--text-dark);
        font-size: 1.2rem;
        font-weight: 700;
    }
    
    .product-description {
        color: var(--text-light);
        font-size: 0.9rem;
        margin-bottom: 1rem;
        line-height: 1.5;
    }
    
    .product-price {
        display: flex;
        align-items: center;
        gap: 1rem;
        margin-bottom: 1rem;
    }
    
    .current-price {
        font-size: 1.3rem;
        font-weight: 800;
        color: var(--primary-color);
    }
    
    .old-price {
        font-size: 1rem;
        color: var(--text-lighter);
        text-decoration: line-through;
    }
    
    .product-stock {
        font-size: 0.9rem;
        color: var(--text-light);
        margin-bottom: 1rem;
    }
    
    .stock-low {
        color: var(--danger-color);
        font-weight: 600;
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
                <li><a href="products.php" class="active">جميع المنتجات</a></li>
                <li><a href="cart.php">عربة التسوق (<span id="cart-count">0</span>)</a></li>
                <li><a href="admin/login.php">لوحة التحكم</a></li>
            </ul>
        </nav>
    </header>

    <section class="products-page">
        <div class="page-title">
            <h1>🛍️ جميع المنتجات</h1>
            <p>اكتشف مجموعتنا الكاملة من الأجهزة الإلكترونية</p>
        </div>

        <!-- شريط البحث والفلاتر المحسن -->
        <div class="filters">
            <form method="GET" class="filter-form">
                <div class="filter-group search-container">
                    <label for="search">🔍 ابحث عن منتج</label>
                    <input type="text" id="search" name="search" value="<?php echo htmlspecialchars($search); ?>" 
                           placeholder="اكتب اسم المنتج الذي تبحث عنه...">
                </div>
                
                <div class="filter-group">
                    <label for="category">📂 اختر الفئة</label>
                    <select id="category" name="category">
                        <option value="">جميع الفئات</option>
                        <option value="هواتف" <?php echo $category == 'هواتف' ? 'selected' : ''; ?>>📱 هواتف</option>
                        <option value="أجهزة لوحية" <?php echo $category == 'أجهزة لوحية' ? 'selected' : ''; ?>>💻 أجهزة لوحية</option>
                        <option value="لابتوبات" <?php echo $category == 'لابتوبات' ? 'selected' : ''; ?>>🖥️ لابتوبات</option>
                        <option value="ساعات ذكية" <?php echo $category == 'ساعات ذكية' ? 'selected' : ''; ?>>⌚ ساعات ذكية</option>
                        <option value="إكسسوارات" <?php echo $category == 'إكسسوارات' ? 'selected' : ''; ?>>🎧 إكسسوارات</option>
                    </select>
                </div>
                
                <button type="submit" class="btn btn-primary">🔍 تطبيق البحث</button>
                <a href="products.php" class="btn btn-outline">🔄 إعادة تعيين</a>
            </form>
        </div>

        <!-- عداد المنتجات -->
        <div class="products-count">
            <strong><?php echo count($products); ?></strong> منتج متاح
            <?php if($category): ?>
                في فئة <strong><?php echo htmlspecialchars($category); ?></strong>
            <?php endif; ?>
            <?php if($search): ?>
                للبحث "<strong><?php echo htmlspecialchars($search); ?></strong>"
            <?php endif; ?>
        </div>

        <!-- شبكة المنتجات -->
        <div class="products-grid">
            <?php if (empty($products)): ?>
                <div class="no-products">
                    <div style="font-size: 4rem; margin-bottom: 1rem;">😔</div>
                    <h3>لم نعثر على منتجات</h3>
                    <p>لم نجد منتجات تطابق بحثك. حاول استخدام كلمات بحث مختلفة أو استعرض جميع الفئات.</p>
                    <a href="products.php" class="btn btn-primary">عرض جميع المنتجات</a>
                </div>
            <?php else: ?>
                <?php foreach($products as $product): ?>
                <div class="product-card">
                    <div class="product-image">
                        <img src="<?php echo $product['image'] ?: 'images/placeholder.jpg'; ?>" 
                             alt="<?php echo htmlspecialchars($product['name']); ?>"
                             loading="lazy">
                        <?php if($product['old_price'] && $product['old_price'] > $product['price']): ?>
                        <span class="discount-badge">
                            🔥 وفر <?php echo number_format((($product['old_price'] - $product['price']) / $product['old_price']) * 100, 0); ?>%
                        </span>
                        <?php endif; ?>
                    </div>
                    <div class="product-info">
                        <h3><?php echo htmlspecialchars($product['name']); ?></h3>
                        <p class="product-description"><?php echo htmlspecialchars(substr($product['description'], 0, 80) . '...'); ?></p>
                        <div class="product-price">
                            <!-- تم التحديث هنا: من ر.س إلى ل.س -->
                            <span class="current-price"><?php echo number_format($product['price']); ?> ل.س</span>
                            <?php if($product['old_price'] && $product['old_price'] > $product['price']): ?>
                            <!-- تم التحديث هنا: من ر.س إلى ل.س -->
                            <span class="old-price"><?php echo number_format($product['old_price']); ?> ل.س</span>
                            <?php endif; ?>
                        </div>
                        <div class="product-stock">
                            <small>📦 المخزون: <?php echo $product['stock']; ?> قطعة</small>
                        </div>
                        
                        <!-- أزرار المعدلة بدون إضافة للسلة -->
                        <div class="product-actions">
                            <a href="product-details.php?id=<?php echo $product['id']; ?>" class="view-details-btn">
                                📖 عرض التفاصيل
                            </a>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </section>

    <footer class="footer">
        <div class="footer-content">
            <p>&copy; 2024 سيرياتيك ستور. جميع الحقوق محفوظة.</p>
        </div>
    </footer>

<!-- نظام الذكاء الاصطناعي -->
<script src="js/chat-ai-simple.js"></script>
<script>
    // مساعدة الذكاء الاصطناعي في البحث عن المنتجات
    document.addEventListener('DOMContentLoaded', function() {
        const searchInput = document.getElementById('search');
        if (searchInput) {
            searchInput.addEventListener('search', function() {
                const query = this.value;
                if (query.length > 2) {
                    // يمكن إضافة تفاعل مع الذكاء الاصطناعي هنا
                    console.log('بحث عن:', query);
                }
            });
        }
    });
</script>

    <script>
        // تحديث عداد عربة التسوق
        document.addEventListener('DOMContentLoaded', function() {
            const cart = JSON.parse(localStorage.getItem('cart') || '[]');
            const cartCount = document.getElementById('cart-count');
            if (cartCount) {
                const totalItems = cart.reduce((sum, item) => sum + (item.quantity || 1), 0);
                cartCount.textContent = totalItems;
            }
        });

        // دالة لتنسيق السعر بالليرة السورية
        function formatPrice(price) {
            return new Intl.NumberFormat('ar-SY', {
                minimumFractionDigits: 0,
                maximumFractionDigits: 0
            }).format(price) + ' ل.س';
        }
    </script>
</body>
</html>