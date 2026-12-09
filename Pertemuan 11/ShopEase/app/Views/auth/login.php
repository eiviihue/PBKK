<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<div class="row justify-content-center py-4">
    <div class="col-md-5">
        <div class="card p-4 p-md-5">
            <h4 class="fw-bold mb-1">Masuk ke ShopEase</h4>
            <p class="text-secondary small mb-4">Gunakan email dan password akun ShopEase Anda.</p>

            <?php if (session()->getFlashdata('errors')): ?>
                <div class="alert alert-light border border-danger text-danger small">
                    <?php foreach (session()->getFlashdata('errors') as $e): ?><div><?= esc($e) ?></div><?php endforeach; ?>
                </div>
            <?php endif; ?>

            <form method="post" action="/login">
                <?= csrf_field() ?>
                <div class="mb-3">
                    <label class="form-label small fw-semibold">Email</label>
                    <input type="email" name="email" class="form-control" value="<?= old('email') ?>" placeholder="nama@shopease.test" required>
                </div>
                <div class="mb-3">
                    <label class="form-label small fw-semibold">Password</label>
                    <input type="password" name="password" class="form-control" required>
                </div>
                <button type="submit" class="btn btn-se-primary w-100 py-2 fw-semibold">Login</button>
            </form>

            <div class="mt-3 p-3 rounded border bg-light small text-secondary">
                <strong class="text-dark">Akun Demo:</strong><br>
                Admin: <code>admin@shopease.test</code> / <code>admin123</code><br>
                Operator: <code>operator@shopease.test</code> / <code>operator123</code><br>
                Customer: <code>customer@shopease.test</code> / <code>customer123</code>
            </div>

            <div class="text-center mt-3 small text-secondary">
                Belum punya akun? <a href="/register" class="text-accent text-decoration-none fw-semibold">Daftar di sini</a>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
