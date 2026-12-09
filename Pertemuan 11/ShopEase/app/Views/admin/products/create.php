<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<div class="card p-4" style="max-width:720px">
    <h5 class="fw-bold text-primary mb-3">Tambah Produk Baru</h5>
    <form method="post" action="/admin/products/store" enctype="multipart/form-data">
        <?= csrf_field() ?>
        <div class="row g-3">
            <div class="col-md-6"><label class="form-label">Nama Produk</label><input type="text" name="name" class="form-control" required></div>
            <div class="col-md-6">
                <label class="form-label">Kategori</label>
                <select name="id_category" class="form-select" required>
                    <?php foreach ($categories as $c): ?>
                        <option value="<?= $c['id_category'] ?>"><?= esc($c['name']) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-4"><label class="form-label">Harga</label><input type="number" name="price" class="form-control" min="0" required></div>
            <div class="col-md-4"><label class="form-label">Stok</label><input type="number" name="stock" class="form-control" min="0" required></div>
            <div class="col-md-4"><label class="form-label">Foto Produk</label><input type="file" name="image" class="form-control" accept="image/*"></div>
            <div class="col-12"><label class="form-label">Deskripsi</label><textarea name="description" class="form-control" rows="3"></textarea></div>
        </div>
        <div class="mt-3">
            <button class="btn btn-primary">Simpan Produk</button>
            <a href="/admin/products" class="btn btn-secondary">Batal</a>
        </div>
    </form>
</div>
<?= $this->endSection() ?>
