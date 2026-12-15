# CONCERTA

**CONCERTA** is a full-stack K-Pop concert, fanmeeting, and live show e-ticketing platform built with **Laravel 13**. Styled with a tactile **Y2K Zine / Collage** aesthetic (crisp dot-grid canvas, bold offset borders, lavender–periwinkle gradients, spinning SVG CD-R disc, and holographic 3D Identification Card e-tickets), it handles the complete concert ticketing lifecycle from event discovery to venue QR gate check-in.

---

## Key Features

- **Event Discovery & Live Catalog**
  - Search concerts by artist, title, or venue and filter via folder-tab categories (*Konser Tur*, *Fanmeeting*, *Festival K-Pop*, *Showcase & Live*).
  - Real-time seat availability per ticket tier (`CAT`, `Festival`, `VIP`).
- **Atomic Booking & Stock Locking**
  - Ticket reservations lock inventory (`Available = Quota - Reserved - Sold`) inside database transactions (`DB::transaction` + `lockForUpdate`) with a 15-minute payment window.
  - Supports multiple payment methods (`QRIS`, `Virtual Account`, `E-Wallet`, `Transfer Bank`), booking cancellation with automatic stock release, `payment_logs`, and a `/webhooks/payment` endpoint.
- **Identification Card E-Tickets + QR Code & PDF**
  - Paid orders automatically generate unique ticket codes and QR tokens rendered as **Team CONCERTA Identification Cards** with crisp inline QR SVGs and downloadable PDF passes.
- **Anti-Duplicate QR Gate Check-In**
  - Dedicated scanner portal (`/officer/checkin`) for ticket officers, organizers, and admins that atomically marks valid tickets `Used`, records check-in timestamps, and blocks duplicate scans.
- **Role-Based Access Control (4 Roles)**
  - `admin`, `organizer`, `officer`, and `customer` with automatic post-login routing and hidden admin access (no public admin links or credential hints).
- **Admin Dashboard & Reporting**
  - KPI overview, dual **Chart.js** analytics (stacked sold vs. remaining quota bar chart and category distribution doughnut chart), concert occupancy bars, booking/check-in/audit logs, event & tier management, user management, and **PDF / CSV** report exports.
- **Interactive Motion System**
  - Tactile button/card press states, scroll-reveal stagger, layered hero mouse parallax, click-to-boost spinning CD-R disc, 3D holographic tilt on Identification Cards, and animated QR scan laser.

---

## Tech Stack

- **Backend**: PHP 8.4+, Laravel 13, Eloquent ORM
- **Database**: PostgreSQL 18 (production on Railway) or SQLite (local development)
- **Frontend**: Blade, Bootstrap 5, Bootstrap Icons, Chart.js 4, Space Grotesk / Plus Jakarta Sans / Space Mono
- **Utilities**: Built-in pure-PHP SVG QR generator (`App\Support\QrCodeSvg`) and PDF generator (`App\Support\SimplePdfDocument`)
- **Deployment**: Docker (`Dockerfile`), `railway.json`, `scripts/railway-start.sh`

---

## Local Setup

```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate --seed
php artisan serve
```

Open `http://127.0.0.1:8000` in your browser.

### Default Seeded Accounts

| Role | Email | Password |
|---|---|---|
| Super Admin | `admin@concerta.id` | `admin123` |
| Event Organizer | `organizer@concerta.id` | `organizer123` |
| Ticket Officer | `officer@concerta.id` | `officer123` |
| Customer | `customer@concerta.id` | `customer123` |

---

## Project Structure

```text
app/
├── Http/
│   ├── Controllers/
│   │   ├── AdminController.php        # Dashboard, events, ticket tiers, bookings, users
│   │   ├── AuthController.php         # Login, registration, role-based redirects
│   │   ├── BookingController.php      # Atomic reservation, payment, webhook, cancel
│   │   ├── ETicketController.php      # E-Ticket ID cards & PDF download
│   │   ├── HomeController.php         # Landing page, search, event detail
│   │   ├── ReportController.php       # Sales & attendance reports (PDF & CSV)
│   │   └── ValidationController.php   # QR gate check-in validation
│   └── Middleware/RoleMiddleware.php
├── Models/                            # 12 Eloquent models across 13 tables
└── Support/
    ├── QrCodeSvg.php                  # Inline QR Code SVG renderer
    └── SimplePdfDocument.php          # Lightweight PDF 1.4 generator
database/
├── migrations/2026_12_15_000001_create_concerta_tables.php
└── seeders/ConcertaSeeder.php
public/uploads/posters/                # K-Pop concert & fanmeeting posters
resources/views/                       # Y2K Zine Blade templates
scripts/railway-start.sh               # Production boot, migrate, seed, serve
```

---

## Deploying to Railway

This repository includes ready-to-use Railway deployment files (`Dockerfile`, `railway.json`, `scripts/railway-start.sh`, `.env.railway.example`):

1. Create a new project on [Railway](https://railway.com) and deploy from this GitHub repository.
2. Add a managed **PostgreSQL** service (`postgres` template) so data persists across deploys and tables can be inspected/edited directly from Railway's Database Data tab.
3. Configure environment variables using `.env.railway.example` as a template (`APP_KEY`, `APP_URL`, `DB_CONNECTION=pgsql`, and `${{Postgres.*}}` reference variables).
4. Generate a public domain under **Settings -> Networking -> Generate Domain** and update `APP_URL`.

On container boot, `scripts/railway-start.sh` automatically runs migrations, seeds initial data if the `events` table is empty, caches routes/views, and serves on `$PORT` with healthcheck at `/up`.
