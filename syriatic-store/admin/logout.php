<?php
// admin/logout.php

// بدء الجلسة قبل تدميرها
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

include '../includes/config.php';

// تسجيل الخروج
$_SESSION = array();
session_destroy();

// حذف كوكيز الجلسة إذا وجدت
if (ini_get("session.use_cookies")) {
    $params = session_get_cookie_params();
    setcookie(session_name(), '', time() - 42000,
        $params["path"], $params["domain"],
        $params["secure"], $params["httponly"]
    );
}

header('Location: login.php');
exit;
?>