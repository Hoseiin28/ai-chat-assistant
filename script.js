// script.js

class ChatApp {
    constructor() {
        this.currentConversationId = null;
        this.isLoading = false;
        this.markdown = window.markdownit();
        this.typingTimeout = null;
        this.initializeApp();
    }

    initializeApp() {
        this.bindEvents();
        this.loadSettings();
        this.loadConversations();
        this.applyTheme();
        this.applyFontSize();
    }

    bindEvents() {
        // فرم ارسال پیام
        document.getElementById('chatForm').addEventListener('submit', (e) => {
            e.preventDefault();
            this.sendMessage();
        });

        // دکمه منو برای موبایل
        document.getElementById('menuToggle').addEventListener('click', () => {
            this.toggleSidebar();
        });

        // دکمه چت جدید
        document.getElementById('newChatBtn').addEventListener('click', () => {
            this.startNewChat();
        });

        // دکمه تنظیمات
        document.getElementById('settingsBtn').addEventListener('click', () => {
            this.openSettings();
        });

        // دکمه بستن تنظیمات
        document.getElementById('closeSettings').addEventListener('click', () => {
            this.closeSettings();
        });

        // دکمه پاک کردن چت
        document.getElementById('clearChatBtn').addEventListener('click', () => {
            this.confirmClearChat();
        });

        // دکمه پیوست فایل
        document.getElementById('attachFileBtn').addEventListener('click', () => {
            this.showFileAttachmentMessage();
        });

        // ذخیره تنظیمات
        document.getElementById('saveSettings').addEventListener('click', () => {
            this.saveSettings();
        });

        // انصراف از تنظیمات
        document.getElementById('cancelSettings').addEventListener('click', () => {
            this.closeSettings();
        });

        // پیشنهادات سریع
        document.querySelectorAll('.suggestion').forEach(suggestion => {
            suggestion.addEventListener('click', () => {
                const prompt = suggestion.getAttribute('data-prompt');
                document.getElementById('userInput').value = prompt;
                this.sendMessage();
            });
        });

        // مدیریت ورودی کاربر
        const userInput = document.getElementById('userInput');
        userInput.addEventListener('input', () => {
            this.updateCharCount();
            this.autoResizeTextarea();
        });

        userInput.addEventListener('keydown', (e) => {
            if (e.key === 'Enter' && !e.shiftKey) {
                e.preventDefault();
                this.sendMessage();
            }
        });

        // کلیک خارج از مدال برای بستن
        window.addEventListener('click', (e) => {
            if (e.target.classList.contains('modal')) {
                this.closeAllModals();
            }
        });

        // کشیدن برای بستن سایدبار در موبایل
        this.setupSwipeGestures();
    }

    showFileAttachmentMessage() {
        this.showNotification('📎 قابلیت پیوست فایل در به‌روزرسانی بعدی اضافه خواهد شد', 'info');
    
        const attachBtn = document.getElementById('attachFileBtn');
        attachBtn.style.transform = 'scale(0.9)';
        setTimeout(() => {
            attachBtn.style.transform = 'scale(1)';
        }, 150);
    }

    async sendMessage() {
        const userInput = document.getElementById('userInput');
        const message = userInput.value.trim();

        if (!message || this.isLoading) return;

        // پاک کردن ورودی
        userInput.value = '';
        this.updateCharCount();
        this.autoResizeTextarea();

        // اگر چت جدید است، مکالمه جدید شروع شود
        const isNewConversation = !this.currentConversationId;
        
        // نمایش پیام کاربر
        this.displayMessage(message, 'user');

        // نشانگر تایپ AI
        this.showTypingIndicator();

        this.isLoading = true;
        document.getElementById('sendButton').disabled = true;

        try {
            const formData = new FormData();
            formData.append('message', message);
            
            if (this.currentConversationId && !isNewConversation) {
                formData.append('conversation_id', this.currentConversationId);
            }
            
            if (isNewConversation) {
                formData.append('new_conversation', 'true');
            }

            const response = await fetch('chat.php', {
                method: 'POST',
                body: formData
            });

            const data = await response.json();

            if (!response.ok) {
                throw new Error(data.error || 'خطا در ارسال پیام');
            }

            if (!data.success) {
                throw new Error(data.error || 'خطا در پردازش پیام');
            }

            // پنهان کردن نشانگر تایپ
            this.hideTypingIndicator();

            // نمایش پاسخ
            this.displayMessage(data.response, 'assistant');

            // به‌روزرسانی اطلاعات مکالمه
            if (isNewConversation) {
                this.currentConversationId = data.conversation_id;
                document.getElementById('currentChatTitle').textContent = data.conversation_title;
            }

            // به‌روزرسانی لیست مکالمات
            await this.loadConversations();

            // اسکرول به پایین
            this.scrollToBottom();

        } catch (error) {
            this.hideTypingIndicator();
            this.showNotification('خطا: ' + error.message, 'error');
            console.error('Error sending message:', error);
        } finally {
            this.isLoading = false;
            document.getElementById('sendButton').disabled = false;
            userInput.focus();
        }
    }

    displayMessage(content, role) {
        const messagesContainer = document.getElementById('chatMessages');
        
        // حذف پیام خوش‌آمدگویی اگر اولین پیام است
        if (messagesContainer.querySelector('.welcome-message')) {
            messagesContainer.innerHTML = '';
        }

        const messageDiv = document.createElement('div');
        messageDiv.className = `message message-${role}`;

        const messageContent = document.createElement('div');
        messageContent.className = 'message-content';
        
        // تبدیل مارکداون به HTML
        if (role === 'assistant') {
            messageContent.innerHTML = this.markdown.render(content);
        } else {
            messageContent.textContent = content;
        }

        const messageTime = document.createElement('div');
        messageTime.className = 'message-time';
        messageTime.textContent = this.formatTime(new Date());

        messageDiv.appendChild(messageContent);
        messageDiv.appendChild(messageTime);
        messagesContainer.appendChild(messageDiv);

        this.scrollToBottom();
    }

    showTypingIndicator() {
        const typingIndicator = document.getElementById('typingIndicator');
        typingIndicator.style.display = 'flex';
        this.scrollToBottom();
    }

    hideTypingIndicator() {
        const typingIndicator = document.getElementById('typingIndicator');
        typingIndicator.style.display = 'none';
    }

    async loadConversations() {
        try {
            const response = await fetch('chat.php');
            const data = await response.json();

            if (!data.success) {
                throw new Error('خطا در بارگذاری مکالمات');
            }

            this.renderConversationsList(data.conversations);
        } catch (error) {
            console.error('Error loading conversations:', error);
            this.showNotification('خطا در بارگذاری تاریخچه', 'error');
        }
    }

    renderConversationsList(conversations) {
        const historyList = document.getElementById('historyList');
        
        if (conversations.length === 0) {
            historyList.innerHTML = `
                <div class="empty-history">
                    <i class="fas fa-comment-dots"></i>
                    <p>هنوز هیچ مکالمه‌ای ندارید</p>
                </div>
            `;
            return;
        }

        historyList.innerHTML = conversations.map(conv => `
            <div class="chat-item ${this.currentConversationId === conv.id ? 'active' : ''}" 
                 data-conversation-id="${conv.id}">
                <div class="chat-item-icon">
                    <i class="fas fa-comment"></i>
                </div>
                <div class="chat-item-content">
                    <div class="chat-item-title">${this.escapeHtml(conv.title)}</div>
                    <div class="chat-item-time">${this.formatRelativeTime(conv.last_activity)}</div>
                </div>
                <button class="delete-conv-btn" onclick="event.stopPropagation(); chatApp.deleteConversation('${conv.id}')">
                    <i class="fas fa-trash"></i>
                </button>
            </div>
        `).join('');

        // اضافه کردن event listener برای آیتم‌های مکالمه
        historyList.querySelectorAll('.chat-item').forEach(item => {
            item.addEventListener('click', () => {
                const conversationId = item.getAttribute('data-conversation-id');
                this.loadConversation(conversationId);
            });
        });
    }

    async loadConversation(conversationId) {
        try {
            const response = await fetch(`chat.php?conversation_id=${conversationId}`);
            const data = await response.json();

            if (!data.success) {
                throw new Error('خطا در بارگذاری مکالمه');
            }

            this.currentConversationId = conversationId;
            document.getElementById('currentChatTitle').textContent = data.conversation.title;

            // نمایش مکالمه
            this.renderConversation(data.conversation);

            // بستن سایدبار در موبایل
            if (window.innerWidth <= 1024) {
                this.toggleSidebar(false);
            }

        } catch (error) {
            console.error('Error loading conversation:', error);
            this.showNotification('خطا در بارگذاری مکالمه', 'error');
        }
    }

    renderConversation(conversation) {
        const messagesContainer = document.getElementById('chatMessages');
        messagesContainer.innerHTML = '';

        conversation.messages.forEach(message => {
            if (message.role !== 'system') {
                this.displayMessage(message.content, message.role);
            }
        });

        this.scrollToBottom();
    }

    startNewChat() {
        this.currentConversationId = null;
        document.getElementById('currentChatTitle').textContent = 'دستیار هوش مصنوعی';
        
        const messagesContainer = document.getElementById('chatMessages');
        messagesContainer.innerHTML = `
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
        `;

        // اضافه کردن event listener برای پیشنهادات جدید
        document.querySelectorAll('.suggestion').forEach(suggestion => {
            suggestion.addEventListener('click', () => {
                const prompt = suggestion.getAttribute('data-prompt');
                document.getElementById('userInput').value = prompt;
                this.sendMessage();
            });
        });

        // بستن سایدبار در موبایل
        if (window.innerWidth <= 1024) {
            this.toggleSidebar(false);
        }

        // بارگذاری مجدد لیست مکالمات
        this.loadConversations();
    }

    async deleteConversation(conversationId) {
        if (!confirm('آیا از حذف این مکالمه مطمئن هستید؟ این عمل قابل بازگشت نیست.')) {
            return;
        }

        try {
            const response = await fetch(`chat.php?conversation_id=${conversationId}`, {
                method: 'DELETE'
            });

            const data = await response.json();

            if (!data.success) {
                throw new Error(data.message || 'خطا در حذف مکالمه');
            }

            this.showNotification('مکالمه با موفقیت حذف شد', 'success');

            // اگر مکالمه حذف شده، مکالمه جاری بود، چت جدید شروع شود
            if (this.currentConversationId === conversationId) {
                this.startNewChat();
            }

            // به‌روزرسانی لیست مکالمات
            await this.loadConversations();

        } catch (error) {
            console.error('Error deleting conversation:', error);
            this.showNotification('خطا در حذف مکالمه', 'error');
        }
    }

    confirmClearChat() {
        if (!this.currentConversationId) {
            this.showNotification('مکالمه‌ای برای پاک کردن وجود ندارد', 'warning');
            return;
        }

        if (confirm('آیا از پاک کردن این چت مطمئن هستید؟ این عمل قابل بازگشت نیست.')) {
            this.deleteConversation(this.currentConversationId);
        }
    }

    toggleSidebar(show) {
        const sidebar = document.querySelector('.sidebar');
        const shouldShow = show !== undefined ? show : !sidebar.classList.contains('show');
        
        if (shouldShow) {
            sidebar.classList.add('show');
        } else {
            sidebar.classList.remove('show');
        }
    }

    openSettings() {
        document.getElementById('settingsModal').classList.add('show');
    }

    closeSettings() {
        document.getElementById('settingsModal').classList.remove('show');
    }

    closeAllModals() {
        document.querySelectorAll('.modal').forEach(modal => {
            modal.classList.remove('show');
        });
    }

    saveSettings() {
        const theme = document.getElementById('themeSelect').value;
        const fontSize = document.getElementById('fontSize').value;

        localStorage.setItem('chat-theme', theme);
        localStorage.setItem('chat-font-size', fontSize);

        this.applyTheme();
        this.applyFontSize();
        this.closeSettings();
        this.showNotification('تنظیمات ذخیره شد', 'success');
    }

    loadSettings() {
        const savedTheme = localStorage.getItem('chat-theme') || 'auto';
        const savedFontSize = localStorage.getItem('chat-font-size') || 'medium';

        document.getElementById('themeSelect').value = savedTheme;
        document.getElementById('fontSize').value = savedFontSize;
    }

    applyTheme() {
        const theme = localStorage.getItem('chat-theme') || 'auto';
        
        if (theme === 'auto') {
            if (window.matchMedia && window.matchMedia('(prefers-color-scheme: dark)').matches) {
                document.documentElement.setAttribute('data-theme', 'dark');
            } else {
                document.documentElement.removeAttribute('data-theme');
            }
        } else {
            document.documentElement.setAttribute('data-theme', theme);
        }
    }

    applyFontSize() {
        const fontSize = localStorage.getItem('chat-font-size') || 'medium';
        document.body.className = document.body.className.replace(/\bfont-\w+\b/g, '');
        document.body.classList.add(`font-${fontSize}`);
    }

    updateCharCount() {
        const userInput = document.getElementById('userInput');
        const charCount = document.getElementById('charCount');
        const count = userInput.value.length;
        
        charCount.textContent = `${count}/4000`;
        
        if (count > 3500) {
            charCount.style.color = 'var(--warning-color)';
        } else if (count > 3800) {
            charCount.style.color = 'var(--error-color)';
        } else {
            charCount.style.color = 'var(--text-muted)';
        }
    }

    autoResizeTextarea() {
        const userInput = document.getElementById('userInput');
        userInput.style.height = 'auto';
        userInput.style.height = Math.min(userInput.scrollHeight, 120) + 'px';
    }

    scrollToBottom() {
        const messagesContainer = document.getElementById('chatMessages');
        messagesContainer.scrollTop = messagesContainer.scrollHeight;
    }

    showNotification(message, type = 'info') {
        const notification = document.getElementById('notification');
        const notificationMessage = document.getElementById('notificationMessage');
        
        notificationMessage.textContent = message;
        notification.className = `notification ${type} show`;
        
        setTimeout(() => {
            notification.classList.remove('show');
        }, 3000);
    }

    setupSwipeGestures() {
        let startX = 0;
        let currentX = 0;

        document.addEventListener('touchstart', (e) => {
            startX = e.touches[0].clientX;
        });

        document.addEventListener('touchmove', (e) => {
            if (window.innerWidth > 1024) return;
            
            currentX = e.touches[0].clientX;
            const diff = startX - currentX;

            if (diff > 50 && document.querySelector('.sidebar.show')) {
                this.toggleSidebar(false);
            }
        });
    }

    formatTime(date) {
        return date.toLocaleTimeString('fa-IR', {
            hour: '2-digit',
            minute: '2-digit'
        });
    }

    formatRelativeTime(timestamp) {
        const now = Math.floor(Date.now() / 1000);
        const diff = now - timestamp;

        if (diff < 60) {
            return 'همین الان';
        } else if (diff < 3600) {
            const minutes = Math.floor(diff / 60);
            return `${minutes} دقیقه پیش`;
        } else if (diff < 86400) {
            const hours = Math.floor(diff / 3600);
            return `${hours} ساعت پیش`;
        } else {
            const days = Math.floor(diff / 86400);
            return `${days} روز پیش`;
        }
    }

    escapeHtml(unsafe) {
        return unsafe
            .replace(/&/g, "&amp;")
            .replace(/</g, "&lt;")
            .replace(/>/g, "&gt;")
            .replace(/"/g, "&quot;")
            .replace(/'/g, "&#039;");
    }
}

// event listeners
if (window.matchMedia) {
    window.matchMedia('(prefers-color-scheme: dark)').addEventListener('change', () => {
        if (localStorage.getItem('chat-theme') === 'auto') {
            chatApp.applyTheme();
        }
    });
}

window.addEventListener('resize', () => {
    if (window.innerWidth > 1024) {
        document.querySelector('.sidebar').classList.remove('show');
    }
});

// مقداردهی اولیه برنامه
let chatApp;

document.addEventListener('DOMContentLoaded', () => {
    chatApp = new ChatApp();
});

// تابع global برای دسترسی از HTML
window.chatApp = chatApp;