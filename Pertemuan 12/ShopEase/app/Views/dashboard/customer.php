<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<div class="card p-4 mb-4">
    <span class="badge badge-cat align-self-start mb-2">CUSTOMER AREA</span>
    <h4 class="fw-bold mb-1">Selamat Datang, <?= esc(session()->get('name')) ?></h4>
    <p class="text-secondary mb-0">Pantau pesanan Anda atau lanjutkan berbelanja di katalog ShopEase.</p>
</div>
<div class="row g-4">
    <div class="col-md-5">
        <div class="card p-4 h-100">
            <h6 class="fw-bold mb-3">Pesanan Terakhir</h6>
            <?php foreach ($orders as $o): ?>
                <div class="d-flex justify-content-between align-items-center border-bottom py-2">
                    <div><code><?= esc($o['order_number']) ?></code><div class="small text-secondary"><?= esc($o['order_status']) ?></div></div>
                    <a href="/orders/<?= $o['id'] ?>" class="btn btn-sm btn-se-outline">Detail</a>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
    <div class="col-md-7">
        <div class="card p-4 h-100">
            <h6 class="fw-bold mb-3">Akses Cepat</h6>
            <div class="d-flex gap-2">
                <a href="/catalog" class="btn btn-se-primary">Belanja di Katalog</a>
                <a href="/cart" class="btn btn-se-outline">Lihat Keranjang</a>
                <a href="/orders" class="btn btn-se-outline">Riwayat Pesanan</a>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
