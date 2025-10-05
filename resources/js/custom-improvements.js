// تحسينات JavaScript إضافية لتطبيق الفواتير

document.addEventListener('DOMContentLoaded', function() {
    
    // تحسين عرض الأرصدة بالألوان
    function enhanceBalanceDisplay() {
        const balanceElements = document.querySelectorAll('[id*="balance"], [class*="balance"]');
        balanceElements.forEach(element => {
            const value = parseFloat(element.textContent.replace(/[^\d.-]/g, ''));
            if (!isNaN(value)) {
                if (value >= 0) {
                    element.classList.add('balance-positive');
                } else {
                    element.classList.add('balance-negative');
                }
            }
        });
    }

    // تحسين الجداول
    function enhanceInvoiceTables() {
        const tables = document.querySelectorAll('table');
        tables.forEach(table => {
            if (table.querySelector('thead')) {
                table.classList.add('invoice-table');
                
                // إضافة تأثيرات التمرير
                const rows = table.querySelectorAll('tbody tr');
                rows.forEach(row => {
                    row.addEventListener('mouseenter', function() {
                        this.style.backgroundColor = '#f8fafc';
                    });
                    row.addEventListener('mouseleave', function() {
                        this.style.backgroundColor = '';
                    });
                });
            }
        });
    }

    // تحسين الأزرار
    function enhanceButtons() {
        const printButtons = document.querySelectorAll('[onclick*="print"]');
        printButtons.forEach(button => {
            button.classList.add('print-button');
        });

        // إضافة تأثيرات للأزرار
        const allButtons = document.querySelectorAll('button, .btn');
        allButtons.forEach(button => {
            button.addEventListener('click', function(e) {
                // تأثير الضغط
                this.style.transform = 'scale(0.95)';
                setTimeout(() => {
                    this.style.transform = '';
                }, 150);
            });
        });
    }

    // تحسين النماذج
    function enhanceForms() {
        const inputs = document.querySelectorAll('input[type="text"], input[type="number"], input[type="email"], select, textarea');
        inputs.forEach(input => {
            input.classList.add('form-input-enhanced');
            
            // إضافة تأثيرات التركيز
            input.addEventListener('focus', function() {
                this.parentElement.classList.add('focused');
            });
            
            input.addEventListener('blur', function() {
                this.parentElement.classList.remove('focused');
            });
        });
    }

    // تحسين البطاقات
    function enhanceCards() {
        const cards = document.querySelectorAll('.card');
        cards.forEach(card => {
            card.classList.add('card-enhanced');
        });
    }

    // تحسين الأيقونات
    function enhanceIcons() {
        const icons = document.querySelectorAll('i.fas, i.far, i.fab');
        icons.forEach(icon => {
            icon.classList.add('icon-enhanced');
        });
    }

    // وظيفة عرض الرسائل التفاعلية
    function showToast(message, type = 'info', duration = 3000) {
        const toast = document.createElement('div');
        toast.className = `toast-message toast-${type}`;
        toast.innerHTML = `
            <div class="flex items-center">
                <div class="flex-shrink-0">
                    <i class="fas ${getToastIcon(type)} text-lg"></i>
                </div>
                <div class="mr-3">
                    <p class="text-sm font-medium text-gray-900">${message}</p>
                </div>
                <div class="mr-auto">
                    <button onclick="this.parentElement.parentElement.remove()" class="text-gray-400 hover:text-gray-600">
                        <i class="fas fa-times"></i>
                    </button>
                </div>
            </div>
        `;
        
        document.body.appendChild(toast);
        
        // إظهار الرسالة
        setTimeout(() => {
            toast.classList.add('show');
        }, 100);
        
        // إخفاء الرسالة تلقائياً
        setTimeout(() => {
            toast.classList.remove('show');
            setTimeout(() => {
                if (toast.parentElement) {
                    toast.remove();
                }
            }, 300);
        }, duration);
    }

    function getToastIcon(type) {
        switch(type) {
            case 'success': return 'fa-check-circle text-green-500';
            case 'error': return 'fa-exclamation-circle text-red-500';
            case 'warning': return 'fa-exclamation-triangle text-yellow-500';
            default: return 'fa-info-circle text-blue-500';
        }
    }

    // تحسين التنقل
    function enhanceNavigation() {
        const navLinks = document.querySelectorAll('.nav-link');
        navLinks.forEach(link => {
            link.addEventListener('mouseenter', function() {
                this.style.transform = 'translateY(-1px)';
            });
            
            link.addEventListener('mouseleave', function() {
                this.style.transform = '';
            });
        });
    }

    // تحسين تجربة الطباعة
    function enhancePrintExperience() {
        // إضافة مؤشر التحميل عند الطباعة
        const printButtons = document.querySelectorAll('[onclick*="print"]');
        printButtons.forEach(button => {
            const originalOnClick = button.getAttribute('onclick');
            button.setAttribute('onclick', `
                showLoadingOverlay();
                setTimeout(() => {
                    ${originalOnClick}
                    hideLoadingOverlay();
                }, 500);
            `);
        });
    }

    // عرض مؤشر التحميل
    function showLoadingOverlay() {
        const overlay = document.createElement('div');
        overlay.id = 'loading-overlay';
        overlay.className = 'loading-overlay';
        overlay.innerHTML = `
            <div class="text-center">
                <div class="loading-spinner mb-4"></div>
                <p class="text-gray-600 font-medium">جاري تحضير الطباعة...</p>
            </div>
        `;
        document.body.appendChild(overlay);
    }

    // إخفاء مؤشر التحميل
    function hideLoadingOverlay() {
        const overlay = document.getElementById('loading-overlay');
        if (overlay) {
            overlay.remove();
        }
    }

    // تحسين تجربة النماذج
    function enhanceFormExperience() {
        const forms = document.querySelectorAll('form');
        forms.forEach(form => {
            form.addEventListener('submit', function(e) {
                const submitButton = form.querySelector('button[type="submit"]');
                if (submitButton) {
                    submitButton.disabled = true;
                    submitButton.innerHTML = '<i class="fas fa-spinner fa-spin ml-2"></i> جاري الحفظ...';
                    
                    // إعادة تفعيل الزر بعد 5 ثوان في حالة عدم إعادة التوجيه
                    setTimeout(() => {
                        submitButton.disabled = false;
                        submitButton.innerHTML = submitButton.getAttribute('data-original-text') || 'حفظ';
                    }, 5000);
                }
            });
        });
    }

    // تحسين تجربة Select2
    function enhanceSelect2() {
        if (typeof $ !== 'undefined' && $.fn.select2) {
            $('.select2').select2({
                theme: 'default',
                width: '100%',
                placeholder: '-- اختر --',
                allowClear: true,
                language: {
                    noResults: function() {
                        return "لا توجد نتائج";
                    },
                    searching: function() {
                        return "جاري البحث...";
                    }
                }
            });
        }
    }

    // تطبيق جميع التحسينات
    enhanceBalanceDisplay();
    enhanceInvoiceTables();
    enhanceButtons();
    enhanceForms();
    enhanceCards();
    enhanceIcons();
    enhanceNavigation();
    enhancePrintExperience();
    enhanceFormExperience();
    enhanceSelect2();

    // إتاحة الوظائف عالمياً
    window.showToast = showToast;
    window.showLoadingOverlay = showLoadingOverlay;
    window.hideLoadingOverlay = hideLoadingOverlay;

    // عرض رسالة ترحيب
    setTimeout(() => {
        showToast('تم تحميل التحسينات بنجاح!', 'success', 2000);
    }, 1000);
});

// تحسين تجربة الأخطاء
window.addEventListener('error', function(e) {
    console.error('خطأ في التطبيق:', e.error);
    if (window.showToast) {
        showToast('حدث خطأ غير متوقع. يرجى المحاولة مرة أخرى.', 'error');
    }
});

// تحسين تجربة الشبكة
window.addEventListener('online', function() {
    if (window.showToast) {
        showToast('تم استعادة الاتصال بالإنترنت', 'success');
    }
});

window.addEventListener('offline', function() {
    if (window.showToast) {
        showToast('تم فقدان الاتصال بالإنترنت', 'warning');
    }
});
