<?php
// includes/auth.php

// تم إزالة session_start() من هنا لأنها موجودة في config.php

// دالة للتحقق من صحة كلمة المرور
function verifyPassword($password, $hash) {
    return password_verify($password, $hash);
}

// دالة لتشفير كلمة المرور
function hashPassword($password) {
    return password_hash($password, PASSWORD_DEFAULT);
}

// دالة للتحقق من الصلاحيات
function checkPermission($required_level = 'admin') {
    if (!isset($_SESSION['admin_logged_in']) || !$_SESSION['admin_logged_in']) {
        return false;
    }
    
    // يمكنك إضافة مستويات صلاحيات مختلفة هنا
    return true;
}

// دالة لمنع الوصول المباشر للملفات
function preventDirectAccess() {
    $allowed_files = ['index.php', 'products.php', 'product-details.php', 'cart.php', 'checkout.php'];
    $current_file = basename($_SERVER['PHP_SELF']);
    
    if (!in_array($current_file, $allowed_files) && !defined('INCLUDED')) {
        header('HTTP/1.0 403 Forbidden');
        exit('الوصول المباشر ممنوع');
    }
}

// دالة للتحقق من CSRF Token
function generateCSRFToken() {
    if (!isset($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

function verifyCSRFToken($token) {
    return isset($_SESSION['csrf_token']) && hash_equals($_SESSION['csrf_token'], $token);
}

// دالة لتسجيل الأخطاء
function logError($error_message) {
    $log_file = '../logs/error.log';
    $timestamp = date('Y-m-d H:i:s');
    $message = "[$timestamp] $error_message\n";
    
    if (!is_dir('../logs')) {
        mkdir('../logs', 0777, true);
    }
    
    file_put_contents($log_file, $message, FILE_APPEND | LOCK_EX);
}



// دالة للتحقق من صحة رقم الهاتف (سوري)
function isValidSaudiPhone($phone) {
    $pattern = '/^(00963|963|\+963|0)([0-9]{8})$/';
    return preg_match($pattern, $phone);
}
?>