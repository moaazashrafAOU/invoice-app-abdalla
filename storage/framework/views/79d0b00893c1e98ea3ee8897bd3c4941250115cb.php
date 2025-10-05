<?php $__env->startSection('header'); ?>
    <h2 class="font-semibold text-xl text-neutral-800 leading-tight">
        <i class="fas fa-users ml-2"></i>
        <?php echo e(__('إدارة العملاء')); ?>

    </h2>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-3xl font-bold text-neutral-900">
            قائمة العملاء
        </h1>
        <a href="<?php echo e(route('customers.create')); ?>" class="btn-primary">
            <i class="fas fa-plus ml-2"></i>
            إضافة عميل جديد
        </a>
    </div>

    <?php if($customers->count() > 0): ?>
    <div class="card p-0 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-neutral-200">
                <thead class="bg-neutral-50">
                    <tr>
                        <th scope="col" class="px-6 py-3 text-right text-xs font-medium text-neutral-500 uppercase tracking-wider">الاسم</th>
                        <th scope="col" class="px-6 py-3 text-right text-xs font-medium text-neutral-500 uppercase tracking-wider">التليفون</th>
                        <th scope="col" class="px-6 py-3 text-right text-xs font-medium text-neutral-500 uppercase tracking-wider">العنوان</th>
                        <th scope="col" class="px-6 py-3 text-right text-xs font-medium text-neutral-500 uppercase tracking-wider">الإيميل</th>
                        <th scope="col" class="px-6 py-3 text-right text-xs font-medium text-neutral-500 uppercase tracking-wider">الرصيد الحالي</th>
                        <th scope="col" class="px-6 py-3 text-center text-xs font-medium text-neutral-500 uppercase tracking-wider">خيارات</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-neutral-200">
                    <?php $__currentLoopData = $customers; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $customer): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <tr class="hover:bg-neutral-50 transition-colors duration-200">
                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-neutral-900"><?php echo e($customer->name); ?></td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-neutral-600"><?php echo e($customer->phone); ?></td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-neutral-600"><?php echo e($customer->address); ?></td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-neutral-600"><?php echo e($customer->email); ?></td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm">
                            <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full <?php echo e($customer->balance >= 0 ? 'bg-secondary-100 text-secondary-800' : 'bg-error-100 text-error-800'); ?>">
                                <?php echo e(number_format($customer->balance, 2)); ?> ج.م
                            </span>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-center text-sm font-medium">
                            <div class="flex items-center justify-center gap-2">
                                <a href="<?php echo e(route('customers.show', $customer->id)); ?>" class="btn-icon-info" data-tooltip="عرض">
                                    <i class="fas fa-eye"></i>
                                </a>
                                <a href="<?php echo e(route('customers.edit', $customer->id)); ?>" class="btn-icon-warning" data-tooltip="تعديل">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <form action="<?php echo e(route('customers.destroy', $customer->id)); ?>" method="POST" class="inline-block" onsubmit="return confirm('هل أنت متأكد من حذف هذا العميل؟');">
                                    <?php echo csrf_field(); ?>
                                    <?php echo method_field('DELETE'); ?>
                                    <button type="submit" class="btn-icon-error" data-tooltip="حذف">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </tbody>
            </table>
        </div>
    </div>
    <?php else: ?>
        <div class="card text-center py-12">
            <i class="fas fa-users text-primary-400 text-6xl mb-4"></i>
            <p class="text-xl text-neutral-600 mb-4">لا يوجد عملاء مسجلون حتى الآن.</p>
            <p class="text-neutral-500 mb-6">ابدأ بإضافة عميل جديد لإدارة فواتيرك ومديونياتك.</p>
            <a href="<?php echo e(route('customers.create')); ?>" class="btn-primary inline-flex">
                <i class="fas fa-plus ml-2"></i>
                إضافة عميل جديد
            </a>
        </div>
    <?php endif; ?>
</div>
<?php $__env->stopSection(); ?>



<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\Users\MOAAZ\Downloads\invoice-app-updated (1)\invoice-app\invoice-app\resources\views/customers/index.blade.php ENDPATH**/ ?>