<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<div class="card p-4" style="max-width:740px">
    <h5 class="fw-bold mb-3">Edit Produk: <?= esc($product['name']) ?></h5>
    <form method="post" action="/admin/products/update/<?= $product['id_product'] ?>" enctype="multipart/form-data">
        <?= csrf_field() ?>
        <div class="row g-3">
            <div class="col-md-6"><label class="form-label small fw-semibold">Nama Produk</label><input type="text" name="name" class="form-control" value="<?= esc($product['name']) ?>" required></div>
            <div class="col-md-6">
                <label class="form-label small fw-semibold">Kategori</label>
                <select name="id_category" class="form-select" required>
                    <?php foreach ($categories as $c): ?>
                        <option value="<?= $c['id_category'] ?>" <?= (int) $product['id_category'] === (int) $c['id_category'] ? 'selected' : '' ?>><?= esc($c['name']) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-4"><label class="form-label small fw-semibold">Harga</label><input type="number" name="price" class="form-control" value="<?= esc($product['price']) ?>" required></div>
            <div class="col-md-4"><label class="form-label small fw-semibold">Stok</label><input type="number" name="stock" class="form-control" value="<?= esc($product['stock']) ?>" required></div>
            <div class="col-md-4">
                <label class="form-label small fw-semibold">Status</label>
                <select name="status" class="form-select">
                    <option value="tersedia" <?= $product['status'] === 'tersedia' ? 'selected' : '' ?>>tersedia</option>
                    <option value="tidak_tersedia" <?= $product['status'] === 'tidak_tersedia' ? 'selected' : '' ?>>tidak_tersedia</option>
                </select>
            </div>
            <div class="col-md-6">
                <label class="form-label small fw-semibold">Ganti / Tambah Foto Produk</label>
                <input type="file" name="image" class="form-control" accept="image/*">
            </div>
            <div class="col-md-6 d-flex align-items-end gap-2">
                <img src="/uploads/products/<?= esc($product['image']) ?>" width="72" class="rounded border">
                <small class="text-secondary">Gambar utama saat ini</small>
            </div>
            <div class="col-12"><label class="form-label small fw-semibold">Deskripsi</label><textarea name="description" class="form-control" rows="3"><?= esc($product['description']) ?></textarea></div>
        </div>
        <div class="mt-3">
            <button class="btn btn-se-primary">Simpan Perubahan</button>
            <a href="/admin/products" class="btn btn-se-outline">Batal</a>
        </div>
    </form>
</div>
<?= $this->endSection() ?>
