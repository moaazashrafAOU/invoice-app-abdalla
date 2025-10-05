<?php $__env->startSection('header'); ?>
    <h2 class="font-semibold text-xl text-neutral-800 leading-tight">
        <i class="fas fa-file-invoice ml-2"></i>
        <?php echo e(__('تفاصيل الفاتورة')); ?>

    </h2>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <div class="card" data-aos="fade-up">
        <div class="flex justify-between items-center mb-6">
            <h1 class="text-3xl font-bold text-neutral-900 flex items-center gap-3">
                <i class="fas fa-file-invoice text-primary-500"></i>
                فاتورة رقم #<?php echo e($invoice->id); ?>

            </h1>
            <div class="flex gap-3">
                <a href="<?php echo e(route('invoices.index')); ?>" class="btn-secondary-outline">
                    <i class="fas fa-list ml-2"></i>
                    قائمة الفواتير
                </a>
                <button onclick="printInvoice()" class="btn-primary hover:scale-105 transition-transform duration-200" data-tooltip="طباعة الفاتورة">
                    <i class="fas fa-print ml-2"></i>
                    طباعة الفاتورة
                </button>
                <button onclick="downloadInvoicePDF()" class="btn-secondary hover:scale-105 transition-transform duration-200" data-tooltip="تحميل PDF">
                    <i class="fas fa-download ml-2"></i>
                    تحميل PDF
                </button>
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-8">
            <!-- Customer Info -->
            <div class="bg-neutral-50 p-6 rounded-lg border border-neutral-200" data-aos="fade-right">
                <h3 class="text-xl font-bold text-neutral-900 mb-4 flex items-center gap-2">
                    <i class="fas fa-user-circle text-primary-500"></i>
                    بيانات العميل
                </h3>
                <div class="space-y-2 text-neutral-700">
                    <p><strong>الاسم:</strong> <a href="<?php echo e(route('customers.show', $invoice->customer->id)); ?>" class="text-primary-600 hover:underline"><?php echo e($invoice->customer->name); ?></a></p>
                    <p><strong>التليفون:</strong> <?php echo e($invoice->customer->phone); ?></p>
                    <p><strong>العنوان:</strong> <?php echo e($invoice->customer->address ?? 'لا يوجد'); ?></p>
                    <p><strong>البريد الإلكتروني:</strong> <?php echo e($invoice->customer->email ?? 'لا يوجد'); ?></p>
                    <div class="mt-4 p-3 bg-white rounded-lg border border-primary-200">
                        <p class="text-sm font-semibold text-primary-700 mb-1">الرصيد الحالي للعميل:</p>
                        <p class="text-lg font-bold <?php echo e($invoice->customer->balance >= 0 ? 'text-secondary-600' : 'text-error-600'); ?>">
                            <?php echo e(number_format($invoice->customer->balance, 2)); ?> ج.م
                        </p>
                    </div>
                </div>
            </div>

            <!-- Invoice Info -->
            <div class="bg-neutral-50 p-6 rounded-lg border border-neutral-200" data-aos="fade-left">
                <h3 class="text-xl font-bold text-neutral-900 mb-4 flex items-center gap-2">
                    <i class="fas fa-info-circle text-secondary-500"></i>
                    تفاصيل الفاتورة
                </h3>
                <div class="space-y-2 text-neutral-700">
                    <p><strong>تاريخ الفاتورة:</strong> <?php echo e($invoice->invoice_date); ?></p>
                    <p><strong>رصيد العميل السابق:</strong> <span class="font-bold text-primary-600"><?php echo e(number_format($invoice->previous_balance, 2)); ?> ج.م</span></p>
                    <p><strong>الرصيد الجديد للعميل:</strong> <span class="font-bold <?php echo e($invoice->customer->balance >= 0 ? 'text-secondary-600' : 'text-error-600'); ?>"><?php echo e(number_format($invoice->customer->balance, 2)); ?> ج.م</span></p>
                </div>
            </div>
        </div>

        <!-- Invoice Items -->
        <div class="mb-8" data-aos="fade-up">
            <h3 class="text-xl font-bold text-neutral-900 mb-4 flex items-center gap-2">
                <i class="fas fa-boxes text-warning-500"></i>
                الأصناف
            </h3>
            <div class="overflow-x-auto card p-0">
                <table class="min-w-full divide-y divide-neutral-200">
                    <thead class="bg-neutral-50">
                        <tr>
                            <th scope="col" class="px-6 py-3 text-right text-xs font-medium text-neutral-500 uppercase tracking-wider">مسلسل</th>
                            <th scope="col" class="px-6 py-3 text-right text-xs font-medium text-neutral-500 uppercase tracking-wider">المنتج</th>
                            <th scope="col" class="px-6 py-3 text-right text-xs font-medium text-neutral-500 uppercase tracking-wider">السعر</th>
                            <th scope="col" class="px-6 py-3 text-right text-xs font-medium text-neutral-500 uppercase tracking-wider">الكمية</th>
                            <th scope="col" class="px-6 py-3 text-right text-xs font-medium text-neutral-500 uppercase tracking-wider">الوحدة</th>
                            <th scope="col" class="px-6 py-3 text-right text-xs font-medium text-neutral-500 uppercase tracking-wider">الإجمالي</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-neutral-200">
                        <?php $__currentLoopData = $invoice->items; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <tr class="hover:bg-neutral-50 transition-colors duration-200" style="height: 60px;">
                            <td class="px-6 py-4 text-sm font-medium text-neutral-900 align-middle"><?php echo e($index + 1); ?></td>
                            <td class="px-6 py-4 text-sm text-neutral-900 align-middle">
                                <div class="max-w-xs truncate"><?php echo e($item->product->name); ?></div>
                            </td>
                            <td class="px-6 py-4 text-sm text-neutral-600 align-middle"><?php echo e(number_format($item->price, 2)); ?> ج.م</td>
                            <td class="px-6 py-4 text-sm text-neutral-600 align-middle"><?php echo e($item->quantity); ?></td>
                            <td class="px-6 py-4 text-sm text-neutral-600 align-middle"><?php echo e($item->unit ?? 'قطعة'); ?></td>
                            <td class="px-6 py-4 text-sm font-bold text-primary-600 align-middle"><?php echo e(number_format($item->total, 2)); ?> ج.م</td>
                        </tr>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Totals Summary -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 mr-auto" data-aos="fade-up">
            <div class="card p-6 bg-neutral-50 border border-neutral-200">
                <div class="flex justify-between items-center mb-3">
                    <p class="text-neutral-700">إجمالي الفاتورة:</p>
                    <p class="font-bold text-lg text-neutral-900"><?php echo e(number_format($invoice->total + $invoice->discount, 2)); ?> ج.م</p>
                </div>
                <div class="flex justify-between items-center mb-3">
                    <p class="text-neutral-700">الخصم:</p>
                    <p class="font-bold text-lg text-error-600"><?php echo e(number_format($invoice->discount, 2)); ?> ج.م</p>
                </div>
                <div class="flex justify-between items-center border-t border-neutral-200 pt-3">
                    <p class="text-lg font-bold text-neutral-900">الإجمالي النهائي:</p>
                    <p class="text-2xl font-bold text-primary-600"><?php echo e(number_format($invoice->total, 2)); ?> ج.م</p>
                </div>
            </div>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('scripts'); ?>
<script>
function printInvoice() {
    const invoice = {
        id: <?php echo e($invoice->id); ?>,
        customer: {
            name: "<?php echo e($invoice->customer->name); ?>",
            phone: "<?php echo e($invoice->customer->phone); ?>",
            address: "<?php echo e($invoice->customer->address); ?>"
        },
        invoice_date: "<?php echo e($invoice->invoice_date); ?>",
        previous_balance: <?php echo e($invoice->previous_balance); ?>,
        discount: <?php echo e($invoice->discount); ?>,
        total: <?php echo e($invoice->total); ?>,
        items: [
            <?php $__currentLoopData = $invoice->items; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            {
                serial: <?php echo e($index + 1); ?>,
                product: "<?php echo e($item->product->name); ?>",
                price: <?php echo e($item->price); ?>,
                quantity: <?php echo e($item->quantity); ?>,
                unit: "<?php echo e($item->unit ?? 'قطعة'); ?>",
                total: <?php echo e($item->total); ?>

            }<?php if(!$loop->last): ?>,<?php endif; ?>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        ]
    };

    const printWindow = window.open('', 'Print-Window');
    printWindow.document.open();
    printWindow.document.write(`
        <html>
        <head>
            <title>فاتورة رقم ${invoice.id}</title>
            <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" crossorigin="anonymous" referrerpolicy="no-referrer" />
            <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;700&display=swap" rel="stylesheet">
            <style>
                @page { size: A4; margin: 15mm; }
                body { 
                    font-family: 'Cairo', sans-serif; 
                    direction: rtl; 
                    font-size: 11pt; 
                    margin: 0;
                    padding: 0;
                    color: #333;
                }
                .invoice-container {
                    width: 100%;
                    max-width: 210mm; /* A4 width */
                    margin: 0 auto;
                    padding: 10mm;
                    box-sizing: border-box;
                }
                .header { 
                    display: flex; 
                    justify-content: space-between; 
                    align-items: center;
                    border-bottom: 2px solid #3B82F6;
                    padding-bottom: 10px;
                    margin-bottom: 20px;
                }
                .header img { 
                    max-width: 60mm; 
                    height: auto;
                    object-fit: contain;
                }
                .header .company-info {
                    text-align: left;
                    font-size: 10pt;
                    color: #555;
                }
                .header h1 {
                    text-align: center;
                    width: 100%;
                    font-size: 22pt;
                    margin: 0;
                    color: #3B82F6;
                }
                .details-section {
                    display: flex;
                    justify-content: space-between;
                    margin-bottom: 20px;
                    background-color: #F3F4F6;
                    padding: 15px;
                    border-radius: 8px;
                    border: 1px solid #E5E7EB;
                }
                .details-section > div {
                    width: 48%;
                }
                .details-section p { margin: 5px 0; font-size: 10pt; }
                .details-section strong { color: #111827; }
                table { 
                    border-collapse: collapse; 
                    width: 100%; 
                    margin-bottom: 20px; 
                    font-size: 9pt;
                }
                th, td { 
                    border: 1px solid #D1D5DB; 
                    padding: 8px; 
                    text-align: right; 
                }
                th { 
                    background-color: #E5E7EB; 
                    color: #374151;
                    font-weight: bold;
                }
                .total-summary { 
                    margin-top: 20px; 
                    padding: 15px;
                    background-color: #DBEAFE;
                    border-radius: 8px;
                    border: 1px solid #93C5FD;
                    width: 40%;
                    margin-left: auto;
                    box-sizing: border-box;
                }
                .total-summary p { 
                    display: flex;
                    justify-content: space-between;
                    margin: 5px 0;
                    font-size: 10pt;
                }
                .total-summary .grand-total {
                    border-top: 1px solid #93C5FD;
                    padding-top: 10px;
                    margin-top: 10px;
                    font-size: 12pt;
                    font-weight: bold;
                    color: #1E40AF;
                }
                .footer-section { 
                    text-align: center; 
                    margin-top: 30px; 
                    font-size: 10pt; 
                    border-top: 1px solid #E5E7EB;
                    padding-top: 15px;
                    color: #555;
                }
                .signature-section {
                    display: flex;
                    justify-content: space-around;
                    margin-top: 40px;
                    font-size: 10pt;
                }
                .signature-box {
                    text-align: center;
                    width: 45%;
                }
                .signature-line {
                    border-bottom: 1px solid #999;
                    margin-top: 30px;
                    margin-bottom: 5px;
                }
            </style>
        </head>
        <body>
            <div class="invoice-container">
                <div class="header">
                    <img src="<?php echo e(asset('images/logo.png')); ?>" alt="شعار الشركة">
                    <div class="company-info">
                        <strong>شركة الرضوان للتجارة والتوريدات</strong><br>
                        الفيوم - دار الرماد - خلف فيلا المحافظ<br>
                        01061385755 | 01092153413
                    </div>
                </div>
                
                <h1 style="text-align: center; margin-bottom: 20px; color: #3B82F6;">فاتورة ضريبية</h1>
                
                <div class="details-section">
                    <div>
                        <p><strong>رقم الفاتورة:</strong> #${invoice.id}</p>
                        <p><strong>تاريخ الفاتورة:</strong> ${invoice.invoice_date}</p>
                    </div>
                    <div>
                        <p><strong>اسم العميل:</strong> ${invoice.customer.name}</p>
                        <p><strong>عنوان العميل:</strong> ${invoice.customer.address}</p>
                        <p><strong>هاتف العميل:</strong> ${invoice.customer.phone}</p>
                    </div>
                </div>
                
                <table>
                    <thead>
                        <tr>
                            <th>م</th>
                            <th>المنتج</th>
                            <th>السعر</th>
                            <th>الكمية</th>
                            <th>الوحدة</th>
                            <th>الإجمالي</th>
                        </tr>
                    </thead>
                    <tbody>
                        ${invoice.items.map(item => `
                            <tr>
                                <td>${item.serial}</td>
                                <td>${item.product}</td>
                                <td>${item.price.toFixed(2)}</td>
                                <td>${item.quantity}</td>
                                <td>${item.unit}</td>
                                <td>${item.total.toFixed(2)}</td>
                            </tr>
                        `).join('')}
                    </tbody>
                </table>
                
                <div class="total-summary">
                    <p><span>إجمالي الفاتورة:</span> <span>${(invoice.total + invoice.discount).toFixed(2)} ج.م</span></p>
                    <p><span>الخصم:</span> <span>${invoice.discount.toFixed(2)} ج.م</span></p>
                    <p class="grand-total"><span>الإجمالي النهائي:</span> <span>${invoice.total.toFixed(2)} ج.م</span></p>
                </div>

                <div class="signature-section">
                    <div class="signature-box">
                        <div class="signature-line"></div>
                        <p>توقيع المستلم</p>
                    </div>
                    <div class="signature-box">
                        <div class="signature-line"></div>
                        <p>توقيع البائع</p>
                    </div>
                </div>
                
                <div class="footer-section">
                    <p>شكراً لتعاملكم معنا</p>
                    <p>نظام إدارة الفواتير - جميع الحقوق محفوظة © ${new Date().getFullYear()}</p>
                </div>
            </div>
        </body>
        </html>
    `);
    printWindow.document.close();
    printWindow.focus();
    printWindow.print();
    printWindow.close();
}

function downloadInvoicePDF() {
    const invoice = {
        id: <?php echo e($invoice->id); ?>,
        customer: {
            name: "<?php echo e($invoice->customer->name); ?>",
            phone: "<?php echo e($invoice->customer->phone); ?>",
            address: "<?php echo e($invoice->customer->address); ?>",
            balance: <?php echo e($invoice->customer->balance); ?>

        },
        invoice_date: "<?php echo e($invoice->invoice_date); ?>",
        previous_balance: <?php echo e($invoice->previous_balance); ?>,
        discount: <?php echo e($invoice->discount); ?>,
        total: <?php echo e($invoice->total); ?>,
        items: [
            <?php $__currentLoopData = $invoice->items; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            {
                serial: <?php echo e($index + 1); ?>,
                product: "<?php echo e($item->product->name); ?>",
                price: <?php echo e($item->price); ?>,
                quantity: <?php echo e($item->quantity); ?>,
                unit: "<?php echo e($item->unit ?? 'قطعة'); ?>",
                total: <?php echo e($item->total); ?>

            }<?php if(!$loop->last): ?>,<?php endif; ?>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        ]
    };

    // Create a temporary form to submit the PDF generation request
    const form = document.createElement('form');
    form.method = 'POST';
    form.action = '<?php echo e(route("invoices.pdf", $invoice->id)); ?>';
    form.target = '_blank';
    
    const csrfToken = document.createElement('input');
    csrfToken.type = 'hidden';
    csrfToken.name = '_token';
    csrfToken.value = '<?php echo e(csrf_token()); ?>';
    form.appendChild(csrfToken);
    
    document.body.appendChild(form);
    form.submit();
    document.body.removeChild(form);
}
</script>
<?php $__env->stopSection(); ?>



<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\Users\MOAAZ\Downloads\invoice-app-updated (1)\invoice-app\invoice-app\resources\views/invoices/show.blade.php ENDPATH**/ ?>