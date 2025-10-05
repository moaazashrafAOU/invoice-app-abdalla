<?php $__env->startSection('content'); ?>
<div class="container py-4">
    <div class="card shadow-lg border-0">
        <div class="card-header bg-gradient-primary text-white d-flex justify-content-between align-items-center">
            <h3 class="mb-0"><i class="bi bi-receipt"></i> إنشاء فاتورة جديدة</h3>
            <a href="<?php echo e(route('invoices.index')); ?>" class="btn btn-light btn-sm">
                <i class="bi bi-list-ul"></i> قائمة الفواتير
            </a>
        </div>
        <div class="card-body">
            <form method="POST" action="<?php echo e(route('invoices.store')); ?>" id="invoiceForm">
                <?php echo csrf_field(); ?>

                <!-- بيانات الفاتورة -->
                <div class="row mb-3">
                    <div class="col-md-3">
                        <label class="form-label fw-bold">رقم الفاتورة:</label>
                        <input type="text" class="form-control bg-light" value="تلقائي" readonly>
                    </div>

                    <div class="col-md-3">
                        <label class="form-label fw-bold">التاريخ:</label>
                        <input type="date" class="form-control" name="invoice_date" value="<?php echo e(date('Y-m-d')); ?>" required>
                    </div>

                    <div class="col-md-3">
                        <label class="form-label fw-bold">العميل:</label>
                        <select class="form-select select2" name="customer_id" id="customer_id" required>
                            <option value="">-- اختر عميل --</option>
                            <?php $__currentLoopData = $customers; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $customer): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <option value="<?php echo e($customer->id); ?>" data-balance="<?php echo e($customer->balance); ?>">
                                    <?php echo e($customer->name); ?>

                                </option>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </select>
                    </div>

                    <div class="col-md-3">
                        <label class="form-label fw-bold">الرصيد السابق:</label>
                        <input type="number" class="form-control text-end fw-bold bg-light"
                               name="previous_balance" id="previous_balance" readonly step="0.01">
                    </div>
                </div>

                <!-- جدول الأصناف -->
                <div class="table-responsive mb-3">
                    <table class="table table-striped table-bordered text-center align-middle" id="invoice_items">
                        <thead class="table-dark">
                            <tr>
                                <th width="8%">مسلسل</th>
                                <th width="25%">اسم المنتج</th>
                                <th width="15%">السعر</th>
                                <th width="12%">الكمية</th>
                                <th width="15%">الوحدة</th>
                                <th width="15%">الإجمالي</th>
                                <th width="10%">حذف</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr class="invoice-row">
                                <td class="row-number">1</td>
                                <td>
                                    <select class="form-select product-select select2" name="products[]" required>
                                        <option value="">-- اختر منتج --</option>
                                        <?php $__currentLoopData = $products; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $product): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                            <option value="<?php echo e($product->id); ?>"><?php echo e($product->name); ?></option>
                                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                    </select>
                                </td>
                                <td>
                                    <input type="number" class="form-control price-input" name="prices[]" step="0.01" min="0" required>
                                </td>
                                <td>
                                    <input type="number" class="form-control quantity-input" name="quantities[]" step="0.01" min="0" required>
                                </td>
                                <td>
                                    <select class="form-select unit-select" name="units[]" required>
                                        <option value="قطعة">قطعة</option>
                                        <option value="كرتونة">كرتونة</option>
                                        <option value="صفيحة">صفيحة</option>
                                    </select>
                                </td>
                                <td>
                                    <input type="number" class="form-control total-input bg-light" name="totals[]" readonly step="0.01">
                                </td>
                                <td>
                                    <button type="button" class="btn btn-danger btn-sm remove-row">×</button>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                <!-- الإجماليات -->
                <div class="row mb-3">
                    <div class="col-md-4 ms-auto">
                        <div class="card bg-light">
                            <div class="card-body">
                                <div class="row mb-2">
                                    <div class="col-6"><label class="form-label fw-bold">إجمالي الفاتورة:</label></div>
                                    <div class="col-6"><input type="number" class="form-control text-end fw-bold bg-white" name="subtotal" id="subtotal" readonly step="0.01"></div>
                                </div>
                                <div class="row mb-2">
                                    <div class="col-6"><label class="form-label fw-bold">الخصم:</label></div>
                                    <div class="col-6"><input type="number" class="form-control text-end" name="discount" id="discount" step="0.01" min="0" value="0"></div>
                                </div>
                                <div class="row">
                                    <div class="col-6"><label class="form-label fw-bold">الإجمالي النهائي:</label></div>
                                    <div class="col-6"><input type="number" class="form-control text-end fw-bold bg-success text-white" name="total" id="total" readonly step="0.01"></div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- زر الحفظ -->
                <div class="text-center">
                    <button type="submit" class="btn btn-primary btn-lg px-5">
                        <i class="bi bi-save"></i> حفظ الفاتورة
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- مكتبة Select2 -->
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0/dist/css/select2.min.css" rel="stylesheet" />
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0/dist/js/select2.min.js"></script>

<script>
document.addEventListener('DOMContentLoaded', function() {
    let rowCounter = 1;

    // تفعيل Select2
    $('.select2').select2({
        placeholder: "ابحث...",
        allowClear: true,
        width: '100%'
    });

    // تحديث الرصيد السابق عند اختيار العميل
    document.getElementById('customer_id').addEventListener('change', function() {
        const balance = this.selectedOptions[0].getAttribute('data-balance') || 0;
        document.getElementById('previous_balance').value = parseFloat(balance).toFixed(2);
    });

    // منع إرسال النموذج عند الضغط على Enter في أي حقل إدخال
    document.getElementById('invoiceForm').addEventListener('keydown', function(e) {
        if (e.key === 'Enter' && e.target.type !== 'submit') {
            e.preventDefault();
            return false;
        }
    });

    // حساب الإجمالي للصف
    function calculateRowTotal(row) {
        const price = parseFloat(row.querySelector('.price-input').value) || 0;
        const quantity = parseFloat(row.querySelector('.quantity-input').value) || 0;
        row.querySelector('.total-input').value = (price * quantity).toFixed(2);
        calculateGrandTotal();
    }

    // حساب الإجمالي الكلي
    function calculateGrandTotal() {
        let subtotal = 0;
        document.querySelectorAll('.total-input').forEach(input => subtotal += parseFloat(input.value) || 0);
        document.getElementById('subtotal').value = subtotal.toFixed(2);

        const discount = parseFloat(document.getElementById('discount').value) || 0;
        document.getElementById('total').value = (subtotal - discount).toFixed(2);
    }

    // إضافة صف جديد عند Enter
    function addNewRowOnEnter(currentRow) {
        const newRow = currentRow.cloneNode(true);
        rowCounter++;

        newRow.querySelector('.row-number').textContent = rowCounter;
        newRow.querySelectorAll('input').forEach(input => { if (!input.readOnly) input.value = ''; });
        newRow.querySelectorAll('select').forEach(select => { select.selectedIndex = 0; });

        document.querySelector('#invoice_items tbody').appendChild(newRow);
        $(newRow).find('.select2').select2({ placeholder: "ابحث...", allowClear: true, width: '100%' });
        newRow.querySelector('.product-select').focus();

        attachRowEvents(newRow);
    }

    // إضافة الأحداث لكل صف
    function attachRowEvents(row) {
        const priceInput = row.querySelector('.price-input');
        const quantityInput = row.querySelector('.quantity-input');
        const removeBtn = row.querySelector('.remove-row');

        priceInput.addEventListener('input', () => calculateRowTotal(row));
        quantityInput.addEventListener('input', () => calculateRowTotal(row));

        // هنا تعديل Enter: يمنع الإرسال ويضيف صف جديد
        quantityInput.addEventListener('keydown', function(e) {
            if (e.key === 'Enter') {
                e.preventDefault();
                e.stopPropagation();
                
                // التأكد من وجود قيم في السعر والكمية
                if (this.value && priceInput.value) {
                    // حساب إجمالي الصف الحالي
                    calculateRowTotal(row);
                    
                    // إضافة صف جديد
                    addNewRowOnEnter(row);
                } else {
                    // إذا لم تكن هناك قيم، ركز على الحقل المطلوب
                    if (!priceInput.value) {
                        priceInput.focus();
                    }
                }
                return false;
            }
        });

        removeBtn.addEventListener('click', () => {
            if (document.querySelectorAll('.invoice-row').length > 1) {
                row.remove();
                updateRowNumbers();
                calculateGrandTotal();
            }
        });
    }

    // تحديث الترقيم
    function updateRowNumbers() {
        document.querySelectorAll('.row-number').forEach((cell, index) => cell.textContent = index + 1);
        rowCounter = document.querySelectorAll('.invoice-row').length;
    }

    // الصف الأول
    attachRowEvents(document.querySelector('.invoice-row'));

    // حساب الإجمالي عند تغيير الخصم
    document.getElementById('discount').addEventListener('input', calculateGrandTotal);
});
</script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH F:\ABDALLA\invoice-app-final-updated\invoice-app-redesigned\resources\views/invoices/create.blade.php ENDPATH**/ ?>