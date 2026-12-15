@extends('layouts.app')
@section('title', 'Bookings & Payments — concerta')

@section('content')
<h2 class="nj-wordmark fs-2 mb-3">bookings &amp; payments</h2>
@include('admin._nav')

<div class="nj-card overflow-hidden">
    <div class="table-responsive">
        <table class="table align-middle mb-0">
            <thead style="background:var(--nj-paper); border-bottom:2px solid #111111" class="nj-mono small">
                <tr><th>BOOKING CODE</th><th>CUSTOMER</th><th>EVENT</th><th>METHOD</th><th>TOTAL</th><th>STATUS</th><th>E-TICKETS</th></tr>
            </thead>
            <tbody>
                @foreach ($bookings as $b)
                <tr>
                    <td class="nj-mono fw-bold small">{{ $b->booking_code }}</td>
                    <td class="small">{{ $b->attendee_name }}<br><span class="text-secondary">{{ $b->attendee_email }}</span></td>
                    <td class="small fw-semibold">{{ $b->event->event_name }}</td>
                    <td class="small">{{ $b->latestPayment?->payment_method ?? '-' }}</td>
                    <td class="fw-bold small" style="color:var(--nj-violet)">Rp {{ number_format($b->total_amount, 0, ',', '.') }}</td>
                    <td><span class="nj-badge {{ $b->status === 'Paid' ? 'nj-badge-dark' : '' }}">{{ strtoupper($b->status) }}</span></td>
                    <td class="nj-mono small">{{ $b->eTickets->count() }} tiket</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection
