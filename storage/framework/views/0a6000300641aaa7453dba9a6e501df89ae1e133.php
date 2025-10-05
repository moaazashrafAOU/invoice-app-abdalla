<?php $__env->startSection('content'); ?>
<!-- Hero Section with Animated Background -->
<div class="relative min-h-screen bg-gradient-hero overflow-hidden">
    <!-- Animated Background Elements -->
    <div class="absolute inset-0 opacity-10">
        <div class="absolute top-10 left-10 w-72 h-72 bg-white rounded-full mix-blend-multiply filter blur-xl animate-float"></div>
        <div class="absolute top-0 right-4 w-72 h-72 bg-secondary-300 rounded-full mix-blend-multiply filter blur-xl animate-float" style="animation-delay: 2s;"></div>
        <div class="absolute -bottom-8 left-20 w-72 h-72 bg-warning-300 rounded-full mix-blend-multiply filter blur-xl animate-float" style="animation-delay: 4s;"></div>
    </div>
    
    <!-- Hero Content -->
    <div class="relative z-10 flex items-center justify-center min-h-screen">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
            <!-- Main Title with Typing Animation -->
            <div class="mb-8" data-aos="fade-down" data-aos-duration="1000">
                <h1 class="text-5xl md:text-7xl font-bold text-white mb-6">
                    نظام إدارة 
                    <span class="text-gradient bg-gradient-to-r from-yellow-300 to-orange-300 bg-clip-text text-transparent">
                        الفواتير
                    </span>
                </h1>
                <div class="text-xl md:text-2xl text-white/90 font-light">
                    <span data-typed="إدارة احترافية للفواتير والعملاء|تتبع المبيعات والمديونيات|تقارير مفصلة وإحصائيات دقيقة|واجهة عصرية وسهلة الاستخدام"></span>
                </div>
            </div>
            
            <!-- CTA Buttons -->
            <div class="flex flex-col sm:flex-row gap-4 justify-center mb-16" data-aos="fade-up" data-aos-delay="500">
                <a href="<?php echo e(route('dashboard')); ?>" class="btn-primary text-lg px-8 py-4 group">
                    <i class="fas fa-chart-line group-hover:animate-bounce"></i>
                    لوحة التحكم
                </a>
                <a href="<?php echo e(route('invoices.create')); ?>" class="btn bg-white/20 backdrop-blur-md text-white border-2 border-white/30 hover:bg-white hover:text-primary-600 text-lg px-8 py-4 group">
                    <i class="fas fa-plus group-hover:rotate-90 transition-transform duration-300"></i>
                    فاتورة جديدة
                </a>
            </div>
            
            <!-- Statistics Cards -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 max-w-4xl mx-auto" data-aos="fade-up" data-aos-delay="800">
                <div class="glass rounded-2xl p-6 text-center">
                    <div class="text-3xl font-bold text-white mb-2" data-counter="<?php echo e(\App\Models\Customer::count()); ?>" data-duration="2">0</div>
                    <div class="text-white/80">عميل نشط</div>
                </div>
                <div class="glass rounded-2xl p-6 text-center">
                    <div class="text-3xl font-bold text-white mb-2" data-counter="<?php echo e(\App\Models\Invoice::count()); ?>" data-duration="2">0</div>
                    <div class="text-white/80">فاتورة مُصدرة</div>
                </div>
                <div class="glass rounded-2xl p-6 text-center">
                    <div class="text-3xl font-bold text-white mb-2" data-counter="<?php echo e(intval(\App\Models\Invoice::sum('total'))); ?>" data-duration="3">0</div>
                    <div class="text-white/80">جنيه مبيعات</div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Scroll Indicator -->
    <div class="absolute bottom-8 left-1/2 transform -translate-x-1/2 animate-bounce">
        <a href="#features" class="text-white/70 hover:text-white transition-colors">
            <i class="fas fa-chevron-down text-2xl"></i>
        </a>
    </div>
</div>

<!-- Features Section -->
<section id="features" class="py-20 bg-neutral-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <!-- Section Header -->
        <div class="text-center mb-16" data-aos="fade-up">
            <h2 class="text-4xl font-bold text-neutral-900 mb-4">
                <i class="fas fa-star text-warning-500 mr-3"></i>
                المميزات الرئيسية
            </h2>
            <p class="text-xl text-neutral-600 max-w-3xl mx-auto">
                نظام شامل ومتطور لإدارة الفواتير والعملاء مع واجهة عصرية وأدوات احترافية
            </p>
        </div>
        
        <!-- Features Grid -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            <!-- Feature 1 -->
            <div class="nav-card group" data-aos="fade-up" data-aos-delay="100">
                <div class="w-16 h-16 bg-gradient-primary rounded-2xl flex items-center justify-center mb-6 group-hover:scale-110 transition-transform duration-300">
                    <i class="fas fa-file-invoice text-2xl text-white"></i>
                </div>
                <h3 class="text-xl font-bold text-neutral-900 mb-3">إدارة الفواتير</h3>
                <p class="text-neutral-600 mb-4">إنشاء وتعديل الفواتير بسهولة مع إمكانية الطباعة والتصدير</p>
                <div class="flex items-center text-primary-600 font-semibold group-hover:translate-x-2 transition-transform duration-300">
                    <span>تعرف أكثر</span>
                    <i class="fas fa-arrow-left mr-2"></i>
                </div>
            </div>
            
            <!-- Feature 2 -->
            <div class="nav-card group" data-aos="fade-up" data-aos-delay="200">
                <div class="w-16 h-16 bg-gradient-secondary rounded-2xl flex items-center justify-center mb-6 group-hover:scale-110 transition-transform duration-300">
                    <i class="fas fa-users text-2xl text-white"></i>
                </div>
                <h3 class="text-xl font-bold text-neutral-900 mb-3">إدارة العملاء</h3>
                <p class="text-neutral-600 mb-4">قاعدة بيانات شاملة للعملاء مع تتبع المديونيات والمدفوعات</p>
                <div class="flex items-center text-secondary-600 font-semibold group-hover:translate-x-2 transition-transform duration-300">
                    <span>تعرف أكثر</span>
                    <i class="fas fa-arrow-left mr-2"></i>
                </div>
            </div>
            
            <!-- Feature 3 -->
            <div class="nav-card group" data-aos="fade-up" data-aos-delay="300">
                <div class="w-16 h-16 bg-gradient-to-br from-warning-500 to-warning-600 rounded-2xl flex items-center justify-center mb-6 group-hover:scale-110 transition-transform duration-300">
                    <i class="fas fa-chart-bar text-2xl text-white"></i>
                </div>
                <h3 class="text-xl font-bold text-neutral-900 mb-3">التقارير والإحصائيات</h3>
                <p class="text-neutral-600 mb-4">تقارير مفصلة ورسوم بيانية لتتبع الأداء والمبيعات</p>
                <div class="flex items-center text-warning-600 font-semibold group-hover:translate-x-2 transition-transform duration-300">
                    <span>تعرف أكثر</span>
                    <i class="fas fa-arrow-left mr-2"></i>
                </div>
            </div>
            
            <!-- Feature 4 -->
            <div class="nav-card group" data-aos="fade-up" data-aos-delay="400">
                <div class="w-16 h-16 bg-gradient-to-br from-purple-500 to-purple-600 rounded-2xl flex items-center justify-center mb-6 group-hover:scale-110 transition-transform duration-300">
                    <i class="fas fa-print text-2xl text-white"></i>
                </div>
                <h3 class="text-xl font-bold text-neutral-900 mb-3">الطباعة والتصدير</h3>
                <p class="text-neutral-600 mb-4">طباعة احترافية للفواتير مع إمكانية التصدير بصيغ متعددة</p>
                <div class="flex items-center text-purple-600 font-semibold group-hover:translate-x-2 transition-transform duration-300">
                    <span>تعرف أكثر</span>
                    <i class="fas fa-arrow-left mr-2"></i>
                </div>
            </div>
            
            <!-- Feature 5 -->
            <div class="nav-card group" data-aos="fade-up" data-aos-delay="500">
                <div class="w-16 h-16 bg-gradient-to-br from-pink-500 to-pink-600 rounded-2xl flex items-center justify-center mb-6 group-hover:scale-110 transition-transform duration-300">
                    <i class="fas fa-mobile-alt text-2xl text-white"></i>
                </div>
                <h3 class="text-xl font-bold text-neutral-900 mb-3">تصميم متجاوب</h3>
                <p class="text-neutral-600 mb-4">واجهة متجاوبة تعمل بسلاسة على جميع الأجهزة</p>
                <div class="flex items-center text-pink-600 font-semibold group-hover:translate-x-2 transition-transform duration-300">
                    <span>تعرف أكثر</span>
                    <i class="fas fa-arrow-left mr-2"></i>
                </div>
            </div>
            
            <!-- Feature 6 -->
            <div class="nav-card group" data-aos="fade-up" data-aos-delay="600">
                <div class="w-16 h-16 bg-gradient-to-br from-indigo-500 to-indigo-600 rounded-2xl flex items-center justify-center mb-6 group-hover:scale-110 transition-transform duration-300">
                    <i class="fas fa-shield-alt text-2xl text-white"></i>
                </div>
                <h3 class="text-xl font-bold text-neutral-900 mb-3">الأمان والحماية</h3>
                <p class="text-neutral-600 mb-4">نظام آمن ومحمي لضمان سرية البيانات والمعلومات</p>
                <div class="flex items-center text-indigo-600 font-semibold group-hover:translate-x-2 transition-transform duration-300">
                    <span>تعرف أكثر</span>
                    <i class="fas fa-arrow-left mr-2"></i>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Quick Navigation Section -->
<section class="py-20 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <!-- Section Header -->
        <div class="text-center mb-16" data-aos="fade-up">
            <h2 class="text-4xl font-bold text-neutral-900 mb-4">
                <i class="fas fa-rocket text-primary-500 mr-3"></i>
                ابدأ الآن
            </h2>
            <p class="text-xl text-neutral-600 max-w-3xl mx-auto">
                اختر القسم الذي تريد الوصول إليه مباشرة
            </p>
        </div>
        
        <!-- Navigation Cards -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
            <!-- Dashboard Card -->
            <a href="<?php echo e(route('dashboard')); ?>" class="nav-card group text-center" data-aos="zoom-in" data-aos-delay="100">
                <div class="w-20 h-20 bg-gradient-primary rounded-full flex items-center justify-center mx-auto mb-6 group-hover:scale-110 transition-transform duration-300">
                    <i class="fas fa-chart-line text-3xl text-white"></i>
                </div>
                <h3 class="text-xl font-bold text-neutral-900 mb-3">لوحة التحكم</h3>
                <p class="text-neutral-600 mb-4">نظرة شاملة على الإحصائيات والأداء</p>
                <div class="inline-flex items-center text-primary-600 font-semibold">
                    <span>دخول</span>
                    <i class="fas fa-arrow-left mr-2 group-hover:translate-x-1 transition-transform duration-300"></i>
                </div>
            </a>
            
            <!-- Invoices Card -->
            <a href="<?php echo e(route('invoices.index')); ?>" class="nav-card group text-center" data-aos="zoom-in" data-aos-delay="200">
                <div class="w-20 h-20 bg-gradient-secondary rounded-full flex items-center justify-center mx-auto mb-6 group-hover:scale-110 transition-transform duration-300">
                    <i class="fas fa-file-invoice text-3xl text-white"></i>
                </div>
                <h3 class="text-xl font-bold text-neutral-900 mb-3">إدارة الفواتير</h3>
                <p class="text-neutral-600 mb-4">إنشاء وتعديل ومتابعة الفواتير</p>
                <div class="inline-flex items-center text-secondary-600 font-semibold">
                    <span>دخول</span>
                    <i class="fas fa-arrow-left mr-2 group-hover:translate-x-1 transition-transform duration-300"></i>
                </div>
            </a>
            
            <!-- Customers Card -->
            <a href="<?php echo e(route('customers.index')); ?>" class="nav-card group text-center" data-aos="zoom-in" data-aos-delay="300">
                <div class="w-20 h-20 bg-gradient-to-br from-warning-500 to-warning-600 rounded-full flex items-center justify-center mx-auto mb-6 group-hover:scale-110 transition-transform duration-300">
                    <i class="fas fa-users text-3xl text-white"></i>
                </div>
                <h3 class="text-xl font-bold text-neutral-900 mb-3">إدارة العملاء</h3>
                <p class="text-neutral-600 mb-4">قاعدة بيانات العملاء والمديونيات</p>
                <div class="inline-flex items-center text-warning-600 font-semibold">
                    <span>دخول</span>
                    <i class="fas fa-arrow-left mr-2 group-hover:translate-x-1 transition-transform duration-300"></i>
                </div>
            </a>
            
            <!-- New Invoice Card -->
            <a href="<?php echo e(route('invoices.create')); ?>" class="nav-card group text-center" data-aos="zoom-in" data-aos-delay="400">
                <div class="w-20 h-20 bg-gradient-to-br from-purple-500 to-purple-600 rounded-full flex items-center justify-center mx-auto mb-6 group-hover:scale-110 transition-transform duration-300">
                    <i class="fas fa-plus text-3xl text-white"></i>
                </div>
                <h3 class="text-xl font-bold text-neutral-900 mb-3">فاتورة جديدة</h3>
                <p class="text-neutral-600 mb-4">إنشاء فاتورة جديدة بسرعة</p>
                <div class="inline-flex items-center text-purple-600 font-semibold">
                    <span>إنشاء</span>
                    <i class="fas fa-arrow-left mr-2 group-hover:translate-x-1 transition-transform duration-300"></i>
                </div>
            </a>
        </div>
    </div>
</section>

<!-- Recent Activity Section -->
<section class="py-20 bg-neutral-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-12">
            <!-- Recent Invoices -->
            <div class="card" data-aos="fade-right">
                <div class="flex items-center justify-between mb-6">
                    <h3 class="text-2xl font-bold text-neutral-900 flex items-center gap-3">
                        <i class="fas fa-clock text-primary-500"></i>
                        آخر الفواتير
                    </h3>
                    <a href="<?php echo e(route('invoices.index')); ?>" class="text-primary-600 hover:text-primary-700 font-semibold">
                        عرض الكل
                    </a>
                </div>
                
                <div class="space-y-4">
                    <?php $__empty_1 = true; $__currentLoopData = \App\Models\Invoice::latest()->take(5)->get(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $invoice): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <div class="flex items-center justify-between p-4 bg-neutral-50 rounded-xl hover:bg-neutral-100 transition-colors duration-200">
                        <div class="flex items-center gap-4">
                            <div class="w-12 h-12 bg-primary-100 rounded-full flex items-center justify-center">
                                <i class="fas fa-file-invoice text-primary-600"></i>
                            </div>
                            <div>
                                <p class="font-semibold text-neutral-900">فاتورة #<?php echo e($invoice->id); ?></p>
                                <p class="text-sm text-neutral-600"><?php echo e($invoice->customer->name ?? 'عميل محذوف'); ?></p>
                            </div>
                        </div>
                        <div class="text-right">
                            <p class="font-bold text-neutral-900"><?php echo e(number_format($invoice->total, 0)); ?> ج.م</p>
                            <p class="text-xs text-neutral-500"><?php echo e($invoice->created_at->diffForHumans()); ?></p>
                        </div>
                    </div>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <div class="text-center py-12 text-neutral-500">
                        <i class="fas fa-inbox text-4xl mb-4"></i>
                        <p>لا توجد فواتير حتى الآن</p>
                        <a href="<?php echo e(route('invoices.create')); ?>" class="btn-primary mt-4 inline-flex">
                            <i class="fas fa-plus"></i>
                            إنشاء فاتورة جديدة
                        </a>
                    </div>
                    <?php endif; ?>
                </div>
            </div>
            
            <!-- Quick Stats -->
            <div class="card" data-aos="fade-left">
                <h3 class="text-2xl font-bold text-neutral-900 mb-6 flex items-center gap-3">
                    <i class="fas fa-chart-pie text-secondary-500"></i>
                    إحصائيات سريعة
                </h3>
                
                <div class="space-y-6">
                    <!-- This Month -->
                    <div class="flex items-center justify-between p-4 bg-gradient-to-r from-primary-50 to-primary-100 rounded-xl">
                        <div class="flex items-center gap-4">
                            <div class="w-12 h-12 bg-primary-500 rounded-full flex items-center justify-center">
                                <i class="fas fa-calendar-alt text-white"></i>
                            </div>
                            <div>
                                <p class="font-semibold text-neutral-900">هذا الشهر</p>
                                <p class="text-sm text-neutral-600">المبيعات والفواتير</p>
                            </div>
                        </div>
                        <div class="text-right">
                            <p class="font-bold text-primary-600" data-counter="<?php echo e(\App\Models\Invoice::whereMonth('created_at', now()->month)->count()); ?>">0</p>
                            <p class="text-xs text-neutral-500">فاتورة</p>
                        </div>
                    </div>
                    
                    <!-- Average Invoice -->
                    <div class="flex items-center justify-between p-4 bg-gradient-to-r from-secondary-50 to-secondary-100 rounded-xl">
                        <div class="flex items-center gap-4">
                            <div class="w-12 h-12 bg-secondary-500 rounded-full flex items-center justify-center">
                                <i class="fas fa-calculator text-white"></i>
                            </div>
                            <div>
                                <p class="font-semibold text-neutral-900">متوسط الفاتورة</p>
                                <p class="text-sm text-neutral-600">القيمة المتوسطة</p>
                            </div>
                        </div>
                        <div class="text-right">
                            <p class="font-bold text-secondary-600" data-counter="<?php echo e(\App\Models\Invoice::count() > 0 ? intval(\App\Models\Invoice::sum('total') / \App\Models\Invoice::count()) : 0); ?>">0</p>
                            <p class="text-xs text-neutral-500">جنيه</p>
                        </div>
                    </div>
                    
                    <!-- Customer Growth -->
                    <div class="flex items-center justify-between p-4 bg-gradient-to-r from-warning-50 to-warning-100 rounded-xl">
                        <div class="flex items-center gap-4">
                            <div class="w-12 h-12 bg-warning-500 rounded-full flex items-center justify-center">
                                <i class="fas fa-user-plus text-white"></i>
                            </div>
                            <div>
                                <p class="font-semibold text-neutral-900">عملاء جدد</p>
                                <p class="text-sm text-neutral-600">هذا الشهر</p>
                            </div>
                        </div>
                        <div class="text-right">
                            <p class="font-bold text-warning-600" data-counter="<?php echo e(\App\Models\Customer::whereMonth('created_at', now()->month)->count()); ?>">0</p>
                            <p class="text-xs text-neutral-500">عميل</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Floating Action Button -->
<a href="<?php echo e(route('invoices.create')); ?>" class="fab" data-tooltip="إنشاء فاتورة جديدة">
    <i class="fas fa-plus"></i>
</a>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('scripts'); ?>
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Initialize particles background (optional)
    if (typeof particlesJS !== 'undefined') {
        particlesJS('particles-js', {
            particles: {
                number: { value: 50 },
                color: { value: '#ffffff' },
                opacity: { value: 0.1 },
                size: { value: 3 },
                move: { enable: true, speed: 1 }
            }
        });
    }
    
    // Smooth scroll for anchor links
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
        anchor.addEventListener('click', function (e) {
            e.preventDefault();
            const target = document.querySelector(this.getAttribute('href'));
            if (target) {
                target.scrollIntoView({
                    behavior: 'smooth',
                    block: 'start'
                });
            }
        });
    });
    
    // Add loading states to navigation cards
    document.querySelectorAll('.nav-card').forEach(card => {
        card.addEventListener('click', function() {
            const icon = this.querySelector('i');
            if (icon) {
                icon.className = 'fas fa-spinner fa-spin text-3xl text-white';
            }
        });
    });
});
</script>
<?php $__env->stopSection(); ?>


<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\Users\MOAAZ\Downloads\invoice-app-updated (1)\invoice-app\invoice-app\resources\views/home.blade.php ENDPATH**/ ?>