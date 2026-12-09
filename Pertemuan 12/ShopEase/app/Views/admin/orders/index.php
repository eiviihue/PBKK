<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<div class="card">
    <div class="card-header bg-white py-3 fw-bold">Manajemen Pesanan, Pembayaran &amp; Pengiriman</div>
    <div class="card-body p-0">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light"><tr><th>No. Pesanan</th><th>Penerima</th><th>Total</th><th>Status Order</th><th>Pembayaran</th><th>Resi Pengiriman</th><th>Aksi</th></tr></thead>
            <tbody>
                <?php foreach ($orders as $o): ?>
                <tr>
                    <td><code><?= esc($o['order_number']) ?></code></td>
                    <td class="fw-semibold"><?= esc($o['recipient_name']) ?></td>
                    <td class="text-accent fw-semibold">Rp <?= number_format((float) $o['total'], 0, ',', '.') ?></td>
                    <td><span class="badge badge-cat"><?= esc($o['order_status']) ?></span></td>
                    <td><?= esc($o['payment_status'] ?? 'unpaid') ?></td>
                    <td><?= $o['tracking_number'] ? esc($o['courier'] . ' - ' . $o['tracking_number']) : '-' ?></td>
                    <td><a href="/admin/orders/<?= $o['id'] ?>" class="btn btn-sm btn-se-primary">Kelola</a></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
<?= $this->endSection() ?>
