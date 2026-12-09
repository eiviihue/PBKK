# Dokumentasi Pertemuan 6

## Student Registration App (SQL Server Relational + WPF C# ADO.NET)

Project ini menggabungkan dua modul praktikum Pertemuan 6 (**Hands-On Lab 1: Membangun Database Student Registration dengan SQL Server** dan **Hands-On Lab 2: Aplikasi WPF + C# Terhubung SQL Server dengan ADO.NET**) menjadi satu aplikasi utuh di folder [`StudentRegistration`](StudentRegistration/).

Aplikasi mengelola relasi **One-to-Many (1:N)** antara tabel `Programs` dan `Students` pada database `StudentRegistrationDB` di SQL Server LocalDB `(localdb)\MSSQLLocalDB`, serta menyediakan antarmuka WPF untuk menampilkan hasil `INNER JOIN`, statistik jumlah mahasiswa per program studi (`LEFT JOIN` + `GROUP BY`), filter berdasarkan Program Studi, serta operasi CRUD pendaftaran mahasiswa.

---

### 1. Skema Database Relasional (`StudentRegistrationDB.sql`)

Script database lengkap tersedia pada [`StudentRegistration/Database/StudentRegistrationDB.sql`](StudentRegistration/Database/StudentRegistrationDB.sql) dan mencakup:
- **Tabel `Programs`**: `ProgramId` (`PRIMARY KEY IDENTITY`), `ProgramCode` (`UNIQUE`: `TI`, `SI`, `MNJ`, `TE`, `DKV`), `ProgramName`, `IsActive`, `CreatedAt`.
- **Tabel `Students`**: `StudentId` (`PRIMARY KEY IDENTITY`), `NIM` (`UNIQUE`), `Name`, `ProgramId` (`FOREIGN KEY REFERENCES Programs(ProgramId)`), `BirthDate`, `Address`, `PhoneNumber`, `CreatedAt`, `UpdatedAt`.
- **Data Awal & Mini Assignment**: 5 data program studi dan 8 data mahasiswa (5 mahasiswa awal + 3 mahasiswa tambahan pada prodi TI, SI, dan TE).

---

### 2. Arsitektur & Komponen Aplikasi WPF

- **`Models/Program.cs` & `Models/Student.cs`**: Merepresentasikan entitas `Programs` dan `Students` beserta properti hasil JOIN (`ProgramCode`, `ProgramName`) serta `StudentCount`.
- **`Repositories/StudentRepository.cs`**: Menggunakan `Microsoft.Data.SqlClient` (`SqlConnection`, `SqlCommand`, `SqlDataReader`) untuk:
  - `GetAll(int? programIdFilter)` — mengambil data mahasiswa dengan `INNER JOIN Programs`.
  - `GetPrograms()` — mengambil daftar program studi aktif beserta jumlah mahasiswa per prodi (`LEFT JOIN` + `GROUP BY`).
  - `GetTotalCount()` — menghitung total mahasiswa (`SELECT COUNT(*) FROM Students`).
  - `Insert()`, `Update()`, dan `Delete()` — operasi registrasi mahasiswa dengan penanganan error `UNIQUE` constraint pada `NIM`.
- **`MainWindow.xaml` & `MainWindow.xaml.cs`**: Menampilkan badge total mahasiswa, form pendaftaran, filter program studi, ringkasan sebaran prodi, tombol **Refresh**, dan `DataGrid` (lengkap dengan kolom `Alamat` dan `Dibuat` dari Mini Challenge).

---

### 3. Tampilan Utama Aplikasi

Saat dijalankan, aplikasi terhubung ke `StudentRegistrationDB` dan menampilkan seluruh 8 data mahasiswa hasil `INNER JOIN` antara `Students` dan `Programs`, total mahasiswa pada header, serta ringkasan sebaran mahasiswa per program studi (`TI: 3 | SI: 2 | MNJ: 1 | TE: 2 | DKV: 0`).

![Tampilan Utama Student Registration](image.png)

---

### 4. Pemilihan Data pada DataGrid (Auto-Fill Form)

Ketika baris mahasiswa pada `DataGrid` diklik, data mahasiswa (`NIM`, `Nama`, `Program Studi`, `Tanggal Lahir`, `No. Telepon`, dan `Alamat`) otomatis diisikan ke form di bagian atas untuk mempermudah proses **Update** atau **Hapus**.

![Pemilihan Baris DataGrid](image-1.png)

---

### 5. Filter Berdasarkan Program Studi

Pengguna dapat menyaring data mahasiswa pada `DataGrid` berdasarkan Program Studi melalui `ComboBox` filter (misalnya `TI - Teknik Informatika`), yang memicu query berparameter `WHERE s.ProgramId = @ProgramId`.

![Filter Program Studi TI](image-2.png)

---

### 6. Refresh & Reset Tampilan

Tombol **Refresh** memuat ulang daftar program studi, statistik sebaran, total mahasiswa, dan daftar mahasiswa terbaru dari SQL Server, sementara pemilihan filter `ALL - Semua Program Studi` mengembalikan tampilan seluruh data mahasiswa.

![Tampilan Semua Program Studi](image-3.png)
