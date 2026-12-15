@extends('layouts.app')
@section('title', 'E-Ticket Identification Cards — concerta')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h2 class="nj-wordmark fs-2 mb-0">my e-tickets</h2>
        <span class="nj-mono small text-secondary">OFFICIAL CONCERTA IDENTIFICATION CARD &amp; QR PASS</span>
    </div>
    <a href="{{ route('home') }}" class="btn btn-sm nj-btn-ink px-3">+ Cari Konser Lain</a>
</div>

@if ($tickets->isEmpty())
    <div class="nj-card p-5 text-center">
        <h5 class="fw-bold">Belum ada E-Ticket diterbitkan</h5>
        <p class="small text-secondary">Pesan tiket konser dan selesaikan pembayaran untuk menerbitkan E-Ticket ID Card.</p>
        <a href="{{ route('home') }}" class="btn nj-btn-lav btn-sm px-4">Lihat Jadwal Konser</a>
    </div>
@else
    <div class="row g-4">
        @foreach ($tickets as $t)
        <div class="col-lg-6" data-reveal style="--reveal-delay: {{ $loop->index * 80 }}ms">
            <!-- Signature NewJeans Identification Card Style E-Ticket with 3D Holographic Tilt -->
            <div class="nj-id-card nj-tilt">
                <div class="nj-id-header d-flex justify-content-between align-items-center">
                    <div class="d-flex align-items-center gap-2">
                        <span class="nj-wordmark fs-5">Team concerta</span>
                        <span class="nj-badge {{ $t->status === 'Valid' ? 'nj-badge-dark' : '' }}">{{ strtoupper($t->status) }}</span>
                    </div>
                    <div class="text-end nj-mono" style="font-size:0.7rem">
                        <div class="fw-bold">IDENTIFICATION CARD</div>
                        <div>NO. {{ $t->ticket_code }}</div>
                    </div>
                </div>

                <div class="p-3 p-md-4">
                    <div class="row g-3 align-items-center">
                        <div class="col-sm-4 text-center">
                            <img src="/uploads/posters/{{ $t->event->poster }}" alt="{{ $t->event->event_name }}"
                                 class="w-100 rounded-3 border border-2 border-dark object-fit-cover mb-2" height="105" style="object-position:center 20%">
                            <div class="nj-qr-box d-inline-block p-1 border border-2 border-dark rounded-2 bg-white">
                                {!! \App\Support\QrCodeSvg::make($t->qr_token, 118) !!}
                            </div>
                        </div>
                        <div class="col-sm-8">
                            <div class="nj-badge mb-2">{{ $t->bookingItem->ticketCategory->ticket_name }}</div>
                            <h5 class="fw-bold mb-2 lh-sm">{{ $t->event->event_name }}</h5>

                            <div class="nj-ruled-row d-flex justify-content-between small">
                                <span class="nj-mono text-secondary">HOLDER</span>
                                <strong>{{ $t->attendee_name }}</strong>
                            </div>
                            <div class="nj-ruled-row d-flex justify-content-between small">
                                <span class="nj-mono text-secondary">DATE</span>
                                <strong>{{ $t->event->event_date->format('d M Y') }} ({{ $t->event->start_time }})</strong>
                            </div>
                            <div class="nj-ruled-row d-flex justify-content-between small">
                                <span class="nj-mono text-secondary">VENUE</span>
                                <strong>{{ $t->event->venue }}</strong>
                            </div>
                            <div class="pt-2 small">
                                <span class="nj-mono text-secondary">QR TOKEN:</span>
                                <code class="fw-bold text-dark">{{ $t->qr_token }}</code>
                            </div>

                            <div class="mt-3 d-flex gap-2">
                                <a href="{{ route('customer.tickets.pdf', $t->ticket_code) }}" class="btn btn-sm nj-btn-ink px-3">
                                    <i class="bi bi-file-earmark-pdf me-1"></i>Download PDF
                                </a>
                                <a href="{{ route('customer.bookings.show', $t->booking->booking_code) }}" class="btn btn-sm nj-btn-outline px-3">
                                    Invoice
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        @endforeach
    </div>
@endif
@endsection
