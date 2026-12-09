<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<div class="card p-4">
    <div class="row g-4 align-items-center">
        <div class="col-md-5"><img src="/uploads/products/<?= esc($product['image']) ?>" class="img-fluid rounded-3" alt="<?= esc($product['name']) ?>"></div>
        <div class="col-md-7">
            <span class="badge bg-primary mb-2"><?= esc($product['category_name']) ?></span>
            <h2 class="fw-bold"><?= esc($product['name']) ?></h2>
            <h3 class="text-primary fw-bold my-3">Rp <?= number_format((float) $product['price'], 0, ',', '.') ?></h3>
            <p class="text-muted"><?= esc($product['description']) ?></p>
            <p><strong>Stok:</strong> <?= esc($product['stock']) ?> unit</p>
            <a href="/catalog" class="btn btn-outline-secondary">Kembali ke Katalog</a>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
