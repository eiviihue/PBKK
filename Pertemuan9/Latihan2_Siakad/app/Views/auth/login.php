<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title><?= esc($title) ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-dark bg-gradient min-vh-100 d-flex align-items-center">
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-5">
            <div class="card shadow-lg border-0 rounded-4">
                <div class="card-body p-4 p-md-5">
                    <h3 class="fw-bold text-center text-primary mb-1">SIAKAD Sederhana</h3>
                    <p class="text-center text-muted small mb-4">Sistem Informasi Akademik Berbasis CodeIgniter 4</p>
                    <?php if (session()->getFlashdata('error')): ?>
                        <div class="alert alert-danger"><?= esc(session()->getFlashdata('error')) ?></div>
                    <?php endif; ?>
                    <?php if (session()->getFlashdata('success')): ?>
                        <div class="alert alert-success"><?= esc(session()->getFlashdata('success')) ?></div>
                    <?php endif; ?>
                    <form method="post" action="/login">
                        <?= csrf_field() ?>
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Email Akademik</label>
                            <input type="email" name="email" class="form-control" placeholder="admin@siakad.test" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Password</label>
                            <input type="password" name="password" class="form-control" required>
                        </div>
                        <button type="submit" class="btn btn-primary w-100 fw-semibold">Masuk SIAKAD</button>
                    </form>
                    <div class="mt-3 p-2 bg-light rounded small text-muted">
                        <strong>Akun Demo:</strong><br>
                        Admin: <code>admin@siakad.test</code> / <code>admin123</code><br>
                        Dosen: <code>dosen@siakad.test</code> / <code>dosen123</code><br>
                        Mahasiswa: <code>mhs@siakad.test</code> / <code>mhs123</code>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
</body>
</html>
