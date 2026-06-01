<?php
// api.php

header('Content-Type: application/json; charset=utf-8');

// تنظیمات CORS برای اجازه دسترسی از دامنه‌های دیگر
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type, Authorization, X-Requested-With');

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit();
}

// تنظیمات امنیتی
header('X-Content-Type-Options: nosniff');
header('X-Frame-Options: DENY');

// کلید API برای امنیت (اختیاری)
$API_KEYS = [
    'your-secret-key-1',
    'your-secret-key-2'
];

// مسیر فایل JSON اصلی
$MAIN_JSON_FILE = 'all_conversations.json';

// تابع فرمت‌دهی زمان بدون فاصله
function formatTimestamp($timestamp) {
    return date('H:i', $timestamp);
}

// بررسی احراز هویت
function authenticate() {
    global $API_KEYS;
    
    // اگر API Keys تنظیم شده‌اند، احراز هویت را بررسی کن
    if (!empty($API_KEYS[0]) && $API_KEYS[0] !== 'your-secret-key-1') {
        $auth_header = $_SERVER['HTTP_AUTHORIZATION'] ?? '';
        $api_key = str_replace('Bearer ', '', $auth_header);
        
        if (empty($api_key) || !in_array($api_key, $API_KEYS)) {
            sendResponse(['error' => 'دسترسی غیر مجاز'], 401);
        }
    }
}

// تابع اصلی برای مدیریت API
function handleApiRequest() {
    $method = $_SERVER['REQUEST_METHOD'];
    $path = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
    $path = str_replace('/api.php', '', $path);
    
    // احراز هویت
    authenticate();
    
    switch ($method) {
        case 'GET':
            handleGetRequest($path);
            break;
        case 'POST':
            handlePostRequest($path);
            break;
        case 'PUT':
            handlePutRequest($path);
            break;
        case 'DELETE':
            handleDeleteRequest($path);
            break;
        default:
            sendResponse(['error' => 'متد غیر مجاز'], 405);
    }
}

// مدیریت درخواست‌های GET
function handleGetRequest($path) {
    global $MAIN_JSON_FILE;
    
    $conversations = loadAllConversations();
    
    // اگر مسیر خالی است، همه مکالمات را برگردان
    if ($path === '' || $path === '/') {
        // اضافه کردن فرمت زمانی به تمام مکالمات
        $formattedConversations = [];
        foreach ($conversations as $id => $conversation) {
            $formattedConversations[$id] = formatConversationTimestamps($conversation);
        }
        
        sendResponse([
            'success' => true,
            'data' => $formattedConversations,
            'count' => count($conversations),
            'timestamp' => time(),
            'timestamp_formatted' => formatTimestamp(time())
        ]);
        return;
    }
    
    // استخراج conversation_id از مسیر
    $parts = explode('/', trim($path, '/'));
    if (count($parts) === 1) {
        $conversationId = $parts[0];
        
        if (isset($conversations[$conversationId])) {
            sendResponse([
                'success' => true,
                'data' => formatConversationTimestamps($conversations[$conversationId])
            ]);
        } else {
            sendResponse(['error' => 'مکالمه یافت نشد'], 404);
        }
        return;
    }
    
    sendResponse(['error' => 'مسیر نامعتبر'], 400);
}

// مدیریت درخواست‌های POST (ایجاد مکالمه جدید)
function handlePostRequest($path) {
    global $MAIN_JSON_FILE;
    
    $input = getJsonInput();
    
    if (!isset($input['title']) || !isset($input['message'])) {
        sendResponse(['error' => 'عنوان و پیام الزامی هستند'], 400);
    }
    
    $conversations = loadAllConversations();
    $conversationId = generateConversationId();
    $currentTime = time();
    
    $newConversation = [
        'title' => $input['title'],
        'created_at' => $currentTime,
        'created_at_formatted' => formatTimestamp($currentTime),
        'last_activity' => $currentTime,
        'last_activity_formatted' => formatTimestamp($currentTime),
        'messages' => [
            [
                'role' => 'user',
                'content' => $input['message'],
                'timestamp' => $currentTime,
                'timestamp_formatted' => formatTimestamp($currentTime)
            ]
        ]
    ];
    
    // اگر پاسخ AI هم ارسال شده باشد
    if (isset($input['ai_response'])) {
        $aiResponseTime = time();
        $newConversation['messages'][] = [
            'role' => 'assistant',
            'content' => $input['ai_response'],
            'timestamp' => $aiResponseTime,
            'timestamp_formatted' => formatTimestamp($aiResponseTime)
        ];
    }
    
    $conversations[$conversationId] = $newConversation;
    
    if (saveAllConversations($conversations)) {
        sendResponse([
            'success' => true,
            'conversation_id' => $conversationId,
            'data' => $newConversation
        ], 201);
    } else {
        sendResponse(['error' => 'خطا در ذخیره‌سازی'], 500);
    }
}

// مدیریت درخواست‌های PUT (آپدیت مکالمه)
function handlePutRequest($path) {
    global $MAIN_JSON_FILE;
    
    $parts = explode('/', trim($path, '/'));
    if (count($parts) !== 1) {
        sendResponse(['error' => 'مسیر نامعتبر'], 400);
    }
    
    $conversationId = $parts[0];
    $input = getJsonInput();
    $conversations = loadAllConversations();
    
    if (!isset($conversations[$conversationId])) {
        sendResponse(['error' => 'مکالمه یافت نشد'], 404);
    }
    
    // آپدیت فیلدها
    if (isset($input['title'])) {
        $conversations[$conversationId]['title'] = $input['title'];
    }
    
    if (isset($input['messages']) && is_array($input['messages'])) {
        // اضافه کردن فرمت زمانی به پیام‌های جدید
        foreach ($input['messages'] as &$message) {
            if (isset($message['timestamp']) && !isset($message['timestamp_formatted'])) {
                $message['timestamp_formatted'] = formatTimestamp($message['timestamp']);
            }
        }
        $conversations[$conversationId]['messages'] = $input['messages'];
    }
    
    // همیشه last_activity را آپدیت کن
    $currentTime = time();
    $conversations[$conversationId]['last_activity'] = $currentTime;
    $conversations[$conversationId]['last_activity_formatted'] = formatTimestamp($currentTime);
    
    if (saveAllConversations($conversations)) {
        sendResponse([
            'success' => true,
            'data' => formatConversationTimestamps($conversations[$conversationId])
        ]);
    } else {
        sendResponse(['error' => 'خطا در به‌روزرسانی'], 500);
    }
}

// مدیریت درخواست‌های DELETE
function handleDeleteRequest($path) {
    global $MAIN_JSON_FILE;
    
    $parts = explode('/', trim($path, '/'));
    if (count($parts) !== 1) {
        sendResponse(['error' => 'مسیر نامعتبر'], 400);
    }
    
    $conversationId = $parts[0];
    $conversations = loadAllConversations();
    
    if (!isset($conversations[$conversationId])) {
        sendResponse(['error' => 'مکالمه یافت نشد'], 404);
    }
    
    unset($conversations[$conversationId]);
    
    if (saveAllConversations($conversations)) {
        sendResponse([
            'success' => true,
            'message' => 'مکالمه با موفقیت حذف شد',
            'timestamp' => time(),
            'timestamp_formatted' => formatTimestamp(time())
        ]);
    } else {
        sendResponse(['error' => 'خطا در حذف'], 500);
    }
}

// توابع کمکی
function loadAllConversations() {
    global $MAIN_JSON_FILE;
    
    if (file_exists($MAIN_JSON_FILE)) {
        $data = file_get_contents($MAIN_JSON_FILE);
        $conversations = json_decode($data, true);
        
        if (is_array($conversations)) {
            // اضافه کردن فرمت زمانی به مکالمات قدیمی (برای سازگاری)
            foreach ($conversations as &$conversation) {
                $conversation = formatConversationTimestamps($conversation);
            }
            return $conversations;
        }
    }
    
    return [];
}

function formatConversationTimestamps($conversation) {
    if (!isset($conversation['created_at_formatted']) && isset($conversation['created_at'])) {
        $conversation['created_at_formatted'] = formatTimestamp($conversation['created_at']);
    }
    
    if (!isset($conversation['last_activity_formatted']) && isset($conversation['last_activity'])) {
        $conversation['last_activity_formatted'] = formatTimestamp($conversation['last_activity']);
    }
    
    if (isset($conversation['messages']) && is_array($conversation['messages'])) {
        foreach ($conversation['messages'] as &$message) {
            if (!isset($message['timestamp_formatted']) && isset($message['timestamp'])) {
                $message['timestamp_formatted'] = formatTimestamp($message['timestamp']);
            }
        }
    }
    
    return $conversation;
}

function saveAllConversations($conversations) {
    global $MAIN_JSON_FILE;
    return file_put_contents($MAIN_JSON_FILE, json_encode($conversations, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE)) !== false;
}

function generateConversationId() {
    return 'conv_' . date('Ymd_His') . '_' . bin2hex(random_bytes(4));
}

function getJsonInput() {
    $input = file_get_contents('php://input');
    return json_decode($input, true) ?: [];
}

function sendResponse($data, $statusCode = 200) {
    http_response_code($statusCode);
    echo json_encode($data, JSON_UNESCAPED_UNICODE);
    exit;
}

// اجرای API
try {
    handleApiRequest();
} catch (Exception $e) {
    sendResponse(['error' => 'خطای سرور: ' . $e->getMessage()], 500);
}
?>