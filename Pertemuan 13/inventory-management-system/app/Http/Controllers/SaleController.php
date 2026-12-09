<?php

namespace App\Http\Controllers;

use App\Models\{Customer, Product, ProductSale};
use App\Support\SimplePdfInvoice;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class SaleController extends Controller
{
    public function index()
    {
        return view('sales.index', [
            'sales'     => ProductSale::with(['product', 'customer'])->latest()->get(),
            'products'  => Product::orderBy('name')->get(),
            'customers' => Customer::orderBy('name')->get(),
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'product_id'  => 'required|exists:products,id',
            'customer_id' => 'required|exists:customers,id',
            'qty'         => 'required|integer|min:1',
            'date'        => 'required|date',
        ]);

        $product = Product::findOrFail($data['product_id']);
        if ($product->qty < (int) $data['qty']) {
            return back()->with('error', 'Stok produk tidak mencukupi (tersedia: ' . $product->qty . ').');
        }

        DB::transaction(function () use ($data) {
            ProductSale::create($data);
            Product::where('id', $data['product_id'])->decrement('qty', (int) $data['qty']);
        });

        return back()->with('success', 'Produk keluar dicatat & stok produk otomatis berkurang.');
    }

    public function invoice(ProductSale $sale)
    {
        $sale->load(['product', 'customer']);
        return view('sales.invoice', compact('sale'));
    }

    public function exportPdf(ProductSale $sale)
    {
        $sale->load(['product', 'customer']);
        $total = $sale->qty * $sale->product->price;
        $pdf = SimplePdfInvoice::render('OUTGOING INVOICE #OUT-' . str_pad((string) $sale->id, 4, '0', STR_PAD_LEFT), [
            'Date: ' . $sale->date,
            'Customer: ' . $sale->customer->name,
            'Address: ' . $sale->customer->address,
            'Product: ' . $sale->product->name,
            'Quantity: ' . $sale->qty . ' unit',
            'Unit Price: Rp ' . number_format($sale->product->price, 0, ',', '.'),
            'Total Amount: Rp ' . number_format($total, 0, ',', '.'),
        ]);

        return response($pdf, 200, [
            'Content-Type'        => 'application/pdf',
            'Content-Disposition' => 'attachment; filename="outgoing-invoice-' . $sale->id . '.pdf"',
        ]);
    }

    public function destroy(ProductSale $sale)
    {
        $sale->delete();
        return back()->with('success', 'Riwayat barang keluar dihapus.');
    }
}
