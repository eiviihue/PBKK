# Dokumentasi Final Project (FP)

## CONCERTA — Aplikasi Pemesanan Tiket Konser & Pertunjukan K-Pop

Project Final Project ini mengimplementasikan aplikasi e-ticketing konser dan pertunjukan K-Pop secara menyeluruh bernama **CONCERTA** menggunakan **PHP Laravel 13** pada folder [`concerta/`](concerta/). Tampilan antarmuka mengusung gaya visual **NewJeans Y2K Zine / Collage** dengan kanvas dot-grid putih, garis tepi hitam tebal `2px` + *hard offset shadow*, gradien *lavender–periwinkle* (`#FFFFFF -> #C4B5FD -> #7C3AED`), stiker CD-R melengkung SVG, filter folder-tab, dan E-Ticket bergaya **Identification Card**.

Katalog aplikasi berfokus pada konser dan fanmeeting K-Pop (*NewJeans*, *Hearts2Hearts*, *LE SSERAFIM*, *aespa*, *IVE*, *BLACKPINK*, *ITZY*, dan *TWICE*) dengan aset poster di `concerta/public/uploads/posters/`.

---

### 1. Fitur & Arsitektur Utama

1. **Authentication & Role-Based Access Control (`AuthController`, `RoleMiddleware`)**:
   - Registrasi customer baru, login/logout aman berbasis session, serta pembatasan akses 4 role (`admin`, `organizer`, `officer`, `customer`).
   - Akses halaman admin disembunyikan dari tampilan publik; akun admin/organizer/officer login langsung melalui form `/login` standar dan diarahkan otomatis ke portal masing-masing.
2. **Skema 13 Tabel Relasional (`2026_12_15_000001_create_concerta_tables.php`)**:
   - `roles`, `users`, `event_categories`, `events` (dengan *soft delete*), `ticket_categories`, `bookings`, `booking_items`, `payments`, `payment_logs`, `e_tickets`, `check_ins`, `activity_logs`, dan `event_officers`.
3. **Landing Page & Event Discovery (`HomeController`)**:
   - Hero collage Y2K dengan piringan CD-R SVG, pencarian nama artis/konser/venue, filter folder-tab kategori (*Konser Tur*, *Fanmeeting*, *Festival K-Pop*, *Showcase & Live*), dan panduan 6 langkah pemesanan.
4. **Booking, Atomic Stock Locking & Payment (`BookingController`)**:
   - Pemilihan kategori tiket (`CAT`, `Festival`, `VIP`) dengan validasi `Available = Quota - Reserved - Sold` dalam `DB::transaction` + `lockForUpdate()`.
   - Perhitungan otomatis `Total = (Harga × Qty) + Biaya Layanan Admin`, nomor booking unik (`CRT-...`), batas pembayaran 15 menit, pembatalan yang mengembalikan kuota, pilihan metode pembayaran (`QRIS`, `Virtual Account`, `E-Wallet`, `Transfer Bank`), pencatatan `payment_logs`, serta endpoint webhook `/webhooks/payment`.
5. **E-Ticket Identification Card + QR Code & Download PDF (`ETicketController`, `QrCodeSvg`, `SimplePdfDocument`)**:
   - Penerbitan otomatis kode tiket unik & `qr_token`, tampilan **Team CONCERTA Identification Card** beserta QR Code SVG tajam, dan unduh file **PDF**.
6. **QR Gate Check-In Validation (`ValidationController`)**:
   - Validasi QR token secara atomik oleh `Ticket Officer`, `Organizer`, atau `Admin`. Tiket berstatus `Paid` & `Valid` langsung berubah menjadi `Used` dan tercatat pada `check_ins`; percobaan scan ulang ditolak otomatis dengan status `DUPLICATE`.
7. **Admin Dashboard & Reporting (`AdminController`, `ReportController`)**:
   - Dashboard analitik lengkap: 6 metrik KPI, 2 grafik **Chart.js** (*Stacked Bar* Penjualan vs Sisa Kuota dan *Doughnut* Distribusi Kategori), progress bar okupansi tiap konser, tabel booking terbaru, riwayat check-in, audit `activity_logs`, manajemen konser/tier tiket/pengguna, serta ekspor laporan **PDF** dan **CSV/Excel**.

---

### 2. Landing Page — Hero Zine Collage (`concerta`)

Menampilkan navigasi publik (`Concerts`, `Sign in`, `Join Club`), masthead `concerta`, kolom pencarian konser, kolase foto *NewJeans* & *Hearts2Hearts*, piringan CD-R SVG, serta pratinjau kartu *Team CONCERTA Identification Card*.

![Landing Page Hero CONCERTA](image.png)

---

### 3. Katalog Konser K-Pop & Filter Folder-Tab

Menampilkan 8 konser dan fanmeeting K-Pop lengkap dengan folder-tab kategori, nomor urut melingkar, tanggal, venue, harga mulai, dan tombol **Pesan**.

![Lineup Konser K-Pop CONCERTA](image-1.png)

---

### 4. Detail Konser & Formulir Pemesanan Tiket

Halaman `/events/{slug}` menampilkan detail jadwal, venue, daftar tier tiket beserta sisa kuota secara *real-time*, perhitungan subtotal + biaya admin otomatis, dan pilihan metode pembayaran.

![Detail Konser dan Form Booking](image-2.png)

---

### 5. Booking Receipt & Payment Gateway

Setelah pemesanan dibuat, kuota tiket langsung direservasi (`reserved_qty`) dengan batas waktu pembayaran 15 menit. Customer dapat mengonfirmasi pembayaran untuk menerbitkan E-Ticket atau membatalkan booking untuk melepas stok kembali.

![Halaman Booking Receipt dan Pembayaran](image-3.png)

---

### 6. E-Ticket Identification Card + QR Code & Download PDF

Setelah pembayaran berstatus `Paid`, E-Ticket otomatis diterbitkan di `/customer/tickets` bergaya **Team CONCERTA Identification Card** dengan QR Code SVG unik, badge status (`VALID` / `USED`), tautan invoice, dan tombol **Download PDF**.

![E-Ticket Identification Card dan QR Code](image-4.png)

---

### 7. Validasi QR Check-In Venue (Ticket Officer)

Halaman `/officer/checkin` memvalidasi `qr_token` / kode tiket saat peserta masuk venue. Tiket yang sah langsung dicatat pada riwayat check-in dan ditandai `Used` agar tidak dapat dipindai ulang.

![Validasi QR Check-In Venue](image-5.png)

---

### 8. Admin Dashboard (KPI, Dual Chart.js & Audit Logs)

Halaman `/admin/dashboard` hanya dapat diakses setelah login akun `admin` atau `organizer`. Menampilkan 6 KPI ringkasan, grafik *Stacked Bar* **Penjualan Tiket vs Sisa Kuota per Konser**, grafik *Doughnut* **Distribusi per Kategori**, progress bar okupansi, transaksi terbaru, riwayat check-in, dan *audit activity logs*.

![Admin Dashboard CONCERTA](image-6.png)

---

### 9. Laporan Penjualan & Kehadiran (Export PDF & CSV)

Halaman `/admin/reports` menampilkan rekap kuota, tiket terjual, sisa kuota, total pendapatan per konser, dan rekap kehadiran check-in lengkap dengan tombol **Download PDF** dan **Export CSV / Excel**.

![Laporan Penjualan dan Kehadiran CONCERTA](image-7.png)

---

### 10. Cara Menjalankan Lokal

```powershell
cd "e:\PBKK\FP\concerta"
composer install
copy .env.example .env
php artisan key:generate
php artisan migrate --seed
php artisan serve
```

Akun bawaan hasil seeding (`ConcertaSeeder`):

| Role | Email | Password |
|---|---|---|
| Super Admin | `admin@concerta.id` | `admin123` |
| Event Organizer | `organizer@concerta.id` | `organizer123` |
| Ticket Officer | `officer@concerta.id` | `officer123` |
| Customer | `customer@concerta.id` | `customer123` |

---

### 11. Deployment Produksi ke Railway (PostgreSQL + Repo GitHub Terpisah)

Aplikasi **CONCERTA** telah dideploy ke **Railway** menggunakan repository GitHub terpisah dan database managed **PostgreSQL 18** persisten (terhubung lewat private network Railway dengan volume permanen dan fitur *Database Data Table Viewer* di dashboard Railway):

| Item | Detail |
|---|---|
| Platform Hosting | Railway (`Dockerfile` + `railway.json`) |
| Live URL | [https://concerta-production.up.railway.app](https://concerta-production.up.railway.app) |
| GitHub Repo Deploy | [https://github.com/aqila165/Concerta](https://github.com/aqila165/Concerta) |
| Database Produksi | Railway Managed **PostgreSQL 18** (`DB_CONNECTION=pgsql`, persistent volume `/var/lib/postgresql/data`) |
| Healthcheck Endpoint | `/up` |
| Konfigurasi Build & Start | [`concerta/Dockerfile`](concerta/Dockerfile), [`concerta/railway.json`](concerta/railway.json), [`concerta/scripts/railway-start.sh`](concerta/scripts/railway-start.sh), [`concerta/.env.railway.example`](concerta/.env.railway.example) |

#### Alur Deployment & Sinkronisasi Database

1. Repository terpisah [`aqila165/Concerta`](https://github.com/aqila165/Concerta) dihubungkan ke service `concerta` pada project Railway (`production`) dengan *auto-deploy* di branch `main`.
2. Service managed **Postgres** (`ghcr.io/railwayapp-templates/postgres-ssl:18`) diprovision di project yang sama dan disambungkan melalui reference variables `${{Postgres.DATABASE_URL}}`, `${{Postgres.PGHOST}}`, `${{Postgres.PGPORT}}`, `${{Postgres.PGDATABASE}}`, `${{Postgres.PGUSER}}`, dan `${{Postgres.PGPASSWORD}}`.
3. `Dockerfile` (`php:8.4-cli-alpine`) memasang ekstensi `pdo_pgsql`, `pdo_mysql`, `pdo_sqlite`, `mbstring`, dan `zip`. Saat container start, [`scripts/railway-start.sh`](concerta/scripts/railway-start.sh) otomatis menjalankan `php artisan migrate --force`, mengisi `ConcertaSeeder` jika tabel `events` masih kosong, melakukan caching konfigurasi/view, dan melayani traffic pada `$PORT`.
4. Seluruh 13 tabel (`users`, `roles`, `events`, `ticket_categories`, `bookings`, `payments`, `e_tickets`, `check_ins`, `activity_logs`, dll.) dapat dilihat dan diedit langsung dari tab **Database -> Data** pada dashboard service **Postgres** di Railway.
