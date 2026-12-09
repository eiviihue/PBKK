<?= $this->extend('layouts/sbadmin') ?>
<?= $this->section('content') ?>

<div class="card">
    <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
        <h6 class="m-0 fw-bold text-primary">Form Tambah Barang + Upload Gambar</h6>
        <a href="/barang" class="btn btn-sm btn-secondary">Kembali</a>
    </div>
    <div class="card-body">
        <?php if (session()->getFlashdata('errors')): ?>
            <div class="alert alert-danger">
                <ul class="mb-0">
                    <?php foreach (session()->getFlashdata('errors') as $err): ?>
                        <li><?= esc($err) ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        <?php endif; ?>

        <form method="post" action="/barang/store" enctype="multipart/form-data">
            <?= csrf_field() ?>
            <div class="row g-3">
                <div class="col-md-4">
                    <label class="form-label fw-semibold">Kode Barang *</label>
                    <input type="text" name="kode_barang" class="form-control" value="<?= old('kode_barang') ?>" placeholder="BRG-005" required>
                </div>
                <div class="col-md-8">
                    <label class="form-label fw-semibold">Nama Barang *</label>
                    <input type="text" name="nama_barang" class="form-control" value="<?= old('nama_barang') ?>" required>
                </div>
                <div class="col-md-4">
                    <label class="form-label fw-semibold">Kategori *</label>
                    <select name="kategori" class="form-select" required>
                        <option value="Elektronik">Elektronik</option>
                        <option value="Aksesoris">Aksesoris</option>
                        <option value="Alat Tulis">Alat Tulis</option>
                        <option value="Perlengkapan">Perlengkapan</option>
                    </select>
                </div>
                <div class="col-md-4">
                    <label class="form-label fw-semibold">Harga (Rp) *</label>
                    <input type="number" name="harga" class="form-control" value="<?= old('harga', 0) ?>" min="0" required>
                </div>
                <div class="col-md-4">
                    <label class="form-label fw-semibold">Stok *</label>
                    <input type="number" name="stok" class="form-control" value="<?= old('stok', 1) ?>" min="0" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-semibold">Upload Foto Barang (JPG/PNG/WEBP, Maks 2MB)</label>
                    <input type="file" name="gambar" class="form-control" accept="image/png,image/jpeg,image/webp">
                </div>
                <div class="col-md-12">
                    <label class="form-label fw-semibold">Deskripsi</label>
                    <textarea name="deskripsi" class="form-control" rows="3"><?= old('deskripsi') ?></textarea>
                </div>
            </div>
            <div class="mt-4">
                <button type="submit" class="btn btn-primary px-4">Simpan Barang</button>
            </div>
        </form>
    </div>
</div>

<?= $this->endSection() ?>
