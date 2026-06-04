// ============================================
// js/chat-ai-simple.js
// نظام واجهة الشات بوت مع الذكاء الاصطناعي
// ============================================

// التحقق من أن الملف محمل بشكل صحيح
console.log('✅ نظام الذكاء الاصطناعي محمل وجاهز للعمل');

// متغيرات النظام
let chatSessionId = null;
let messageCount = 0;
let isChatOpen = false;

// تهيئة النظام عند تحميل الصفحة
document.addEventListener('DOMContentLoaded', function() {
    console.log('🔄 تهيئة نظام الشات بوت...');
    
    // إنشاء واجهة الشات بوت إذا لم تكن موجودة
    if (!document.getElementById('chat-ai-widget')) {
        createChatWidget();
        console.log('✅ تم إنشاء واجهة الشات بوت');
    }
    
    // تهيئة معرف الجلسة
    initializeSession();
    
    // تحميل تاريخ المحادثة
    loadChatHistory();
    
    // إضافة المستمعين للأحداث
    setupEventListeners();
    
    console.log('🎉 نظام الشات بوت جاهز للعمل');
});

// ============================================
// دوال إدارة الجلسة
// ============================================

/**
 * تهيئة معرف الجلسة
 */
function initializeSession() {
    chatSessionId = localStorage.getItem('chat_session_id');
    
    if (!chatSessionId) {
        chatSessionId = 'syr_' + Date.now() + '_' + Math.random().toString(36).substr(2, 9);
        localStorage.setItem('chat_session_id', chatSessionId);
        console.log('🆕 تم إنشاء جلسة جديدة:', chatSessionId);
    } else {
        console.log('📂 تم تحميل الجلسة الحالية:', chatSessionId);
    }
    
    return chatSessionId;
}

/**
 * الحصول على معرف الجلسة الحالي
 */
function getSessionId() {
    if (!chatSessionId) {
        initializeSession();
    }
    return chatSessionId;
}

// ============================================
// دوال واجهة المستخدم
// ============================================

/**
 * إنشاء واجهة الشات بوت
 */
function createChatWidget() {
    const chatWidget = document.createElement('div');
    chatWidget.id = 'chat-ai-widget';
    chatWidget.innerHTML = `
        <!-- زر فتح/إغلاق الشات -->
        <button class="chat-toggle-btn" onclick="toggleChatWindow()">
            <span class="chat-icon">🤖</span>
            <span class="chat-notification" id="chat-notification">0</span>
            <span class="chat-label">المساعد الذكي</span>
        </button>
        
        <!-- نافذة الشات -->
        <div class="chat-window" id="chat-window">
            <div class="chat-header">
                <div class="chat-title">
                    <span class="chat-ai-icon">⚡</span>
                    <div class="chat-title-text">
                        <h3>مساعد سيرياتيك ستور</h3>
                        <p class="chat-status">متصل بالذكاء الاصطناعي</p>
                    </div>
                </div>
                <button class="chat-close-btn" onclick="toggleChatWindow()">
                    <span>×</span>
                </button>
            </div>
            
            <div class="chat-messages-container" id="chat-messages">
                <!-- الرسائل تظهر هنا -->
            </div>
            
            <div class="chat-input-container">
                <div class="chat-input-wrapper">
                    <input 
                        type="text" 
                        id="chat-input-field"
                        class="chat-input"
                        placeholder="اكتب رسالتك هنا... (اضغط Enter للإرسال)"
                        onkeypress="handleChatInputKeyPress(event)"
                        autocomplete="off"
                    />
                    <button class="chat-send-btn" onclick="sendChatMessage()">
                        <span class="send-icon">📤</span>
                    </button>
                </div>
                <div class="chat-suggestions" id="chat-suggestions">
                    <button class="suggestion-btn" onclick="sendSuggestion('ما هي أفضل هواتف لديك؟')">📱 أفضل الهواتف</button>
                    <button class="suggestion-btn" onclick="sendSuggestion('كيف أطلب منتج؟')">🛒 طريقة الطلب</button>
                    <button class="suggestion-btn" onclick="sendSuggestion('كم سعر الشحن؟')">🚚 تكلفة الشحن</button>
                </div>
            </div>
        </div>
    `;
    
    document.body.appendChild(chatWidget);
    
    // إضافة الأنماط
    addChatStyles();
}

/**
 * إضافة أنماط الشات بوت
 */
function addChatStyles() {
    const styles = `
        /* ===== الأنماط الرئيسية ===== */
        #chat-ai-widget {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            position: fixed;
            bottom: 20px;
            left: 20px;
            z-index: 999999;
        }
        
        /* ===== زر الشات ===== */
        .chat-toggle-btn {
            background: linear-gradient(135deg, #0d47a1, #1565c0);
            color: white;
            border: none;
            border-radius: 30px;
            padding: 12px 24px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            box-shadow: 0 4px 15px rgba(13, 71, 161, 0.3);
            display: flex;
            align-items: center;
            gap: 10px;
            transition: all 0.3s ease;
            animation: pulse 2s infinite;
        }
        
        .chat-toggle-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(13, 71, 161, 0.4);
            background: linear-gradient(135deg, #1565c0, #0d47a1);
        }
        
        .chat-icon {
            font-size: 24px;
            animation: bounce 2s infinite;
        }
        
        .chat-label {
            font-size: 14px;
        }
        
        .chat-notification {
            background: #ef4444;
            color: white;
            font-size: 12px;
            min-width: 20px;
            height: 20px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 0 6px;
            position: absolute;
            top: -5px;
            right: -5px;
            animation: notificationPulse 1s infinite;
        }
        
        /* ===== نافذة الشات ===== */
        .chat-window {
            position: absolute;
            bottom: 70px;
            left: 0;
            width: 400px;
            max-width: 90vw;
            height: 550px;
            background: white;
            border-radius: 20px;
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.15);
            display: none;
            flex-direction: column;
            overflow: hidden;
            border: 1px solid #e2e8f0;
        }
        
        .chat-window.active {
            display: flex;
            animation: slideUp 0.3s ease;
        }
        
        /* ===== رأس الشات ===== */
        .chat-header {
            background: linear-gradient(135deg, #0d47a1, #1565c0);
            color: white;
            padding: 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-shrink: 0;
        }
        
        .chat-title {
            display: flex;
            align-items: center;
            gap: 15px;
        }
        
        .chat-ai-icon {
            font-size: 28px;
            animation: spin 4s linear infinite;
        }
        
        .chat-title-text h3 {
            margin: 0;
            font-size: 18px;
            font-weight: 700;
        }
        
        .chat-status {
            margin: 3px 0 0 0;
            font-size: 12px;
            opacity: 0.9;
        }
        
        .chat-close-btn {
            background: rgba(255, 255, 255, 0.2);
            color: white;
            border: none;
            width: 36px;
            height: 36px;
            border-radius: 50%;
            font-size: 20px;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: background 0.3s;
        }
        
        .chat-close-btn:hover {
            background: rgba(255, 255, 255, 0.3);
        }
        
        /* ===== منطقة الرسائل ===== */
        .chat-messages-container {
            flex: 1;
            padding: 20px;
            overflow-y: auto;
            background: linear-gradient(180deg, #f8fafc 0%, #ffffff 100%);
            display: flex;
            flex-direction: column;
            gap: 15px;
        }
        
        /* الرسائل */
        .message {
            max-width: 80%;
            padding: 12px 16px;
            border-radius: 18px;
            line-height: 1.5;
            position: relative;
            animation: messageAppear 0.3s ease;
            word-wrap: break-word;
            white-space: pre-line;
        }
        
        .message.user {
            align-self: flex-end;
            background: linear-gradient(135deg, #0d47a1, #1565c0);
            color: white;
            border-bottom-right-radius: 5px;
        }
        
        .message.bot {
            align-self: flex-start;
            background: white;
            color: #1e293b;
            border: 1px solid #e2e8f0;
            border-bottom-left-radius: 5px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.05);
        }
        
        .message-sender {
            font-weight: 600;
            font-size: 12px;
            margin-bottom: 4px;
            display: block;
        }
        
        .message-time {
            font-size: 11px;
            opacity: 0.7;
            margin-top: 5px;
            text-align: right;
        }
        
        /* مؤشر الكتابة */
        .typing-indicator {
            display: flex;
            align-items: center;
            gap: 5px;
            padding: 12px 16px;
            background: white;
            border-radius: 18px;
            border: 1px solid #e2e8f0;
            align-self: flex-start;
            margin-bottom: 10px;
        }
        
        .typing-dot {
            width: 8px;
            height: 8px;
            background: #64748b;
            border-radius: 50%;
            animation: typing 1.4s infinite;
        }
        
        .typing-dot:nth-child(1) { animation-delay: -0.32s; }
        .typing-dot:nth-child(2) { animation-delay: -0.16s; }
        
        /* ===== منطقة الإدخال ===== */
        .chat-input-container {
            border-top: 1px solid #e2e8f0;
            background: white;
            padding: 15px;
            flex-shrink: 0;
        }
        
        .chat-input-wrapper {
            display: flex;
            gap: 10px;
            margin-bottom: 10px;
        }
        
        .chat-input {
            flex: 1;
            padding: 12px 16px;
            border: 2px solid #e2e8f0;
            border-radius: 12px;
            font-size: 14px;
            transition: border 0.3s;
            outline: none;
        }
        
        .chat-input:focus {
            border-color: #0d47a1;
            box-shadow: 0 0 0 3px rgba(13, 71, 161, 0.1);
        }
        
        .chat-send-btn {
            background: linear-gradient(135deg, #0d47a1, #1565c0);
            color: white;
            border: none;
            width: 50px;
            border-radius: 12px;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: transform 0.3s;
        }
        
        .chat-send-btn:hover {
            transform: scale(1.05);
        }
        
        .send-icon {
            font-size: 20px;
        }
        
        /* الاقتراحات السريعة */
        .chat-suggestions {
            display: flex;
            gap: 8px;
            flex-wrap: wrap;
        }
        
        .suggestion-btn {
            background: #f1f5f9;
            color: #475569;
            border: 1px solid #cbd5e1;
            border-radius: 20px;
            padding: 8px 16px;
            font-size: 12px;
            cursor: pointer;
            transition: all 0.3s;
            white-space: nowrap;
        }
        
        .suggestion-btn:hover {
            background: #e2e8f0;
            color: #0d47a1;
            border-color: #0d47a1;
        }
        
        /* ===== الأنيميشن ===== */
        @keyframes pulse {
            0% { box-shadow: 0 4px 15px rgba(13, 71, 161, 0.3); }
            50% { box-shadow: 0 4px 25px rgba(13, 71, 161, 0.5); }
            100% { box-shadow: 0 4px 15px rgba(13, 71, 161, 0.3); }
        }
        
        @keyframes bounce {
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(-5px); }
        }
        
        @keyframes notificationPulse {
            0% { transform: scale(1); }
            50% { transform: scale(1.1); }
            100% { transform: scale(1); }
        }
        
        @keyframes slideUp {
            from { 
                opacity: 0;
                transform: translateY(20px);
            }
            to { 
                opacity: 1;
                transform: translateY(0);
            }
        }
        
        @keyframes messageAppear {
            from { 
                opacity: 0;
                transform: translateY(10px);
            }
            to { 
                opacity: 1;
                transform: translateY(0);
            }
        }
        
        @keyframes typing {
            0%, 60%, 100% { transform: translateY(0); }
            30% { transform: translateY(-10px); }
        }
        
        @keyframes spin {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }
        
        /* ===== شريط التمرير ===== */
        .chat-messages-container::-webkit-scrollbar {
            width: 8px;
        }
        
        .chat-messages-container::-webkit-scrollbar-track {
            background: #f1f5f9;
            border-radius: 4px;
        }
        
        .chat-messages-container::-webkit-scrollbar-thumb {
            background: #cbd5e1;
            border-radius: 4px;
        }
        
        .chat-messages-container::-webkit-scrollbar-thumb:hover {
            background: #94a3b8;
        }
        
        /* ===== تصميم متجاوب ===== */
        @media (max-width: 768px) {
            #chat-ai-widget {
                left: 10px;
                bottom: 10px;
            }
            
            .chat-window {
                width: 95vw;
                height: 70vh;
                left: 2.5vw;
                bottom: 60px;
            }
            
            .chat-toggle-btn {
                padding: 10px 20px;
                font-size: 14px;
            }
            
            .chat-label {
                display: none;
            }
            
            .chat-suggestions {
                justify-content: center;
            }
        }
        
        @media (max-width: 480px) {
            .chat-window {
                height: 80vh;
                border-radius: 15px;
            }
            
            .chat-header {
                padding: 15px;
            }
            
            .chat-messages-container {
                padding: 15px;
            }
            
            .message {
                max-width: 90%;
            }
        }
    `;
    
    const styleSheet = document.createElement('style');
    styleSheet.textContent = styles;
    document.head.appendChild(styleSheet);
}

/**
 * إعداد المستمعين للأحداث
 */
function setupEventListeners() {
    // تحديث العداد كل ثانية
    setInterval(updateNotificationCount, 1000);
    
    // التحقق من الرسائل الجديدة كل 5 ثوان
    setInterval(checkForNewMessages, 5000);
    
    // تحديث حالة الاتصال
    setInterval(updateConnectionStatus, 10000);
}

/**
 * تحديث عداد الإشعارات
 */
function updateNotificationCount() {
    const notification = document.getElementById('chat-notification');
    if (notification) {
        const currentCount = parseInt(notification.textContent) || 0;
        if (currentCount > 0 && isChatOpen) {
            notification.textContent = '0';
            notification.style.display = 'none';
        }
    }
}

/**
 * التحقق من رسائل جديدة
 */
function checkForNewMessages() {
    // يمكن إضافة تنبيهات لرسائل جديدة هنا
    const lastMessageTime = localStorage.getItem('last_message_time');
    const currentTime = Date.now();
    
    if (lastMessageTime && (currentTime - lastMessageTime) < 30000 && !isChatOpen) {
        showNotification('رسالة جديدة من المساعد');
    }
}

/**
 * عرض إشعار
 */
function showNotification(message) {
    if ('Notification' in window && Notification.permission === 'granted') {
        new Notification('سيرياتيك ستور', {
            body: message,
            icon: 'https://cdn-icons-png.flaticon.com/512/2456/2456709.png'
        });
    }
}

/**
 * تحديث حالة الاتصال
 */
function updateConnectionStatus() {
    const statusElement = document.querySelector('.chat-status');
    if (statusElement) {
        statusElement.textContent = 'متصل بالذكاء الاصطناعي';
        statusElement.style.color = '#059669';
    }
}

// ============================================
// دوال التحكم بالنافذة
// ============================================

/**
 * تبديل حالة نافذة الشات
 */
function toggleChatWindow() {
    const chatWindow = document.getElementById('chat-window');
    const toggleBtn = document.querySelector('.chat-toggle-btn');
    
    if (!chatWindow || !toggleBtn) return;
    
    isChatOpen = !isChatOpen;
    
    if (isChatOpen) {
        chatWindow.classList.add('active');
        toggleBtn.style.display = 'none'; // إخفاء الزر عند فتح النافذة
        document.getElementById('chat-input-field').focus();
        
        // إظهار رسالة ترحيب إذا كانت النافذة فارغة
        if (messageCount === 0) {
            showWelcomeMessage();
        }
    } else {
        chatWindow.classList.remove('active');
        toggleBtn.style.display = 'flex'; // إظهار الزر عند إغلاق النافذة
    }
    
    // حفظ حالة النافذة
    localStorage.setItem('chat_window_open', isChatOpen);
}

// ============================================
// دوال إدارة الرسائل
// ============================================

/**
 * إظهار رسالة ترحيب
 */
function showWelcomeMessage() {
    const welcomeMessages = [
        "أهلاً بك في سيرياتيك ستور! 🤖",
        "أنا مساعدك الذكي، هنا لخدمتك.",
        "يمكنني مساعدتك في:",
        "• البحث عن المنتجات والأسعار",
        "• معلومات الطلب والشحن",
        "• العروض والخصومات",
        "• الدعم الفني والاستفسارات",
        "📝 اكتب سؤالك وسأجيبك فوراً!"
    ];
    
    addBotMessage(welcomeMessages.join('\n'));
}

/**
 * إضافة رسالة بوت
 */
function addBotMessage(text) {
    addMessage(text, 'bot');
    messageCount++;
}

/**
 * إضافة رسالة مستخدم
 */
function addUserMessage(text) {
    addMessage(text, 'user');
    messageCount++;
    updateNotificationCount();
}

/**
 * إضافة رسالة عامة
 */
function addMessage(text, sender) {
    const messagesContainer = document.getElementById('chat-messages');
    if (!messagesContainer) return;
    
    // إزالة مؤشر الكتابة إذا كان موجوداً
    const typingIndicator = messagesContainer.querySelector('.typing-indicator');
    if (typingIndicator) {
        typingIndicator.remove();
    }
    
    const messageDiv = document.createElement('div');
    messageDiv.className = `message ${sender}`;
    
    const senderSpan = document.createElement('span');
    senderSpan.className = 'message-sender';
    senderSpan.textContent = sender === 'user' ? 'أنت' : 'المساعد الذكي';
    
    const contentDiv = document.createElement('div');
    contentDiv.className = 'message-content';
    contentDiv.innerHTML = formatMessage(text);
    
    const timeSpan = document.createElement('span');
    timeSpan.className = 'message-time';
    timeSpan.textContent = getCurrentTime();
    
    messageDiv.appendChild(senderSpan);
    messageDiv.appendChild(contentDiv);
    messageDiv.appendChild(timeSpan);
    
    messagesContainer.appendChild(messageDiv);
    
    // التمرير للأسفل
    scrollToBottom();
    
    // حفظ الرسالة في السجل
    saveMessageToHistory(text, sender);
}

/**
 * تنسيق الرسالة (تحويل النصوص المميزة)
 */
function formatMessage(text) {
    // تحويل الأسطر الجديدة إلى <br>
    let formatted = text.replace(/\n/g, '<br>');
    
    // تحويل العناوين
    formatted = formatted.replace(/\*\*(.*?)\*\*/g, '<strong>$1</strong>');
    
    // تحويل النقاط
    formatted = formatted.replace(/• (.*?)(<br>|$)/g, '• <span class="bullet-point">$1</span>$2');
    
    // تحويل الأرقام المرقمة
    formatted = formatted.replace(/(\d+)\. (.*?)(<br>|$)/g, '<span class="numbered-item">$1. $2</span>$3');
    
    // إضافة إيموجي للأقسام
    formatted = formatted.replace(/📱/g, '<span class="emoji">📱</span>');
    formatted = formatted.replace(/💰/g, '<span class="emoji">💰</span>');
    formatted = formatted.replace(/🛒/g, '<span class="emoji">🛒</span>');
    formatted = formatted.replace(/🚚/g, '<span class="emoji">🚚</span>');
    formatted = formatted.replace(/📞/g, '<span class="emoji">📞</span>');
    formatted = formatted.replace(/⭐/g, '<span class="emoji">⭐</span>');
    formatted = formatted.replace(/⚠️/g, '<span class="emoji">⚠️</span>');
    formatted = formatted.replace(/✅/g, '<span class="emoji">✅</span>');
    formatted = formatted.replace(/❌/g, '<span class="emoji">❌</span>');
    formatted = formatted.replace(/🔥/g, '<span class="emoji">🔥</span>');
    formatted = formatted.replace(/💡/g, '<span class="emoji">💡</span>');
    formatted = formatted.replace(/🎯/g, '<span class="emoji">🎯</span>');
    formatted = formatted.replace(/⚡/g, '<span class="emoji">⚡</span>');
    formatted = formatted.replace(/🛡️/g, '<span class="emoji">🛡️</span>');
    formatted = formatted.replace(/💳/g, '<span class="emoji">💳</span>');
    formatted = formatted.replace(/📊/g, '<span class="emoji">📊</span>');
    formatted = formatted.replace(/🔍/g, '<span class="emoji">🔍</span>');
    formatted = formatted.replace(/📍/g, '<span class="emoji">📍</span>');
    formatted = formatted.replace(/⏱️/g, '<span class="emoji">⏱️</span>');
    formatted = formatted.replace(/📦/g, '<span class="emoji">📦</span>');
    formatted = formatted.replace(/📂/g, '<span class="emoji">📂</span>');
    formatted = formatted.replace(/🎁/g, '<span class="emoji">🎁</span>');
    formatted = formatted.replace(/💎/g, '<span class="emoji">💎</span>');
    formatted = formatted.replace(/🔔/g, '<span class="emoji">🔔</span>');
    formatted = formatted.replace(/🤔/g, '<span class="emoji">🤔</span>');
    formatted = formatted.replace(/🎉/g, '<span class="emoji">🎉</span>');
    formatted = formatted.replace(/🙏/g, '<span class="emoji">🙏</span>');
    formatted = formatted.replace(/🌟/g, '<span class="emoji">🌟</span>');
    formatted = formatted.replace(/🤖/g, '<span class="emoji">🤖</span>');
    formatted = formatted.replace(/🚀/g, '<span class="emoji">🚀</span>');
    
    return formatted;
}

/**
 * إظهار مؤشر الكتابة
 */
function showTypingIndicator() {
    const messagesContainer = document.getElementById('chat-messages');
    if (!messagesContainer) return;
    
    const typingDiv = document.createElement('div');
    typingDiv.className = 'typing-indicator';
    typingDiv.id = 'typing-indicator';
    
    for (let i = 0; i < 3; i++) {
        const dot = document.createElement('div');
        dot.className = 'typing-dot';
        typingDiv.appendChild(dot);
    }
    
    messagesContainer.appendChild(typingDiv);
    scrollToBottom();
}

/**
 * إخفاء مؤشر الكتابة
 */
function hideTypingIndicator() {
    const typingIndicator = document.getElementById('typing-indicator');
    if (typingIndicator) {
        typingIndicator.remove();
    }
}

/**
 * التمرير للأسفل
 */
function scrollToBottom() {
    const messagesContainer = document.getElementById('chat-messages');
    if (messagesContainer) {
        messagesContainer.scrollTop = messagesContainer.scrollHeight;
    }
}

/**
 * الحصول على الوقت الحالي
 */
function getCurrentTime() {
    const now = new Date();
    return now.toLocaleTimeString('ar-SA', {
        hour: '2-digit',
        minute: '2-digit',
        hour12: true
    });
}

// ============================================
// دوال الإرسال والاستقبال
// ============================================

/**
 * إرسال رسالة
 */
async function sendChatMessage() {
    const inputField = document.getElementById('chat-input-field');
    const message = inputField.value.trim();
    
    if (!message) return;
    
    // إضافة رسالة المستخدم
    addUserMessage(message);
    
    // مسح حقل الإدخال
    inputField.value = '';
    
    // إظهار مؤشر الكتابة
    showTypingIndicator();
    
    try {
        // إرسال الطلب إلى الذكاء الاصطناعي
        const response = await sendToAI(message);
        
        // إخفاء مؤشر الكتابة
        hideTypingIndicator();
        
        // إضافة رد الذكاء الاصطناعي
        if (response && response.reply) {
            addBotMessage(response.reply);
            
            // حفظ وقت آخر رسالة
            localStorage.setItem('last_message_time', Date.now());
            
            // إظهار إشعار إذا كانت النافذة مغلقة
            if (!isChatOpen) {
                updateNotificationBadge(1);
            }
        } else {
            throw new Error('لا يوجد رد من الذكاء الاصطناعي');
        }
        
    } catch (error) {
        console.error('❌ خطأ في إرسال الرسالة:', error);
        
        // إخفاء مؤشر الكتابة
        hideTypingIndicator();
        
        // إضافة رسالة خطأ
        const errorMessages = [
            "عذراً، حدث خطأ في الاتصال. يرجى المحاولة مرة أخرى.",
            "لا يمكنني الاتصال بالخادم الآن. حاول لاحقاً أو اتصل بنا مباشرة.",
            "حدث خطأ تقني. يرجى تحديث الصفحة والمحاولة مرة أخرى."
        ];
        
        const randomError = errorMessages[Math.floor(Math.random() * errorMessages.length)];
        addBotMessage(randomError);
    }
}

/**
 * إرسال اقتراح
 */
function sendSuggestion(text) {
    const inputField = document.getElementById('chat-input-field');
    inputField.value = text;
    sendChatMessage();
}

/**
 * التعامل مع زر الإدخال
 */
function handleChatInputKeyPress(event) {
    if (event.key === 'Enter' && !event.shiftKey) {
        event.preventDefault();
        sendChatMessage();
    }
}

/**
 * إرسال رسالة إلى الذكاء الاصطناعي
 */
async function sendToAI(message) {
    const sessionId = getSessionId();
    
    const response = await fetch('api/chat-ai-real.php', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
        },
        body: JSON.stringify({
            message: message,
            session_id: sessionId,
            context: 'chat_bot'
        })
    });
    
    if (!response.ok) {
        throw new Error(`خطأ في الاستجابة: ${response.status}`);
    }
    
    return await response.json();
}

// ============================================
// دوال حفظ السجل
// ============================================

/**
 * حفظ رسالة في السجل
 */
function saveMessageToHistory(text, sender) {
    const chatHistory = JSON.parse(localStorage.getItem('chat_history') || '[]');
    
    chatHistory.push({
        id: Date.now(),
        text: text,
        sender: sender,
        time: new Date().toISOString(),
        session: chatSessionId
    });
    
    // حفظ آخر 100 رسالة فقط
    if (chatHistory.length > 100) {
        chatHistory.splice(0, chatHistory.length - 100);
    }
    
    localStorage.setItem('chat_history', JSON.stringify(chatHistory));
}

/**
 * تحميل تاريخ المحادثة
 */
function loadChatHistory() {
    const chatHistory = JSON.parse(localStorage.getItem('chat_history') || '[]');
    const messagesContainer = document.getElementById('chat-messages');
    
    if (!messagesContainer || chatHistory.length === 0) {
        // عرض رسالة ترحيب أولى إذا لم يكن هناك تاريخ
        if (messagesContainer && messageCount === 0) {
            showWelcomeMessage();
        }
        return;
    }
    
    // عرض الرسائل السابقة
    chatHistory.forEach(msg => {
        if (msg.sender === 'user') {
            addUserMessage(msg.text);
        } else {
            addBotMessage(msg.text);
        }
    });
    
    messageCount = chatHistory.length;
    scrollToBottom();
}

/**
 * تحديث شارة الإشعارات
 */
function updateNotificationBadge(count = 1) {
    const notification = document.getElementById('chat-notification');
    if (notification) {
        const currentCount = parseInt(notification.textContent) || 0;
        const newCount = currentCount + count;
        notification.textContent = newCount;
        notification.style.display = newCount > 0 ? 'flex' : 'none';
    }
}

/**
 * مسح تاريخ المحادثة
 */
function clearChatHistory() {
    if (confirm('هل تريد مسح جميع محادثاتك السابقة؟')) {
        localStorage.removeItem('chat_history');
        const messagesContainer = document.getElementById('chat-messages');
        if (messagesContainer) {
            messagesContainer.innerHTML = '';
            messageCount = 0;
            showWelcomeMessage();
        }
    }
}

// ============================================
// دوال عامة للاستخدام من الصفحات الأخرى
// ============================================

/**
 * تحليل نص باستخدام الذكاء الاصطناعي (للاستخدام العام)
 */
window.analyzeWithAI = async function(text, context = '') {
    try {
        const response = await fetch('api/chat-ai-real.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
            },
            body: JSON.stringify({
                message: text + (context ? ' ' + context : ''),
                session_id: getSessionId(),
                context: 'analysis'
            })
        });
        
        if (!response.ok) {
            throw new Error(`خطأ في الاستجابة: ${response.status}`);
        }
        
        const data = await response.json();
        return data.reply;
        
    } catch (error) {
        console.error('❌ خطأ في تحليل النص:', error);
        return null;
    }
};

/**
 * فتح الشات بوت مع رسالة مسبقة
 */
window.openChatWithMessage = function(message) {
    if (!isChatOpen) {
        toggleChatWindow();
    }
    
    setTimeout(() => {
        const inputField = document.getElementById('chat-input-field');
        if (inputField) {
            inputField.value = message;
            sendChatMessage();
        }
    }, 500);
};

// جعل الدوال متاحة عالمياً
window.toggleChatWindow = toggleChatWindow;
window.sendChatMessage = sendChatMessage;
window.sendSuggestion = sendSuggestion;
window.handleChatInputKeyPress = handleChatInputKeyPress;
window.clearChatHistory = clearChatHistory;

// ============================================
// تهيئة إضافية عند التحميل
// ============================================

// طلب إذن الإشعارات
if ('Notification' in window && Notification.permission === 'default') {
    Notification.requestPermission();
}

// التحقق من حالة النافذة السابقة
window.addEventListener('load', function() {
    const wasOpen = localStorage.getItem('chat_window_open') === 'true';
    if (wasOpen) {
        setTimeout(toggleChatWindow, 1000);
    }
});

// إضافة حدث لفحص الرسائل عند التركيز على الصفحة
window.addEventListener('focus', function() {
    updateNotificationCount();
});

console.log('🚀 نظام الذكاء الاصطناعي محمل بالكامل وجاهز للعمل!');