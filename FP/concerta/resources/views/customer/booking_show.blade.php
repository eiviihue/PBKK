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
                <span class="nj-badge {{ $booking->status === 'Paid' ? 'nj-badge-dark' : '' }}">{{ strtoupper($booking->status) }}</span>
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
                <div class="small"><strong>Status:</strong> {{ $booking->latestPayment?->payment_status }}</div>
                @if ($booking->status === 'Pending' && $booking->expired_at)
                    <div class="small text-danger mt-1"><strong>Batas Bayar:</strong> {{ $booking->expired_at->format('d M Y H:i') }}</div>
                @endif
            </div>

            @if ($booking->status === 'Pending')
                <form method="POST" action="{{ route('customer.bookings.pay', $booking->booking_code) }}" class="mb-2">
                    @csrf
                    <button type="submit" class="btn nj-btn-lav w-100 py-2">Konfirmasi Bayar Sekarang (Terbitkan E-Ticket)</button>
                </form>
                <form method="POST" action="{{ route('customer.bookings.cancel', $booking->booking_code) }}">
                    @csrf
                    <button type="submit" class="btn nj-btn-outline w-100 btn-sm py-2 text-danger">Batalkan Booking &amp; Lepas Stok</button>
                </form>
            @elseif ($booking->status === 'Paid')
                <div class="alert border-2 border-dark mb-3 small fw-bold" style="background:#F5F3FF">
                    <i class="bi bi-check-circle-fill me-1" style="color:var(--nj-violet)"></i>
                    Pembayaran terverifikasi pada {{ $booking->latestPayment?->paid_at?->format('d M Y H:i') }}.
                </div>
                <a href="{{ route('customer.tickets') }}" class="btn nj-btn-ink w-100 py-2">Buka E-Ticket ID Card &amp; QR Code</a>
            @endif
        </div>
    </div>
</div>
@endsection
