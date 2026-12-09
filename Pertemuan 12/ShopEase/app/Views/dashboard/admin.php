<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h4 class="fw-bold mb-0">Dashboard Administrator</h4>
        <small class="text-secondary">Ringkasan operasional dan laporan penjualan ShopEase</small>
    </div>
    <div class="d-flex gap-2">
        <a href="/admin/products" class="btn btn-sm btn-se-outline">Kelola Produk</a>
        <a href="/admin/orders" class="btn btn-sm btn-se-primary">Kelola Pesanan</a>
    </div>
</div>

<div class="row g-3 mb-4">
    <div class="col-md-2"><div class="card p-3"><small class="text-secondary">PRODUK</small><h4 class="fw-bold mb-0"><?= esc($totalProducts) ?></h4></div></div>
    <div class="col-md-2"><div class="card p-3"><small class="text-secondary">CUSTOMER</small><h4 class="fw-bold mb-0"><?= esc($totalCustomers) ?></h4></div></div>
    <div class="col-md-2"><div class="card p-3"><small class="text-secondary">PESANAN</small><h4 class="fw-bold mb-0"><?= esc($totalOrders) ?></h4></div></div>
    <div class="col-md-2"><div class="card p-3"><small class="text-secondary">PENDING</small><h4 class="fw-bold mb-0"><?= esc($pendingOrders) ?></h4></div></div>
    <div class="col-md-2"><div class="card p-3"><small class="text-secondary">VERIFIKASI</small><h4 class="fw-bold mb-0"><?= esc($pendingVerify) ?></h4></div></div>
    <div class="col-md-2"><div class="card p-3"><small class="text-secondary">PENJUALAN</small><h6 class="fw-bold text-accent mb-0 mt-1">Rp <?= number_format($totalSales, 0, ',', '.') ?></h6></div></div>
</div>

<div class="row g-4">
    <div class="col-md-6">
        <div class="card p-4 h-100">
            <h6 class="fw-bold mb-3">Grafik Penjualan Harian</h6>
            <canvas id="salesChart" height="190"></canvas>
        </div>
    </div>
    <div class="col-md-6">
        <div class="card h-100">
            <div class="card-header bg-white py-3 fw-bold">Transaksi Terbaru</div>
            <div class="card-body p-0">
                <table class="table table-sm align-middle mb-0">
                    <thead class="table-light"><tr><th>No. Order</th><th>Penerima</th><th>Total</th><th>Status</th></tr></thead>
                    <tbody>
                        <?php foreach ($recentOrders as $ro): ?>
                        <tr>
                            <td><code><?= esc($ro['order_number']) ?></code></td>
                            <td><?= esc($ro['recipient_name']) ?></td>
                            <td class="text-accent fw-semibold">Rp <?= number_format((float) $ro['total'], 0, ',', '.') ?></td>
                            <td><span class="badge badge-cat"><?= esc($ro['order_status']) ?></span></td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.3/dist/chart.umd.min.js"></script>
<script>
const labels = <?= json_encode(array_column($dailyRows, 'tanggal')) ?>;
const totals = <?= json_encode(array_map('floatval', array_column($dailyRows, 'penjualan'))) ?>;
new Chart(document.getElementById('salesChart'), {
    type: 'bar',
    data: {
        labels: labels,
        datasets: [{
            label: 'Penjualan (Rp)',
            data: totals,
            backgroundColor: '#2563EB',
            borderRadius: 6
        }]
    },
    options: {
        plugins: { legend: { display: false } },
        scales: { y: { beginAtZero: true } }
    }
});
</script>
<?= $this->endSection() ?>
