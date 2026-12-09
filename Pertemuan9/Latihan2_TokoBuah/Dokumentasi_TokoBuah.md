# Dokumentasi Pertemuan 9 — Latihan 2 (2)

## FreshFruit — Toko Buah Online (CodeIgniter 4)

Aplikasi **FreshFruit (Toko Buah Online)** merupakan implementasi **Latihan 2 bagian 2** menggunakan **CodeIgniter 4**, **Bootstrap 5**, dan **SQLite3** (disertai skrip referensi [`database.sql`](database.sql)). Aplikasi menyediakan katalog buah segar dengan pencarian dan filter kategori, halaman detail produk, keranjang belanja berbasis session, proses checkout dengan pengurangan stok otomatis, riwayat pesanan pelanggan, serta panel admin untuk manajemen produk buah (termasuk upload gambar) dan pembaruan status pesanan.

---

### 1. Halaman Utama & Katalog Buah

Halaman utama (`/`) menampilkan daftar buah segar lengkap dengan foto produk, kategori (`Buah Lokal`, `Buah Impor`, `Paket Parcel`), harga per satuan, stok tersedia, serta fitur pencarian nama buah dan filter kategori.

![Katalog Toko Buah Online](image.png)

---

### 2. Halaman Detail Produk Buah

Halaman `/buah/{id}` menampilkan informasi detail produk buah, deskripsi lengkap, ketersediaan stok, serta form input kuantitas pembelian untuk dimasukkan ke keranjang belanja.

![Detail Produk Buah](image-1.png)

---

### 3. Keranjang Belanja & Form Checkout

Setelah pelanggan login (`customer@tokobuah.test`), halaman `/cart` menampilkan daftar buah yang dipilih beserta harga, jumlah, subtotal, total pembayaran, dan formulir checkout (nama penerima dan alamat pengiriman).

![Keranjang Belanja dan Checkout](image-2.png)

---

### 4. Riwayat Pesanan Pelanggan

Setelah checkout berhasil, sistem mencatat data pada tabel `pesanan` dan `pesanan_detail`, mengurangi stok buah pada tabel `buah`, mengosongkan keranjang, lalu mengarahkan pelanggan ke `/orders` untuk melihat kode pesanan unik dan status pesanan.

![Riwayat Pesanan Pelanggan](image-3.png)

---

### 5. Panel Admin — Manajemen Produk Buah & Status Pesanan

Admin (`admin@tokobuah.test`) dapat mengakses `/admin/buah` (dilindungi `AuthFilter` role `admin`) untuk menambah produk buah baru lengkap dengan upload gambar, menghapus produk, serta memperbarui status pesanan pelanggan (`Diproses`, `Dikirim`, `Selesai`).

![Panel Admin Toko Buah](image-4.png)
