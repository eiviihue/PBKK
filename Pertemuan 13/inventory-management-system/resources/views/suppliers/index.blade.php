@extends('layouts.app')
@section('page_title', 'Supplier Management')
@section('content')
<div class="card mb-4">
    <div class="card-header bg-white fw-bold">Add Supplier</div>
    <div class="card-body">
        <form method="POST" action="{{ route('suppliers.store') }}" class="row g-2">
            @csrf
            <div class="col-md-3"><input type="text" name="name" class="form-control" placeholder="Supplier Name" required></div>
            <div class="col-md-3"><input type="text" name="address" class="form-control" placeholder="Address" required></div>
            <div class="col-md-2"><input type="email" name="email" class="form-control" placeholder="Email" required></div>
            <div class="col-md-2"><input type="text" name="phone" class="form-control" placeholder="Phone" required></div>
            <div class="col-md-2"><button class="btn btn-success w-100">Add Supplier</button></div>
        </form>
    </div>
</div>
<div class="card">
    <div class="card-header bg-white d-flex justify-content-between align-items-center">
        <span class="fw-bold">List of Suppliers</span>
        <form method="GET" class="d-flex gap-2"><input type="text" name="q" value="{{ $q }}" class="form-control form-control-sm" placeholder="Search..."><button class="btn btn-sm btn-outline-primary">Search</button></form>
    </div>
    <div class="card-body p-0">
        <table class="table table-striped mb-0">
            <thead class="table-dark"><tr><th>Name</th><th>Address</th><th>Email</th><th>Phone</th><th>Action</th></tr></thead>
            <tbody>
                @foreach ($suppliers as $s)
                <tr>
                    <td class="fw-semibold">{{ $s->name }}</td><td>{{ $s->address }}</td><td>{{ $s->email }}</td><td>{{ $s->phone }}</td>
                    <td><form method="POST" action="{{ route('suppliers.destroy', $s) }}">@csrf @method('DELETE')<button class="btn btn-sm btn-danger">Delete</button></form></td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection
