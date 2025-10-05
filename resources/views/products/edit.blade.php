@extends('layouts.app')

@section('header')
    <h2 class="font-semibold text-xl text-neutral-800 leading-tight">
        <i class="fas fa-edit ml-2"></i>
        {{ __('تعديل المنتج') }}
    </h2>
@endsection

@section('content')
<div class="max-w-xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <div class="card" data-aos="fade-up">
        <div class="flex items-center justify-between mb-6">
            <h1 class="text-2xl font-bold text-neutral-900 flex items-center gap-3">
                <i class="fas fa-edit text-primary-500"></i>
                تعديل المنتج: {{ $product->name }}
            </h1>
            <a href="{{ route('products.index') }}" class="btn-secondary-outline">
                <i class="fas fa-list ml-2"></i>
                قائمة المنتجات
            </a>
        </div>

        <form action="{{ route('products.update', $product->id) }}" method="POST">
            @csrf
            @method('PUT')
            <div class="mb-6">
                <label for="name" class="form-label">اسم المنتج <span class="text-error-500">*</span></label>
                <input type="text" class="form-input" name="name" id="name" value="{{ old('name', $product->name) }}" required autofocus>
                @error('name')
                    <p class="text-error-500 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>
            <div class="mb-6">
                <label for="price" class="form-label">السعر</label>
                <input type="number" step="0.01" class="form-input" name="price" id="price" value="{{ old('price', $product->price) }}">
                @error('price')
                    <p class="text-error-500 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>
            
            <div class="flex justify-end gap-4">
                <a href="{{ route('products.index') }}" class="btn-secondary">
                    <i class="fas fa-arrow-right ml-2"></i>
                    إلغاء
                </a>
                <button type="submit" class="btn-primary">
                    <i class="fas fa-save ml-2"></i>
                    تحديث المنتج
                </button>
            </div>
        </form>
    </div>
</div>
@endsection


