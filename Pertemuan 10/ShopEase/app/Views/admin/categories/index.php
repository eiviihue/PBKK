<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<div class="card">
    <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
        <h5 class="mb-0 fw-bold text-primary">Manajemen Kategori Produk</h5>
        <a href="/admin/categories/create" class="btn btn-sm btn-success">+ Tambah Kategori</a>
    </div>
    <div class="card-body p-0">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-dark"><tr><th>#</th><th>Nama Kategori</th><th>Slug</th><th>Deskripsi</th><th>Aksi</th></tr></thead>
            <tbody>
                <?php foreach ($categories as $i => $c): ?>
                <tr>
                    <td><?= $i + 1 ?></td>
                    <td class="fw-semibold"><?= esc($c['name']) ?></td>
                    <td><code><?= esc($c['slug']) ?></code></td>
                    <td><?= esc($c['description']) ?></td>
                    <td>
                        <a href="/admin/categories/edit/<?= $c['id_category'] ?>" class="btn btn-sm btn-warning">Edit</a>
                        <form method="post" action="/admin/categories/delete/<?= $c['id_category'] ?>" class="d-inline">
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
