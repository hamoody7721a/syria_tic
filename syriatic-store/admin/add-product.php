<?php
// admin/add-product.php
include '../includes/config.php';

// التحقق من تسجيل الدخول
if (!isset($_SESSION['admin_logged_in']) || !$_SESSION['admin_logged_in']) {
    header('Location: login.php');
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
    $image = '';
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
        if (addProduct($name, $description, $price, $category, $image, $stock, $old_price, $featured)) {
            $message = '✅ تمت إضافة المنتج بنجاح!';
            $message_type = 'success';
            
            // إعادة تعيين النموذج
            $_POST = array();
        } else {
            $message = '❌ حدث خطأ أثناء إضافة المنتج';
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
    <title>إضافة منتج جديد - سيرياتيك ستور</title>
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

        .content-header p {
            color: var(--text-light);
            font-size: 1.1rem;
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

        /* تصميم رفع الصورة */
        .file-upload {
            position: relative;
            border: 2px dashed var(--border-color);
            border-radius: var(--radius-lg);
            padding: 3rem 2rem;
            text-align: center;
            background: var(--bg-lighter);
            transition: var(--transition);
            cursor: pointer;
        }

        .file-upload:hover {
            border-color: var(--primary-color);
            background: var(--bg-light);
        }

        .file-upload.dragover {
            border-color: var(--primary-color);
            background: var(--info-light);
        }

        .upload-icon {
            font-size: 3rem;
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

        #image-preview {
            display: none;
            margin-top: 1.5rem;
        }

        .preview-container {
            max-width: 300px;
            margin: 0 auto;
        }

        .preview-container img {
            width: 100%;
            height: 200px;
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

        .btn-outline {
            background: transparent;
            color: var(--primary-color);
            border: 2px solid var(--primary-color);
        }

        .btn-outline:hover {
            background: var(--primary-color);
            color: white;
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
            <a href="add-product.php" class="nav-item active">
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
            <h1>➕ إضافة منتج جديد</h1>
            <p>املأ النموذج أدناه لإضافة منتج جديد إلى المتجر</p>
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
                                   value="<?php echo htmlspecialchars($_POST['name'] ?? ''); ?>"
                                   required 
                                   placeholder="أدخل اسم المنتج">
                        </div>
                        
                        <div class="form-group required">
                            <label for="category">الفئة</label>
                            <select id="category" name="category" class="form-control" required>
                                <option value="">اختر الفئة</option>
                                <option value="هواتف" <?php echo ($_POST['category'] ?? '') == 'هواتف' ? 'selected' : ''; ?>>📱 هواتف</option>
                                <option value="أجهزة لوحية" <?php echo ($_POST['category'] ?? '') == 'أجهزة لوحية' ? 'selected' : ''; ?>>💻 أجهزة لوحية</option>
                                <option value="لابتوبات" <?php echo ($_POST['category'] ?? '') == 'لابتوبات' ? 'selected' : ''; ?>>🖥️ لابتوبات</option>
                                <option value="ساعات ذكية" <?php echo ($_POST['category'] ?? '') == 'ساعات ذكية' ? 'selected' : ''; ?>>⌚ ساعات ذكية</option>
                                <option value="إكسسوارات" <?php echo ($_POST['category'] ?? '') == 'إكسسوارات' ? 'selected' : ''; ?>>🎧 إكسسوارات</option>
                            </select>
                        </div>
                    </div>
                    
                    <div class="form-group required">
                        <label for="description">وصف المنتج</label>
                        <textarea id="description" 
                                  name="description" 
                                  class="form-control" 
                                  required 
                                  placeholder="أدخل وصف تفصيلي للمنتج..."><?php echo htmlspecialchars($_POST['description'] ?? ''); ?></textarea>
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
                                   value="<?php echo $_POST['price'] ?? ''; ?>"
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
                                   value="<?php echo $_POST['old_price'] ?? ''; ?>"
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
                                   value="<?php echo $_POST['stock'] ?? '0'; ?>"
                                   min="0" 
                                   required 
                                   placeholder="أدخل الكمية المتاحة">
                        </div>
                    </div>
                </div>

                <!-- قسم صورة المنتج -->
                <div class="form-section">
                    <h3 class="form-section-title">🖼️ صورة المنتج</h3>
                    <div class="file-upload" id="file-upload-area">
                        <div class="upload-icon">📁</div>
                        <div class="upload-text">
                            <h4>اسحب وأفلت الصورة هنا</h4>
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
                    
                    <div id="image-preview">
                        <div class="preview-container">
                            <img id="preview-img" src="" alt="معاينة الصورة">
                            <button type="button" onclick="removeImage()" style="margin-top: 1rem;" class="btn btn-outline">
                                🗑️ حذف الصورة
                            </button>
                        </div>
                    </div>
                </div>

                <!-- قسم الإعدادات -->
                <div class="form-section">
                    <h3 class="form-section-title">⚙️ إعدادات المنتج</h3>
                    <div class="form-group" style="display: flex; align-items: center; gap: 1rem;">
                        <label for="featured" style="margin-bottom: 0;">منتج مميز:</label>
                        <label class="switch">
                            <input type="checkbox" id="featured" name="featured" <?php echo isset($_POST['featured']) ? 'checked' : ''; ?>>
                            <span class="slider"></span>
                        </label>

                    </div>
                </div>

                <!-- أزرار التنفيذ -->
                <div class="form-actions">
                    <button type="submit" class="btn btn-primary">
                        💾 حفظ المنتج
                    </button>
                    <button type="reset" class="btn btn-outline">
                        🔄 إعادة تعيين
                    </button>
                    <a href="manage-products.php" class="btn btn-outline">
                        ↩ العودة للقائمة
                    </a>
                </div>
            </form>
        </div>
    </div>

    <script>
        // إدارة رفع الصور
        const fileUploadArea = document.getElementById('file-upload-area');
        const imageInput = document.getElementById('image');
        const imagePreview = document.getElementById('image-preview');
        const previewImg = document.getElementById('preview-img');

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
                    previewImg.src = e.target.result;
                    imagePreview.style.display = 'block';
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

        function removeImage() {
            imageInput.value = '';
            imagePreview.style.display = 'none';
            fileUploadArea.style.display = 'block';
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
    </script>
</body>
</html>