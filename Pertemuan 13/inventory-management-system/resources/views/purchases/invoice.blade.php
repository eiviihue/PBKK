@extends('layouts.app')
@section('page_title', 'Purchase Invoice')
@section('content')
<div class="card p-4" style="max-width:720px">
    <div class="d-flex justify-content-between align-items-start mb-4">
        <div>
            <h4 class="fw-bold mb-1">PURCHASE INVOICE</h4>
            <div class="text-muted">Code: #PUR-{{ str_pad((string) $purchase->id, 4, '0', STR_PAD_LEFT) }}</div>
        </div>
        <div class="no-print d-flex gap-2">
            <a href="{{ route('purchases.pdf', $purchase) }}" class="btn btn-sm btn-danger">Download PDF</a>
            <button onclick="window.print()" class="btn btn-sm btn-outline-secondary">Print</button>
        </div>
    </div>
    <p class="mb-3">
        <strong>Supplier:</strong> {{ $purchase->supplier->name }}<br>
        <strong>Address:</strong> {{ $purchase->supplier->address }}<br>
        <strong>Date:</strong> {{ $purchase->date }}
    </p>
    <table class="table table-bordered">
        <thead class="table-light"><tr><th>Product</th><th>Qty</th><th>Unit Price</th><th>Subtotal</th></tr></thead>
        <tbody>
            <tr>
                <td>{{ $purchase->product->name }}</td>
                <td>{{ $purchase->qty }}</td>
                <td>Rp {{ number_format($purchase->product->price, 0, ',', '.') }}</td>
                <td class="fw-bold">Rp {{ number_format($purchase->qty * $purchase->product->price, 0, ',', '.') }}</td>
            </tr>
        </tbody>
    </table>
</div>
@endsection
