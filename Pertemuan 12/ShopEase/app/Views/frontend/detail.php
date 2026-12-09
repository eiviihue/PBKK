<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<div class="card p-4">
    <div class="row g-4 align-items-center">
        <div class="col-md-5">
            <img src="/uploads/products/<?= esc($product['image']) ?>" class="img-fluid rounded-3 border w-100" alt="<?= esc($product['name']) ?>">
        </div>
        <div class="col-md-7">
            <span class="badge badge-cat mb-2"><?= esc($product['category_name']) ?></span>
            <h2 class="fw-bold"><?= esc($product['name']) ?></h2>
            <h3 class="text-accent fw-bold my-3">Rp <?= number_format((float) $product['price'], 0, ',', '.') ?></h3>
            <p class="text-secondary"><?= esc($product['description']) ?></p>
            <p class="small"><strong>Stok tersedia:</strong> <?= esc($product['stock']) ?> unit</p>
            <?php if (session()->get('role') === 'customer'): ?>
                <form method="post" action="/cart/add" class="d-flex gap-2 align-items-center mt-3" style="max-width:320px">
                    <?= csrf_field() ?>
                    <input type="hidden" name="product_id" value="<?= $product['id_product'] ?>">
                    <input type="number" name="quantity" value="1" min="1" max="<?= esc($product['stock']) ?>" class="form-control">
                    <button class="btn btn-se-primary px-4">Tambah ke Keranjang</button>
                </form>
            <?php else: ?>
                <a href="/login" class="btn btn-se-primary mt-2">Login Customer untuk Membeli</a>
            <?php endif; ?>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
