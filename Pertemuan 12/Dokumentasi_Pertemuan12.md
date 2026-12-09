# Dokumentasi Pertemuan 12

## ShopEase — Penyelesaian Aplikasi E-Commerce Lengkap (CodeIgniter 4)

Project pada Pertemuan 12 menyelesaikan seluruh modul aplikasi **ShopEase – Online Store** di [`ShopEase/`](ShopEase/) sesuai dokumen **PRD ShopEase**, **HOL Product Management**, **Tahapan Implementasi Authentication**, dan **HOL ShopEase (Praktikum 7–12)**. Antarmuka dirancang minimalis dengan kombinasi 4 warna (`#F8FAFC`, `#FFFFFF`, `#111827`, `#2563EB`) serta gambar produk untuk setiap item.

---

### 1. Modul Lengkap yang Diselesaikan

1. **Product Management Lengkap (`ProductController`, `CategoryController`)**: CRUD Kategori & Produk, edit produk, pencarian dan filter kategori di halaman admin, serta upload gambar (`products` dan `product_images`).
2. **Frontend Katalog (`ProductController::catalog`, `detail`)**: Pencarian produk, filter kategori, pengurutan (*Terbaru*, *Harga Termurah*, *Harga Termahal*), pagination, dan tombol tambah ke keranjang.
3. **Shopping Cart Terhubung Database (`CartController`, `carts`, `cart_items`)**: Tambah produk, perbarui kuantitas dengan validasi stok, hapus item, serta perhitungan subtotal & total.
4. **Checkout & Transaksi Database (`OrderController`)**: Menggunakan `$db->transBegin()` / `transCommit()` / `transRollback()`, validasi ulang status & stok produk di backend, penghitungan harga di server, penyimpanan snapshot `order_items`, pengurangan stok otomatis, dan pembuatan `order_number` unik.
5. **Payment & Shipment (`OrderController`, `AdminOrderController`)**: Upload bukti pembayaran oleh customer, verifikasi (*Approve/Reject*) oleh Admin/Operator, pengisian kurir & nomor resi pengiriman, serta halaman tracking pesanan.
6. **Dashboard Administrator & Laporan Penjualan (`DashboardController`)**: Ringkasan 6 metrik operasional, grafik penjualan harian menggunakan **Chart.js**, dan tabel transaksi terbaru.

---

### 2. Katalog Produk ShopEase (Search, Filter & Sorting)

Halaman `/catalog` menampilkan seluruh produk lengkap dengan gambar masing-masing produk, filter kategori, pencarian nama, pengurutan harga, dan tombol tambah ke keranjang.

![Katalog Produk ShopEase](image.png)

---

### 3. Shopping Cart Berbasis Database

Halaman `/cart` menampilkan daftar produk yang berada dalam `cart_items` milik customer yang login, fitur ubah jumlah barang, hapus item, dan ringkasan total belanja.

![Shopping Cart ShopEase](image-1.png)

---

### 4. Halaman Checkout Pesanan

Halaman `/checkout` menampilkan formulir alamat pengiriman penerima, pilihan metode pembayaran, serta rincian subtotal, ongkos kirim, dan total akhir yang dihitung ulang di backend saat pemrosesan order.

![Halaman Checkout ShopEase](image-2.png)

---

### 5. Detail Pesanan, Upload Bukti Pembayaran, & Tracking

Setelah pesanan dibuat, halaman `/orders/{id}` menampilkan snapshot item pesanan, status pembayaran (`submitted`), preview bukti transfer yang diunggah, serta informasi kurir dan nomor resi pengiriman.

![Detail Pesanan dan Upload Bukti Pembayaran](image-3.png)

---

### 6. Product Management (Admin & Operator)

Halaman `/admin/products` menyediakan manajemen produk lengkap dengan filter kategori, pencarian, thumbnail foto produk, status stok, serta tombol **Edit** dan **Hapus**.

![Product Management Admin](image-4.png)

---

### 7. Verifikasi Pembayaran & Pengelolaan Pengiriman

Halaman `/admin/orders/{id}` memungkinkan Admin atau Operator memeriksa bukti pembayaran yang diunggah customer, melakukan *Approve/Reject*, serta mengisi nama kurir dan nomor resi pengiriman.

![Manajemen Order dan Verifikasi Pembayaran](image-5.png)

---

### 8. Dashboard Administrator & Grafik Penjualan (Chart.js)

Halaman `/admin/dashboard` menyajikan statistik toko (Produk, Customer, Pesanan, Pending, Verifikasi, Total Penjualan), grafik batang penjualan harian menggunakan **Chart.js**, serta daftar transaksi terbaru.

![Dashboard Admin dan Grafik Penjualan](image-6.png)
