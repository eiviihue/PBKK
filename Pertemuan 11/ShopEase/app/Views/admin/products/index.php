<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<div class="card">
    <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
        <h5 class="mb-0 fw-bold text-primary">Manajemen Produk</h5>
        <a href="/admin/products/create" class="btn btn-sm btn-success">+ Tambah Produk</a>
    </div>
    <div class="card-body p-0">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-dark"><tr><th>Foto</th><th>Nama Produk</th><th>Kategori</th><th>Harga</th><th>Stok</th><th>Status</th><th>Aksi</th></tr></thead>
            <tbody>
                <?php foreach ($products as $p): ?>
                <tr>
                    <td><img src="/uploads/products/<?= esc($p['image']) ?>" width="50" height="42" class="rounded object-fit-cover"></td>
                    <td class="fw-semibold"><?= esc($p['name']) ?></td>
                    <td><span class="badge bg-info text-dark"><?= esc($p['category_name']) ?></span></td>
                    <td>Rp <?= number_format((float) $p['price'], 0, ',', '.') ?></td>
                    <td><?= esc($p['stock']) ?></td>
                    <td><span class="badge bg-success"><?= esc($p['status']) ?></span></td>
                    <td>
                        <form method="post" action="/admin/products/delete/<?= $p['id_product'] ?>" class="d-inline">
                            <?= csrf_field() ?>
                            <button class="btn btn-sm btn-danger">Hapus</button>
                        </form>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
<?= $this->endSection() ?>
