<?= $this->extend('layouts/shop') ?>
<?= $this->section('content') ?>
<div class="p-4 rounded-4 bg-success bg-gradient text-white mb-4 d-flex flex-wrap justify-content-between align-items-center gap-3">
    <div>
        <h2 class="fw-bold mb-1">Buah Segar Langsung dari Kebun</h2>
        <p class="mb-0 opacity-75">Katalog buah lokal, impor, dan parcel berkualitas tinggi.</p>
    </div>
    <form method="get" action="/" class="d-flex gap-2">
        <input type="text" name="q" class="form-control" value="<?= esc($q) ?>" placeholder="Cari buah...">
        <select name="kategori" class="form-select">
            <option value="">Semua Kategori</option>
            <?php foreach (['Buah Lokal', 'Buah Impor', 'Paket Parcel'] as $k): ?>
                <option value="<?= $k ?>" <?= $kategori === $k ? 'selected' : '' ?>><?= $k ?></option>
            <?php endforeach; ?>
        </select>
        <button class="btn btn-warning fw-semibold">Cari</button>
    </form>
</div>

<div class="row g-4">
    <?php foreach ($buah as $b): ?>
    <div class="col-md-4">
        <div class="card h-100 overflow-hidden">
            <img src="/uploads/buah/<?= esc($b['gambar']) ?>" class="card-img-top object-fit-cover" height="180" alt="<?= esc($b['nama_buah']) ?>">
            <div class="card-body d-flex flex-column">
                <span class="badge bg-success-subtle text-success align-self-start mb-2"><?= esc($b['kategori']) ?></span>
                <h5 class="fw-bold mb-1"><?= esc($b['nama_buah']) ?></h5>
                <p class="text-muted small flex-grow-1"><?= esc($b['deskripsi']) ?></p>
                <div class="d-flex justify-content-between align-items-center mt-2">
                    <span class="fs-5 fw-bold text-success">Rp <?= number_format((int) $b['harga'], 0, ',', '.') ?>/<?= esc($b['satuan']) ?></span>
                    <small class="text-muted">Stok: <?= esc($b['stok']) ?></small>
                </div>
                <div class="d-flex gap-2 mt-3">
                    <a href="/buah/<?= $b['id'] ?>" class="btn btn-outline-success btn-sm flex-grow-1">Detail</a>
                    <form method="post" action="/cart/add" class="flex-grow-1">
                        <?= csrf_field() ?>
                        <input type="hidden" name="buah_id" value="<?= $b['id'] ?>">
                        <input type="hidden" name="qty" value="1">
                        <button class="btn btn-success btn-sm w-100">+ Keranjang</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
    <?php endforeach; ?>
</div>
<?= $this->endSection() ?>
