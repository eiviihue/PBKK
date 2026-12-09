# Dokumentasi Pertemuan 10

## ShopEase — Online Store (Progress Tahap 1: Setup, Database, Katalog, & CRUD Kategori/Produk)

Project ini merupakan progress awal aplikasi **ShopEase – Online Store** berdasarkan dokumen **PRD ShopEase** dan **Hands-On Lab ShopEase (Praktikum 1–5)** menggunakan **CodeIgniter 4**, **Bootstrap 5**, dan database relasional **SQLite3 / MySQL (`db_shopease`)** di folder [`ShopEase/`](ShopEase/).

---

### 1. Fitur & Progress yang Dikerjakan pada Pertemuan 10

1. **Setup Project & Konfigurasi CI4**: Konfigurasi `.env`, `App.php` (`$indexPage = ''`), serta `Database.php`.
2. **Perancangan Database Relasional (`db_shopease`)**: Implementasi migrasi seluruh tabel PRD (`users`, `categories`, `products`, `product_images`, `carts`, `cart_items`, `orders`, `order_items`, `payments`, `shipments`) beserta seeder 4 kategori dan 12 produk awal.
3. **Routing, Controller, & View**: Implementasi `HomeController` (halaman `/`, `/about`, `/contact`) dan `ProductController` (`/catalog`, `/product/{id}`).
4. **CRUD Kategori Produk**: Implementasi `CategoryController` (`/admin/categories`) lengkap dengan validasi input, pembentukan slug otomatis, serta proteksi penghapusan kategori yang masih memiliki produk.
5. **CRUD Produk & Upload Gambar**: Implementasi `ProductController` (`/admin/products`) dengan upload foto produk ke `public/uploads/products/`.

---

### 2. Halaman Utama (*Homepage*) ShopEase

Menampilkan hero banner ShopEase, daftar kategori produk, serta produk pilihan yang berstatus `tersedia`.

![Homepage ShopEase](image.png)

---

### 3. Katalog Produk, Pencarian, Filter, & Pagination

Halaman `/catalog` menampilkan seluruh produk aktif lengkap dengan pencarian nama produk, filter berdasarkan kategori, dan pagination CodeIgniter 4.

![Katalog Produk ShopEase](image-1.png)

---

### 4. Halaman Detail Produk

Halaman `/product/{id}` menampilkan gambar produk, badge kategori, harga, deskripsi, dan informasi stok produk.

![Detail Produk ShopEase](image-2.png)

---

### 5. Manajemen Kategori Produk (Admin)

Halaman `/admin/categories` menampilkan daftar kategori beserta slug dan deskripsi, serta aksi tambah, edit, dan hapus kategori.

![Manajemen Kategori ShopEase](image-3.png)

---

### 6. Manajemen Produk & Upload Gambar (Admin)

Halaman `/admin/products` menampilkan tabel daftar produk beserta thumbnail foto hasil upload, kategori relasional, harga, stok, dan status produk.

![Manajemen Produk ShopEase](image-4.png)
