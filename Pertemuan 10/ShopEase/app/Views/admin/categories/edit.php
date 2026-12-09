<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<div class="card p-4" style="max-width:640px">
    <h5 class="fw-bold text-primary mb-3">Edit Kategori</h5>
    <form method="post" action="/admin/categories/update/<?= $category['id_category'] ?>">
        <?= csrf_field() ?>
        <div class="mb-3"><label class="form-label">Nama Kategori</label><input type="text" name="name" class="form-control" value="<?= esc($category['name']) ?>" required></div>
        <div class="mb-3"><label class="form-label">Deskripsi</label><textarea name="description" class="form-control" rows="3"><?= esc($category['description']) ?></textarea></div>
        <button class="btn btn-warning">Update</button>
        <a href="/admin/categories" class="btn btn-secondary">Batal</a>
    </form>
</div>
<?= $this->endSection() ?>
