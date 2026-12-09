<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<div class="p-5 rounded-4 bg-white border mb-5">
    <div class="row align-items-center">
        <div class="col-md-8">
            <span class="badge badge-cat px-3 py-2 mb-3">Koleksi Terbaru</span>
            <h1 class="fw-bold display-6 mb-2" style="color:#111827">Belanja Minimalis, Cepat, dan Terpercaya.</h1>
            <p class="text-secondary mb-4">Temukan kebutuhan elektronik, fashion, aksesoris, dan perlengkapan kerja terbaik di ShopEase.</p>
            <div class="d-flex gap-2">
                <a href="/catalog" class="btn btn-se-primary px-4 py-2">Jelajahi Katalog</a>
                <a href="/admin/products" class="btn btn-se-outline px-4 py-2">Kelola Produk</a>
            </div>
        </div>
    </div>
</div>

<div class="d-flex justify-content-between align-items-center mb-3">
    <h5 class="fw-bold mb-0">Kategori Produk</h5>
</div>
<div class="row g-3 mb-5">
    <?php foreach ($categories as $c): ?>
    <div class="col-md-3">
        <a href="/catalog?category=<?= $c['id_category'] ?>" class="text-decoration-none">
            <div class="card p-3 h-100">
                <div class="fw-bold text-accent mb-1"><?= esc($c['name']) ?></div>
                <small class="text-secondary"><?= esc($c['description']) ?></small>
            </div>
        </a>
    </div>
    <?php endforeach; ?>
</div>

<div class="d-flex justify-content-between align-items-center mb-3">
    <h5 class="fw-bold mb-0">Produk Pilihan</h5>
    <a href="/catalog" class="text-decoration-none text-accent small fw-semibold">Lihat semua &rarr;</a>
</div>
<div class="row g-4">
    <?php foreach ($products as $p): ?>
    <div class="col-md-3">
        <div class="card h-100 overflow-hidden">
            <img src="/uploads/products/<?= esc($p['image']) ?>" class="card-img-top object-fit-cover" height="175" alt="<?= esc($p['name']) ?>">
            <div class="card-body d-flex flex-column">
                <span class="badge badge-cat align-self-start mb-2"><?= esc($p['category_name']) ?></span>
                <h6 class="fw-bold mb-1"><?= esc($p['name']) ?></h6>
                <p class="text-accent fw-bold mt-auto mb-3">Rp <?= number_format((float) $p['price'], 0, ',', '.') ?></p>
                <a href="/product/<?= $p['id_product'] ?>" class="btn btn-sm btn-se-outline w-100">Detail Produk</a>
            </div>
        </div>
    </div>
    <?php endforeach; ?>
</div>
<?= $this->endSection() ?>
