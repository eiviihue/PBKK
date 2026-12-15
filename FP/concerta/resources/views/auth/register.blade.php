@extends('layouts.app')
@section('title', 'Join Club — concerta')

@section('content')
<div class="row justify-content-center py-4">
    <div class="col-md-6">
        <div class="nj-card p-4 p-md-5">
            <div class="text-center mb-4">
                <h2 class="nj-wordmark fs-1 mb-1">join concerta</h2>
                <span class="nj-badge nj-mono">NEW CUSTOMER REGISTRATION</span>
            </div>

            <form method="POST" action="{{ route('auth.register') }}">
                @csrf
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label fw-bold small">Nama Lengkap</label>
                        <input type="text" name="name" value="{{ old('name') }}" class="form-control border-2 border-dark" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-bold small">No. HP</label>
                        <input type="text" name="phone" value="{{ old('phone') }}" class="form-control border-2 border-dark">
                    </div>
                    <div class="col-12">
                        <label class="form-label fw-bold small">Email</label>
                        <input type="email" name="email" value="{{ old('email') }}" class="form-control border-2 border-dark" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-bold small">Password</label>
                        <input type="password" name="password" class="form-control border-2 border-dark" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-bold small">Konfirmasi Password</label>
                        <input type="password" name="password_confirmation" class="form-control border-2 border-dark" required>
                    </div>
                </div>
                <button type="submit" class="btn nj-btn-lav w-100 py-2 mt-4">Buat Akun CONCERTA</button>
            </form>
        </div>
    </div>
</div>
@endsection
