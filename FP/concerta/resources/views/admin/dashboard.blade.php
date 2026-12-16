@extends('layouts.app')
@section('title', 'Admin Dashboard — concerta')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-3">
    <div>
        <div class="d-flex align-items-center gap-2 mb-1">
            <span class="nj-badge nj-badge-dark nj-mono">{{ strtoupper(auth()->user()->role) }} CONSOLE</span>
            <span class="nj-mono small text-secondary">{{ now()->format('D, d M Y • H:i') }} WIB</span>
        </div>
        <h2 class="nj-wordmark fs-2 mb-0">admin dashboard</h2>
        <span class="nj-mono small text-secondary">MONITORING KEUANGAN, PERSETUJUAN PEMESANAN &amp; VALIDASI CHECK-IN</span>
    </div>
    <div class="d-flex flex-wrap gap-2">
        <a href="{{ route('admin.events') }}" class="btn nj-btn-ink btn-sm px-3"><i class="bi bi-plus-lg me-1"></i>Kelola Konser</a>
        <a href="{{ route('officer.checkin') }}" class="btn nj-btn-lav btn-sm px-3"><i class="bi bi-qr-code-scan me-1"></i>Scan QR</a>
        <a href="{{ route('admin.reports.pdf') }}" class="btn nj-btn-outline btn-sm px-3"><i class="bi bi-file-earmark-pdf me-1"></i>Laporan PDF</a>
        <a href="{{ route('admin.reports.csv') }}" class="btn nj-btn-outline btn-sm px-3"><i class="bi bi-file-earmark-spreadsheet me-1"></i>CSV</a>
    </div>
</div>

@include('admin._nav')

<!-- KPI Summary Strip -->
<div class="row g-3 mb-4">
    <div class="col-xl-2 col-md-4 col-6" data-reveal style="--reveal-delay: 0ms">
        <div class="nj-card nj-interactive p-3 h-100">
            <div class="d-flex justify-content-between align-items-center mb-1">
                <span class="nj-mono text-secondary" style="font-size:0.68rem">KONSER AKTIF</span>
                <i class="bi bi-music-note-beamed" style="color:var(--nj-violet)"></i>
            </div>
            <div class="fs-3 fw-bold lh-1 mb-1" data-count="{{ $totalEvents }}">{{ $totalEvents }}</div>
            <div class="nj-mono text-secondary" style="font-size:0.68rem">PUBLISHED SHOWS</div>
        </div>
    </div>
    <div class="col-xl-2 col-md-4 col-6" data-reveal style="--reveal-delay: 60ms">
        <div class="nj-card nj-interactive p-3 h-100">
            <div class="d-flex justify-content-between align-items-center mb-1">
                <span class="nj-mono text-secondary" style="font-size:0.68rem">TIKET TERJUAL</span>
                <i class="bi bi-ticket-perforated-fill" style="color:var(--nj-violet)"></i>
            </div>
            <div class="fs-3 fw-bold lh-1 mb-1" data-count="{{ $ticketsSold }}">{{ number_format($ticketsSold) }}</div>
            <div class="nj-mono text-secondary" style="font-size:0.68rem">{{ $occupancyPct }}% DARI {{ number_format($totalQuota) }}</div>
        </div>
    </div>
    <div class="col-xl-2 col-md-4 col-6" data-reveal style="--reveal-delay: 120ms">
        <div class="nj-card nj-interactive p-3 h-100" @if($waitingCount > 0) style="background:#FFFBEB" @endif>
            <div class="d-flex justify-content-between align-items-center mb-1">
                <span class="nj-mono text-secondary" style="font-size:0.68rem">PERLU APPROVAL</span>
                <i class="bi bi-hourglass-split" style="color:#B45309"></i>
            </div>
            <div class="fs-3 fw-bold lh-1 mb-1" data-count="{{ $waitingCount }}">{{ $waitingCount }}</div>
            <div class="nj-mono text-secondary" style="font-size:0.68rem">Rp {{ number_format($waitingRevenue, 0, ',', '.') }}</div>
        </div>
    </div>
    <div class="col-xl-2 col-md-4 col-6" data-reveal style="--reveal-delay: 180ms">
        <div class="nj-card nj-interactive p-3 h-100">
            <div class="d-flex justify-content-between align-items-center mb-1">
                <span class="nj-mono text-secondary" style="font-size:0.68rem">VENUE CHECK-IN</span>
                <i class="bi bi-qr-code-scan" style="color:var(--nj-violet)"></i>
            </div>
            <div class="fs-3 fw-bold lh-1 mb-1" data-count="{{ $totalCheckIns }}">{{ $totalCheckIns }}</div>
            <div class="nj-mono text-secondary" style="font-size:0.68rem">VERIFIED AT GATE</div>
        </div>
    </div>
    <div class="col-xl-2 col-md-4 col-6" data-reveal style="--reveal-delay: 240ms">
        <div class="nj-card nj-interactive p-3 h-100">
            <div class="d-flex justify-content-between align-items-center mb-1">
                <span class="nj-mono text-secondary" style="font-size:0.68rem">TOTAL BOOKING</span>
                <i class="bi bi-receipt-cutoff" style="color:var(--nj-violet)"></i>
            </div>
            <div class="fs-3 fw-bold lh-1 mb-1" data-count="{{ $totalBookings }}">{{ $totalBookings }}</div>
            <div class="nj-mono text-secondary" style="font-size:0.68rem">{{ $paidBookings }} PAID &bull; {{ $pendingBookings }} UNPAID</div>
        </div>
    </div>
    <div class="col-xl-2 col-md-4 col-6" data-reveal style="--reveal-delay: 300ms">
        <div class="nj-card nj-interactive p-3 h-100" style="background:var(--nj-grad-soft)">
            <div class="d-flex justify-content-between align-items-center mb-1">
                <span class="nj-mono fw-bold" style="font-size:0.68rem">PENDAPATAN PAID</span>
                <i class="bi bi-cash-stack"></i>
            </div>
            <div class="fs-5 fw-bold lh-sm mb-1 mt-1" data-count="{{ $totalRevenue }}" data-prefix="Rp ">Rp {{ number_format($totalRevenue, 0, ',', '.') }}</div>
            <div class="nj-mono" style="font-size:0.66rem">SUB {{ number_format($verifiedSubtotal, 0, ',', '.') }} + FEE {{ number_format($verifiedAdminFee, 0, ',', '.') }}</div>
        </div>
    </div>
</div>

<!-- Waiting Approval Queue (Quick Action for Admin) -->
@if ($waitingBookings->isNotEmpty())
<div class="nj-card overflow-hidden mb-4 nj-pop-in" style="border-color:#111111">
    <div class="p-3 border-bottom border-2 border-dark d-flex flex-wrap justify-content-between align-items-center gap-2" style="background:#FEF3C7">
        <div class="fw-bold"><i class="bi bi-bell-fill me-2"></i>Antrean Persetujuan Pemesanan Tiket ({{ $waitingBookings->count() }})</div>
        <a href="{{ route('admin.bookings', ['status' => 'Waiting Approval']) }}" class="nj-mono small fw-bold text-dark text-decoration-none">Kelola Semua &rarr;</a>
    </div>
    <div class="table-responsive">
        <table class="table table-sm align-middle mb-0">
            <thead class="nj-mono small border-bottom border-dark" style="background:var(--nj-paper)">
                <tr><th>CODE</th><th>CUSTOMER</th><th>KONSER &amp; TIER</th><th>METODE &amp; REF</th><th>TOTAL</th><th class="text-end">PERSETUJUAN</th></tr>
            </thead>
            <tbody>
                @foreach ($waitingBookings as $wb)
                <tr>
                    <td class="nj-mono fw-bold small">{{ $wb->booking_code }}</td>
                    <td class="small"><strong>{{ $wb->attendee_name }}</strong><br><span class="text-secondary">{{ $wb->attendee_email }}</span></td>
                    <td class="small">
                        {{ \Illuminate\Support\Str::limit($wb->event->event_name, 28) }}
                        @foreach ($wb->items as $it)
                            <div class="text-secondary" style="font-size:0.72rem">{{ $it->ticketCategory->ticket_name }} &times; {{ $it->quantity }}</div>
                        @endforeach
                    </td>
                    <td class="small">
                        <div>{{ $wb->latestPayment?->payment_method ?? '-' }}</div>
                        <div class="nj-mono text-secondary" style="font-size:0.7rem">{{ $wb->latestPayment?->payment_reference ?? '-' }}</div>
                    </td>
                    <td class="fw-bold small" style="color:var(--nj-violet)">Rp {{ number_format($wb->total_amount, 0, ',', '.') }}</td>
                    <td class="text-end">
                        <div class="d-inline-flex gap-1">
                            <form method="POST" action="{{ route('admin.bookings.approve', $wb->id) }}">
                                @csrf
                                <button type="submit" class="btn btn-sm nj-btn-lav px-3"><i class="bi bi-check-lg me-1"></i>Setujui</button>
                            </form>
                            <form method="POST" action="{{ route('admin.bookings.reject', $wb->id) }}" onsubmit="return confirm('Tolak booking ini dan lepas kuota tiket?')">
                                @csrf
                                <button type="submit" class="btn btn-sm nj-btn-outline px-2 text-danger"><i class="bi bi-x-lg"></i></button>
                            </form>
                        </div>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endif

<!-- Financial Summary & Payment Method Breakdown -->
<div class="nj-card p-4 mb-4">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 border-bottom border-2 border-dark pb-2 mb-3">
        <div>
            <h6 class="fw-bold mb-0">Ringkasan Laporan Keuangan</h6>
            <span class="nj-mono small text-secondary" style="font-size:0.72rem">BREAKDOWN PENDAPATAN VERIFIED, BIAYA ADMIN &amp; METODE PEMBAYARAN</span>
        </div>
        <a href="{{ route('admin.reports') }}" class="btn btn-sm nj-btn-outline px-3">Buka Laporan Lengkap &rarr;</a>
    </div>
    <div class="row g-3 align-items-center">
        <div class="col-lg-5">
            <div class="nj-ruled-row d-flex justify-content-between small">
                <span class="nj-mono text-secondary">SUBTOTAL TIKET (PAID)</span>
                <strong>Rp {{ number_format($verifiedSubtotal, 0, ',', '.') }}</strong>
            </div>
            <div class="nj-ruled-row d-flex justify-content-between small">
                <span class="nj-mono text-secondary">PENDAPATAN BIAYA ADMIN</span>
                <strong>Rp {{ number_format($verifiedAdminFee, 0, ',', '.') }}</strong>
            </div>
            <div class="nj-ruled-row d-flex justify-content-between small">
                <span class="nj-mono text-secondary">TOTAL VERIFIED (PAID)</span>
                <strong style="color:var(--nj-violet)">Rp {{ number_format($totalRevenue, 0, ',', '.') }}</strong>
            </div>
            <div class="nj-ruled-row d-flex justify-content-between small">
                <span class="nj-mono text-secondary">MENUNGGU APPROVAL ADMIN</span>
                <strong style="color:#B45309">Rp {{ number_format($waitingRevenue, 0, ',', '.') }}</strong>
            </div>
            <div class="pt-2 d-flex justify-content-between small">
                <span class="nj-mono text-secondary">PENDING / BELUM BAYAR</span>
                <span class="text-secondary fw-semibold">Rp {{ number_format($pendingRevenue, 0, ',', '.') }}</span>
            </div>
        </div>
        <div class="col-lg-7">
            <div class="table-responsive border border-2 border-dark rounded-3 overflow-hidden">
                <table class="table table-sm align-middle mb-0">
                    <thead class="nj-mono small border-bottom border-dark" style="background:var(--nj-paper)">
                        <tr><th>METODE PEMBAYARAN</th><th class="text-end">TRX</th><th class="text-end">SUBTOTAL</th><th class="text-end">ADMIN FEE</th><th class="text-end">TOTAL PAID</th></tr>
                    </thead>
                    <tbody>
                        @forelse ($paymentMethods as $pm)
                        <tr>
                            <td class="small fw-bold">{{ $pm['method'] }}</td>
                            <td class="nj-mono small text-end">{{ $pm['count'] }}</td>
                            <td class="nj-mono small text-end">Rp {{ number_format($pm['subtotal'], 0, ',', '.') }}</td>
                            <td class="nj-mono small text-end">Rp {{ number_format($pm['admin_fee'], 0, ',', '.') }}</td>
                            <td class="nj-mono small fw-bold text-end" style="color:var(--nj-violet)">Rp {{ number_format($pm['total'], 0, ',', '.') }}</td>
                        </tr>
                        @empty
                        <tr><td colspan="5" class="text-center py-3 text-secondary small">Belum ada transaksi Paid.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- Dual Analytics Charts -->
<div class="row g-4 mb-4">
    <div class="col-lg-8">
        <div class="nj-card p-4 h-100">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <div>
                    <h6 class="fw-bold mb-0">Penjualan Tiket vs Sisa Kuota per Konser</h6>
                    <span class="nj-mono small text-secondary" style="font-size:0.72rem">REAL-TIME INVENTORY BREAKDOWN</span>
                </div>
                <span class="nj-badge nj-mono">SOLD vs AVAILABLE</span>
            </div>
            <canvas id="concertChart" height="125"></canvas>
        </div>
    </div>
    <div class="col-lg-4">
        <div class="nj-card p-4 h-100 d-flex flex-column">
            <div class="mb-3">
                <h6 class="fw-bold mb-0">Distribusi per Kategori</h6>
                <span class="nj-mono small text-secondary" style="font-size:0.72rem">TIKET TERJUAL PER JENIS SHOW</span>
            </div>
            <div class="my-auto" style="max-height:230px">
                <canvas id="categoryChart"></canvas>
            </div>
        </div>
    </div>
</div>

<!-- Operational Tables: Recent Bookings + Concert Quota Occupancy -->
<div class="row g-4 mb-4">
    <div class="col-lg-7">
        <div class="nj-card overflow-hidden h-100">
            <div class="p-3 border-bottom border-2 border-dark d-flex justify-content-between align-items-center" style="background:var(--nj-paper)">
                <span class="fw-bold">Transaksi Booking Terbaru</span>
                <a href="{{ route('admin.bookings') }}" class="nj-mono small fw-bold text-dark text-decoration-none">Lihat Semua &rarr;</a>
            </div>
            <div class="table-responsive">
                <table class="table table-sm align-middle mb-0">
                    <thead class="nj-mono small border-bottom border-dark">
                        <tr><th>CODE</th><th>EVENT</th><th>CUSTOMER</th><th>TOTAL</th><th>STATUS</th></tr>
                    </thead>
                    <tbody>
                        @forelse ($recentBookings as $b)
                        <tr>
                            <td class="nj-mono fw-bold small">{{ $b->booking_code }}</td>
                            <td class="small">{{ \Illuminate\Support\Str::limit($b->event->event_name, 22) }}</td>
                            <td class="small">{{ $b->attendee_name }}</td>
                            <td class="small fw-bold" style="color:var(--nj-violet)">Rp {{ number_format($b->total_amount, 0, ',', '.') }}</td>
                            <td>
                                @if ($b->status === 'Paid')
                                    <span class="nj-badge nj-badge-dark">PAID</span>
                                @elseif ($b->status === 'Waiting Approval')
                                    <span class="nj-badge" style="background:#FEF3C7">WAITING</span>
                                @else
                                    <span class="nj-badge">{{ strtoupper($b->status) }}</span>
                                @endif
                            </td>
                        </tr>
                        @empty
                        <tr><td colspan="5" class="text-center py-4 text-secondary">Belum ada transaksi booking.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="col-lg-5">
        <div class="nj-card overflow-hidden h-100">
            <div class="p-3 border-bottom border-2 border-dark d-flex justify-content-between align-items-center" style="background:var(--nj-paper)">
                <span class="fw-bold">Okupansi Kuota Konser</span>
                <a href="{{ route('admin.events') }}" class="nj-mono small fw-bold text-dark text-decoration-none">Kelola &rarr;</a>
            </div>
            <div class="p-3 d-flex flex-column gap-3">
                @foreach ($eventChart->take(5) as $ev)
                <div>
                    <div class="d-flex justify-content-between align-items-center small mb-1">
                        <span class="fw-bold text-truncate me-2">{{ $ev['full_name'] }}</span>
                        <span class="nj-mono fw-bold flex-shrink-0" style="font-size:0.74rem">{{ $ev['pct'] }}% ({{ $ev['sold'] }}/{{ $ev['quota'] }})</span>
                    </div>
                    <div class="progress border border-dark" style="height: 10px; background:#F5F3FF; border-radius:999px">
                        <div class="progress-bar nj-bar-fill" role="progressbar" data-bar-width="{{ $ev['pct'] }}" style="width: 0%; background: linear-gradient(90deg, #C4B5FD, #7C3AED)"></div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </div>
</div>

<!-- Check-In & System Activity Logs -->
<div class="row g-4">
    <div class="col-lg-6">
        <div class="nj-card overflow-hidden h-100">
            <div class="p-3 border-bottom border-2 border-dark d-flex justify-content-between align-items-center" style="background:var(--nj-paper)">
                <span class="fw-bold">Riwayat QR Check-In Terbaru</span>
                <a href="{{ route('officer.checkin') }}" class="nj-mono small fw-bold text-dark text-decoration-none">Buka Scanner &rarr;</a>
            </div>
            <div class="table-responsive">
                <table class="table table-sm align-middle mb-0">
                    <thead class="nj-mono small border-bottom border-dark">
                        <tr><th>TICKET</th><th>ATTENDEE</th><th>EVENT</th><th>TIME</th></tr>
                    </thead>
                    <tbody>
                        @forelse ($recentCheckIns as $ci)
                        <tr>
                            <td class="nj-mono fw-bold small">{{ $ci->eTicket->ticket_code }}</td>
                            <td class="small">{{ $ci->eTicket->attendee_name }}</td>
                            <td class="small">{{ \Illuminate\Support\Str::limit($ci->eTicket->event->event_name, 20) }}</td>
                            <td class="nj-mono small">{{ $ci->checkin_time->format('d/m H:i') }}</td>
                        </tr>
                        @empty
                        <tr><td colspan="4" class="text-center py-3 text-secondary small">Belum ada check-in.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <div class="col-lg-6">
        <div class="nj-card overflow-hidden h-100">
            <div class="p-3 border-bottom border-2 border-dark d-flex justify-content-between align-items-center" style="background:var(--nj-paper)">
                <span class="fw-bold">Audit Activity Logs</span>
                <span class="nj-mono small text-secondary">SYSTEM EVENTS</span>
            </div>
            <div class="p-3">
                @forelse ($recentLogs as $log)
                <div class="nj-ruled-row d-flex justify-content-between align-items-start gap-2">
                    <div>
                        <span class="nj-badge nj-mono me-1" style="font-size:0.65rem">{{ $log->activity }}</span>
                        <span class="small">{{ $log->description }}</span>
                    </div>
                    <span class="nj-mono text-secondary flex-shrink-0" style="font-size:0.7rem">{{ $log->created_at?->format('H:i') }}</span>
                </div>
                @empty
                <div class="text-center py-3 text-secondary small">Belum ada aktivitas tercatat.</div>
                @endforelse
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.3/dist/chart.umd.min.js"></script>
<script>
const eventRows = @json($eventChart);
new Chart(document.getElementById('concertChart'), {
    type: 'bar',
    data: {
        labels: eventRows.map(r => r.name),
        datasets: [
            {
                label: 'Terjual',
                data: eventRows.map(r => r.sold),
                backgroundColor: '#A78BFA',
                borderColor: '#111111',
                borderWidth: 2,
                borderRadius: 6
            },
            {
                label: 'Sisa Kuota',
                data: eventRows.map(r => r.available),
                backgroundColor: '#F5F3FF',
                borderColor: '#111111',
                borderWidth: 1.5,
                borderRadius: 6
            }
        ]
    },
    options: {
        responsive: true,
        plugins: { legend: { position: 'bottom' } },
        scales: { x: { stacked: true }, y: { stacked: true, beginAtZero: true } }
    }
});

const catRows = @json($categoryChart);
new Chart(document.getElementById('categoryChart'), {
    type: 'doughnut',
    data: {
        labels: catRows.map(c => c.name),
        datasets: [{
            data: catRows.map(c => c.sold),
            backgroundColor: ['#7C3AED', '#A78BFA', '#DDD6FE', '#111111'],
            borderColor: '#111111',
            borderWidth: 2
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: { legend: { position: 'bottom' } }
    }
});
</script>
@endpush
