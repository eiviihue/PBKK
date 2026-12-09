<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<div class="p-5 rounded-4 bg-primary bg-gradient text-white mb-4">
    <div class="row align-items-center">
        <div class="col-md-8">
            <h1 class="fw-bold mb-2">Selamat Datang di ShopEase</h1>
            <p class="lead mb-3 opacity-75">Belanja online mudah, cepat, dan terpercaya dengan arsitektur CodeIgniter 4 MVC.</p>
            <a href="/catalog" class="btn btn-warning fw-semibold px-4">Jelajahi Katalog</a>
            <a href="/admin/products" class="btn btn-outline-light ms-2">Kelola Produk</a>
        </div>
    </div>
</div>

<h4 class="fw-bold mb-3">Kategori Produk</h4>
<div class="row g-3 mb-4">
    <?php foreach ($categories as $c): ?>
    <div class="col-md-3">
        <a href="/catalog?category=<?= $c['id_category'] ?>" class="text-decoration-none">
            <div class="card p-3 h-100">
                <h6 class="fw-bold text-primary mb-1"><?= esc($c['name']) ?></h6>
                <small class="text-muted"><?= esc($c['description']) ?></small>
            </div>
        </a>
    </div>
    <?php endforeach; ?>
</div>

<h4 class="fw-bold mb-3">Produk Pilihan</h4>
<div class="row g-4">
    <?php foreach ($products as $p): ?>
    <div class="col-md-3">
        <div class="card h-100 overflow-hidden">
            <img src="/uploads/products/<?= esc($p['image']) ?>" class="card-img-top object-fit-cover" height="170" alt="<?= esc($p['name']) ?>">
            <div class="card-body d-flex flex-column">
                <span class="badge bg-primary-subtle text-primary align-self-start mb-2"><?= esc($p['category_name']) ?></span>
                <h6 class="fw-bold"><?= esc($p['name']) ?></h6>
                <p class="text-primary fw-bold mt-auto mb-2">Rp <?= number_format((float) $p['price'], 0, ',', '.') ?></p>
                <a href="/product/<?= $p['id_product'] ?>" class="btn btn-sm btn-outline-primary w-100">Detail Produk</a>
            </div>
        </div>
    </div>
    <?php endforeach; ?>
</div>
<?= $this->endSection() ?>
