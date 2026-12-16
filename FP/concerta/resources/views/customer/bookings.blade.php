@extends('layouts.app')
@section('title', 'My Bookings — concerta')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h2 class="nj-wordmark fs-2 mb-0">my bookings</h2>
        <span class="nj-mono small text-secondary">RIWAYAT TRANSAKSI &amp; STATUS PEMBAYARAN</span>
    </div>
    <div class="d-flex gap-2">
        <a href="{{ route('customer.tickets') }}" class="btn btn-sm nj-btn-lav px-3">Lihat E-Tickets</a>
        <a href="{{ route('home') }}" class="btn btn-sm nj-btn-ink px-3">+ Pesan Konser</a>
    </div>
</div>

<div class="nj-card overflow-hidden">
    <div class="table-responsive">
        <table class="table align-middle mb-0">
            <thead style="background:var(--nj-paper); border-bottom:2px solid #111111">
                <tr class="nj-mono small">
                    <th>BOOKING CODE</th>
                    <th>CONCERT</th>
                    <th>TIER &amp; QTY</th>
                    <th>TOTAL</th>
                    <th>STATUS</th>
                    <th>ACTION</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($bookings as $b)
                <tr>
                    <td class="nj-mono fw-bold">{{ $b->booking_code }}</td>
                    <td>
                        <div class="fw-bold">{{ $b->event->event_name }}</div>
                        <small class="text-secondary">{{ $b->event->event_date->format('d M Y') }} &bull; {{ $b->event->venue }}</small>
                    </td>
                    <td class="small">
                        @foreach ($b->items as $it)
                            <div>{{ $it->ticketCategory->ticket_name }} &times; {{ $it->quantity }}</div>
                        @endforeach
                    </td>
                    <td class="fw-bold" style="color:var(--nj-violet)">Rp {{ number_format($b->total_amount, 0, ',', '.') }}</td>
                    <td>
                        @if ($b->status === 'Paid')
                            <span class="nj-badge nj-badge-dark">PAID</span>
                        @elseif ($b->status === 'Waiting Approval')
                            <span class="nj-badge" style="background:#FEF3C7">WAITING APPROVAL</span>
                        @elseif (in_array($b->status, ['Rejected', 'Cancelled'], true))
                            <span class="nj-badge border-danger text-danger" style="background:#FEF2F2">{{ strtoupper($b->status) }}</span>
                        @else
                            <span class="nj-badge">{{ strtoupper($b->status) }}</span>
                        @endif
                    </td>
                    <td>
                        <a href="{{ route('customer.bookings.show', $b->booking_code) }}" class="btn btn-sm nj-btn-outline px-3">
                            {{ $b->status === 'Pending' ? 'Bayar' : 'Detail' }}
                        </a>
                    </td>
                </tr>
                @empty
                <tr><td colspan="6" class="text-center py-4 text-secondary">Belum ada pemesanan tiket.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
