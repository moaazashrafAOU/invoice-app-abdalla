<!DOCTYPE html>
<html lang="<?php echo e(str_replace('_', '-', app()->getLocale())); ?>" dir="rtl">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">
        <meta name="description" content="نظام إدارة الفواتير والعملاء - واجهة احترافية وعصرية">
        <meta name="keywords" content="فواتير, عملاء, إدارة, محاسبة, مبيعات">
        <meta name="author" content="Invoice Management System">

        <title><?php echo e(config('app.name', 'نظام إدارة الفواتير')); ?></title>

        <!-- Preload Critical Resources -->
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link rel="preconnect" href="https://cdnjs.cloudflare.com">

        <!-- Fonts -->
        <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@200;300;400;500;600;700;800;900&display=swap" rel="stylesheet">
        
        <!-- FontAwesome -->
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" integrity="sha512-iecdLmaskl7CVkqkXNQ/ZH/XLlvWZOJyj7Yy7tcenmpD1ypASozpmT/E0iPtmFIB46ZmdtAc9eNBvH0H/ZpiBw==" crossorigin="anonymous" referrerpolicy="no-referrer" />
        
        <!-- AOS Animation Library -->
        <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
        
        <!-- Favicon -->
        <link rel="icon" type="image/x-icon" href="<?php echo e(asset('favicon.ico')); ?>">
        
        <!-- Styles & Scripts -->
        <?php echo app('Illuminate\Foundation\Vite')(['resources/css/app.css', 'resources/js/app.js']); ?>
        
        <!-- Additional Styles -->
        <style>
            /* Loading Screen */
            .loading-screen {
                position: fixed;
                top: 0;
                left: 0;
                width: 100%;
                height: 100%;
                background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
                display: flex;
                justify-content: center;
                align-items: center;
                z-index: 9999;
                transition: opacity 0.5s ease-out;
            }
            
            .loading-spinner {
                width: 50px;
                height: 50px;
                border: 3px solid rgba(255, 255, 255, 0.3);
                border-radius: 50%;
                border-top-color: white;
                animation: spin 1s ease-in-out infinite;
            }
            
            @keyframes spin {
                to { transform: rotate(360deg); }
            }
            
            /* Smooth Scrolling */
            html {
                scroll-behavior: smooth;
            }
            
            /* Custom Scrollbar */
            ::-webkit-scrollbar {
                width: 8px;
            }
            
            ::-webkit-scrollbar-track {
                background: #f1f1f1;
            }
            
            ::-webkit-scrollbar-thumb {
                background: #c1c1c1;
                border-radius: 4px;
            }
            
            ::-webkit-scrollbar-thumb:hover {
                background: #a8a8a8;
            }
            
            /* Page Transitions */
            .page-transition {
                opacity: 0;
                transform: translateY(20px);
                transition: all 0.3s ease-out;
            }
            
            .page-transition.loaded {
                opacity: 1;
                transform: translateY(0);
            }
            
            /* Tooltip Styles */
            [data-tooltip] {
                position: relative;
            }
            
            [data-tooltip]:before {
                content: attr(data-tooltip);
                position: absolute;
                bottom: 100%;
                left: 50%;
                transform: translateX(-50%);
                background: rgba(0, 0, 0, 0.8);
                color: white;
                padding: 8px 12px;
                border-radius: 6px;
                font-size: 12px;
                white-space: nowrap;
                opacity: 0;
                pointer-events: none;
                transition: opacity 0.3s;
                z-index: 1000;
            }
            
            [data-tooltip]:hover:before {
                opacity: 1;
            }
            
            /* Print Styles */
            @media print {
                .no-print {
                    display: none !important;
                }
                
                body {
                    background: white !important;
                    color: black !important;
                }
                
                .card {
                    box-shadow: none !important;
                    border: 1px solid #ddd !important;
                }
            }
        </style>
        
        <?php echo $__env->yieldPushContent('styles'); ?>
    </head>
    <body class="font-cairo antialiased bg-neutral-50 text-neutral-900">
        <!-- Loading Screen -->
        <div id="loading-screen" class="loading-screen">
            <div class="text-center">
                <div class="loading-spinner mb-4"></div>
                <p class="text-white text-lg font-semibold">جاري التحميل...</p>
            </div>
        </div>
        
        <!-- Main Application -->
        <div id="app" class="min-h-screen page-transition">
            <!-- Navigation -->
            <?php echo $__env->make('layouts.navigation', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>

            <!-- Page Heading -->
            <?php if (! empty(trim($__env->yieldContent('header')))): ?>
                <header class="bg-white shadow-sm border-b border-neutral-200 no-print">
                    <div class="max-w-7xl mx-auto py-6 px-4 sm:px-6 lg:px-8">
                        <?php echo $__env->yieldContent('header'); ?>
                    </div>
                </header>
            <?php endif; ?>

            <!-- Page Content -->
            <main class="flex-1">
                <!-- Flash Messages -->
                <?php if(session('success')): ?>
                    <div class="alert-success" data-aos="fade-down">
                        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-4">
                            <div class="flex items-center gap-3 bg-secondary-50 border border-secondary-200 text-secondary-800 px-4 py-3 rounded-lg">
                                <i class="fas fa-check-circle text-secondary-600"></i>
                                <span><?php echo e(session('success')); ?></span>
                                <button onclick="this.parentElement.parentElement.parentElement.remove()" class="mr-auto text-secondary-600 hover:text-secondary-800">
                                    <i class="fas fa-times"></i>
                                </button>
                            </div>
                        </div>
                    </div>
                <?php endif; ?>

                <?php if(session('error')): ?>
                    <div class="alert-error" data-aos="fade-down">
                        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-4">
                            <div class="flex items-center gap-3 bg-error-50 border border-error-200 text-error-800 px-4 py-3 rounded-lg">
                                <i class="fas fa-exclamation-circle text-error-600"></i>
                                <span><?php echo e(session('error')); ?></span>
                                <button onclick="this.parentElement.parentElement.parentElement.remove()" class="mr-auto text-error-600 hover:text-error-800">
                                    <i class="fas fa-times"></i>
                                </button>
                            </div>
                        </div>
                    </div>
                <?php endif; ?>

                <?php if($errors->any()): ?>
                    <div class="alert-error" data-aos="fade-down">
                        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-4">
                            <div class="bg-error-50 border border-error-200 text-error-800 px-4 py-3 rounded-lg">
                                <div class="flex items-center gap-3 mb-2">
                                    <i class="fas fa-exclamation-triangle text-error-600"></i>
                                    <span class="font-semibold">يرجى تصحيح الأخطاء التالية:</span>
                                </div>
                                <ul class="list-disc list-inside space-y-1 mr-6">
                                    <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <li><?php echo e($error); ?></li>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                </ul>
                            </div>
                        </div>
                    </div>
                <?php endif; ?>

                <!-- Main Content -->
                <?php echo $__env->yieldContent('content'); ?>
            </main>

            <!-- Footer -->
            <footer class="bg-white border-t border-neutral-200 mt-auto no-print">
                <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                        <div>
                            <h3 class="text-lg font-bold text-neutral-900 mb-4">نظام إدارة الفواتير</h3>
                            <p class="text-neutral-600 text-sm">
                                نظام شامل ومتطور لإدارة الفواتير والعملاء مع واجهة عصرية وأدوات احترافية
                            </p>
                        </div>
                        <div>
                            <h4 class="text-md font-semibold text-neutral-900 mb-4">روابط سريعة</h4>
                            <ul class="space-y-2 text-sm">
                                <li><a href="<?php echo e(route('dashboard')); ?>" class="text-neutral-600 hover:text-primary-600 transition-colors">لوحة التحكم</a></li>
                                <li><a href="<?php echo e(route('invoices.index')); ?>" class="text-neutral-600 hover:text-primary-600 transition-colors">الفواتير</a></li>
                                <li><a href="<?php echo e(route('customers.index')); ?>" class="text-neutral-600 hover:text-primary-600 transition-colors">العملاء</a></li>
                            </ul>
                        </div>
                        <div>
                            <h4 class="text-md font-semibold text-neutral-900 mb-4">معلومات التواصل</h4>
                            <div class="space-y-2 text-sm text-neutral-600">
                                <div class="flex items-center gap-2">
                                    <i class="fas fa-envelope text-primary-500"></i>
                                    <span>info@invoicesystem.com</span>
                                </div>
                                <div class="flex items-center gap-2">
                                    <i class="fas fa-phone text-primary-500"></i>
                                    <span>+20 123 456 7890</span>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="border-t border-neutral-200 mt-8 pt-8 text-center">
                        <p class="text-sm text-neutral-500">
                            © <?php echo e(date('Y')); ?> نظام إدارة الفواتير. جميع الحقوق محفوظة.
                        </p>
                    </div>
                </div>
            </footer>
        </div>

        <!-- Back to Top Button -->
        <button id="back-to-top" class="fixed bottom-6 left-6 w-12 h-12 bg-primary-600 hover:bg-primary-700 text-white rounded-full shadow-lg opacity-0 invisible transition-all duration-300 z-50 no-print" data-tooltip="العودة للأعلى">
            <i class="fas fa-arrow-up"></i>
        </button>

        <!-- Scripts -->
        <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
        <script src="https://cdn.jsdelivr.net/npm/typed.js@2.0.12"></script>
        
        <script>
            document.addEventListener('DOMContentLoaded', function() {
                // Initialize AOS
                AOS.init({
                    duration: 800,
                    easing: 'ease-in-out',
                    once: true,
                    offset: 100
                });

                // Hide loading screen
                setTimeout(() => {
                    const loadingScreen = document.getElementById('loading-screen');
                    const app = document.getElementById('app');
                    
                    if (loadingScreen) {
                        loadingScreen.style.opacity = '0';
                        setTimeout(() => {
                            loadingScreen.style.display = 'none';
                            app.classList.add('loaded');
                        }, 500);
                    }
                }, 1000);

                // Initialize Typed.js for typing animation
                const typedElement = document.querySelector('[data-typed]');
                if (typedElement) {
                    const strings = typedElement.getAttribute('data-typed').split('|');
                    new Typed(typedElement, {
                        strings: strings,
                        typeSpeed: 50,
                        backSpeed: 30,
                        backDelay: 2000,
                        loop: true,
                        showCursor: true,
                        cursorChar: '|'
                    });
                }

                // Counter Animation
                const counters = document.querySelectorAll('[data-counter]');
                const observerOptions = {
                    threshold: 0.7
                };

                const counterObserver = new IntersectionObserver((entries) => {
                    entries.forEach(entry => {
                        if (entry.isIntersecting) {
                            const counter = entry.target;
                            const target = parseInt(counter.getAttribute('data-counter'));
                            const duration = parseInt(counter.getAttribute('data-duration')) * 1000 || 2000;
                            
                            animateCounter(counter, target, duration);
                            counterObserver.unobserve(counter);
                        }
                    });
                }, observerOptions);

                counters.forEach(counter => {
                    counterObserver.observe(counter);
                });

                function animateCounter(element, target, duration) {
                    let start = 0;
                    const increment = target / (duration / 16);
                    
                    const timer = setInterval(() => {
                        start += increment;
                        if (start >= target) {
                            element.textContent = target.toLocaleString();
                            clearInterval(timer);
                        } else {
                            element.textContent = Math.floor(start).toLocaleString();
                        }
                    }, 16);
                }

                // Back to Top Button
                const backToTopBtn = document.getElementById('back-to-top');
                
                window.addEventListener('scroll', () => {
                    if (window.pageYOffset > 300) {
                        backToTopBtn.classList.remove('opacity-0', 'invisible');
                        backToTopBtn.classList.add('opacity-100', 'visible');
                    } else {
                        backToTopBtn.classList.add('opacity-0', 'invisible');
                        backToTopBtn.classList.remove('opacity-100', 'visible');
                    }
                });

                backToTopBtn.addEventListener('click', () => {
                    window.scrollTo({
                        top: 0,
                        behavior: 'smooth'
                    });
                });

                // Auto-hide flash messages
                setTimeout(() => {
                    const alerts = document.querySelectorAll('.alert-success, .alert-error');
                    alerts.forEach(alert => {
                        alert.style.opacity = '0';
                        alert.style.transform = 'translateY(-20px)';
                        setTimeout(() => {
                            alert.remove();
                        }, 300);
                    });
                }, 5000);

                // Add loading states to forms
                const forms = document.querySelectorAll('form');
                forms.forEach(form => {
                    form.addEventListener('submit', function() {
                        const submitBtn = form.querySelector('button[type="submit"], input[type="submit"]');
                        if (submitBtn) {
                            const originalText = submitBtn.textContent || submitBtn.value;
                            submitBtn.disabled = true;
                            submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin mr-2"></i>جاري المعالجة...';
                            
                            // Re-enable after 10 seconds as fallback
                            setTimeout(() => {
                                submitBtn.disabled = false;
                                submitBtn.textContent = originalText;
                            }, 10000);
                        }
                    });
                });

                // Add ripple effect to buttons
                document.querySelectorAll('.btn, .nav-card, .card-stat').forEach(element => {
                    element.addEventListener('click', function(e) {
                        const ripple = document.createElement('span');
                        const rect = this.getBoundingClientRect();
                        const size = Math.max(rect.width, rect.height);
                        const x = e.clientX - rect.left - size / 2;
                        const y = e.clientY - rect.top - size / 2;
                        
                        ripple.style.width = ripple.style.height = size + 'px';
                        ripple.style.left = x + 'px';
                        ripple.style.top = y + 'px';
                        ripple.classList.add('ripple');
                        
                        this.appendChild(ripple);
                        
                        setTimeout(() => {
                            ripple.remove();
                        }, 600);
                    });
                });
            });

            // Global error handler
            window.addEventListener('error', function(e) {
                console.error('JavaScript Error:', e.error);
            });

            // Service Worker Registration (for PWA capabilities)
            if ('serviceWorker' in navigator) {
                window.addEventListener('load', function() {
                    navigator.serviceWorker.register('/sw.js')
                        .then(function(registration) {
                            console.log('SW registered: ', registration);
                        })
                        .catch(function(registrationError) {
                            console.log('SW registration failed: ', registrationError);
                        });
                });
            }
        </script>

        <?php echo $__env->yieldPushContent('scripts'); ?>
        <?php echo $__env->yieldContent('scripts'); ?>
    </body>
</html>

<?php /**PATH C:\Users\MOAAZ\Downloads\invoice-app-updated (1)\invoice-app\invoice-app\resources\views/layouts/app.blade.php ENDPATH**/ ?>