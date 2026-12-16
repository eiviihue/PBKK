@extends('layouts.app')
@section('title', 'Payment ' . $booking->booking_code . ' — concerta')

@section('content')
<div class="mb-3">
    <a href="{{ route('customer.bookings') }}" class="btn btn-sm nj-btn-outline px-3">&larr; Semua Booking</a>
</div>

<div class="row g-4">
    <div class="col-lg-7">
        <div class="nj-card p-4">
            <div class="d-flex justify-content-between align-items-center border-bottom border-2 border-dark pb-3 mb-3">
                <div>
                    <div class="nj-mono small text-secondary">BOOKING RECEIPT</div>
                    <h4 class="nj-mono fw-bold mb-0">{{ $booking->booking_code }}</h4>
                </div>
                @php
                    $badgeStyle = match ($booking->status) {
                        'Paid'             => 'nj-badge-dark',
                        'Waiting Approval' => 'border-warning text-dark',
                        'Rejected', 'Cancelled' => 'border-danger text-danger',
                        default            => '',
                    };
                @endphp
                <span class="nj-badge {{ $badgeStyle }}" @if($booking->status === 'Waiting Approval') style="background:#FEF3C7" @endif>{{ strtoupper($booking->status) }}</span>
            </div>

            <div class="d-flex gap-3 align-items-center mb-4 p-3 rounded-3 border border-2 border-dark" style="background:var(--nj-paper)">
                <img src="/uploads/posters/{{ $booking->event->poster }}" width="90" height="68" class="rounded border border-2 border-dark object-fit-cover" style="object-position:center 20%" alt="Poster">
                <div>
                    <div class="fw-bold">{{ $booking->event->event_name }}</div>
                    <div class="small text-secondary">{{ $booking->event->event_date->format('D, d M Y') }} &bull; {{ $booking->event->venue }}</div>
                </div>
            </div>

            <div class="nj-ruled-row d-flex justify-content-between small">
                <span class="nj-mono text-secondary">PEMESAN</span>
                <strong>{{ $booking->attendee_name }} ({{ $booking->attendee_email }})</strong>
            </div>
            @foreach ($booking->items as $it)
            <div class="nj-ruled-row d-flex justify-content-between small">
                <span>{{ $it->ticketCategory->ticket_name }} &times; {{ $it->quantity }}</span>
                <span class="nj-mono">Rp {{ number_format($it->subtotal, 0, ',', '.') }}</span>
            </div>
            @endforeach
            <div class="nj-ruled-row d-flex justify-content-between small">
                <span>Biaya Layanan Admin</span>
                <span class="nj-mono">Rp {{ number_format($booking->admin_fee, 0, ',', '.') }}</span>
            </div>
            <div class="pt-3 d-flex justify-content-between fs-5 fw-bold">
                <span>TOTAL PEMBAYARAN</span>
                <span style="color:var(--nj-violet)">Rp {{ number_format($booking->total_amount, 0, ',', '.') }}</span>
            </div>
        </div>
    </div>

    <div class="col-lg-5">
        <div class="nj-card p-4">
            <h5 class="nj-wordmark fs-4 mb-2">payment gateway</h5>
            <div class="nj-mono small text-secondary mb-3">REF: {{ $booking->latestPayment?->payment_reference }}</div>

            <div class="p-3 rounded-3 border border-2 border-dark mb-3" style="background:var(--nj-paper)">
                <div class="small"><strong>Metode:</strong> {{ $booking->latestPayment?->payment_method }}</div>
                <div class="small"><strong>Status Bayar:</strong> {{ $booking->latestPayment?->payment_status }}</div>
                @if ($booking->status === 'Pending' && $booking->expired_at)
                    <div class="small text-danger mt-1"><strong>Batas Bayar:</strong> {{ $booking->expired_at->format('d M Y H:i') }}</div>
                @endif
            </div>

            @if ($booking->status === 'Pending')
                <div class="small text-secondary mb-3">
                    <i class="bi bi-shield-check me-1 text-dark"></i>Setelah pembayaran dikonfirmasi, Admin CONCERTA akan memverifikasi pesanan Anda terlebih dahulu sebelum E-Ticket diterbitkan.
                </div>
                <form method="POST" action="{{ route('customer.bookings.pay', $booking->booking_code) }}" class="mb-2">
                    @csrf
                    <button type="submit" class="btn nj-btn-lav w-100 py-2">Konfirmasi Bayar &amp; Ajukan Persetujuan Admin</button>
                </form>
                <form method="POST" action="{{ route('customer.bookings.cancel', $booking->booking_code) }}">
                    @csrf
                    <button type="submit" class="btn nj-btn-outline w-100 btn-sm py-2 text-danger">Batalkan Booking &amp; Lepas Stok</button>
                </form>
            @elseif ($booking->status === 'Waiting Approval')
                <div class="p-3 rounded-3 border border-2 border-dark mb-3 small nj-pop-in" style="background:#FEF3C7">
                    <div class="fw-bold mb-1"><i class="bi bi-hourglass-split me-1"></i>Menunggu Persetujuan Admin</div>
                    <div>Pembayaran Anda telah tercatat pada {{ $booking->latestPayment?->paid_at?->format('d M Y H:i') }}. Kuota tiket Anda tetap terkunci aman; E-Ticket ID Card + QR Code akan otomatis terbit segera setelah Admin menyetujui pesanan ini.</div>
                </div>
                <a href="{{ route('customer.bookings') }}" class="btn nj-btn-outline w-100 py-2">Kembali ke Daftar Booking</a>
            @elseif ($booking->status === 'Paid')
                <div class="alert border-2 border-dark mb-3 small fw-bold" style="background:#F5F3FF">
                    <i class="bi bi-check-circle-fill me-1" style="color:var(--nj-violet)"></i>
                    Disetujui Admin &amp; terverifikasi pada {{ $booking->latestPayment?->paid_at?->format('d M Y H:i') }}.
                </div>
                <a href="{{ route('customer.tickets') }}" class="btn nj-btn-ink w-100 py-2">Buka E-Ticket ID Card &amp; QR Code</a>
            @elseif ($booking->status === 'Rejected')
                <div class="p-3 rounded-3 border border-2 border-danger mb-3 small text-danger" style="background:#FEF2F2">
                    <div class="fw-bold mb-1"><i class="bi bi-x-octagon-fill me-1"></i>Pemesanan Ditolak Admin</div>
                    <div>Pemesanan ini ditolak oleh Admin dan kuota tiket telah dilepas kembali.</div>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection
