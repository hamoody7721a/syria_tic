<?php
// admin/manage-products.php
include '../includes/config.php';

// التحقق من تسجيل الدخول
if (!isset($_SESSION['admin_logged_in']) || !$_SESSION['admin_logged_in']) {
    header('Location: login.php');
    exit;
}

// حذف منتج
if (isset($_GET['delete'])) {
    $product_id = $_GET['delete'];
    if (deleteProduct($product_id)) {
        $message = '✅ تم حذف المنتج بنجاح';
        $message_type = 'success';
    } else {
        $message = '❌ حدث خطأ أثناء حذف المنتج';
        $message_type = 'error';
    }
}

// البحث والفلترة
$search = $_GET['search'] ?? '';
$category = $_GET['category'] ?? '';

$where = [];
$params = [];

if ($search) {
    $where[] = "(name LIKE ? OR description LIKE ?)";
    $params[] = "%$search%";
    $params[] = "%$search%";
}

if ($category) {
    $where[] = "category = ?";
    $params[] = $category;
}

$whereClause = $where ? "WHERE " . implode(" AND ", $where) : "";
$sql = "SELECT * FROM products $whereClause ORDER BY featured DESC, created_at DESC";
$products = $pdo->prepare($sql);
$products->execute($params);
$products = $products->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>إدارة المنتجات - سيرياتيك ستور</title>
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
            background: linear-gradient(180deg, var(--primary-dark), var(--primary-color));
            color: white;
            padding: 2rem 1.5rem;
            position: fixed;
            height: 100vh;
            overflow-y: auto;
            box-shadow: var(--shadow-lg);
            transition: var(--transition);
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
            gap: 0.8rem;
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
            border: 1px solid transparent;
        }

        .nav-item:hover {
            background: rgba(255,255,255,0.1);
            border-color: rgba(255,255,255,0.2);
            transform: translateX(-5px);
        }

        .nav-item.active {
            background: rgba(255,255,255,0.15);
            border-color: rgba(255,255,255,0.3);
            font-weight: 600;
            box-shadow: 0 4px 12px rgba(0,0,0,0.1);
        }

        .nav-item.logout {
            margin-top: 2rem;
            background: rgba(239, 68, 68, 0.2);
            border: 1px solid rgba(239, 68, 68, 0.3);
        }

        .nav-item.logout:hover {
            background: rgba(239, 68, 68, 0.3);
            border-color: rgba(239, 68, 68, 0.5);
        }

        .main-content {
            flex: 1;
            margin-right: 280px;
            padding: 2rem 3rem;
        }

        .content-header {
            background: var(--bg-white);
            padding: 2rem;
            border-radius: var(--radius-lg);
            margin-bottom: 2rem;
            box-shadow: var(--shadow);
            border: 1px solid var(--border-color);
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 1.5rem;
        }

        .header-left h1 {
            font-size: 2.5rem;
            color: var(--text-dark);
            margin-bottom: 0.5rem;
            display: flex;
            align-items: center;
            gap: 1rem;
        }

        .header-left p {
            color: var(--text-light);
            font-size: 1.1rem;
        }

        .header-right .btn-primary {
            padding: 1rem 2rem;
            font-size: 1rem;
            font-weight: 600;
            border-radius: var(--radius);
            background: var(--gradient-primary);
            color: white;
            text-decoration: none;
            display: flex;
            align-items: center;
            gap: 0.8rem;
            transition: var(--transition);
            border: none;
            cursor: pointer;
        }

        .header-right .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: var(--shadow-md);
        }

        /* تصميم شريط البحث */
        .search-card {
            background: var(--bg-white);
            padding: 2rem;
            border-radius: var(--radius-lg);
            margin-bottom: 2rem;
            box-shadow: var(--shadow);
            border: 1px solid var(--border-color);
        }

        .search-form {
            display: grid;
            grid-template-columns: 2fr 1fr auto auto;
            gap: 1rem;
            align-items: end;
        }

        .search-group label {
            display: block;
            margin-bottom: 0.8rem;
            font-weight: 600;
            color: var(--text-dark);
            font-size: 0.95rem;
        }

        .search-group input,
        .search-group select {
            width: 100%;
            padding: 0.9rem 1.2rem;
            border: 2px solid var(--border-color);
            border-radius: var(--radius);
            font-size: 1rem;
            font-family: inherit;
            transition: var(--transition);
            background: var(--bg-light);
            color: var(--text-dark);
        }

        .search-group input:focus,
        .search-group select:focus {
            outline: none;
            border-color: var(--primary-color);
            box-shadow: 0 0 0 3px rgba(13, 71, 161, 0.1);
            background: var(--bg-white);
        }

        .search-form .btn {
            padding: 0.9rem 2rem;
            font-size: 1rem;
            font-weight: 600;
            border-radius: var(--radius);
            border: none;
            cursor: pointer;
            transition: var(--transition);
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 0.8rem;
            height: fit-content;
        }

        .search-form .btn-primary {
            background: var(--gradient-primary);
            color: white;
        }

        .search-form .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: var(--shadow);
        }

        .search-form .btn-outline {
            background: transparent;
            color: var(--primary-color);
            border: 2px solid var(--primary-color);
        }

        .search-form .btn-outline:hover {
            background: var(--primary-color);
            color: white;
        }

        /* تصميم جدول المنتجات */
        .products-card {
            background: var(--bg-white);
            border-radius: var(--radius-lg);
            box-shadow: var(--shadow);
            border: 1px solid var(--border-color);
            overflow: hidden;
        }

        .table-header {
            padding: 1.5rem 2rem;
            border-bottom: 2px solid var(--bg-lighter);
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 1rem;
        }

        .table-header h3 {
            margin: 0;
            color: var(--text-dark);
            font-size: 1.3rem;
            display: flex;
            align-items: center;
            gap: 0.8rem;
        }

        .table-info {
            color: var(--text-light);
            font-size: 0.9rem;
        }

        .table-container {
            overflow-x: auto;
        }

        .products-table {
            width: 100%;
            border-collapse: collapse;
            min-width: 1000px;
        }

        .products-table thead {
            background: var(--bg-lighter);
        }

        .products-table th {
            padding: 1.2rem 1.5rem;
            text-align: right;
            font-weight: 600;
            color: var(--text-dark);
            border-bottom: 2px solid var(--border-color);
            font-size: 0.95rem;
        }

        .products-table tbody tr {
            border-bottom: 1px solid var(--border-color);
            transition: var(--transition);
        }

        .products-table tbody tr:hover {
            background: var(--bg-lighter);
        }

        .products-table td {
            padding: 1.2rem 1.5rem;
            vertical-align: middle;
        }

        /* تصميم صورة المنتج */
        .product-image {
            width: 80px;
            height: 80px;
            border-radius: var(--radius);
            overflow: hidden;
            border: 2px solid var(--border-color);
            background: var(--bg-light);
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .product-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: var(--transition);
        }

        .product-image:hover img {
            transform: scale(1.1);
        }

        /* تصميم معلومات المنتج */
        .product-info h4 {
            margin: 0 0 0.5rem 0;
            color: var(--text-dark);
            font-size: 1rem;
            font-weight: 600;
        }

        .product-info .category {
            display: inline-block;
            background: var(--bg-lighter);
            color: var(--text-light);
            padding: 0.3rem 0.8rem;
            border-radius: var(--radius-full);
            font-size: 0.85rem;
            margin-bottom: 0.5rem;
        }

        .product-info .description {
            color: var(--text-light);
            font-size: 0.9rem;
            line-height: 1.5;
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }

        /* تصميم السعر */
        .price-current {
            font-size: 1.2rem;
            font-weight: 800;
            color: var(--primary-color);
            display: block;
        }

        .price-old {
            font-size: 0.9rem;
            color: var(--text-light);
            text-decoration: line-through;
            display: block;
        }

        /* تصميم المخزون */
        .stock-badge {
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            padding: 0.5rem 1rem;
            border-radius: var(--radius-full);
            font-size: 0.85rem;
            font-weight: 600;
        }

        .stock-high {
            background: var(--success-light);
            color: var(--success-dark);
        }

        .stock-medium {
            background: var(--warning-light);
            color: #92400e;
        }

        .stock-low {
            background: var(--danger-light);
            color: var(--danger-dark);
        }

        /* تصميم الحالة المميزة */
        .featured-badge {
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            padding: 0.5rem 1rem;
            border-radius: var(--radius-full);
            font-size: 0.85rem;
            font-weight: 600;
        }

        .featured-yes {
            background: linear-gradient(135deg, #ff6f00, #ff8f00);
            color: white;
        }

        .featured-no {
            background: var(--bg-lighter);
            color: var(--text-light);
        }

        /* تصميم أزرار الإجراءات */
        .actions-cell {
            min-width: 200px;
        }

        .actions-buttons {
            display: flex;
            gap: 0.5rem;
            flex-wrap: wrap;
        }

        .action-btn {
            padding: 0.6rem 1rem;
            border-radius: var(--radius);
            font-size: 0.85rem;
            font-weight: 600;
            text-decoration: none;
            transition: var(--transition);
            display: flex;
            align-items: center;
            gap: 0.5rem;
            border: none;
            cursor: pointer;
            white-space: nowrap;
        }

        .btn-edit {
            background: var(--info-light);
            color: var(--info-color);
            border: 1px solid var(--info-color);
        }

        .btn-edit:hover {
            background: var(--info-color);
            color: white;
        }

        .btn-delete {
            background: var(--danger-light);
            color: var(--danger-color);
            border: 1px solid var(--danger-color);
        }

        .btn-delete:hover {
            background: var(--danger-color);
            color: white;
        }

        /* تصميم حالة عدم وجود منتجات */
        .empty-state {
            text-align: center;
            padding: 4rem 2rem;
            color: var(--text-light);
        }

        .empty-icon {
            font-size: 4rem;
            margin-bottom: 1.5rem;
            opacity: 0.3;
        }

        .empty-state h3 {
            color: var(--text-dark);
            margin-bottom: 1rem;
            font-size: 1.5rem;
        }

        .empty-state p {
            margin-bottom: 2rem;
            font-size: 1.1rem;
        }

        /* تصميم متجاوب */
        @media (max-width: 1024px) {
            .sidebar {
                width: 250px;
            }
            .main-content {
                margin-right: 250px;
                padding: 2rem;
            }
            .search-form {
                grid-template-columns: 1fr 1fr;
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
                padding: 1.5rem;
            }
            .main-content {
                margin-right: 0;
                padding: 1.5rem;
            }
            .content-header {
                flex-direction: column;
                text-align: center;
            }
            .search-form {
                grid-template-columns: 1fr;
            }
            .products-table {
                min-width: auto;
            }
            .actions-buttons {
                flex-direction: column;
            }
            .action-btn {
                width: 100%;
                justify-content: center;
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

        /* شريط التمرير للجدول */
        .table-container::-webkit-scrollbar {
            height: 8px;
        }
        .table-container::-webkit-scrollbar-track {
            background: var(--bg-lighter);
            border-radius: 4px;
        }
        .table-container::-webkit-scrollbar-thumb {
            background: var(--border-light);
            border-radius: 4px;
        }
        .table-container::-webkit-scrollbar-thumb:hover {
            background: var(--border-dark);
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
            <a href="index.php" class="nav-item">
                📊 الرئيسية
            </a>
            <a href="add-product.php" class="nav-item">
                ➕ إضافة منتج
            </a>
            <a href="manage-products.php" class="nav-item active">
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
            <div class="header-left">
                <h1>📦 إدارة المنتجات</h1>
                <p>عرض وتعديل وإدارة منتجات المتجر</p>
            </div>
            <div class="header-right">
                <a href="add-product.php" class="btn btn-primary">
                    ➕ إضافة منتج جديد
                </a>
            </div>
        </header>

        <?php if (isset($message)): ?>
        <div class="alert alert-<?php echo $message_type; ?>" style="margin-bottom: 2rem;">
            <?php echo $message; ?>
        </div>
        <?php endif; ?>

        <!-- شريط البحث -->
        <div class="search-card">
            <form method="GET" class="search-form">
                <div class="search-group">
                    <label for="search">🔍 بحث عن منتج</label>
                    <input type="text" 
                           id="search" 
                           name="search" 
                           value="<?php echo htmlspecialchars($search); ?>" 
                           placeholder="ابحث باسم المنتج أو الوصف...">
                </div>
                
                <div class="search-group">
                    <label for="category">📂 تصفية بالفئة</label>
                    <select id="category" name="category">
                        <option value="">جميع الفئات</option>
                        <option value="هواتف" <?php echo $category == 'هواتف' ? 'selected' : ''; ?>>هواتف</option>
                        <option value="أجهزة لوحية" <?php echo $category == 'أجهزة لوحية' ? 'selected' : ''; ?>>أجهزة لوحية</option>
                        <option value="لابتوبات" <?php echo $category == 'لابتوبات' ? 'selected' : ''; ?>>لابتوبات</option>
                        <option value="ساعات ذكية" <?php echo $category == 'ساعات ذكية' ? 'selected' : ''; ?>>ساعات ذكية</option>
                        <option value="إكسسوارات" <?php echo $category == 'إكسسوارات' ? 'selected' : ''; ?>>إكسسوارات</option>
                    </select>
                </div>
                
                <button type="submit" class="btn btn-primary">
                    🔍 بحث
                </button>
                <a href="manage-products.php" class="btn btn-outline">
                    🔄 إعادة تعيين
                </a>
            </form>
        </div>

        <!-- جدول المنتجات -->
        <div class="products-card">
            <div class="table-header">
                <h3>جميع المنتجات</h3>
                <div class="table-info">
                    <strong><?php echo count($products); ?></strong> منتج
                    <?php if ($search): ?>
                    | نتائج بحث: "<strong><?php echo htmlspecialchars($search); ?></strong>"
                    <?php endif; ?>
                    <?php if ($category): ?>
                    | الفئة: <strong><?php echo htmlspecialchars($category); ?></strong>
                    <?php endif; ?>
                </div>
            </div>
            
            <div class="table-container">
                <?php if (empty($products)): ?>
                <div class="empty-state">
                    <div class="empty-icon">📭</div>
                    <h3>لا توجد منتجات</h3>
                    <p><?php echo $search || $category ? 'لم يتم العثور على منتجات تطابق بحثك.' : 'لم تتم إضافة أي منتجات بعد.'; ?></p>
                    <a href="add-product.php" class="btn btn-primary" style="display: inline-flex; align-items: center; gap: 0.5rem;">
                        ➕ إضافة منتج جديد
                    </a>
                </div>
                <?php else: ?>
                <table class="products-table">
                    <thead>
                        <tr>
                            <th style="width: 100px;">الصورة</th>
                            <th>المعلومات</th>
                            <th style="width: 120px;">السعر</th>
                            <th style="width: 120px;">المخزون</th>
                            <th style="width: 120px;">مميز</th>
                            <th style="width: 200px;">الإجراءات</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach($products as $product): 
                            // تحديد حالة المخزون
                            $stock_class = 'stock-high';
                            $stock_text = 'متوفر';
                            if ($product['stock'] == 0) {
                                $stock_class = 'stock-low';
                                $stock_text = 'نفذ';
                            } elseif ($product['stock'] < 10) {
                                $stock_class = 'stock-medium';
                                $stock_text = 'منخفض';
                            }
                        ?>
                        <tr>
                            <!-- الصورة -->
                            <td>
                                <div class="product-image">
                                    <img src="../<?php echo $product['image'] ?: 'images/placeholder.jpg'; ?>" 
                                         alt="<?php echo htmlspecialchars($product['name']); ?>"
                                         loading="lazy">
                                </div>
                            </td>
                            
                            <!-- المعلومات -->
                            <td>
                                <div class="product-info">
                                    <h4><?php echo htmlspecialchars($product['name']); ?></h4>
                                    <span class="category"><?php echo $product['category']; ?></span>
                                    <p class="description"><?php echo htmlspecialchars(substr($product['description'], 0, 100) . (strlen($product['description']) > 100 ? '...' : '')); ?></p>
                                </div>
                            </td>
                            
                            <!-- السعر -->
                            <td>
                                <span class="price-current"><?php echo number_format($product['price']); ?> ل.س</span>
                                <?php if($product['old_price'] && $product['old_price'] > $product['price']): ?>
                                <span class="price-old"><?php echo number_format($product['old_price']); ?> ل.س</span>
                                <?php endif; ?>
                            </td>
                            
                            <!-- المخزون -->
                            <td>
                                <span class="stock-badge <?php echo $stock_class; ?>">
                                    <?php if($product['stock'] == 0): ?>❌<?php elseif($product['stock'] < 10): ?>⚠️<?php else: ?>✅<?php endif; ?>
                                    <?php echo $stock_text; ?> (<?php echo $product['stock']; ?>)
                                </span>
                            </td>
                            
                            <!-- الحالة المميزة -->
                            <td>
                                <span class="featured-badge <?php echo $product['featured'] ? 'featured-yes' : 'featured-no'; ?>">
                                    <?php echo $product['featured'] ? '⭐ مميز' : 'عادي'; ?>
                                </span>
                            </td>
                            
                            <!-- الإجراءات -->
                            <td class="actions-cell">
                                <div class="actions-buttons">
                                    <a href="edit-product.php?id=<?php echo $product['id']; ?>" class="action-btn btn-edit">
                                        ✏️ تعديل
                                    </a>
                                    <a href="manage-products.php?delete=<?php echo $product['id']; ?>" 
                                       class="action-btn btn-delete" 
                                       onclick="return confirmDelete('هل أنت متأكد من حذف المنتج \"<?php echo addslashes($product['name']); ?>\"؟')">
                                        🗑️ حذف
                                    </a>
                                </div>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <script>
        // دالة تأكيد الحذف
        function confirmDelete(message) {
            return confirm(message);
        }

        // دالة البحث الفوري
        document.addEventListener('DOMContentLoaded', function() {
            const searchInput = document.getElementById('search');
            const categorySelect = document.getElementById('category');
            
            // إضافة البحث عند تغيير التحديد
            categorySelect.addEventListener('change', function() {
                this.form.submit();
            });
            
            // إضافة تأخير للبحث النصي
            let searchTimeout;
            searchInput.addEventListener('input', function() {
                clearTimeout(searchTimeout);
                searchTimeout = setTimeout(() => {
                    this.form.submit();
                }, 500);
            });
        });
    </script>
</body>
</html>