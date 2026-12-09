<?= $this->extend('layouts/shop') ?>
<?= $this->section('content') ?>
<div class="card p-4">
    <div class="row g-4 align-items-center">
        <div class="col-md-5"><img src="/uploads/buah/<?= esc($item['gambar']) ?>" class="img-fluid rounded-3" alt="<?= esc($item['nama_buah']) ?>"></div>
        <div class="col-md-7">
            <span class="badge bg-success mb-2"><?= esc($item['kategori']) ?></span>
            <h2 class="fw-bold"><?= esc($item['nama_buah']) ?></h2>
            <h4 class="text-success fw-bold my-3">Rp <?= number_format((int) $item['harga'], 0, ',', '.') ?> / <?= esc($item['satuan']) ?></h4>
            <p class="text-muted"><?= esc($item['deskripsi']) ?></p>
            <p><strong>Stok tersedia:</strong> <?= esc($item['stok']) ?> <?= esc($item['satuan']) ?></p>
            <form method="post" action="/cart/add" class="d-flex gap-2 align-items-center mt-3" style="max-width:300px">
                <?= csrf_field() ?>
                <input type="hidden" name="buah_id" value="<?= $item['id'] ?>">
                <input type="number" name="qty" value="1" min="1" max="<?= $item['stok'] ?>" class="form-control">
                <button class="btn btn-success px-4">Beli</button>
            </form>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
