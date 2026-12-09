<?php

namespace App\Http\Controllers;

use App\Models\{Product, ProductPurchase, Supplier};
use App\Support\SimplePdfInvoice;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PurchaseController extends Controller
{
    public function index()
    {
        return view('purchases.index', [
            'purchases' => ProductPurchase::with(['product', 'supplier'])->latest()->get(),
            'products'  => Product::orderBy('name')->get(),
            'suppliers' => Supplier::orderBy('name')->get(),
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'product_id'  => 'required|exists:products,id',
            'supplier_id' => 'required|exists:suppliers,id',
            'qty'         => 'required|integer|min:1',
            'date'        => 'required|date',
        ]);

        DB::transaction(function () use ($data) {
            ProductPurchase::create($data);
            Product::where('id', $data['product_id'])->increment('qty', (int) $data['qty']);
        });

        return back()->with('success', 'Pembelian barang dicatat & stok produk otomatis bertambah.');
    }

    public function invoice(ProductPurchase $purchase)
    {
        $purchase->load(['product', 'supplier']);
        return view('purchases.invoice', compact('purchase'));
    }

    public function exportPdf(ProductPurchase $purchase)
    {
        $purchase->load(['product', 'supplier']);
        $total = $purchase->qty * $purchase->product->price;
        $pdf = SimplePdfInvoice::render('PURCHASE INVOICE #PUR-' . str_pad((string) $purchase->id, 4, '0', STR_PAD_LEFT), [
            'Date: ' . $purchase->date,
            'Supplier: ' . $purchase->supplier->name,
            'Address: ' . $purchase->supplier->address,
            'Product: ' . $purchase->product->name,
            'Quantity: ' . $purchase->qty . ' unit',
            'Unit Price: Rp ' . number_format($purchase->product->price, 0, ',', '.'),
            'Total Amount: Rp ' . number_format($total, 0, ',', '.'),
        ]);

        return response($pdf, 200, [
            'Content-Type'        => 'application/pdf',
            'Content-Disposition' => 'attachment; filename="purchase-invoice-' . $purchase->id . '.pdf"',
        ]);
    }

    public function destroy(ProductPurchase $purchase)
    {
        $purchase->delete();
        return back()->with('success', 'Riwayat pembelian dihapus.');
    }
}
