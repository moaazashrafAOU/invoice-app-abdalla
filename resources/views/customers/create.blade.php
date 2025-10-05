@extends('layouts.app')

@section('header')
    <h2 class="font-semibold text-xl text-neutral-800 leading-tight">
        <i class="fas fa-user-plus ml-2"></i>
        {{ __('إضافة عميل جديد') }}
    </h2>
@endsection

@section('content')
<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <div class="card" data-aos="fade-up">
        <div class="flex items-center justify-between mb-6">
            <h1 class="text-2xl font-bold text-neutral-900 flex items-center gap-3">
                <i class="fas fa-user-plus text-primary-500"></i>
                إضافة عميل جديد
            </h1>
        </div>

        <form action="{{ route('customers.store') }}" method="POST">
            @csrf
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                <!-- Name -->
                <div>
                    <label for="name" class="form-label">الاسم</label>
                    <input type="text" name="name" id="name" class="form-input" value="{{ old('name') }}" required autofocus>
                    @error('name')
                        <p class="text-error-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Phone -->
                <div>
                    <label for="phone" class="form-label">رقم التليفون</label>
                    <input type="text" name="phone" id="phone" class="form-input" value="{{ old('phone') }}" required>
                    @error('phone')
                        <p class="text-error-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <div class="mb-6">
                <label for="address" class="form-label">العنوان</label>
                <input type="text" name="address" id="address" class="form-input" value="{{ old('address') }}">
                @error('address')
                    <p class="text-error-500 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="mb-6">
                <label for="email" class="form-label">البريد الإلكتروني (اختياري)</label>
                <input type="email" name="email" id="email" class="form-input" value="{{ old('email') }}">
                @error('email')
                    <p class="text-error-500 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="mb-6">
                <label for="initial_balance" class="form-label">رصيد أول المدة</label>
                <input type="number" name="initial_balance" id="initial_balance" class="form-input" step="0.01" value="{{ old('initial_balance', 0) }}">
                <p class="text-sm text-neutral-500 mt-1">الرصيد الذي سيبدأ به العميل في النظام (يمكن أن يكون سالبًا للمديونية)</p>
                @error('initial_balance')
                    <p class="text-error-500 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="flex justify-end gap-4">
                <a href="{{ route('customers.index') }}" class="btn-secondary">
                    <i class="fas fa-arrow-right ml-2"></i>
                    إلغاء
                </a>
                <button type="submit" class="btn-primary">
                    <i class="fas fa-save ml-2"></i>
                    حفظ العميل
                </button>
            </div>
        </form>
    </div>
</div>
@endsection


