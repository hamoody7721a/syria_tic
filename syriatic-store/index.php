<?php
// index.php - سيرياتيك ستور
include 'includes/config.php';

// جلب المنتجات المميزة
$featuredProducts = getFeaturedProducts(6);

// جلب الفئات
$categories = ['هواتف', 'أجهزة لوحية', 'لابتوبات', 'ساعات ذكية', 'إكسسوارات'];

// جلب أحدث المنتجات
$latestProducts = getProducts(8);
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>سيرياتيك ستور - المتجر الإلكتروني السوري الأول</title>
    <meta name="description" content="اكتشف أفضل الأجهزة الإلكترونية والتقنيات الحديثة في سوريا مع سيرياتيك ستور">
    <style>
        /* أنماط عامة */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: #f8fafc;
            color: #1e293b;
            line-height: 1.6;
        }

        a {
            text-decoration: none;
            color: inherit;
        }

        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 1rem;
        }

        /* الهيدر */
        .header {
            background: white;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            position: sticky;
            top: 0;
            z-index: 1000;
        }

        .nav {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 1rem 0;
        }

        .nav-brand {
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .nav-brand h2 {
            color: #0d47a1;
            font-size: 1.8rem;
        }

        .nav-links {
            display: flex;
            list-style: none;
            gap: 2rem;
            align-items: center;
        }

        .nav-links a {
            font-weight: 600;
            padding: 0.5rem 1rem;
            border-radius: 8px;
            transition: all 0.3s ease;
        }

        .nav-links a:hover {
            background: #f1f5f9;
            color: #0d47a1;
        }

        .nav-links a.active {
            background: #0d47a1;
            color: white;
        }

        #cart-count {
            background: #ef4444;
            color: white;
            padding: 0.2rem 0.6rem;
            border-radius: 20px;
            font-size: 0.8rem;
            margin-right: 0.5rem;
        }

        /* الهيرو */
        .hero {
            background: linear-gradient(135deg, #0d47a1 0%, #1565c0 100%);
            color: white;
            padding: 5rem 0;
            text-align: center;
            position: relative;
            overflow: hidden;
        }

        .hero::before {
            content: '';
            position: absolute;
            top: 0;
            right: 0;
            bottom: 0;
            left: 0;
            background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1000 1000"><circle fill="rgba(255,255,255,0.05)" cx="500" cy="500" r="400"/></svg>');
            background-size: cover;
        }

        .hero-content {
            position: relative;
            z-index: 2;
            max-width: 800px;
            margin: 0 auto;
        }

        .hero h1 {
            font-size: 3.5rem;
            margin-bottom: 1.5rem;
            font-weight: 800;
            line-height: 1.2;
        }

        .hero p {
            font-size: 1.3rem;
            margin-bottom: 2.5rem;
            opacity: 0.9;
            max-width: 600px;
            margin: 0 auto 2.5rem;
        }

        .btn {
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            padding: 1rem 2.5rem;
            border-radius: 50px;
            font-weight: 700;
            font-size: 1.1rem;
            transition: all 0.3s ease;
            border: none;
            cursor: pointer;
        }

        .btn-primary {
            background: linear-gradient(135deg, #ff6f00, #ff8f00);
            color: white;
            box-shadow: 0 5px 20px rgba(255, 111, 0, 0.3);
        }

        .btn-primary:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 30px rgba(255, 111, 0, 0.4);
        }

        .btn-outline {
            background: transparent;
            color: white;
            border: 2px solid white;
        }

        .btn-outline:hover {
            background: white;
            color: #0d47a1;
            transform: translateY(-2px);
        }

        /* الإحصائيات */
        .stats-section {
            padding: 4rem 0;
            background: white;
        }

        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 2rem;
        }

        .stat-card {
            text-align: center;
            padding: 2rem;
            border-radius: 20px;
            background: #f8fafc;
            border: 2px solid #e2e8f0;
            transition: all 0.3s ease;
        }

        .stat-card:hover {
            transform: translateY(-10px);
            border-color: #0d47a1;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
        }

        .stat-icon {
            font-size: 3rem;
            margin-bottom: 1rem;
            display: block;
        }

        .stat-number {
            font-size: 2.5rem;
            font-weight: 800;
            color: #0d47a1;
            display: block;
            margin-bottom: 0.5rem;
        }

        .stat-label {
            font-size: 1.1rem;
            color: #64748b;
            font-weight: 600;
        }

        /* الفئات */
        .categories-section {
            padding: 5rem 0;
            background: #f1f5f9;
        }

        .section-title {
            text-align: center;
            margin-bottom: 3rem;
        }

        .section-title h2 {
            font-size: 2.5rem;
            color: #0d47a1;
            margin-bottom: 1rem;
            position: relative;
            display: inline-block;
        }

        .section-title h2::after {
            content: '';
            position: absolute;
            bottom: -10px;
            left: 50%;
            transform: translateX(-50%);
            width: 100px;
            height: 4px;
            background: #ff6f00;
            border-radius: 2px;
        }

        .section-title p {
            color: #64748b;
            font-size: 1.2rem;
        }

        .categories-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 1.5rem;
        }

        .category-card {
            background: white;
            border-radius: 15px;
            padding: 2rem;
            text-align: center;
            box-shadow: 0 5px 15px rgba(0,0,0,0.08);
            transition: all 0.3s ease;
            border: 2px solid transparent;
        }

        .category-card:hover {
            transform: translateY(-10px);
            border-color: #0d47a1;
            box-shadow: 0 10px 25px rgba(0,0,0,0.15);
        }

        .category-icon {
            font-size: 3rem;
            margin-bottom: 1rem;
            display: block;
        }

        .category-card h3 {
            font-size: 1.3rem;
            color: #1e293b;
            margin-bottom: 0.5rem;
        }

        .category-card p {
            color: #64748b;
            font-size: 0.9rem;
        }

        /* المنتجات المميزة */
        .featured-section {
            padding: 5rem 0;
            background: white;
        }

        .products-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
            gap: 2rem;
        }

        .product-card {
            background: white;
            border-radius: 20px;
            overflow: hidden;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
            transition: all 0.3s ease;
            border: 1px solid #e2e8f0;
        }

        .product-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 15px 35px rgba(0,0,0,0.15);
        }

        .product-image {
            height: 200px;
            overflow: hidden;
            position: relative;
            background: #f8f9fa;
        }

        .product-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.5s ease;
        }

        .product-card:hover .product-image img {
            transform: scale(1.1);
        }

        .product-info {
            padding: 1.5rem;
        }

        .product-info h3 {
            font-size: 1.2rem;
            margin-bottom: 0.8rem;
            color: #1e293b;
            font-weight: 700;
        }

        .product-description {
            color: #64748b;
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
            color: #0d47a1;
        }

        .old-price {
            font-size: 1rem;
            color: #94a3b8;
            text-decoration: line-through;
        }

        .product-stock {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            font-size: 0.9rem;
            margin-bottom: 1rem;
        }

        .stock-available {
            color: #059669;
            background: #dcfce7;
            padding: 0.2rem 0.6rem;
            border-radius: 10px;
        }

        .stock-low {
            color: #dc2626;
            background: #fee2e2;
            padding: 0.2rem 0.6rem;
            border-radius: 10px;
        }

        .product-actions {
            display: flex;
            gap: 0.5rem;
        }

        .btn-view {
            background: #0d47a1;
            color: white;
            padding: 0.7rem 1.5rem;
            border-radius: 8px;
            font-size: 0.9rem;
            font-weight: 600;
            flex: 1;
            text-align: center;
        }

        .btn-view:hover {
            background: #1565c0;
            transform: translateY(-2px);
        }

        /* المميزات */
        .features-section {
            padding: 5rem 0;
            background: linear-gradient(135deg, #f1f5f9 0%, #e2e8f0 100%);
        }

        .features-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 2rem;
        }

        .feature-card {
            background: white;
            padding: 2rem;
            border-radius: 15px;
            text-align: center;
            box-shadow: 0 5px 15px rgba(0,0,0,0.08);
            transition: all 0.3s ease;
            border: 2px solid transparent;
        }

        .feature-card:hover {
            transform: translateY(-10px);
            border-color: #0d47a1;
            box-shadow: 0 15px 30px rgba(0,0,0,0.12);
        }

        .feature-icon {
            font-size: 3rem;
            margin-bottom: 1.5rem;
            display: block;
        }

        .feature-card h3 {
            font-size: 1.3rem;
            margin-bottom: 1rem;
            color: #1e293b;
        }

        .feature-card p {
            color: #64748b;
            line-height: 1.6;
        }

        /* قسم الدعوة */
        .cta-section {
            padding: 6rem 0;
            background: linear-gradient(135deg, #0d47a1 0%, #1565c0 100%);
            color: white;
            text-align: center;
            position: relative;
            overflow: hidden;
        }

        .cta-section::before {
            content: '';
            position: absolute;
            top: 0;
            right: 0;
            bottom: 0;
            left: 0;
            background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1000 1000"><path fill="rgba(255,255,255,0.05)" d="M0,0 L1000,0 L1000,1000 L0,1000 Z M200,200 L800,200 L800,800 L200,800 Z"/></svg>');
            background-size: cover;
        }

        .cta-content {
            position: relative;
            z-index: 2;
            max-width: 800px;
            margin: 0 auto;
        }

        .cta-content h2 {
            font-size: 3rem;
            margin-bottom: 1.5rem;
            font-weight: 800;
        }

        .cta-content p {
            font-size: 1.3rem;
            margin-bottom: 2.5rem;
            opacity: 0.9;
            line-height: 1.6;
        }

        .whatsapp-btn {
            background: linear-gradient(135deg, #25D366, #128C7E);
            color: white;
            padding: 1.2rem 3rem;
            border-radius: 50px;
            font-weight: 700;
            font-size: 1.2rem;
            display: inline-flex;
            align-items: center;
            gap: 1rem;
            transition: all 0.3s ease;
            box-shadow: 0 5px 20px rgba(37, 211, 102, 0.3);
            border: none;
            cursor: pointer;
        }

        .whatsapp-btn:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 30px rgba(37, 211, 102, 0.4);
        }

        /* الفوتر */
        .footer {
            background: #1e293b;
            color: white;
            padding: 4rem 0 2rem;
        }

        .footer-content {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 3rem;
            margin-bottom: 3rem;
        }

        .footer-col h3 {
            font-size: 1.3rem;
            margin-bottom: 1.5rem;
            color: white;
            position: relative;
            padding-bottom: 0.8rem;
        }

        .footer-col h3::after {
            content: '';
            position: absolute;
            bottom: 0;
            right: 0;
            width: 50px;
            height: 3px;
            background: #ff6f00;
        }

        .footer-col p {
            color: #cbd5e1;
            line-height: 1.8;
            margin-bottom: 1.5rem;
        }

        .footer-links {
            list-style: none;
        }

        .footer-links li {
            margin-bottom: 0.8rem;
        }

        .footer-links a {
            color: #cbd5e1;
            transition: color 0.3s ease;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .footer-links a:hover {
            color: white;
        }

        .contact-info {
            color: #cbd5e1;
        }

        .contact-info p {
            margin-bottom: 0.8rem;
            display: flex;
            align-items: center;
            gap: 0.8rem;
        }

        .copyright {
            text-align: center;
            padding-top: 2rem;
            border-top: 1px solid #334155;
            color: #94a3b8;
            font-size: 0.9rem;
        }

        .copyright a {
            color: #ff6f00;
        }

        /* تصميم متجاوب */
        @media (max-width: 768px) {
            .hero h1 {
                font-size: 2.5rem;
            }

            .hero p {
                font-size: 1.1rem;
            }

            .section-title h2 {
                font-size: 2rem;
            }

            .cta-content h2 {
                font-size: 2.2rem;
            }

            .nav {
                flex-direction: column;
                gap: 1rem;
            }

            .nav-links {
                gap: 1rem;
            }

            .products-grid {
                grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));
                gap: 1.5rem;
            }
        }

        @media (max-width: 480px) {
            .hero {
                padding: 3rem 0;
            }

            .hero h1 {
                font-size: 2rem;
            }

            .btn {
                padding: 0.8rem 1.5rem;
                font-size: 1rem;
            }

            .stat-card {
                padding: 1.5rem 1rem;
            }
        }


        
    </style>
</head>
<body>
    <!-- الهيدر -->
    <header class="header">
        <nav class="nav container">
            <div class="nav-brand">
                <h2>⚡ سيرياتيك ستور</h2>
            </div>
            <ul class="nav-links">
                <li><a href="index.php" class="active">🏠 الرئيسية</a></li>
                <li><a href="products.php">🛍️ المنتجات</a></li>
                <li><a href="cart.php">🛒 العربة (<span id="cart-count">0</span>)</a></li>
            </ul>
        </nav>
    </header>

    <!-- الهيرو -->
    <section class="hero">
        <div class="hero-content container">
            <h1>سيرياتيك ستور 🚀</h1>
            <p>المتجر الإلكتروني السوري الأول لأحدث الأجهزة التقنية بأفضل الأسعار</p>
            <div style="display: flex; gap: 1rem; justify-content: center; flex-wrap: wrap; margin-top: 2.5rem;">
                <a href="products.php" class="btn btn-primary">
                    🛍️ تصفح المنتجات
                </a>
                <a href="https://wa.me/963987415935" target="_blank" class="btn btn-outline">
                    💬 تواصل معنا
                </a>
            </div>
        </div>
    </section>

    <!-- الإحصائيات -->
    <section class="stats-section">
        <div class="container">
            <div class="stats-grid">
                <div class="stat-card">
                    <span class="stat-icon">📱</span>
                    <span class="stat-number">+50</span>
                    <span class="stat-label">منتج إلكتروني</span>
                </div>
                <div class="stat-card">
                    <span class="stat-icon">⭐</span>
                    <span class="stat-number">4.9</span>
                    <span class="stat-label">تقييم العملاء</span>
                </div>
                <div class="stat-card">
                    <span class="stat-icon">🚚</span>
                    <span class="stat-number">24</span>
                    <span class="stat-label">ساعة شحن</span>
                </div>
                <div class="stat-card">
                    <span class="stat-icon">🛡️</span>
                    <span class="stat-number">100%</span>
                    <span class="stat-label">ضمان الجودة</span>
                </div>
            </div>
        </div>
    </section>

    <!-- الفئات -->
    <section class="categories-section">
        <div class="container">
            <div class="section-title">
                <h2>📂 فئات المنتجات</h2>
                <p>اكتشف مجموعتنا المتنوعة من الفئات الإلكترونية</p>
            </div>
            <div class="categories-grid">
                <a href="products.php?category=هواتف" class="category-card">
                    <span class="category-icon">📱</span>
                    <h3>الهواتف الذكية</h3>
                    <p>أحدث الهواتف من أفضل الماركات العالمية</p>
                </a>
                <a href="products.php?category=لابتوبات" class="category-card">
                    <span class="category-icon">💻</span>
                    <h3>اللابتوبات</h3>
                    <p>لابتوبات قوية للألعاب والعمل والدراسة</p>
                </a>
                <a href="products.php?category=أجهزة لوحية" class="category-card">
                    <span class="category-icon">📱</span>
                    <h3>الأجهزة اللوحية</h3>
                    <p>أجهزة لوحية متطورة للترفيه والعمل</p>
                </a>
                <a href="products.php?category=ساعات ذكية" class="category-card">
                    <span class="category-icon">⌚</span>
                    <h3>الساعات الذكية</h3>
                    <p>ساعات ذكية بتقنيات متطورة</p>
                </a>
                <a href="products.php?category=إكسسوارات" class="category-card">
                    <span class="category-icon">🎧</span>
                    <h3>الإكسسوارات</h3>
                    <p>سماعات، شواحن، وأكسسوارات متنوعة</p>
                </a>
            </div>
        </div>
    </section>



    <!-- المميزات -->
    <section class="features-section">
        <div class="container">
            <div class="section-title">
                <h2>✨ لماذا سيرياتيك ستور؟</h2>
                <p>نقدم لكم أفضل تجربة تسوق إلكتروني في سوريا</p>
            </div>
            
            <div class="features-grid">
                <div class="feature-card">
                    <span class="feature-icon">🚀</span>
                    <h3>توصيل سريع</h3>
                    <p>توصيل خلال 24 ساعة لجميع مناطق سوريا بأحدث وسائل النقل</p>
                </div>
                
                
                <div class="feature-card">
                    <span class="feature-icon">💎</span>
                    <h3>جودة عالية</h3>
                    <p>نختار أفضل المنتجات العالمية بمواصفات تناسب المستخدم السوري</p>
                </div>
                
                <div class="feature-card">
                    <span class="feature-icon">📞</span>
                    <h3>دعم فني 24/7</h3>
                    <p>فريق دعم فني متخصص جاهز للإجابة على استفساراتك</p>
                </div>
                
                <div class="feature-card">
                    <span class="feature-icon">💳</span>
                    <h3>دفع آمن</h3>
                    <p>نظام دفع نقداً عند الاستلام مع تأمين كامل للبيانات</p>
                </div>
                

            </div>
        </div>
    </section>

    <!-- قسم الدعوة -->
    <section class="cta-section">
        <div class="cta-content container">
            <h2>🚀 انطلق في تجربة التسوق التقني!</h2>
            <p>انضم إلى آلاف العملاء الراضين عن خدماتنا في جميع أنحاء سوريا</p>
            
            <div style="display: flex; gap: 1.5rem; justify-content: center; flex-wrap: wrap; margin-top: 2.5rem;">
                <a href="products.php" class="btn btn-primary" style="font-size: 1.2rem; padding: 1.2rem 3rem;">
                    🛍️ ابدأ التسوق الآن
                </a>
                
                <button onclick="window.open('https://wa.me/963987415935', '_blank')" class="whatsapp-btn">
                    <span>💬</span>
                    تواصل عبر واتساب
                </button>
            </div>
            
            <div style="margin-top: 3rem; display: flex; align-items: center; justify-content: center; gap: 1rem; flex-wrap: wrap; font-size: 1.1rem;">
                <span>📞 للاستفسار:</span>
                <a href="tel:+963987415935" style="color: white; text-decoration: none; font-weight: 700;">
                    +963 987 415 935
                </a>
                <span>•</span>
                <span>📧 البريد:</span>
                <a href="mailto:info@syriatic-store.com" style="color: white; text-decoration: none; font-weight: 700;">
                    info@syriatic-store.com
                </a>
            </div>
        </div>
    </section>

    <!-- الفوتر -->
    <footer class="footer">
        <div class="container">
            <div class="footer-content">
                <div class="footer-col">
                    <h3>⚡ سيرياتيك ستور</h3>
                    <p>المتجر الإلكتروني السوري الأول لأحدث الأجهزة التقنية والإلكترونية. نقدم لكم تجربة تسوق فريدة بجودة عالية وأسعار تنافسية.</p>
                </div>
                
                <div class="footer-col">
                    <h3>روابط سريعة</h3>
                    <ul class="footer-links">
                        <li><a href="index.php"><span>🏠</span> الرئيسية</a></li>
                        <li><a href="products.php"><span>🛍️</span> جميع المنتجات</a></li>
                        <li><a href="cart.php"><span>🛒</span> عربة التسوق</a></li>
                    </ul>
                </div>
                
                <div class="footer-col">
                    <h3>معلومات الاتصال</h3>
                    <div class="contact-info">
                        <p><span>📞</span> +963 987 415 935</p>
                        <p><span>📧</span> info@syriatic-store.com</p>
                        <p><span>🏢</span> دمشق، سوريا</p>
                    </div>
                </div>
            </div>
            
            <div class="copyright">
                <p>&copy; 2024-<?php echo date('Y'); ?> سيرياتيك ستور. جميع الحقوق محفوظة.</p>
                <p>تم التطوير بدقة عالية لتقديم أفضل تجربة تسوق إلكتروني في سوريا</p>
            </div>
        </div>
    </footer>

 <!-- شات بوت الذكاء الاصطناعي -->
<script>
    // تحديث عداد عربة التسوق
    document.addEventListener('DOMContentLoaded', function() {
        const cart = JSON.parse(localStorage.getItem('cart')) || [];
        const cartCount = document.getElementById('cart-count');
        if (cartCount) {
            const totalItems = cart.reduce((sum, item) => sum + (item.quantity || 0), 0);
            cartCount.textContent = totalItems;
        }
    });
</script>
<!-- نظام الذكاء الاصطناعي -->
<script src="js/chat-ai-simple.js"></script>
<script>
    // تفعيل الشات بوت تلقائياً بعد تحميل الصفحة
    document.addEventListener('DOMContentLoaded', function() {
        setTimeout(function() {
            console.log('🤖 نظام الذكاء الاصطناعي جاهز في الصفحة الرئيسية');
            
            // يمكنك إضافة رسالة ترحيب تلقائية هنا
            // window.openChatWithMessage('مرحبا');
        }, 2000);
    });
</script>

</body>
</html>