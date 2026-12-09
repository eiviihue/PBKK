# Dokumentasi Pertemuan 11

## ShopEase — Authentication System (CodeIgniter 4)

Project pada Pertemuan 11 melanjutkan pengembangan aplikasi **ShopEase** di [`ShopEase/`](ShopEase/) dengan mengimplementasikan **Authentication System** dan **Role-Based Access Control (RBAC)** sesuai modul *Hands-On Lab Authentication System CodeIgniter 4*. Desain antarmuka menggunakan gaya minimalis dengan kombinasi 4 warna (`#F8FAFC`, `#FFFFFF`, `#111827`, `#2563EB`).

---

### 1. Komponen yang Diimplementasikan

1. **`UserModel` (`app/Models/UserModel.php`)**: Mengelola tabel `users` (`id_user`, `name`, `email`, `password`, `role`, `phone`, `address`, `created_at`, `updated_at`).
2. **`AuthController` (`app/Controllers/AuthController.php`)**:
   - `register()` & `store()`: Validasi input registrasi publik, `password_hash(..., PASSWORD_DEFAULT)`, dan penetapan role default `customer`.
   - `login()` & `authenticate()`: Verifikasi kredensial via `password_verify()`, regenerasi session ID (`session()->regenerate()`), penyimpanan data session, dan redirect otomatis sesuai role (`admin`, `operator`, `customer`).
   - `logout()`: Menghancurkan session dan mengarahkan ke `/login`.
3. **`AuthFilter` (`app/Filters/AuthFilter.php`)**: Terdaftar dengan alias `'auth'` di `app/Config/Filters.php` untuk melindungi halaman berdasarkan status login dan role pengguna.
4. **`DashboardController` (`app/Controllers/DashboardController.php`)**: Menyediakan halaman dashboard terpisah untuk `admin`, `operator`, dan `customer`.

---

### 2. Halaman Registrasi Customer

Halaman `/register` memungkinkan pengguna baru membuat akun dengan validasi input lengkap (nama, email unik, password minimal 6 karakter, dan konfirmasi password). Seluruh akun publik otomatis diberi role `customer`.

![Halaman Registrasi ShopEase](image.png)

---

### 3. Halaman Login ShopEase

Halaman `/login` memverifikasi email dan password menggunakan `password_verify()` serta menampilkan daftar akun demo untuk masing-masing role (`admin`, `operator`, `customer`).

![Halaman Login ShopEase](image-1.png)

---

### 4. Dashboard Customer

Setelah login sebagai `customer@shopease.test`, sistem mengarahkan pengguna ke `/customer/dashboard` yang menampilkan informasi akun dan rekomendasi produk ShopEase beserta gambar produk.

![Dashboard Customer ShopEase](image-2.png)

---

### 5. Pengujian Proteksi Akses (`AuthFilter`)

Ketika pengguna dengan role `customer` mencoba mengakses halaman `/admin/dashboard` secara langsung melalui URL, `AuthFilter` menolak akses dan mengarahkan kembali ke `/customer/dashboard` dengan pesan peringatan.

![Proteksi AuthFilter Role Customer](image-3.png)

---

### 6. Dashboard Administrator

Setelah login sebagai `admin@shopease.test`, sistem mengarahkan pengguna ke `/admin/dashboard` yang menampilkan ringkasan total pengguna, kategori, dan produk serta tautan menuju manajemen kategori dan produk.

![Dashboard Admin ShopEase](image-4.png)
