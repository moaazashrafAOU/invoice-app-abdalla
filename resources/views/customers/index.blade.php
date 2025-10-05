@extends('layouts.app')

@section('header')
    <h2 class="font-semibold text-xl text-neutral-800 leading-tight">
        <i class="fas fa-users ml-2"></i>
        {{ __('إدارة العملاء') }}
    </h2>
@endsection

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-3xl font-bold text-neutral-900">
            قائمة العملاء
        </h1>
        <a href="{{ route('customers.create') }}" class="btn-primary">
            <i class="fas fa-plus ml-2"></i>
            إضافة عميل جديد
        </a>
    </div>

    @if($customers->count() > 0)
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
                    @foreach($customers as $customer)
                    <tr class="hover:bg-neutral-50 transition-colors duration-200">
                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-neutral-900">{{ $customer->name }}</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-neutral-600">{{ $customer->phone }}</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-neutral-600">{{ $customer->address }}</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-neutral-600">{{ $customer->email }}</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm">
                            <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full {{ $customer->balance >= 0 ? 'bg-secondary-100 text-secondary-800' : 'bg-error-100 text-error-800' }}">
                                {{ number_format($customer->balance, 2) }} ج.م
                            </span>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-center text-sm font-medium">
                            <div class="flex items-center justify-center gap-2">
                                <a href="{{ route('customers.show', $customer->id) }}" class="btn-icon-info" data-tooltip="عرض">
                                    <i class="fas fa-eye"></i>
                                </a>
                                <a href="{{ route('customers.edit', $customer->id) }}" class="btn-icon-warning" data-tooltip="تعديل">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <form action="{{ route('customers.destroy', $customer->id) }}" method="POST" class="inline-block" onsubmit="return confirm('هل أنت متأكد من حذف هذا العميل؟');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn-icon-error" data-tooltip="حذف">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
    @else
        <div class="card text-center py-12">
            <i class="fas fa-users text-primary-400 text-6xl mb-4"></i>
            <p class="text-xl text-neutral-600 mb-4">لا يوجد عملاء مسجلون حتى الآن.</p>
            <p class="text-neutral-500 mb-6">ابدأ بإضافة عميل جديد لإدارة فواتيرك ومديونياتك.</p>
            <a href="{{ route('customers.create') }}" class="btn-primary inline-flex">
                <i class="fas fa-plus ml-2"></i>
                إضافة عميل جديد
            </a>
        </div>
    @endif
</div>
@endsection


