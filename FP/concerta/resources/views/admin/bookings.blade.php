@extends('layouts.app')
@section('title', 'Bookings & Approval — concerta')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
    <div>
        <h2 class="nj-wordmark fs-2 mb-0">bookings &amp; approval</h2>
        <span class="nj-mono small text-secondary">PERSETUJUAN PEMESANAN TIKET &amp; VERIFIKASI PEMBAYARAN</span>
    </div>
    @if ($counts['waiting'] > 0)
        <span class="nj-badge nj-mono px-3 py-2" style="background:#FEF3C7">{{ $counts['waiting'] }} MENUNGGU PERSETUJUAN ADMIN</span>
    @endif
</div>

@include('admin._nav')

<!-- Filter Folder Tabs -->
<div class="d-flex flex-wrap gap-2 mb-3">
    <a href="{{ route('admin.bookings') }}" class="nj-folder-tab {{ $statusFilter === '' ? 'active' : '' }}">Semua ({{ $counts['all'] }})</a>
    <a href="{{ route('admin.bookings', ['status' => 'Waiting Approval']) }}" class="nj-folder-tab {{ $statusFilter === 'Waiting Approval' ? 'active' : '' }}">
        <i class="bi bi-hourglass-split"></i> Menunggu Approval ({{ $counts['waiting'] }})
    </a>
    <a href="{{ route('admin.bookings', ['status' => 'Paid']) }}" class="nj-folder-tab {{ $statusFilter === 'Paid' ? 'active' : '' }}">Disetujui / Paid ({{ $counts['paid'] }})</a>
    <a href="{{ route('admin.bookings', ['status' => 'Pending']) }}" class="nj-folder-tab {{ $statusFilter === 'Pending' ? 'active' : '' }}">Belum Bayar ({{ $counts['pending'] }})</a>
    <a href="{{ route('admin.bookings', ['status' => 'Rejected']) }}" class="nj-folder-tab {{ $statusFilter === 'Rejected' ? 'active' : '' }}">Ditolak / Batal ({{ $counts['rejected'] }})</a>
</div>

<div class="nj-card overflow-hidden">
    <div class="table-responsive">
        <table class="table align-middle mb-0">
            <thead style="background:var(--nj-paper); border-bottom:2px solid #111111" class="nj-mono small">
                <tr>
                    <th>BOOKING CODE</th>
                    <th>CUSTOMER</th>
                    <th>EVENT &amp; TIER</th>
                    <th>PAYMENT</th>
                    <th>TOTAL</th>
                    <th>STATUS</th>
                    <th class="text-end">AKSI ADMIN</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($bookings as $b)
                <tr>
                    <td class="nj-mono fw-bold small">
                        {{ $b->booking_code }}
                        <div class="text-secondary fw-normal" style="font-size:0.7rem">{{ $b->booking_date->format('d/m/Y H:i') }}</div>
                    </td>
                    <td class="small">
                        <strong>{{ $b->attendee_name }}</strong>
                        <div class="text-secondary">{{ $b->attendee_email }}</div>
                    </td>
                    <td class="small">
                        <div class="fw-semibold">{{ $b->event->event_name }}</div>
                        @foreach ($b->items as $it)
                            <div class="text-secondary" style="font-size:0.74rem">{{ $it->ticketCategory->ticket_name }} &times; {{ $it->quantity }}</div>
                        @endforeach
                    </td>
                    <td class="small">
                        <div>{{ $b->latestPayment?->payment_method ?? '-' }}</div>
                        <div class="nj-mono text-secondary" style="font-size:0.7rem">{{ $b->latestPayment?->payment_reference ?? '-' }}</div>
                    </td>
                    <td class="fw-bold small" style="color:var(--nj-violet)">
                        Rp {{ number_format($b->total_amount, 0, ',', '.') }}
                        <div class="nj-mono text-secondary fw-normal" style="font-size:0.68rem">Sub Rp {{ number_format($b->subtotal, 0, ',', '.') }}</div>
                    </td>
                    <td>
                        @if ($b->status === 'Paid')
                            <span class="nj-badge nj-badge-dark">PAID ({{ $b->eTickets->count() }} TKT)</span>
                        @elseif ($b->status === 'Waiting Approval')
                            <span class="nj-badge" style="background:#FEF3C7">WAITING APPROVAL</span>
                        @elseif (in_array($b->status, ['Rejected', 'Cancelled'], true))
                            <span class="nj-badge border-danger text-danger" style="background:#FEF2F2">{{ strtoupper($b->status) }}</span>
                        @else
                            <span class="nj-badge">{{ strtoupper($b->status) }}</span>
                        @endif
                    </td>
                    <td class="text-end">
                        @if (in_array($b->status, ['Waiting Approval', 'Pending'], true))
                            <div class="d-inline-flex gap-1">
                                <form method="POST" action="{{ route('admin.bookings.approve', $b->id) }}">
                                    @csrf
                                    <button type="submit" class="btn btn-sm nj-btn-lav px-3" title="Setujui & Terbitkan E-Ticket">
                                        <i class="bi bi-check-lg me-1"></i>Setujui
                                    </button>
                                </form>
                                <form method="POST" action="{{ route('admin.bookings.reject', $b->id) }}" onsubmit="return confirm('Tolak booking ini dan lepas kuota tiket?')">
                                    @csrf
                                    <button type="submit" class="btn btn-sm nj-btn-outline px-2 text-danger" title="Tolak & Lepas Stok">
                                        <i class="bi bi-x-lg"></i>
                                    </button>
                                </form>
                            </div>
                        @elseif ($b->status === 'Paid' && $b->eTickets->isNotEmpty())
                            <a href="{{ route('customer.tickets.pdf', $b->eTickets->first()->ticket_code) }}" class="btn btn-sm nj-btn-outline px-2" title="Download E-Ticket PDF">
                                <i class="bi bi-file-earmark-pdf"></i> PDF
                            </a>
                        @else
                            <span class="nj-mono small text-secondary">-</span>
                        @endif
                    </td>
                </tr>
                @empty
                <tr><td colspan="7" class="text-center py-4 text-secondary">Tidak ada data booking pada filter ini.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
