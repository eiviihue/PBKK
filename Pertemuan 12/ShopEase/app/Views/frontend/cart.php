<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<div class="row g-4">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header bg-white py-3 fw-bold">Keranjang Belanja</div>
            <div class="card-body p-0">
                <table class="table align-middle mb-0">
                    <thead class="table-light"><tr><th>Produk</th><th>Harga</th><th>Qty</th><th>Subtotal</th><th></th></tr></thead>
                    <tbody>
                        <?php if (empty($items)): ?>
                            <tr><td colspan="5" class="text-center py-4 text-secondary">Keranjang belanja masih kosong.</td></tr>
                        <?php else: ?>
                            <?php foreach ($items as $it): ?>
                            <tr>
                                <td>
                                    <div class="d-flex align-items-center gap-2">
                                        <img src="/uploads/products/<?= esc($it['image']) ?>" width="48" height="36" class="rounded border object-fit-cover">
                                        <span class="fw-semibold"><?= esc($it['name']) ?></span>
                                    </div>
                                </td>
                                <td>Rp <?= number_format((float) $it['price'], 0, ',', '.') ?></td>
                                <td>
                                    <form method="post" action="/cart/update/<?= $it['id'] ?>" class="d-flex gap-1" style="width:120px">
                                        <?= csrf_field() ?>
                                        <input type="number" name="quantity" value="<?= esc($it['quantity']) ?>" min="1" max="<?= esc($it['stock']) ?>" class="form-control form-control-sm">
                                        <button class="btn btn-sm btn-se-outline">Ok</button>
                                    </form>
                                </td>
                                <td class="fw-bold text-accent">Rp <?= number_format((float) $it['price'] * (int) $it['quantity'], 0, ',', '.') ?></td>
                                <td>
                                    <form method="post" action="/cart/remove/<?= $it['id'] ?>">
                                        <?= csrf_field() ?>
                                        <button class="btn btn-sm btn-se-outline text-danger">Hapus</button>
                                    </form>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card p-4">
            <h5 class="fw-bold mb-3">Ringkasan Belanja</h5>
            <div class="d-flex justify-content-between mb-3">
                <span class="text-secondary">Total Produk</span>
                <strong class="text-accent fs-5">Rp <?= number_format($total, 0, ',', '.') ?></strong>
            </div>
            <a href="/checkout" class="btn btn-se-primary w-100 py-2 fw-semibold <?= empty($items) ? 'disabled' : '' ?>">Lanjut ke Checkout</a>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
