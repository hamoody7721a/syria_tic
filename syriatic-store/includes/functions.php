<?php
// includes/functions.php

// دالة للتحقق من تسجيل الدخول للإدارة
function isAdminLoggedIn() {
    return isset($_SESSION['admin_logged_in']) && $_SESSION['admin_logged_in'];
}

// دالة لإعادة التوجيه إذا لم يكن مسجل الدخول
function requireAdminLogin() {
    if (!isAdminLoggedIn()) {
        header('Location: login.php');
        exit;
    }
}

// دالة لتحقيق الأمان ضد هجمات XSS
function sanitizeInput($data) {
    return htmlspecialchars(trim($data), ENT_QUOTES, 'UTF-8');
}

// دالة لتحميل الصور
function uploadImage($file, $upload_dir = '../images/products/') {
    if (!is_dir($upload_dir)) {
        mkdir($upload_dir, 0777, true);
    }
    
    if ($file['error'] === UPLOAD_ERR_OK) {
        $file_extension = pathinfo($file['name'], PATHINFO_EXTENSION);
        $allowed_extensions = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
        
        if (!in_array(strtolower($file_extension), $allowed_extensions)) {
            return ['success' => false, 'error' => 'نوع الملف غير مدعوم'];
        }
        
        if ($file['size'] > 2 * 1024 * 1024) { // 2MB
            return ['success' => false, 'error' => 'حجم الملف كبير جداً'];
        }
        
        $file_name = uniqid() . '.' . $file_extension;
        $file_path = $upload_dir . $file_name;
        
        if (move_uploaded_file($file['tmp_name'], $file_path)) {
            return [
                'success' => true, 
                'file_path' => str_replace('../', '', $file_path),
                'file_name' => $file_name
            ];
        }
    }
    
    return ['success' => false, 'error' => 'فشل في رفع الملف'];
}

// دالة لعرض السعر بشكل منسق بالليرة السورية
function formatPrice($price) {
    return number_format($price, 0) . ' ل.س';
}

// دالة للحصول على حالة الطلب بلون مميز
function getOrderStatusBadge($status) {
    $statuses = [
        'pending' => ['label' => 'قيد الانتظار', 'class' => 'badge-warning'],
        'processing' => ['label' => 'قيد المعالجة', 'class' => 'badge-info'],
        'shipped' => ['label' => 'تم الشحن', 'class' => 'badge-primary'],
        'delivered' => ['label' => 'تم التسليم', 'class' => 'badge-success'],
        'cancelled' => ['label' => 'ملغي', 'class' => 'badge-danger']
    ];
    
    $status_info = $statuses[$status] ?? ['label' => $status, 'class' => 'badge-secondary'];
    
    return '<span class="badge ' . $status_info['class'] . '">' . $status_info['label'] . '</span>';
}

// دالة لإرسال البريد الإلكتروني
function sendEmail($to, $subject, $message) {
    $headers = "From: no-reply@syriatic-store.com\r\n";
    $headers .= "Content-Type: text/html; charset=UTF-8\r\n";
    
    return mail($to, $subject, $message, $headers);
}

// دالة لتوليد رقم طلب عشوائي
function generateOrderNumber() {
    return 'SYR-' . date('Ymd') . '-' . strtoupper(substr(uniqid(), -6));
}

// دالة للتحقق من توفر المنتج في المخزون
function checkProductStock($product_id, $quantity) {
    global $pdo;
    
    $stmt = $pdo->prepare("SELECT stock FROM products WHERE id = ?");
    $stmt->execute([$product_id]);
    $product = $stmt->fetch(PDO::FETCH_ASSOC);
    
    return $product && $product['stock'] >= $quantity;
}

// دالة لتحديث مخزون المنتج
function updateProductStock($product_id, $quantity) {
    global $pdo;
    
    $stmt = $pdo->prepare("UPDATE products SET stock = stock - ? WHERE id = ?");
    return $stmt->execute([$quantity, $product_id]);
}
?>