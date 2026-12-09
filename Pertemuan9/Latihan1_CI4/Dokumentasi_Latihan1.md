# Dokumentasi Pertemuan 9 — Latihan 1

## Aplikasi Manajemen Inventaris Barang (CodeIgniter 4 + Bootstrap SBAdmin)

Project ini merupakan implementasi lengkap seluruh **7 materi pada Latihan 1** menggunakan **CodeIgniter 4**, **Bootstrap 5 (Template SBAdmin)**, **SQLite3** (disertai skrip MySQL [`database.sql`](database.sql)), serta **Authentication & Role-Based Access Control**.

---

### 1. Pemetaan Materi Latihan 1 pada Aplikasi

1. **Instalasi dan Konfigurasi CI**: Konfigurasi environment pada `.env`, `$indexPage = ''` di `app/Config/App.php`, serta konfigurasi database pada `app/Config/Database.php`.
2. **Fungsi Router dan Controller**: Pemetaan route GET/POST dan grouping route di `app/Config/Routes.php` menuju `AuthController`, `DashboardController`, dan `BarangController`.
3. **Menggunakan Bootstrap untuk View Aplikasi pada CI**: Penerapan Bootstrap 5 pada halaman login, registrasi, form input, tabel, dan flash alert.
4. **Menggunakan Template Bootstrap SBAdmin**: Layout induk [`app/Views/layouts/sbadmin.php`](app/Views/layouts/sbadmin.php) dengan sidebar gradasi biru khas SBAdmin, topbar status user & role, kartu metrik, serta footer.
5. **Mengenal Model dan CRUD**: Implementasi `BarangModel` dan `UserModel` serta operasi Create, Read, Update, Delete, dan pencarian data barang.
6. **Penanganan File Upload**: Upload foto barang (`jpg/jpeg/png/webp`, maksimal 2 MB) ke `public/uploads/barang/` lengkap dengan validasi server-side dan penghapusan file lama saat update/delete.
7. **Mengatur Akses User**: Implementasi login/register/logout dengan `password_hash()` dan `password_verify()`, session management, serta [`app/Filters/AuthFilter.php`](app/Filters/AuthFilter.php) yang membatasi fitur CRUD hanya untuk role `admin` (sedangkan role `user` hanya dapat melihat data).

---

### 2. Halaman Login & Registrasi (Bootstrap 5)

Pengguna wajib melakukan autentikasi pada halaman `/login` sebelum mengakses dashboard maupun data barang. Tersedia dua akun demonstrasi dengan hak akses berbeda (`admin@pbkk.test` untuk Admin dan `user@pbkk.test` untuk User read-only) serta halaman `/register`.

![Halaman Login SBAdmin CI4](image.png)

---

### 3. Dashboard Utama (Template SBAdmin)

Setelah login berhasil, pengguna diarahkan ke `/dashboard` yang menampilkan 4 kartu statistik (Total Jenis Barang, Total Stok Gudang, Estimasi Nilai Aset, Pengguna Terdaftar) serta ringkasan daftar barang terbaru lengkap dengan thumbnail foto produk.

![Dashboard SBAdmin CI4](image-1.png)

---

### 4. Daftar Barang & Pencarian (Model & Read)

Halaman `/barang` menampilkan seluruh data barang dari `BarangModel` beserta foto, kode barang, nama, deskripsi, kategori, harga, status stok, serta form pencarian berdasarkan kode, nama, atau kategori.

![Daftar Data Barang](image-2.png)

---

### 5. Tambah Barang & Penanganan File Upload

Pengguna dengan role `admin` dapat membuka `/barang/create` untuk mengisi form dan mengunggah file foto barang. File divalidasi ukuran serta tipe MIME-nya di `BarangController::store()` lalu disimpan ke `public/uploads/barang/`.

![Form Tambah Barang dan Upload File](image-3.png)

Setelah disimpan, data baru (`BRG-005` — *Webcam Logitech C920*) langsung muncul pada tabel Data Barang beserta preview gambar hasil upload.

![Hasil Tambah Barang dan Upload](image-4.png)

---

### 6. Pengaturan Akses User (`AuthFilter` & Role Protection)

Saat login menggunakan akun role `user` (`user@pbkk.test`), tombol tambah/edit/hapus tidak ditampilkan, dan percobaan akses langsung ke URL `/barang/create` otomatis ditolak oleh `AuthFilter` (`filter => 'auth:admin'`) dan diarahkan kembali ke `/dashboard` dengan pesan peringatan.

![Proteksi Akses Role User](image-5.png)
