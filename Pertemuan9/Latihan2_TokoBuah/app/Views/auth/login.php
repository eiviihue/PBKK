<?= $this->extend('layouts/shop') ?>
<?= $this->section('content') ?>
<div class="row justify-content-center py-4">
    <div class="col-md-5">
        <div class="card p-4">
            <h4 class="fw-bold text-success text-center mb-3">Login FreshFruit Toko Buah</h4>
            <form method="post" action="/login">
                <?= csrf_field() ?>
                <div class="mb-3"><label class="form-label">Email</label><input type="email" name="email" class="form-control" required></div>
                <div class="mb-3"><label class="form-label">Password</label><input type="password" name="password" class="form-control" required></div>
                <button class="btn btn-success w-100 fw-semibold">Masuk</button>
            </form>
            <div class="mt-3 p-2 bg-light rounded small text-muted">
                <strong>Akun Demo:</strong><br>
                Customer: <code>customer@tokobuah.test</code> / <code>user123</code><br>
                Admin: <code>admin@tokobuah.test</code> / <code>admin123</code>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
