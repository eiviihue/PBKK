<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-2">
    <h3 class="fw-bold mb-0">Katalog Produk ShopEase</h3>
    <form method="get" action="/catalog" class="d-flex gap-2">
        <input type="text" name="q" class="form-control" value="<?= esc($q) ?>" placeholder="Cari produk...">
        <select name="category" class="form-select">
            <option value="0">Semua Kategori</option>
            <?php foreach ($categories as $c): ?>
                <option value="<?= $c['id_category'] ?>" <?= $catId === (int) $c['id_category'] ? 'selected' : '' ?>><?= esc($c['name']) ?></option>
            <?php endforeach; ?>
        </select>
        <button class="btn btn-primary">Filter</button>
    </form>
</div>
<div class="row g-4 mb-4">
    <?php foreach ($products as $p): ?>
    <div class="col-md-3">
        <div class="card h-100 overflow-hidden">
            <img src="/uploads/products/<?= esc($p['image']) ?>" class="card-img-top object-fit-cover" height="170" alt="<?= esc($p['name']) ?>">
            <div class="card-body d-flex flex-column">
                <span class="badge bg-secondary-subtle text-dark align-self-start mb-2"><?= esc($p['category_name']) ?></span>
                <h6 class="fw-bold"><?= esc($p['name']) ?></h6>
                <p class="small text-muted flex-grow-1"><?= esc($p['description']) ?></p>
                <div class="fw-bold text-primary mb-2">Rp <?= number_format((float) $p['price'], 0, ',', '.') ?></div>
                <a href="/product/<?= $p['id_product'] ?>" class="btn btn-sm btn-primary w-100">Detail Produk</a>
            </div>
        </div>
    </div>
    <?php endforeach; ?>
</div>
<?= $pager->links() ?>
<?= $this->endSection() ?>
