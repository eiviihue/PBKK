<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<div class="card p-4" style="max-width:640px">
    <h5 class="fw-bold text-primary mb-3">Tambah Kategori Baru</h5>
    <form method="post" action="/admin/categories/store">
        <?= csrf_field() ?>
        <div class="mb-3"><label class="form-label">Nama Kategori</label><input type="text" name="name" class="form-control" required></div>
        <div class="mb-3"><label class="form-label">Deskripsi</label><textarea name="description" class="form-control" rows="3"></textarea></div>
        <button class="btn btn-primary">Simpan</button>
        <a href="/admin/categories" class="btn btn-secondary">Batal</a>
    </form>
</div>
<?= $this->endSection() ?>
