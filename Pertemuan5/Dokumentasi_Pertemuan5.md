# Dokumentasi Pertemuan 5

## Student Management System (WPF + MVVM + SQL Server)

Project ini merupakan aplikasi desktop **Student Management System** yang dibangun menggunakan **Windows Presentation Foundation (WPF)** pada **.NET 10** dengan pola arsitektur **Model-View-ViewModel (MVVM)** dan akses database **SQL Server LocalDB** (`StudentDB`) menggunakan **ADO.NET** (`Microsoft.Data.SqlClient`). Aplikasi memungkinkan pengguna melakukan pengelolaan data mahasiswa secara lengkap (Create, Read, Update, Delete), pencarian data berdasarkan NIM, Nama, atau Jurusan, serta pembersihan form dan muat ulang data dari database.

Aplikasi ini memiliki arsitektur dan fitur utama sebagai berikut:

---

### 1. Arsitektur & Struktur Project

Project `StudentManager` dipisahkan ke dalam beberapa layer sesuai pola **MVVM** dan **Repository Pattern**:
- **Models** (`Models/Student.cs`): Merepresentasikan entitas mahasiswa (`Id`, `NIM`, `Nama`, `Jurusan`, `Gender`, `Email`).
- **Data / Repository** (`Data/StudentRepository.cs`): Menangani koneksi `SqlConnection` ke `(localdb)\MSSQLLocalDB` database `StudentDB` serta operasi SQL `GetAll()`, `Insert()`, `Update()`, `Delete()`, dan `Search()`.
- **ViewModels** (`ViewModels/StudentViewModel.cs`, `ViewModels/RelayCommand.cs`): Mengelola `ObservableCollection<Student>`, properti input dengan `INotifyPropertyChanged`, validasi input, konfirmasi hapus, dan binding command (`LoadCommand`, `AddCommand`, `UpdateCommand`, `DeleteCommand`, `SearchCommand`, `ClearCommand`).
- **Views** (`MainWindow.xaml`, `MainWindow.xaml.cs`): Antarmuka WPF dengan header, card form input + pencarian, toolbar tombol aksi, dan `DataGrid` daftar mahasiswa.

---

### 2. Tampilan Utama Aplikasi

Saat pertama kali dijalankan, `StudentViewModel` memanggil `LoadStudents()` untuk mengambil seluruh data mahasiswa dari tabel `Students` di SQL Server LocalDB (`StudentDB`) dan menampilkannya pada `DataGrid` (diurutkan `ORDER BY Id DESC`).

![Tampilan Utama](image.png)

---

### 3. Pemilihan Data pada DataGrid (Auto-Fill Form)

Ketika pengguna memilih salah satu baris pada `DataGrid` (`SelectedItem="{Binding SelectedStudent}"`), properti `InputNIM`, `InputNama`, `InputJurusan`, `InputGender`, dan `InputEmail` secara otomatis terisi sesuai data mahasiswa yang dipilih sehingga siap untuk diperbarui (**Update**) atau dihapus (**Hapus**).

![Pemilihan Data Mahasiswa](image-1.png)

---

### 4. Pencarian Data Mahasiswa (*Search*)

Panel **Pencarian** memungkinkan pengguna mengetikkan kata kunci pada kotak pencarian (`SearchKeyword`) lalu menekan tombol **Cari**. `StudentRepository.Search()` menjalankan query SQL `WHERE NIM LIKE @Keyword OR Nama LIKE @Keyword OR Jurusan LIKE @Keyword` dan memperbarui `ObservableCollection<Student>` pada `DataGrid` secara langsung.

![Pencarian Mahasiswa](image-2.png)

---

### 5. Operasi CRUD, Bersihkan Form, dan Muat Ulang

- **Tambah (`AddCommand`)**: Memvalidasi bahwa `NIM`, `Nama`, `Jurusan`, dan `Gender` tidak kosong, lalu menyimpan data baru ke tabel `Students` melalui `Insert()`, memuat ulang `DataGrid`, dan mereset form.
- **Update (`UpdateCommand`)**: Memeriksa mahasiswa yang dipilih (`SelectedStudent`), memvalidasi input, memperbarui data pada database melalui `Update()`, lalu memuat ulang daftar mahasiswa.
- **Hapus (`DeleteCommand`)**: Menampilkan dialog konfirmasi `MessageBox` (*Yes/No*) sebelum menghapus baris terpilih melalui `Delete()`.
- **Bersihkan (`ClearCommand`) & Muat Ulang (`LoadCommand`)**: Mengosongkan seluruh field input dan kata kunci pencarian serta mengambil ulang seluruh data terbaru dari SQL Server.

![Bersihkan dan Muat Ulang](image-3.png)
