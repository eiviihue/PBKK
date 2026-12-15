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
        }
        .nj-card-flat {
            background: var(--nj-white);
            border: 2px solid var(--nj-ink);
            border-radius: 12px;
        }
        .nj-btn-ink {
            background: var(--nj-ink);
            color: #FFFFFF;
            border: 2px solid var(--nj-ink);
            border-radius: 999px;
            font-weight: 700;
            box-shadow: 3px 3px 0 var(--nj-lav);
            transition: transform 0.12s ease;
        }
        .nj-btn-ink:hover {
            background: var(--nj-violet);
            border-color: var(--nj-ink);
            color: #FFFFFF;
            transform: translate(-1px, -1px);
        }
        .nj-btn-lav {
            background: var(--nj-grad);
            color: var(--nj-ink);
            border: 2px solid var(--nj-ink);
            border-radius: 999px;
            font-weight: 800;
            box-shadow: 3px 3px 0 var(--nj-ink);
        }
        .nj-btn-lav:hover {
            background: linear-gradient(180deg, #EDE9FE 0%, #8B5CF6 100%);
            color: var(--nj-ink);
        }
        .nj-btn-outline {
            background: #FFFFFF;
            color: var(--nj-ink);
            border: 2px solid var(--nj-ink);
            border-radius: 999px;
            font-weight: 700;
        }
        .nj-btn-outline:hover {
            background: #F5F3FF;
            color: var(--nj-ink);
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
<nav class="navbar navbar-expand-lg nj-nav sticky-top py-2">
    <div class="container">
        <a class="nj-wordmark fs-2 d-flex align-items-center gap-2" href="{{ route('home') }}">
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
        <div class="nj-card-flat p-3 mb-4 d-flex align-items-center justify-content-between" style="background:#F5F3FF">
            <div class="fw-bold"><i class="bi bi-stars me-2" style="color:var(--nj-violet)"></i>{{ session('success') }}</div>
            <span class="nj-badge nj-badge-dark">OK</span>
        </div>
    @endif
    @if (session('error'))
        <div class="nj-card-flat p-3 mb-4 d-flex align-items-center justify-content-between" style="background:#FEF2F2; border-color:#DC2626">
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
@stack('scripts')
</body>
</html>
