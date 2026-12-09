<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-2">
    <h4 class="fw-bold mb-0">Katalog Produk</h4>
    <form method="get" action="/catalog" class="d-flex gap-2 flex-wrap">
        <input type="text" name="q" class="form-control form-control-sm" value="<?= esc($q) ?>" placeholder="Cari produk..." style="width:180px">
        <select name="category" class="form-select form-select-sm" style="width:170px">
            <option value="0">Semua Kategori</option>
            <?php foreach ($categories as $c): ?>
                <option value="<?= $c['id_category'] ?>" <?= $catId === (int) $c['id_category'] ? 'selected' : '' ?>><?= esc($c['name']) ?></option>
            <?php endforeach; ?>
        </select>
        <select name="sort" class="form-select form-select-sm" style="width:150px">
            <option value="terbaru" <?= ($sort ?? '') === 'terbaru' ? 'selected' : '' ?>>Terbaru</option>
            <option value="termurah" <?= ($sort ?? '') === 'termurah' ? 'selected' : '' ?>>Harga Termurah</option>
            <option value="termahal" <?= ($sort ?? '') === 'termahal' ? 'selected' : '' ?>>Harga Termahal</option>
        </select>
        <button class="btn btn-sm btn-se-primary">Terapkan</button>
    </form>
</div>

<div class="row g-4 mb-4">
    <?php foreach ($products as $p): ?>
    <div class="col-md-3">
        <div class="card h-100 overflow-hidden">
            <img src="/uploads/products/<?= esc($p['image']) ?>" class="card-img-top object-fit-cover" height="175" alt="<?= esc($p['name']) ?>">
            <div class="card-body d-flex flex-column">
                <span class="badge badge-cat align-self-start mb-2"><?= esc($p['category_name']) ?></span>
                <h6 class="fw-bold mb-1"><?= esc($p['name']) ?></h6>
                <p class="small text-secondary flex-grow-1"><?= esc($p['description']) ?></p>
                <div class="d-flex justify-content-between align-items-center mb-2">
                    <span class="fw-bold text-accent">Rp <?= number_format((float) $p['price'], 0, ',', '.') ?></span>
                    <small class="text-secondary">Stok <?= esc($p['stock']) ?></small>
                </div>
                <div class="d-flex gap-2">
                    <a href="/product/<?= $p['id_product'] ?>" class="btn btn-sm btn-se-outline flex-grow-1">Detail</a>
                    <?php if (session()->get('role') === 'customer'): ?>
                    <form method="post" action="/cart/add" class="flex-grow-1">
                        <?= csrf_field() ?>
                        <input type="hidden" name="product_id" value="<?= $p['id_product'] ?>">
                        <input type="hidden" name="quantity" value="1">
                        <button class="btn btn-sm btn-se-primary w-100">+ Cart</button>
                    </form>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
    <?php endforeach; ?>
</div>
<?= $pager->links() ?>
<?= $this->endSection() ?>
