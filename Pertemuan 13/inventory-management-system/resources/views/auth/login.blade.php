<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Login - Laravel IMS</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-dark bg-gradient min-vh-100 d-flex align-items-center">
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-5">
            <div class="card shadow-lg border-0 rounded-4">
                <div class="card-body p-4 p-md-5">
                    <h3 class="fw-bold text-center mb-1" style="color:#0f766e">Inventory Management System</h3>
                    <p class="text-center text-muted small mb-4">PHP Laravel Framework &bull; Admin Login</p>
                    @if ($errors->any())
                        <div class="alert alert-danger small">{{ $errors->first() }}</div>
                    @endif
                    <form method="POST" action="{{ route('login.post') }}">
                        @csrf
                        <div class="mb-3"><label class="form-label fw-semibold">Email</label><input type="email" name="email" class="form-control" value="{{ old('email') }}" placeholder="admin@ims.test" required></div>
                        <div class="mb-3"><label class="form-label fw-semibold">Password</label><input type="password" name="password" class="form-control" required></div>
                        <button type="submit" class="btn text-white w-100 py-2 fw-semibold" style="background:#0f766e">Sign In</button>
                    </form>
                    <div class="mt-3 p-2 bg-light rounded small text-muted">
                        <strong>Akun Demo:</strong><br>
                        Admin: <code>admin@ims.test</code> / <code>admin123</code><br>
                        Staff: <code>staff@ims.test</code> / <code>staff123</code>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
</body>
</html>
