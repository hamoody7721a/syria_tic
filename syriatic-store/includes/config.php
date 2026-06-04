<?php
// includes/config.php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// إعدادات قاعدة البيانات
define('DB_HOST', 'localhost');
define('DB_NAME', 'syriatic_store');
define('DB_USER', 'root');
define('DB_PASS', '');

// إعدادات المتجر
define('STORE_NAME', 'سيرياتيك ستور');
define('STORE_PHONE', '+963987415935');
define('STORE_EMAIL', 'info@syriatic-store.com');
define('STORE_LOCATION', 'دمشق، سوريا');
define('STORE_CURRENCY', 'ل.س');

// إعدادات الشحن
define('FREE_SHIPPING_MIN', 500000);
define('SHIPPING_COST', 50000);

// إعدادات الأمان
define('ADMIN_USERNAME', 'mohamad');
define('ADMIN_PASSWORD', '200846');

// إعدادات API الذكاء الاصطناعي
define('OPENAI_API_KEY', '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');

try {
    $pdo = new PDO("mysql:host=" . DB_HOST . ";dbname=" . DB_NAME, DB_USER, DB_PASS);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->exec("SET NAMES utf8mb4");
    $pdo->exec("SET time_zone = '+03:00'");
} catch(PDOException $e) {
    die("فشل الاتصال بقاعدة البيانات: " . $e->getMessage());
}

// دوال المنتجات
function getProducts($limit = null, $category = null, $featured = null) {
    global $pdo;
    
    try {
        $sql = "SELECT * FROM products WHERE 1=1";
        $params = [];
        
        if ($featured !== null) {
            $sql .= " AND featured = ?";
            $params[] = $featured;
        }
        
        if ($category) {
            $sql .= " AND category = ?";
            $params[] = $category;
        }
        
        $sql .= " AND stock > 0 ORDER BY featured DESC, created_at DESC";
        
        if ($limit) {
            $sql .= " LIMIT ?";
            $params[] = (int)$limit;
        }
        
        $stmt = $pdo->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
        
    } catch (PDOException $e) {
        error_log("خطأ في قاعدة البيانات: " . $e->getMessage());
        return [];
    }
}

function getProduct($id) {
    global $pdo;
    
    try {
        $stmt = $pdo->prepare("SELECT * FROM products WHERE id = ?");
        $stmt->execute([$id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    } catch (PDOException $e) {
        error_log("خطأ في قاعدة البيانات: " . $e->getMessage());
        return false;
    }
}

function addProduct($name, $description, $price, $category, $image, $stock, $old_price = null, $featured = false) {
    global $pdo;
    
    try {
        $sql = "INSERT INTO products (name, description, price, old_price, category, image, stock, featured) 
                VALUES (?, ?, ?, ?, ?, ?, ?, ?)";
        
        $stmt = $pdo->prepare($sql);
        return $stmt->execute([$name, $description, $price, $old_price, $category, $image, $stock, $featured]);
    } catch (PDOException $e) {
        error_log("خطأ في قاعدة البيانات: " . $e->getMessage());
        return false;
    }
}

function updateProduct($id, $name, $description, $price, $category, $image, $stock, $old_price = null, $featured = false) {
    global $pdo;
    
    try {
        $sql = "UPDATE products SET name = ?, description = ?, price = ?, old_price = ?, category = ?, image = ?, stock = ?, featured = ? 
                WHERE id = ?";
        
        $stmt = $pdo->prepare($sql);
        return $stmt->execute([$name, $description, $price, $old_price, $category, $image, $stock, $featured, $id]);
    } catch (PDOException $e) {
        error_log("خطأ في قاعدة البيانات: " . $e->getMessage());
        return false;
    }
}

function deleteProduct($id) {
    global $pdo;
    
    try {
        $stmt = $pdo->prepare("DELETE FROM products WHERE id = ?");
        return $stmt->execute([$id]);
    } catch (PDOException $e) {
        error_log("خطأ في قاعدة البيانات: " . $e->getMessage());
        return false;
    }
}

function getFeaturedProducts($limit = null) {
    global $pdo;
    
    try {
        $sql = "SELECT * FROM products WHERE featured = 1 AND stock > 0 ORDER BY created_at DESC";
        
        if ($limit) {
            $sql .= " LIMIT ?";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([(int)$limit]);
        } else {
            $stmt = $pdo->prepare($sql);
            $stmt->execute();
        }
        
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
        
    } catch (PDOException $e) {
        error_log("خطأ في قاعدة البيانات: " . $e->getMessage());
        return getProducts($limit);
    }
}

// دالة لتنسيق السعر بالليرة السورية
function formatPrice($price) {
    return number_format($price, 0, '.', ',') . ' ' . STORE_CURRENCY;
}
// إعدادات نظام الذكاء الاصطناعي
define('AI_SYSTEM_ENABLED', true);
define('AI_MAX_RESPONSE_LENGTH', 2000);
define('AI_DEFAULT_TEMPERATURE', 0.7);
define('AI_CACHE_ENABLED', true);
define('AI_CACHE_TIMEOUT', 300); // 5 دقائق بالثواني

// دوال نظام الذكاء الاصطناعي
if (!function_exists('isAISystemEnabled')) {
    function isAISystemEnabled() {
        return defined('AI_SYSTEM_ENABLED') && AI_SYSTEM_ENABLED === true;
    }
}

if (!function_exists('getAIConfig')) {
    function getAIConfig() {
        return [
            'enabled' => isAISystemEnabled(),
            'max_length' => defined('AI_MAX_RESPONSE_LENGTH') ? AI_MAX_RESPONSE_LENGTH : 2000,
            'temperature' => defined('AI_DEFAULT_TEMPERATURE') ? AI_DEFAULT_TEMPERATURE : 0.7,
            'cache_enabled' => defined('AI_CACHE_ENABLED') ? AI_CACHE_ENABLED : true,
            'cache_timeout' => defined('AI_CACHE_TIMEOUT') ? AI_CACHE_TIMEOUT : 300
        ];
    }
}

if (!function_exists('logAIActivity')) {
    function logAIActivity($activity, $details = []) {
        $logFile = __DIR__ . '/../logs/ai_activity.log';
        $timestamp = date('Y-m-d H:i:s');
        $logEntry = "[{$timestamp}] {$activity}";
        
        if (!empty($details)) {
            $logEntry .= " | " . json_encode($details, JSON_UNESCAPED_UNICODE);
        }
        
        $logEntry .= PHP_EOL;
        
        // إنشاء مجلد اللوج إذا لم يكن موجوداً
        $logDir = dirname($logFile);
        if (!is_dir($logDir)) {
            mkdir($logDir, 0755, true);
        }
        
        file_put_contents($logFile, $logEntry, FILE_APPEND | LOCK_EX);
    }
}

if (!function_exists('getAICacheKey')) {
    function getAICacheKey($message, $context = '') {
        $key = md5($message . $context);
        return "ai_cache_{$key}";
    }
}

if (!function_exists('getAIFromCache')) {
    function getAIFromCache($key) {
        if (!AI_CACHE_ENABLED) {
            return null;
        }
        
        try {
            $stmt = $pdo->prepare("
                SELECT response, created_at 
                FROM ai_cache 
                WHERE cache_key = ? 
                AND created_at > DATE_SUB(NOW(), INTERVAL ? SECOND)
            ");
            
            $stmt->execute([$key, AI_CACHE_TIMEOUT]);
            $result = $stmt->fetch(PDO::FETCH_ASSOC);
            
            return $result ? $result['response'] : null;
            
        } catch (Exception $e) {
            error_log("AI Cache Error: " . $e->getMessage());
            return null;
        }
    }
}

if (!function_exists('saveAIToCache')) {
    function saveAIToCache($key, $response) {
        if (!AI_CACHE_ENABLED) {
            return false;
        }
        
        try {
            $stmt = $pdo->prepare("
                INSERT INTO ai_cache (cache_key, response, created_at) 
                VALUES (?, ?, NOW()) 
                ON DUPLICATE KEY UPDATE 
                response = VALUES(response), 
                created_at = NOW()
            ");
            
            return $stmt->execute([$key, $response]);
            
        } catch (Exception $e) {
            error_log("AI Cache Save Error: " . $e->getMessage());
            return false;
        }
    }
}

// التحقق من وجود جداول الذكاء الاصطناعي
function checkAITables() {
    global $pdo;
    
    $tables = [
        'ai_interactions' => "
            CREATE TABLE IF NOT EXISTS ai_interactions (
                id INT AUTO_INCREMENT PRIMARY KEY,
                session_id VARCHAR(100) NOT NULL,
                user_message TEXT NOT NULL,
                ai_response TEXT NOT NULL,
                intent VARCHAR(50),
                response_time DECIMAL(5,2),
                created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
                INDEX idx_session (session_id),
                INDEX idx_created (created_at),
                INDEX idx_intent (intent)
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
        ",
        
        'ai_cache' => "
            CREATE TABLE IF NOT EXISTS ai_cache (
                id INT AUTO_INCREMENT PRIMARY KEY,
                cache_key VARCHAR(32) UNIQUE NOT NULL,
                response TEXT NOT NULL,
                hits INT DEFAULT 1,
                created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
                updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
                INDEX idx_key (cache_key),
                INDEX idx_updated (updated_at)
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
        "
    ];
    
    foreach ($tables as $table => $sql) {
        try {
            $pdo->exec($sql);
            logAIActivity("تم إنشاء/التحقق من جدول {$table}");
        } catch (PDOException $e) {
            error_log("خطأ في إنشاء جدول {$table}: " . $e->getMessage());
        }
    }
}

// استدعاء التحقق من الجداول عند التحميل
if (isAISystemEnabled()) {
    checkAITables();
}

// دالة لاختبار نظام الذكاء الاصطناعي
if (!function_exists('testAISystem')) {
    function testAISystem() {
        if (!isAISystemEnabled()) {
            return ['status' => 'disabled', 'message' => 'نظام الذكاء الاصطناعي معطل'];
        }
        
        $tests = [
            'database' => false,
            'tables' => false,
            'config' => false,
            'api_endpoint' => false
        ];
        
        global $pdo;
        
        // اختبار الاتصال بقاعدة البيانات
        try {
            $pdo->query("SELECT 1");
            $tests['database'] = true;
        } catch (Exception $e) {
            $tests['database'] = false;
        }
        
        // اختبار وجود الجداول
        try {
            $stmt = $pdo->query("SHOW TABLES LIKE 'ai_interactions'");
            $tests['tables'] = $stmt->rowCount() > 0;
        } catch (Exception $e) {
            $tests['tables'] = false;
        }
        
        // اختبار الإعدادات
        $tests['config'] = defined('AI_SYSTEM_ENABLED') && AI_SYSTEM_ENABLED === true;
        
        // اختبار ملف API
        $apiFile = __DIR__ . '/../api/chat-ai-real.php';
        $tests['api_endpoint'] = file_exists($apiFile);
        
        // حساب النتيجة
        $passed = count(array_filter($tests));
        $total = count($tests);
        $percentage = ($passed / $total) * 100;
        
        return [
            'status' => $percentage >= 75 ? 'healthy' : ($percentage >= 50 ? 'warning' : 'critical'),
            'percentage' => $percentage,
            'tests' => $tests,
            'message' => "نظام الذكاء الاصطناعي: {$passed}/{$تست} نجاح"
        ];
    }
}
?>