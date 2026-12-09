<?= $this->extend('layouts/shop') ?>
<?= $this->section('content') ?>
<div class="row g-4">
    <div class="col-md-7">
        <div class="card">
            <div class="card-header bg-white fw-bold text-success">Keranjang Belanja Buah</div>
            <div class="card-body p-0">
                <table class="table align-middle mb-0">
                    <thead class="table-light"><tr><th>Buah</th><th>Harga</th><th>Qty</th><th>Subtotal</th><th></th></tr></thead>
                    <tbody>
                        <?php if (empty($cart)): ?>
                            <tr><td colspan="5" class="text-center py-4 text-muted">Keranjang masih kosong.</td></tr>
                        <?php else: ?>
                            <?php foreach ($cart as $c): ?>
                            <tr>
                                <td class="fw-semibold"><?= esc($c['nama_buah']) ?></td>
                                <td>Rp <?= number_format($c['harga'], 0, ',', '.') ?></td>
                                <td><?= esc($c['qty']) ?> <?= esc($c['satuan']) ?></td>
                                <td class="fw-bold">Rp <?= number_format($c['harga'] * $c['qty'], 0, ',', '.') ?></td>
                                <td>
                                    <form method="post" action="/cart/remove/<?= $c['id'] ?>"><?= csrf_field() ?><button class="btn btn-sm btn-outline-danger">Hapus</button></form>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <div class="col-md-5">
        <div class="card p-4">
            <h5 class="fw-bold text-success mb-3">Checkout Pesanan</h5>
            <div class="d-flex justify-content-between mb-3 fs-5">
                <span>Total Bayar:</span>
                <strong class="text-success">Rp <?= number_format($total, 0, ',', '.') ?></strong>
            </div>
            <form method="post" action="/checkout">
                <?= csrf_field() ?>
                <div class="mb-3"><label class="form-label">Nama Penerima</label><input type="text" name="nama_penerima" class="form-control" value="<?= esc(session()->get('user_name')) ?>" required></div>
                <div class="mb-3"><label class="form-label">Alamat Pengiriman</label><textarea name="alamat" class="form-control" rows="3" placeholder="Jl. Raya ITS No. 1, Surabaya" required></textarea></div>
                <button class="btn btn-success w-100 fw-semibold" <?= empty($cart) ? 'disabled' : '' ?>>Buat Pesanan Sekarang</button>
            </form>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
