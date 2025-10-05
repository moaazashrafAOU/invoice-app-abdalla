<?php $__env->startSection('header'); ?>
    <h2 class="font-semibold text-xl text-neutral-800 leading-tight">
        <i class="fas fa-user-circle ml-2"></i>
        <?php echo e(__('تفاصيل العميل')); ?>

    </h2>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-3xl font-bold text-neutral-900 flex items-center gap-3">
            <i class="fas fa-user-circle text-primary-500"></i>
            تفاصيل العميل: <?php echo e($customer->name); ?>

        </h1>
        <div class="flex gap-3">
            <a href="<?php echo e(route('customers.edit', $customer->id)); ?>" class="btn-warning">
                <i class="fas fa-edit ml-2"></i>
                تعديل العميل
            </a>
            <a href="<?php echo e(route('payments.create')); ?>?customer_id=<?php echo e($customer->id); ?>" class="btn-secondary">
                <i class="fas fa-money-bill-wave ml-2"></i>
                تسجيل تحصيل
            </a>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-8">
        <!-- Customer Details Card -->
        <div class="card lg:col-span-1" data-aos="fade-right">
            <h3 class="text-xl font-bold text-neutral-900 mb-4 flex items-center gap-2">
                <i class="fas fa-info-circle text-primary-500"></i>
                البيانات الأساسية
            </h3>
            <div class="space-y-3">
                <p class="flex items-center gap-2 text-neutral-700"><strong class="text-neutral-900">الاسم:</strong> <?php echo e($customer->name); ?></p>
                <p class="flex items-center gap-2 text-neutral-700"><strong class="text-neutral-900">التليفون:</strong> <?php echo e($customer->phone); ?></p>
                <p class="flex items-center gap-2 text-neutral-700"><strong class="text-neutral-900">الإيميل:</strong> <?php echo e($customer->email ?? 'لا يوجد'); ?></p>
                <p class="flex items-center gap-2 text-neutral-700"><strong class="text-neutral-900">العنوان:</strong> <?php echo e($customer->address ?? 'لا يوجد'); ?></p>
            </div>
        </div>

        <!-- Balance Information Card -->
        <div class="card lg:col-span-2" data-aos="fade-left">
            <h3 class="text-xl font-bold text-neutral-900 mb-4 flex items-center gap-2">
                <i class="fas fa-wallet text-secondary-500"></i>
                معلومات الرصيد
            </h3>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div class="bg-neutral-50 p-4 rounded-lg border border-neutral-200">
                    <p class="text-sm text-neutral-600 mb-1">رصيد أول المدة</p>
                    <p class="text-2xl font-bold text-primary-600"><?php echo e(number_format($customer->initial_balance, 2)); ?> ج.م</p>
                </div>
                <div class="bg-neutral-50 p-4 rounded-lg border border-neutral-200">
                    <p class="text-sm text-neutral-600 mb-1">الرصيد الحالي</p>
                    <p class="text-2xl font-bold <?php echo e($customer->balance >= 0 ? 'text-secondary-600' : 'text-error-600'); ?>">
                        <?php echo e(number_format($customer->balance, 2)); ?> ج.م
                    </p>
                </div>
            </div>
            <div class="mt-6 text-right">
                <button onclick="printAccountStatement()" class="btn-primary-outline">
                    <i class="fas fa-print ml-2"></i>
                    طباعة كشف الحساب
                </button>
            </div>
        </div>
    </div>

    <!-- Account Statement Section -->
    <div class="card p-0 overflow-hidden" data-aos="fade-up">
        <div class="flex items-center justify-between p-6 border-b border-neutral-200">
            <h3 class="text-xl font-bold text-neutral-900 flex items-center gap-2">
                <i class="fas fa-receipt text-warning-500"></i>
                كشف حساب العميل
            </h3>
        </div>
        
        <?php if($accountStatement->count() > 0): ?>
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-neutral-200">
                <thead class="bg-neutral-50">
                    <tr>
                        <th scope="col" class="px-6 py-3 text-right text-xs font-medium text-neutral-500 uppercase tracking-wider">التاريخ</th>
                        <th scope="col" class="px-6 py-3 text-right text-xs font-medium text-neutral-500 uppercase tracking-wider">البيان</th>
                        <th scope="col" class="px-6 py-3 text-right text-xs font-medium text-neutral-500 uppercase tracking-wider">مدين</th>
                        <th scope="col" class="px-6 py-3 text-right text-xs font-medium text-neutral-500 uppercase tracking-wider">دائن</th>
                        <th scope="col" class="px-6 py-3 text-right text-xs font-medium text-neutral-500 uppercase tracking-wider">الرصيد</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-neutral-200">
                    <?php $__currentLoopData = $accountStatement; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $transaction): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <tr class="hover:bg-neutral-50 transition-colors duration-200">
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-neutral-900"><?php echo e($transaction['date']); ?></td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-neutral-900">
                            <?php echo e($transaction['description']); ?>

                            <?php if($transaction['type'] == 'فاتورة'): ?>
                                <a href="<?php echo e(route('invoices.show', $transaction['invoice_id'])); ?>" class="text-primary-600 hover:text-primary-800 text-xs font-semibold mr-2">
                                    <i class="fas fa-external-link-alt ml-1"></i>
                                    عرض الفاتورة
                                </a>
                            <?php endif; ?>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-error-600 font-semibold">
                            <?php if($transaction['is_debit']): ?>
                                <?php echo e(number_format($transaction['amount'], 2)); ?> ج.م
                            <?php else: ?>
                                -
                            <?php endif; ?>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-secondary-600 font-semibold">
                            <?php if(!$transaction['is_debit']): ?>
                                <?php echo e(number_format($transaction['amount'], 2)); ?> ج.م
                            <?php else: ?>
                                -
                            <?php endif; ?>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm font-bold text-neutral-900"><?php echo e(number_format($transaction['running_balance'], 2)); ?> ج.م</td>
                    </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </tbody>
            </table>
        </div>
        <?php else: ?>
        <div class="text-center py-12 text-neutral-500">
            <i class="fas fa-folder-open text-primary-400 text-6xl mb-4"></i>
            <p class="text-xl text-neutral-600 mb-4">لا توجد حركات مالية لهذا العميل حتى الآن.</p>
            <p class="text-neutral-500 mb-6">ابدأ بإنشاء فاتورة أو تسجيل تحصيل.</p>
            <div class="flex justify-center gap-4">
                <a href="<?php echo e(route('invoices.create')); ?>?customer_id=<?php echo e($customer->id); ?>" class="btn-primary inline-flex">
                    <i class="fas fa-plus ml-2"></i>
                    إنشاء فاتورة
                </a>
                <a href="<?php echo e(route('payments.create')); ?>?customer_id=<?php echo e($customer->id); ?>" class="btn-secondary inline-flex">
                    <i class="fas fa-money-bill-wave ml-2"></i>
                    تسجيل تحصيل
                </a>
            </div>
        </div>
        <?php endif; ?>
    </div>

    <div class="mt-8 text-center">
        <a href="<?php echo e(route('customers.index')); ?>" class="btn-secondary-outline">
            <i class="fas fa-arrow-right ml-2"></i>
            العودة لقائمة العملاء
        </a>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('scripts'); ?>
<script>
function printAccountStatement() {
    const customer = {
        name: "<?php echo e($customer->name); ?>",
        phone: "<?php echo e($customer->phone); ?>",
        address: "<?php echo e($customer->address); ?>",
        initial_balance: <?php echo e($customer->initial_balance); ?>

    };
    
    const transactions = [
        <?php $__currentLoopData = $accountStatement; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $transaction): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        {
            date: "<?php echo e($transaction['date']); ?>",
            description: "<?php echo e($transaction['description']); ?>",
            amount: <?php echo e($transaction['amount']); ?>,
            is_debit: <?php echo e($transaction['is_debit'] ? 'true' : 'false'); ?>,
            running_balance: <?php echo e($transaction['running_balance']); ?>

        }<?php if(!$loop->last): ?>,<?php endif; ?>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    ];

    const printWindow = window.open('', 'Print-Window');
    printWindow.document.open();
    printWindow.document.write(`
        <html>
        <head>
            <title>كشف حساب - ${customer.name}</title>
            <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" crossorigin="anonymous" referrerpolicy="no-referrer" />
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
                .customer-details { 
                    margin-bottom: 20px; 
                    background-color: #F3F4F6;
                    padding: 15px;
                    border-radius: 8px;
                    border: 1px solid #E5E7EB;
                }
                .customer-details h3 { 
                    margin-top: 0; 
                    color: #111827; 
                    font-size: 16pt;
                    margin-bottom: 10px;
                }
                .customer-details p { margin: 5px 0; font-size: 10pt; }
                .balance-info {
                    display: flex;
                    justify-content: space-around;
                    margin-bottom: 20px;
                    background-color: #DBEAFE;
                    padding: 12px;
                    border-radius: 8px;
                    border: 1px solid #93C5FD;
                    font-size: 11pt;
                    font-weight: bold;
                    color: #1E40AF;
                }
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
                .debit { color: #EF4444; font-weight: bold; }
                .credit { color: #10B981; font-weight: bold; }
                .total-balance { font-weight: bold; color: #111827; }
                .footer { 
                    text-align: center; 
                    margin-top: 30px; 
                    font-size: 10pt; 
                    border-top: 1px solid #E5E7EB;
                    padding-top: 15px;
                    color: #555;
                }
                .print-date {
                    text-align: left;
                    font-size: 9pt;
                    color: #777;
                    margin-top: 10px;
                }
            </style>
        </head>
        <body>
            <div class="header">
                <img src="<?php echo e(asset('images/logo.png')); ?>" alt="شعار الشركة">
                <div class="company-info">
                    <strong>شركة الرضوان للتجارة والتوريدات</strong><br>
                    الفيوم - دار الرماد - خلف فيلا المحافظ<br>
                    01061385755 | 01092153413
                </div>
            </div>
            
            <h1 style="text-align: center; margin-bottom: 20px;">كشف حساب العميل</h1>
            
            <div class="customer-details">
                <h3>بيانات العميل</h3>
                <p><strong>الاسم:</strong> ${customer.name}</p>
                <p><strong>التليفون:</strong> ${customer.phone}</p>
                <p><strong>العنوان:</strong> ${customer.address}</p>
            </div>
            
            <div class="balance-info">
                <div>رصيد أول المدة: ${customer.initial_balance.toFixed(2)} جنيه</div>
                <div>الرصيد الحالي: ${transactions.length > 0 ? transactions[transactions.length - 1].running_balance.toFixed(2) : customer.initial_balance.toFixed(2)} جنيه</div>
            </div>
            
            <table>
                <thead>
                    <tr>
                        <th>التاريخ</th>
                        <th>البيان</th>
                        <th>مدين</th>
                        <th>دائن</th>
                        <th>الرصيد</th>
                    </tr>
                </thead>
                <tbody>
                    ${transactions.map(transaction => `
                        <tr>
                            <td>${transaction.date}</td>
                            <td>${transaction.description}</td>
                            <td class="debit">${transaction.is_debit ? transaction.amount.toFixed(2) + ' جنيه' : '-'}</td>
                            <td class="credit">${!transaction.is_debit ? transaction.amount.toFixed(2) + ' جنيه' : '-'}</td>
                            <td class="total-balance">${transaction.running_balance.toFixed(2)} جنيه</td>
                        </tr>
                    `).join('')}
                </tbody>
            </table>
            
            <div class="footer">
                <p>شكراً لتعاملكم معنا</p>
            </div>
            
            <div class="print-date">
                <p>تاريخ الطباعة: ${new Date().toLocaleDateString('ar-EG')}</p>
            </div>
        </body>
        </html>
    `);
    printWindow.document.close();
    printWindow.focus();
    printWindow.print();
    printWindow.close();
}
</script>
<?php $__env->stopSection(); ?>



<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\Users\MOAAZ\Downloads\invoice-app-updated (1)\invoice-app\invoice-app\resources\views/customers/show.blade.php ENDPATH**/ ?>