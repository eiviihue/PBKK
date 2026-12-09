@extends('layouts.app')
@section('page_title', 'Category Management')
@section('content')
<div class="card mb-4">
    <div class="card-header bg-white fw-bold">Add Category</div>
    <div class="card-body">
        <form method="POST" action="{{ route('categories.store') }}" class="row g-2">
            @csrf
            <div class="col-md-4"><input type="text" name="name" class="form-control" placeholder="Category Name" required></div>
            <div class="col-md-6"><input type="text" name="description" class="form-control" placeholder="Description"></div>
            <div class="col-md-2"><button class="btn btn-success w-100">Add Category</button></div>
        </form>
    </div>
</div>
<div class="card">
    <div class="card-header bg-white d-flex justify-content-between align-items-center">
        <span class="fw-bold">List of Categories</span>
        <form method="GET" class="d-flex gap-2"><input type="text" name="q" value="{{ $q }}" class="form-control form-control-sm" placeholder="Search..."><button class="btn btn-sm btn-outline-primary">Search</button></form>
    </div>
    <div class="card-body p-0">
        <table class="table table-striped mb-0">
            <thead class="table-dark"><tr><th>ID</th><th>Name</th><th>Description</th><th>Action</th></tr></thead>
            <tbody>
                @foreach ($categories as $c)
                <tr>
                    <td>{{ $c->id }}</td>
                    <td class="fw-semibold">{{ $c->name }}</td>
                    <td>{{ $c->description }}</td>
                    <td>
                        <form method="POST" action="{{ route('categories.destroy', $c) }}">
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
