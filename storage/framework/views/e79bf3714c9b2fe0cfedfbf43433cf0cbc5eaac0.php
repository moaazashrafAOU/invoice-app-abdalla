<?php $__env->startSection('header'); ?>
    <h2 class="font-semibold text-xl text-neutral-800 leading-tight">
        <i class="fas fa-money-bill-wave ml-2"></i>
        <?php echo e(__('إدارة التحصيلات')); ?>

    </h2>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-3xl font-bold text-neutral-900">
            قائمة التحصيلات
        </h1>
        <a href="<?php echo e(route('payments.create')); ?>" class="btn-primary">
            <i class="fas fa-plus ml-2"></i>
            تسجيل تحصيل جديد
        </a>
    </div>

    <?php if($payments->count() > 0): ?>
    <div class="card p-0 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-neutral-200">
                <thead class="bg-neutral-50">
                    <tr>
                        <th scope="col" class="px-6 py-3 text-right text-xs font-medium text-neutral-500 uppercase tracking-wider">#</th>
                        <th scope="col" class="px-6 py-3 text-right text-xs font-medium text-neutral-500 uppercase tracking-wider">العميل</th>
                        <th scope="col" class="px-6 py-3 text-right text-xs font-medium text-neutral-500 uppercase tracking-wider">المبلغ المحصل</th>
                        <th scope="col" class="px-6 py-3 text-right text-xs font-medium text-neutral-500 uppercase tracking-wider">تاريخ التحصيل</th>
                        <th scope="col" class="px-6 py-3 text-right text-xs font-medium text-neutral-500 uppercase tracking-wider">الملاحظات</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-neutral-200">
                    <?php $__currentLoopData = $payments; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $payment): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <tr class="hover:bg-neutral-50 transition-colors duration-200">
                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-neutral-900"><?php echo e($loop->iteration); ?></td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-neutral-600">
                            <a href="<?php echo e(route('customers.show', $payment->customer->id)); ?>" class="text-primary-600 hover:underline">
                                <?php echo e($payment->customer->name); ?>

                            </a>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm">
                            <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-secondary-100 text-secondary-800">
                                <?php echo e(number_format($payment->amount, 2)); ?> ج.م
                            </span>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-neutral-600"><?php echo e($payment->payment_date); ?></td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-neutral-600"><?php echo e($payment->notes ?? '-'); ?></td>
                    </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </tbody>
            </table>
        </div>
    </div>
    <?php else: ?>
        <div class="card text-center py-12">
            <i class="fas fa-money-bill-wave text-primary-400 text-6xl mb-4"></i>
            <p class="text-xl text-neutral-600 mb-4">لا توجد تحصيلات مسجلة حتى الآن.</p>
            <p class="text-neutral-500 mb-6">ابدأ بتسجيل تحصيل جديد لتتبع المدفوعات.</p>
            <a href="<?php echo e(route('payments.create')); ?>" class="btn-primary inline-flex">
                <i class="fas fa-plus ml-2"></i>
                تسجيل تحصيل جديد
            </a>
        </div>
    <?php endif; ?>
</div>
<?php $__env->stopSection(); ?>



<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\Users\MOAAZ\Downloads\invoice-app-final-professional\invoice-app\resources\views/payments/index.blade.php ENDPATH**/ ?>