<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\Invoice;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        // 📊 إحصائيات عامة
        $totalCustomers = Customer::count();
        $totalInvoices  = Invoice::count();
        $totalSales     = Invoice::sum('total'); 

        $lastInvoice    = Invoice::latest()->first();

        // 🟡 اجمالي المديونية (الفواتير الغير مدفوعة)
        $totalDebt = Invoice::where('status', 'unpaid')->sum('total'); 
        // بديل لو عندك عمود للمديونية (remaining)
        // $totalDebt = Invoice::sum('remaining');

        // 🟢 احصائيات المبيعات لكل شهر
        $salesByMonth = Invoice::selectRaw('MONTH(created_at) as month, SUM(total) as total')
            ->groupBy('month')
            ->orderBy('month')
            ->pluck('total', 'month')
            ->toArray();

        // أسماء الشهور بالعربي
        $arabicMonths = [
            1 => 'يناير',
            2 => 'فبراير',
            3 => 'مارس',
            4 => 'أبريل',
            5 => 'مايو',
            6 => 'يونيو',
            7 => 'يوليو',
            8 => 'أغسطس',
            9 => 'سبتمبر',
            10 => 'أكتوبر',
            11 => 'نوفمبر',
            12 => 'ديسمبر',
        ];

        // تجهيز البيانات للجرافيك
        $months = [];
        $sales  = [];
        for ($i = 1; $i <= 12; $i++) {
            $months[] = $arabicMonths[$i]; 
            $sales[]  = $salesByMonth[$i] ?? 0; 
        }

        // ✅ fallback values لو مفيش بيانات
        if (empty(array_filter($sales))) {
            $months = ['يناير', 'فبراير', 'مارس', 'أبريل', 'مايو', 'يونيو'];
            $sales  = [15000, 22000, 18000, 25000, 30000, 28000];
        }

        // 🆕 آخر 5 فواتير
        $latestInvoices = Invoice::with('customer')
            ->latest()
            ->take(5)
            ->get();

        // 🆕 أفضل العملاء (Top 5)
        $topCustomers = Customer::withCount('invoices')
            ->withSum('invoices', 'total')
            ->orderByDesc('invoices_sum_total')
            ->take(5)
            ->get();

        return view('dashboard', compact(
            'totalCustomers',
            'totalInvoices',
            'totalSales',
            'totalDebt',
            'lastInvoice',
            'months',
            'sales',
            'latestInvoices',
            'topCustomers' // 🆕 ضفنا المتغير هنا
        ));
    }
}
