<?= $this->extend('layouts/sbadmin') ?>
<?= $this->section('content') ?>

<div class="card">
    <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
        <h6 class="m-0 fw-bold text-primary">Edit Data Barang: <?= esc($item['nama_barang']) ?></h6>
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

        <form method="post" action="/barang/update/<?= $item['id'] ?>" enctype="multipart/form-data">
            <?= csrf_field() ?>
            <div class="row g-3">
                <div class="col-md-4">
                    <label class="form-label fw-semibold">Kode Barang *</label>
                    <input type="text" name="kode_barang" class="form-control" value="<?= old('kode_barang', $item['kode_barang']) ?>" required>
                </div>
                <div class="col-md-8">
                    <label class="form-label fw-semibold">Nama Barang *</label>
                    <input type="text" name="nama_barang" class="form-control" value="<?= old('nama_barang', $item['nama_barang']) ?>" required>
                </div>
                <div class="col-md-4">
                    <label class="form-label fw-semibold">Kategori *</label>
                    <select name="kategori" class="form-select" required>
                        <?php foreach (['Elektronik', 'Aksesoris', 'Alat Tulis', 'Perlengkapan'] as $kat): ?>
                            <option value="<?= $kat ?>" <?= old('kategori', $item['kategori']) === $kat ? 'selected' : '' ?>><?= $kat ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-4">
                    <label class="form-label fw-semibold">Harga (Rp) *</label>
                    <input type="number" name="harga" class="form-control" value="<?= old('harga', $item['harga']) ?>" min="0" required>
                </div>
                <div class="col-md-4">
                    <label class="form-label fw-semibold">Stok *</label>
                    <input type="number" name="stok" class="form-control" value="<?= old('stok', $item['stok']) ?>" min="0" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-semibold">Ganti Foto Barang (Opsional)</label>
                    <input type="file" name="gambar" class="form-control" accept="image/png,image/jpeg,image/webp">
                    <?php if (! empty($item['gambar'])): ?>
                        <div class="mt-2">
                            <img src="/uploads/barang/<?= esc($item['gambar']) ?>" alt="Preview" width="80" class="rounded border">
                            <small class="text-muted ms-2"><?= esc($item['gambar']) ?></small>
                        </div>
                    <?php endif; ?>
                </div>
                <div class="col-md-12">
                    <label class="form-label fw-semibold">Deskripsi</label>
                    <textarea name="deskripsi" class="form-control" rows="3"><?= old('deskripsi', $item['deskripsi']) ?></textarea>
                </div>
            </div>
            <div class="mt-4">
                <button type="submit" class="btn btn-warning px-4 fw-semibold">Update Barang</button>
            </div>
        </form>
    </div>
</div>

<?= $this->endSection() ?>
