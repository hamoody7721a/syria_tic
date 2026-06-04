<?php
// admin/login.php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

include '../includes/config.php';

if (isset($_SESSION['admin_logged_in']) && $_SESSION['admin_logged_in']) {
    header('Location: index.php');
    exit;
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = trim($_POST['password'] ?? '');
    
    if (empty($username) || empty($password)) {
        $error = 'يرجى إدخال اسم المستخدم وكلمة المرور';
    } else {
        $valid_username = 'mohamad';
        $valid_password = '200846';
        
        if ($username === $valid_username && $password === $valid_password) {
            $_SESSION['admin_logged_in'] = true;
            $_SESSION['admin_username'] = $username;
            header('Location: index.php');
            exit;
        } else {
            $error = 'اسم المستخدم أو كلمة المرور غير صحيحة';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>تسجيل الدخول - سيرياتيك ستور</title>
    <link rel="stylesheet" href="../css/admin.css">
    <link rel="stylesheet" href="../css/unified-colors.css">
    <style>
        .login-page {
            background: var(--gradient-primary);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        
        .login-container {
            background: var(--bg-white);
            padding: 3rem;
            border-radius: var(--radius-xl);
            box-shadow: var(--shadow-xl);
            width: 100%;
            max-width: 450px;
            text-align: center;
        }
        
        .login-logo {
            font-size: 3rem;
            margin-bottom: 1rem;
            color: var(--primary-color);
        }
        
        .login-container h2 {
            color: var(--text-dark);
            margin-bottom: 0.5rem;
        }
        
        .login-container > p {
            color: var(--text-light);
            margin-bottom: 2rem;
        }
        
        .form-group {
            margin-bottom: 1.5rem;
            text-align: right;
        }
        
        .form-group label {
            display: block;
            margin-bottom: 0.5rem;
            font-weight: 600;
            color: var(--text-dark);
        }
        
        .form-group input {
            width: 100%;
            padding: 15px;
            border: 2px solid var(--border-color);
            border-radius: var(--radius);
            font-size: 1rem;
            transition: var(--transition);
            background: var(--bg-white);
        }
        
        .form-group input:focus {
            outline: none;
            border-color: var(--primary-color);
        }
        
        .btn-login {
            display: block;
            width: 100%;
            padding: 15px;
            background: var(--gradient-primary);
            color: white;
            border: none;
            border-radius: var(--radius);
            font-size: 1.1rem;
            font-weight: 600;
            cursor: pointer;
            transition: var(--transition);
            margin-top: 1rem;
        }
        
        .btn-login:hover {
            transform: translateY(-2px);
            box-shadow: var(--shadow);
        }
        
        .alert {
            padding: 15px;
            border-radius: var(--radius);
            margin-bottom: 1.5rem;
            text-align: center;
        }
        
        .alert-error {
            background: var(--danger-light);
            color: var(--danger-dark);
            border: 2px solid var(--danger-color);
        }
        
        .login-info {
            background: var(--bg-lighter);
            padding: 1.5rem;
            border-radius: var(--radius);
            margin-top: 2rem;
            font-size: 0.9rem;
            text-align: center;
            border: 2px solid var(--border-color);
        }
        
        .login-info code {
            background: var(--text-dark);
            color: white;
            padding: 5px 10px;
            border-radius: var(--radius-sm);
            font-family: monospace;
            display: inline-block;
            margin: 2px;
        }
    </style>
</head>
<body class="login-page">
    <div class="login-container">
        <div class="login-logo">⚡</div>
        <h2>تسجيل الدخول</h2>
        <p>لوحة تحكم سيرياتيك ستور</p>
        
        <?php if (!empty($error)): ?>
        <div class="alert alert-error"><?php echo $error; ?></div>
        <?php endif; ?>
        
        <form method="POST">
            <div class="form-group">
                <label for="username">اسم المستخدم:</label>
                <input type="text" id="username" name="username" required 
                       placeholder="أدخل اسم المستخدم" autocomplete="username">
            </div>
            
            <div class="form-group">
                <label for="password">كلمة المرور:</label>
                <input type="password" id="password" name="password" required 
                       placeholder="أدخل كلمة المرور" autocomplete="current-password">
            </div>
            
            <button type="submit" class="btn-login">تسجيل الدخول</button>
        </form>
        

    </div>
</body>
</html>