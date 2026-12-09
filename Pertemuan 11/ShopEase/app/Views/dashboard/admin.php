<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<div class="card p-4 mb-4">
    <span class="badge badge-cat align-self-start mb-2">ADMIN PANEL</span>
    <h4 class="fw-bold mb-1">Dashboard Administrator</h4>
    <p class="text-secondary mb-0">Halo, <?= esc(session()->get('name')) ?>. Anda memiliki akses penuh mengelola kategori, produk, dan sistem ShopEase.</p>
</div>
<div class="row g-3 mb-4">
    <div class="col-md-4"><div class="card p-3"><small class="text-secondary">TOTAL PENGGUNA</small><h3 class="fw-bold mb-0"><?= esc($totalUsers) ?></h3></div></div>
    <div class="col-md-4"><div class="card p-3"><small class="text-secondary">TOTAL KATEGORI</small><h3 class="fw-bold mb-0"><?= esc($totalCats) ?></h3></div></div>
    <div class="col-md-4"><div class="card p-3"><small class="text-secondary">TOTAL PRODUK</small><h3 class="fw-bold text-accent mb-0"><?= esc($totalProducts) ?></h3></div></div>
</div>
<div class="d-flex gap-2">
    <a href="/admin/categories" class="btn btn-se-outline">Kelola Kategori</a>
    <a href="/admin/products" class="btn btn-se-primary">Kelola Produk</a>
</div>
<?= $this->endSection() ?>
