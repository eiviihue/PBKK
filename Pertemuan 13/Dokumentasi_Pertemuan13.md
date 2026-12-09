# Dokumentasi Pertemuan 13

## Inventory Management System (PHP Laravel 13)

Project ini mengimplementasikan **Inventory Management System (IMS)** berbasis **PHP Laravel 13** di folder [`inventory-management-system/`](inventory-management-system/) yang mencakup seluruh modul utama pada studi kasus CodeAstro Laravel IMS: manajemen kategori, produk, supplier, customer, barang masuk (*Purchase Products*), barang keluar (*Outgoing Products*), manajemen pengguna sistem, pencarian, serta ekspor invoice ke format PDF.

---

### 1. Fitur & Modul Aplikasi

1. **Instalasi Laravel & Autentikasi (`AuthController`)**: Instalasi Laravel 13 via Composer, autentikasi sesi admin/staff, dan proteksi route middleware `auth`.
2. **Admin Panel Dashboard (`DashboardController`)**: Ringkasan metrik System Users, Categories, Products (beserta total stok unit), Customers & Suppliers, Inbound Purchases, Outgoing Sales, serta tabel transaksi terbaru.
3. **Category & Product Management (`CategoryController`, `ProductController`)**: CRUD kategori dan produk lengkap dengan upload gambar ke `public/uploads/products/` serta fitur pencarian.
4. **Supplier & Customer Management (`SupplierController`, `CustomerController`)**: Pengelolaan direktori vendor/supplier dan data pelanggan beserta pencarian.
5. **Purchase Products / Inbound (`PurchaseController`)**: Pencatatan transaksi pembelian barang dari supplier yang otomatis menambah stok produk (`Product::increment`) dalam `DB::transaction`.
6. **Manage Outgoing Products / Outbound (`SaleController`)**: Pencatatan barang keluar kepada customer dengan validasi ketersediaan stok dan pengurangan stok otomatis (`Product::decrement`) dalam `DB::transaction`.
7. **Export Invoice (HTML & PDF) (`SimplePdfInvoice`)**: Pembuatan halaman cetak invoice serta download file `.pdf` langsung untuk setiap transaksi pembelian maupun barang keluar.
8. **System User Management (`UserController`)**: Manajemen akun pengguna admin dan staff.

---

### 2. Halaman Login Administrator

Pengguna melakukan autentikasi di `/login` sebelum mengakses modul inventaris.

![Login Laravel IMS](image.png)

---

### 3. Dashboard Overview

Halaman `/dashboard` menampilkan ringkasan jumlah pengguna, kategori, produk, total stok, customer, supplier, transaksi inbound/outbound, serta daftar pembelian dan barang keluar terbaru.

![Dashboard Laravel IMS](image-1.png)

---

### 4. Product Management

Halaman `/products` menampilkan daftar produk beserta gambar, kategori, harga, jumlah stok, form tambah produk dengan upload gambar, dan pencarian produk.

![Manajemen Produk Laravel IMS](image-2.png)

---

### 5. Purchase Products (Inbound Inventory)

Halaman `/purchases` mencatat barang masuk dari supplier yang otomatis menambah stok di tabel `products`, disertai tombol lihat invoice dan **Export PDF**.

![Purchase Products Inbound](image-3.png)

---

### 6. Manage Outgoing Products (Outbound Inventory)

Halaman `/sales` mencatat barang keluar ke customer dengan validasi stok dan otomatis mengurangi jumlah stok produk di database.

![Outgoing Products Outbound](image-4.png)

---

### 7. Tampilan Invoice & Export PDF

Setiap transaksi pembelian dan barang keluar memiliki halaman invoice (`/sales/{id}/invoice`) dan endpoint ekspor PDF (`/sales/{id}/pdf`).

![Invoice Outgoing Product](image-5.png)

---

### 8. System User Management

Halaman `/users` digunakan administrator untuk menambah atau menghapus akun pengguna sistem (`admin` dan `staff`).

![System User Management](image-6.png)
