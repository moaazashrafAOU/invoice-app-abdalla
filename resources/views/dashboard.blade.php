@extends('layouts.app')

@section('content')
<div class="p-6 space-y-8">
    <!-- Dashboard Header -->
    <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-6">
        <h2 class="text-3xl font-bold text-secondary-700 flex items-center gap-3">
            <i class="fas fa-tachometer-alt text-primary-500"></i>
            لوحة التحكم
        </h2>
        <a href="{{ route('invoices.create') }}" 
           class="px-5 py-2.5 bg-gradient-to-r from-primary-500 to-primary-600 text-white rounded-2xl shadow-md hover:shadow-lg transition duration-300 flex items-center gap-2">
            <i class="fas fa-plus-circle"></i>
            إنشاء فاتورة جديدة
        </a>
    </div>

    <!-- Statistics Cards -->
    <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-4 gap-6">
        <!-- Total Customers -->
        <div class="p-6 bg-white rounded-2xl shadow hover:shadow-lg transition-all duration-300">
            <div class="flex items-center gap-4">
                <div class="w-14 h-14 flex items-center justify-center rounded-full bg-primary-100 text-primary-600">
                    <i class="fas fa-users text-2xl"></i>
                </div>
                <div>
                    <h3 class="text-sm font-semibold text-neutral-500">إجمالي العملاء</h3>
                    <p class="text-2xl font-bold text-secondary-700">{{ $totalCustomers }}</p>
                </div>
            </div>
        </div>

        <!-- Total Invoices -->
        <div class="p-6 bg-white rounded-2xl shadow hover:shadow-lg transition-all duration-300">
            <div class="flex items-center gap-4">
                <div class="w-14 h-14 flex items-center justify-center rounded-full bg-secondary-100 text-secondary-600">
                    <i class="fas fa-file-invoice text-2xl"></i>
                </div>
                <div>
                    <h3 class="text-sm font-semibold text-neutral-500">إجمالي الفواتير</h3>
                    <p class="text-2xl font-bold text-secondary-700">{{ $totalInvoices }}</p>
                </div>
            </div>
        </div>

        <!-- Total Sales -->
        <div class="p-6 bg-white rounded-2xl shadow hover:shadow-lg transition-all duration-300">
            <div class="flex items-center gap-4">
                <div class="w-14 h-14 flex items-center justify-center rounded-full bg-success-100 text-success-600">
                    <i class="fas fa-dollar-sign text-2xl"></i>
                </div>
                <div>
                    <h3 class="text-sm font-semibold text-neutral-500">إجمالي المبيعات</h3>
                    <p class="text-2xl font-bold text-secondary-700">{{ number_format($totalSales, 0) }} ج.م</p>
                </div>
            </div>
        </div>

        <!-- Total Debt -->
        <div class="p-6 bg-white rounded-2xl shadow hover:shadow-lg transition-all duration-300">
            <div class="flex items-center gap-4">
                <div class="w-14 h-14 flex items-center justify-center rounded-full bg-warning-100 text-warning-600">
                    <i class="fas fa-exclamation-circle text-2xl"></i>
                </div>
                <div>
                    <h3 class="text-sm font-semibold text-neutral-500">إجمالي المديونية</h3>
                    <p class="text-2xl font-bold text-secondary-700">{{ number_format($totalDebt, 0) }} ج.م</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Sales Chart -->
    <div class="p-6 bg-white rounded-2xl shadow hover:shadow-lg transition duration-300">
        <h3 class="text-2xl font-bold text-secondary-700 mb-6 flex items-center gap-2">
            <i class="fas fa-chart-line text-primary-500"></i>
            المبيعات الشهرية
        </h3>
        <canvas id="salesChart" class="w-full h-64"></canvas>
    </div>

    <!-- Latest Invoices & Top Customers -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <!-- Latest Invoices -->
        <div class="p-6 bg-white rounded-2xl shadow hover:shadow-lg transition duration-300">
            <h3 class="text-2xl font-bold text-secondary-700 mb-6 flex items-center gap-2">
                <i class="fas fa-receipt text-primary-500"></i>
                آخر الفواتير
            </h3>
            <div class="space-y-4">
                @forelse($latestInvoices as $invoice)
                    <div class="p-4 bg-neutral-50 rounded-xl hover:bg-neutral-100 flex justify-between items-center transition">
                        <div>
                            <p class="font-semibold text-secondary-700">فاتورة #{{ $invoice->id }}</p>
                            <p class="text-sm text-neutral-500">{{ $invoice->customer->name ?? '---' }}</p>
                        </div>
                        <div class="text-right">
                            <p class="font-bold text-primary-600">{{ number_format($invoice->total, 0) }} ج.م</p>
                            <span class="text-xs px-2 py-1 rounded-full 
                                @if($invoice->status == 'paid') bg-success-100 text-success-700
                                @elseif($invoice->status == 'unpaid') bg-warning-100 text-warning-700
                                @else bg-neutral-200 text-neutral-700 @endif">
                                {{ $invoice->status }}
                            </span>
                        </div>
                    </div>
                @empty
                    <p class="text-neutral-500 text-center">لا توجد فواتير حالياً</p>
                @endforelse
            </div>
        </div>

        <!-- Top Customers -->
        <div class="p-6 bg-white rounded-2xl shadow hover:shadow-lg transition duration-300">
            <h3 class="text-2xl font-bold text-secondary-700 mb-6 flex items-center gap-2">
                <i class="fas fa-star text-primary-500"></i>
                أفضل العملاء
            </h3>
            <div class="space-y-4">
                @forelse($topCustomers ?? [] as $index => $customer)
                    <div class="flex items-center justify-between p-4 bg-neutral-50 rounded-xl hover:bg-neutral-100 transition">
                        <div class="flex items-center gap-4">
                            <div class="w-12 h-12 rounded-full bg-gradient-to-br from-primary-400 to-primary-600 text-white font-bold flex items-center justify-center">
                                {{ $index + 1 }}
                            </div>
                            <div>
                                <p class="font-semibold text-secondary-700">{{ $customer->name }}</p>
                                <p class="text-sm text-neutral-500">{{ $customer->invoices_count }} فاتورة</p>
                            </div>
                        </div>
                        <div class="text-right">
                            <p class="font-bold text-primary-600">{{ number_format($customer->invoices_sum_total ?? 0, 0) }} ج.م</p>
                        </div>
                    </div>
                @empty
                    <p class="text-neutral-500 text-center">لا يوجد عملاء مميزين حالياً</p>
                @endforelse
            </div>
        </div>
    </div>
</div>

<!-- Chart Script -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    const ctx = document.getElementById('salesChart').getContext('2d');
    new Chart(ctx, {
        type: 'line',
        data: {
            labels: @json($months),
            datasets: [{
                label: 'المبيعات',
                data: @json($sales),
                borderColor: '#3B82F6',
                backgroundColor: 'rgba(59, 130, 246, 0.2)',
                borderWidth: 3,
                tension: 0.4,
                fill: true,
                pointBackgroundColor: '#3B82F6',
                pointRadius: 5,
                pointHoverRadius: 7
            }]
        },
        options: {
            responsive: true,
            plugins: { legend: { display: false } },
            scales: {
                y: { ticks: { beginAtZero: true } }
            }
        }
    });
</script>
@endsection
