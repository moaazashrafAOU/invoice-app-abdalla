<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Invoice;
use App\Models\InvoiceItem;
use App\Models\Customer;
use App\Models\Product;
use App\Models\Payment; // ✅ مهم جداً

class InvoiceController extends Controller
{
    public function create() {
        $customers = Customer::all();
        $products = Product::all();
        return view('invoices.create', compact('customers','products'));
    }

    public function getCustomerBalance($id)
    {
        $customer = Customer::find($id);
        if (!$customer) {
            return response()->json(['balance' => 0]);
        }

        $totalInvoices = Invoice::where('customer_id', $id)->sum('total');
        $totalPayments = Payment::where('customer_id', $id)->sum('amount');
        $balance = $totalInvoices - $totalPayments;

        return response()->json(['balance' => $balance]);
    }

    public function show($id) {
        $invoice = Invoice::with('customer', 'items.product')->findOrFail($id);
        return view('invoices.show', compact('invoice'));
    }

    public function store(Request $request) {
        $request->validate([
            'customer_id' => 'required|exists:customers,id',
            'invoice_date' => 'required|date',
            'products.*' => 'required|exists:products,id',
            'prices.*' => 'required|numeric|min:0',
            'quantities.*' => 'required|numeric|min:1',
            'units.*' => 'required|string',
            'discount' => 'nullable|numeric|min:0',
        ]);

        $total = 0;
        foreach ($request->products as $index => $productId) {
            $lineTotal = $request->prices[$index] * $request->quantities[$index];
            $total += $lineTotal;
        }

        $discount = $request->discount ?? 0;
        $finalTotal = $total - $discount;

        $invoice = Invoice::create([
            'customer_id'      => $request->customer_id,
            'invoice_date'     => $request->invoice_date,
            'previous_balance' => $request->previous_balance ?? 0,
            'discount'         => $discount,
            'total'            => $finalTotal,
        ]);

        foreach ($request->products as $index => $productId) {
            $lineTotal = $request->prices[$index] * $request->quantities[$index];
            
            InvoiceItem::create([
                'invoice_id' => $invoice->id,
                'product_id' => $productId,
                'price'      => $request->prices[$index],
                'quantity'   => $request->quantities[$index],
                'unit'       => $request->units[$index] ?? 'قطعة',
                'total'      => $lineTotal,
            ]);
        }

        // تحديث رصيد العميل (اختياري لو عايز تعتمد عليه)
        $customer = Customer::find($request->customer_id);
        $customer->balance = $customer->balance + $finalTotal;
        $customer->save();

        return redirect()->route('invoices.show', $invoice->id)
                        ->with('success', 'تم إنشاء الفاتورة بنجاح');
    }

    public function index() {
        $invoices = Invoice::with('customer')->get();
        return view('invoices.index', compact('invoices'));
    }
}
