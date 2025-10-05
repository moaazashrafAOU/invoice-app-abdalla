<nav x-data="{ open: false, profileOpen: false }" 
     class="bg-white shadow-md border-b border-gray-200 sticky top-0 z-40 no-print transition-all duration-300">

    <!-- Container -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-16 items-center">

            <!-- Logo -->
            <a href="<?php echo e(route('home')); ?>" class="flex items-center gap-3 group">
                <img src="<?php echo e(asset('images/logo.png')); ?>" alt="شعار الشركة" 
                     class="w-10 h-10 object-contain rounded-lg group-hover:scale-110 transition-transform duration-300">
                <div class="hidden sm:block">
                    <h1 class="text-xl font-bold text-gray-800">نظام الفواتير</h1>
                    <p class="text-xs text-gray-500">إدارة احترافية</p>
                </div>
            </a>

            <!-- Desktop Nav Links -->
            <div class="hidden lg:flex items-center space-x-reverse space-x-6">
                <a href="<?php echo e(route('home')); ?>" 
                   class="nav-link <?php echo e(request()->routeIs('home') ? 'active' : ''); ?>">
                    <i class="fas fa-home ml-2"></i> الرئيسية
                </a>
                <a href="<?php echo e(route('dashboard')); ?>" 
                   class="nav-link <?php echo e(request()->routeIs('dashboard') ? 'active' : ''); ?>">
                    <i class="fas fa-chart-line ml-2"></i> لوحة التحكم
                </a>
                <a href="<?php echo e(route('invoices.index')); ?>" 
                   class="nav-link <?php echo e(request()->routeIs('invoices.*') ? 'active' : ''); ?>">
                    <i class="fas fa-file-invoice ml-2"></i> الفواتير
                </a>
                <a href="<?php echo e(route('customers.index')); ?>" 
                   class="nav-link <?php echo e(request()->routeIs('customers.*') ? 'active' : ''); ?>">
                    <i class="fas fa-users ml-2"></i> العملاء
                </a>
                <a href="<?php echo e(route('payments.index')); ?>" 
                   class="nav-link <?php echo e(request()->routeIs('payments.*') ? 'active' : ''); ?>">
                    <i class="fas fa-money-bill-wave ml-2"></i> التحصيلات
                </a>
                <?php if(Route::has('products.index')): ?>
                <a href="<?php echo e(route('products.index')); ?>" 
                   class="nav-link <?php echo e(request()->routeIs('products.*') ? 'active' : ''); ?>">
                    <i class="fas fa-box ml-2"></i> المنتجات
                </a>
                <?php endif; ?>
            </div>

            <!-- Right Side -->
            <div class="flex items-center gap-4">
                
                <!-- Quick Actions -->
                <div class="hidden md:flex items-center gap-2">
                    <a href="<?php echo e(route('invoices.create')); ?>" 
                       class="btn-primary-sm hover:scale-105 transition-transform duration-200">
                        <i class="fas fa-plus"></i>
                        <span class="hidden lg:inline">فاتورة جديدة</span>
                    </a>
                    <a href="<?php echo e(route('payments.create')); ?>" 
                       class="btn-success-sm hover:scale-105 transition-transform duration-200">
                        <i class="fas fa-money-bill-wave"></i>
                        <span class="hidden lg:inline">تحصيل جديد</span>
                    </a>
                    <a href="<?php echo e(route('customers.create')); ?>" 
                       class="btn-secondary-sm hover:scale-105 transition-transform duration-200">
                        <i class="fas fa-user-plus"></i>
                        <span class="hidden lg:inline">عميل جديد</span>
                    </a>
                </div>

                <!-- Notifications -->
                <div class="relative">
                    <button class="p-2 text-gray-600 hover:text-blue-600 hover:bg-blue-50 rounded-lg transition-all duration-200">
                        <i class="fas fa-bell text-lg"></i>
                        <span class="absolute -top-1 -right-1 w-5 h-5 bg-red-500 text-white text-xs rounded-full flex items-center justify-center animate-pulse">3</span>
                    </button>
                </div>

                <!-- Profile Dropdown -->
                <?php if(auth()->guard()->check()): ?>
                <div class="relative" x-data="{ open: false }">
                    <button @click="open = !open" 
                            class="flex items-center gap-3 p-2 rounded-lg hover:bg-gray-100 transition-all duration-200">
                        <div class="w-8 h-8 bg-blue-600 rounded-full flex items-center justify-center">
                            <span class="text-white font-semibold text-sm"><?php echo e(substr(Auth::user()->name, 0, 1)); ?></span>
                        </div>
                        <div class="hidden sm:block text-right">
                            <p class="text-sm font-semibold text-gray-900"><?php echo e(Auth::user()->name); ?></p>
                            <p class="text-xs text-gray-500"><?php echo e(Auth::user()->email); ?></p>
                        </div>
                        <i class="fas fa-chevron-down text-gray-400 transition-transform duration-200"
                           :class="{ 'rotate-180': open }"></i>
                    </button>

                    <!-- Dropdown -->
                    <div x-show="open" @click.away="open = false" 
                         x-transition:enter="transition ease-out duration-200"
                         x-transition:enter-start="opacity-0 translate-y-2"
                         x-transition:enter-end="opacity-100 translate-y-0"
                         x-transition:leave="transition ease-in duration-150"
                         x-transition:leave-start="opacity-100 translate-y-0"
                         x-transition:leave-end="opacity-0 translate-y-2"
                         class="absolute left-0 mt-2 w-56 bg-white rounded-xl shadow-lg border border-gray-200 py-2 z-50">
                        
                        <div class="px-4 py-3 border-b border-gray-100">
                            <p class="text-sm font-semibold text-gray-900"><?php echo e(Auth::user()->name); ?></p>
                            <p class="text-xs text-gray-500"><?php echo e(Auth::user()->email); ?></p>
                        </div>

                        <div class="flex flex-col">
                            <a href="<?php echo e(route('profile.edit')); ?>" class="dropdown-link">
                                <i class="fas fa-user-cog ml-3 text-blue-500"></i> الملف الشخصي
                            </a>
                            <a href="<?php echo e(route('dashboard')); ?>" class="dropdown-link">
                                <i class="fas fa-chart-line ml-3 text-green-500"></i> لوحة التحكم
                            </a>
                            <a href="#" class="dropdown-link">
                                <i class="fas fa-cog ml-3 text-yellow-500"></i> الإعدادات
                            </a>
                            <a href="#" class="dropdown-link">
                                <i class="fas fa-question-circle ml-3 text-indigo-500"></i> المساعدة
                            </a>
                        </div>

                        <form method="POST" action="<?php echo e(route('logout')); ?>" class="border-t border-gray-100 mt-2">
                            <?php echo csrf_field(); ?>
                            <button type="submit" 
                                    class="dropdown-link text-red-600 hover:bg-red-50 w-full text-right">
                                <i class="fas fa-sign-out-alt ml-3"></i> تسجيل الخروج
                            </button>
                        </form>
                    </div>
                </div>
                <?php endif; ?>

                <!-- Mobile Menu -->
                <div class="lg:hidden">
                    <button @click="open = !open" 
                            class="p-2 rounded-lg text-gray-600 hover:text-blue-600 hover:bg-blue-50 transition-all duration-200">
                        <i class="fas fa-bars text-xl"></i>
                    </button>
                </div>
            </div>
        </div>
    </div>
</nav>
<?php /**PATH C:\Users\MOAAZ\Downloads\invoice-app-updated (1)\invoice-app\invoice-app\resources\views/layouts/navigation.blade.php ENDPATH**/ ?>