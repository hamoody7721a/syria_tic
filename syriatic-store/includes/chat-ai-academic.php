<?php
header('Content-Type: application/json; charset=utf-8');
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Headers: Content-Type");
header("Access-Control-Allow-Methods: POST, OPTIONS");

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit;
}

$emergencyResponse = [
    'reply' => 'عذراً، حدث خطأ مؤقت في الخادم. يرجى المحاولة لاحقاً.',
    'ai_analysis' => 'تعذّر تحميل الإعدادات أو الاتصال بقاعدة البيانات.',
    'status' => 'error'
];

// حاول تضمين ملف الإعدادات (config.php) — يجب أن يُعرّف مصفوفة $config
if (!@include(__DIR__ . '/config.php')) {
    // سجل لوق وارجع استجابة مفصّلة فقط لو DEBUG مفعل (يحمي السرية)
    @file_put_contents('/tmp/chat_ai_debug.log', date('[Y-m-d H:i:s] ') . "config.php include failed\n", FILE_APPEND);
    echo json_encode($emergencyResponse, JSON_UNESCAPED_UNICODE);
    exit;
}

// تأكد أن $config موجود ومصفوفة
if (!isset($config) || !is_array($config)) {
    @file_put_contents('/tmp/chat_ai_debug.log', date('[Y-m-d H:i:s] ') . "config variable missing or invalid\n", FILE_APPEND);
    echo json_encode($emergencyResponse, JSON_UNESCAPED_UNICODE);
    exit;
}

// ضع قيمة DEBUG في config.php إن أردت رسائل مفصّلة
$DEBUG = !empty($config['DEBUG']);

class ChatAI {
    private $db;
    private $config;
    private $debug;
    private $logfile = '/tmp/chat_ai_debug.log';

    public function __construct($config, $debug = false) {
        $this->config = $config;
        $this->debug = $debug;

        try {
            if (empty($config['DB_HOST']) || empty($config['DB_NAME']) || !isset($config['DB_USER'])) {
                throw new Exception('DB config incomplete (DB_HOST/DB_NAME/DB_USER required).');
            }

            // اتصل بقاعدة البيانات باستخدام PDO
            $this->db = new PDO(
                "mysql:host={$config['DB_HOST']};dbname={$config['DB_NAME']};charset=utf8mb4",
                $config['DB_USER'],
                $config['DB_PASS'] ?? '',
                [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION, PDO::ATTR_EMULATE_PREPARES => false]
            );

            // اختبار بسيط للاتصال
            $stmt = $this->db->prepare("SELECT 1");
            $stmt->execute();

        } catch (Exception $e) {
            $this->db = null;
            $this->log("Database connection failed: " . $e->getMessage());
        }
    }

    private function log($msg) {
        @file_put_contents($this->logfile, date('[Y-m-d H:i:s] ') . $msg . PHP_EOL, FILE_APPEND);
    }

    public function processMessage($message, $session_id) {
        if (!$this->db) {
            $analysis = 'فشل الاتصال بقاعدة البيانات.';
            if ($this->debug) {
                // أظهر آخر 20 سطر من لوق التشخيص إذا مفعل DEBUG
                $tail = @file_exists($this->logfile) ? $this->getTail($this->logfile, 20) : 'No debug log found.';
                $analysis .= ' Debug log:' . PHP_EOL . $tail;
            }
            return [
                'reply' => '❌ حدث خطأ في الاتصال. تأكد من أن الملفات مثبتة بشكل صحيح.',
                'ai_analysis' => $analysis,
                'status' => 'db_error'
            ];
        }

        $reply = $this->generateReply($message);
        $this->saveMessage($session_id, $message, $reply);

        return [
            'reply' => $reply,
            'ai_analysis' => 'تمت المعالجة بنجاح.',
            'status' => 'success'
        ];
    }

    private function getTail($file, $lines = 20) {
        $f = @fopen($file, "r");
        if (!$f) return "Cannot open log file.";
        $buffer = '';
        $chunk = 4096;
        fseek($f, 0, SEEK_END);
        $pos = ftell($f);
        $linesFound = 0;
        while ($pos > 0 && $linesFound < $lines) {
            $read = ($pos - $chunk > 0) ? $chunk : $pos;
            fseek($f, $pos - $read);
            $data = fread($f, $read);
            $buffer = $data . $buffer;
            $pos -= $read;
            $linesFound = substr_count($buffer, PHP_EOL);
        }
        fclose($f);
        $arr = explode(PHP_EOL, trim($buffer));
        $arr = array_slice($arr, -$lines);
        return implode(PHP_EOL, $arr);
    }

    private function generateReply($message) {
        $message = mb_strtolower(trim($message), 'UTF-8');

        if (strpos($message, 'مرحبا') !== false || strpos($message, 'السلام') !== false) {
            return 'أهلاً بك! كيف يمكنني مساعدتك اليوم؟ 😊';
        } elseif (strpos($message, 'سعر') !== false) {
            return 'الأسعار محدثة تلقائياً في الموقع، هل ترغب أن أفتح لك قسم العروض؟';
        } elseif (strpos($message, 'منتج') !== false) {
            return 'هل يمكنك تحديد اسم المنتج الذي تبحث عنه؟';
        } else {
            return 'لم أفهم سؤالك تماماً، لكني هنا للمساعدة! حاول إعادة صياغة الرسالة.';
        }
    }

    private function saveMessage($session_id, $user_msg, $bot_reply) {
        try {
            $stmt = $this->db->prepare("
                INSERT INTO chat_history (session_id, user_message, bot_reply, created_at)
                VALUES (:session_id, :user_message, :bot_reply, NOW())
            ");
            $stmt->execute([
                ':session_id' => $session_id,
                ':user_message' => $user_msg,
                ':bot_reply' => $bot_reply
            ]);
        } catch (Exception $e) {
            $this->log("Failed to save chat message: " . $e->getMessage());
        }
    }
}

// استقبال الطلب
try {
    $input = json_decode(file_get_contents('php://input'), true);
    $message = $input['message'] ?? '';
    $session_id = $input['session_id'] ?? uniqid('session_');

    $chat = new ChatAI($config, $DEBUG);
    $response = $chat->processMessage($message, $session_id);

    echo json_encode($response, JSON_UNESCAPED_UNICODE);

} catch (Exception $e) {
    @file_put_contents('/tmp/chat_ai_debug.log', date('[Y-m-d H:i:s] ') . "Unhandled exception: " . $e->getMessage() . PHP_EOL, FILE_APPEND);
    echo json_encode($emergencyResponse, JSON_UNESCAPED_UNICODE);
}
?>
