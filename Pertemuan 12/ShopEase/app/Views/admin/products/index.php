<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<div class="card">
    <div class="card-header bg-white py-3 d-flex flex-wrap justify-content-between align-items-center gap-2">
        <h5 class="mb-0 fw-bold">Product Management</h5>
        <div class="d-flex gap-2">
            <form method="get" action="/admin/products" class="d-flex gap-2">
                <input type="text" name="q" class="form-control form-control-sm" value="<?= esc($q ?? '') ?>" placeholder="Cari produk...">
                <select name="category" class="form-select form-select-sm">
                    <option value="0">Semua Kategori</option>
                    <?php foreach ($categories as $c): ?>
                        <option value="<?= $c['id_category'] ?>" <?= ($catId ?? 0) === (int) $c['id_category'] ? 'selected' : '' ?>><?= esc($c['name']) ?></option>
                    <?php endforeach; ?>
                </select>
                <button class="btn btn-sm btn-se-outline">Filter</button>
            </form>
            <a href="/admin/products/create" class="btn btn-sm btn-se-primary">+ Tambah Produk</a>
        </div>
    </div>
    <div class="card-body p-0">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light"><tr><th>Foto</th><th>Nama Produk</th><th>Kategori</th><th>Harga</th><th>Stok</th><th>Status</th><th>Aksi</th></tr></thead>
            <tbody>
                <?php foreach ($products as $p): ?>
                <tr>
                    <td><img src="/uploads/products/<?= esc($p['image']) ?>" width="54" height="40" class="rounded border object-fit-cover"></td>
                    <td class="fw-semibold"><?= esc($p['name']) ?></td>
                    <td><span class="badge badge-cat"><?= esc($p['category_name']) ?></span></td>
                    <td class="text-accent fw-semibold">Rp <?= number_format((float) $p['price'], 0, ',', '.') ?></td>
                    <td><?= esc($p['stock']) ?></td>
                    <td><span class="badge bg-light text-dark border"><?= esc($p['status']) ?></span></td>
                    <td>
                        <a href="/admin/products/edit/<?= $p['id_product'] ?>" class="btn btn-sm btn-se-outline">Edit</a>
                        <form method="post" action="/admin/products/delete/<?= $p['id_product'] ?>" class="d-inline">
                            <?= csrf_field() ?>
                            <button class="btn btn-sm btn-se-outline text-danger">Hapus</button>
                        </form>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
<?= $this->endSection() ?>
