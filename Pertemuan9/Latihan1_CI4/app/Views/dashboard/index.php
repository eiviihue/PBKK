<?= $this->extend('layouts/sbadmin') ?>
<?= $this->section('content') ?>

<div class="row g-3 mb-4">
    <div class="col-md-3">
        <div class="card border-left-primary h-100 py-2">
            <div class="card-body">
                <div class="text-xs fw-bold text-primary text-uppercase mb-1">Total Jenis Barang</div>
                <div class="h4 mb-0 fw-bold text-dark"><?= esc($totalBarang) ?> Item</div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card border-left-success h-100 py-2">
            <div class="card-body">
                <div class="text-xs fw-bold text-success text-uppercase mb-1">Total Stok Gudang</div>
                <div class="h4 mb-0 fw-bold text-dark"><?= esc($totalStok) ?> Unit</div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card border-left-info h-100 py-2">
            <div class="card-body">
                <div class="text-xs fw-bold text-info text-uppercase mb-1">Estimasi Nilai Aset</div>
                <div class="h5 mb-0 fw-bold text-dark">Rp <?= number_format($totalNilai, 0, ',', '.') ?></div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card border-left-warning h-100 py-2">
            <div class="card-body">
                <div class="text-xs fw-bold text-warning text-uppercase mb-1">Pengguna Terdaftar</div>
                <div class="h4 mb-0 fw-bold text-dark"><?= esc($totalUsers) ?> Akun</div>
            </div>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
        <h6 class="m-0 fw-bold text-primary">Daftar Barang Terbaru</h6>
        <a href="/barang" class="btn btn-sm btn-primary">Lihat Semua Barang</a>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th>Foto</th>
                        <th>Kode</th>
                        <th>Nama Barang</th>
                        <th>Kategori</th>
                        <th>Harga</th>
                        <th>Stok</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($recentItems as $item): ?>
                    <tr>
                        <td>
                            <?php if (! empty($item['gambar'])): ?>
                                <img src="/uploads/barang/<?= esc($item['gambar']) ?>" alt="<?= esc($item['nama_barang']) ?>" width="48" height="48" class="rounded object-fit-cover border">
                            <?php else: ?>
                                <span class="badge bg-secondary">No Image</span>
                            <?php endif; ?>
                        </td>
                        <td><code><?= esc($item['kode_barang']) ?></code></td>
                        <td class="fw-semibold"><?= esc($item['nama_barang']) ?></td>
                        <td><span class="badge bg-info text-dark"><?= esc($item['kategori']) ?></span></td>
                        <td>Rp <?= number_format((int) $item['harga'], 0, ',', '.') ?></td>
                        <td><?= esc($item['stok']) ?></td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?= $this->endSection() ?>
