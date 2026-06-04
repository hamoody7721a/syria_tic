<?php
// admin/index.php - محدث مع التصميم الموحد
include '../includes/config.php';

if (!isset($_SESSION['admin_logged_in']) || !$_SESSION['admin_logged_in']) {
    header('Location: login.php');
    exit;
}

// إحصائيات
$stmt = $pdo->query("SELECT COUNT(*) as total_products FROM products");
$total_products = $stmt->fetch(PDO::FETCH_ASSOC)['total_products'];

$stmt = $pdo->query("SELECT SUM(stock * price) as total_value FROM products");
$total_value = $stmt->fetch(PDO::FETCH_ASSOC)['total_value'] ?: 0;

$stmt = $pdo->query("SELECT COUNT(*) as low_stock FROM products WHERE stock < 10");
$low_stock = $stmt->fetch(PDO::FETCH_ASSOC)['low_stock'];

$stmt = $pdo->query("SELECT COUNT(*) as featured FROM products WHERE featured = 1");
$featured = $stmt->fetch(PDO::FETCH_ASSOC)['featured'];
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>لوحة التحكم - سيرياتيك ستور</title>
    <link rel="stylesheet" href="../css/admin.css">
    <link rel="stylesheet" href="../css/unified-colors.css">
    <style>
        .admin-body {
            display: flex;
            min-height: 100vh;
            background: var(--bg-light);
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        .sidebar {
            width: 280px;
            background: var(--gradient-primary);
            color: white;
            padding: 2rem 1.5rem;
            position: fixed;
            height: 100vh;
            overflow-y: auto;
            box-shadow: var(--shadow-lg);
        }

        .sidebar-header {
            text-align: center;
            margin-bottom: 3rem;
            padding-bottom: 2rem;
            border-bottom: 2px solid rgba(255,255,255,0.2);
        }

        .sidebar-header h3 {
            margin: 0;
            font-size: 1.5rem;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 0.8rem;
        }

        .sidebar-header p {
            margin: 0.5rem 0 0 0;
            opacity: 0.8;
            font-size: 0.9rem;
        }

        .sidebar-nav {
            display: flex;
            flex-direction: column;
            gap: 0.5rem;
        }

        .nav-item {
            padding: 1rem 1.2rem;
            color: white;
            text-decoration: none;
            border-radius: var(--radius);
            display: flex;
            align-items: center;
            gap: 1rem;
            transition: var(--transition);
            font-weight: 500;
        }

        .nav-item:hover {
            background: rgba(255,255,255,0.1);
            transform: translateX(5px);
        }

        .nav-item.active {
            background: rgba(255,255,255,0.2);
            font-weight: 600;
        }

        .nav-item.logout {
            margin-top: 2rem;
            background: rgba(239, 68, 68, 0.2);
            border: 1px solid rgba(239, 68, 68, 0.3);
        }

        .nav-item.logout:hover {
            background: rgba(239, 68, 68, 0.3);
        }

        .main-content {
            flex: 1;
            margin-right: 280px;
            padding: 2rem;
        }

        .content-header {
            margin-bottom: 2.5rem;
        }

        .content-header h1 {
            font-size: 2.5rem;
            color: var(--text-dark);
            margin-bottom: 0.5rem;
        }

        .content-header p {
            color: var(--text-light);
            font-size: 1.1rem;
        }

        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 1.5rem;
            margin-bottom: 3rem;
        }

        .stat-card {
            background: var(--bg-white);
            padding: 2rem;
            border-radius: var(--radius-lg);
            box-shadow: var(--shadow);
            display: flex;
            align-items: center;
            gap: 1.5rem;
            border: 1px solid var(--border-color);
            transition: var(--transition);
        }

        .stat-card:hover {
            transform: translateY(-5px);
            box-shadow: var(--shadow-lg);
        }

        .stat-icon {
            width: 70px;
            height: 70px;
            background: var(--gradient-primary);
            border-radius: var(--radius-lg);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.8rem;
            color: white;
        }

        .stat-info h3 {
            font-size: 2rem;
            margin: 0;
            color: var(--text-dark);
        }

        .stat-info p {
            margin: 0.3rem 0 0 0;
            color: var(--text-light);
            font-size: 0.9rem;
        }

        .quick-actions {
            background: var(--bg-white);
            border-radius: var(--radius-lg);
            padding: 2rem;
            box-shadow: var(--shadow);
            margin-bottom: 2rem;
            border: 1px solid var(--border-color);
        }

        .quick-actions h2 {
            margin-top: 0;
            color: var(--text-dark);
            margin-bottom: 1.5rem;
        }

        .actions-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 1.5rem;
        }

        .action-card {
            background: var(--bg-lighter);
            padding: 1.5rem;
            border-radius: var(--radius-md);
            text-decoration: none;
            color: var(--text-dark);
            border: 2px solid var(--border-color);
            transition: var(--transition);
            display: block;
        }

        .action-card:hover {
            background: var(--bg-light);
            border-color: var(--primary-color);
            transform: translateY(-3px);
        }

        .action-icon {
            font-size: 2rem;
            margin-bottom: 1rem;
        }

        .action-card h3 {
            margin: 0 0 0.5rem 0;
            font-size: 1.1rem;
        }

        .action-card p {
            margin: 0;
            color: var(--text-light);
            font-size: 0.9rem;
        }

        .recent-section {
            background: var(--bg-white);
            border-radius: var(--radius-lg);
            padding: 2rem;
            box-shadow: var(--shadow);
            border: 1px solid var(--border-color);
        }

        .recent-section h2 {
            margin-top: 0;
            color: var(--text-dark);
            margin-bottom: 1.5rem;
        }

        .recent-products {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 1.5rem;
        }

        .recent-product {
            display: flex;
            align-items: center;
            gap: 1rem;
            padding: 1rem;
            background: var(--bg-lighter);
            border-radius: var(--radius);
            border: 1px solid var(--border-color);
        }

        .recent-product img {
            width: 80px;
            height: 80px;
            border-radius: var(--radius-sm);
            object-fit: cover;
        }

        .product-details h4 {
            margin: 0 0 0.5rem 0;
            font-size: 1rem;
        }

        .price {
            color: var(--primary-color);
            font-weight: 600;
        }

        .stock {
            font-size: 0.8rem;
            padding: 2px 8px;
            border-radius: var(--radius-full);
            background: var(--success-light);
            color: var(--success-dark);
        }

        .stock.low-stock {
            background: var(--danger-light);
            color: var(--danger-dark);
        }

        /* تصميم متجاوب */
        @media (max-width: 1024px) {
            .sidebar {
                width: 250px;
            }
            .main-content {
                margin-right: 250px;
            }
        }

        @media (max-width: 768px) {
            .admin-body {
                flex-direction: column;
            }
            .sidebar {
                width: 100%;
                height: auto;
                position: static;
            }
            .main-content {
                margin-right: 0;
            }
        }

        /* شريط التمرير */
        .sidebar::-webkit-scrollbar {
            width: 6px;
        }
        .sidebar::-webkit-scrollbar-track {
            background: rgba(255,255,255,0.1);
        }
        .sidebar::-webkit-scrollbar-thumb {
            background: rgba(255,255,255,0.3);
            border-radius: 3px;
        }
    </style>
</head>
<body class="admin-body">
    <!-- الشريط الجانبي -->
    <div class="sidebar">
        <div class="sidebar-header">
            <h3>⚡ سيرياتيك ستور</h3>
            <p>مرحباً، <?php echo $_SESSION['admin_username']; ?></p>
        </div>
        
        <nav class="sidebar-nav">
            <a href="index.php" class="nav-item active">
                📊 الرئيسية
            </a>
            <a href="add-product.php" class="nav-item">
                ➕ إضافة منتج
            </a>
            <a href="manage-products.php" class="nav-item">
                📦 إدارة المنتجات
            </a>
            <a href="../index.php" class="nav-item">
                🏪 عرض المتجر
            </a>
            <a href="logout.php" class="nav-item logout">
                🚪 تسجيل الخروج
            </a>
        </nav>
    </div>

    <!-- المحتوى الرئيسي -->
    <div class="main-content">
        <header class="content-header">
            <h1>لوحة التحكم</h1>
            <p>نظرة عامة على متجر سيرياتيك ستور</p>
        </header>

        <!-- بطاقات الإحصائيات -->
        <div class="stats-grid">
            <div class="stat-card">
                <div class="stat-icon">📦</div>
                <div class="stat-info">
                    <h3><?php echo $total_products; ?></h3>
                    <p>المنتجات</p>
                </div>
            </div>
            
            <div class="stat-card">
                <div class="stat-icon">💰</div>
                <div class="stat-info">
                    <h3><?php echo formatPrice($total_value); ?></h3>
                    <p>قيمة المخزون</p>
                </div>
            </div>
            
            <div class="stat-card">
                <div class="stat-icon">⭐</div>
                <div class="stat-info">
                    <h3><?php echo $featured; ?></h3>
                    <p>منتجات مميزة</p>
                </div>
            </div>
            
            <div class="stat-card">
                <div class="stat-icon">⚠️</div>
                <div class="stat-info">
                    <h3><?php echo $low_stock; ?></h3>
                    <p>منخفضة المخزون</p>
                </div>
            </div>
        </div>

        <!-- الإجراءات السريعة -->
        <div class="quick-actions">
            <h2>إجراءات سريعة</h2>
            <div class="actions-grid">
                <a href="add-product.php" class="action-card">
                    <div class="action-icon">➕</div>
                    <h3>إضافة منتج جديد</h3>
                    <p>إضافة منتج جديد إلى المتجر</p>
                </a>
                
                <a href="manage-products.php" class="action-card">
                    <div class="action-icon">📦</div>
                    <h3>إدارة المنتجات</h3>
                    <p>عرض وتعديل جميع المنتجات</p>
                </a>
                
                <a href="../index.php" class="action-card">
                    <div class="action-icon">🏪</div>
                    <h3>عرض المتجر</h3>
                    <p>زيارة المتجر كعميل</p>
                </a>
            </div>
        </div>

 

    <script src="../js/admin.js"></script>
</body>
</html>