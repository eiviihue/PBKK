@extends('layouts.app')
@section('title', 'Users & Roles — concerta')

@section('content')
<h2 class="nj-wordmark fs-2 mb-3">users &amp; rbac roles</h2>
@include('admin._nav')

<div class="nj-card p-4 mb-4">
    <h6 class="fw-bold mb-3">+ Tambah Pengguna / Petugas</h6>
    <form method="POST" action="{{ route('admin.users.store') }}" class="row g-2">
        @csrf
        <div class="col-md-3"><input type="text" name="name" class="form-control border-2 border-dark" placeholder="Nama Lengkap" required></div>
        <div class="col-md-3"><input type="email" name="email" class="form-control border-2 border-dark" placeholder="Email" required></div>
        <div class="col-md-2"><input type="password" name="password" class="form-control border-2 border-dark" placeholder="Password" required></div>
        <div class="col-md-2">
            <select name="role" class="form-select border-2 border-dark">
                <option value="customer">Customer</option>
                <option value="officer">Ticket Officer</option>
                <option value="organizer">Event Organizer</option>
                <option value="admin">Super Admin</option>
            </select>
        </div>
        <div class="col-md-2"><button type="submit" class="btn nj-btn-ink w-100">Simpan User</button></div>
    </form>
</div>

<div class="nj-card overflow-hidden">
    <div class="table-responsive">
        <table class="table align-middle mb-0">
            <thead style="background:var(--nj-paper); border-bottom:2px solid #111111" class="nj-mono small">
                <tr><th>NAME</th><th>EMAIL</th><th>ROLE</th><th>STATUS</th><th>ACTION</th></tr>
            </thead>
            <tbody>
                @foreach ($users as $u)
                <tr>
                    <td class="fw-bold">{{ $u->name }}</td>
                    <td class="nj-mono small">{{ $u->email }}</td>
                    <td><span class="nj-badge">{{ strtoupper($u->role) }}</span></td>
                    <td><span class="nj-badge {{ $u->status === 'active' ? 'nj-badge-dark' : '' }}">{{ strtoupper($u->status) }}</span></td>
                    <td>
                        <form method="POST" action="{{ route('admin.users.toggle', $u) }}">
                            @csrf
                            <button type="submit" class="btn btn-sm nj-btn-outline">{{ $u->status === 'active' ? 'Nonaktifkan' : 'Aktifkan' }}</button>
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection
