@extends('layouts.app')
@section('page_title', 'Purchase Products (Inbound)')
@section('content')
<div class="card mb-4">
    <div class="card-header bg-white fw-bold">Add Purchase Product (Stock In)</div>
    <div class="card-body">
        <form method="POST" action="{{ route('purchases.store') }}" class="row g-2">
            @csrf
            <div class="col-md-3">
                <select name="product_id" class="form-select" required>
                    @foreach ($products as $p)<option value="{{ $p->id }}">{{ $p->name }} (Stock: {{ $p->qty }})</option>@endforeach
                </select>
            </div>
            <div class="col-md-3">
                <select name="supplier_id" class="form-select" required>
                    @foreach ($suppliers as $s)<option value="{{ $s->id }}">{{ $s->name }}</option>@endforeach
                </select>
            </div>
            <div class="col-md-2"><input type="number" name="qty" class="form-control" placeholder="Qty" min="1" required></div>
            <div class="col-md-2"><input type="date" name="date" class="form-control" value="{{ date('Y-m-d') }}" required></div>
            <div class="col-md-2"><button class="btn btn-success w-100">Purchase</button></div>
        </form>
    </div>
</div>
<div class="card">
    <div class="card-header bg-white fw-bold">Purchase Products List</div>
    <div class="card-body p-0">
        <table class="table table-striped align-middle mb-0">
            <thead class="table-dark"><tr><th>ID</th><th>Product</th><th>Supplier</th><th>Qty</th><th>Date</th><th>Export Invoice</th></tr></thead>
            <tbody>
                @foreach ($purchases as $pur)
                <tr>
                    <td><code>#PUR-{{ str_pad((string) $pur->id, 4, '0', STR_PAD_LEFT) }}</code></td>
                    <td class="fw-semibold">{{ $pur->product->name }}</td>
                    <td>{{ $pur->supplier->name }}</td>
                    <td><span class="badge bg-success">+{{ $pur->qty }}</span></td>
                    <td>{{ $pur->date }}</td>
                    <td>
                        <a href="{{ route('purchases.invoice', $pur) }}" class="btn btn-sm btn-outline-primary">View Invoice</a>
                        <a href="{{ route('purchases.pdf', $pur) }}" class="btn btn-sm btn-danger">Export PDF</a>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection
