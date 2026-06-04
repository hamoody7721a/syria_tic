<?php
// admin/edit-product.php
include '../includes/config.php';

// التحقق من تسجيل الدخول
if (!isset($_SESSION['admin_logged_in']) || !$_SESSION['admin_logged_in']) {
    header('Location: login.php');
    exit;
}

$product_id = $_GET['id'] ?? 0;
$product = getProduct($product_id);

if (!$product) {
    header('Location: manage-products.php');
    exit;
}

$message = '';
$message_type = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $price = floatval($_POST['price'] ?? 0);
    $old_price = !empty($_POST['old_price']) ? floatval($_POST['old_price']) : null;
    $category = trim($_POST['category'] ?? '');
    $stock = intval($_POST['stock'] ?? 0);
    $featured = isset($_POST['featured']) ? 1 : 0;
    
    // التعامل مع صورة المنتج
    $image = $product['image'];
    if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
        $upload_dir = '../images/products/';
        if (!is_dir($upload_dir)) {
            mkdir($upload_dir, 0777, true);
        }
        
        $file_extension = strtolower(pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION));
        $allowed_extensions = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
        
        if (in_array($file_extension, $allowed_extensions)) {
            $file_name = uniqid() . '.' . $file_extension;
            $file_path = $upload_dir . $file_name;
            
            if (move_uploaded_file($_FILES['image']['tmp_name'], $file_path)) {
                // حذف الصورة القديمة إذا وجدت
                if ($image && file_exists('../' . $image) && $image !== 'images/placeholder.jpg') {
                    unlink('../' . $image);
                }
                $image = 'images/products/' . $file_name;
            } else {
                $message = 'حدث خطأ أثناء رفع الصورة';
                $message_type = 'error';
            }
        } else {
            $message = 'نوع الملف غير مدعوم. المسموح: JPG, PNG, GIF, WEBP';
            $message_type = 'error';
        }
    }
    
    // التحقق من صحة البيانات
    if (empty($name) || empty($description) || $price <= 0 || empty($category) || $stock < 0) {
        $message = 'يرجى ملء جميع الحقول المطلوبة بشكل صحيح';
        $message_type = 'error';
    } elseif (empty($message)) { // إذا لم يكن هناك خطأ من رفع الصورة
        if (updateProduct($product_id, $name, $description, $price, $category, $image, $stock, $old_price, $featured)) {
            $message = '✅ تم تحديث المنتج بنجاح!';
            $message_type = 'success';
            
            // تحديث بيانات المنتج المحلية
            $product = getProduct($product_id);
        } else {
            $message = '❌ حدث خطأ أثناء تحديث المنتج';
            $message_type = 'error';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>تعديل المنتج - سيرياتيك ستور</title>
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
            margin-bottom: 2.5rem;
            box-shadow: var(--shadow);
            border: 1px solid var(--border-color);
        }

        .content-header h1 {
            font-size: 2.5rem;
            color: var(--text-dark);
            margin-bottom: 0.5rem;
            display: flex;
            align-items: center;
            gap: 1rem;
        }

        .content-header .product-info {
            display: flex;
            align-items: center;
            gap: 1.5rem;
            flex-wrap: wrap;
            margin-top: 1rem;
            padding-top: 1rem;
            border-top: 2px solid var(--bg-lighter);
        }

        .product-badge {
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            padding: 0.5rem 1rem;
            border-radius: var(--radius-full);
            font-size: 0.85rem;
            font-weight: 600;
        }

        .badge-id {
            background: var(--info-light);
            color: var(--info-color);
        }

        .badge-category {
            background: var(--primary-light);
            color: white;
        }

        .badge-price {
            background: var(--success-light);
            color: var(--success-dark);
        }

        .badge-stock {
            background: <?php echo $product['stock'] < 10 ? 'var(--danger-light)' : 'var(--warning-light)'; ?>;
            color: <?php echo $product['stock'] < 10 ? 'var(--danger-dark)' : '#92400e'; ?>;
        }

        .badge-featured {
            background: <?php echo $product['featured'] ? 'linear-gradient(135deg, #ff6f00, #ff8f00)' : 'var(--bg-lighter)'; ?>;
            color: <?php echo $product['featured'] ? 'white' : 'var(--text-light)'; ?>;
        }

        /* تصميم بطاقة النموذج */
        .form-card {
            background: var(--bg-white);
            padding: 2.5rem;
            border-radius: var(--radius-lg);
            box-shadow: var(--shadow);
            border: 1px solid var(--border-color);
            margin-bottom: 2rem;
        }

        .form-section {
            margin-bottom: 3rem;
            padding-bottom: 2rem;
            border-bottom: 2px solid var(--bg-lighter);
        }

        .form-section:last-child {
            border-bottom: none;
            margin-bottom: 0;
            padding-bottom: 0;
        }

        .form-section-title {
            font-size: 1.3rem;
            color: var(--primary-color);
            margin-bottom: 1.5rem;
            padding-bottom: 0.8rem;
            border-bottom: 2px solid var(--primary-light);
            display: flex;
            align-items: center;
            gap: 0.8rem;
        }

        .form-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 1.5rem;
            margin-bottom: 1.5rem;
        }

        .form-group {
            margin-bottom: 1.5rem;
        }

        .form-group label {
            display: block;
            margin-bottom: 0.8rem;
            font-weight: 600;
            color: var(--text-dark);
            font-size: 0.95rem;
        }

        .form-group.required label::after {
            content: ' *';
            color: var(--danger-color);
        }

        .form-control {
            width: 100%;
            padding: 1rem 1.2rem;
            border: 2px solid var(--border-color);
            border-radius: var(--radius);
            font-size: 1rem;
            font-family: inherit;
            transition: var(--transition);
            background: var(--bg-light);
            color: var(--text-dark);
        }

        .form-control:focus {
            outline: none;
            border-color: var(--primary-color);
            box-shadow: 0 0 0 3px rgba(13, 71, 161, 0.1);
            background: var(--bg-white);
        }

        .form-control::placeholder {
            color: var(--text-lighter);
        }

        textarea.form-control {
            min-height: 150px;
            resize: vertical;
            line-height: 1.6;
        }

        /* تصميم قسم الصور */
        .images-section {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 2rem;
        }

        .current-image-card {
            background: var(--bg-lighter);
            border-radius: var(--radius-lg);
            padding: 1.5rem;
            border: 2px solid var(--border-color);
            text-align: center;
        }

        .current-image-card h4 {
            margin: 0 0 1rem 0;
            color: var(--text-dark);
            font-size: 1.1rem;
        }

        .image-preview {
            width: 100%;
            height: 200px;
            border-radius: var(--radius);
            overflow: hidden;
            border: 3px solid var(--border-color);
            background: var(--bg-white);
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 1rem;
        }

        .image-preview img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .image-info {
            color: var(--text-light);
            font-size: 0.9rem;
        }

        .file-upload-card {
            background: var(--bg-lighter);
            border-radius: var(--radius-lg);
            padding: 1.5rem;
            border: 2px dashed var(--border-color);
            text-align: center;
            cursor: pointer;
            transition: var(--transition);
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            min-height: 200px;
        }

        .file-upload-card:hover {
            border-color: var(--primary-color);
            background: var(--bg-light);
        }

        .file-upload-card.dragover {
            border-color: var(--primary-color);
            background: var(--info-light);
        }

        .upload-icon {
            font-size: 2.5rem;
            color: var(--primary-color);
            margin-bottom: 1rem;
        }

        .upload-text h4 {
            margin: 0 0 0.5rem 0;
            color: var(--text-dark);
        }

        .upload-text p {
            margin: 0;
            color: var(--text-light);
            font-size: 0.9rem;
        }

        #new-image-preview {
            display: none;
            margin-top: 1rem;
        }

        .new-preview-container {
            max-width: 100%;
        }

        .new-preview-container img {
            width: 100%;
            height: 150px;
            object-fit: cover;
            border-radius: var(--radius);
            border: 3px solid var(--border-color);
        }

        /* تصميم المفتاح */
        .switch {
            position: relative;
            display: inline-block;
            width: 60px;
            height: 30px;
        }

        .switch input {
            opacity: 0;
            width: 0;
            height: 0;
        }

        .slider {
            position: absolute;
            cursor: pointer;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background-color: var(--border-color);
            transition: .4s;
            border-radius: 34px;
        }

        .slider:before {
            position: absolute;
            content: "";
            height: 22px;
            width: 22px;
            left: 4px;
            bottom: 4px;
            background-color: white;
            transition: .4s;
            border-radius: 50%;
        }

        input:checked + .slider {
            background-color: var(--primary-color);
        }

        input:checked + .slider:before {
            transform: translateX(30px);
        }

        /* أزرار النموذج */
        .form-actions {
            display: flex;
            gap: 1rem;
            justify-content: flex-start;
            margin-top: 2rem;
            padding-top: 2rem;
            border-top: 2px solid var(--bg-lighter);
        }

        .btn {
            padding: 1rem 2.5rem;
            font-size: 1rem;
            font-weight: 600;
            border-radius: var(--radius);
            border: none;
            cursor: pointer;
            transition: var(--transition);
            display: flex;
            align-items: center;
            gap: 0.8rem;
            text-decoration: none;
        }

        .btn-primary {
            background: var(--gradient-primary);
            color: white;
            box-shadow: var(--shadow);
        }

        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: var(--shadow-md);
        }

        .btn-success {
            background: var(--gradient-accent);
            color: white;
            box-shadow: var(--shadow);
        }

        .btn-success:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(37, 211, 102, 0.3);
        }

        .btn-outline {
            background: transparent;
            color: var(--primary-color);
            border: 2px solid var(--primary-color);
        }

        .btn-outline:hover {
            background: var(--primary-color);
            color: white;
        }

        .btn-danger {
            background: var(--danger-color);
            color: white;
            border: 2px solid var(--danger-color);
        }

        .btn-danger:hover {
            background: var(--danger-dark);
            border-color: var(--danger-dark);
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
            .images-section {
                grid-template-columns: 1fr;
            }
            .form-grid {
                grid-template-columns: 1fr;
            }
            .form-actions {
                flex-direction: column;
            }
            .btn {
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
            <div>
                <h1>✏️ تعديل المنتج</h1>
                <p>تعديل بيانات المنتج المحدد</p>
            </div>
            
            <div class="product-info">
                <span class="product-badge badge-id">🆔 #<?php echo $product['id']; ?></span>
                <span class="product-badge badge-category"><?php echo $product['category']; ?></span>
                <span class="product-badge badge-price"><?php echo number_format($product['price']); ?> ل.س</span>
                <span class="product-badge badge-stock">
                    <?php echo $product['stock'] < 10 ? '⚠️' : '📦'; ?>
                    المخزون: <?php echo $product['stock']; ?>
                </span>
                <span class="product-badge badge-featured">
                    <?php echo $product['featured'] ? '⭐ مميز' : 'عادي'; ?>
                </span>
            </div>
        </header>

        <?php if ($message): ?>
        <div class="alert alert-<?php echo $message_type; ?>" style="margin-bottom: 2rem;">
            <?php echo $message; ?>
        </div>
        <?php endif; ?>

        <div class="form-card">
            <form method="POST" enctype="multipart/form-data" id="product-form">
                <!-- قسم المعلومات الأساسية -->
                <div class="form-section">
                    <h3 class="form-section-title">📝 المعلومات الأساسية</h3>
                    <div class="form-grid">
                        <div class="form-group required">
                            <label for="name">اسم المنتج</label>
                            <input type="text" 
                                   id="name" 
                                   name="name" 
                                   class="form-control" 
                                   value="<?php echo htmlspecialchars($product['name']); ?>"
                                   required 
                                   placeholder="أدخل اسم المنتج">
                        </div>
                        
                        <div class="form-group required">
                            <label for="category">الفئة</label>
                            <select id="category" name="category" class="form-control" required>
                                <option value="هواتف" <?php echo $product['category'] == 'هواتف' ? 'selected' : ''; ?>>📱 هواتف</option>
                                <option value="أجهزة لوحية" <?php echo $product['category'] == 'أجهزة لوحية' ? 'selected' : ''; ?>>💻 أجهزة لوحية</option>
                                <option value="لابتوبات" <?php echo $product['category'] == 'لابتوبات' ? 'selected' : ''; ?>>🖥️ لابتوبات</option>
                                <option value="ساعات ذكية" <?php echo $product['category'] == 'ساعات ذكية' ? 'selected' : ''; ?>>⌚ ساعات ذكية</option>
                                <option value="إكسسوارات" <?php echo $product['category'] == 'إكسسوارات' ? 'selected' : ''; ?>>🎧 إكسسوارات</option>
                            </select>
                        </div>
                    </div>
                    
                    <div class="form-group required">
                        <label for="description">وصف المنتج</label>
                        <textarea id="description" 
                                  name="description" 
                                  class="form-control" 
                                  required 
                                  placeholder="أدخل وصف تفصيلي للمنتج..."><?php echo htmlspecialchars($product['description']); ?></textarea>
                    </div>
                </div>

                <!-- قسم السعر والمخزون -->
                <div class="form-section">
                    <h3 class="form-section-title">💰 السعر والمخزون</h3>
                    <div class="form-grid">
                        <div class="form-group required">
                            <label for="price">السعر (ل.س)</label>
                            <input type="number" 
                                   id="price" 
                                   name="price" 
                                   class="form-control" 
                                   value="<?php echo $product['price']; ?>"
                                   step="1000" 
                                   min="0" 
                                   required 
                                   placeholder="أدخل السعر بالليرة السورية">
                        </div>
                        
                        <div class="form-group">
                            <label for="old_price">السعر القديم (ل.س)</label>
                            <input type="number" 
                                   id="old_price" 
                                   name="old_price" 
                                   class="form-control" 
                                   value="<?php echo $product['old_price'] ?? ''; ?>"
                                   step="1000" 
                                   min="0" 
                                   placeholder="اختياري - للعروض">
                        </div>
                        
                        <div class="form-group required">
                            <label for="stock">الكمية في المخزون</label>
                            <input type="number" 
                                   id="stock" 
                                   name="stock" 
                                   class="form-control" 
                                   value="<?php echo $product['stock']; ?>"
                                   min="0" 
                                   required 
                                   placeholder="أدخل الكمية المتاحة">
                        </div>
                    </div>
                </div>

                <!-- قسم الصور -->
                <div class="form-section">
                    <h3 class="form-section-title">🖼️ صور المنتج</h3>
                    <div class="images-section">
                        <!-- الصورة الحالية -->
                        <div class="current-image-card">
                            <h4>🖼️ الصورة الحالية</h4>
                            <div class="image-preview">
                                <img src="../<?php echo $product['image'] ?: 'images/placeholder.jpg'; ?>" 
                                     alt="<?php echo htmlspecialchars($product['name']); ?>"
                                     id="current-image">
                            </div>
                            <p class="image-info">
                                <?php echo $product['image'] ? 'الصورة الحالية للمنتج' : 'لا توجد صورة حالية'; ?>
                            </p>
                        </div>

                        <!-- رفع صورة جديدة -->
                        <div>
                            <div class="file-upload-card" id="file-upload-area">
                                <div class="upload-icon">📁</div>
                                <div class="upload-text">
                                    <h4>تغيير الصورة</h4>
                                    <p>اسحب وأفلت صورة جديدة هنا</p>
                                    <p>أو انقر لاختيار صورة</p>
                                    <p style="font-size: 0.8rem; color: var(--text-lighter); margin-top: 0.5rem;">
                                        (PNG, JPG, GIF, WEBP - الحد الأقصى 2MB)
                                    </p>
                                </div>
                                <input type="file" 
                                       id="image" 
                                       name="image" 
                                       accept="image/*" 
                                       style="display: none;">
                            </div>
                            
                            <div id="new-image-preview">
                                <div class="new-preview-container">
                                    <img id="new-preview-img" src="" alt="معاينة الصورة الجديدة">
                                    <div style="margin-top: 1rem; display: flex; gap: 0.5rem;">
                                        <button type="button" onclick="removeNewImage()" class="btn btn-outline" style="padding: 0.5rem 1rem; font-size: 0.9rem;">
                                            🗑️ حذف
                                        </button>
                                        <button type="button" onclick="keepCurrentImage()" class="btn btn-outline" style="padding: 0.5rem 1rem; font-size: 0.9rem;">
                                            ↩ الاحتفاظ بالصورة الحالية
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- قسم الإعدادات -->
                <div class="form-section">
                    <h3 class="form-section-title">⚙️ إعدادات المنتج</h3>
                    <div class="form-group" style="display: flex; align-items: center; gap: 1rem;">
                        <label for="featured" style="margin-bottom: 0;">منتج مميز:</label>
                        <label class="switch">
                            <input type="checkbox" id="featured" name="featured" <?php echo $product['featured'] ? 'checked' : ''; ?>>
                            <span class="slider"></span>
                        </label>
                        <span style="color: var(--text-light); font-size: 0.9rem;">
                            (سيظهر المنتج في القسم المميز بالصفحة الرئيسية)
                        </span>
                    </div>
                </div>

                <!-- أزرار التنفيذ -->
                <div class="form-actions">
                    <button type="submit" class="btn btn-success">
                        💾 حفظ التغييرات
                    </button>
                    <a href="manage-products.php" class="btn btn-outline">
                        ↩ العودة للقائمة
                    </a>
                    <a href="edit-product.php?id=<?php echo $product['id']; ?>" class="btn btn-outline">
                        🔄 إعادة تعيين
                    </a>
                    <a href="manage-products.php?delete=<?php echo $product['id']; ?>" 
                       class="btn btn-danger"
                       onclick="return confirmDelete('هل أنت متأكد من حذف المنتج \"<?php echo addslashes($product['name']); ?>\"؟')">
                        🗑️ حذف المنتج
                    </a>
                </div>
            </form>
        </div>
    </div>

    <script>
        // إدارة رفع الصور
        const fileUploadArea = document.getElementById('file-upload-area');
        const imageInput = document.getElementById('image');
        const newImagePreview = document.getElementById('new-image-preview');
        const newPreviewImg = document.getElementById('new-preview-img');
        const currentImage = document.getElementById('current-image');

        fileUploadArea.addEventListener('click', () => imageInput.click());

        imageInput.addEventListener('change', function(e) {
            if (this.files && this.files[0]) {
                const file = this.files[0];
                
                // التحقق من حجم الملف
                if (file.size > 2 * 1024 * 1024) {
                    alert('حجم الملف كبير جداً! الحد الأقصى 2MB');
                    this.value = '';
                    return;
                }
                
                const reader = new FileReader();
                reader.onload = function(e) {
                    newPreviewImg.src = e.target.result;
                    newImagePreview.style.display = 'block';
                    fileUploadArea.style.display = 'none';
                };
                reader.readAsDataURL(file);
            }
        });

        // سحب وإفلات الصور
        ['dragenter', 'dragover', 'dragleave', 'drop'].forEach(eventName => {
            fileUploadArea.addEventListener(eventName, preventDefaults, false);
        });

        function preventDefaults(e) {
            e.preventDefault();
            e.stopPropagation();
        }

        ['dragenter', 'dragover'].forEach(eventName => {
            fileUploadArea.addEventListener(eventName, highlight, false);
        });

        ['dragleave', 'drop'].forEach(eventName => {
            fileUploadArea.addEventListener(eventName, unhighlight, false);
        });

        function highlight() {
            fileUploadArea.classList.add('dragover');
        }

        function unhighlight() {
            fileUploadArea.classList.remove('dragover');
        }

        fileUploadArea.addEventListener('drop', handleDrop, false);

        function handleDrop(e) {
            const dt = e.dataTransfer;
            const files = dt.files;
            
            if (files.length > 0) {
                imageInput.files = files;
                imageInput.dispatchEvent(new Event('change'));
            }
        }

        function removeNewImage() {
            imageInput.value = '';
            newImagePreview.style.display = 'none';
            fileUploadArea.style.display = 'flex';
        }

        function keepCurrentImage() {
            removeNewImage();
            // إضافة حقل مخفي للإشارة إلى الاحتفاظ بالصورة الحالية
            if (!document.getElementById('keep-current-image')) {
                const input = document.createElement('input');
                input.type = 'hidden';
                input.id = 'keep-current-image';
                input.name = 'keep_current_image';
                input.value = '1';
                document.getElementById('product-form').appendChild(input);
            }
        }

        // التحقق من النموذج قبل الإرسال
        document.getElementById('product-form').addEventListener('submit', function(e) {
            const price = document.getElementById('price').value;
            const stock = document.getElementById('stock').value;
            
            if (parseFloat(price) <= 0) {
                e.preventDefault();
                alert('يرجى إدخال سعر صحيح أكبر من الصفر');
                document.getElementById('price').focus();
                return false;
            }
            
            if (parseInt(stock) < 0) {
                e.preventDefault();
                alert('يرجى إدخال كمية صحيحة (0 أو أكثر)');
                document.getElementById('stock').focus();
                return false;
            }
            
            return true;
        });

        // دالة تأكيد الحذف
        function confirmDelete(message) {
            return confirm(message);
        }

        // حساب الخصم التلقائي
        document.getElementById('price').addEventListener('input', calculateDiscount);
        document.getElementById('old_price').addEventListener('input', calculateDiscount);

        function calculateDiscount() {
            const price = parseFloat(document.getElementById('price').value) || 0;
            const oldPrice = parseFloat(document.getElementById('old_price').value) || 0;
            
            if (oldPrice > price && price > 0) {
                const discount = Math.round(((oldPrice - price) / oldPrice) * 100);
                // يمكنك عرض الخصم في مكان ما إذا أردت
                console.log(`الخصم: ${discount}%`);
            }
        }

        // تهيئة الحساب عند التحميل
        document.addEventListener('DOMContentLoaded', calculateDiscount);
    </script>
</body>
</html>