<?php $__env->startSection('header'); ?>
    <h2 class="font-semibold text-xl text-neutral-800 leading-tight">
        <i class="fas fa-file-invoice-dollar ml-2"></i>
        <?php echo e(__('إنشاء فاتورة جديدة')); ?>

    </h2>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <div class="card" data-aos="fade-up">
        <div class="flex items-center justify-between mb-6">
            <h1 class="text-2xl font-bold text-neutral-900 flex items-center gap-3">
                <i class="fas fa-file-invoice-dollar text-primary-500"></i>
                إنشاء فاتورة جديدة
            </h1>
            <a href="<?php echo e(route('invoices.index')); ?>" class="btn-secondary-outline">
                <i class="fas fa-list ml-2"></i>
                قائمة الفواتير
            </a>
        </div>

        <form method="POST" action="<?php echo e(route('invoices.store')); ?>" id="invoiceForm">
            <?php echo csrf_field(); ?>

            <!-- Invoice Details -->
            <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
                <div>
                    <label class="form-label">رقم الفاتورة:</label>
                    <input type="text" class="form-input bg-neutral-100" value="تلقائي" readonly>
                </div>

                <div>
                    <label for="invoice_date" class="form-label">التاريخ:</label>
                    <input type="date" class="form-input" name="invoice_date" id="invoice_date" value="<?php echo e(old('invoice_date', date('Y-m-d'))); ?>" required>
                    <?php $__errorArgs = ['invoice_date'];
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

                <div>
                    <label for="customer_id" class="form-label">العميل:</label>
                    <select class="form-select select2" name="customer_id" id="customer_id" required>
                        <option value="">-- اختر عميل --</option>
                        <?php $__currentLoopData = $customers; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $customer): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <option value="<?php echo e($customer->id); ?>" data-balance="<?php echo e($customer->balance); ?>" <?php echo e(old('customer_id') == $customer->id ? 'selected' : (request('customer_id') == $customer->id ? 'selected' : '')); ?>>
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

                <div>
                    <label class="form-label">الرصيد السابق:</label>
                    <input type="text" class="form-input bg-neutral-100 font-bold" name="previous_balance" id="previous_balance" readonly>
                </div>
            </div>

            <!-- Products Table -->
            <div class="mb-8">
                <h3 class="text-xl font-bold text-neutral-900 mb-4 flex items-center gap-2">
                    <i class="fas fa-boxes text-primary-500"></i>
                    تفاصيل الأصناف
                </h3>
                <div class="overflow-x-auto card p-0">
                    <table class="min-w-full divide-y divide-neutral-200" id="invoice_items">
                        <thead class="bg-neutral-50">
                            <tr>
                                <th scope="col" class="px-4 py-3 text-right text-xs font-medium text-neutral-500 uppercase tracking-wider">مسلسل</th>
                                <th scope="col" class="px-4 py-3 text-right text-xs font-medium text-neutral-500 uppercase tracking-wider">اسم المنتج</th>
                                <th scope="col" class="px-4 py-3 text-right text-xs font-medium text-neutral-500 uppercase tracking-wider">السعر</th>
                                <th scope="col" class="px-4 py-3 text-right text-xs font-medium text-neutral-500 uppercase tracking-wider">الكمية</th>
                                <th scope="col" class="px-4 py-3 text-right text-xs font-medium text-neutral-500 uppercase tracking-wider">الوحدة</th>
                                <th scope="col" class="px-4 py-3 text-right text-xs font-medium text-neutral-500 uppercase tracking-wider">الإجمالي</th>
                                <th scope="col" class="px-4 py-3 text-center text-xs font-medium text-neutral-500 uppercase tracking-wider">حذف</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-neutral-200">
                            <tr class="invoice-row">
                                <td class="px-4 py-4 whitespace-nowrap text-sm row-number">1</td>
                                <td class="px-4 py-4 whitespace-nowrap text-sm">
                                    <select class="form-select product-select select2" name="products[]" required>
                                        <option value="">-- اختر منتج --</option>
                                        <?php $__currentLoopData = $products; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $product): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                            <option value="<?php echo e($product->id); ?>" data-price="<?php echo e($product->price); ?>" <?php echo e(old('products.0') == $product->id ? 'selected' : ''); ?>><?php echo e($product->name); ?></option>
                                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                    </select>
                                </td>
                                <td class="px-4 py-4 whitespace-nowrap text-sm">
                                    <input type="text" class="form-input price-input" name="prices[]" value="<?php echo e(old('prices.0', 0)); ?>" required>
                                </td>
                                <td class="px-4 py-4 whitespace-nowrap text-sm">
                                    <input type="number" class="form-input quantity-input" name="quantities[]" step="0.01" min="0" value="<?php echo e(old('quantities.0', 1)); ?>" required>
                                </td>
                                <td class="px-4 py-4 whitespace-nowrap text-sm">
                                    <select class="form-select unit-select" name="units[]" required>
                                        <option value="قطعة" <?php echo e(old('units.0') == 'قطعة' ? 'selected' : ''); ?>>قطعة</option>
                                        <option value="كرتونة" <?php echo e(old('units.0') == 'كرتونة' ? 'selected' : ''); ?>>كرتونة</option>
                                        <option value="صفيحة" <?php echo e(old('units.0') == 'صفيحة' ? 'selected' : ''); ?>>صفيحة</option>
                                    </select>
                                </td>
                                <td class="px-4 py-4 whitespace-nowrap text-sm">
                                    <input type="text" class="form-input total-input bg-neutral-100" name="totals[]" readonly>
                                </td>
                                <td class="px-4 py-4 whitespace-nowrap text-center text-sm">
                                    <button type="button" class="btn-icon-error remove-row" data-tooltip="حذف الصنف">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
                <div class="text-center mt-4">
                    <button type="button" id="add-row" class="btn-secondary-outline inline-flex items-center">
                        <i class="fas fa-plus ml-2"></i>
                        إضافة صنف جديد
                    </button>
                </div>
            </div>

            <!-- Totals -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 mb-8 mr-auto">
                <div class="card p-6 bg-neutral-50 border border-neutral-200">
                    <div class="flex justify-between items-center mb-3">
                        <label class="form-label mb-0">إجمالي الفاتورة:</label>
                        <input type="text" class="form-input w-1/2 text-right font-bold bg-neutral-100" name="subtotal" id="subtotal" readonly>
                    </div>
                    <div class="flex justify-between items-center mb-3">
                        <label for="discount" class="form-label mb-0">الخصم:</label>
                        <input type="number" class="form-input w-1/2 text-right" name="discount" id="discount" step="0.01" min="0" value="<?php echo e(old('discount', 0)); ?>" data-tooltip="الخصم على إجمالي الفاتورة">
                    </div>
                    <div class="flex justify-between items-center border-t border-neutral-200 pt-3">
                        <label class="form-label mb-0 text-lg">الإجمالي النهائي:</label>
                        <input type="text" class="form-input w-1/2 text-right font-bold text-lg bg-primary-50 text-primary-700 border-primary-200" name="total" id="total" readonly>
                    </div>
                </div>
            </div>

            <!-- Save Button -->
            <div class="text-center">
                <button type="submit" class="btn-primary btn-lg px-8 py-3">
                    <i class="fas fa-save ml-2"></i>
                    حفظ الفاتورة
                </button>
            </div>
        </form>
    </div>
</div>

<!-- Select2 CSS -->
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />

<?php $__env->startPush('scripts'); ?>
    <!-- jQuery (required for Select2) -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <!-- Select2 JS -->
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

    <script>
    document.addEventListener('DOMContentLoaded', function() {
        let rowCounter = document.querySelectorAll('.invoice-row').length;

        // Initialize Select2
        $('.select2').select2({
            placeholder: '-- اختر --',
            allowClear: true,
            width: '100%'
        });
const customerSelect = document.getElementById('customer_id');
const previousBalanceInput = document.getElementById('previous_balance');

        // Update previous balance when customer is selected
      function updatePreviousBalance() {
    const customerId = customerSelect.value;
    if (!customerId) {
        previousBalanceInput.value = '0.00';
        return;
    }

    fetch(`/customer/${customerId}/balance`)
        .then(response => response.json())
        .then(data => {
            previousBalanceInput.value = parseFloat(data.balance).toLocaleString(undefined, { minimumFractionDigits: 2, maximumFractionDigits: 2 });
        })
        .catch(err => console.error('Error fetching balance:', err));
}

        customerSelect.addEventListener('change', updatePreviousBalance);
        updatePreviousBalance(); // Initial call for pre-selected customer

        // Prevent form submission on Enter key press in any input field
        document.getElementById('invoiceForm').addEventListener('keydown', function(e) {
            if (e.key === 'Enter' && e.target.tagName !== 'TEXTAREA' && e.target.type !== 'submit') {
                e.preventDefault();
                // If it's a quantity input, trigger new row logic
              if (e.target.closest('.invoice-row')) {
    const currentRow = e.target.closest('.invoice-row');
    if (currentRow) {
        addNewRowOnEnter(currentRow);
    }
}
                return false;
            }
        });

        // Calculate row total
        function calculateRowTotal(row) {
            const priceRaw = row.querySelector('.price-input').value || '0';
            const price = parseFloat(priceRaw.toString().replace(/,/g, '')) || 0;
            const quantity = parseFloat(row.querySelector('.quantity-input').value) || 0;
            row.querySelector('.total-input').value = (price * quantity).toLocaleString(undefined, { minimumFractionDigits: 2, maximumFractionDigits: 2 });
            calculateGrandTotal();
        }

        // Calculate grand total
        function calculateGrandTotal() {
            let subtotal = 0;
            document.querySelectorAll('.total-input').forEach(input => subtotal += parseFloat((input.value || '0').toString().replace(/,/g, '')) || 0);
            document.getElementById('subtotal').value = subtotal.toLocaleString(undefined, { minimumFractionDigits: 2, maximumFractionDigits: 2 });

            const discount = parseFloat(document.getElementById('discount').value) || 0;
            document.getElementById('total').value = (subtotal - discount).toLocaleString(undefined, { minimumFractionDigits: 2, maximumFractionDigits: 2 });
        }

        // Add new row on Enter in quantity field
        function addNewRowOnEnter(currentRow) {
            const priceInput = currentRow.querySelector('.price-input');
            const quantityInput = currentRow.querySelector('.quantity-input');

            if (priceInput.value && quantityInput.value) {
                // Ensure current row total is calculated
                calculateRowTotal(currentRow);

                const newRow = currentRow.cloneNode(true);
                rowCounter++;

                newRow.querySelector('.row-number').textContent = rowCounter;
                newRow.querySelectorAll('input').forEach(input => {
                    if (!input.readOnly && !input.classList.contains('price-input')) {
                        input.value = '';
                    }
                });
                newRow.querySelectorAll('select').forEach(select => { select.selectedIndex = 0; });

                // Re-initialize Select2 for the new row's product select
                const newProductSelect = newRow.querySelector('.product-select');
                $(newProductSelect).val(null).trigger('change'); // Clear previous selection
                $(newProductSelect).select2({
                    placeholder: '-- اختر منتج --',
                    allowClear: true,
                    width: '100%'
                });

                document.querySelector('#invoice_items tbody').appendChild(newRow);
                attachRowEvents(newRow);
                newProductSelect.focus();
            } else {
                // If no values, focus on the missing field
                if (!priceInput.value) {
                    priceInput.focus();
                } else if (!quantityInput.value) {
                    quantityInput.focus();
                }
            }
        }

        // Attach events to a row
        function attachRowEvents(row) {
            const productSelect = row.querySelector('.product-select');
            const priceInput = row.querySelector('.price-input');
            const quantityInput = row.querySelector('.quantity-input');
            const removeBtn = row.querySelector('.remove-row');

            productSelect.addEventListener('change', function() {
                const selectedOption = this.options[this.selectedIndex];
                const price = selectedOption ? parseFloat(selectedOption.getAttribute('data-price')) || 0 : 0;
                priceInput.value = price.toLocaleString(undefined, { minimumFractionDigits: 2, maximumFractionDigits: 2 });
                calculateRowTotal(row);
            });

            priceInput.addEventListener('input', () => calculateRowTotal(row));
            quantityInput.addEventListener('input', () => calculateRowTotal(row));

            if (removeBtn) {
                removeBtn.addEventListener('click', () => {
                    if (document.querySelectorAll('.invoice-row').length > 1) {
                        row.remove();
                        updateRowNumbers();
                        calculateGrandTotal();
                    }
                });
            }
        }

        // Update row numbers
        function updateRowNumbers() {
            document.querySelectorAll('.row-number').forEach((cell, index) => cell.textContent = index + 1);
            rowCounter = document.querySelectorAll('.invoice-row').length;
        }

        // Initial setup for existing rows (if any, e.g., after validation error)
        document.querySelectorAll('.invoice-row').forEach(row => attachRowEvents(row));

        // Add row button
        document.getElementById('add-row').addEventListener('click', function() {
            const lastRow = document.querySelector('.invoice-row:last-child');
            if (lastRow) {
                addNewRowOnEnter(lastRow);
            }
        });

        // Calculate totals on discount change
        document.getElementById('discount').addEventListener('input', calculateGrandTotal);

        // Initial calculation
        calculateGrandTotal();
    });
    </script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\Users\MOAAZ\Downloads\invoice-app-final-professional\invoice-app\resources\views/invoices/create.blade.php ENDPATH**/ ?>