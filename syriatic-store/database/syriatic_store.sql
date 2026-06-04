-- ============================================
-- كود SQL كامل لإنشاء قاعدة بيانات سيرياتيك ستور
-- انسخ هذا الكود كاملاً والصقه في phpMyAdmin → SQL
-- ============================================

-- 1. إنشاء قاعدة البيانات
CREATE DATABASE IF NOT EXISTS `syriatic_store` 
CHARACTER SET utf8mb4 
COLLATE utf8mb4_general_ci;

USE `syriatic_store`;

-- ============================================
-- 2. إنشاء جدول المنتجات (الأهم)
-- ============================================
CREATE TABLE IF NOT EXISTS `products` (
  `id` INT NOT NULL AUTO_INCREMENT,
  `name` VARCHAR(255) NOT NULL,
  `description` TEXT NOT NULL,
  `price` DECIMAL(10,2) NOT NULL DEFAULT 0.00,
  `old_price` DECIMAL(10,2) DEFAULT NULL,
  `category` VARCHAR(100) NOT NULL,
  `image` VARCHAR(500) DEFAULT 'images/placeholder.jpg',
  `stock` INT NOT NULL DEFAULT 0,
  `featured` TINYINT(1) NOT NULL DEFAULT 0,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `category` (`category`),
  KEY `featured` (`featured`),
  KEY `stock` (`stock`),
  FULLTEXT KEY `search_index` (`name`,`description`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- ============================================
-- 3. إنشاء جدول المشرفين (لللوحة الإدارية)
-- ============================================
CREATE TABLE IF NOT EXISTS `admins` (
  `id` INT NOT NULL AUTO_INCREMENT,
  `username` VARCHAR(50) NOT NULL,
  `password_hash` VARCHAR(255) NOT NULL,
  `full_name` VARCHAR(100) NOT NULL,
  `email` VARCHAR(100) NOT NULL,
  `last_login` TIMESTAMP NULL,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `username` (`username`),
  UNIQUE KEY `email` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- ============================================
-- 4. إنشاء جدول المحادثات (لشات بوت الذكاء الاصطناعي)
-- ============================================
CREATE TABLE IF NOT EXISTS `chat_history` (
  `id` INT NOT NULL AUTO_INCREMENT,
  `session_id` VARCHAR(100) NOT NULL,
  `user_message` TEXT NOT NULL,
  `bot_reply` TEXT NOT NULL,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `session_id` (`session_id`),
  KEY `created_at` (`created_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- ============================================
-- 5. إنشاء جدول الطلبات البسيط (اختياري)
-- ============================================
CREATE TABLE IF NOT EXISTS `whatsapp_orders` (
  `id` INT NOT NULL AUTO_INCREMENT,
  `order_number` VARCHAR(20) DEFAULT NULL,
  `customer_name` VARCHAR(100) DEFAULT 'عميل',
  `customer_phone` VARCHAR(20) DEFAULT NULL,
  `cart_items` TEXT DEFAULT NULL,
  `total_amount` DECIMAL(10,2) DEFAULT 0.00,
  `whatsapp_sent` TINYINT(1) DEFAULT 0,
  `notes` TEXT DEFAULT NULL,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `customer_phone` (`customer_phone`),
  KEY `created_at` (`created_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- ============================================
-- 6. إدراج المشرف الافتراضي
-- كلمة المرور: 200846
-- ============================================
INSERT INTO `admins` (`username`, `password_hash`, `full_name`, `email`) VALUES
('mohamad', '$2y$10$fLc8YXv/JqGHQDDKDW1TkO.ZM0CKNkqK82QiUQet8bpHo4i/hS7Am', 'مشرف سيرياتيك ستور', 'admin@syriatic-store.com');

-- ============================================
-- 7. إدراج منتجات افتراضية
-- ============================================
INSERT INTO `products` (`name`, `description`, `price`, `old_price`, `category`, `image`, `stock`, `featured`) VALUES
('هاتف سامسونج جالكسي S24', 'هاتف ذكي بمواصفات عالية، شاشة 6.2 بوصة، كاميرا 50 ميجابكسل، معالج سناب دراجون، ذاكرة 8/256 جيجا', 4500000.00, 4800000.00, 'هواتف', 'images/products/samsung-s24.jpg', 15, 1),
('لابتوب ديل XPS 13', 'لابتوب فائق الأداء، شاشة 13.4 بوصة 4K، معالج إنتل كور i7، 16 جيجا رام، 512 جيجا SSD', 12500000.00, 13000000.00, 'لابتوبات', 'images/products/dell-xps13.jpg', 8, 1),
('ساعة أبل الذكية Series 9', 'ساعة ذكية متطورة، شاشة OLED، مقاومة للماء، GPS، مونيتور نبضات القلب، بطارية 18 ساعة', 3200000.00, 3500000.00, 'ساعات ذكية', 'images/products/apple-watch9.jpg', 12, 1),
('سماعات ايربودز برو 3', 'سماعات لاسلكية، إلغاء ضجيج نشط، صوت عالي الجودة، شحن سريع، 6 ساعات بطارية', 1800000.00, 2000000.00, 'إكسسوارات', 'images/products/airpods-pro3.jpg', 25, 1),
('آيباد برو 12.9 بوصة', 'جهاز لوحي احترافي، شاشة 12.9 بوصة، معالج M2، 256 جيجا تخزين، قلم آبل بنسيل', 9800000.00, 10500000.00, 'أجهزة لوحية', 'images/products/ipad-pro.jpg', 6, 1),
('كيبورد لاسلكي مايكروسوفت', 'لوحة مفاتيح لاسلكية، اتصال بلوتوث، تصميم مريح، بطارية طويلة الأمد', 850000.00, 950000.00, 'إكسسوارات', 'images/products/microsoft-keyboard.jpg', 30, 0),
('هاتف آيفون 15 برو', 'أحدث إصدار من آيفون، شاشة 6.1 بوصة، كاميرا 48 ميجابكسل، معالج A17 برو، 256 جيجا تخزين', 15000000.00, 16000000.00, 'هواتف', 'images/products/iphone15-pro.jpg', 10, 1),
('لابتوب ماك بوك برو M3', 'لابتوب أبل بشريحة M3، شاشة 14 بوصة، 16 جيجا رام، 512 جيجا SSD، أداء فائق', 18500000.00, 19500000.00, 'لابتوبات', 'images/products/macbook-pro.jpg', 5, 1),
('سماعات سوني WH-1000XM5', 'سماعات لاسلكية بإلغاء ضجيج، صوت استريو عالي الجودة، بطارية 30 ساعة', 2200000.00, 2500000.00, 'إكسسوارات', 'images/products/sony-headphones.jpg', 18, 1),
('تابلت سامسونج جالكسي S9', 'جهاز لوحي بشاشة 11 بوصة، معالج سناب دراجون، قلم S-Pen، 256 جيجا تخزين', 7500000.00, 8000000.00, 'أجهزة لوحية', 'images/products/galaxy-tab.jpg', 9, 1);

-- ============================================
-- 8. إدراج إعدادات افتراضية
-- ============================================
CREATE TABLE IF NOT EXISTS `settings` (
  `id` INT NOT NULL AUTO_INCREMENT,
  `setting_key` VARCHAR(100) NOT NULL,
  `setting_value` TEXT NOT NULL,
  `setting_type` VARCHAR(50) DEFAULT 'text',
  `description` TEXT,
  PRIMARY KEY (`id`),
  UNIQUE KEY `setting_key` (`setting_key`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO `settings` (`setting_key`, `setting_value`, `setting_type`, `description`) VALUES
('store_name', 'سيرياتيك ستور', 'text', 'اسم المتجر'),
('store_phone', '+963987415935', 'text', 'رقم الهاتف'),
('store_email', 'info@syriatic-store.com', 'text', 'البريد الإلكتروني'),
('store_currency', 'ل.س', 'text', 'العملة'),
('store_location', 'دمشق، سوريا', 'text', 'موقع المتجر'),
('free_shipping_min', '500000', 'number', 'الحد الأدنى للشحن المجاني'),
('shipping_cost', '50000', 'number', 'تكلفة الشحن'),
('whatsapp_number', '963987415935', 'text', 'رقم واتساب'),
('admin_email', 'admin@syriatic-store.com', 'text', 'بريد المشرف');

-- ============================================
-- 9. جدول للإحصائيات (اختياري)
-- ============================================
CREATE TABLE IF NOT EXISTS `daily_stats` (
  `date` DATE NOT NULL,
  `visitors` INT DEFAULT 0,
  `orders_count` INT DEFAULT 0,
  `total_income` DECIMAL(10,2) DEFAULT 0.00,
  `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`date`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- ============================================
-- 10. إضافة بيانات إحصائية أولية
-- ============================================
INSERT INTO `daily_stats` (`date`, `visitors`, `orders_count`, `total_income`) VALUES
(CURDATE(), 0, 0, 0.00);

-- ============================================
-- 11. عرض رسالة النجاح
-- ============================================
SELECT '🎉 تم إنشاء قاعدة البيانات بنجاح!' AS message;
SELECT '📊 هيكل قاعدة البيانات:' AS structure;
SHOW TABLES;
SELECT '📦 عدد المنتجات المضافة:' AS info, COUNT(*) AS count FROM products;
SELECT '👤 بيانات المشرف:' AS info, username, email FROM admins;

-- ============================================
-- تحسينات نظام الذكاء الاصطناعي
-- ============================================

-- جدول تفاعلات الذكاء الاصطناعي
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

-- جدول التخزين المؤقت للذكاء الاصطناعي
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

-- تحديث جدول تاريخ المحادثات
ALTER TABLE chat_history 
ADD COLUMN IF NOT EXISTS ai_model VARCHAR(50),
ADD COLUMN IF NOT EXISTS response_time INT,
ADD COLUMN IF NOT EXISTS tokens_used INT,
ADD COLUMN IF NOT EXISTS intent VARCHAR(50),
ADD INDEX idx_session_time (session_id, created_at);

-- بيانات تجريبية للاختبار
INSERT INTO ai_interactions (session_id, user_message, ai_response, intent) VALUES
('test_session_1', 'مرحبا', 'أهلاً وسهلاً بك في سيرياتيك ستور!', 'greeting'),
('test_session_2', 'كم سعر الهاتف؟', 'الهواتف تبدأ من 2,000,000 ليرة سورية', 'price_query'),
('test_session_3', 'كيف أطلب؟', 'يمكنك الطلب عبر إضافة المنتجات للعربة ثم التواصل على واتساب', 'order_process');

-- ============================================
-- إحصائيات النظام
-- ============================================

-- عرض إحصائيات الذكاء الاصطناعي
SELECT 
    DATE(created_at) as date,
    COUNT(*) as total_interactions,
    COUNT(DISTINCT session_id) as unique_sessions,
    AVG(response_time) as avg_response_time,
    intent,
    COUNT(*) as intent_count
FROM ai_interactions 
WHERE created_at >= DATE_SUB(NOW(), INTERVAL 7 DAY)
GROUP BY DATE(created_at), intent
ORDER BY date DESC, intent_count DESC;

-- ============================================
-- تنظيف البيانات القديمة
-- ============================================

-- حذف البيانات الأقدم من 90 يوماً
DELETE FROM ai_interactions WHERE created_at < DATE_SUB(NOW(), INTERVAL 90 DAY);
DELETE FROM ai_cache WHERE updated_at < DATE_SUB(NOW(), INTERVAL 7 DAY);
DELETE FROM chat_history WHERE created_at < DATE_SUB(NOW(), INTERVAL 90 DAY);

-- ============================================
-- فهارس إضافية للأداء
-- ============================================

CREATE INDEX idx_ai_session_date ON ai_interactions(session_id, created_at);
CREATE INDEX idx_ai_cache_hits ON ai_cache(hits);
CREATE INDEX idx_chat_history_session ON chat_history(session_id, created_at);