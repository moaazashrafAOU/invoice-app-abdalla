<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\InvoiceController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PasswordController;
use App\Http\Controllers\PaymentController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| هنا هتسجل كل الراوتس بتاعة الويب. 
| كلها بتشتغل من خلال RouteServiceProvider.
|
*/

// ✅ راوت الـ Payments
Route::resource('payments', PaymentController::class);

// ✅ الصفحة الرئيسية (لو لوج إن يروح على الهوم، لو مش عامل لوج إن يروح على صفحة اللوج إن)
Route::get('/', function () {
    if (auth()->check()) {
        return redirect()->route('home');
    }
    return redirect()->route('login');
});

// ✅ صفحة الهوم الجديدة (بعد تسجيل الدخول فقط)
Route::get('/home', function () {
    return view('home');
})->middleware(['auth'])->name('home');

// ✅ صفحة الداشبورد (بعد تسجيل الدخول فقط)
Route::get('/dashboard', [\App\Http\Controllers\DashboardController::class, 'index'])
    ->middleware(['auth'])
    ->name('dashboard');

// ✅ كل الراوتس دي مش هتشتغل غير بعد تسجيل الدخول
Route::middleware(['auth'])->group(function () {

    Route::resource('customers', CustomerController::class);
    Route::resource('invoices', InvoiceController::class);

    // ✅ راوت جلب الرصيد بتاع العميل
    Route::get('/customer/{id}/balance', [InvoiceController::class, 'getCustomerBalance']);

    // ✅ بروفايل يوزر
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // ✅ تحديث الباسورد
    Route::put('/user/password', [PasswordController::class, 'update'])->name('password.update');
});

// ✅ دي مهمة عشان تجيب اللوج إن/لوج آوت
require __DIR__.'/auth.php';
