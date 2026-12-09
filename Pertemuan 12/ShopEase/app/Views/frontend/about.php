<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<div class="card p-4">
    <h3 class="fw-bold text-primary mb-3">Tentang ShopEase</h3>
    <p>ShopEase adalah aplikasi toko online berbasis web menggunakan CodeIgniter 4 dan MySQL/SQLite untuk mengelola katalog produk, kategori, pelanggan, keranjang belanja, pesanan, pembayaran, dan pengiriman.</p>
    <ul>
        <li>Arsitektur MVC (Model-View-Controller) terstruktur.</li>
        <li>Validasi input server-side dan escaping output menggunakan <code>esc()</code>.</li>
        <li>Upload gambar produk dan manajemen stok terpusat.</li>
    </ul>
</div>
<?= $this->endSection() ?>
