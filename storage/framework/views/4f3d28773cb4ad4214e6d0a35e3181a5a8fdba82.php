<?php $__env->startSection('header'); ?>
    <h2 class="font-semibold text-xl text-neutral-800 leading-tight">
        <i class="fas fa-money-bill-wave ml-2"></i>
        <?php echo e(__('تسجيل تحصيل جديد')); ?>

    </h2>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>
<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <div class="card" data-aos="fade-up">
        <div class="flex items-center justify-between mb-6">
            <h1 class="text-2xl font-bold text-neutral-900 flex items-center gap-3">
                <i class="fas fa-money-bill-wave text-secondary-500"></i>
                تسجيل تحصيل جديد
            </h1>
            <a href="<?php echo e(route('payments.index')); ?>" class="btn-secondary-outline">
                <i class="fas fa-list ml-2"></i>
                قائمة التحصيلات
            </a>
        </div>

        <form method="POST" action="<?php echo e(route('payments.store')); ?>" id="paymentForm">
            <?php echo csrf_field(); ?>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                <!-- Customer Select -->
                <div>
                    <label for="customer_id" class="form-label">العميل:</label>
                    <select class="form-select select2" name="customer_id" id="customer_id" required>
                        <option value="">-- اختر عميل --</option>
                        <?php $__currentLoopData = $customers; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $customer): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <option value="<?php echo e($customer->id); ?>"
                                    data-balance="<?php echo e($customer->balance); ?>"
                                    data-initial-balance="<?php echo e($customer->initial_balance); ?>"
                                    <?php echo e(($selectedCustomer && $selectedCustomer->id == $customer->id) || (old('customer_id') == $customer->id) ? 'selected' : ''); ?>>
                                <?php echo e($customer->name); ?>

                            </option>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </select>
                    <?php $__errorArgs = ['customer_id'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                        <p class="text-error-500 text-xs mt-1"><?php echo e($message); ?></p>
                    <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                </div>

                <!-- Current Balance -->
                <div>
                    <label class="form-label">الرصيد الحالي للعميل:</label>
                    <input type="text" class="form-input bg-neutral-100 font-bold" id="current_balance" readonly>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                <!-- Initial Balance -->
                <div>
                    <label class="form-label">رصيد أول المدة:</label>
                    <input type="text" class="form-input bg-neutral-100 font-bold" id="initial_balance" readonly>
                </div>

                <!-- Total Invoices -->
                <div>
                    <label class="form-label">إجمالي الفواتير (صافي):</label>
                    <input type="text" class="form-input bg-neutral-100 font-bold" id="total_invoices" readonly>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                <!-- Amount Paid -->
                <div>
                    <label for="amount" class="form-label">المبلغ المحصل:</label>
                    <input type="number" class="form-input" name="amount" id="amount" step="0.01" min="0.01" value="<?php echo e(old('amount')); ?>" required>
                    <?php $__errorArgs = ['amount'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                        <p class="text-error-500 text-xs mt-1"><?php echo e($message); ?></p>
                    <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                </div>

                <!-- Payment Date -->
                <div>
                    <label for="payment_date" class="form-label">تاريخ التحصيل:</label>
                    <input type="date" class="form-input" name="payment_date" id="payment_date" value="<?php echo e(old('payment_date', date('Y-m-d'))); ?>" required>
                    <?php $__errorArgs = ['payment_date'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                        <p class="text-error-500 text-xs mt-1"><?php echo e($message); ?></p>
                    <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                </div>
            </div>

            <div class="mb-6">
                <label for="notes" class="form-label">ملاحظات (اختياري):</label>
                <textarea class="form-textarea" name="notes" id="notes" rows="3" placeholder="أي ملاحظات إضافية حول التحصيل..."><?php echo e(old('notes')); ?></textarea>
                <?php $__errorArgs = ['notes'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                    <p class="text-error-500 text-xs mt-1"><?php echo e($message); ?></p>
                <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
            </div>

            <!-- Balance After Payment -->
            <div class="mb-6">
                <label class="form-label">الرصيد بعد التحصيل:</label>
                <input type="text" class="form-input font-bold text-lg" id="balance_after" readonly>
            </div>

            <div class="flex justify-end gap-4">
                <a href="<?php echo e(route('payments.index')); ?>" class="btn-secondary">
                    <i class="fas fa-arrow-right ml-2"></i>
                    إلغاء
                </a>
                <button type="submit" class="btn-primary">
                    <i class="fas fa-save ml-2"></i>
                    تسجيل التحصيل
                </button>
            </div>
        </form>
    </div>
</div>

<!-- Select2 Library -->
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

<?php $__env->startPush('scripts'); ?>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const customerSelect = document.getElementById('customer_id');
        const currentBalanceInput = document.getElementById('current_balance');
        const initialBalanceInput = document.getElementById('initial_balance');
        const totalInvoicesInput = document.getElementById('total_invoices');
        const amountInput = document.getElementById('amount');
        const balanceAfterInput = document.getElementById('balance_after');

        // Initialize Select2
        $('.select2').select2({
            placeholder: '-- اختر عميل --',
            allowClear: true,
            width: '100%'
        });

        // Function to update all balance fields
        function updateBalanceFields() {
            const selectedOption = customerSelect.options[customerSelect.selectedIndex];
            const customerCurrentBalance = selectedOption ? parseFloat(selectedOption.getAttribute('data-balance')) || 0 : 0;
            const customerInitialBalance = selectedOption ? parseFloat(selectedOption.getAttribute('data-initial-balance')) || 0 : 0;
            
            currentBalanceInput.value = customerCurrentBalance.toLocaleString(undefined, { minimumFractionDigits: 2, maximumFractionDigits: 2 });
            initialBalanceInput.value = customerInitialBalance.toLocaleString(undefined, { minimumFractionDigits: 2, maximumFractionDigits: 2 });
            
            // Calculate total invoices (current balance - initial balance)
            const invoicesTotal = customerCurrentBalance - customerInitialBalance;
            totalInvoicesInput.value = invoicesTotal.toLocaleString(undefined, { minimumFractionDigits: 2, maximumFractionDigits: 2 });
            
            updateBalanceAfterPayment();
        }

        // Function to update balance after payment
        function updateBalanceAfterPayment() {
            const currentBalanceVal = parseFloat(currentBalanceInput.value.replace(/,/g, '')) || 0;
            const amountVal = parseFloat(amountInput.value) || 0;
            const newBalance = currentBalanceVal - amountVal;
            balanceAfterInput.value = newBalance.toLocaleString(undefined, { minimumFractionDigits: 2, maximumFractionDigits: 2 });
            
            // Change input color based on new balance
            balanceAfterInput.classList.remove('bg-secondary-100', 'text-secondary-800', 'bg-error-100', 'text-error-800');
            if (newBalance >= 0) {
                balanceAfterInput.classList.add('bg-secondary-100', 'text-secondary-800');
            } else {
                balanceAfterInput.classList.add('bg-error-100', 'text-error-800');
            }
        }

        // Event listeners
        customerSelect.addEventListener('change', updateBalanceFields);
        amountInput.addEventListener('input', updateBalanceAfterPayment);

        // Initial update on page load if a customer is pre-selected
        if (customerSelect.value) {
            updateBalanceFields();
        }
    });
</script>
<?php $__env->stopPush(); ?>



<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\Users\MOAAZ\Downloads\invoice-app-final-professional\invoice-app\resources\views/payments/create.blade.php ENDPATH**/ ?>