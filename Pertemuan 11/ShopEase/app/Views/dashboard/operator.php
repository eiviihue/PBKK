<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<div class="card p-4 mb-4">
    <span class="badge badge-cat align-self-start mb-2">OPERATOR PANEL</span>
    <h4 class="fw-bold mb-1">Dashboard Operator Toko</h4>
    <p class="text-secondary mb-0">Halo, <?= esc(session()->get('name')) ?>. Anda dapat mengelola katalog produk dan membantu pemenuhan pesanan.</p>
</div>
<div class="card p-4">
    <small class="text-secondary">TOTAL PRODUK AKTIF</small>
    <h3 class="fw-bold text-accent mb-3"><?= esc($totalProducts) ?> Produk</h3>
    <a href="/admin/products" class="btn btn-se-primary align-self-start">Buka Manajemen Produk</a>
</div>
<?= $this->endSection() ?>
