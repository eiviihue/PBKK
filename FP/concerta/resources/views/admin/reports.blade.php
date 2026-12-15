@extends('layouts.app')
@section('title', 'Reports & Exports — concerta')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
    <h2 class="nj-wordmark fs-2 mb-0">sales &amp; attendance reports</h2>
    <div class="d-flex gap-2">
        <a href="{{ route('admin.reports.pdf') }}" class="btn btn-sm nj-btn-ink px-3"><i class="bi bi-file-earmark-pdf me-1"></i>Download PDF</a>
        <a href="{{ route('admin.reports.csv') }}" class="btn btn-sm nj-btn-lav px-3"><i class="bi bi-file-earmark-spreadsheet me-1"></i>Export CSV / Excel</a>
    </div>
</div>

@include('admin._nav')

<div class="nj-card overflow-hidden mb-4">
    <div class="p-3 border-bottom border-2 border-dark fw-bold" style="background:var(--nj-paper)">Rekap Penjualan per Konser</div>
    <div class="table-responsive">
        <table class="table align-middle mb-0">
            <thead class="nj-mono small border-bottom border-dark">
                <tr><th>EVENT</th><th>CATEGORY</th><th>QUOTA</th><th>SOLD</th><th>AVAILABLE</th><th>PAID REVENUE</th></tr>
            </thead>
            <tbody>
                @foreach ($events as $ev)
                @php
                    $quota = (int) $ev->ticketCategories->sum('quota');
                    $sold  = (int) $ev->ticketCategories->sum('sold_qty');
                    $avail = (int) $ev->ticketCategories->sum(fn($t) => $t->available);
                    $rev   = (int) $ev->bookings->sum('total_amount');
                @endphp
                <tr>
                    <td class="fw-bold">{{ $ev->event_name }}</td>
                    <td><span class="nj-badge">{{ $ev->category->category_name }}</span></td>
                    <td class="nj-mono">{{ $quota }}</td>
                    <td class="nj-mono fw-bold">{{ $sold }}</td>
                    <td class="nj-mono">{{ $avail }}</td>
                    <td class="fw-bold" style="color:var(--nj-violet)">Rp {{ number_format($rev, 0, ',', '.') }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>

<div class="nj-card overflow-hidden">
    <div class="p-3 border-bottom border-2 border-dark fw-bold" style="background:var(--nj-paper)">Rekap Kehadiran Check-In Venue</div>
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
