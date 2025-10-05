@extends('layouts.guest')

@section('content')
<div class="relative min-h-screen bg-neutral-100 flex flex-col items-center justify-center selection:bg-primary-500 selection:text-white">
    <div class="relative w-full max-w-2xl px-6 lg:max-w-7xl">
        <header class="grid grid-cols-2 items-center gap-2 py-10 lg:grid-cols-3">
            @if (Route::has('login'))
                <nav class="-mx-3 flex flex-1 justify-end">
                    @auth
                        <a
                            href="{{ url('/dashboard') }}"
                            class="rounded-md px-3 py-2 text-neutral-700 ring-1 ring-transparent transition hover:text-neutral-900 focus:outline-none focus:ring-2 focus:ring-primary-500 focus:ring-offset-2 {{ Request::is('dashboard') ? 'bg-primary-500 text-white' : '' }}"
                        >
                            الداشبورد
                        </a>
                    @else
                        <a
                            href="{{ route('login') }}"
                            class="rounded-md px-3 py-2 text-neutral-700 ring-1 ring-transparent transition hover:text-neutral-900 focus:outline-none focus:ring-2 focus:ring-primary-500 focus:ring-offset-2 {{ Request::is('login') ? 'bg-primary-500 text-white' : '' }}"
                        >
                            تسجيل الدخول
                        </a>

                        @if (Route::has('register'))
                            <a
                                href="{{ route('register') }}"
                                class="rounded-md px-3 py-2 text-neutral-700 ring-1 ring-transparent transition hover:text-neutral-900 focus:outline-none focus:ring-2 focus:ring-primary-500 focus:ring-offset-2 {{ Request::is('register') ? 'bg-primary-500 text-white' : '' }}"
                            >
                                التسجيل
                            </a>
                        @endif
                    @endauth
                </nav>
            @endif
        </header>

        <main class="mt-6">
            <div class="flex flex-col items-center justify-center text-center">
                <img src="{{ asset('images/logo.png') }}" alt="شعار الشركة" class="h-24 w-auto mb-6" data-aos="zoom-in">
                <h1 class="text-5xl font-extrabold text-neutral-900 mb-4" data-aos="fade-up" data-aos-delay="100">
                    نظام الرضوان لإدارة الفواتير
                </h1>
                <p class="text-xl text-neutral-600 mb-8 max-w-2xl" data-aos="fade-up" data-aos-delay="200">
                    حلول متكاملة لاحتياجات عملك في إدارة العملاء، الفواتير، والتحصيلات بكفاءة واحترافية.
                </p>
                <div class="flex gap-4" data-aos="fade-up" data-aos-delay="300">
                    <a href="{{ route('login') }}" class="btn-primary btn-lg">
                        <i class="fas fa-sign-in-alt ml-2"></i>
                        ابدأ الآن
                    </a>
                    <a href="#features" class="btn-secondary-outline btn-lg">
                        <i class="fas fa-info-circle ml-2"></i>
                        اكتشف الميزات
                    </a>
                </div>
            </div>

            <section id="features" class="py-20 bg-white rounded-xl shadow-lg mt-20" data-aos="fade-up">
                <h2 class="text-4xl font-bold text-center text-neutral-900 mb-12">
                    ميزات تجعل عملك أسهل
                </h2>
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8 px-8">
                    <div class="feature-card" data-aos="fade-up">
                        <div class="icon-wrapper bg-primary-100 text-primary-600">
                            <i class="fas fa-users"></i>
                        </div>
                        <h3 class="text-xl font-semibold text-neutral-900 mb-2">إدارة العملاء</h3>
                        <p class="text-neutral-600">نظام شامل لإضافة وتعديل بيانات العملاء، وتتبع أرصدتهم وكشوف حساباتهم.</p>
                    </div>
                    <div class="feature-card" data-aos="fade-up" data-aos-delay="100">
                        <div class="icon-wrapper bg-secondary-100 text-secondary-600">
                            <i class="fas fa-file-invoice-dollar"></i>
                        </div>
                        <h3 class="text-xl font-semibold text-neutral-900 mb-2">إنشاء الفواتير</h3>
                        <p class="text-neutral-600">إصدار فواتير احترافية بسهولة، مع حساب تلقائي للإجماليات والخصومات.</p>
                    </div>
                    <div class="feature-card" data-aos="fade-up" data-aos-delay="200">
                        <div class="icon-wrapper bg-warning-100 text-warning-600">
                            <i class="fas fa-money-bill-wave"></i>
                        </div>
                        <h3 class="text-xl font-semibold text-neutral-900 mb-2">تتبع التحصيلات</h3>
                        <p class="text-neutral-600">تسجيل المدفوعات وتحديث أرصدة العملاء تلقائيًا، مع تقارير دقيقة.</p>
                    </div>
                    <div class="feature-card" data-aos="fade-up" data-aos-delay="300">
                        <div class="icon-wrapper bg-error-100 text-error-600">
                            <i class="fas fa-boxes"></i>
                        </div>
                        <h3 class="text-xl font-semibold text-neutral-900 mb-2">إدارة المنتجات</h3>
                        <p class="text-neutral-600">تنظيم المنتجات والخدمات الخاصة بك، وتحديد أسعارها بسهولة.</p>
                    </div>
                    <div class="feature-card" data-aos="fade-up" data-aos-delay="400">
                        <div class="icon-wrapper bg-blue-100 text-blue-600">
                            <i class="fas fa-chart-line"></i>
                        </div>
                        <h3 class="text-xl font-semibold text-neutral-900 mb-2">تقارير شاملة</h3>
                        <p class="text-neutral-600">الحصول على رؤى قيمة حول أداء عملك من خلال تقارير مفصلة.</p>
                    </div>
                    <div class="feature-card" data-aos="fade-up" data-aos-delay="500">
                        <div class="icon-wrapper bg-green-100 text-green-600">
                            <i class="fas fa-print"></i>
                        </div>
                        <h3 class="text-xl font-semibold text-neutral-900 mb-2">طباعة احترافية</h3>
                        <p class="text-neutral-600">طباعة الفواتير وكشوف الحسابات بتصميم أنيق واحترافي.</p>
                    </div>
                </div>
            </section>

            <section class="py-20 bg-primary-600 text-white rounded-xl shadow-lg mt-20" data-aos="fade-up">
                <div class="text-center max-w-3xl mx-auto">
                    <h2 class="text-4xl font-bold mb-6">ابدأ رحلتك نحو إدارة مالية أفضل</h2>
                    <p class="text-xl mb-8">
                        انضم إلى المئات من الشركات التي تعتمد على نظام الرضوان لتبسيط عملياتها المالية وتحقيق النمو.
                    </p>
                    <a href="{{ route('register') }}" class="btn-light btn-lg">
                        <i class="fas fa-user-plus ml-2"></i>
                        سجل الآن مجانًا
                    </a>
                </div>
            </section>
        </main>

        <footer class="py-16 text-center text-sm text-neutral-500">
            نظام الرضوان لإدارة الفواتير © {{ date('Y') }} جميع الحقوق محفوظة.
        </footer>
    </div>
</div>

<script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
<script>
    AOS.init({
        duration: 800,
        once: true,
        mirror: false,
    });
</script>
@endsection


