<?php $__env->startSection('content'); ?>
<div class="flex justify-center items-center min-h-screen bg-gray-100 dark:bg-gray-900">
    <div class="w-full max-w-md bg-white dark:bg-gray-800 shadow-md rounded-lg p-6">
        <div class="text-center mb-6">
            <h1 class="text-2xl font-semibold text-gray-800 dark:text-gray-200">تسجيل الدخول</h1>
        </div>

        <?php if(session('error')): ?>
            <div class="mb-4 text-center text-red-600 dark:text-red-400">
                <?php echo e(session('error')); ?>

            </div>
        <?php endif; ?>

        <form method="POST" action="<?php echo e(route('login')); ?>">
            <?php echo csrf_field(); ?>

            <div class="mb-4">
                <label for="email" class="block text-gray-700 dark:text-gray-300 mb-1">البريد الإلكتروني</label>
                <input id="email" type="email" name="email" required autofocus
                       class="w-full px-3 py-2 border rounded-md focus:outline-none focus:ring focus:border-blue-500 dark:bg-gray-700 dark:text-gray-200"
                       placeholder="أدخل بريدك الإلكتروني">
            </div>

            <div class="mb-4">
                <label for="password" class="block text-gray-700 dark:text-gray-300 mb-1">كلمة المرور</label>
                <input id="password" type="password" name="password" required
                       class="w-full px-3 py-2 border rounded-md focus:outline-none focus:ring focus:border-blue-500 dark:bg-gray-700 dark:text-gray-200"
                       placeholder="••••••••">
            </div>

            <button type="submit"
                    class="w-full bg-blue-600 hover:bg-blue-700 text-white py-2 rounded-md transition duration-150">
                دخول
            </button>

            <div class="text-center mt-4 text-gray-600 dark:text-gray-300 text-sm">
                ليس لديك حساب؟ <a href="<?php echo e(route('register')); ?>" class="text-blue-600 hover:underline">سجّل هنا</a>
            </div>
        </form>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH D:\ABDALLA\invoice-app-final-updated\invoice-app\resources\views/auth/login.blade.php ENDPATH**/ ?>