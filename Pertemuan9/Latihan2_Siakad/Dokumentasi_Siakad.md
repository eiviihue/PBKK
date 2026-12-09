# Dokumentasi Pertemuan 9 — Latihan 2 (1)

## Sistem Informasi Akademik Sederhana (SIAKAD CI4)

Aplikasi **SIAKAD Sederhana** merupakan implementasi **Latihan 2 bagian 1** menggunakan **CodeIgniter 4**, **Bootstrap 5**, dan **SQLite3** (disertai skrip referensi [`database.sql`](database.sql)). Aplikasi mendukung manajemen data mahasiswa, dosen, mata kuliah, pengisian Kartu Rencana Studi (KRS), serta input nilai dan perhitungan IPK otomatis pada Kartu Hasil Studi (KHS) dengan pembatasan akses berbasis role (`admin`, `dosen`, dan `mahasiswa`).

---

### 1. Halaman Login Akademik & Role Pengguna

Pengguna melakukan login pada halaman `/login` menggunakan akun sesuai perannya:
- **Admin Akademik** (`admin@siakad.test` / `admin123`): mengelola CRUD Mahasiswa, Dosen, Mata Kuliah, KRS, dan Nilai.
- **Dosen** (`dosen@siakad.test` / `dosen123`): melihat data akademik serta mengisi/mengubah nilai mahasiswa pada KRS & KHS.
- **Mahasiswa** (`mhs@siakad.test` / `mhs123`): melihat data akademik, mengambil KRS, dan memantau KHS/IPK.

![Halaman Login SIAKAD](image.png)

---

### 2. Dashboard SIAKAD

Halaman `/dashboard` menyajikan ringkasan metrik akademik (Mahasiswa Aktif, Dosen Pengampu, Mata Kuliah, Total KRS Tercatat) serta tabel aktivitas KRS dan penilaian terbaru hasil JOIN tabel `krs`, `mahasiswa`, dan `matakuliah`.

![Dashboard SIAKAD](image-1.png)

---

### 3. Manajemen Data Mahasiswa

Halaman `/mahasiswa` menampilkan daftar mahasiswa lengkap beserta fitur pencarian berdasarkan NIM, Nama, atau Program Studi, tombol tambah mahasiswa baru (khusus Admin), serta tautan langsung ke KHS masing-masing mahasiswa.

![Halaman Data Mahasiswa](image-2.png)

---

### 4. Manajemen Mata Kuliah & Dosen Pengampu

Halaman `/matakuliah` mengelola daftar mata kuliah beserta jumlah SKS, semester, dan relasi Foreign Key ke tabel `dosen` sebagai pengampu mata kuliah.

![Halaman Data Mata Kuliah](image-3.png)

---

### 5. Pengisian KRS, Input Nilai, dan Perhitungan IPK (KHS)

Halaman `/krs` menyediakan form pengambilan mata kuliah ke dalam KRS, filter mahasiswa, form input nilai huruf (`A`, `AB`, `B`, `BC`, `C`, `D`, `E`) untuk Admin/Dosen yang otomatis mengonversi ke bobot angka, serta perhitungan **Total SKS** dan **IPK** secara otomatis.

![Halaman KRS dan KHS Mahasiswa](image-4.png)
