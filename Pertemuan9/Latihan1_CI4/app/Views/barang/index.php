<?= $this->extend('layouts/sbadmin') ?>
<?= $this->section('content') ?>

<div class="card">
    <div class="card-header bg-white py-3 d-flex flex-wrap justify-content-between align-items-center gap-2">
        <h6 class="m-0 fw-bold text-primary">Tabel Data Barang (CRUD + File Upload)</h6>
        <div class="d-flex gap-2">
            <form method="get" action="/barang" class="d-flex gap-2">
                <input type="text" name="q" class="form-control form-control-sm" value="<?= esc($keyword) ?>" placeholder="Cari kode / nama / kategori...">
                <button type="submit" class="btn btn-sm btn-outline-primary">Cari</button>
            </form>
            <?php if (session()->get('role') === 'admin'): ?>
                <a href="/barang/create" class="btn btn-sm btn-success">
                    <i class="bi bi-plus-lg me-1"></i> Tambah Barang
                </a>
            <?php endif; ?>
        </div>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-striped table-hover align-middle mb-0">
                <thead class="table-primary">
                    <tr>
                        <th>#</th>
                        <th>Gambar</th>
                        <th>Kode</th>
                        <th>Nama Barang</th>
                        <th>Kategori</th>
                        <th>Harga</th>
                        <th>Stok</th>
                        <?php if (session()->get('role') === 'admin'): ?>
                            <th width="160">Aksi</th>
                        <?php endif; ?>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($barang)): ?>
                        <tr>
                            <td colspan="8" class="text-center py-4 text-muted">Belum ada data barang.</td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($barang as $i => $item): ?>
                        <tr>
                            <td><?= $i + 1 ?></td>
                            <td>
                                <?php if (! empty($item['gambar'])): ?>
                                    <img src="/uploads/barang/<?= esc($item['gambar']) ?>" alt="<?= esc($item['nama_barang']) ?>" width="54" height="54" class="rounded border object-fit-cover">
                                <?php else: ?>
                                    <span class="badge bg-secondary">N/A</span>
                                <?php endif; ?>
                            </td>
                            <td><code><?= esc($item['kode_barang']) ?></code></td>
                            <td>
                                <div class="fw-semibold"><?= esc($item['nama_barang']) ?></div>
                                <small class="text-muted"><?= esc($item['deskripsi']) ?></small>
                            </td>
                            <td><span class="badge bg-info text-dark"><?= esc($item['kategori']) ?></span></td>
                            <td>Rp <?= number_format((int) $item['harga'], 0, ',', '.') ?></td>
                            <td>
                                <span class="badge <?= (int) $item['stok'] > 5 ? 'bg-success' : 'bg-warning text-dark' ?>">
                                    <?= esc($item['stok']) ?> unit
                                </span>
                            </td>
                            <?php if (session()->get('role') === 'admin'): ?>
                            <td>
                                <a href="/barang/edit/<?= $item['id'] ?>" class="btn btn-sm btn-warning">
                                    <i class="bi bi-pencil-square"></i> Edit
                                </a>
                                <form method="post" action="/barang/delete/<?= $item['id'] ?>" class="d-inline" onsubmit="return confirm('Hapus barang ini?')">
                                    <?= csrf_field() ?>
                                    <button type="submit" class="btn btn-sm btn-danger">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </form>
                            </td>
                            <?php endif; ?>
                        </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?= $this->endSection() ?>
