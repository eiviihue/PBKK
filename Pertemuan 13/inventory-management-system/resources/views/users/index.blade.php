@extends('layouts.app')
@section('page_title', 'System User Management')
@section('content')
<div class="card mb-4">
    <div class="card-header bg-white fw-bold">Add System User</div>
    <div class="card-body">
        <form method="POST" action="{{ route('users.store') }}" class="row g-2">
            @csrf
            <div class="col-md-3"><input type="text" name="name" class="form-control" placeholder="Full Name" required></div>
            <div class="col-md-3"><input type="email" name="email" class="form-control" placeholder="Email" required></div>
            <div class="col-md-2"><input type="password" name="password" class="form-control" placeholder="Password" required></div>
            <div class="col-md-2">
                <select name="role" class="form-select"><option value="staff">Staff</option><option value="admin">Admin</option></select>
            </div>
            <div class="col-md-2"><button class="btn btn-success w-100">Add User</button></div>
        </form>
    </div>
</div>
<div class="card">
    <div class="card-header bg-white fw-bold">System Users</div>
    <div class="card-body p-0">
        <table class="table table-striped mb-0">
            <thead class="table-dark"><tr><th>Name</th><th>Email</th><th>Role</th><th>Action</th></tr></thead>
            <tbody>
                @foreach ($users as $u)
                <tr>
                    <td class="fw-semibold">{{ $u->name }}</td><td>{{ $u->email }}</td>
                    <td><span class="badge bg-info text-dark text-uppercase">{{ $u->role }}</span></td>
                    <td>
                        <form method="POST" action="{{ route('users.destroy', $u) }}">@csrf @method('DELETE')<button class="btn btn-sm btn-danger">Delete</button></form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection
