@extends('layouts.app')
@section('page_title', 'Product Management')
@section('content')
<div class="card mb-4">
    <div class="card-header bg-white fw-bold">Add New Product</div>
    <div class="card-body">
        <form method="POST" action="{{ route('products.store') }}" enctype="multipart/form-data" class="row g-2">
            @csrf
            <div class="col-md-3"><input type="text" name="name" class="form-control" placeholder="Product Name" required></div>
            <div class="col-md-2">
                <select name="category_id" class="form-select" required>
                    @foreach ($categories as $c)<option value="{{ $c->id }}">{{ $c->name }}</option>@endforeach
                </select>
            </div>
            <div class="col-md-2"><input type="number" name="price" class="form-control" placeholder="Price" min="0" required></div>
            <div class="col-md-2"><input type="number" name="qty" class="form-control" placeholder="Qty" min="0" required></div>
            <div class="col-md-2"><input type="file" name="image" class="form-control" accept="image/*"></div>
            <div class="col-md-1"><button class="btn btn-success w-100">Add</button></div>
        </form>
    </div>
</div>
<div class="card">
    <div class="card-header bg-white d-flex justify-content-between align-items-center">
        <span class="fw-bold">List of Products</span>
        <form method="GET" class="d-flex gap-2"><input type="text" name="q" value="{{ $q }}" class="form-control form-control-sm" placeholder="Search product..."><button class="btn btn-sm btn-outline-primary">Search</button></form>
    </div>
    <div class="card-body p-0">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-dark"><tr><th>Image</th><th>Name</th><th>Category</th><th>Price</th><th>Stock</th><th>Action</th></tr></thead>
            <tbody>
                @foreach ($products as $p)
                <tr>
                    <td><img src="/uploads/products/{{ $p->image }}" width="52" height="40" class="rounded border object-fit-cover"></td>
                    <td class="fw-semibold">{{ $p->name }}</td>
                    <td><span class="badge bg-info text-dark">{{ $p->category->name }}</span></td>
                    <td>Rp {{ number_format($p->price, 0, ',', '.') }}</td>
                    <td><span class="badge {{ $p->qty > 5 ? 'bg-success' : 'bg-warning text-dark' }}">{{ $p->qty }}</span></td>
                    <td>
                        <form method="POST" action="{{ route('products.destroy', $p) }}">
                            @csrf @method('DELETE')
                            <button class="btn btn-sm btn-danger">Delete</button>
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection
