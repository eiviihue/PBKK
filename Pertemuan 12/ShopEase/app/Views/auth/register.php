<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<div class="row justify-content-center py-4">
    <div class="col-md-6">
        <div class="card p-4 p-md-5">
            <h4 class="fw-bold mb-1">Daftar Akun Customer</h4>
            <p class="text-secondary small mb-4">Registrasi publik otomatis terdaftar sebagai role <code>customer</code>.</p>

            <?php if (session()->getFlashdata('errors')): ?>
                <div class="alert alert-light border border-danger text-danger small">
                    <?php foreach (session()->getFlashdata('errors') as $e): ?><div><?= esc($e) ?></div><?php endforeach; ?>
                </div>
            <?php endif; ?>

            <form method="post" action="/register">
                <?= csrf_field() ?>
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label small fw-semibold">Nama Lengkap *</label>
                        <input type="text" name="name" class="form-control" value="<?= old('name') ?>" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label small fw-semibold">No. Telepon</label>
                        <input type="text" name="phone" class="form-control" value="<?= old('phone') ?>">
                    </div>
                    <div class="col-12">
                        <label class="form-label small fw-semibold">Email *</label>
                        <input type="email" name="email" class="form-control" value="<?= old('email') ?>" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label small fw-semibold">Password *</label>
                        <input type="password" name="password" class="form-control" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label small fw-semibold">Konfirmasi Password *</label>
                        <input type="password" name="password_confirm" class="form-control" required>
                    </div>
                    <div class="col-12">
                        <label class="form-label small fw-semibold">Alamat</label>
                        <textarea name="address" class="form-control" rows="2"><?= old('address') ?></textarea>
                    </div>
                </div>
                <button type="submit" class="btn btn-se-primary w-100 py-2 fw-semibold mt-4">Buat Akun</button>
            </form>
            <div class="text-center mt-3 small text-secondary">
                Sudah punya akun? <a href="/login" class="text-accent text-decoration-none fw-semibold">Login</a>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
