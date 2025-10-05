@extends('layouts.app')

@section('header')
    <h2 class="font-semibold text-xl text-neutral-800 leading-tight">
        <i class="fas fa-file-invoice ml-2"></i>
        {{ __('إدارة الفواتير') }}
    </h2>
@endsection

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-3xl font-bold text-neutral-900">
            قائمة الفواتير
        </h1>
        <a href="{{ route('invoices.create') }}" class="btn-primary">
            <i class="fas fa-plus ml-2"></i>
            إنشاء فاتورة جديدة
        </a>
    </div>

    @if($invoices->isEmpty())
        <div class="card text-center py-12">
            <i class="fas fa-file-invoice text-primary-400 text-6xl mb-4"></i>
            <p class="text-xl text-neutral-600 mb-4">لا توجد فواتير حتى الآن.</p>
            <p class="text-neutral-500 mb-6">ابدأ بإنشاء فاتورة جديدة لتتبع مبيعاتك.</p>
            <a href="{{ route('invoices.create') }}" class="btn-primary inline-flex">
                <i class="fas fa-plus ml-2"></i>
                إنشاء فاتورة جديدة
            </a>
        </div>
    @else
        <div class="card p-0 overflow-hidden">
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-neutral-200">
                    <thead class="bg-neutral-50">
                        <tr>
                            <th scope="col" class="px-6 py-3 text-right text-xs font-medium text-neutral-500 uppercase tracking-wider">رقم الفاتورة</th>
                            <th scope="col" class="px-6 py-3 text-right text-xs font-medium text-neutral-500 uppercase tracking-wider">العميل</th>
                            <th scope="col" class="px-6 py-3 text-right text-xs font-medium text-neutral-500 uppercase tracking-wider">تاريخ الفاتورة</th>
                            <th scope="col" class="px-6 py-3 text-right text-xs font-medium text-neutral-500 uppercase tracking-wider">الإجمالي النهائي</th>
                            <th scope="col" class="px-6 py-3 text-center text-xs font-medium text-neutral-500 uppercase tracking-wider">الإجراءات</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-neutral-200">
                        @foreach($invoices as $invoice)
                            <tr class="hover:bg-neutral-50 transition-colors duration-200">
                                <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-neutral-900">#{{ $invoice->id }}</td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-neutral-600">{{ $invoice->customer->name }}</td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-neutral-600">{{ $invoice->invoice_date }}</td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm font-bold text-primary-600">{{ number_format($invoice->total - $invoice->discount, 2) }} ج.م</td>
                                <td class="px-6 py-4 whitespace-nowrap text-center text-sm font-medium">
                                    <a href="{{ route('invoices.show', $invoice->id) }}" class="btn-icon-primary" data-tooltip="عرض الفاتورة">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    @endif
</div>
@endsection


