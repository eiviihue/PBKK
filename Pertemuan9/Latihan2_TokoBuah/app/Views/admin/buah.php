<?= $this->extend('layouts/shop') ?>
<?= $this->section('content') ?>
<div class="card mb-4">
    <div class="card-header bg-white fw-bold text-success">Tambah Produk Buah Baru</div>
    <div class="card-body">
        <form method="post" action="/admin/buah/store" enctype="multipart/form-data" class="row g-2">
            <?= csrf_field() ?>
            <div class="col-md-3"><input type="text" name="nama_buah" class="form-control" placeholder="Nama Buah" required></div>
            <div class="col-md-2">
                <select name="kategori" class="form-select"><option>Buah Lokal</option><option>Buah Impor</option><option>Paket Parcel</option></select>
            </div>
            <div class="col-md-2"><input type="number" name="harga" class="form-control" placeholder="Harga" required></div>
            <div class="col-md-1"><input type="text" name="satuan" class="form-control" value="kg" required></div>
            <div class="col-md-1"><input type="number" name="stok" class="form-control" placeholder="Stok" required></div>
            <div class="col-md-2"><input type="file" name="gambar" class="form-control" accept="image/*"></div>
            <div class="col-md-1"><button class="btn btn-success w-100">Tambah</button></div>
        </form>
    </div>
</div>

<div class="card mb-4">
    <div class="card-header bg-white fw-bold text-success">Daftar Stok Produk Buah</div>
    <div class="card-body p-0">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-success"><tr><th>Foto</th><th>Nama Buah</th><th>Kategori</th><th>Harga</th><th>Stok</th><th>Aksi</th></tr></thead>
            <tbody>
                <?php foreach ($buah as $b): ?>
                <tr>
                    <td><img src="/uploads/buah/<?= esc($b['gambar']) ?>" width="50" height="40" class="rounded object-fit-cover"></td>
                    <td class="fw-semibold"><?= esc($b['nama_buah']) ?></td>
                    <td><?= esc($b['kategori']) ?></td>
                    <td>Rp <?= number_format((int) $b['harga'], 0, ',', '.') ?>/<?= esc($b['satuan']) ?></td>
                    <td><?= esc($b['stok']) ?></td>
                    <td><form method="post" action="/admin/buah/delete/<?= $b['id'] ?>"><?= csrf_field() ?><button class="btn btn-sm btn-danger">Hapus</button></form></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<div class="card">
    <div class="card-header bg-white fw-bold text-success">Daftar Pesanan Masuk</div>
    <div class="card-body p-0">
        <table class="table table-striped mb-0">
            <thead class="table-dark"><tr><th>Kode</th><th>Penerima</th><th>Total</th><th>Status</th><th>Ubah Status</th></tr></thead>
            <tbody>
                <?php foreach ($orders as $o): ?>
                <tr>
                    <td><code><?= esc($o['kode_order']) ?></code></td>
                    <td><?= esc($o['nama_penerima']) ?></td>
                    <td>Rp <?= number_format((int) $o['total_harga'], 0, ',', '.') ?></td>
                    <td><span class="badge bg-info text-dark"><?= esc($o['status']) ?></span></td>
                    <td>
                        <form method="post" action="/admin/orders/status/<?= $o['id'] ?>" class="d-flex gap-2" style="max-width:220px">
                            <?= csrf_field() ?>
                            <select name="status" class="form-select form-select-sm">
                                <?php foreach (['Diproses','Dikirim','Selesai'] as $st): ?>
                                    <option value="<?= $st ?>" <?= $o['status'] === $st ? 'selected' : '' ?>><?= $st ?></option>
                                <?php endforeach; ?>
                            </select>
                            <button class="btn btn-sm btn-primary">Simpan</button>
                        </form>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
<?= $this->endSection() ?>
