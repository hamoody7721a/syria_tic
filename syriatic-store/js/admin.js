// js/admin.js

// تهيئة لوحة التحكم
document.addEventListener('DOMContentLoaded', function() {
    // تحميل الإحصائيات الديناميكية
    loadDashboardStats();
    
    // إدارة تحميل الصور في النماذج
    initImageUpload();
    
    // البحث في الجداول
    initTableSearch();
});

function loadDashboardStats() {
    // يمكنك جلب إحصائيات حية من الخادم هنا
    console.log('تحميل الإحصائيات...');
}

function initImageUpload() {
    const fileInputs = document.querySelectorAll('input[type="file"]');
    
    fileInputs.forEach(input => {
        input.addEventListener('change', function(e) {
            const file = e.target.files[0];
            if (file) {
                // التحقق من حجم الملف (2MB كحد أقصى)
                if (file.size > 2 * 1024 * 1024) {
                    alert('حجم الملف كبير جداً! الحد الأقصى 2MB');
                    e.target.value = '';
                    return;
                }
                
                // عرض معاينة الصورة
                const reader = new FileReader();
                reader.onload = function(e) {
                    const preview = document.createElement('img');
                    preview.src = e.target.result;
                    preview.style.maxWidth = '200px';
                    preview.style.maxHeight = '150px';
                    preview.style.marginTop = '10px';
                    preview.style.borderRadius = '5px';
                    
                    // إزالة المعاينة السابقة إذا وجدت
                    const oldPreview = e.target.parentNode.querySelector('.image-preview');
                    if (oldPreview) {
                        oldPreview.remove();
                    }
                    
                    preview.className = 'image-preview';
                    e.target.parentNode.appendChild(preview);
                };
                reader.readAsDataURL(file);
            }
        });
    });
}

function initTableSearch() {
    const searchInput = document.querySelector('.table-search');
    if (searchInput) {
        searchInput.addEventListener('input', function(e) {
            const searchTerm = e.target.value.toLowerCase();
            const tableRows = document.querySelectorAll('.products-table tbody tr');
            
            tableRows.forEach(row => {
                const text = row.textContent.toLowerCase();
                if (text.includes(searchTerm)) {
                    row.style.display = '';
                } else {
                    row.style.display = 'none';
                }
            });
        });
    }
}

// تأكيد الحذف
function confirmDelete(message = 'هل أنت متأكد من الحذف؟') {
    return confirm(message);
}

// عرض الإشعارات
function showNotification(message, type = 'success') {
    const notification = document.createElement('div');
    notification.className = `alert alert-${type}`;
    notification.textContent = message;
    notification.style.cssText = `
        position: fixed;
        top: 20px;
        left: 20px;
        z-index: 1000;
        animation: slideInLeft 0.3s ease;
    `;
    
    document.body.appendChild(notification);
    
    setTimeout(() => {
        notification.style.animation = 'slideOutLeft 0.3s ease';
        setTimeout(() => notification.remove(), 300);
    }, 3000);
}

// إضافة الأنميشن
const style = document.createElement('style');
style.textContent = `
    @keyframes slideInLeft {
        from { transform: translateX(-100%); opacity: 0; }
        to { transform: translateX(0); opacity: 1; }
    }
    
    @keyframes slideOutLeft {
        from { transform: translateX(0); opacity: 1; }
        to { transform: translateX(-100%); opacity: 0; }
    }
`;
document.head.appendChild(style);