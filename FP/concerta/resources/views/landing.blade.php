@extends('layouts.app')
@section('title', 'concerta — K-Pop Concert & Fanmeeting E-Ticketing')

@section('content')
<!-- Y2K NewJeans Zine Masthead & Hero Collage -->
<section class="nj-card p-4 p-lg-5 mb-5 position-relative overflow-hidden" style="background:#FFFFFF" data-parallax-stage>
    <!-- Decorative Lavender Star (floating + interactive) -->
    <svg width="56" height="56" viewBox="0 0 64 64" class="nj-star-svg nj-star-float position-absolute d-none d-md-block" style="top:18px; right:26px;" title="Sparkle!">
        <defs><linearGradient id="st1" x1="0" y1="0" x2="0" y2="1"><stop offset="15%" stop-color="#FFFFFF"/><stop offset="68%" stop-color="#C4B5FD"/><stop offset="100%" stop-color="#7C3AED"/></linearGradient></defs>
        <polygon points="32,4 40,22 60,24 45,38 49,58 32,48 15,58 19,38 4,24 24,22" fill="url(#st1)" stroke="#111111" stroke-width="3.5" stroke-linejoin="round"/>
    </svg>

    <div class="row align-items-center g-4">
        <div class="col-lg-6">
            <div class="d-flex align-items-center gap-2 mb-2">
                <span class="nj-circle-num">1</span>
                <span class="nj-badge nj-mono">ISSUE NO. 2026 &bull; K-POP LIVE ARCHIVE</span>
            </div>
            <h1 class="nj-wordmark mb-2" style="font-size: clamp(3rem, 6vw, 4.8rem); letter-spacing:-0.06em;">concerta</h1>
            <p class="fs-5 fw-bold mb-2">Pesan tiket konser, fanmeeting, dan festival K-Pop favoritmu dengan E-Ticket ID Card + QR Code resmi.</p>
            <p class="text-secondary small mb-4">
                Mulai dari <strong>NewJeans Bunnies Camp</strong>, <strong>Hearts2Hearts</strong>, <strong>LE SSERAFIM</strong>, hingga <strong>aespa</strong> — kuota real-time, reservasi atomik, dan check-in QR instan.
            </p>

            <!-- Search Bar styled as Y2K Folder Window -->
            <form method="GET" action="{{ route('home') }}" class="nj-card-flat p-2 mb-4" style="background: var(--nj-paper)">
                <div class="row g-2 align-items-center">
                    <div class="col-sm-7">
                        <input type="text" name="q" value="{{ $q }}" class="form-control border-0 bg-transparent fw-semibold shadow-none" placeholder="Cari artis, konser, atau venue...">
                    </div>
                    <div class="col-sm-5 d-flex gap-2">
                        <button type="submit" class="btn nj-btn-ink w-100 btn-sm py-2">Cari Konser</button>
                        @if ($isFiltered)
                            <a href="{{ route('home') }}" class="btn nj-btn-outline btn-sm py-2">Reset</a>
                        @endif
                    </div>
                </div>
            </form>

            <!-- Ruled Strip like bottom of reference poster -->
            <div class="border-top border-2 border-dark pt-2">
                <div class="row g-2 text-center nj-mono" style="font-size:0.76rem">
                    <div class="col-4 border-end border-dark">
                        <div class="fw-bold fs-6"><span data-count="{{ $events->count() }}">{{ $events->count() }}</span> SHOWS</div>
                        <div class="text-secondary">K-POP ACTIVE</div>
                    </div>
                    <div class="col-4 border-end border-dark">
                        <div class="fw-bold fs-6">100% QR</div>
                        <div class="text-secondary">ID CARD PASS</div>
                    </div>
                    <div class="col-4">
                        <div class="fw-bold fs-6">15 MIN</div>
                        <div class="text-secondary">STOCK LOCK</div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Right Y2K Collage Spread: CD Disc + Monochrome/Color Stickers + Identification Card -->
        <div class="col-lg-6">
            <div class="position-relative p-3" style="min-height: 360px">
                <!-- Circled Index 2 + Main Concert Photo Card -->
                <div class="nj-card nj-parallax-layer position-relative overflow-hidden mx-auto" data-depth="-7" data-base-transform="rotate(-1.5deg)" style="max-width: 340px; transform: rotate(-1.5deg); z-index: 2;">
                    <div class="d-flex justify-content-between align-items-center px-3 py-1 border-bottom border-2 border-dark" style="background: var(--nj-grad-soft)">
                        <span class="nj-mono fw-bold" style="font-size:0.72rem">FOLDER://K-POP_TOUR_2026</span>
                        <span class="nj-circle-num" style="width:20px;height:20px;font-size:.68rem">2</span>
                    </div>
                    <img src="/uploads/posters/newjeans.jpg" alt="NewJeans Bunnies Camp" class="w-100 object-fit-cover" height="215" style="object-position:center 15%">
                </div>

                <!-- CD-R Disc Sticker Bottom Left (Crisp SVG with Continuous Spin & Click Boost) -->
                <div id="heroCdDisc" class="nj-cd-wrap nj-parallax-layer position-absolute d-none d-sm-block" data-depth="12" data-base-transform="rotate(-10deg)" title="Klik CD untuk spin boost!" style="bottom: -4px; left: 0; z-index: 3; width: 176px; height: 176px; transform: rotate(-10deg);">
                    <span class="nj-circle-num position-absolute" style="top: 4px; left: 4px; width:24px; height:24px; font-size:.72rem; z-index:2;">3</span>
                    <svg class="nj-cd-rotor" viewBox="0 0 184 184" width="176" height="176" aria-label="CONCERTA CD-R" style="filter: drop-shadow(4px 4px 0 #111111);">
                        <defs>
                            <linearGradient id="cdGrad" x1="0%" y1="0%" x2="100%" y2="100%">
                                <stop offset="0%" stop-color="#FFFFFF"/>
                                <stop offset="28%" stop-color="#EDE9FE"/>
                                <stop offset="52%" stop-color="#FFFFFF"/>
                                <stop offset="76%" stop-color="#C4B5FD"/>
                                <stop offset="100%" stop-color="#F5F3FF"/>
                            </linearGradient>
                            <path id="cdTopArc" d="M 32,92 A 60,60 0 0,1 152,92" fill="none"/>
                            <path id="cdBottomArc" d="M 24,92 A 68,68 0 0,0 160,92" fill="none"/>
                        </defs>
                        <!-- Outer CD disc -->
                        <circle cx="92" cy="92" r="86" fill="url(#cdGrad)" stroke="#111111" stroke-width="3"/>
                        <!-- Subtle iridescent groove rings -->
                        <circle cx="92" cy="92" r="76" fill="none" stroke="#111111" stroke-opacity="0.14" stroke-width="1"/>
                        <circle cx="92" cy="92" r="40" fill="none" stroke="#111111" stroke-opacity="0.22" stroke-width="1.2"/>
                        <!-- Inner clamping hub & center hole -->
                        <circle cx="92" cy="92" r="28" fill="#F5F3FF" stroke="#111111" stroke-width="2"/>
                        <circle cx="92" cy="92" r="16" fill="#FFFFFF" stroke="#111111" stroke-width="2.5"/>
                        <!-- Curved CD-R Typography -->
                        <text font-family="'Space Mono', monospace" font-size="10.5" font-weight="700" fill="#111111" letter-spacing="1.4">
                            <textPath href="#cdTopArc" startOffset="50%" text-anchor="middle">CONCERTA • VOL.01</textPath>
                        </text>
                        <text font-family="'Space Mono', monospace" font-size="9.5" font-weight="700" fill="#111111" letter-spacing="1.2">
                            <textPath href="#cdBottomArc" startOffset="50%" text-anchor="middle">ATTENTION • HYPE • LIVE</textPath>
                        </text>
                    </svg>
                </div>

                <!-- Team CONCERTA Identification Card Bottom Right (3D Holographic Tilt) -->
                <div class="nj-id-card nj-tilt position-absolute d-none d-sm-block" data-tilt-base="rotate(3deg)" style="width: 245px; right: 0; bottom: 8px; z-index: 4; transform: rotate(3deg)">
                    <div class="nj-id-header py-1 px-2 d-flex justify-content-between align-items-center">
                        <span class="fw-bold" style="font-size:0.74rem">Team CONCERTA</span>
                        <span class="nj-mono" style="font-size:0.62rem">ID CARD #001</span>
                    </div>
                    <div class="p-2 d-flex gap-2 align-items-center">
                        <img src="/uploads/posters/h2h.jpg" width="64" height="64" class="rounded border border-2 border-dark object-fit-cover" style="object-position:center 20%" alt="Pass">
                        <div style="font-size:0.68rem" class="lh-sm">
                            <div class="fw-bold">BUNNIES PASS</div>
                            <div class="nj-mono text-secondary">CRT-2026-NJ01</div>
                            <span class="nj-badge mt-1" style="font-size:0.6rem">VERIFIED QR</span>
                        </div>
                    </div>
                </div>

                <!-- Floating Folder Icon Top Left -->
                <div id="tracklistBadge" class="nj-parallax-layer position-absolute d-none d-sm-block" data-depth="15" data-base-transform="rotate(-8deg)" style="top: 8px; left: 10px; z-index: 3; transform: rotate(-8deg)">
                    <div class="nj-card-flat px-2 py-1 d-flex align-items-center gap-1" style="background: var(--nj-grad)">
                        <i class="bi bi-folder-fill"></i>
                        <span id="tracklistText" class="nj-mono fw-bold" style="font-size:0.68rem">TRACKLIST</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Category Folder Tabs -->
<section id="events" class="mb-5">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
        <div class="d-flex align-items-center gap-2">
            <span class="nj-circle-num">4</span>
            <h3 class="nj-wordmark fs-3 mb-0">{{ $isFiltered ? 'hasil pencarian' : 'k-pop lineup 2026–2027' }}</h3>
        </div>

        <div class="d-flex flex-wrap gap-2">
            <a href="{{ route('home') }}#events" class="nj-folder-tab {{ $catId === 0 ? 'active' : '' }}">
                <i class="bi bi-folder2-open"></i> Semua ({{ $events->count() }})
            </a>
            @foreach ($categories as $cat)
                <a href="{{ route('home', ['category' => $cat->id]) }}#events" class="nj-folder-tab {{ $catId === (int) $cat->id ? 'active' : '' }}">
                    <i class="bi bi-folder-fill"></i> {{ $cat->category_name }} ({{ $cat->events_count }})
                </a>
            @endforeach
        </div>
    </div>

    @if ($events->isEmpty())
        <div class="nj-card p-5 text-center">
            <h5 class="fw-bold">Konser tidak ditemukan</h5>
            <p class="text-secondary small">Coba kata kunci lain seperti NewJeans, Hearts2Hearts, LE SSERAFIM, aespa, atau IVE.</p>
            <a href="{{ route('home') }}" class="btn nj-btn-ink btn-sm px-4">Tampilkan Semua</a>
        </div>
    @else
        <div class="row g-4">
            @foreach ($events as $idx => $ev)
            <div class="col-lg-3 col-md-6" data-reveal style="--reveal-delay: {{ ($idx % 4) * 70 }}ms">
                <div class="nj-card nj-interactive nj-event-card h-100 d-flex flex-column overflow-hidden">
                    <div class="position-relative border-bottom border-2 border-dark" style="height: 195px; overflow:hidden; background:#111111">
                        <img src="/uploads/posters/{{ $ev->poster }}" alt="{{ $ev->event_name }}" class="nj-poster-img w-100 h-100 object-fit-cover" style="object-position: center 20%">
                        <span class="nj-circle-num position-absolute top-0 start-0 m-2">{{ $idx + 1 }}</span>
                        <span class="nj-badge position-absolute top-0 end-0 m-2">{{ $ev->category->category_name }}</span>
                    </div>
                    <div class="p-3 d-flex flex-column flex-grow-1">
                        <h6 class="fw-bold mb-2 lh-sm">{{ $ev->event_name }}</h6>
                        <div class="small text-secondary mb-1">
                            <i class="bi bi-calendar3 me-1 text-dark"></i>{{ $ev->event_date->format('D, d M Y') }} &bull; {{ $ev->start_time }}
                        </div>
                        <div class="small text-secondary mb-3">
                            <i class="bi bi-geo-alt me-1 text-dark"></i>{{ $ev->venue }}
                        </div>
                        <div class="mt-auto pt-2 border-top border-dark d-flex justify-content-between align-items-end">
                            <div>
                                <div class="nj-mono text-secondary" style="font-size:0.68rem">MULAI DARI</div>
                                <div class="fw-bold fs-6" style="color: var(--nj-violet)">Rp {{ number_format($ev->min_price, 0, ',', '.') }}</div>
                            </div>
                            <a href="{{ route('events.show', $ev->slug) }}" class="btn btn-sm nj-btn-lav px-3">Pesan</a>
                        </div>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    @endif
</section>

<!-- Ruled Choreo-Guide Style Booking Flow (6 Steps) -->
<section class="nj-card p-4 p-lg-5">
    <div class="d-flex flex-wrap justify-content-between align-items-center border-bottom border-2 border-dark pb-3 mb-3">
        <div class="d-flex align-items-center gap-2">
            <span class="nj-circle-num">5</span>
            <h4 class="nj-wordmark fs-3 mb-0">concerta ticket guide</h4>
        </div>
        <span class="nj-mono fw-bold small">SERVING SIZE: 6 STEPS (ID CARD EDITION)</span>
    </div>

    <div class="row g-0">
        @php
            $guide = [
                ['01', 'Pilih Konser K-Pop', 'Jelajahi jadwal tur & fanmeeting dan cek sisa kuota kategori tiket live.'],
                ['02', 'Reservasi Tiket', 'Pilih tier (CAT / Festival / VIP) dan jumlah tiket; stok dikunci otomatis.'],
                ['03', 'Isi Data & Checkout', 'Masukkan data pemesan untuk tercetak pada CONCERTA Identification Card.'],
                ['04', 'Pembayaran & Approval Admin', 'Bayar via QRIS / VA / E-Wallet lalu Admin memverifikasi & menyetujui pesanan.'],
                ['05', 'Terbit E-Ticket ID Card', 'Setelah disetujui Admin, E-Ticket ID Card + QR Code & PDF resmi langsung terbit.'],
                ['06', 'Scan Kamera QR di Venue', 'Ticket Officer memindai QR via kamera — tiket valid langsung tercatat Checked-In.'],
            ];
        @endphp
        @foreach ($guide as $g)
        <div class="col-md-6 px-md-3" data-reveal style="--reveal-delay: {{ $loop->index * 55 }}ms">
            <div class="nj-ruled-row nj-guide-row d-flex gap-3 align-items-start">
                <span class="nj-mono fw-bold" style="color:var(--nj-violet)">{{ $g[0] }}</span>
                <div>
                    <div class="fw-bold small">{{ $g[1] }}</div>
                    <div class="text-secondary" style="font-size:0.8rem">{{ $g[2] }}</div>
                </div>
            </div>
        </div>
        @endforeach
    </div>
</section>
@endsection

@push('scripts')
<script>
const cd = document.getElementById('heroCdDisc');
const trackText = document.getElementById('tracklistText');
if (cd) {
    cd.addEventListener('click', () => {
        const boosted = cd.classList.toggle('is-boosted');
        if (trackText) {
            trackText.textContent = boosted ? 'NOW PLAYING ♪' : 'TRACKLIST';
        }
    });
}
</script>
@endpush
