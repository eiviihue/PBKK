@extends('layouts.app')
@section('page_title', 'Manage Outgoing Products')
@section('content')
<div class="card mb-4">
    <div class="card-header bg-white fw-bold">Add Outgoing Product (Stock Out)</div>
    <div class="card-body">
        <form method="POST" action="{{ route('sales.store') }}" class="row g-2">
            @csrf
            <div class="col-md-3">
                <select name="product_id" class="form-select" required>
                    @foreach ($products as $p)<option value="{{ $p->id }}">{{ $p->name }} (Stock: {{ $p->qty }})</option>@endforeach
                </select>
            </div>
            <div class="col-md-3">
                <select name="customer_id" class="form-select" required>
                    @foreach ($customers as $c)<option value="{{ $c->id }}">{{ $c->name }}</option>@endforeach
                </select>
            </div>
            <div class="col-md-2"><input type="number" name="qty" class="form-control" placeholder="Qty" min="1" required></div>
            <div class="col-md-2"><input type="date" name="date" class="form-control" value="{{ date('Y-m-d') }}" required></div>
            <div class="col-md-2"><button class="btn btn-primary w-100">Record Outgoing</button></div>
        </form>
    </div>
</div>
<div class="card">
    <div class="card-header bg-white fw-bold">Outgoing Products List</div>
    <div class="card-body p-0">
        <table class="table table-striped align-middle mb-0">
            <thead class="table-dark"><tr><th>ID</th><th>Product</th><th>Customer</th><th>Qty</th><th>Date</th><th>Export Invoice</th></tr></thead>
            <tbody>
                @foreach ($sales as $s)
                <tr>
                    <td><code>#OUT-{{ str_pad((string) $s->id, 4, '0', STR_PAD_LEFT) }}</code></td>
                    <td class="fw-semibold">{{ $s->product->name }}</td>
                    <td>{{ $s->customer->name }}</td>
                    <td><span class="badge bg-danger">-{{ $s->qty }}</span></td>
                    <td>{{ $s->date }}</td>
                    <td>
                        <a href="{{ route('sales.invoice', $s) }}" class="btn btn-sm btn-outline-primary">View Invoice</a>
                        <a href="{{ route('sales.pdf', $s) }}" class="btn btn-sm btn-danger">Export PDF</a>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection
