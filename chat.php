<?php
header('Content-Type: application/json; charset=utf-8');

// تنظیمات CORS
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST, GET, OPTIONS, DELETE');
header('Access-Control-Allow-Headers: Content-Type, Authorization, X-Requested-With');

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit();
}

// تنظیمات امنیتی
header('X-Content-Type-Options: nosniff');
header('X-Frame-Options: DENY');

// توکن API
$API_TOKEN = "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";

// مسیر فایل JSON اصلی
$MAIN_JSON_FILE = 'all_conversations.json';

// مدیریت درخواست‌ها
switch ($_SERVER['REQUEST_METHOD']) {
    case 'POST':
        handlePostRequest();
        break;
    case 'GET':
        handleGetRequest();
        break;
    case 'DELETE':
        handleDeleteRequest();
        break;
    default:
        sendErrorResponse('متد درخواست معتبر نیست', 405);
}

function handlePostRequest() {
    global $API_TOKEN, $MAIN_JSON_FILE;
    
    $userMessage = trim($_POST['message'] ?? '');
    $conversationId = trim($_POST['conversation_id'] ?? '');
    $newConversation = isset($_POST['new_conversation']) ? (bool)$_POST['new_conversation'] : false;
    
    // اعتبارسنجی
    if (empty($userMessage)) {
        sendErrorResponse('پیام نمی‌تواند خالی باشد', 400);
    }
    
    if (strlen($userMessage) > 4000) {
        sendErrorResponse('پیام بسیار طولانی است', 400);
    }
    
    try {
        // بارگذاری تمام مکالمات
        $allConversations = loadAllConversations();
        
        // مدیریت مکالمه
        if ($newConversation || empty($conversationId) || !isset($allConversations[$conversationId])) {
            $conversationId = generateConversationId();
            $conversationTitle = generateConversationTitle($userMessage);
            
            // ایجاد مکالمه جدید
            $allConversations[$conversationId] = [
                'title' => $conversationTitle,
                'created_at' => time(),
                'last_activity' => time(),
                'messages' => []
            ];
        } else {
            $conversationTitle = $allConversations[$conversationId]['title'];
        }
        
        // اضافه کردن پیام کاربر
        $allConversations[$conversationId]['messages'][] = [
            'role' => 'user',
            'content' => $userMessage,
            'timestamp' => time()
        ];
        
        // محدود کردن تاریخچه هر مکالمه
        if (count($allConversations[$conversationId]['messages']) > 20) {
            $allConversations[$conversationId]['messages'] = array_slice($allConversations[$conversationId]['messages'], -20);
        }
        
        // دریافت پاسخ از AI
        $conversationHistory = $allConversations[$conversationId]['messages'];
        array_unshift($conversationHistory, [
            'role' => 'system',
            'content' => 'شما یک دستیار هوش مصنوعی مفید و دوستانه هستید.',
            'timestamp' => time()
        ]);
        
        $aiResponse = askDeepSeek($conversationHistory, $API_TOKEN);
        
        // اضافه کردن پاسخ AI
        $allConversations[$conversationId]['messages'][] = [
            'role' => 'assistant',
            'content' => $aiResponse,
            'timestamp' => time()
        ];
        
        // به‌روزرسانی تاریخ آخرین فعالیت
        $allConversations[$conversationId]['last_activity'] = time();
        
        // ذخیره تمام مکالمات
        saveAllConversations($allConversations);
        
        sendSuccessResponse($aiResponse, $conversationId, $conversationTitle);
        
    } catch (Exception $e) {
        sendErrorResponse($e->getMessage(), 500);
    }
}

function handleGetRequest() {
    global $MAIN_JSON_FILE;
    
    if (isset($_GET['conversation_id'])) {
        // دریافت مکالمه خاص
        $conversationId = $_GET['conversation_id'];
        $allConversations = loadAllConversations();
        
        if (isset($allConversations[$conversationId])) {
            echo json_encode([
                'success' => true,
                'conversation' => $allConversations[$conversationId]
            ], JSON_UNESCAPED_UNICODE);
        } else {
            sendErrorResponse('مکالمه یافت نشد', 404);
        }
    } else {
        // دریافت لیست مکالمات
        $allConversations = loadAllConversations();
        $conversationsList = [];
        
        foreach ($allConversations as $id => $conversation) {
            $conversationsList[] = [
                'id' => $id,
                'title' => $conversation['title'],
                'created_at' => $conversation['created_at'],
                'last_activity' => $conversation['last_activity'],
                'message_count' => count($conversation['messages'])
            ];
        }
        
        // مرتب‌سازی بر اساس آخرین فعالیت
        usort($conversationsList, function($a, $b) {
            return $b['last_activity'] - $a['last_activity'];
        });
        
        echo json_encode([
            'success' => true,
            'conversations' => $conversationsList
        ], JSON_UNESCAPED_UNICODE);
    }
}

function handleDeleteRequest() {
    global $MAIN_JSON_FILE;
    
    if (isset($_GET['conversation_id'])) {
        $conversationId = $_GET['conversation_id'];
        $allConversations = loadAllConversations();
        
        if (isset($allConversations[$conversationId])) {
            unset($allConversations[$conversationId]);
            $result = saveAllConversations($allConversations);
            
            echo json_encode([
                'success' => $result,
                'message' => $result ? 'مکالمه حذف شد' : 'خطا در حذف مکالمه'
            ], JSON_UNESCAPED_UNICODE);
        } else {
            sendErrorResponse('مکالمه یافت نشد', 404);
        }
    } else {
        sendErrorResponse('شناسه مکالمه الزامی است', 400);
    }
}

function askDeepSeek($messages, $apiToken) {
    $url = "https://router.huggingface.co/v1/chat/completions";
    
    // آماده‌سازی پیام‌ها برای API
    $apiMessages = [];
    foreach ($messages as $message) {
        $apiMessages[] = [
            'role' => $message['role'],
            'content' => $message['content']
        ];
    }
    
    $data = [
        "model" => "deepseek-ai/DeepSeek-V3.2-Exp:novita",
        "messages" => $apiMessages,
        "max_tokens" => 8192,
        "temperature" => 0.7,
        "top_p" => 0.9,
        "stream" => false
    ];
    
    $ch = curl_init();
    
    curl_setopt_array($ch, [
        CURLOPT_URL => $url,
        CURLOPT_POST => true,
        CURLOPT_POSTFIELDS => json_encode($data),
        CURLOPT_HTTPHEADER => [
            "Authorization: Bearer " . $apiToken,
            "Content-Type: application/json"
        ],
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_TIMEOUT => 120,
        CURLOPT_CONNECTTIMEOUT => 30,
        CURLOPT_SSL_VERIFYPEER => true
    ]);
    
    $response = curl_exec($ch);
    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    $curlError = curl_error($ch);
    
    curl_close($ch);
    
    if ($curlError) {
        throw new Exception("خطا در ارتباط با API: " . $curlError);
    }
    
    if ($httpCode !== 200) {
        throw new Exception("خطای API با کد: " . $httpCode);
    }
    
    $responseData = json_decode($response, true);
    
    if (!isset($responseData['choices'][0]['message']['content'])) {
        throw new Exception("ساختار پاسخ API نامعتبر است");
    }
    
    return $responseData['choices'][0]['message']['content'];
}

function generateConversationId() {
    return 'conv_' . date('Ymd_His') . '_' . bin2hex(random_bytes(4));
}

function generateConversationTitle($firstMessage) {
    // ایجاد عنوان از اولین پیام کاربر
    $title = mb_substr(trim($firstMessage), 0, 50);
    if (mb_strlen($firstMessage) > 50) {
        $title .= '...';
    }
    return $title;
}

function loadAllConversations() {
    global $MAIN_JSON_FILE;
    
    if (file_exists($MAIN_JSON_FILE)) {
        $data = file_get_contents($MAIN_JSON_FILE);
        $conversations = json_decode($data, true);
        
        if (is_array($conversations)) {
            return $conversations;
        }
    }
    
    return [];
}

function saveAllConversations($conversations) {
    global $MAIN_JSON_FILE;
    
    // پاکسازی مکالمات قدیمی قبل از ذخیره‌سازی
    $conversations = cleanupOldConversations($conversations);
    
    return file_put_contents($MAIN_JSON_FILE, json_encode($conversations, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE)) !== false;
}

function sendSuccessResponse($response, $conversationId, $conversationTitle) {
    echo json_encode([
        'success' => true,
        'response' => $response,
        'conversation_id' => $conversationId,
        'conversation_title' => $conversationTitle,
        'timestamp' => time()
    ], JSON_UNESCAPED_UNICODE);
    exit;
}

function sendErrorResponse($message, $code = 500) {
    http_response_code($code);
    echo json_encode([
        'success' => false,
        'error' => $message,
        'timestamp' => time()
    ], JSON_UNESCAPED_UNICODE);
    exit;
}

// پاکسازی مکالمات قدیمی
function cleanupOldConversations($conversations, $maxAgeDays = 30) {
    $cutoffTime = time() - ($maxAgeDays * 24 * 60 * 60);
    $cleanedConversations = [];
    
    foreach ($conversations as $id => $conversation) {
        if ($conversation['last_activity'] >= $cutoffTime) {
            $cleanedConversations[$id] = $conversation;
        }
    }
    
    return $cleanedConversations;
}

// پاکسازی خودکار (هر 20 درخواست)
if (rand(1, 20) === 1) {
    $allConversations = loadAllConversations();
    $cleanedConversations = cleanupOldConversations($allConversations, 30);
    if (count($allConversations) !== count($cleanedConversations)) {
        saveAllConversations($cleanedConversations);
    }
}
?>