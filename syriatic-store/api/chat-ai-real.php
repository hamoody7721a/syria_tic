<?php
// ============================================
// api/chat-ai-real.php
// نظام الذكاء الاصطناعي الحقيقي - سيرياتيك ستور
// ============================================

header('Content-Type: application/json; charset=utf-8');
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Headers: Content-Type");

// تفعيل إظهار الأخطاء للتطوير (تعطيه في الإنتاج)
error_reporting(E_ALL);
ini_set('display_errors', 1);

require_once '../includes/config.php';

// التحقق من أن الملف تم استدعاؤه بشكل صحيح
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode([
        'reply' => 'الطريقة غير مسموحة. استخدم POST.',
        'status' => 'error',
        'code' => 'method_not_allowed'
    ], JSON_UNESCAPED_UNICODE);
    exit;
}

// استلام البيانات من الطلب
$rawInput = file_get_contents('php://input');
$input = json_decode($rawInput, true);

// التحقق من صحة البيانات
if (json_last_error() !== JSON_ERROR_NONE) {
    http_response_code(400);
    echo json_encode([
        'reply' => 'بيانات غير صالحة. يرجى إرسال JSON صحيح.',
        'status' => 'error',
        'code' => 'invalid_json'
    ], JSON_UNESCAPED_UNICODE);
    exit;
}

$userMessage = trim($input['message'] ?? '');
$sessionId = $input['session_id'] ?? session_id();
$context = $input['context'] ?? 'general';

// التحقق من وجود رسالة
if (empty($userMessage)) {
    http_response_code(400);
    echo json_encode([
        'reply' => 'لم أتلق أي رسالة. ماذا تريد أن تسأل؟',
        'status' => 'error',
        'code' => 'empty_message'
    ], JSON_UNESCAPED_UNICODE);
    exit;
}

// ============================================
// الدوال الرئيسية لنظام الذكاء الاصطناعي
// ============================================

/**
 * الدالة الرئيسية للحصول على رد الذكاء الاصطناعي
 */
function getAIResponse($message, $sessionId, $context) {
    global $pdo;
    
    // تنظيف وتحليل الرسالة
    $cleanMessage = preprocessMessage($message);
    
    // جلب معلومات حقيقية من قاعدة البيانات للسياق
    $dbContext = getDatabaseContext();
    
    // تحديد نية المستخدم
    $intent = detectIntent($cleanMessage);
    
    // توليد رد بناء على النية والسياق
    $response = generateResponse($intent, $cleanMessage, $dbContext);
    
    // تسجيل التفاعل في قاعدة البيانات
    logInteraction($sessionId, $message, $response, $intent);
    
    return $response;
}

/**
 * تنظيف وتحضير الرسالة
 */
function preprocessMessage($message) {
    // تحويل إلى حالة صغيرة
    $clean = mb_strtolower(trim($message), 'UTF-8');
    
    // إزالة علامات الترقيم الزائدة
    $clean = preg_replace('/[^\p{Arabic}\p{N}\s]/u', ' ', $clean);
    
    // إزالة المسافات الزائدة
    $clean = preg_replace('/\s+/', ' ', $clean);
    
    return trim($clean);
}

/**
 * جلب المعلومات من قاعدة البيانات للسياق
 */
function getDatabaseContext() {
    global $pdo;
    
    $context = [
        'store_info' => [],
        'products' => [],
        'categories' => [],
        'stats' => []
    ];
    
    try {
        // معلومات المتجر
        $context['store_info'] = [
            'name' => 'سيرياتيك ستور',
            'currency' => 'ل.س',
            'shipping_free' => 500000,
            'shipping_cost' => 50000,
            'contact_whatsapp' => '+963987415935',
            'contact_email' => 'info@syriatic-store.com',
            'location' => 'دمشق، سوريا'
        ];
        
        // المنتجات المميزة
        $stmt = $pdo->prepare("
            SELECT name, price, category, stock, featured, image 
            FROM products 
            WHERE stock > 0 
            ORDER BY featured DESC, created_at DESC 
            LIMIT 8
        ");
        $stmt->execute();
        $context['products'] = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        // الفئات المتاحة
        $stmt = $pdo->prepare("SELECT DISTINCT category FROM products WHERE category IS NOT NULL");
        $stmt->execute();
        $context['categories'] = $stmt->fetchAll(PDO::FETCH_COLUMN);
        
        // الإحصائيات
        $stmt = $pdo->prepare("SELECT COUNT(*) as total_products FROM products");
        $stmt->execute();
        $context['stats']['total_products'] = $stmt->fetchColumn();
        
        $stmt = $pdo->prepare("SELECT COUNT(*) as low_stock FROM products WHERE stock < 10 AND stock > 0");
        $stmt->execute();
        $context['stats']['low_stock'] = $stmt->fetchColumn();
        
        $stmt = $pdo->prepare("SELECT COUNT(*) as featured FROM products WHERE featured = 1");
        $stmt->execute();
        $context['stats']['featured'] = $stmt->fetchColumn();
        
    } catch (PDOException $e) {
        error_log("Database context error: " . $e->getMessage());
    }
    
    return $context;
}

/**
 * تحديد نية المستخدم من الرسالة
 */
function detectIntent($message) {
    $intents = [
        'greeting' => ['مرحبا', 'السلام', 'اهلا', 'اهلين', 'مرحب', 'صباح', 'مساء'],
        'product_query' => ['منتج', 'سلعة', 'جهاز', 'هاتف', 'لابتوب', 'كمبيوتر', 'ساعة', 'اكسسوار', 'سماعة'],
        'price_query' => ['سعر', 'تكلفة', 'ثمن', 'كم يكلف', 'بكام', 'قيمة', 'السعر', 'كم سعره'],
        'order_process' => ['اطلب', 'شراء', 'اشتري', 'اريد شراء', 'كيف اطلب', 'طريقة الطلب', 'شر'],
        'shipping_info' => ['شحن', 'توصيل', 'موصل', 'تسليم', 'إرسال', 'متى يوصل', 'موعد التوصيل'],
        'payment_info' => ['دفع', 'دفعة', 'كاش', 'نقدي', 'فلوس', 'نقود', 'الدفع', 'كيف ادفع'],
        'warranty_info' => ['ضمان', 'كفالة', 'صيانة', 'اصلاح', 'عطل', 'تلف', 'خلل', 'ضمان'],
        'discount_query' => ['خصم', 'تخفيض', 'عرض', 'عروض', 'تنزيلات', 'سعر خاص', 'تخفيضات'],
        'contact_info' => ['اتصل', 'تواصل', 'رقم', 'هاتف', 'واتساب', 'ايميل', 'بريد', 'التواصل'],
        'featured_products' => ['مميز', 'افضل', 'جديد', 'احدث', 'متطور', 'راقي', '⭐', 'نجمة'],
        'stock_info' => ['مخزون', 'كمية', 'متوفر', 'موجود', 'نفذ', 'انتهى', 'اخر قطعة'],
        'category_query' => ['فئة', 'نوع', 'تصنيف', 'اقسام', 'قسم', 'فئات', 'انواع'],
        'thanks' => ['شكرا', 'مشكور', 'يعطيك العافية', 'thank you', 'thanks', 'متشكر'],
        'help' => ['مساعدة', 'مساعدة', 'مساعد', 'ساعدني', 'help', 'ماذا تستطيع', 'يمكنك'],
        'goodbye' => ['مع السلامة', 'وداعا', 'باى', 'الى اللقاء', 'انتهى', 'خلص', 'كفاية']
    ];
    
    $messageWords = explode(' ', $message);
    $detectedIntents = [];
    
    foreach ($intents as $intent => $keywords) {
        foreach ($keywords as $keyword) {
            if (strpos($message, $keyword) !== false) {
                $detectedIntents[$intent] = ($detectedIntents[$intent] ?? 0) + 1;
            }
        }
    }
    
    // تحديد النية الأقوى
    if (!empty($detectedIntents)) {
        arsort($detectedIntents);
        return array_key_first($detectedIntents);
    }
    
    return 'unknown';
}

/**
 * توليد رد بناء على النية
 */
function generateResponse($intent, $message, $context) {
    switch ($intent) {
        case 'greeting':
            return generateGreetingResponse();
            
        case 'product_query':
            return generateProductResponse($message, $context);
            
        case 'price_query':
            return generatePriceResponse($message, $context);
            
        case 'order_process':
            return generateOrderResponse();
            
        case 'shipping_info':
            return generateShippingResponse($context);
            
        case 'payment_info':
            return generatePaymentResponse();
            
        case 'warranty_info':
            return generateWarrantyResponse();
            
        case 'discount_query':
            return generateDiscountResponse($context);
            
        case 'contact_info':
            return generateContactResponse($context);
            
        case 'featured_products':
            return generateFeaturedResponse($context);
            
        case 'stock_info':
            return generateStockResponse($context);
            
        case 'category_query':
            return generateCategoryResponse($context);
            
        case 'thanks':
            return generateThanksResponse();
            
        case 'help':
            return generateHelpResponse();
            
        case 'goodbye':
            return generateGoodbyeResponse();
            
        default:
            return generateDefaultResponse($message, $context);
    }
}

// ============================================
// دوال توليد الردود المحددة
// ============================================

function generateGreetingResponse() {
    $greetings = [
        "أهلاً وسهلاً بك في سيرياتيك ستور! 🎉\nأنا مساعدك الذكي، كيف يمكنني خدمتك اليوم؟",
        "مرحباً بك! 😊\nسعيد برؤيتك في متجرنا الإلكتروني. ما الذي تبحث عنه؟",
        "أهلًا بك في المتجر الإلكتروني السوري الأول! ⚡\nهل تحتاج مساعدة في العثور على منتج معين؟",
        "مرحبا! 👋\nأنت الآن في سيرياتيك ستور، وجهتك الأولى للأجهزة الإلكترونية في سوريا. كيف أساعدك؟"
    ];
    
    return $greetings[array_rand($greetings)];
}

function generateProductResponse($message, $context) {
    $products = $context['products'];
    
    if (empty($products)) {
        return "حاليًا لا توجد منتجات في المخزون. يرجى العودة لاحقًا أو التواصل معنا على واتساب.";
    }
    
    // البحث عن منتج محدد في الرسالة
    $foundProducts = [];
    foreach ($products as $product) {
        $productNameLower = mb_strtolower($product['name'], 'UTF-8');
        if (strpos($message, mb_substr($productNameLower, 0, 10)) !== false || 
            similar_text($message, $productNameLower) > 3) {
            $foundProducts[] = $product;
        }
    }
    
    if (!empty($foundProducts)) {
        $response = "وجدت هذه المنتجات التي تبحث عنها:\n\n";
        foreach ($foundProducts as $product) {
            $response .= "📱 **{$product['name']}**\n";
            $response .= "   💰 السعر: " . number_format($product['price']) . " ل.س\n";
            $response .= "   📦 المخزون: {$product['stock']} قطعة\n";
            $response .= "   📂 الفئة: {$product['category']}\n";
            if ($product['featured']) $response .= "   ⭐ منتج مميز\n";
            $response .= "\n";
        }
        $response .= "يمكنك النقر على المنتج لرؤية التفاصيل الكاملة.";
        return $response;
    }
    
    // عرض عينة من المنتجات
    $sampleProducts = array_slice($products, 0, 3);
    $response = "لدينا تشكيلة واسعة من المنتجات الإلكترونية:\n\n";
    
    foreach ($sampleProducts as $product) {
        $response .= "• {$product['name']} - " . number_format($product['price']) . " ل.س\n";
    }
    
    $response .= "\n🔍 **للحصول على قائمة كاملة:**\n";
    $response .= "1. انتقل إلى صفحة 'المنتجات'\n";
    $response .= "2. استخدم شريط البحث للعثور على منتج معين\n";
    $response .= "3. أو أخبرني باسم المنتج الذي تبحث عنه\n\n";
    $response .= "💡 **هل تبحث عن شيء محدد؟**";
    
    return $response;
}

function generatePriceResponse($message, $context) {
    $products = $context['products'];
    
    if (empty($products)) {
        return "يمكنك الاطلاع على الأسعار في صفحة المنتجات. جميع الأسعار بالليرة السورية وتشمل الضريبة.";
    }
    
    // محاولة العثور على منتج معين
    foreach ($products as $product) {
        $productNameLower = mb_strtolower($product['name'], 'UTF-8');
        $productNameWords = explode(' ', $productNameLower);
        
        foreach ($productNameWords as $word) {
            if (strlen($word) > 3 && strpos($message, $word) !== false) {
                $discountInfo = '';
                if ($product['old_price'] && $product['old_price'] > $product['price']) {
                    $discount = round((($product['old_price'] - $product['price']) / $product['old_price']) * 100);
                    $discountInfo = "\n   🔥 **خصم {$discount}%** (كان: " . number_format($product['old_price']) . " ل.س)";
                }
                
                $stockInfo = $product['stock'] < 10 ? " ⚠️ مخزون منخفض" : "";
                
                return "📱 **{$product['name']}**\n" .
                       "💰 السعر الحالي: **" . number_format($product['price']) . " ل.س**{$discountInfo}\n" .
                       "📦 المخزون: {$product['stock']} قطعة{$stockInfo}\n" .
                       "📂 الفئة: {$product['category']}\n\n" .
                       "💡 **لإضافة المنتج إلى العربة:**\n" .
                       "1. انتقل إلى صفحة المنتج\n" .
                       "2. اختر الكمية\n" .
                       "3. انقر على 'إضافة إلى السلة'";
            }
        }
    }
    
    // رد عام عن الأسعار
    $priceRanges = [];
    foreach ($products as $product) {
        $category = $product['category'];
        if (!isset($priceRanges[$category])) {
            $priceRanges[$category] = [
                'min' => $product['price'],
                'max' => $product['price'],
                'count' => 1
            ];
        } else {
            $priceRanges[$category]['min'] = min($priceRanges[$category]['min'], $product['price']);
            $priceRanges[$category]['max'] = max($priceRanges[$category]['max'], $product['price']);
            $priceRanges[$category]['count']++;
        }
    }
    
    $response = "💰 **نطاقات الأسعار في متجرنا:**\n\n";
    
    foreach ($priceRanges as $category => $range) {
        $response .= "**{$category}:**\n";
        $response .= "   من " . number_format($range['min']) . " إلى " . number_format($range['max']) . " ل.س\n";
        $response .= "   ({$range['count']} منتج)\n\n";
    }
    
    $response .= "💎 **ملاحظة:**\n";
    $response .= "- الأسعار تشمل الضريبة\n";
    $response .= "- الدفع نقداً عند الاستلام فقط\n";
    $response .= "- الأسعار قابلة للتغيير حسب العرض والطلب\n\n";
    $response .= "🔍 **للعثور على سعر منتج معين:**\n";
    $response .= "اكتب اسم المنتج أو انقله إلى صفحة المنتجات.";
    
    return $response;
}

function generateOrderResponse() {
    return "🛒 **خطوات الطلب السهلة:**\n\n" .
           "1. **تصفح المنتجات:**\n" .
           "   - انتقل إلى صفحة 'المنتجات'\n" .
           "   - استخدم الفلاتر للبحث\n" .
           "   - أو استخدم شريط البحث\n\n" .
           "2. **إضافة المنتجات:**\n" .
           "   - انقر على 'عرض التفاصيل' لأي منتج\n" .
           "   - اختر الكمية المطلوبة\n" .
           "   - انقر على 'إضافة إلى السلة'\n\n" .
           "3. **إتمام الطلب:**\n" .
           "   - انتقل إلى 'عربة التسوق'\n" .
           "   - راجع المنتجات والكميات\n" .
           "   - انقر على 'إتمام الشراء عبر واتساب'\n\n" .
           "4. **التأكيد والتوصيل:**\n" .
           "   - سنتواصل معك على واتساب خلال دقائق\n" .
           "   - نؤكد الطلب ونحدد موعد التوصيل\n" .
           "   - الدفع نقداً عند الاستلام فقط\n\n" .
           "✅ **مميزات طلباتنا:**\n" .
           "- شحن مجاني للطلبات فوق 500,000 ل.س\n" .
           "- توصيل خلال 24-48 ساعة\n" .
           "- دعم فني بعد البيع\n" .
           "- ضمان على جميع المنتجات";
}

function generateShippingResponse($context) {
    $freeLimit = $context['store_info']['shipping_free'] ?? 500000;
    $shippingCost = $context['store_info']['shipping_cost'] ?? 50000;
    
    return "🚚 **سياسة الشحن والتوصيل:**\n\n" .
           "📦 **التكلفة:**\n" .
           "- **مجاني:** للطلبات التي تزيد عن " . number_format($freeLimit) . " ل.س\n" .
           "- **مدفوع:** " . number_format($shippingCost) . " ل.س للطلبات الأقل\n\n" .
           "⏱️ **مدة التوصيل:**\n" .
           "- **دمشق:** 24 ساعة\n" .
           "- **المحافظات الأخرى:** 2-3 أيام عمل\n\n" .
           "📍 **مناطق التغطية:**\n" .
           "- جميع محافظات سوريا\n" .
           "- المدن الرئيسية والقرى\n\n" .
           "📞 **تتبع الطلب:**\n" .
           "- يمكنك تتبع طلبك عبر واتساب\n" .
           "- سنرسل لك رقم التتبع بعد الشحن\n" .
           "- تحديثات مستمرة عن حالة الطلب\n\n" .
           "⚠️ **ملاحظات هامة:**\n" .
           "- مواعيد التسليم من 9 صباحاً حتى 9 مساءً\n" .
           "- يرجى التأكد من صحة العنوان ورقم الهاتف\n" .
           "- في حال عدم التوفر، سنحاول التواصل 3 مرات";
}

function generatePaymentResponse() {
    return "💳 **طرق الدفع المتاحة:**\n\n" .
           "✅ **الدفع نقداً عند الاستلام فقط**\n\n" .
           "📋 **خطوات الدفع:**\n" .
           "1. تأكيد الطلب عبر واتساب\n" .
           "2. توصيل الطلب إلى عنوانك\n" .
           "3. فحص المنتج والتأكد من سلامته\n" .
           "4. دفع المبلغ للمندوب\n" .
           "5. استلام الفاتورة والضمان\n\n" .
           "🛡️ **ضمانات الدفع:**\n" .
           "- لا تدفع إلا بعد فحص المنتج\n" .
           "- فاتورة رسمية مختومة\n" .
           "- إمكانية الاستبدال في حال وجود عيب\n" .
           "- ضمان لمدة سنة على جميع المنتجات\n\n" .
           "💡 **نصائح مهمة:**\n" .
           "- احتفظ برقم الطلب والفاتورة\n" .
           "- تأكد من المبلغ قبل الدفع\n" .
           "- لا تدفع أي مبالغ مسبقة\n" .
           "- جميع التعاملات موثقة";
}

function generateWarrantyResponse() {
    return "🛡️ **سياسة الضمان والصيانة:**\n\n" .
           "⏱️ **مدة الضمان:**\n" .
           "- **سنة كاملة** على جميع المنتجات\n" .
           "- تبدأ من تاريخ الاستلام\n\n" .
           "✅ **ما يشمله الضمان:**\n" .
           "- أعطال التصنيع\n" .
           "- عيوب المواد\n" .
           "- مشاكل الأداء\n" .
           "- استبدال قطع معيبة\n\n" .
           "❌ **ما لا يشمله الضمان:**\n" .
           "- الأضرار الناتجة عن سوء الاستخدام\n" .
           "- الكسر أو السقوط\n" .
           "- التعرض للسوائل\n" .
           "- التعديل أو الفتح غير المصرح به\n\n" .
           "📞 **خدمة الصيانة:**\n" .
           "- مركز صيانة معتمد\n" .
           "- قطع غيار أصلية\n" .
           "- إصلاحات سريعة\n" .
           "- استبدال فوري في حال التعذر\n\n" .
           "🔧 **خطوات المطالبة بالضمان:**\n" .
           "1. التواصل عبر واتساب أو الهاتف\n" .
           "2. إرسال صور الفاتورة والمنتج\n" .
           "3. وصف المشكلة بالتفصيل\n" .
           "4. التنسيق لإرسال المنتج أو استبداله\n\n" .
           "⚡ **نحن معك حتى بعد البيع!**";
}

function generateDiscountResponse($context) {
    $products = $context['products'];
    $discountedProducts = [];
    
    // البحث عن منتجات بها خصم
    foreach ($products as $product) {
        if (isset($product['old_price']) && $product['old_price'] > $product['price']) {
            $discount = round((($product['old_price'] - $product['price']) / $product['old_price']) * 100);
            $discountedProducts[] = [
                'name' => $product['name'],
                'current_price' => $product['price'],
                'old_price' => $product['old_price'],
                'discount' => $discount,
                'category' => $product['category']
            ];
        }
    }
    
    if (empty($discountedProducts)) {
        return "🔥 **العروض الحالية:**\n\n" .
               "حاليًا لا توجد عروض خصم، لكن:\n\n" .
               "⭐ **المنتجات المميزة** دائماً بأفضل الأسعار\n" .
               "🎁 **تخفيضات موسمية** على بعض الفئات\n" .
               "💎 **أسعار منافسة** مقارنة بالسوق\n\n" .
               "📱 **تابعنا على:**\n" .
               "- واتساب: +963987415935\n" .
               "- للإطلاع على أحدث العروض\n\n" .
               "💡 **نصيحة:**\n" .
               "تسوق الآن واحصل على شحن مجاني للطلبات فوق 500,000 ل.س";
    }
    
    $response = "🔥 **أفضل العروض والخصومات:**\n\n";
    
    foreach ($discountedProducts as $product) {
        $response .= "✅ **{$product['name']}**\n";
        $response .= "   💰 **" . number_format($product['current_price']) . " ل.س**\n";
        $response .= "   📉 كان: " . number_format($product['old_price']) . " ل.س\n";
        $response .= "   🔥 **وفر {$product['discount']}%**\n";
        $response .= "   📂 {$product['category']}\n\n";
    }
    
    $response .= "⏰ **العروض لفترة محدودة!**\n\n";
    $response .= "💎 **لمزيد من العروض:**\n";
    $response .= "1. تابع صفحتنا على واتساب\n";
    $response .= "2. اشترك في قائمة العروض\n";
    $response .= "3. تفقد صفحة المنتجات باستمرار";
    
    return $response;
}

function generateContactResponse($context) {
    $whatsapp = $context['store_info']['contact_whatsapp'] ?? '+963987415935';
    $email = $context['store_info']['contact_email'] ?? 'info@syriatic-store.com';
    $location = $context['store_info']['location'] ?? 'دمشق، سوريا';
    
    return "📞 **معلومات الاتصال والتواصل:**\n\n" .
           "💬 **الدعم الفني والطلبات:**\n" .
           "واتساب: **{$whatsapp}**\n" .
           "- متاح 24/7\n" .
           "- استفسارات فورية\n" .
           "- متابعة الطلبات\n\n" .
           "📧 **البريد الإلكتروني:**\n" .
           "**{$email}**\n" .
           "- للاستفسارات العامة\n" .
           "- للشكاوى والمقترحات\n" .
           "- للتعاون والتسويق\n\n" .
           "📍 **المقر الرئيسي:**\n" .
           "**{$location}**\n\n" .
           "⏰ **ساعات العمل:**\n" .
           "- الأحد إلى الخميس: 9 ص - 9 م\n" .
           "- الجمعة والسبت: 10 ص - 6 م\n\n" .
           "🚀 **مميزات خدمتنا:**\n" .
           "- رد سريع خلال دقائق\n" .
           "- دعم فني متخصص\n" .
           "- حل المشاكل خلال 24 ساعة\n" .
           "- فريق خدمة عملاء مدرب\n\n" .
           "💡 **للتواصل الفعال:**\n" .
           "- اذكر رقم طلبك إذا كان لديك\n" .
           "- وصف المشكلة بالتفصيل\n" .
           "- إرفاق الصور إذا لزم الأمر\n" .
           "- كن واضحاً في طلبك";
}

function generateFeaturedResponse($context) {
    $products = $context['products'];
    $featuredProducts = array_filter($products, function($product) {
        return $product['featured'] == 1;
    });
    
    if (empty($featuredProducts)) {
        return "⭐ **المنتجات المميزة:**\n\n" .
               "حاليًا لا توجد منتجات مميزة معروضة.\n\n" .
               "🔍 **لكن يمكنك:**\n" .
               "- تصفح جميع المنتجات المتاحة\n" .
               "- استخدام شريط البحث للعثور على ما تريد\n" .
               "- التواصل معنا لمعرفة أفضل العروض\n\n" .
               "💎 **منتجاتنا تتميز بـ:**\n" .
               "- جودة عالية\n" .
               "- أسعار تنافسية\n" .
               "- ضمان لمدة سنة\n" .
               "- دعم فني مستمر";
    }
    
    $response = "⭐ **أفضل المنتجات المميزة:**\n\n";
    
    foreach (array_slice($featuredProducts, 0, 5) as $product) {
        $response .= "✅ **{$product['name']}**\n";
        $response .= "   💰 " . number_format($product['price']) . " ل.س\n";
        $response .= "   📦 المخزون: {$product['stock']} قطعة\n";
        $response .= "   📂 {$product['category']}\n\n";
    }
    
    $response .= "🎯 **لماذا المنتجات المميزة؟**\n";
    $response .= "- أعلى تقييم من العملاء\n";
    $response .= "- أفضل قيمة مقابل السعر\n";
    $response .= "- الأكثر طلباً في المتجر\n";
    $response .= "- ضمان إضافي وجودة مضمونة\n\n";
    $response .= "🚀 **انقر على أي منتج لرؤية التفاصيل!**";
    
    return $response;
}

function generateStockResponse($context) {
    $stats = $context['stats'];
    $products = $context['products'];
    
    $lowStockProducts = array_filter($products, function($product) {
        return $product['stock'] > 0 && $product['stock'] < 10;
    });
    
    $response = "📊 **معلومات المخزون:**\n\n";
    $response .= "🛒 **إجمالي المنتجات:** {$stats['total_products']} منتج\n";
    $response .= "⭐ **المنتجات المميزة:** {$stats['featured']} منتج\n";
    $response .= "⚠️ **منخفضة المخزون:** {$stats['low_stock']} منتج\n\n";
    
    if (!empty($lowStockProducts)) {
        $response .= "🚨 **المنتجات المنخفضة المخزون (أسرعوا):**\n\n";
        
        foreach (array_slice($lowStockProducts, 0, 3) as $product) {
            $response .= "📦 **{$product['name']}**\n";
            $response .= "   ⚠️ فقط {$product['stock']} قطع متبقية\n";
            $response .= "   💰 " . number_format($product['price']) . " ل.س\n\n";
        }
        
        $response .= "⏰ **كمية محدودة، أسرعوا بالطلب!**\n\n";
    }
    
    $response .= "💡 **معلومات عن المخزون:**\n";
    $response .= "- يتم تحديث المخزون يومياً\n";
    $response .= "- المنتجات المنخفضة المخزون تعاد تعبئتها باستمرار\n";
    $response .= "- يمكنك حجز المنتج عبر التواصل معنا\n";
    $response .= "- توافر المنتج يظهر في صفحة المنتج\n\n";
    $response .= "🔔 **للتأكد من توفر منتج:**\n";
    $response .= "1. تحقق من صفحة المنتج\n";
    $response .= "2. أو اسألني عن منتج محدد\n";
    $response .= "3. أو اتصل بنا على واتساب";
    
    return $response;
}

function generateCategoryResponse($context) {
    $categories = $context['categories'];
    
    if (empty($categories)) {
        return "📂 **فئات المنتجات:**\n\n" .
               "حاليًا لا توجد فئات محددة.\n\n" .
               "🔍 **يمكنك تصفح:**\n" .
               "- جميع المنتجات المتاحة\n" .
               "- استخدام شريط البحث\n" .
               "- أو سؤالني عن منتج معين";
    }
    
    $response = "📂 **فئات المنتجات في متجرنا:**\n\n";
    
    foreach ($categories as $category) {
        $emoji = getCategoryEmoji($category);
        $response .= "{$emoji} **{$category}**\n";
    }
    
    $response .= "\n🔍 **كيفية التصفح:**\n";
    $response .= "1. انتقل إلى صفحة 'المنتجات'\n";
    $response .= "2. اختر الفئة من القائمة المنسدلة\n";
    $response .= "3. استخدم الفلاتر للبحث الدقيق\n\n";
    $response .= "💡 **نصيحة:**\n";
    $response .= "يمكنك قول 'أريد أن أرى منتجات [اسم الفئة]' وسأعرض لك بعض المنتجات من تلك الفئة.";
    
    return $response;
}

function getCategoryEmoji($category) {
    $emojis = [
        'هواتف' => '📱',
        'لابتوبات' => '💻',
        'أجهزة لوحية' => '📱',
        'ساعات ذكية' => '⌚',
        'إكسسوارات' => '🎧'
    ];
    
    return $emojis[$category] ?? '📦';
}

function generateThanksResponse() {
    $responses = [
        "العفو! 😊 سعيد بمساعدتك. إذا كان لديك أي استفسار آخر، أنا هنا.",
        "شكراً لك على التواصل معنا! ⚡ لا تتردد في السؤال عن أي شيء آخر.",
        "أنت الأفضل! 🙏 شكراً لزيارتك سيرياتيك ستور. نتمنى لك تجربة تسوق رائعة.",
        "يسعدنا خدمتك! 🌟 إذا احتجت أي مساعدة فيما بعد، فقط اطلب."
    ];
    
    return $responses[array_rand($responses)];
}

function generateHelpResponse() {
    return "🤖 **كيف يمكنني مساعدتك؟**\n\n" .
           "أنا مساعدك الذكي في سيرياتيك ستور، وأستطيع مساعدتك في:\n\n" .
           "🔍 **البحث عن المنتجات:**\n" .
           "- 'أبحث عن هاتف'\n" .
           "- 'أريد لابتوب'\n" .
           "- 'عرض لي الساعات الذكية'\n\n" .
           "💰 **معلومات الأسعار:**\n" .
           "- 'كم سعر الهاتف؟'\n" .
           "- 'ما هي العروض الحالية؟'\n" .
           "- 'هل يوجد خصم؟'\n\n" .
           "🛒 **معلومات الطلب:**\n" .
           "- 'كيف أطلب؟'\n" .
           "- 'ما هي طريقة الدفع؟'\n" .
           "- 'متى يوصل الطلب؟'\n\n" .
           "📞 **معلومات الاتصال:**\n" .
           "- 'رقم واتساب المتجر'\n" .
           "- 'أين موقعكم؟'\n" .
           "- 'ساعات العمل'\n\n" .
           "💡 **للاستفسارات الفنية:**\n" .
           "- 'ما هي مدة الضمان؟'\n" .
           "- 'كيفية الصيانة؟'\n" .
           "- 'مشكلة في المنتج'\n\n" .
           "🚀 **اكتب سؤالك وسأجيبك فوراً!**";
}

function generateGoodbyeResponse() {
    $responses = [
        "مع السلامة! 👋 نتمنى لك يوماً سعيداً. تذكر، أنا هنا دائماً لمساعدتك.",
        "إلى اللقاء! 🌟 شكراً لزيارتك سيرياتيك ستور. نراك قريباً إن شاء الله.",
        "وداعاً! 😊 لا تتردد في العودة إذا احتجت أي شيء. نحن هنا لخدمتك.",
        "مع السلامة! ⚡ نتمنى لك تجربة تسوق ممتعة. أنتظر عودتك!"
    ];
    
    return $responses[array_rand($responses)];
}

function generateDefaultResponse($message, $context) {
    // تحليل إضافي للرسائل غير المعروفة
    if (strlen($message) < 3) {
        return "عذراً، لم أفهم رسالتك. يمكنك:\n1. إعادة صياغة السؤال\n2. استخدام كلمات أكثر وضوحاً\n3. أو طلب المساعدة بكلمة 'مساعدة'";
    }
    
    // البحث عن كلمات مشابهة في أسماء المنتجات
    $products = $context['products'];
    $similarProducts = [];
    
    foreach ($products as $product) {
        similar_text($message, mb_strtolower($product['name'], 'UTF-8'), $percent);
        if ($percent > 40) {
            $similarProducts[] = $product;
        }
    }
    
    if (!empty($similarProducts)) {
        $response = "هل تقصد أحد هذه المنتجات؟\n\n";
        foreach (array_slice($similarProducts, 0, 3) as $product) {
            $response .= "📱 **{$product['name']}**\n";
            $response .= "   💰 " . number_format($product['price']) . " ل.س\n";
            $response .= "   📂 {$product['category']}\n\n";
        }
        $response .= "🔍 إذا كان هذا هو المنتج الذي تبحث عنه، يمكنك:\n";
        $response .= "1. سؤالي عن سعره\n";
        $response .= "2. سؤالي عن مواصفاته\n";
        $response .= "3. أو تصفح صفحة المنتج مباشرة";
        return $response;
    }
    
    // رد ذكي عام
    $generalResponses = [
        "🤔 لم أفهم سؤالك تماماً. يمكنك إعادة صياغته أو استخدام إحدى هذه الخيارات:\n\n• 'أريد هاتف جديد'\n• 'كم سعر اللابتوب؟'\n• 'كيف أطلب؟'\n• 'معلومات الاتصال'\n\nأو اكتب 'مساعدة' لرؤية كل ما يمكنني فعله.",
        "⚡ أنا مساعدك الذكي في سيرياتيك ستور! يمكنني مساعدتك في:\n\n🔍 البحث عن المنتجات\n💰 معرفة الأسعار والعروض\n🛒 شرح طريقة الطلب\n📞 معلومات الاتصال\n\nماذا تريد أن تعرف؟",
        "🎯 لمساعدتك بشكل أفضل، يرجى تحديد ما تبحث عنه:\n\n1. منتج معين (هاتف، لابتوب، إكسسوارات...)\n2. معلومات عن السعر أو الخصم\n3. طريقة الشراء والتوصيل\n4. معلومات الاتصال والدعم\n\nأخبرني بماذا تحتاج! 😊"
    ];
    
    return $generalResponses[array_rand($generalResponses)];
}

/**
 * تسجيل التفاعل في قاعدة البيانات
 */
function logInteraction($sessionId, $userMessage, $aiResponse, $intent) {
    global $pdo;
    
    try {
        $stmt = $pdo->prepare("
            INSERT INTO ai_interactions 
            (session_id, user_message, ai_response, intent, response_time, created_at) 
            VALUES (?, ?, ?, ?, ?, NOW())
        ");
        
        $responseTime = strlen($aiResponse) / 50; // تقدير وقت الاستجابة
        $responseTime = min($responseTime, 10); // حد أقصى 10 ثواني
        
        $stmt->execute([
            substr($sessionId, 0, 100),
            substr($userMessage, 0, 2000),
            substr($aiResponse, 0, 2000),
            $intent,
            $responseTime
        ]);
        
        return true;
    } catch (PDOException $e) {
        error_log("AI Interaction Log Error: " . $e->getMessage());
        return false;
    }
}

// ============================================
// المعالجة الرئيسية للطلب
// ============================================

try {
    // الحصول على الرد من الذكاء الاصطناعي
    $aiResponse = getAIResponse($userMessage, $sessionId, $context);
    
    // إعداد الاستجابة النهائية
    $response = [
        'reply' => $aiResponse,
        'status' => 'success',
        'intent' => detectIntent(preprocessMessage($userMessage)),
        'timestamp' => date('Y-m-d H:i:s'),
        'response_id' => uniqid('ai_', true)
    ];
    
    // إرسال الاستجابة
    echo json_encode($response, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);
    
} catch (Exception $e) {
    // في حالة حدوث خطأ غير متوقع
    error_log("AI System Error: " . $e->getMessage());
    
    http_response_code(500);
    echo json_encode([
        'reply' => 'عذراً، حدث خطأ غير متوقع في نظام الذكاء الاصطناعي. يرجى المحاولة مرة أخرى أو التواصل معنا مباشرة.',
        'status' => 'error',
        'code' => 'internal_error',
        'timestamp' => date('Y-m-d H:i:s')
    ], JSON_UNESCAPED_UNICODE);
}
?>