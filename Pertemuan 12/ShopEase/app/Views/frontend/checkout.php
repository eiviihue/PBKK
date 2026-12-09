<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<div class="row g-4">
    <div class="col-md-7">
        <div class="card p-4">
            <h5 class="fw-bold mb-3">Informasi Pengiriman &amp; Pembayaran</h5>
            <form method="post" action="/checkout/place">
                <?= csrf_field() ?>
                <div class="mb-3"><label class="form-label small fw-semibold">Nama Penerima</label><input type="text" name="recipient_name" class="form-control" value="<?= esc($user['name']) ?>" required></div>
                <div class="mb-3"><label class="form-label small fw-semibold">No. Telepon</label><input type="text" name="phone" class="form-control" value="<?= esc($user['phone']) ?>" required></div>
                <div class="mb-3"><label class="form-label small fw-semibold">Alamat Pengiriman</label><textarea name="address" class="form-control" rows="3" required><?= esc($user['address']) ?></textarea></div>
                <div class="mb-4">
                    <label class="form-label small fw-semibold">Metode Pembayaran</label>
                    <select name="payment_method" class="form-select">
                        <option>Transfer BCA</option>
                        <option>Transfer Mandiri</option>
                        <option>QRIS ShopEase</option>
                    </select>
                </div>
                <button class="btn btn-se-primary w-100 py-2 fw-semibold">Buat Pesanan Sekarang</button>
            </form>
        </div>
    </div>
    <div class="col-md-5">
        <div class="card p-4">
            <h5 class="fw-bold mb-3">Ringkasan Pesanan</h5>
            <?php foreach ($items as $it): ?>
            <div class="d-flex justify-content-between small mb-2">
                <span><?= esc($it['name']) ?> &times; <?= esc($it['quantity']) ?></span>
                <span>Rp <?= number_format((float) $it['price'] * (int) $it['quantity'], 0, ',', '.') ?></span>
            </div>
            <?php endforeach; ?>
            <hr>
            <div class="d-flex justify-content-between small mb-1"><span>Subtotal</span><span>Rp <?= number_format($subtotal, 0, ',', '.') ?></span></div>
            <div class="d-flex justify-content-between small mb-2"><span>Ongkos Kirim</span><span>Rp <?= number_format($shipping, 0, ',', '.') ?></span></div>
            <div class="d-flex justify-content-between fs-5 fw-bold"><span>Total Bayar</span><span class="text-accent">Rp <?= number_format($total, 0, ',', '.') ?></span></div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
