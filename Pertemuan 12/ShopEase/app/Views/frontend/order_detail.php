<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<div class="row g-4">
    <div class="col-md-7">
        <div class="card p-4 mb-4">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h5 class="fw-bold mb-0">Pesanan <?= esc($order['order_number']) ?></h5>
                <span class="badge badge-cat"><?= esc($order['order_status']) ?></span>
            </div>
            <p class="small text-secondary mb-3">
                Penerima: <strong><?= esc($order['recipient_name']) ?></strong> (<?= esc($order['phone']) ?>)<br>
                Alamat: <?= esc($order['address']) ?>
            </p>
            <table class="table table-sm mb-0">
                <thead class="table-light"><tr><th>Produk</th><th>Harga</th><th>Qty</th><th>Subtotal</th></tr></thead>
                <tbody>
                    <?php foreach ($items as $it): ?>
                    <tr>
                        <td><?= esc($it['product_name']) ?></td>
                        <td>Rp <?= number_format((float) $it['price'], 0, ',', '.') ?></td>
                        <td><?= esc($it['quantity']) ?></td>
                        <td class="fw-semibold">Rp <?= number_format((float) $it['subtotal'], 0, ',', '.') ?></td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
            <div class="text-end mt-3 fw-bold fs-5 text-accent">Total: Rp <?= number_format((float) $order['total'], 0, ',', '.') ?></div>
        </div>
    </div>
    <div class="col-md-5">
        <div class="card p-4 mb-4">
            <h6 class="fw-bold mb-2">Pembayaran (<?= esc($payment['method'] ?? '-') ?>)</h6>
            <p class="small mb-3">Status: <span class="badge badge-cat"><?= esc($payment['payment_status'] ?? 'unpaid') ?></span></p>
            <?php if (! empty($payment['proof_file']) && $payment['proof_file'] !== 'proof_demo.png'): ?>
                <img src="/uploads/payments/<?= esc($payment['proof_file']) ?>" class="img-fluid rounded border mb-3" style="max-height:150px" alt="Bukti Bayar">
            <?php endif; ?>
            <?php if (($payment['payment_status'] ?? 'unpaid') !== 'verified'): ?>
                <form method="post" action="/orders/<?= $order['id'] ?>/payment" enctype="multipart/form-data">
                    <?= csrf_field() ?>
                    <label class="form-label small fw-semibold">Upload Bukti Pembayaran</label>
                    <input type="file" name="proof" class="form-control form-control-sm mb-2" accept="image/*" required>
                    <button class="btn btn-sm btn-se-primary w-100">Kirim Bukti Transfer</button>
                </form>
            <?php endif; ?>
        </div>
        <div class="card p-4">
            <h6 class="fw-bold mb-2">Tracking Pengiriman</h6>
            <p class="small mb-1">Status: <span class="badge badge-cat"><?= esc($shipment['shipment_status'] ?? 'pending') ?></span></p>
            <p class="small mb-1">Kurir: <strong><?= esc($shipment['courier'] ?: '-') ?></strong></p>
            <p class="small mb-0">No. Resi: <code><?= esc($shipment['tracking_number'] ?: 'Belum tersedia') ?></code></p>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
