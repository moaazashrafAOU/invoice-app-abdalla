

<?php $__env->startSection('content'); ?>
<div class="container mx-auto max-w-7xl py-10 px-4">
    <h1 class="text-3xl font-bold mb-8 flex items-center gap-2">📊 لوحة التحكم</h1>

    <!-- الكروت -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
        <!-- العملاء -->
        <div class="bg-white shadow-lg rounded-xl p-5 flex flex-col items-center">
            <i class="fas fa-users text-3xl text-primary mb-2"></i>
            <h5 class="text-gray-500">عدد العملاء</h5>
            <h2 class="text-primary font-bold text-2xl"><?php echo e($totalCustomers); ?></h2>
        </div>

        <!-- الفواتير -->
        <div class="bg-white shadow-lg rounded-xl p-5 flex flex-col items-center">
            <i class="fas fa-file-invoice text-3xl text-secondary mb-2"></i>
            <h5 class="text-gray-500">عدد الفواتير</h5>
            <h2 class="text-secondary font-bold text-2xl"><?php echo e($totalInvoices); ?></h2>
        </div>

        <!-- المبيعات -->
        <div class="bg-white shadow-lg rounded-xl p-5 flex flex-col items-center">
            <i class="fas fa-coins text-3xl text-red-500 mb-2"></i>
            <h5 class="text-gray-500">إجمالي المبيعات</h5>
            <h2 class="text-red-600 font-bold text-2xl"><?php echo e(number_format($totalSales, 2)); ?> ج.م</h2>
        </div>

        <!-- المديونية -->
        <div class="bg-white shadow-lg rounded-xl p-5 flex flex-col items-center">
            <i class="fas fa-hand-holding-usd text-3xl text-yellow-500 mb-2"></i>
            <h5 class="text-gray-500">إجمالي المديونية</h5>
            <h2 class="text-yellow-600 font-bold text-2xl"><?php echo e(number_format($totalDebt, 2)); ?> ج.م</h2>
        </div>
    </div>

    <!-- Chart -->
    <div class="bg-white shadow-lg rounded-xl p-6 mt-10">
        <h5 class="text-lg font-bold mb-4">📈 إحصائيات المبيعات الشهرية</h5>
        <canvas id="salesChart" class="w-full h-64"></canvas>
    </div>

    <!-- روابط سريعة -->
    <div class="mt-10">
        <h4 class="text-xl font-bold mb-4">⚡ روابط سريعة</h4>
        <div class="flex flex-wrap gap-4">
            <a href="<?php echo e(route('customers.index')); ?>" class="bg-primary hover:bg-blue-600 text-white px-4 py-2 rounded-lg shadow flex items-center gap-2">
                <i class="fas fa-users"></i> إدارة العملاء
            </a>
            <a href="<?php echo e(route('invoices.index')); ?>" class="bg-secondary hover:bg-green-600 text-white px-4 py-2 rounded-lg shadow flex items-center gap-2">
                <i class="fas fa-file-invoice"></i> إدارة الفواتير
            </a>
            <a href="<?php echo e(route('profile.edit')); ?>" class="bg-gray-700 hover:bg-gray-800 text-white px-4 py-2 rounded-lg shadow flex items-center gap-2">
                <i class="fas fa-user-cog"></i> تعديل الحساب
            </a>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('scripts'); ?>
<!-- FontAwesome CDN -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/js/all.min.js" crossorigin="anonymous"></script>

<!-- Chart.js CDN -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
const ctx = document.getElementById('salesChart').getContext('2d');
const salesChart = new Chart(ctx, {
    type: 'bar',
    data: {
        labels: <?php echo json_encode($months, 15, 512) ?>,
        datasets: [{
            label: 'المبيعات',
            data: <?php echo json_encode($sales, 15, 512) ?>,
            backgroundColor: 'rgba(59, 130, 246, 0.7)', // متناسق مع primary
            borderColor: 'rgba(59, 130, 246, 1)',
            borderWidth: 2,
            borderRadius: 6
        }]
    },
    options: {
        responsive: true,
        plugins: { legend: { display: false } },
        scales: { y: { beginAtZero: true } }
    }
});
</script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH F:\ABDALLA\invoice-app-final-updated\invoice-app2\resources\views/dashboard.blade.php ENDPATH**/ ?>