<?php $__env->startSection('content'); ?>
<div class="min-h-screen bg-gray-100 py-8">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <!-- Header Section -->
        <div class="mb-8">
            <div class="flex items-center justify-between">
                <div>
                    <h1 class="text-3xl font-bold text-gray-900 flex items-center gap-3">
                        <i class="fas fa-chart-line text-primary"></i>
                        لوحة التحكم
                    </h1>
                    <p class="text-gray-600 mt-2">نظرة شاملة على أداء النشاط التجاري</p>
                </div>
                <div class="text-right">
                    <p class="text-sm text-gray-500">آخر تحديث</p>
                    <p class="text-lg font-semibold text-gray-900"><?php echo e(now()->format('Y-m-d H:i')); ?></p>
                </div>
            </div>
        </div>

        <!-- Statistics Cards -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
            <!-- العملاء -->
            <div class="card-stat">
                <div class="w-12 h-12 bg-primary-100 rounded-full flex items-center justify-center mb-4">
                    <i class="fas fa-users text-2xl text-primary"></i>
                </div>
                <h5 class="text-gray-500 text-sm mb-1">عدد العملاء</h5>
                <h2 class="text-primary font-bold text-3xl"><?php echo e($totalCustomers); ?></h2>
                <div class="mt-2 flex items-center text-xs">
                    <i class="fas fa-arrow-up text-green-500 mr-1"></i>
                    <span class="text-green-500">نشط</span>
                </div>
            </div>

            <!-- الفواتير -->
            <div class="card-stat">
                <div class="w-12 h-12 bg-secondary-100 rounded-full flex items-center justify-center mb-4">
                    <i class="fas fa-file-invoice text-2xl text-secondary"></i>
                </div>
                <h5 class="text-gray-500 text-sm mb-1">عدد الفواتير</h5>
                <h2 class="text-secondary font-bold text-3xl"><?php echo e($totalInvoices); ?></h2>
                <div class="mt-2 flex items-center text-xs">
                    <i class="fas fa-calendar text-gray-400 mr-1"></i>
                    <span class="text-gray-500">إجمالي</span>
                </div>
            </div>

            <!-- المبيعات -->
            <div class="card-stat">
                <div class="w-12 h-12 bg-green-100 rounded-full flex items-center justify-center mb-4">
                    <i class="fas fa-coins text-2xl text-green-600"></i>
                </div>
                <h5 class="text-gray-500 text-sm mb-1">إجمالي المبيعات</h5>
                <h2 class="text-green-600 font-bold text-2xl"><?php echo e(number_format($totalSales, 0)); ?></h2>
                <p class="text-xs text-gray-500 mt-1">جنيه مصري</p>
            </div>

            <!-- المديونية -->
            <div class="card-stat">
                <div class="w-12 h-12 bg-warning-100 rounded-full flex items-center justify-center mb-4">
                    <i class="fas fa-hand-holding-usd text-2xl text-warning-600"></i>
                </div>
                <h5 class="text-gray-500 text-sm mb-1">إجمالي المديونية</h5>
                <h2 class="text-warning-600 font-bold text-2xl"><?php echo e(number_format($totalDebt, 0)); ?></h2>
                <p class="text-xs text-gray-500 mt-1">جنيه مصري</p>
            </div>
        </div>

        <!-- Charts and Analytics Section -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-8">
            <!-- Sales Chart -->
            <div class="card">
                <div class="flex items-center justify-between mb-6">
                    <h3 class="text-xl font-bold text-gray-900 flex items-center gap-2">
                        <i class="fas fa-chart-bar text-primary"></i>
                        المبيعات الشهرية
                    </h3>
                    <div class="flex items-center text-sm text-gray-500">
                        <i class="fas fa-calendar-alt mr-1"></i>
                        آخر 12 شهر
                    </div>
                </div>
                <div class="relative h-80">
                    <canvas id="salesChart" class="w-full h-full"></canvas>
                </div>
            </div>

            <!-- Recent Activity -->
            <div class="card">
                <div class="flex items-center justify-between mb-6">
                    <h3 class="text-xl font-bold text-gray-900 flex items-center gap-2">
                        <i class="fas fa-clock text-secondary"></i>
                        النشاط الأخير
                    </h3>
                    <a href="<?php echo e(route('invoices.index')); ?>" class="text-primary hover:text-primary-600 text-sm font-medium">
                        عرض الكل
                    </a>
                </div>
                <div class="space-y-4">
                    <?php $__empty_1 = true; $__currentLoopData = \App\Models\Invoice::latest()->take(5)->get(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $invoice): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <div class="flex items-center justify-between p-3 bg-gray-50 rounded-lg">
                        <div class="flex items-center gap-3">
                            <div class="w-8 h-8 bg-primary-100 rounded-full flex items-center justify-center">
                                <i class="fas fa-file-invoice text-primary text-sm"></i>
                            </div>
                            <div>
                                <p class="font-medium text-gray-900">فاتورة #<?php echo e($invoice->id); ?></p>
                                <p class="text-sm text-gray-500"><?php echo e($invoice->customer->name ?? 'عميل محذوف'); ?></p>
                            </div>
                        </div>
                        <div class="text-right">
                            <p class="font-semibold text-gray-900"><?php echo e(number_format($invoice->total, 0)); ?> ج.م</p>
                            <p class="text-xs text-gray-500"><?php echo e($invoice->created_at->diffForHumans()); ?></p>
                        </div>
                    </div>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <div class="text-center py-8 text-gray-500">
                        <i class="fas fa-inbox text-4xl mb-4"></i>
                        <p>لا توجد فواتير حتى الآن</p>
                    </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <!-- Quick Actions -->
        <div class="card">
            <div class="flex items-center justify-between mb-6">
                <h3 class="text-xl font-bold text-gray-900 flex items-center gap-2">
                    <i class="fas fa-bolt text-warning-600"></i>
                    الإجراءات السريعة
                </h3>
            </div>
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
                <a href="<?php echo e(route('invoices.create')); ?>" class="btn-primary justify-center">
                    <i class="fas fa-plus"></i>
                    فاتورة جديدة
                </a>
                <a href="<?php echo e(route('customers.create')); ?>" class="btn-secondary justify-center">
                    <i class="fas fa-user-plus"></i>
                    عميل جديد
                </a>
                <a href="<?php echo e(route('customers.index')); ?>" class="btn-warning justify-center">
                    <i class="fas fa-users"></i>
                    إدارة العملاء
                </a>
                <a href="<?php echo e(route('invoices.index')); ?>" class="bg-purple-500 hover:bg-purple-600 text-white px-4 py-2 rounded-lg shadow flex items-center gap-2 justify-center transition-colors duration-200">
                    <i class="fas fa-file-invoice"></i>
                    إدارة الفواتير
                </a>
            </div>
        </div>

        <!-- Performance Indicators -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mt-8">
            <!-- This Month Performance -->
            <div class="card text-center">
                <div class="w-16 h-16 bg-blue-100 rounded-full flex items-center justify-center mx-auto mb-4">
                    <i class="fas fa-calendar-check text-2xl text-blue-600"></i>
                </div>
                <h4 class="text-lg font-semibold text-gray-900 mb-2">هذا الشهر</h4>
                <div class="space-y-2">
                    <div class="flex justify-between">
                        <span class="text-gray-600">الفواتير:</span>
                        <span class="font-semibold"><?php echo e(\App\Models\Invoice::whereMonth('created_at', now()->month)->count()); ?></span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-gray-600">المبيعات:</span>
                        <span class="font-semibold"><?php echo e(number_format(\App\Models\Invoice::whereMonth('created_at', now()->month)->sum('total'), 0)); ?> ج.م</span>
                    </div>
                </div>
            </div>

            <!-- Average Invoice -->
            <div class="card text-center">
                <div class="w-16 h-16 bg-green-100 rounded-full flex items-center justify-center mx-auto mb-4">
                    <i class="fas fa-calculator text-2xl text-green-600"></i>
                </div>
                <h4 class="text-lg font-semibold text-gray-900 mb-2">متوسط الفاتورة</h4>
                <div class="text-2xl font-bold text-green-600">
                    <?php echo e($totalInvoices > 0 ? number_format($totalSales / $totalInvoices, 0) : 0); ?> ج.م
                </div>
                <p class="text-sm text-gray-500 mt-2">لكل فاتورة</p>
            </div>

            <!-- Customer Growth -->
            <div class="card text-center">
                <div class="w-16 h-16 bg-purple-100 rounded-full flex items-center justify-center mx-auto mb-4">
                    <i class="fas fa-chart-line text-2xl text-purple-600"></i>
                </div>
                <h4 class="text-lg font-semibold text-gray-900 mb-2">نمو العملاء</h4>
                <div class="text-2xl font-bold text-purple-600">
                    +<?php echo e(\App\Models\Customer::whereMonth('created_at', now()->month)->count()); ?>

                </div>
                <p class="text-sm text-gray-500 mt-2">عميل جديد هذا الشهر</p>
            </div>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('scripts'); ?>
<script>
document.addEventListener('DOMContentLoaded', function() {
    const ctx = document.getElementById('salesChart').getContext('2d');
    const salesChart = new Chart(ctx, {
        type: 'bar',
        data: {
            labels: <?php echo json_encode($months, 15, 512) ?>,
            datasets: [{
                label: 'المبيعات (جنيه)',
                data: <?php echo json_encode($sales, 15, 512) ?>,
                backgroundColor: 'rgba(59, 130, 246, 0.8)',
                borderColor: 'rgba(59, 130, 246, 1)',
                borderWidth: 2,
                borderRadius: 8,
                borderSkipped: false,
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    display: false
                },
                tooltip: {
                    backgroundColor: 'rgba(0, 0, 0, 0.8)',
                    titleColor: 'white',
                    bodyColor: 'white',
                    borderColor: 'rgba(59, 130, 246, 1)',
                    borderWidth: 1,
                    cornerRadius: 8,
                    callbacks: {
                        label: function(context) {
                            return 'المبيعات: ' + context.parsed.y.toLocaleString() + ' ج.م';
                        }
                    }
                }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    grid: {
                        color: 'rgba(0, 0, 0, 0.1)',
                    },
                    ticks: {
                        callback: function(value) {
                            return value.toLocaleString() + ' ج.م';
                        }
                    }
                },
                x: {
                    grid: {
                        display: false,
                    }
                }
            },
            interaction: {
                intersect: false,
                mode: 'index',
            },
            animation: {
                duration: 1000,
                easing: 'easeInOutQuart'
            }
        }
    });
});
</script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH F:\ABDALLA\invoice-app-final-updated\invoice-app-redesigned\resources\views/dashboard.blade.php ENDPATH**/ ?>