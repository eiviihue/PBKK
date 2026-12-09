# Dokumentasi Pertemuan 9

## Pengenalan CodeIgniter 4, Bootstrap SBAdmin, CRUD, Upload File, Role Access, & Studi Kasus

Pertemuan 9 membahas penerapan framework **CodeIgniter 4 (CI4)** dengan pola arsitektur **Model–View–Controller (MVC)** melalui dua rangkaian praktikum (**Latihan 1** dan **Latihan 2**) yang terbagi menjadi **3 aplikasi web**:

| Latihan | Aplikasi | Folder | Fokus Utama |
|---|---|---|---|
| **Latihan 1** | Manajemen Inventaris Barang (SBAdmin CI4) | [`Latihan1_CI4/`](Latihan1_CI4/) | Instalasi CI4, Routing & Controller, Bootstrap & Template SBAdmin, Model CRUD, File Upload, dan Pengaturan Akses User (`AuthFilter`) |
| **Latihan 2 (1)** | Sistem Informasi Akademik Sederhana (SIAKAD) | [`Latihan2_Siakad/`](Latihan2_Siakad/) | Relasi data Mahasiswa–Dosen–Mata Kuliah, KRS, input nilai, dan perhitungan IPK otomatis pada KHS |
| **Latihan 2 (2)** | FreshFruit — Toko Buah Online | [`Latihan2_TokoBuah/`](Latihan2_TokoBuah/) | Katalog buah, pencarian & filter kategori, keranjang belanja session, checkout, riwayat pesanan, dan panel admin |

Laporan detail masing-masing aplikasi juga tersedia di subfolder proyek masing-masing:
- [Laporan Detail Latihan 1](Latihan1_CI4/Dokumentasi_Latihan1.md)
- [Laporan Detail Latihan 2 (1) — SIAKAD Sederhana](Latihan2_Siakad/Dokumentasi_Siakad.md)
- [Laporan Detail Latihan 2 (2) — Toko Buah Online](Latihan2_TokoBuah/Dokumentasi_TokoBuah.md)

---

### 1. Latihan 1 — Aplikasi Manajemen Inventaris Barang (`Latihan1_CI4`)

Latihan 1 menerapkan seluruh 7 kompetensi dasar CodeIgniter 4 dalam satu aplikasi inventaris barang:
1. **Instalasi & Konfigurasi CI4**: Pengaturan `.env`, `$indexPage = ''` pada `app/Config/App.php`, serta konfigurasi database di `app/Config/Database.php`.
2. **Router & Controller**: Pemetaan URL `GET`/`POST` di `app/Config/Routes.php` menuju `AuthController`, `DashboardController`, dan `BarangController`.
3. **Bootstrap & Template SBAdmin**: Layout utama [`app/Views/layouts/sbadmin.php`](Latihan1_CI4/app/Views/layouts/sbadmin.php) dengan sidebar gradasi biru, topbar status user, dan kartu ringkasan statistik.
4. **Model & CRUD + File Upload**: `BarangModel` mengelola operasi tambah, tampil, cari, edit, dan hapus data barang beserta upload gambar ke `public/uploads/barang/` (validasi tipe MIME dan ukuran maksimal 2 MB).
5. **Pengaturan Akses User**: Autentikasi login/register dengan `password_hash()` dan `AuthFilter` (`auth:admin`) sehingga role `admin` memiliki akses CRUD penuh sementara role `user` hanya dapat melihat data (*read-only*).

![Dashboard SBAdmin Latihan 1](Latihan1_CI4/image-1.png)
![Manajemen Data Barang dan Upload Gambar](Latihan1_CI4/image-4.png)
![Proteksi Akses Role User dengan AuthFilter](Latihan1_CI4/image-5.png)

---

### 2. Latihan 2 (1) — Sistem Informasi Akademik Sederhana (`Latihan2_Siakad`)

Aplikasi **SIAKAD Sederhana** menerapkan CodeIgniter 4 untuk mengelola proses akademik perguruan tinggi secara terstruktur dengan tiga role pengguna (`admin`, `dosen`, dan `mahasiswa`):
- **Manajemen Master Data**: CRUD data **Mahasiswa**, **Dosen**, dan **Mata Kuliah** yang berelasi dengan dosen pengampu (`dosen_id`).
- **KRS & Penilaian KHS**: Mahasiswa maupun admin dapat menambahkan mata kuliah ke KRS, sementara `admin` dan `dosen` dapat menginput nilai huruf (`A`–`E`) yang otomatis dikonversi menjadi nilai angka serta menghitung **Total SKS** dan **IPK** pada halaman KHS.

![Dashboard SIAKAD Sederhana](Latihan2_Siakad/image-1.png)
![Halaman KRS, Input Nilai, dan IPK KHS](Latihan2_Siakad/image-4.png)

---

### 3. Latihan 2 (2) — FreshFruit Toko Buah Online (`Latihan2_TokoBuah`)

Aplikasi **FreshFruit (Toko Buah Online)** mengimplementasikan alur e-commerce sederhana berbasis CodeIgniter 4:
- **Sisi Pelanggan (Storefront)**: Katalog buah dengan pencarian & filter kategori (*Buah Lokal*, *Buah Impor*, *Paket Parcel*), halaman detail produk (`/buah/{id}`), keranjang belanja berbasis session (`/cart`), checkout yang mencatat `pesanan` + `pesanan_detail` sekaligus mengurangi stok otomatis, serta riwayat pesanan (`/orders`).
- **Sisi Admin**: Halaman `/admin/buah` (dilindungi `AuthFilter` role `admin`) untuk menambah produk buah beserta upload foto, menghapus produk, serta memperbarui status pesanan (`Diproses`, `Dikirim`, `Selesai`).

![Katalog FreshFruit Toko Buah Online](Latihan2_TokoBuah/image.png)
![Keranjang Belanja dan Checkout Toko Buah](Latihan2_TokoBuah/image-2.png)
![Panel Admin Toko Buah Online](Latihan2_TokoBuah/image-4.png)
