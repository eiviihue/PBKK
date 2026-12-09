@extends('layouts.app')
@section('title', 'Dashboard - Laravel IMS')
@section('page_title', 'Dashboard Overview')

@section('content')
<div class="row g-3 mb-4">
    <div class="col-md-3"><div class="card p-3 border-start border-4 border-primary"><small class="text-muted fw-bold">SYSTEM USERS</small><h3 class="fw-bold mb-0">{{ $totalUsers }}</h3></div></div>
    <div class="col-md-3"><div class="card p-3 border-start border-4 border-success"><small class="text-muted fw-bold">CATEGORIES</small><h3 class="fw-bold mb-0">{{ $totalCategories }}</h3></div></div>
    <div class="col-md-3"><div class="card p-3 border-start border-4 border-info"><small class="text-muted fw-bold">PRODUCTS ({{ $totalStock }} UNIT)</small><h3 class="fw-bold mb-0">{{ $totalProducts }}</h3></div></div>
    <div class="col-md-3"><div class="card p-3 border-start border-4 border-warning"><small class="text-muted fw-bold">CUSTOMERS &amp; SUPPLIERS</small><h3 class="fw-bold mb-0">{{ $totalCustomers }} / {{ $totalSuppliers }}</h3></div></div>
</div>

<div class="row g-3 mb-4">
    <div class="col-md-6"><div class="card p-3 bg-success bg-opacity-10"><small class="text-success fw-bold">INBOUND (PURCHASE TRANSACTIONS)</small><h4 class="fw-bold mb-0">{{ $totalPurchases }} Transaksi</h4></div></div>
    <div class="col-md-6"><div class="card p-3 bg-danger bg-opacity-10"><small class="text-danger fw-bold">OUTBOUND (OUTGOING TRANSACTIONS)</small><h4 class="fw-bold mb-0">{{ $totalSales }} Transaksi</h4></div></div>
</div>

<div class="row g-4">
    <div class="col-md-6">
        <div class="card">
            <div class="card-header bg-white fw-bold">Recent Inbound Purchases</div>
            <div class="card-body p-0">
                <table class="table table-sm mb-0">
                    <thead class="table-light"><tr><th>Product</th><th>Supplier</th><th>Qty</th><th>Date</th></tr></thead>
                    <tbody>
                        @foreach ($recentPurchases as $p)
                        <tr><td>{{ $p->product->name }}</td><td>{{ $p->supplier->name }}</td><td><span class="badge bg-success">+{{ $p->qty }}</span></td><td>{{ $p->date }}</td></tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="card">
            <div class="card-header bg-white fw-bold">Recent Outgoing Sales</div>
            <div class="card-body p-0">
                <table class="table table-sm mb-0">
                    <thead class="table-light"><tr><th>Product</th><th>Customer</th><th>Qty</th><th>Date</th></tr></thead>
                    <tbody>
                        @foreach ($recentSales as $s)
                        <tr><td>{{ $s->product->name }}</td><td>{{ $s->customer->name }}</td><td><span class="badge bg-danger">-{{ $s->qty }}</span></td><td>{{ $s->date }}</td></tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
