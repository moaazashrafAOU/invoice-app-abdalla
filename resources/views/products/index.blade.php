@extends(\'layouts.app\')

@section(\'header\')
    <h2 class=\'font-semibold text-xl text-neutral-800 leading-tight\'>
        <i class=\'fas fa-boxes ml-2\'></i>
        {{ __(\'إدارة المنتجات\') }}
    </h2>
@endsection

@section(\'content\')
<div class=\'max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8\'>
    <div class=\'flex justify-between items-center mb-6\'>
        <h1 class=\'text-3xl font-bold text-neutral-900\'>
            قائمة المنتجات
        </h1>
        <a href=\'{{ route(\'products.create\') }}\' class=\'btn-primary\'>
            <i class=\'fas fa-plus ml-2\'></i>
            إضافة منتج جديد
        </a>
    </div>

    @if($products->isEmpty())
        <div class=\'card text-center py-12\'>
            <i class=\'fas fa-box-open text-primary-400 text-6xl mb-4\'></i>
            <p class=\'text-xl text-neutral-600 mb-4\'>لا توجد منتجات مسجلة حتى الآن.</p>
            <p class=\'text-neutral-500 mb-6\'>ابدأ بإضافة منتج جديد لإدارة مخزونك.</p>
            <a href=\'{{ route(\'products.create\') }}\' class=\'btn-primary inline-flex\'>
                <i class=\'fas fa-plus ml-2\'></i>
                إضافة منتج جديد
            </a>
        </div>
    @else
        <div class=\'card p-0 overflow-hidden\'>
            <div class=\'overflow-x-auto\'>
                <table class=\'min-w-full divide-y divide-neutral-200\'>
                    <thead class=\'bg-neutral-50\'>
                        <tr>
                            <th scope=\'col\' class=\'px-6 py-3 text-right text-xs font-medium text-neutral-500 uppercase tracking-wider\'>#</th>
                            <th scope=\'col\' class=\'px-6 py-3 text-right text-xs font-medium text-neutral-500 uppercase tracking-wider\'>اسم المنتج</th>
                            <th scope=\'col\' class=\'px-6 py-3 text-center text-xs font-medium text-neutral-500 uppercase tracking-wider\'>الإجراءات</th>
                        </tr>
                    </thead>
                    <tbody class=\'bg-white divide-y divide-neutral-200\'>
                        @foreach($products as $product)
                            <tr class=\'hover:bg-neutral-50 transition-colors duration-200\'>
                                <td class=\'px-6 py-4 whitespace-nowrap text-sm font-medium text-neutral-900\'>{{ $loop->iteration }}</td>
                                <td class=\'px-6 py-4 whitespace-nowrap text-sm text-neutral-600\'>{{ $product->name }}</td>
                                <td class=\'px-6 py-4 whitespace-nowrap text-center text-sm font-medium\'>
                                    <a href=\'{{ route(\'products.edit\', $product->id) }}\' class=\'btn-icon-primary\'>
                                        <i class=\'fas fa-edit\'></i>
                                    </a>
                                    <form action=\'{{ route(\'products.destroy\', $product->id) }}\' method=\'POST\' class=\'inline-block ml-2\'>
                                        @csrf
                                        @method(\'DELETE\')
                                        <button type=\'submit\' class=\'btn-icon-error\' onclick=\'return confirm(\

