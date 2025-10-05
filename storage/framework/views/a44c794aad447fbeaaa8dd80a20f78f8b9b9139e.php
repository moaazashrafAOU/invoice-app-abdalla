<?php $__env->startSection('content'); ?>
<div class="min-h-screen bg-gray-100 py-8">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <!-- Header Section -->
        <div class="text-center mb-12">
            <h1 class="text-4xl font-bold text-gray-900 mb-4">
                <i class="fas fa-home text-primary mr-3"></i>
                مرحباً بك في نظام إدارة الفواتير
            </h1>
            <p class="text-xl text-gray-600 max-w-2xl mx-auto">
                نظام شامل لإدارة العملاء والفواتير والمبيعات بطريقة احترافية ومنظمة
            </p>
        </div>

        <!-- Navigation Cards Grid -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6 mb-12">
            <!-- Dashboard Card -->
            <a href="<?php echo e(route('dashboard')); ?>" class="nav-card group">
                <div class="text-center">
                    <div class="w-16 h-16 bg-primary-100 rounded-full flex items-center justify-center mx-auto mb-4 group-hover:bg-primary-200 transition-colors duration-200">
                        <i class="fas fa-chart-line text-2xl text-primary"></i>
                    </div>
                    <h3 class="text-lg font-semibold text-gray-900 mb-2">لوحة التحكم</h3>
                    <p class="text-gray-600 text-sm">عرض الإحصائيات والتقارير الشاملة</p>
                </div>
            </a>

            <!-- Customers Card -->
            <a href="<?php echo e(route('customers.index')); ?>" class="nav-card group">
                <div class="text-center">
                    <div class="w-16 h-16 bg-secondary-100 rounded-full flex items-center justify-center mx-auto mb-4 group-hover:bg-secondary-200 transition-colors duration-200">
                        <i class="fas fa-users text-2xl text-secondary"></i>
                    </div>
                    <h3 class="text-lg font-semibold text-gray-900 mb-2">إدارة العملاء</h3>
                    <p class="text-gray-600 text-sm">إضافة وتعديل بيانات العملاء</p>
                </div>
            </a>

            <!-- Invoices Card -->
            <a href="<?php echo e(route('invoices.index')); ?>" class="nav-card group">
                <div class="text-center">
                    <div class="w-16 h-16 bg-warning-100 rounded-full flex items-center justify-center mx-auto mb-4 group-hover:bg-warning-200 transition-colors duration-200">
                        <i class="fas fa-file-invoice text-2xl text-warning-600"></i>
                    </div>
                    <h3 class="text-lg font-semibold text-gray-900 mb-2">إدارة الفواتير</h3>
                    <p class="text-gray-600 text-sm">إنشاء وإدارة الفواتير</p>
                </div>
            </a>

            <!-- Create Invoice Card -->
            <a href="<?php echo e(route('invoices.create')); ?>" class="nav-card group">
                <div class="text-center">
                    <div class="w-16 h-16 bg-green-100 rounded-full flex items-center justify-center mx-auto mb-4 group-hover:bg-green-200 transition-colors duration-200">
                        <i class="fas fa-plus-circle text-2xl text-green-600"></i>
                    </div>
                    <h3 class="text-lg font-semibold text-gray-900 mb-2">فاتورة جديدة</h3>
                    <p class="text-gray-600 text-sm">إنشاء فاتورة جديدة بسرعة</p>
                </div>
            </a>

            <!-- Add Customer Card -->
            <a href="<?php echo e(route('customers.create')); ?>" class="nav-card group">
                <div class="text-center">
                    <div class="w-16 h-16 bg-blue-100 rounded-full flex items-center justify-center mx-auto mb-4 group-hover:bg-blue-200 transition-colors duration-200">
                        <i class="fas fa-user-plus text-2xl text-blue-600"></i>
                    </div>
                    <h3 class="text-lg font-semibold text-gray-900 mb-2">عميل جديد</h3>
                    <p class="text-gray-600 text-sm">إضافة عميل جديد للنظام</p>
                </div>
            </a>

            <!-- Reports Card -->
            <a href="<?php echo e(route('dashboard')); ?>" class="nav-card group">
                <div class="text-center">
                    <div class="w-16 h-16 bg-purple-100 rounded-full flex items-center justify-center mx-auto mb-4 group-hover:bg-purple-200 transition-colors duration-200">
                        <i class="fas fa-chart-bar text-2xl text-purple-600"></i>
                    </div>
                    <h3 class="text-lg font-semibold text-gray-900 mb-2">التقارير</h3>
                    <p class="text-gray-600 text-sm">تقارير المبيعات والأرباح</p>
                </div>
            </a>

            <!-- Settings Card -->
            <a href="<?php echo e(route('profile.edit')); ?>" class="nav-card group">
                <div class="text-center">
                    <div class="w-16 h-16 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-4 group-hover:bg-gray-200 transition-colors duration-200">
                        <i class="fas fa-cog text-2xl text-gray-600"></i>
                    </div>
                    <h3 class="text-lg font-semibold text-gray-900 mb-2">الإعدادات</h3>
                    <p class="text-gray-600 text-sm">إعدادات الحساب والنظام</p>
                </div>
            </a>

            <!-- Payments Card -->
            <a href="#" class="nav-card group">
                <div class="text-center">
                    <div class="w-16 h-16 bg-emerald-100 rounded-full flex items-center justify-center mx-auto mb-4 group-hover:bg-emerald-200 transition-colors duration-200">
                        <i class="fas fa-hand-holding-usd text-2xl text-emerald-600"></i>
                    </div>
                    <h3 class="text-lg font-semibold text-gray-900 mb-2">المدفوعات</h3>
                    <p class="text-gray-600 text-sm">إدارة المدفوعات والتحصيلات</p>
                </div>
            </a>
        </div>

        <!-- Quick Stats Section -->
        <div class="bg-white rounded-xl shadow-lg p-8">
            <h2 class="text-2xl font-bold text-gray-900 mb-6 text-center">
                <i class="fas fa-tachometer-alt text-primary mr-2"></i>
                نظرة سريعة
            </h2>
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                <!-- Total Customers -->
                <div class="text-center">
                    <div class="w-12 h-12 bg-secondary-100 rounded-full flex items-center justify-center mx-auto mb-3">
                        <i class="fas fa-users text-secondary"></i>
                    </div>
                    <div class="text-2xl font-bold text-gray-900"><?php echo e(\App\Models\Customer::count()); ?></div>
                    <div class="text-sm text-gray-600">إجمالي العملاء</div>
                </div>

                <!-- Total Invoices -->
                <div class="text-center">
                    <div class="w-12 h-12 bg-warning-100 rounded-full flex items-center justify-center mx-auto mb-3">
                        <i class="fas fa-file-invoice text-warning-600"></i>
                    </div>
                    <div class="text-2xl font-bold text-gray-900"><?php echo e(\App\Models\Invoice::count()); ?></div>
                    <div class="text-sm text-gray-600">إجمالي الفواتير</div>
                </div>

                <!-- Total Sales -->
                <div class="text-center">
                    <div class="w-12 h-12 bg-primary-100 rounded-full flex items-center justify-center mx-auto mb-3">
                        <i class="fas fa-coins text-primary"></i>
                    </div>
                    <div class="text-2xl font-bold text-gray-900"><?php echo e(number_format(\App\Models\Invoice::sum('total'), 0)); ?></div>
                    <div class="text-sm text-gray-600">إجمالي المبيعات (جنيه)</div>
                </div>

                <!-- This Month -->
                <div class="text-center">
                    <div class="w-12 h-12 bg-green-100 rounded-full flex items-center justify-center mx-auto mb-3">
                        <i class="fas fa-calendar-alt text-green-600"></i>
                    </div>
                    <div class="text-2xl font-bold text-gray-900"><?php echo e(\App\Models\Invoice::whereMonth('created_at', now()->month)->count()); ?></div>
                    <div class="text-sm text-gray-600">فواتير هذا الشهر</div>
                </div>
            </div>
        </div>

        <!-- Footer -->
        <div class="text-center mt-12 text-gray-500">
            <p>&copy; <?php echo e(date('Y')); ?> نظام إدارة الفواتير. جميع الحقوق محفوظة.</p>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>


<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH F:\ABDALLA\invoice-app-final-updated\invoice-app-redesigned\resources\views/home.blade.php ENDPATH**/ ?>