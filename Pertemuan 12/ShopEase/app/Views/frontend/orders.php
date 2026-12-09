<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<div class="card">
    <div class="card-header bg-white py-3 fw-bold">Riwayat Pesanan Saya</div>
    <div class="card-body p-0">
        <table class="table align-middle mb-0">
            <thead class="table-light"><tr><th>No. Pesanan</th><th>Total</th><th>Status Pesanan</th><th>Pembayaran</th><th>Pengiriman</th><th>Aksi</th></tr></thead>
            <tbody>
                <?php foreach ($orders as $o): ?>
                <tr>
                    <td><code><?= esc($o['order_number']) ?></code></td>
                    <td class="fw-bold text-accent">Rp <?= number_format((float) $o['total'], 0, ',', '.') ?></td>
                    <td><span class="badge badge-cat"><?= esc($o['order_status']) ?></span></td>
                    <td><?= esc($o['payment_status'] ?? 'unpaid') ?></td>
                    <td><?= esc($o['shipment_status'] ?? 'pending') ?> <?= $o['tracking_number'] ? '(' . esc($o['tracking_number']) . ')' : '' ?></td>
                    <td><a href="/orders/<?= $o['id'] ?>" class="btn btn-sm btn-se-outline">Detail &amp; Bayar</a></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
<?= $this->endSection() ?>
