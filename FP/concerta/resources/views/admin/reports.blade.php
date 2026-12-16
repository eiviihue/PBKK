@extends('layouts.app')
@section('title', 'Financial & Sales Reports — concerta')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
    <div>
        <h2 class="nj-wordmark fs-2 mb-0">financial &amp; sales reports</h2>
        <span class="nj-mono small text-secondary">LAPORAN KEUANGAN, RIWAYAT PEMESANAN, PEMBAYARAN &amp; KEHADIRAN VENUE</span>
    </div>
    <div class="d-flex gap-2">
        <a href="{{ route('admin.reports.pdf', request()->only(['event_id', 'status'])) }}" class="btn btn-sm nj-btn-ink px-3">
            <i class="bi bi-file-earmark-pdf me-1"></i>Download Laporan PDF
        </a>
        <a href="{{ route('admin.reports.csv', request()->only(['event_id', 'status'])) }}" class="btn btn-sm nj-btn-lav px-3">
            <i class="bi bi-file-earmark-spreadsheet me-1"></i>Export CSV / Excel
        </a>
    </div>
</div>

@include('admin._nav')

<!-- Filter Bar -->
<form method="GET" action="{{ route('admin.reports') }}" class="nj-card p-3 mb-4">
    <div class="row g-2 align-items-end">
        <div class="col-md-5">
            <label class="form-label nj-mono small fw-bold mb-1">FILTER KONSER</label>
            <select name="event_id" class="form-select form-select-sm border-2 border-dark">
                <option value="0">Semua Konser ({{ $events->count() }})</option>
                @foreach ($events as $ev)
                    <option value="{{ $ev->id }}" {{ $eventId === (int) $ev->id ? 'selected' : '' }}>{{ $ev->event_name }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-4">
            <label class="form-label nj-mono small fw-bold mb-1">FILTER STATUS TRANSAKSI</label>
            <select name="status" class="form-select form-select-sm border-2 border-dark">
                <option value="">Semua Status</option>
                @foreach (['Paid', 'Waiting Approval', 'Pending', 'Rejected', 'Cancelled'] as $st)
                    <option value="{{ $st }}" {{ $statusFilter === $st ? 'selected' : '' }}>{{ $st }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-3 d-flex gap-2">
            <button type="submit" class="btn btn-sm nj-btn-ink w-100">Terapkan Filter</button>
            @if ($eventId > 0 || $statusFilter !== '')
                <a href="{{ route('admin.reports') }}" class="btn btn-sm nj-btn-outline">Reset</a>
            @endif
        </div>
    </div>
</form>

<!-- Financial KPI Cards -->
<div class="row g-3 mb-4">
    <div class="col-lg-3 col-md-6">
        <div class="nj-card p-3 h-100" style="background:var(--nj-grad-soft)">
            <div class="nj-mono small fw-bold" style="font-size:0.7rem">PENDAPATAN VERIFIED (PAID)</div>
            <div class="fs-4 fw-bold mt-1">Rp {{ number_format($summary['verified_revenue'], 0, ',', '.') }}</div>
            <div class="nj-mono mt-1" style="font-size:0.7rem">{{ $summary['paid_count'] }} TRANSAKSI PAID</div>
        </div>
    </div>
    <div class="col-lg-3 col-md-6">
        <div class="nj-card p-3 h-100" style="background:#FFFBEB">
            <div class="nj-mono small text-secondary" style="font-size:0.7rem">MENUNGGU APPROVAL ADMIN</div>
            <div class="fs-4 fw-bold mt-1">Rp {{ number_format($summary['waiting_revenue'], 0, ',', '.') }}</div>
            <div class="nj-mono text-secondary mt-1" style="font-size:0.7rem">{{ $summary['waiting_count'] }} ORDER PERLU REVIEW</div>
        </div>
    </div>
    <div class="col-lg-3 col-md-6">
        <div class="nj-card p-3 h-100">
            <div class="nj-mono small text-secondary" style="font-size:0.7rem">SUBTOTAL + BIAYA ADMIN (PAID)</div>
            <div class="fs-5 fw-bold mt-1">Rp {{ number_format($summary['verified_subtotal'], 0, ',', '.') }}</div>
            <div class="nj-mono text-secondary mt-1" style="font-size:0.7rem">+ ADMIN FEE Rp {{ number_format($summary['verified_admin_fee'], 0, ',', '.') }}</div>
        </div>
    </div>
    <div class="col-lg-3 col-md-6">
        <div class="nj-card p-3 h-100">
            <div class="nj-mono small text-secondary" style="font-size:0.7rem">TIKET TERJUAL &amp; CHECK-IN</div>
            <div class="fs-4 fw-bold mt-1">{{ number_format($summary['tickets_sold']) }} <span class="fs-6 text-secondary">/ {{ number_format($summary['total_quota']) }}</span></div>
            <div class="nj-mono text-secondary mt-1" style="font-size:0.7rem">OKUPANSI {{ $summary['occupancy_pct'] }}% &bull; {{ $summary['total_checkins'] }} CHECK-IN</div>
        </div>
    </div>
</div>

<!-- 1. Rekap Pembayaran per Metode -->
<div class="nj-card overflow-hidden mb-4">
    <div class="p-3 border-bottom border-2 border-dark fw-bold d-flex justify-content-between" style="background:var(--nj-paper)">
        <span>1. Ringkasan Pendapatan per Metode Pembayaran (Verified Paid)</span>
        <span class="nj-mono small text-secondary">{{ count($paymentMethods) }} METODE</span>
    </div>
    <div class="table-responsive">
        <table class="table table-sm align-middle mb-0">
            <thead class="nj-mono small border-bottom border-dark">
                <tr><th>METODE PEMBAYARAN</th><th class="text-end">JUMLAH TRX</th><th class="text-end">SUBTOTAL TIKET</th><th class="text-end">BIAYA ADMIN</th><th class="text-end">TOTAL PENDAPATAN</th></tr>
            </thead>
            <tbody>
                @forelse ($paymentMethods as $pm)
                <tr>
                    <td class="fw-bold">{{ $pm['method'] }}</td>
                    <td class="nj-mono text-end">{{ $pm['count'] }}</td>
                    <td class="nj-mono text-end">Rp {{ number_format($pm['subtotal'], 0, ',', '.') }}</td>
                    <td class="nj-mono text-end">Rp {{ number_format($pm['admin_fee'], 0, ',', '.') }}</td>
                    <td class="nj-mono fw-bold text-end" style="color:var(--nj-violet)">Rp {{ number_format($pm['total'], 0, ',', '.') }}</td>
                </tr>
                @empty
                <tr><td colspan="5" class="text-center py-3 text-secondary">Belum ada transaksi berstatus Paid.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<!-- 2. Rekap Penjualan per Konser -->
<div class="nj-card overflow-hidden mb-4">
    <div class="p-3 border-bottom border-2 border-dark fw-bold" style="background:var(--nj-paper)">2. Rekap Penjualan &amp; Pendapatan per Konser</div>
    <div class="table-responsive">
        <table class="table align-middle mb-0">
            <thead class="nj-mono small border-bottom border-dark">
                <tr><th>EVENT</th><th>CATEGORY</th><th class="text-end">QUOTA</th><th class="text-end">SOLD</th><th class="text-end">AVAILABLE</th><th class="text-end">PAID REVENUE</th></tr>
            </thead>
            <tbody>
                @foreach ($events as $ev)
                @php
                    $quota = (int) $ev->ticketCategories->sum('quota');
                    $sold  = (int) $ev->ticketCategories->sum('sold_qty');
                    $avail = (int) $ev->ticketCategories->sum(fn($t) => $t->available);
                    $rev   = (int) $ev->bookings->where('status', 'Paid')->sum('total_amount');
                @endphp
                <tr>
                    <td class="fw-bold">{{ $ev->event_name }}</td>
                    <td><span class="nj-badge">{{ $ev->category->category_name }}</span></td>
                    <td class="nj-mono text-end">{{ number_format($quota) }}</td>
                    <td class="nj-mono fw-bold text-end">{{ number_format($sold) }}</td>
                    <td class="nj-mono text-end">{{ number_format($avail) }}</td>
                    <td class="fw-bold text-end" style="color:var(--nj-violet)">Rp {{ number_format($rev, 0, ',', '.') }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>

<!-- 3. Riwayat Pemesanan & Pembayaran Lengkap (Financial Ledger) -->
<div class="nj-card overflow-hidden mb-4">
    <div class="p-3 border-bottom border-2 border-dark fw-bold d-flex justify-content-between align-items-center" style="background:var(--nj-paper)">
        <span>3. Riwayat Pemesanan &amp; Pembayaran Lengkap (Financial Ledger)</span>
        <span class="nj-mono small text-secondary">{{ $bookings->count() }} TRANSAKSI</span>
    </div>
    <div class="table-responsive">
        <table class="table table-sm align-middle mb-0">
            <thead class="nj-mono small border-bottom border-dark">
                <tr>
                    <th>BOOKING / TGL</th>
                    <th>CUSTOMER</th>
                    <th>KONSER &amp; TIER</th>
                    <th>METODE &amp; REF BAYAR</th>
                    <th class="text-end">SUBTOTAL</th>
                    <th class="text-end">ADMIN</th>
                    <th class="text-end">TOTAL</th>
                    <th>STATUS</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($bookings as $b)
                <tr>
                    <td class="nj-mono small">
                        <strong>{{ $b->booking_code }}</strong>
                        <div class="text-secondary" style="font-size:0.68rem">{{ $b->booking_date->format('d/m/Y H:i') }}</div>
                    </td>
                    <td class="small">
                        <strong>{{ $b->attendee_name }}</strong>
                        <div class="text-secondary" style="font-size:0.72rem">{{ $b->attendee_email }}</div>
                    </td>
                    <td class="small">
                        <div class="fw-semibold">{{ \Illuminate\Support\Str::limit($b->event->event_name ?? '-', 26) }}</div>
                        @foreach ($b->items as $it)
                            <div class="text-secondary" style="font-size:0.7rem">{{ $it->ticketCategory->ticket_name }} &times; {{ $it->quantity }}</div>
                        @endforeach
                    </td>
                    <td class="small">
                        <div>{{ $b->latestPayment?->payment_method ?? '-' }}</div>
                        <div class="nj-mono text-secondary" style="font-size:0.68rem">{{ $b->latestPayment?->payment_reference ?? '-' }}</div>
                        @if ($b->latestPayment?->paid_at)
                            <div class="nj-mono text-secondary" style="font-size:0.66rem">Bayar: {{ $b->latestPayment->paid_at->format('d/m H:i') }}</div>
                        @endif
                    </td>
                    <td class="nj-mono small text-end">Rp {{ number_format($b->subtotal, 0, ',', '.') }}</td>
                    <td class="nj-mono small text-end">Rp {{ number_format($b->admin_fee, 0, ',', '.') }}</td>
                    <td class="nj-mono small fw-bold text-end" style="color:var(--nj-violet)">Rp {{ number_format($b->total_amount, 0, ',', '.') }}</td>
                    <td>
                        @if ($b->status === 'Paid')
                            <span class="nj-badge nj-badge-dark">PAID</span>
                        @elseif ($b->status === 'Waiting Approval')
                            <span class="nj-badge" style="background:#FEF3C7">WAITING</span>
                        @elseif (in_array($b->status, ['Rejected', 'Cancelled'], true))
                            <span class="nj-badge border-danger text-danger" style="background:#FEF2F2">{{ strtoupper($b->status) }}</span>
                        @else
                            <span class="nj-badge">{{ strtoupper($b->status) }}</span>
                        @endif
                    </td>
                </tr>
                @empty
                <tr><td colspan="8" class="text-center py-4 text-secondary">Belum ada riwayat pemesanan pada filter ini.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<!-- 4. Rekap Kehadiran Check-In Venue -->
<div class="nj-card overflow-hidden">
    <div class="p-3 border-bottom border-2 border-dark fw-bold" style="background:var(--nj-paper)">4. Rekap Kehadiran Check-In Venue</div>
    <div class="table-responsive">
        <table class="table table-sm align-middle mb-0">
            <thead class="nj-mono small border-bottom border-dark">
                <tr><th>TICKET CODE</th><th>ATTENDEE</th><th>EVENT</th><th>OFFICER</th><th>CHECK-IN TIME</th></tr>
            </thead>
            <tbody>
                @forelse ($checkIns as $ci)
                <tr>
                    <td class="nj-mono fw-bold small">{{ $ci->eTicket->ticket_code }}</td>
                    <td class="small">{{ $ci->eTicket->attendee_name }}</td>
                    <td class="small">{{ $ci->eTicket->event->event_name }}</td>
                    <td class="small">{{ $ci->officer->name }}</td>
                    <td class="nj-mono small">{{ $ci->checkin_time->format('d M Y H:i:s') }}</td>
                </tr>
                @empty
                <tr><td colspan="5" class="text-center py-3 text-secondary">Belum ada data check-in.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
