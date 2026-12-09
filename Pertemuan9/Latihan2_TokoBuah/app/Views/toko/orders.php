<?= $this->extend('layouts/shop') ?>
<?= $this->section('content') ?>
<div class="card">
    <div class="card-header bg-white fw-bold text-success">Riwayat Pesanan Saya</div>
    <div class="card-body p-0">
        <table class="table table-striped mb-0">
            <thead class="table-success"><tr><th>Kode Order</th><th>Penerima</th><th>Alamat</th><th>Total</th><th>Status</th><th>Tanggal</th></tr></thead>
            <tbody>
                <?php foreach ($orders as $o): ?>
                <tr>
                    <td><code><?= esc($o['kode_order']) ?></code></td>
                    <td class="fw-semibold"><?= esc($o['nama_penerima']) ?></td>
                    <td><?= esc($o['alamat']) ?></td>
                    <td class="fw-bold text-success">Rp <?= number_format((int) $o['total_harga'], 0, ',', '.') ?></td>
                    <td><span class="badge bg-primary"><?= esc($o['status']) ?></span></td>
                    <td><?= esc($o['created_at']) ?></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
<?= $this->endSection() ?>
