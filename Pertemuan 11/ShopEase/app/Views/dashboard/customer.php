<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<div class="card p-4 mb-4">
    <span class="badge badge-cat align-self-start mb-2">CUSTOMER AREA</span>
    <h4 class="fw-bold mb-1">Selamat Datang, <?= esc(session()->get('name')) ?></h4>
    <p class="text-secondary mb-0">Email: <?= esc(session()->get('email')) ?> &bull; Silakan jelajahi katalog produk ShopEase.</p>
</div>
<h5 class="fw-bold mb-3">Rekomendasi Produk</h5>
<div class="row g-4">
    <?php foreach ($products as $p): ?>
    <div class="col-md-3">
        <div class="card h-100 overflow-hidden">
            <img src="/uploads/products/<?= esc($p['image']) ?>" class="card-img-top object-fit-cover" height="165" alt="<?= esc($p['name']) ?>">
            <div class="card-body d-flex flex-column">
                <h6 class="fw-bold"><?= esc($p['name']) ?></h6>
                <p class="text-accent fw-bold mt-auto mb-2">Rp <?= number_format((float) $p['price'], 0, ',', '.') ?></p>
                <a href="/product/<?= $p['id_product'] ?>" class="btn btn-sm btn-se-outline w-100">Lihat Produk</a>
            </div>
        </div>
    </div>
    <?php endforeach; ?>
</div>
<?= $this->endSection() ?>
