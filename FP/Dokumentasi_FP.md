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
4. **Booking, Atomic Stock Locking, Pembayaran & Persetujuan Admin (`BookingController`, `AdminController`)**:
   - Pemilihan kategori tiket (`CAT`, `Festival`, `VIP`) dengan validasi `Available = Quota - Reserved - Sold` dalam `DB::transaction` + `lockForUpdate()`.
   - Setelah customer mengonfirmasi pembayaran (`QRIS`, `Virtual Account`, `E-Wallet`, `Transfer Bank`), status pesanan menjadi **`Waiting Approval`** (stok tetap terkunci aman). Admin memverifikasi dan menekan **Setujui** untuk memindahkan stok ke `sold_qty` dan menerbitkan E-Ticket, atau **Tolak** untuk melepas stok kembali.
5. **E-Ticket Identification Card + ISO-18004 QR Code & Vector PDF (`ETicketController`, `QrCodeSvg`, `SimplePdfDocument`)**:
   - QR Code dibangun memakai standar **ISO-18004** (`chillerlan/php-qrcode`) sehingga dapat dipindai kamera sungguhan di layar maupun cetakan PDF.
   - Output **Download PDF** berupa kartu **Team CONCERTA Identification Card** berdesain vektor lengkap (header lavender-ink, shadow neo-brutalist, QR Code vektor tajam, detail konser & pemegang tiket, *tear-off gate entry stub*, serta panduan masuk venue).
6. **Live Camera QR Gate Check-In (`ValidationController`, `html5-qrcode`)**:
   - Petugas gerbang (`/officer/checkin`) dapat meminta izin kamera browser (`Buka Kamera & Scan QR`), memilih kamera belakang/depan, atau memindai dari file gambar QR. Token yang terbaca otomatis memvalidasi status `Paid` & `Valid`, menandai `Used`, mencatat `check_ins`, dan menolak duplikat.
7. **Admin Dashboard, Laporan Keuangan Lengkap & Multi-Page PDF/CSV (`AdminController`, `ReportController`)**:
   - Dashboard dilengkapi **Antrean Persetujuan Pemesanan**, **Ringkasan Keuangan** (Pendapatan Verified, Subtotal Tiket + Biaya Admin, Menunggu Approval, Breakdown per Metode Pembayaran), 6 KPI, 2 grafik **Chart.js**, progress bar okupansi, dan *audit activity logs*.
   - Halaman `/admin/reports` menyajikan filter per konser/status, 4 tabel keuangan & operasional lengkap (Metode Pembayaran, Penjualan per Konser, **Financial Ledger Riwayat Pemesanan & Pembayaran Lengkap**, dan Kehadiran Check-In) beserta ekspor **PDF multi-halaman berdesain tabel** dan **CSV/Excel 17 kolom**.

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

### 5. Booking Receipt, Payment Gateway & Status Menunggu Persetujuan Admin

Setelah pemesanan dibuat, kuota tiket langsung direservasi (`reserved_qty`) selama 15 menit. Saat customer mengonfirmasi pembayaran, status pesanan berubah menjadi **`WAITING APPROVAL`** hingga Admin menyetujui pesanan untuk menerbitkan E-Ticket.

![Halaman Booking Receipt dan Status Waiting Approval](image-3.png)

---

### 6. E-Ticket Identification Card + ISO-18004 QR Code & Vector PDF

Setelah disetujui Admin (`Paid`), E-Ticket otomatis diterbitkan di `/customer/tickets` bergaya **Team CONCERTA Identification Card** dengan QR Code ISO-18004 yang dapat dipindai kamera, badge status (`VALID` / `USED`), tautan invoice, dan tombol **Download PDF** berdesain kartu + *gate entry stub*.

![E-Ticket Identification Card dan QR Code](image-4.png)

---

### 7. Validasi QR Check-In Venue (Live Camera Scanner — Ticket Officer)

Halaman `/officer/checkin` menyediakan pemindai **Kamera QR langsung (`html5-qrcode`)** dengan permintaan izin kamera browser, pemilih kamera depan/belakang, fallback scan dari file gambar, serta input manual. Tiket sah langsung dicatat pada riwayat check-in dan ditandai `Used` agar tidak dapat dipindai ulang.

![Validasi QR Check-In Venue dengan Live Camera Scanner](image-5.png)

---

### 8. Admin Dashboard (Approval Queue, Ringkasan Keuangan & Dual Chart.js)

Halaman `/admin/dashboard` hanya dapat diakses setelah login akun `admin` atau `organizer`. Menampilkan 6 KPI ringkasan, **Antrean Persetujuan Pemesanan Tiket** (tombol **Setujui** / **Tolak**), **Ringkasan Laporan Keuangan** (subtotal, biaya admin, breakdown per metode bayar), 2 grafik **Chart.js**, progress bar okupansi, transaksi terbaru, riwayat check-in, dan *audit activity logs*.

![Admin Dashboard CONCERTA](image-6.png)

---

### 9. Laporan Keuangan, Penjualan & Kehadiran Lengkap (Export PDF & CSV)

Halaman `/admin/reports` menyajikan filter per konser & status, 4 kartu ringkasan keuangan, rekap pendapatan per metode pembayaran, rekap per konser, **Financial Ledger riwayat pemesanan & pembayaran lengkap**, dan rekap kehadiran check-in — seluruhnya dapat diunduh sebagai **Laporan Keuangan PDF multi-halaman** atau **CSV/Excel 17 kolom**.

![Laporan Keuangan dan Penjualan CONCERTA](image-7.png)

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
