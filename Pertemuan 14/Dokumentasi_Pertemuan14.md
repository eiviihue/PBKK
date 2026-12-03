# Dokumentasi Pertemuan 14

## TIKETIN — Landing Page Tiket Konser & Pertunjukan K-Pop (CodeIgniter 4)

Project ini mengimplementasikan tahap awal aplikasi **TIKETIN – Online Ticket Booking & Management System** di folder [`TIKETIN/`](TIKETIN/) sesuai dokumen **PRD TIKETIN CodeIgniter 4** serta desain referensi landing page & alur customer TIKETIN, dengan fokus **konser dan pertunjukan K-Pop** (*Hearts2Hearts*, *LE SSERAFIM*, *aespa*, *IVE*, *BLACKPINK*, *ITZY*, *TWICE*, dan *SEVENTEEN*) sampai halaman **Landing Page**.

Aplikasi dibangun menggunakan **CodeIgniter 4**, **Bootstrap 5**, dan **SQLite3** (disertai referensi [`database.sql`](TIKETIN/database.sql)), menampilkan visual gradient indigo-ungu khas TIKETIN, hero showcase kartu konser dan mockup e-ticket QR Code, filter kategori pill, serta foto konser asli dari Wikimedia Commons yang disimpan di `public/uploads/posters/`.

---

### 1. Fondasi Database & Struktur MVC yang Dibangun

1. **Migration & Database (`2026-12-01-000001_CreateTiketinTables.php`)**: Membuat tabel `roles`, `users`, `event_categories`, `events`, dan `ticket_categories` lengkap dengan relasi Foreign Key.
2. **Seeder Konser & Pertunjukan K-Pop (`TiketinSeeder.php`)**: Mengisi 4 role PRD, 3 akun awal, 4 kategori konser & pertunjukan K-Pop (*Konser Tur*, *Fanmeeting*, *Festival K-Pop*, *Showcase & Live*), 8 event K-Pop (*Hearts2Hearts*, *LE SSERAFIM*, *aespa*, *IVE*, *BLACKPINK*, *ITZY*, *TWICE*, *SEVENTEEN*), serta 24 kategori tiket (`CAT`, `Festival Standing`, `VIP Soundcheck`, dll.) beserta kuota dan harga.
3. **Controller & View (`HomeController.php`, `landing.php`)**: Menyajikan landing page responsif dengan filter kategori pill, pencarian nama konser/venue, kartu event 4 kolom, modal preview kategori tiket, dan alur 6 langkah pembelian e-ticket.

---

### 2. Landing Page — Navbar, Hero Showcase & Event Populer

Tampilan utama landing page TIKETIN menampilkan navbar, hero banner bertema konser K-Pop lengkap dengan kolase visual konser (*Hearts2Hearts*, *LE SSERAFIM*, *aespa*) dan mockup E-Ticket QR Code, 3 keunggulan layanan, serta bagian atas **Event Populer**.

![Landing Page Hero dan Event Populer TIKETIN](image.png)

---

### 3. Grid Kartu Konser K-Pop & Alur Pemesanan (1–6)

Bagian katalog landing page menampilkan 8 jadwal konser dan fanmeeting K-Pop dalam grid 4 kolom beserta badge kategori, tanggal, venue, harga mulai, tombol **Beli Tiket**, serta bagian **Cara Beli Tiket** 6 langkah sesuai infografik alur customer.

![Grid Konser K-Pop TIKETIN](image-1.png)

---

### 4. Filter Kategori Konser K-Pop

Pengguna dapat menyaring konser berdasarkan kategori melalui pill filter (*Semua Event*, *Konser Tur*, *Fanmeeting*, *Festival K-Pop*, *Showcase & Live*) atau drawer pencarian berdasarkan nama grup maupun venue.

![Filter Kategori Konser Tur K-Pop](image-2.png)

---

### 5. Preview Kategori Tiket & Kuota Acara

Menekan tombol **Beli Tiket** pada salah satu kartu konser (misalnya *Hearts2Hearts: HEARTS 2 HOUSE Fanmeeting in Jakarta*) membuka modal pratinjau berisi deskripsi acara, jadwal, venue, serta daftar kategori tiket dan sisa kuota yang tersedia.

![Modal Preview Tiket Hearts2Hearts](image-3.png)
