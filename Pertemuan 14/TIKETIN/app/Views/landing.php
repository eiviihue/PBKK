<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= esc($title) ?></title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        :root {
            --tk-navy: #1E1B4B;
            --tk-indigo: #3730A3;
            --tk-purple: #6D28D9;
            --tk-violet: #7C3AED;
            --tk-gold: #FACC15;
            --tk-bg: #F8FAFC;
        }
        body {
            background-color: #FFFFFF;
            font-family: 'Plus Jakarta Sans', system-ui, -apple-system, sans-serif;
            color: #0F172A;
        }
        /* Navbar */
        .navbar-tiketin {
            background: #FFFFFF;
            border-bottom: 1px solid #F1F5F9;
        }
        .brand-logo {
            font-weight: 800;
            font-size: 1.45rem;
            color: var(--tk-navy);
            letter-spacing: -0.03em;
        }
        .brand-icon {
            width: 34px;
            height: 26px;
            background: linear-gradient(135deg, var(--tk-violet), var(--tk-indigo));
            color: #fff;
            border-radius: 7px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            transform: rotate(-8deg);
        }
        .nav-center-link {
            color: #334155;
            font-weight: 600;
            font-size: 0.95rem;
            padding: 0.5rem 0.2rem;
            border-bottom: 2px solid transparent;
            text-decoration: none;
        }
        .nav-center-link:hover, .nav-center-link.active {
            color: var(--tk-purple);
            border-bottom-color: var(--tk-purple);
        }
        .btn-purple {
            background: linear-gradient(90deg, var(--tk-violet), var(--tk-purple));
            color: #FFFFFF;
            border: none;
            font-weight: 700;
            border-radius: 10px;
        }
        .btn-purple:hover {
            background: linear-gradient(90deg, var(--tk-purple), var(--tk-indigo));
            color: #FFFFFF;
        }
        .btn-outline-purple {
            background: #FFFFFF;
            color: var(--tk-navy);
            border: 1.5px solid #CBD5E1;
            font-weight: 700;
            border-radius: 10px;
        }
        .btn-outline-purple:hover {
            border-color: var(--tk-purple);
            color: var(--tk-purple);
        }

        /* Hero Section matching Reference */
        .hero-wrap {
            position: relative;
            background: radial-gradient(circle at 78% 35%, rgba(168, 85, 247, 0.55) 0%, transparent 45%),
                        linear-gradient(120deg, #171547 0%, #2E2B8F 45%, #5B21B6 100%);
            color: #FFFFFF;
            overflow: hidden;
            padding: 3.2rem 0 4.8rem 0;
        }
        .hero-dots {
            position: absolute;
            right: 28px;
            top: 28px;
            width: 110px;
            height: 75px;
            background-image: radial-gradient(rgba(255,255,255,0.28) 2px, transparent 2px);
            background-size: 16px 16px;
        }
        .hero-wave {
            position: absolute;
            left: 0;
            right: 0;
            bottom: -1px;
            width: 100%;
            height: 54px;
            pointer-events: none;
        }
        .hero-pill {
            display: inline-block;
            background: rgba(139, 92, 246, 0.35);
            border: 1px solid rgba(255, 255, 255, 0.2);
            color: #F3E8FF;
            font-size: 0.85rem;
            font-weight: 600;
            padding: 0.42rem 1rem;
            border-radius: 999px;
        }
        .hero-title {
            font-size: clamp(2rem, 3.6vw, 3.15rem);
            font-weight: 800;
            line-height: 1.14;
            letter-spacing: -0.02em;
        }
        .hero-highlight {
            color: var(--tk-gold);
        }
        .hero-feature-icon {
            width: 42px;
            height: 42px;
            border-radius: 50%;
            background: rgba(255,255,255,0.12);
            border: 1px solid rgba(255,255,255,0.22);
            display: inline-flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }

        /* Hero Right Visual Collage (Layered Concert Cards + Phone QR Mockup) */
        .hero-collage {
            position: relative;
            height: 360px;
        }
        .collage-card {
            position: absolute;
            border-radius: 18px;
            overflow: hidden;
            box-shadow: 0 20px 40px rgba(15, 12, 41, 0.45);
            border: 2px solid rgba(255,255,255,0.28);
            background: #1E1B4B;
        }
        .collage-left {
            width: 170px;
            height: 230px;
            left: 10px;
            top: 62px;
            transform: rotate(-7deg);
            z-index: 1;
        }
        .collage-right {
            width: 185px;
            height: 250px;
            right: 12px;
            top: 38px;
            transform: rotate(7deg);
            z-index: 2;
        }
        .collage-phone {
            position: relative;
            width: 196px;
            height: 330px;
            margin: 10px auto 0;
            background: #0F172A;
            border-radius: 26px;
            padding: 9px;
            box-shadow: 0 25px 50px rgba(10, 8, 35, 0.65);
            border: 2px solid rgba(255,255,255,0.35);
            z-index: 3;
        }
        .phone-screen {
            background: #FFFFFF;
            border-radius: 18px;
            height: 100%;
            overflow: hidden;
            color: #0F172A;
            display: flex;
            flex-direction: column;
        }
        .phone-top {
            background: linear-gradient(135deg, var(--tk-violet), var(--tk-indigo));
            color: #FFFFFF;
            padding: 12px 10px 10px;
            text-align: center;
        }

        /* Filter Pills */
        .cat-pill {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 0.45rem 0.95rem;
            border-radius: 999px;
            font-size: 0.84rem;
            font-weight: 600;
            border: 1px solid #E2E8F0;
            background: #FFFFFF;
            color: #334155;
            text-decoration: none;
            transition: all 0.15s ease;
        }
        .cat-pill:hover {
            border-color: var(--tk-purple);
            color: var(--tk-purple);
        }
        .cat-pill.active {
            background: linear-gradient(90deg, var(--tk-violet), var(--tk-purple));
            color: #FFFFFF;
            border-color: transparent;
            box-shadow: 0 4px 12px rgba(109, 40, 217, 0.25);
        }

        /* Event Cards matching Reference */
        .event-card {
            background: #FFFFFF;
            border: 1px solid #E2E8F0;
            border-radius: 16px;
            overflow: hidden;
            box-shadow: 0 4px 18px rgba(15, 23, 42, 0.05);
            transition: transform 0.18s ease, box-shadow 0.18s ease;
            height: 100%;
            display: flex;
            flex-direction: column;
        }
        .event-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 12px 28px rgba(109, 40, 217, 0.12);
        }
        .event-thumb {
            position: relative;
            height: 195px;
            overflow: hidden;
            background: #1E1B4B;
        }
        .event-thumb img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            object-position: center 20%;
        }
        .event-thumb-overlay {
            position: absolute;
            inset: 0;
            background: linear-gradient(180deg, rgba(15,23,42,0.1) 0%, rgba(15,23,42,0.88) 100%);
            display: flex;
            flex-direction: column;
            justify-content: flex-end;
            padding: 14px;
            color: #FFFFFF;
        }
        .thumb-badge {
            position: absolute;
            top: 10px;
            left: 10px;
            font-size: 0.75rem;
            font-weight: 700;
            padding: 4px 10px;
            border-radius: 999px;
            background: #FFFFFF;
            color: #0F172A;
            box-shadow: 0 2px 8px rgba(0,0,0,0.15);
        }
        .thumb-heart {
            position: absolute;
            top: 10px;
            right: 10px;
            width: 30px;
            height: 30px;
            border-radius: 50%;
            background: rgba(15,23,42,0.45);
            color: #FFFFFF;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border: 1px solid rgba(255,255,255,0.28);
            font-size: 0.85rem;
        }
        .price-purple {
            color: var(--tk-purple);
            font-weight: 800;
            font-size: 1.05rem;
        }

        /* Cara Beli Section matching Alur Customer Infographic */
        .flow-section {
            background: #F8FAFC;
            border-top: 1px solid #E2E8F0;
        }
        .flow-step {
            background: #FFFFFF;
            border: 1px solid #E2E8F0;
            border-radius: 14px;
            padding: 18px 14px;
            height: 100%;
        }
        .flow-num {
            width: 30px;
            height: 30px;
            border-radius: 50%;
            background: var(--tk-purple);
            color: #FFFFFF;
            font-weight: 800;
            font-size: 0.85rem;
            display: inline-flex;
            align-items: center;
            justify-content: center;
        }
    </style>
</head>
<body>

<!-- Navbar -->
<nav class="navbar navbar-expand-lg navbar-tiketin sticky-top py-2">
    <div class="container">
        <a class="navbar-brand brand-logo d-flex align-items-center gap-2" href="/">
            <span class="brand-icon"><i class="bi bi-ticket-perforated-fill"></i></span>
            <span>TIKETIN</span>
        </a>

        <div class="d-none d-lg-flex align-items-center gap-4">
            <a href="/" class="nav-center-link active">Beranda</a>
            <a href="#event-populer" class="nav-center-link">Event</a>
            <a href="#kategori-bar" class="nav-center-link">Kategori <i class="bi bi-chevron-down small"></i></a>
            <a href="#cara-beli" class="nav-center-link">Cara Beli</a>
            <a href="#bantuan" class="nav-center-link">Bantuan</a>
        </div>

        <div class="d-flex align-items-center gap-2">
            <button type="button" class="btn btn-link text-dark p-2" data-bs-toggle="collapse" data-bs-target="#searchDrawer" title="Cari Konser">
                <i class="bi bi-search fs-5"></i>
            </button>
            <button type="button" class="btn btn-outline-purple btn-sm px-3 py-2" data-bs-toggle="modal" data-bs-target="#modalAuthInfo">Masuk</button>
            <button type="button" class="btn btn-purple btn-sm px-3 py-2" data-bs-toggle="modal" data-bs-target="#modalAuthInfo">Daftar</button>
        </div>
    </div>
</nav>

<!-- Collapsible Search Bar -->
<div class="collapse <?= $isFiltered ? 'show' : '' ?> bg-light border-bottom" id="searchDrawer">
    <div class="container py-3">
        <form method="get" action="/" class="row g-2 align-items-center">
            <div class="col-md-6">
                <input type="text" name="q" class="form-control" value="<?= esc($q) ?>" placeholder="Cari konser K-Pop (contoh: Hearts2Hearts, LE SSERAFIM, aespa, Jakarta)...">
            </div>
            <div class="col-md-4">
                <select name="category" class="form-select">
                    <option value="0">Semua Kategori K-Pop</option>
                    <?php foreach ($categories as $c): ?>
                        <option value="<?= $c['id'] ?>" <?= $catId === (int) $c['id'] ? 'selected' : '' ?>><?= esc($c['category_name']) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-2 d-flex gap-2">
                <button type="submit" class="btn btn-purple w-100">Cari</button>
                <?php if ($isFiltered): ?>
                    <a href="/" class="btn btn-outline-secondary">Reset</a>
                <?php endif; ?>
            </div>
        </form>
    </div>
</div>

<!-- Hero Section -->
<section class="hero-wrap">
    <div class="hero-dots"></div>
    <div class="container position-relative">
        <div class="row align-items-center g-4">
            <div class="col-lg-7">
                <span class="hero-pill mb-3">Platform Tiket Konser K-Pop Terpercaya</span>
                <h1 class="hero-title mb-3">
                    Temukan, Pesan, dan<br>
                    Nikmati Berbagai <span class="hero-highlight">Konser<br>K-Pop</span> Favoritmu
                </h1>
                <p class="opacity-75 mb-4" style="max-width: 560px; font-size: 1.03rem;">
                    World tour, fanmeeting, festival K-Pop, showcase, dan pertunjukan panggung idol favoritmu — lebih mudah, aman, dan 100% online di <strong>TIKETIN</strong>.
                </p>

                <div class="d-flex flex-wrap gap-3 mb-4 pb-2">
                    <a href="#event-populer" class="btn btn-purple px-4 py-2 d-inline-flex align-items-center gap-2 shadow">
                        <i class="bi bi-ticket-perforated"></i>
                        <span>Cari Event Sekarang &rarr;</span>
                    </a>
                    <a href="#cara-beli" class="btn btn-light px-4 py-2 fw-bold text-dark d-inline-flex align-items-center gap-2 rounded-3">
                        <i class="bi bi-play-circle"></i>
                        <span>Cara Beli Tiket</span>
                    </a>
                </div>

                <!-- 3 Feature Highlights -->
                <div class="row g-3 pt-2">
                    <div class="col-sm-4 d-flex align-items-start gap-2">
                        <span class="hero-feature-icon"><i class="bi bi-lightning-charge-fill text-warning"></i></span>
                        <div>
                            <div class="fw-bold small">Cepat &amp; Mudah</div>
                            <div style="font-size:0.74rem" class="opacity-75">Pemesanan online hanya beberapa klik</div>
                        </div>
                    </div>
                    <div class="col-sm-4 d-flex align-items-start gap-2">
                        <span class="hero-feature-icon"><i class="bi bi-shield-check text-info"></i></span>
                        <div>
                            <div class="fw-bold small">Aman &amp; Terpercaya</div>
                            <div style="font-size:0.74rem" class="opacity-75">Transaksi terenkripsi dan tiket resmi</div>
                        </div>
                    </div>
                    <div class="col-sm-4 d-flex align-items-start gap-2">
                        <span class="hero-feature-icon"><i class="bi bi-qr-code-scan text-white"></i></span>
                        <div>
                            <div class="fw-bold small">E-Tiket (QR Code)</div>
                            <div style="font-size:0.74rem" class="opacity-75">Tiket digital, praktis, dan ramah lingkungan</div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Right Hero Collage: Real K-Pop Photos + E-Ticket Phone Mockup -->
            <div class="col-lg-5 d-none d-lg-block">
                <div class="hero-collage">
                    <div class="collage-card collage-left">
                        <img src="/uploads/posters/h2h.jpg" class="w-100 h-100 object-fit-cover" style="object-position: center 20%" alt="Hearts2Hearts">
                        <div class="position-absolute bottom-0 start-0 end-0 p-2 text-white" style="background:linear-gradient(transparent,rgba(15,23,42,.9))">
                            <div class="fw-bold" style="font-size:.78rem">Hearts2Hearts</div>
                            <div style="font-size:.66rem" class="opacity-75">HEARTS 2 HOUSE</div>
                        </div>
                    </div>

                    <div class="collage-phone">
                        <div class="phone-screen">
                            <div class="phone-top">
                                <div class="fw-bold small"><i class="bi bi-ticket-perforated-fill me-1"></i>TIKETIN</div>
                                <div style="font-size:.65rem" class="opacity-75">OFFICIAL E-TICKET</div>
                            </div>
                            <div class="p-2 text-center flex-grow-1 d-flex flex-column justify-content-between">
                                <img src="/uploads/posters/lesserafim.jpg" class="w-100 rounded-2 object-fit-cover" height="72" style="object-position:center 20%" alt="LE SSERAFIM">
                                <div class="fw-bold mt-1" style="font-size:.76rem; color:#1E1B4B">LE SSERAFIM TOUR</div>
                                <div class="text-secondary" style="font-size:.64rem">Indonesia Arena &bull; VIP</div>
                                <div class="my-1 p-2 bg-light rounded-2 border">
                                    <i class="bi bi-qr-code fs-1 text-dark"></i>
                                </div>
                                <span class="badge rounded-pill" style="background:#DCFCE7; color:#166534; font-size:.65rem">VALID &bull; READY CHECK-IN</span>
                            </div>
                        </div>
                    </div>

                    <div class="collage-card collage-right">
                        <img src="/uploads/posters/aespa.jpg" class="w-100 h-100 object-fit-cover" alt="aespa Concert">
                        <div class="position-absolute bottom-0 start-0 end-0 p-2 text-white" style="background:linear-gradient(transparent,rgba(15,23,42,.92))">
                            <div class="fw-bold" style="font-size:.82rem">aespa LIVE 2026</div>
                            <div style="font-size:.68rem" class="text-warning fw-semibold">SYNK PARALLEL LINE</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Curved Bottom Wave -->
    <svg class="hero-wave" viewBox="0 0 1440 60" preserveAspectRatio="none">
        <path fill="#FFFFFF" d="M0,25 C360,68 1080,-10 1440,35 L1440,60 L0,60 Z"></path>
    </svg>
</section>

<!-- Event Populer & Kategori Pills -->
<section id="event-populer" class="container py-4">
    <div id="kategori-bar" class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
        <h3 class="fw-bold mb-0" style="color: #0F172A">
            <?= $isFiltered ? 'Hasil Pencarian Konser K-Pop' : 'Event Populer' ?>
        </h3>

        <div class="d-flex flex-wrap gap-2">
            <a href="/#event-populer" class="cat-pill <?= $catId === 0 ? 'active' : '' ?>">Semua Event</a>
            <?php
            $pillIcons = ['bi-music-note-beamed', 'bi-people-fill', 'bi-stars', 'bi-mic-fill'];
            foreach ($categories as $idx => $cat):
                $icon = $pillIcons[$idx % count($pillIcons)];
            ?>
                <a href="/?category=<?= $cat['id'] ?>#event-populer" class="cat-pill <?= $catId === (int) $cat['id'] ? 'active' : '' ?>">
                    <i class="bi <?= $icon ?>"></i>
                    <span><?= esc($cat['category_name']) ?></span>
                </a>
            <?php endforeach; ?>
        </div>

        <a href="#jadwal-lengkap" class="text-decoration-none fw-bold small" style="color: var(--tk-purple)">
            Lihat Semua Event &rarr;
        </a>
    </div>

    <?php if (empty($allEvents)): ?>
        <div class="text-center p-5 border rounded-4 bg-light">
            <i class="bi bi-search fs-1 text-secondary"></i>
            <h5 class="fw-bold mt-2">Konser K-Pop tidak ditemukan</h5>
            <p class="text-secondary small">Coba kata kunci lain seperti Hearts2Hearts, LE SSERAFIM, aespa, IVE, atau TWICE.</p>
            <a href="/" class="btn btn-purple btn-sm px-4">Tampilkan Semua</a>
        </div>
    <?php else: ?>
        <!-- Row 1: 4 Popular Cards -->
        <div class="row g-4 mb-5">
            <?php foreach ($popularEvents as $idx => $ev): ?>
            <div class="col-lg-3 col-md-6">
                <div class="event-card">
                    <div class="event-thumb">
                        <img src="/uploads/posters/<?= esc($ev['poster']) ?>" alt="<?= esc($ev['event_name']) ?>">
                        <span class="thumb-badge">
                            <?php if ($idx === 0): ?>
                                <i class="bi bi-fire text-danger me-1"></i>Populer
                            <?php elseif ($idx === 1): ?>
                                <i class="bi bi-bag-check-fill text-success me-1"></i>Baru
                            <?php else: ?>
                                <i class="bi bi-star-fill text-warning me-1"></i><?= esc($ev['category_name']) ?>
                            <?php endif; ?>
                        </span>
                        <span class="thumb-heart"><i class="bi bi-heart"></i></span>
                        <div class="event-thumb-overlay">
                            <h6 class="fw-bold mb-0 lh-sm"><?= esc($ev['event_name']) ?></h6>
                        </div>
                    </div>
                    <div class="p-3 d-flex flex-column flex-grow-1">
                        <div class="small text-secondary mb-1">
                            <i class="bi bi-calendar3 me-1"></i><?= date('D, d M Y', strtotime($ev['event_date'])) ?>
                        </div>
                        <div class="small text-secondary mb-3">
                            <i class="bi bi-geo-alt me-1"></i><?= esc($ev['venue']) ?>
                        </div>
                        <div class="mt-auto d-flex justify-content-between align-items-end">
                            <div>
                                <div class="text-secondary" style="font-size:0.72rem">Mulai dari</div>
                                <div class="price-purple">Rp <?= number_format((int) $ev['min_price'], 0, ',', '.') ?></div>
                            </div>
                            <button type="button" class="btn btn-purple btn-sm px-3 py-2"
                                    data-bs-toggle="modal" data-bs-target="#modalEvent<?= $ev['id'] ?>">
                                Beli Tiket
                            </button>
                        </div>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>

        <?php if (! empty($moreEvents)): ?>
        <!-- Row 2: More K-Pop Concerts -->
        <div id="jadwal-lengkap" class="d-flex justify-content-between align-items-center mb-3">
            <h4 class="fw-bold mb-0">Konser &amp; Pertunjukan K-Pop Lainnya</h4>
            <span class="small text-secondary"><?= count($moreEvents) ?> jadwal mendatang</span>
        </div>
        <div class="row g-4 mb-4">
            <?php foreach ($moreEvents as $ev): ?>
            <div class="col-lg-3 col-md-6">
                <div class="event-card">
                    <div class="event-thumb">
                        <img src="/uploads/posters/<?= esc($ev['poster']) ?>" alt="<?= esc($ev['event_name']) ?>">
                        <span class="thumb-badge">
                            <i class="bi bi-music-note-beamed text-primary me-1"></i><?= esc($ev['category_name']) ?>
                        </span>
                        <span class="thumb-heart"><i class="bi bi-heart"></i></span>
                        <div class="event-thumb-overlay">
                            <h6 class="fw-bold mb-0 lh-sm"><?= esc($ev['event_name']) ?></h6>
                        </div>
                    </div>
                    <div class="p-3 d-flex flex-column flex-grow-1">
                        <div class="small text-secondary mb-1">
                            <i class="bi bi-calendar3 me-1"></i><?= date('D, d M Y', strtotime($ev['event_date'])) ?>
                        </div>
                        <div class="small text-secondary mb-3">
                            <i class="bi bi-geo-alt me-1"></i><?= esc($ev['venue']) ?>
                        </div>
                        <div class="mt-auto d-flex justify-content-between align-items-end">
                            <div>
                                <div class="text-secondary" style="font-size:0.72rem">Mulai dari</div>
                                <div class="price-purple">Rp <?= number_format((int) $ev['min_price'], 0, ',', '.') ?></div>
                            </div>
                            <button type="button" class="btn btn-purple btn-sm px-3 py-2"
                                    data-bs-toggle="modal" data-bs-target="#modalEvent<?= $ev['id'] ?>">
                                Beli Tiket
                            </button>
                        </div>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
        <?php endif; ?>
    <?php endif; ?>
</section>

<!-- Cara Beli Tiket (6 Langkah Sesuai Infografik Alur Customer TIKETIN) -->
<section id="cara-beli" class="flow-section py-5 mt-3">
    <div class="container">
        <div class="text-center mb-4">
            <span class="badge rounded-pill px-3 py-2 mb-2" style="background:#EDE9FE; color:var(--tk-purple)">Alur Pemesanan Customer (1–6)</span>
            <h4 class="fw-bold mb-1">Cara Beli Tiket Konser di TIKETIN</h4>
            <p class="text-secondary small mb-0">Proses pemesanan tiket online hingga menerima E-Ticket (QR Code)</p>
        </div>

        <div class="row g-3">
            <?php
            $steps = [
                ['1', 'Mencari Event', 'Jelajahi dan cari konser K-Pop atau fanmeeting yang diinginkan.'],
                ['2', 'Memilih Tiket', 'Pilih kategori tiket (CAT, Festival, VIP) dan jumlah pembelian.'],
                ['3', 'Checkout', 'Isi data pemesan dan konfirmasi rincian pesanan tiket.'],
                ['4', 'Pembayaran', 'Bayar via Virtual Account, QRIS, E-Wallet, atau Transfer Bank.'],
                ['5', 'Verifikasi', 'Sistem memvalidasi notifikasi pembayaran secara otomatis.'],
                ['6', 'Menerima E-Ticket', 'E-Ticket dengan QR Code unik siap digunakan saat check-in venue.'],
            ];
            foreach ($steps as $st):
            ?>
            <div class="col-md-4 col-lg-2">
                <div class="flow-step text-center">
                    <div class="flow-num mb-2"><?= $st[0] ?></div>
                    <h6 class="fw-bold small mb-1"><?= $st[1] ?></h6>
                    <p class="text-secondary mb-0" style="font-size:0.76rem"><?= $st[2] ?></p>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- Footer -->
<footer id="bantuan" class="bg-white border-top py-4">
    <div class="container d-flex flex-wrap justify-content-between align-items-center small text-secondary gap-2">
        <div class="d-flex align-items-center gap-2">
            <span class="brand-icon" style="width:26px;height:20px;font-size:.75rem"><i class="bi bi-ticket-perforated-fill"></i></span>
            <strong style="color: var(--tk-navy)">TIKETIN</strong>
            <span>&bull; Platform Tiket Konser &amp; Pertunjukan K-Pop</span>
        </div>
        <div>Pertemuan 14 &bull; CodeIgniter 4 &bull; Landing Page</div>
    </div>
</footer>

<!-- Modal Preview Kategori Tiket -->
<?php foreach ($allEvents as $ev): ?>
<div class="modal fade" id="modalEvent<?= $ev['id'] ?>" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 rounded-4 shadow-lg overflow-hidden">
            <div class="position-relative" style="height:170px">
                <img src="/uploads/posters/<?= esc($ev['poster']) ?>" class="w-100 h-100 object-fit-cover" style="object-position:center 20%" alt="<?= esc($ev['event_name']) ?>">
                <button type="button" class="btn-close btn-close-white position-absolute top-0 end-0 m-3 bg-dark bg-opacity-50 p-2 rounded-circle" data-bs-dismiss="modal"></button>
                <div class="position-absolute bottom-0 start-0 end-0 p-3 text-white" style="background:linear-gradient(transparent,rgba(15,23,42,.9))">
                    <span class="badge bg-warning text-dark mb-1"><?= esc($ev['category_name']) ?></span>
                    <h5 class="fw-bold mb-0"><?= esc($ev['event_name']) ?></h5>
                </div>
            </div>
            <div class="modal-body p-4">
                <p class="small text-secondary mb-3"><?= esc($ev['description']) ?></p>
                <div class="small p-2 rounded-3 bg-light mb-3">
                    <div><i class="bi bi-calendar3 me-1 text-primary"></i><strong>Jadwal:</strong> <?= date('D, d M Y', strtotime($ev['event_date'])) ?> &bull; <?= esc($ev['start_time']) ?>–<?= esc($ev['end_time']) ?> WIB</div>
                    <div><i class="bi bi-geo-alt me-1 text-danger"></i><strong>Venue:</strong> <?= esc($ev['venue']) ?> (<?= esc($ev['address']) ?>)</div>
                </div>
                <h6 class="fw-bold mb-2">Pilihan Kategori Tiket</h6>
                <div class="list-group">
                    <?php foreach ($ev['tiers'] as $tier): ?>
                    <div class="list-group-item d-flex justify-content-between align-items-center">
                        <div>
                            <div class="fw-semibold"><?= esc($tier['ticket_name']) ?></div>
                            <small class="text-secondary">Sisa <?= esc($tier['available']) ?> dari <?= esc($tier['quota']) ?> tiket</small>
                        </div>
                        <span class="price-purple">Rp <?= number_format((int) $tier['price'], 0, ',', '.') ?></span>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>
            <div class="modal-footer border-0 pt-0 px-4 pb-4">
                <button type="button" class="btn btn-outline-secondary btn-sm" data-bs-dismiss="modal">Tutup</button>
                <button type="button" class="btn btn-purple btn-sm px-3" data-bs-dismiss="modal">Siap Dipesan (Tahap Lanjutan)</button>
            </div>
        </div>
    </div>
</div>
<?php endforeach; ?>

<!-- Modal Info Auth (Tahap Landing Page) -->
<div class="modal fade" id="modalAuthInfo" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-sm">
        <div class="modal-content border-0 rounded-4 p-3 text-center">
            <div class="modal-body">
                <i class="bi bi-ticket-perforated-fill fs-1" style="color: var(--tk-purple)"></i>
                <h6 class="fw-bold mt-2">TIKETIN — Tahap Landing Page</h6>
                <p class="small text-secondary mb-3">Progress Pertemuan 14 difokuskan pada fondasi database &amp; tampilan Landing Page Konser K-Pop.</p>
                <button type="button" class="btn btn-purple btn-sm w-100" data-bs-dismiss="modal">Mengerti</button>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
