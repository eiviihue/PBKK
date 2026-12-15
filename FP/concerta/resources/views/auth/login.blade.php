@extends('layouts.app')
@section('title', 'Sign in — concerta')

@section('content')
<div class="row justify-content-center py-4">
    <div class="col-md-5">
        <div class="nj-card p-4 p-md-5">
            <div class="text-center mb-4">
                <h2 class="nj-wordmark fs-1 mb-1">concerta</h2>
                <span class="nj-badge nj-mono">SIGN IN TO YOUR ACCOUNT</span>
            </div>

            <form method="POST" action="{{ route('auth.login') }}">
                @csrf
                <div class="mb-3">
                    <label class="form-label fw-bold small">Email</label>
                    <input type="email" name="email" value="{{ old('email') }}" class="form-control border-2 border-dark" placeholder="nama@email.com" required autofocus>
                </div>
                <div class="mb-4">
                    <label class="form-label fw-bold small">Password</label>
                    <input type="password" name="password" class="form-control border-2 border-dark" placeholder="••••••••" required>
                </div>
                <button type="submit" class="btn nj-btn-ink w-100 py-2">Sign in</button>
            </form>

            <div class="text-center mt-4 small">
                Belum punya akun? <a href="{{ route('register') }}" class="fw-bold text-dark">Daftar Club Member</a>
            </div>
        </div>
    </div>
</div>
@endsection
