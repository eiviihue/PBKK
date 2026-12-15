<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'concerta — K-Pop Concert & Live Show Ticketing')</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=Space+Grotesk:wght@700&family=Space+Mono:wght@400;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        :root {
            --nj-white: #FFFFFF;
            --nj-paper: #FAF9FF;
            --nj-ink: #111111;
            --nj-lav-light: #DDD6FE;
            --nj-lav: #A78BFA;
            --nj-violet: #7C3AED;
            --nj-grad: linear-gradient(180deg, #FFFFFF 12%, #C4B5FD 68%, #7C3AED 100%);
            --nj-grad-soft: linear-gradient(135deg, #F5F3FF 0%, #DDD6FE 55%, #A78BFA 100%);
        }
        body {
            background-color: var(--nj-white);
            background-image: radial-gradient(#D4D4D8 1px, transparent 1px);
            background-size: 22px 22px;
            color: var(--nj-ink);
            font-family: 'Plus Jakarta Sans', system-ui, sans-serif;
        }
        .nj-wordmark {
            font-family: 'Space Grotesk', sans-serif;
            font-weight: 700;
            letter-spacing: -0.06em;
            color: var(--nj-ink);
            text-decoration: none;
            line-height: 1;
        }
        .nj-mono {
            font-family: 'Space Mono', monospace;
        }
        /* Navbar */
        .nj-nav {
            background: rgba(255, 255, 255, 0.96);
            border-bottom: 2px solid var(--nj-ink);
        }
        .nj-nav-link {
            color: var(--nj-ink);
            font-weight: 700;
            font-size: 0.9rem;
            padding: 0.4rem 0.85rem;
            border: 1.5px solid transparent;
            border-radius: 999px;
            text-decoration: none;
        }
        .nj-nav-link:hover, .nj-nav-link.active {
            border-color: var(--nj-ink);
            background: var(--nj-grad-soft);
            color: var(--nj-ink);
        }
        /* Signature Y2K NewJeans Cards & Buttons */
        .nj-card {
            background: var(--nj-white);
            border: 2px solid var(--nj-ink);
            border-radius: 14px;
            box-shadow: 4px 4px 0 var(--nj-ink);
            transition: transform 0.22s cubic-bezier(0.22, 1, 0.36, 1), box-shadow 0.22s cubic-bezier(0.22, 1, 0.36, 1);
        }
        .nj-card.nj-interactive:hover {
            transform: translate(-2px, -3px);
            box-shadow: 7px 7px 0 var(--nj-ink);
        }
        .nj-card-flat {
            background: var(--nj-white);
            border: 2px solid var(--nj-ink);
            border-radius: 12px;
            transition: transform 0.18s cubic-bezier(0.22, 1, 0.36, 1), box-shadow 0.18s ease, background-color 0.18s ease;
        }
        .nj-btn-ink {
            background: var(--nj-ink);
            color: #FFFFFF;
            border: 2px solid var(--nj-ink);
            border-radius: 999px;
            font-weight: 700;
            box-shadow: 3px 3px 0 var(--nj-lav);
            transition: transform 0.16s cubic-bezier(0.22, 1, 0.36, 1), box-shadow 0.16s ease, background-color 0.16s ease;
        }
        .nj-btn-ink:hover {
            background: var(--nj-violet);
            border-color: var(--nj-ink);
            color: #FFFFFF;
            transform: translate(-1.5px, -1.5px);
            box-shadow: 5px 5px 0 var(--nj-ink);
        }
        .nj-btn-ink:active {
            transform: translate(2px, 2px);
            box-shadow: 1px 1px 0 var(--nj-ink);
        }
        .nj-btn-lav {
            background: var(--nj-grad);
            color: var(--nj-ink);
            border: 2px solid var(--nj-ink);
            border-radius: 999px;
            font-weight: 800;
            box-shadow: 3px 3px 0 var(--nj-ink);
            transition: transform 0.16s cubic-bezier(0.22, 1, 0.36, 1), box-shadow 0.16s ease, filter 0.16s ease;
        }
        .nj-btn-lav:hover {
            background: linear-gradient(180deg, #EDE9FE 0%, #8B5CF6 100%);
            color: var(--nj-ink);
            transform: translate(-1.5px, -1.5px);
            box-shadow: 5px 5px 0 var(--nj-ink);
        }
        .nj-btn-lav:active {
            transform: translate(2px, 2px);
            box-shadow: 1px 1px 0 var(--nj-ink);
        }
        .nj-btn-outline {
            background: #FFFFFF;
            color: var(--nj-ink);
            border: 2px solid var(--nj-ink);
            border-radius: 999px;
            font-weight: 700;
            transition: transform 0.16s cubic-bezier(0.22, 1, 0.36, 1), box-shadow 0.16s ease, background-color 0.16s ease;
        }
        .nj-btn-outline:hover {
            background: #F5F3FF;
            color: var(--nj-ink);
            transform: translate(-1px, -1px);
            box-shadow: 3px 3px 0 var(--nj-ink);
        }
        .nj-btn-outline:active {
            transform: translate(1.5px, 1.5px);
            box-shadow: 0 0 0 var(--nj-ink);
        }
        .nj-nav-link {
            transition: transform 0.16s cubic-bezier(0.22, 1, 0.36, 1), background-color 0.16s ease, border-color 0.16s ease;
        }
        .nj-nav-link:hover {
            transform: translateY(-1.5px);
        }
        .nj-brand .nj-star-svg {
            transition: transform 0.45s cubic-bezier(0.34, 1.56, 0.64, 1);
        }
        .nj-brand:hover .nj-star-svg {
            transform: rotate(72deg) scale(1.14);
        }
        .nj-folder-tab {
            transition: transform 0.18s cubic-bezier(0.22, 1, 0.36, 1), box-shadow 0.18s ease, background 0.18s ease;
        }
        .nj-folder-tab:hover {
            transform: translate(-1.5px, -2.5px);
            box-shadow: 5px 5px 0 var(--nj-ink);
        }
        .nj-folder-tab:active {
            transform: translate(1.5px, 1.5px);
            box-shadow: 1px 1px 0 var(--nj-ink);
        }
        /* Event Card Hover Motion */
        .nj-event-card .nj-poster-img {
            transition: transform 0.45s cubic-bezier(0.22, 1, 0.36, 1);
        }
        .nj-event-card:hover .nj-poster-img {
            transform: scale(1.06);
        }
        .nj-event-card .nj-circle-num {
            transition: transform 0.25s cubic-bezier(0.34, 1.56, 0.64, 1), background-color 0.2s ease;
        }
        .nj-event-card:hover .nj-circle-num {
            transform: scale(1.15) rotate(-8deg);
            background: var(--nj-violet);
        }
        /* Guide Row Hover */
        .nj-guide-row {
            transition: background-color 0.18s ease, padding-left 0.18s cubic-bezier(0.22, 1, 0.36, 1);
            border-radius: 6px;
        }
        .nj-guide-row:hover {
            background: #F5F3FF;
            padding-left: 8px;
        }
        /* Ticket Tier Selection */
        .nj-tier-option:hover {
            background: #FAF8FF;
            transform: translate(-1px, -1px);
            box-shadow: 3px 3px 0 var(--nj-ink);
        }
        .nj-tier-option.is-selected {
            background: linear-gradient(135deg, #FFFFFF 0%, #F5F3FF 65%, #EDE9FE 100%);
            box-shadow: 4px 4px 0 var(--nj-ink);
            transform: translate(-1px, -1px);
        }
        /* Scroll Progress Bar */
        #njScrollProgress {
            position: fixed;
            top: 0;
            left: 0;
            height: 3px;
            width: 0%;
            background: linear-gradient(90deg, #C4B5FD, #7C3AED, #111111);
            z-index: 2000;
            pointer-events: none;
            transition: width 0.08s linear;
        }
        /* Scroll Reveal */
        [data-reveal] {
            opacity: 0;
            transform: translateY(18px);
            transition: opacity 0.5s cubic-bezier(0.22, 1, 0.36, 1), transform 0.5s cubic-bezier(0.22, 1, 0.36, 1);
            transition-delay: var(--reveal-delay, 0ms);
        }
        [data-reveal].is-visible {
            opacity: 1;
            transform: translateY(0);
        }
        /* 3D Holographic Photocard / ID Card Tilt */
        .nj-tilt {
            position: relative;
            transform-style: preserve-3d;
            transition: transform 0.25s cubic-bezier(0.22, 1, 0.36, 1), box-shadow 0.25s ease;
            will-change: transform;
        }
        .nj-tilt::after {
            content: "";
            position: absolute;
            inset: 0;
            border-radius: inherit;
            pointer-events: none;
            opacity: 0;
            background: radial-gradient(circle at var(--mx, 50%) var(--my, 50%), rgba(196, 181, 253, 0.38), rgba(124, 58, 237, 0.12) 40%, transparent 72%);
            transition: opacity 0.25s ease;
            z-index: 5;
        }
        .nj-tilt:hover::after {
            opacity: 1;
        }
        /* Hero CD-R & Star Keyframes */
        @keyframes njSpin {
            from { transform: rotate(0deg); }
            to   { transform: rotate(360deg); }
        }
        @keyframes njFloat {
            0%, 100% { transform: translateY(0px) rotate(12deg); }
            50%      { transform: translateY(-7px) rotate(18deg); }
        }
        @keyframes njPopIn {
            0%   { opacity: 0; transform: scale(0.96) translateY(-6px); }
            100% { opacity: 1; transform: scale(1) translateY(0); }
        }
        @keyframes njScanLaser {
            0%, 100% { top: 8%; opacity: 0.7; }
            50%      { top: 86%; opacity: 1; }
        }
        .nj-cd-rotor {
            animation: njSpin 18s linear infinite;
            transform-origin: center;
            cursor: pointer;
            transition: filter 0.25s ease;
        }
        .nj-cd-wrap:hover .nj-cd-rotor {
            animation-duration: 5s;
            filter: drop-shadow(5px 5px 0 #7C3AED);
        }
        .nj-cd-wrap.is-boosted .nj-cd-rotor {
            animation-duration: 2.2s;
            filter: drop-shadow(0 0 12px rgba(124, 58, 237, 0.55));
        }
        .nj-star-float {
            animation: njFloat 4.2s ease-in-out infinite;
            cursor: pointer;
            transition: filter 0.2s ease;
        }
        .nj-star-float:hover {
            animation-duration: 1.2s;
            filter: drop-shadow(3px 3px 0 #7C3AED);
        }
        .nj-pop-in {
            animation: njPopIn 0.32s cubic-bezier(0.22, 1, 0.36, 1) both;
        }
        .nj-parallax-layer {
            transition: transform 0.22s cubic-bezier(0.22, 1, 0.36, 1);
            will-change: transform;
        }
        .nj-scan-frame {
            position: relative;
            overflow: hidden;
        }
        .nj-scan-laser {
            position: absolute;
            left: 6%;
            right: 6%;
            height: 2.5px;
            background: linear-gradient(90deg, transparent, #7C3AED, #C4B5FD, #7C3AED, transparent);
            box-shadow: 0 0 8px rgba(124, 58, 237, 0.8);
            animation: njScanLaser 2.4s ease-in-out infinite;
            pointer-events: none;
        }
        .nj-qr-box {
            transition: transform 0.22s cubic-bezier(0.34, 1.56, 0.64, 1), box-shadow 0.22s ease;
        }
        .nj-qr-box:hover {
            transform: scale(1.06);
            box-shadow: 3px 3px 0 var(--nj-violet);
        }
        .nj-bar-fill {
            transition: width 0.9s cubic-bezier(0.22, 1, 0.36, 1);
        }
        @media (prefers-reduced-motion: reduce) {
            *, *::before, *::after {
                animation-duration: 0.01ms !important;
                animation-iteration-count: 1 !important;
                transition-duration: 0.01ms !important;
            }
            [data-reveal] { opacity: 1 !important; transform: none !important; }
        }
        .nj-circle-num {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 26px;
            height: 26px;
            border-radius: 50%;
            background: var(--nj-ink);
            color: #FFFFFF;
            font-size: 0.8rem;
            font-weight: 800;
            flex-shrink: 0;
        }
        .nj-folder-tab {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 0.45rem 1rem;
            background: #FFFFFF;
            border: 2px solid var(--nj-ink);
            border-radius: 10px 10px 4px 4px;
            font-weight: 700;
            font-size: 0.85rem;
            color: var(--nj-ink);
            text-decoration: none;
            box-shadow: 3px 3px 0 var(--nj-ink);
        }
        .nj-folder-tab.active, .nj-folder-tab:hover {
            background: var(--nj-grad);
            color: var(--nj-ink);
        }
        .nj-badge {
            display: inline-block;
            border: 1.5px solid var(--nj-ink);
            background: #F5F3FF;
            color: var(--nj-ink);
            font-weight: 700;
            font-size: 0.74rem;
            padding: 2px 9px;
            border-radius: 999px;
        }
        .nj-badge-dark {
            background: var(--nj-ink);
            color: #FFFFFF;
        }
        /* Ruled Receipt / Choreo Guide Lines */
        .nj-ruled-row {
            border-bottom: 1.5px solid var(--nj-ink);
            padding: 0.55rem 0;
        }
        /* Identification Card (E-Ticket) */
        .nj-id-card {
            background: #FFFFFF;
            border: 2.5px solid var(--nj-ink);
            border-radius: 14px;
            box-shadow: 6px 6px 0 var(--nj-ink);
            overflow: hidden;
        }
        .nj-id-header {
            background: linear-gradient(90deg, #FFFFFF 0%, #EDE9FE 55%, #A78BFA 100%);
            border-bottom: 2px solid var(--nj-ink);
            padding: 0.75rem 1rem;
        }
        /* Hero Collage Elements */
        .nj-cd-disc {
            width: 176px;
            height: 176px;
            border-radius: 50%;
            border: 2.5px solid var(--nj-ink);
            background: conic-gradient(from 40deg, #FFFFFF, #E5E7EB, #DDD6FE, #FFFFFF, #C4B5FD, #F3F4F6, #FFFFFF);
            position: relative;
            box-shadow: 4px 4px 0 var(--nj-ink);
        }
        .nj-cd-hole {
            width: 44px;
            height: 44px;
            border-radius: 50%;
            background: #FFFFFF;
            border: 2.5px solid var(--nj-ink);
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
        }
        .nj-star-svg {
            filter: drop-shadow(2px 2px 0 #111111);
        }
    </style>
    @stack('styles')
</head>
<body>
<div id="njScrollProgress" aria-hidden="true"></div>
<nav class="navbar navbar-expand-lg nj-nav sticky-top py-2">
    <div class="container">
        <a class="nj-wordmark nj-brand fs-2 d-flex align-items-center gap-2" href="{{ route('home') }}">
            <svg width="28" height="28" viewBox="0 0 64 64" class="nj-star-svg" aria-hidden="true">
                <defs>
                    <linearGradient id="navStarGrad" x1="0" y1="0" x2="0" y2="1">
                        <stop offset="10%" stop-color="#FFFFFF"/>
                        <stop offset="65%" stop-color="#C4B5FD"/>
                        <stop offset="100%" stop-color="#7C3AED"/>
                    </linearGradient>
                </defs>
                <polygon points="32,4 40,22 60,24 45,38 49,58 32,48 15,58 19,38 4,24 24,22"
                         fill="url(#navStarGrad)" stroke="#111111" stroke-width="4" stroke-linejoin="round"/>
            </svg>
            <span>concerta</span>
        </a>

        <div class="d-flex align-items-center gap-2 flex-wrap">
            <a href="{{ route('home') }}" class="nj-nav-link {{ request()->routeIs('home') ? 'active' : '' }}">Concerts</a>
            @auth
                <a href="{{ route('customer.bookings') }}" class="nj-nav-link {{ request()->routeIs('customer.bookings*') ? 'active' : '' }}">Bookings</a>
                <a href="{{ route('customer.tickets') }}" class="nj-nav-link {{ request()->routeIs('customer.tickets*') ? 'active' : '' }}">E-Tickets</a>
                @if (in_array(auth()->user()->role, ['officer', 'organizer', 'admin'], true))
                    <a href="{{ route('officer.checkin') }}" class="nj-nav-link {{ request()->routeIs('officer.*') ? 'active' : '' }}">QR Check-In</a>
                @endif
                @if (in_array(auth()->user()->role, ['admin', 'organizer'], true))
                    <a href="{{ route('admin.dashboard') }}" class="nj-nav-link {{ request()->routeIs('admin.*') ? 'active' : '' }}">Admin Dashboard</a>
                @endif
                <span class="nj-badge nj-mono d-none d-md-inline">{{ auth()->user()->name }} ({{ strtoupper(auth()->user()->role) }})</span>
                <form method="POST" action="{{ route('logout') }}" class="d-inline">
                    @csrf
                    <button type="submit" class="btn btn-sm nj-btn-outline px-3">Logout</button>
                </form>
            @else
                <a href="{{ route('login') }}" class="btn btn-sm nj-btn-outline px-3">Sign in</a>
                <a href="{{ route('register') }}" class="btn btn-sm nj-btn-ink px-3">Join Club</a>
            @endauth
        </div>
    </div>
</nav>

<main class="container py-4">
    @if (session('success'))
        <div class="nj-card-flat nj-pop-in p-3 mb-4 d-flex align-items-center justify-content-between" style="background:#F5F3FF">
            <div class="fw-bold"><i class="bi bi-stars me-2" style="color:var(--nj-violet)"></i>{{ session('success') }}</div>
            <span class="nj-badge nj-badge-dark">OK</span>
        </div>
    @endif
    @if (session('error'))
        <div class="nj-card-flat nj-pop-in p-3 mb-4 d-flex align-items-center justify-content-between" style="background:#FEF2F2; border-color:#DC2626">
            <div class="fw-bold text-danger"><i class="bi bi-exclamation-octagon-fill me-2"></i>{{ session('error') }}</div>
        </div>
    @endif
    @if ($errors->any())
        <div class="nj-card-flat p-3 mb-4" style="background:#FEF2F2; border-color:#DC2626">
            <ul class="mb-0 small text-danger fw-semibold">
                @foreach ($errors->all() as $err)<li>{{ $err }}</li>@endforeach
            </ul>
        </div>
    @endif

    @yield('content')
</main>

<footer class="border-top border-2 border-dark bg-white py-4 mt-5">
    <div class="container d-flex flex-wrap justify-content-between align-items-center gap-2 small">
        <div class="d-flex align-items-center gap-2">
            <span class="nj-wordmark fs-5">concerta</span>
            <span class="text-secondary">&bull; Official K-Pop Concert &amp; Live Show Ticketing</span>
        </div>
        <div class="nj-mono text-secondary">&copy; 2026 CONCERTA LIVE INDONESIA</div>
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
(() => {
    const reduced = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

    // 1. Top Scroll Progress Bar
    const bar = document.getElementById('njScrollProgress');
    if (bar) {
        const updateBar = () => {
            const max = document.documentElement.scrollHeight - window.innerHeight;
            bar.style.width = max > 0 ? Math.min(100, (window.scrollY / max) * 100) + '%' : '0%';
        };
        window.addEventListener('scroll', updateBar, { passive: true });
        updateBar();
    }

    // 2. Scroll-Reveal Stagger
    const reveals = document.querySelectorAll('[data-reveal]');
    if (reveals.length) {
        if (reduced || !('IntersectionObserver' in window)) {
            reveals.forEach(el => el.classList.add('is-visible'));
        } else {
            const io = new IntersectionObserver((entries) => {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        entry.target.classList.add('is-visible');
                        io.unobserve(entry.target);
                    }
                });
            }, { threshold: 0.08, rootMargin: '0px 0px -24px 0px' });
            reveals.forEach(el => {
                const rect = el.getBoundingClientRect();
                if (rect.top < window.innerHeight * 0.96) {
                    el.classList.add('is-visible');
                } else {
                    io.observe(el);
                }
            });
        }
    }

    // 3. Interactive 3D Photocard / ID Card Tilt + Holographic Foil Sheen
    if (!reduced) {
        document.querySelectorAll('.nj-tilt').forEach(card => {
            const baseRotate = card.dataset.tiltBase || '';
            card.addEventListener('pointermove', (e) => {
                const r = card.getBoundingClientRect();
                const x = (e.clientX - r.left) / r.width;
                const y = (e.clientY - r.top) / r.height;
                const rx = (0.5 - y) * 9;
                const ry = (x - 0.5) * 11;
                card.style.setProperty('--mx', (x * 100).toFixed(1) + '%');
                card.style.setProperty('--my', (y * 100).toFixed(1) + '%');
                card.style.transform = `perspective(750px) rotateX(${rx.toFixed(2)}deg) rotateY(${ry.toFixed(2)}deg) translateY(-3px) ${baseRotate}`;
            });
            card.addEventListener('pointerleave', () => {
                card.style.transform = baseRotate;
            });
        });

        // 4. Layered Parallax Stage (Hero Collage)
        document.querySelectorAll('[data-parallax-stage]').forEach(stage => {
            const layers = stage.querySelectorAll('[data-depth]');
            stage.addEventListener('pointermove', (e) => {
                const r = stage.getBoundingClientRect();
                const nx = ((e.clientX - r.left) / r.width - 0.5) * 2;
                const ny = ((e.clientY - r.top) / r.height - 0.5) * 2;
                layers.forEach(layer => {
                    const d = parseFloat(layer.dataset.depth || '8');
                    const base = layer.dataset.baseTransform || '';
                    layer.style.transform = `translate3d(${(nx * d).toFixed(1)}px, ${(ny * d).toFixed(1)}px, 0) ${base}`;
                });
            });
            stage.addEventListener('pointerleave', () => {
                layers.forEach(layer => {
                    layer.style.transform = layer.dataset.baseTransform || '';
                });
            });
        });
    }

    // 5. Animated Number Counters ([data-count])
    const counters = document.querySelectorAll('[data-count]');
    if (counters.length) {
        const animateCount = (el) => {
            const target = parseInt(el.dataset.count || '0', 10);
            const prefix = el.dataset.prefix || '';
            const suffix = el.dataset.suffix || '';
            if (reduced || target === 0) {
                el.textContent = prefix + target.toLocaleString('id-ID') + suffix;
                return;
            }
            const duration = 700;
            const start = performance.now();
            const step = (now) => {
                const p = Math.min(1, (now - start) / duration);
                const eased = 1 - Math.pow(1 - p, 3);
                el.textContent = prefix + Math.round(target * eased).toLocaleString('id-ID') + suffix;
                if (p < 1) requestAnimationFrame(step);
            };
            requestAnimationFrame(step);
        };
        counters.forEach(animateCount);
    }

    // 6. Animated Progress Bars ([data-bar-width])
    document.querySelectorAll('[data-bar-width]').forEach(el => {
        const target = el.dataset.barWidth;
        requestAnimationFrame(() => {
            setTimeout(() => { el.style.width = target + '%'; }, 80);
        });
    });
})();
</script>
@stack('scripts')
</body>
</html>
