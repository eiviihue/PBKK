@extends('layouts.app')
@section('page_title', 'Outgoing Product Invoice')
@section('content')
<div class="card p-4" style="max-width:720px">
    <div class="d-flex justify-content-between align-items-start mb-4">
        <div>
            <h4 class="fw-bold mb-1">OUTGOING PRODUCT INVOICE</h4>
            <div class="text-muted">Code: #OUT-{{ str_pad((string) $sale->id, 4, '0', STR_PAD_LEFT) }}</div>
        </div>
        <div class="no-print d-flex gap-2">
            <a href="{{ route('sales.pdf', $sale) }}" class="btn btn-sm btn-danger">Download PDF</a>
            <button onclick="window.print()" class="btn btn-sm btn-outline-secondary">Print</button>
        </div>
    </div>
    <p class="mb-3">
        <strong>Customer:</strong> {{ $sale->customer->name }}<br>
        <strong>Address:</strong> {{ $sale->customer->address }}<br>
        <strong>Date:</strong> {{ $sale->date }}
    </p>
    <table class="table table-bordered">
        <thead class="table-light"><tr><th>Product</th><th>Qty</th><th>Unit Price</th><th>Subtotal</th></tr></thead>
        <tbody>
            <tr>
                <td>{{ $sale->product->name }}</td>
                <td>{{ $sale->qty }}</td>
                <td>Rp {{ number_format($sale->product->price, 0, ',', '.') }}</td>
                <td class="fw-bold">Rp {{ number_format($sale->qty * $sale->product->price, 0, ',', '.') }}</td>
            </tr>
        </tbody>
    </table>
</div>
@endsection
