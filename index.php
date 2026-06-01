<!DOCTYPE html>
<html lang="fa" dir="rtl">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>دستیار هوش مصنوعی | AI Assistant</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="style.css">

    <!-- اضافه کردن Favicon -->
    <link rel="icon" type="image/x-icon" href="data:image/svg+xml,<svg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 100 100'><text y='.9em' font-size='90'>🤖</text></svg>">

    <!-- متا تگ‌های SEO -->
    <meta name="description" content="دستیار هوش مصنوعی مبتنی بر DeepSeek-V3.2 - کمک در کدنویسی، ترجمه، و پاسخ به سوالات">
    <meta name="keywords" content="هوش مصنوعی, چت بات, DeepSeek, دستیار مجازی">
    <meta name="author" content="AI Assistant">

</head>

<body>

    <div class="app-container">
        <!-- نوار کناری -->
        <div class="sidebar">
            <div class="sidebar-header">
                <div class="logo">
                    <i class="fas fa-robot"></i>
                    <span>دستیار هوش مصنوعی</span>
                </div>
                <button class="new-chat-btn" id="newChatBtn">
                    <i class="fas fa-plus"></i>
                    چت جدید
                </button>
            </div>

            <div class="chat-history" id="chatHistory">
                <div class="history-title">تاریخچه چت‌ها</div>
                <div class="history-list" id="historyList">
                    <!-- لیست چت‌های قبلی -->
                    <div class="empty-history">
                        <i class="fas fa-comment-dots"></i>
                        <p>هنوز هیچ مکالمه‌ای ندارید</p>
                    </div>
                </div>
            </div>

            <div class="sidebar-footer">
                <a href="api-docs.php" class="history-link">
                    <i class="fas fa-history"></i>
                    مستندات API
                </a>
                <div class="user-info">
                    <i class="fas fa-user"></i>
                    <span>کاربر</span>
                </div>
            </div>
        </div>

        <!-- بخش اصلی چت -->
        <div class="main-content">
            <div class="chat-header">
                <div class="header-left">
                    <button class="menu-toggle" id="menuToggle">
                        <i class="fas fa-bars"></i>
                    </button>
                    <h1 id="currentChatTitle">دستیار هوش مصنوعی</h1>
                </div>
                <div class="header-right">
                    <div class="status">
                        <span class="status-indicator"></span>
                        
                    </div>
                    <div class="model-info">
                        <i class="fas fa-microchip"></i>
                        <span>DeepSeek-V3.2</span>
                    </div>
                    <button class="settings-btn" id="settingsBtn">
                        <i class="fas fa-cog"></i>
                    </button>
                </div>
            </div>

            <div class="chat-container">
                <div class="chat-messages" id="chatMessages">
                    <!-- پیام‌ها در اینجا نمایش داده می‌شوند -->
                    <div class="welcome-message">
                        <div class="welcome-icon">
                            <i class="fas fa-robot"></i>
                        </div>
                        <h2>سلام! من دستیار هوش مصنوعی شما هستم</h2>
                        <p>چگونه می‌توانم به شما کمک کنم؟</p>
                        <div class="suggestions">
                            <div class="suggestion" data-prompt="ایده‌هایی برای بهبود وبسایت">
                                <i class="fas fa-lightbulb"></i>
                                <span>ایده‌هایی برای بهبود وبسایت</span>
                            </div>
                            <div class="suggestion" data-prompt="کمک در نوشتن کد">
                                <i class="fas fa-code"></i>
                                <span>کمک در نوشتن کد</span>
                            </div>
                            <div class="suggestion" data-prompt="توضیح یک مفهوم فنی">
                                <i class="fas fa-book"></i>
                                <span>توضیح یک مفهوم فنی</span>
                            </div>
                            <div class="suggestion" data-prompt="ترجمه متن به انگلیسی">
                                <i class="fas fa-language"></i>
                                <span>ترجمه متن به انگلیسی</span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- نشانگر تایپ -->
                <div class="typing-indicator" id="typingIndicator" style="display: none;">
                    <div class="typing-dots">
                        <span></span>
                        <span></span>
                        <span></span>
                    </div>
                    <span>در حال تایپ...</span>
                </div>

                <div class="chat-input-container">
                    <form id="chatForm" class="chat-form">
                        <div class="input-wrapper">
                            <div class="input-actions">
                                <button type="button" class="action-btn" title="پیوست فایل" id="attachFileBtn">
                                    <i class="fas fa-paperclip"></i>
                                </button>
                                <button type="button" class="action-btn" title="پاک کردن چت" id="clearChatBtn">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </div>
                            <input type="text" id="userInput" placeholder="پیام خود را اینجا تایپ کنید..." autocomplete="off" maxlength="4000">
                            <button type="submit" id="sendButton" class="send-btn">
                                <i class="fas fa-paper-plane"></i>
                            </button>
                        </div>
                        <div class="input-footer">
                            <span class="hint">
                                <i class="fas fa-info-circle"></i>
                                برای **بولد کردن** از دو ستاره استفاده کنید: **متن**
                            </span>
                            <span class="char-count" id="charCount">0/4000</span>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- مدال تنظیمات -->
    <div class="modal" id="settingsModal">
        <div class="modal-content">
            <div class="modal-header">
                <h3>تنظیمات</h3>
                <button class="close-btn" id="closeSettings">
                    <i class="fas fa-times"></i>
                </button>
            </div>
            <div class="modal-body">
                <div class="setting-item">
                    <label for="themeSelect">تم رنگی</label>
                    <select id="themeSelect">
                        <option value="light">روشن</option>
                        <option value="dark">تیره</option>
                        <option value="auto">خودکار</option>
                    </select>
                </div>
                <div class="setting-item">
                    <label for="fontSize">اندازه فونت</label>
                    <select id="fontSize">
                        <option value="small">کوچک</option>
                        <option value="medium" selected>متوسط</option>
                        <option value="large">بزرگ</option>
                    </select>
                </div>
                <div class="setting-item">
                    <label for="apiModel">مدل AI</label>
                    <select id="apiModel">
                        <option value="deepseek-ai/DeepSeek-V3.2-Exp:novita" selected>DeepSeek-V3.2</option>
                        <option value="other-model">مدل دیگر</option>
                    </select>
                </div>

                <!-- بخش اطلاعات توسعه دهنده -->
                <div class="developer-info">
                    <div class="info-divider"></div>
                    <div class="developer-content">
                        <div class="developer-header">
                            <i class="fas fa-users"></i>
                            <span>تیم توسعه‌دهندگان</span>
                        </div>
                        <div class="developers-list">
                            <!-- توسعه دهنده 1 -->
                            <div class="developer-card">
                                <div class="developer-avatar">
                                    <i class="fas fa-user"></i>
                                </div>
                                <div class="developer-details">
                                    <div class="developer-name">MohammadHoseiin Mirzaii</div>
                                    <a href="https://t.me/Hoseiin_28" class="developer-telegram" target="_blank">
                                        <i class="fab fa-telegram"></i>
                                        @Hoseiin_28
                                    </a>
                                </div>
                            </div>
                            <!-- توسعه دهنده 2 -->
                            <div class="developer-card">
                                <div class="developer-avatar">
                                    <i class="fas fa-user"></i>
                                </div>
                                <div class="developer-details">
                                    <div class="developer-name">Mohammad Omidi Zadeh</div>
                                    <a href="https://t.me/inovmidi" class="developer-telegram" target="_blank">
                                        <i class="fab fa-telegram"></i>
                                        @inovmidi
                                    </a>
                                </div>
                            </div>

                            <!-- توسعه دهنده 3 -->
                            <div class="developer-card">
                                <div class="developer-avatar">
                                    <i class="fas fa-user"></i>
                                </div>
                                <div class="developer-details">
                                    <div class="developer-name">AliAkbar Sadegh</div>
                                    <a href="https://t.me/aliakbars1383" class="developer-telegram" target="_blank">
                                        <i class="fab fa-telegram"></i>
                                        @aliakbars1383
                                    </a>
                                </div>
                            </div>

                        </div>

                        <div class="project-info">
                            <div class="project-item">
                                <i class="fas fa-code-branch"></i>
                                <span>نسخه: 1.0.0</span>
                            </div>
                            <div class="project-item">
                                <i class="fas fa-cogs"></i>
                                <span>تکنولوژی: PHP, JavaScript, DeepSeek API</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button class="btn btn-primary" id="saveSettings">ذخیره تنظیمات</button>
                <button class="btn btn-secondary" id="cancelSettings">انصراف</button>
            </div>
        </div>
    </div>

    <!-- مدال تأیید پاک کردن -->
    <div class="modal" id="confirmModal">
        <div class="modal-content">
            <div class="modal-header">
                <h3>تأیید پاک کردن</h3>
                <button class="close-btn" id="closeConfirm">
                    <i class="fas fa-times"></i>
                </button>
            </div>
            <div class="modal-body">
                <p>آیا از پاک کردن این مکالمه مطمئن هستید؟ این عمل قابل بازگشت نیست.</p>
            </div>
            <div class="modal-footer">
                <button class="btn btn-danger" id="confirmDelete">پاک کردن</button>
                <button class="btn btn-secondary" id="cancelDelete">انصراف</button>
            </div>
        </div>
    </div>

    <!-- اعلان‌ها -->
    <div class="notification" id="notification">
        <div class="notification-content">
            <span id="notificationMessage"></span>
        </div>
    </div>

    <!-- اسکریپت‌ها -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/markdown-it/13.0.1/markdown-it.min.js"></script>
    <script src="script.js"></script>

</body>

</html>