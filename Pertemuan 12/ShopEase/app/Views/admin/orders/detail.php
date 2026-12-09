<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<div class="row g-4">
    <div class="col-md-6">
        <div class="card p-4 mb-4">
            <h5 class="fw-bold mb-2">Pesanan <?= esc($order['order_number']) ?></h5>
            <p class="small text-secondary mb-3">
                Penerima: <strong><?= esc($order['recipient_name']) ?></strong> (<?= esc($order['phone']) ?>)<br>
                Alamat: <?= esc($order['address']) ?><br>
                Status: <span class="badge badge-cat"><?= esc($order['order_status']) ?></span>
            </p>
            <table class="table table-sm mb-0">
                <thead class="table-light"><tr><th>Produk</th><th>Qty</th><th>Subtotal</th></tr></thead>
                <tbody>
                    <?php foreach ($items as $it): ?>
                    <tr><td><?= esc($it['product_name']) ?></td><td><?= esc($it['quantity']) ?></td><td>Rp <?= number_format((float) $it['subtotal'], 0, ',', '.') ?></td></tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
            <div class="text-end mt-3 fw-bold text-accent">Total: Rp <?= number_format((float) $order['total'], 0, ',', '.') ?></div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="card p-4 mb-4">
            <h6 class="fw-bold mb-2">Verifikasi Pembayaran</h6>
            <p class="small mb-2">Metode: <?= esc($payment['method'] ?? '-') ?> &bull; Status: <span class="badge badge-cat"><?= esc($payment['payment_status'] ?? 'unpaid') ?></span></p>
            <?php if (! empty($payment['proof_file']) && $payment['proof_file'] !== 'proof_demo.png'): ?>
                <img src="/uploads/payments/<?= esc($payment['proof_file']) ?>" class="img-fluid rounded border mb-3" style="max-height:140px" alt="Bukti">
            <?php endif; ?>
            <form method="post" action="/admin/orders/<?= $order['id'] ?>/verify" class="d-flex gap-2">
                <?= csrf_field() ?>
                <button name="action" value="approve" class="btn btn-sm btn-se-primary">Approve Pembayaran</button>
                <button name="action" value="reject" class="btn btn-sm btn-se-outline text-danger">Tolak</button>
            </form>
        </div>
        <div class="card p-4">
            <h6 class="fw-bold mb-3">Pengelolaan Pengiriman &amp; Nomor Resi</h6>
            <form method="post" action="/admin/orders/<?= $order['id'] ?>/shipment">
                <?= csrf_field() ?>
                <div class="mb-2"><label class="form-label small">Kurir</label><input type="text" name="courier" class="form-control form-control-sm" value="<?= esc($shipment['courier'] ?? 'JNE Express') ?>" required></div>
                <div class="mb-2"><label class="form-label small">Nomor Resi</label><input type="text" name="tracking_number" class="form-control form-control-sm" value="<?= esc($shipment['tracking_number'] ?? '') ?>" placeholder="JNE12345678" required></div>
                <div class="mb-3">
                    <label class="form-label small">Status Pengiriman</label>
                    <select name="shipment_status" class="form-select form-select-sm">
                        <?php foreach (['pending', 'packed', 'shipped', 'delivered'] as $st): ?>
                            <option value="<?= $st ?>" <?= ($shipment['shipment_status'] ?? '') === $st ? 'selected' : '' ?>><?= $st ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <button class="btn btn-sm btn-se-primary w-100">Simpan Pengiriman</button>
            </form>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
