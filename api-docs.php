<!DOCTYPE html>
<html lang="fa" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>مستندات API - دستیار هوش مصنوعی</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://cdn.jsdelivr.net/gh/rastikerdar/vazirmatn@v33.003/Vazirmatn-font-face.css" rel="stylesheet">
    <style>
        :root {
            --primary-color: #2563eb;
            --secondary-color: #64748b;
            --background-color: #ffffff;
            --surface-color: #f8fafc;
            --text-primary: #1e293b;
            --text-secondary: #475569;
            --border-color: #e2e8f0;
            --success-color: #10b981;
            --warning-color: #f59e0b;
            --error-color: #ef4444;
        }
        
        [data-theme="dark"] {
            --primary-color: #3b82f6;
            --secondary-color: #94a3b8;
            --background-color: #0f172a;
            --surface-color: #1e293b;
            --text-primary: #f1f5f9;
            --text-secondary: #cbd5e1;
            --border-color: #334155;
        }
        
        * { 
            margin: 0; 
            padding: 0; 
            box-sizing: border-box; 
        }
        
        body { 
            font-family: 'Vazirmatn', sans-serif; 
            background: var(--background-color); 
            color: var(--text-primary); 
            line-height: 1.6; 
            font-size: 0.875rem;
        }
        
        .container { 
            max-width: 1400px; 
            margin: 0 auto; 
            padding: 0 1rem; 
        }
        
        .header { 
            background: linear-gradient(135deg, var(--primary-color), #1d4ed8); 
            color: white; 
            padding: 1.5rem 0; 
            position: sticky;
            top: 0;
            z-index: 100;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        
        .header-content {
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        
        .header h1 { 
            font-size: 1.5rem; 
            margin-bottom: 0.25rem; 
        }
        
        .header p {
            font-size: 0.9rem;
            opacity: 0.9;
        }
        
        .theme-toggle {
            background: rgba(255,255,255,0.2);
            border: none;
            color: white;
            padding: 0.5rem 1rem;
            border-radius: 4px;
            cursor: pointer;
            font-family: inherit;
            font-size: 0.8rem;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }
        
        .theme-toggle:hover {
            background: rgba(255,255,255,0.3);
        }
        
        .main-content {
            display: grid;
            grid-template-columns: 280px 1fr;
            gap: 2rem;
            margin: 2rem 0;
        }
        
        .sidebar {
            position: sticky;
            top: 100px;
            height: fit-content;
            background: var(--surface-color);
            border-radius: 8px;
            padding: 1.5rem;
            border: 1px solid var(--border-color);
        }
        
        .sidebar h3 {
            font-size: 1rem;
            margin-bottom: 1rem;
            padding-bottom: 0.5rem;
            border-bottom: 1px solid var(--border-color);
        }
        
        .nav-links {
            list-style: none;
        }
        
        .nav-links li {
            margin-bottom: 0.5rem;
        }
        
        .nav-links a {
            display: block;
            padding: 0.5rem 0.75rem;
            color: var(--text-secondary);
            text-decoration: none;
            border-radius: 4px;
            font-size: 0.85rem;
            transition: all 0.2s;
        }
        
        .nav-links a:hover {
            background: rgba(0,0,0,0.05);
            color: var(--primary-color);
        }
        
        .nav-links a.active {
            background: var(--primary-color);
            color: white;
        }
        
        .content {
            min-width: 0;
        }
        
        .endpoint { 
            background: var(--surface-color); 
            border: 1px solid var(--border-color); 
            border-radius: 8px; 
            padding: 1.25rem; 
            margin-bottom: 1.5rem; 
            box-shadow: 0 1px 3px rgba(0,0,0,0.05);
        }
        
        .endpoint h2 {
            font-size: 1.25rem;
            margin-bottom: 1rem;
            padding-bottom: 0.5rem;
            border-bottom: 1px solid var(--border-color);
        }
        
        .endpoint h3 {
            font-size: 1.1rem;
            margin-bottom: 0.75rem;
            display: flex;
            align-items: center;
        }
        
        .endpoint h4 {
            font-size: 1rem;
            margin: 1rem 0 0.5rem;
        }
        
        .endpoint p {
            font-size: 0.85rem;
            color: var(--text-secondary);
            margin-bottom: 0.75rem;
        }
        
        .method { 
            display: inline-block; 
            padding: 0.2rem 0.6rem; 
            background: var(--primary-color); 
            color: white; 
            border-radius: 4px; 
            font-weight: bold; 
            margin-left: 0.75rem; 
            font-size: 0.75rem;
        }
        
        .method.get { background: var(--success-color); }
        .method.post { background: var(--warning-color); }
        .method.put { background: #8b5cf6; }
        .method.delete { background: var(--error-color); }
        
        .url { 
            background: var(--background-color); 
            padding: 0.75rem; 
            border-radius: 4px; 
            font-family: monospace; 
            margin: 0.75rem 0; 
            font-size: 0.8rem;
            border: 1px solid var(--border-color);
            direction: ltr;
            text-align: left;
        }
        
        .code-block { 
            background: #1e293b; 
            color: #cbd5e1; 
            padding: 1rem; 
            border-radius: 4px; 
            overflow-x: auto; 
            margin: 0.75rem 0; 
            font-size: 0.8rem;
            direction: ltr;
            text-align: left;
        }
        
        .param-table {
            width: 100%;
            border-collapse: collapse;
            margin: 1rem 0;
            font-size: 0.8rem;
        }
        
        .param-table th, .param-table td {
            padding: 0.5rem;
            text-align: right;
            border-bottom: 1px solid var(--border-color);
        }
        
        .param-table th {
            background: var(--surface-color);
            font-weight: 600;
        }
        
        .tag {
            display: inline-block;
            padding: 0.2rem 0.5rem;
            background: var(--secondary-color);
            color: white;
            border-radius: 4px;
            font-size: 0.7rem;
            margin-left: 0.5rem;
        }
        
        .tag.required {
            background: var(--error-color);
        }
        
        .tag.optional {
            background: var(--success-color);
        }
        
        .footer {
            text-align: center;
            padding: 1.5rem 0;
            margin-top: 2rem;
            border-top: 1px solid var(--border-color);
            color: var(--text-secondary);
            font-size: 0.8rem;
        }
        
        .info-box {
            background: #dbeafe;
            border: 1px solid #93c5fd;
            border-radius: 6px;
            padding: 1rem;
            margin: 1rem 0;
            font-size: 0.85rem;
        }
        
        [data-theme="dark"] .info-box {
            background: #1e3a8a;
            border-color: #3b82f6;
        }
        
        @media (max-width: 768px) {
            .main-content {
                grid-template-columns: 1fr;
            }
            
            .sidebar {
                position: static;
            }
        }
    </style>
</head>
<body>
    <header class="header">
        <div class="container">
            <div class="header-content">
                <div>
                    <h1><i class="fas fa-code"></i> مستندات API چت</h1>
                    <p>راهنمای کامل برای استفاده از API دستیار هوش مصنوعی DeepSeek</p>
                </div>
                <button class="theme-toggle" id="themeToggle">
                    <i class="fas fa-moon"></i> تغییر تم
                </button>
            </div>
        </div>
    </header>

    <div class="container">
        <div class="main-content">
            <aside class="sidebar">
                <h3>فهرست مطالب</h3>
                <ul class="nav-links">
                    <li><a href="#basic-info" class="active">اطلاعات پایه</a></li>
                    <li><a href="#send-message">ارسال پیام جدید</a></li>
                    <li><a href="#get-conversations">دریافت مکالمات</a></li>
                    <li><a href="#get-conversation">دریافت مکالمه خاص</a></li>
                    <li><a href="#delete-conversation">حذف مکالمه</a></li>
                    <li><a href="#data-structure">ساختار داده‌ها</a></li>
                    <li><a href="#code-examples">مثال‌های کد</a></li>
                </ul>
            </aside>
            
            <main class="content">
                <!-- اطلاعات پایه -->
                <div class="endpoint" id="basic-info">
                    <h2>اطلاعات پایه</h2>
                    <p><strong>Base URL:</strong> https://yourdomain.com/api.php</p>
                    <p><strong>فرمت داده:</strong> JSON</p>
                    <p><strong>نرخ درخواست:</strong> محدودیتی اعمال نشده</p>
                    <p><strong>کدگذاری:</strong> UTF-8</p>
                    
                    <div class="info-box">
                        <i class="fas fa-info-circle"></i> 
                        <strong>توجه:</strong> این API از مدل DeepSeek-V3.2 استفاده می‌کند و قابلیت مدیریت مکالمات با تاریخچه 20 پیام آخر را دارد.
                    </div>
                </div>

                <!-- ارسال پیام جدید -->
                <div class="endpoint" id="send-message">
                    <h3>ارسال پیام جدید <span class="method post">POST</span></h3>
                    <div class="url">POST /api.php</div>
                    <p>ارسال پیام جدید به دستیار هوش مصنوعی و دریافت پاسخ</p>
                    
                    <h4>پارامترهای درخواست (Form Data):</h4>
                    <table class="param-table">
                        <thead>
                            <tr>
                                <th>پارامتر</th>
                                <th>نوع</th>
                                <th>توضیحات</th>
                                <th>الزامی</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td>message</td>
                                <td>رشته</td>
                                <td>پیام کاربر (حداکثر 4000 کاراکتر)</td>
                                <td><span class="tag required">الزامی</span></td>
                            </tr>
                            <tr>
                                <td>conversation_id</td>
                                <td>رشته</td>
                                <td>شناسه مکالمه موجود (برای ادامه مکالمه)</td>
                                <td><span class="tag optional">اختیاری</span></td>
                            </tr>
                            <tr>
                                <td>new_conversation</td>
                                <td>boolean</td>
                                <td>اگر true باشد، مکالمه جدید ایجاد می‌شود</td>
                                <td><span class="tag optional">اختیاری</span></td>
                            </tr>
                        </tbody>
                    </table>
                    
                    <h4>پاسخ موفق:</h4>
                    <div class="code-block">
{
  "success": true,
  "response": "پاسخ دستیار هوش مصنوعی",
  "conversation_id": "conv_20231201_120000_abc123",
  "conversation_title": "عنوان مکالمه",
  "timestamp": 1701427300,
  "timestamp_formatted": "12:01"
}
                    </div>

                    <h4>پاسخ خطا:</h4>
                    <div class="code-block">
{
  "success": false,
  "error": "پیام نمی‌تواند خالی باشد",
  "timestamp": 1701427300,
  "timestamp_formatted": "12:01"
}
                    </div>
                </div>

                <!-- دریافت لیست مکالمات -->
                <div class="endpoint" id="get-conversations">
                    <h3>دریافت لیست مکالمات <span class="method get">GET</span></h3>
                    <div class="url">GET /api.php</div>
                    <p>دریافت لیست تمام مکالمات ذخیره شده</p>
                    
                    <h4>پاسخ:</h4>
                    <div class="code-block">
{
  "success": true,
  "conversations": [
    {
      "id": "conv_20231201_120000_abc123",
      "title": "سلام چطوری",
      "created_at": 1701427200,
      "created_at_formatted": "12:00",
      "last_activity": 1701427260,
      "last_activity_formatted": "12:01",
      "message_count": 5
    }
  ]
}
                    </div>
                </div>

                <!-- دریافت مکالمه خاص -->
                <div class="endpoint" id="get-conversation">
                    <h3>دریافت مکالمه خاص <span class="method get">GET</span></h3>
                    <div class="url">GET /api.php?conversation_id={conversation_id}</div>
                    <p>دریافت اطلاعات کامل یک مکالمه خاص</p>
                    
                    <h4>پارامترهای کوئری:</h4>
                    <table class="param-table">
                        <thead>
                            <tr>
                                <th>پارامتر</th>
                                <th>نوع</th>
                                <th>توضیحات</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td>conversation_id</td>
                                <td>رشته</td>
                                <td>شناسه یکتای مکالمه</td>
                            </tr>
                        </tbody>
                    </table>
                    
                    <h4>پاسخ:</h4>
                    <div class="code-block">
{
  "success": true,
  "conversation": {
    "title": "سلام چطوری",
    "created_at": 1701427200,
    "created_at_formatted": "12:00",
    "last_activity": 1701427260,
    "last_activity_formatted": "12:01",
    "messages": [
      {
        "role": "user",
        "content": "سلام چطوری",
        "timestamp": 1701427200,
        "timestamp_formatted": "12:00"
      },
      {
        "role": "assistant",
        "content": "سلام! من خوبم، ممنون. چطور می‌تونم کمکتون کنم؟",
        "timestamp": 1701427210,
        "timestamp_formatted": "12:00"
      }
    ]
  }
}
                    </div>
                </div>

                <!-- حذف مکالمه -->
                <div class="endpoint" id="delete-conversation">
                    <h3>حذف مکالمه <span class="method delete">DELETE</span></h3>
                    <div class="url">DELETE /api.php?conversation_id={conversation_id}</div>
                    <p>حذف کامل یک مکالمه از سیستم</p>
                    
                    <h4>پارامترهای کوئری:</h4>
                    <table class="param-table">
                        <thead>
                            <tr>
                                <th>پارامتر</th>
                                <th>نوع</th>
                                <th>توضیحات</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td>conversation_id</td>
                                <td>رشته</td>
                                <td>شناسه یکتای مکالمه</td>
                            </tr>
                        </tbody>
                    </table>
                    
                    <h4>پاسخ موفق:</h4>
                    <div class="code-block">
{
  "success": true,
  "message": "مکالمه حذف شد"
}
                    </div>

                    <h4>پاسخ خطا:</h4>
                    <div class="code-block">
{
  "success": false,
  "message": "خطا در حذف مکالمه"
}
                    </div>
                </div>

                <!-- ساختار داده‌ها -->
                <div class="endpoint" id="data-structure">
                    <h2>ساختار داده‌ها</h2>
                    
                    <h3>ساختار مکالمه (Conversation):</h3>
                    <div class="code-block">
{
  "title": "string - عنوان مکالمه",
  "created_at": "number - timestamp ایجاد",
  "created_at_formatted": "string - زمان فرمت شده (مثلا 12:00)",
  "last_activity": "number - timestamp آخرین فعالیت",
  "last_activity_formatted": "string - زمان آخرین فعالیت فرمت شده",
  "messages": "array - لیست پیام‌ها"
}
                    </div>

                    <h3>ساختار پیام (Message):</h3>
                    <div class="code-block">
{
  "role": "string - نقش (user/assistant)",
  "content": "string - محتوای پیام",
  "timestamp": "number - timestamp ارسال",
  "timestamp_formatted": "string - زمان فرمت شده"
}
                    </div>

                    <div class="info-box">
                        <i class="fas fa-database"></i> 
                        <strong>ذخیره‌سازی:</strong> داده‌ها در فایل <code>all_conversations.json</code> ذخیره می‌شوند. مکالمات قدیمی‌تر از 30 روز به‌طور خودکار پاکسازی می‌شوند.
                    </div>
                </div>

                <!-- مثال‌های کد -->
                <div class="endpoint" id="code-examples">
                    <h3>مثال‌های کد</h3>
                    
                    <h4>JavaScript (Fetch):</h4>
                    <div class="code-block">
// ارسال پیام جدید
const formData = new FormData();
formData.append('message', 'سلام، چطوری؟');
formData.append('new_conversation', 'true');

fetch('https://yourdomain.com/api.php', {
  method: 'POST',
  body: formData
})
  .then(response => response.json())
  .then(data => {
    if (data.success) {
      console.log('پاسخ:', data.response);
      console.log('شناسه مکالمه:', data.conversation_id);
    } else {
      console.error('خطا:', data.error);
    }
  });

// دریافت لیست مکالمات
fetch('https://yourdomain.com/api.php')
  .then(response => response.json())
  .then(data => {
    if (data.success) {
      console.log('مکالمات:', data.conversations);
    }
  });
                    </div>

                    <h4>Python (Requests):</h4>
                    <div class="code-block">
import requests

# ارسال پیام جدید
data = {
    'message': 'سلام، چطوری؟',
    'new_conversation': True
}

response = requests.post('https://yourdomain.com/api.php', data=data)
result = response.json()

if result['success']:
    print('پاسخ:', result['response'])
    print('شناسه مکالمه:', result['conversation_id'])
else:
    print('خطا:', result['error'])

# دریافت لیست مکالمات
response = requests.get('https://yourdomain.com/api.php')
result = response.json()

if result['success']:
    for conversation in result['conversations']:
        print(f"{conversation['title']} - {conversation['last_activity_formatted']}")
                    </div>

                    <h4>PHP (cURL):</h4>
                    <div class="code-block">
// ارسال پیام جدید
$data = [
    'message' => 'سلام، چطوری؟',
    'new_conversation' => true
];

$ch = curl_init();
curl_setopt($ch, CURLOPT_URL, 'https://yourdomain.com/api.php');
curl_setopt($ch, CURLOPT_POST, true);
curl_setopt($ch, CURLOPT_POSTFIELDS, $data);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
$response = curl_exec($ch);
curl_close($ch);

$result = json_decode($response, true);

if ($result['success']) {
    echo "پاسخ: " . $result['response'];
    echo "شناسه مکالمه: " . $result['conversation_id'];
} else {
    echo "خطا: " . $result['error'];
}

// دریافت لیست مکالمات
$ch = curl_init();
curl_setopt($ch, CURLOPT_URL, 'https://yourdomain.com/api.php');
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
$response = curl_exec($ch);
curl_close($ch);

$result = json_decode($response, true);

if ($result['success']) {
    foreach ($result['conversations'] as $conversation) {
        echo $conversation['title'] . " - " . $conversation['last_activity_formatted'] . "\n";
    }
}
                    </div>
                </div>
            </main>
        </div>
        
        <footer class="footer">
            <p>مستندات API دستیار هوش مصنوعی DeepSeek - نسخه 1.0.0</p>
            <p>© 2025 - تمامی حقوق محفوظ است</p>
        </footer>
    </div>

    <script>
        // تغییر تم
        const themeToggle = document.getElementById('themeToggle');
        const prefersDarkScheme = window.matchMedia('(prefers-color-scheme: dark)');
        
        // بررسی وضعیت اولیه تم
        if (localStorage.getItem('theme') === 'dark' || 
            (!localStorage.getItem('theme') && prefersDarkScheme.matches)) {
            document.documentElement.setAttribute('data-theme', 'dark');
            themeToggle.innerHTML = '<i class="fas fa-sun"></i> تغییر تم';
        }
        
        themeToggle.addEventListener('click', function() {
            const currentTheme = document.documentElement.getAttribute('data-theme');
            
            if (currentTheme === 'dark') {
                document.documentElement.removeAttribute('data-theme');
                localStorage.setItem('theme', 'light');
                themeToggle.innerHTML = '<i class="fas fa-moon"></i> تغییر تم';
            } else {
                document.documentElement.setAttribute('data-theme', 'dark');
                localStorage.setItem('theme', 'dark');
                themeToggle.innerHTML = '<i class="fas fa-sun"></i> تغییر تم';
            }
        });
        
        // پیمایش منو
        const navLinks = document.querySelectorAll('.nav-links a');
        
        navLinks.forEach(link => {
            link.addEventListener('click', function(e) {
                e.preventDefault();
                
                // حذف کلاس active از همه لینک‌ها
                navLinks.forEach(l => l.classList.remove('active'));
                
                // اضافه کردن کلاس active به لینک کلیک شده
                this.classList.add('active');
                
                // پیمایش به بخش مورد نظر
                const targetId = this.getAttribute('href');
                const targetElement = document.querySelector(targetId);
                
                if (targetElement) {
                    window.scrollTo({
                        top: targetElement.offsetTop - 100,
                        behavior: 'smooth'
                    });
                }
            });
        });
        
        // برجسته‌سازی لینک فعال هنگام اسکرول
        window.addEventListener('scroll', function() {
            const sections = document.querySelectorAll('.endpoint');
            let currentSection = '';
            
            sections.forEach(section => {
                const sectionTop = section.offsetTop - 150;
                const sectionHeight = section.clientHeight;
                
                if (pageYOffset >= sectionTop && pageYOffset < sectionTop + sectionHeight) {
                    currentSection = section.getAttribute('id');
                }
            });
            
            navLinks.forEach(link => {
                link.classList.remove('active');
                if (link.getAttribute('href') === `#${currentSection}`) {
                    link.classList.add('active');
                }
            });
        });
    </script>
</body>
</html>