@extends('layouts.app')
@section('title', 'QR Check-In Validation — concerta')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h2 class="nj-wordmark fs-2 mb-0">qr gate validation</h2>
        <span class="nj-mono small text-secondary">TICKET OFFICER CHECK-IN &amp; ANTI-DUPLICATE SCANNER</span>
    </div>
    <span class="nj-badge nj-badge-dark nj-mono">OFFICER: {{ strtoupper(auth()->user()->name) }}</span>
</div>

<div class="row g-4">
    <div class="col-lg-5">
        <div class="nj-card nj-scan-frame p-4 mb-4">
            <div class="d-flex justify-content-between align-items-center mb-2">
                <h5 class="fw-bold mb-0">Scan / Masukkan QR Token Tiket</h5>
                <span class="nj-badge nj-mono d-inline-flex align-items-center gap-1" style="font-size:0.68rem">
                    <span class="rounded-circle d-inline-block" style="width:7px;height:7px;background:#7C3AED;"></span> SCANNER LIVE
                </span>
            </div>
            <div class="nj-scan-frame border border-2 border-dark rounded-3 p-2 mb-3 text-center nj-mono small" style="background:var(--nj-paper); height:44px; display:flex; align-items:center; justify-content:center;">
                <div class="nj-scan-laser" aria-hidden="true"></div>
                <span class="text-secondary" style="font-size:0.72rem; position:relative; z-index:1;">READY TO VERIFY CONCERTA QR PASS</span>
            </div>
            <p class="small text-secondary mb-3">Sistem memverifikasi keaslian token, status pembayaran <code>Paid</code>, dan mencegah penggunaan ulang tiket (<code>Used</code>).</p>

            <form method="POST" action="{{ route('officer.checkin.validate') }}">
                @csrf
                <div class="mb-3">
                    <label class="form-label fw-bold small nj-mono">QR TOKEN / TICKET CODE</label>
                    <input type="text" name="qr_token" id="qrTokenInput" class="form-control border-2 border-dark nj-mono" placeholder="CRT-QR-NJ26-8F91A2C4E7" required autofocus>
                </div>
                <button type="submit" class="btn nj-btn-lav w-100 py-2">Validasi &amp; Check-In Sekarang</button>
            </form>

            @if ($result)
                <div class="mt-4 p-3 rounded-3 border border-2 nj-pop-in {{ $result['ok'] ? 'border-dark' : 'border-danger' }}"
                     style="background: {{ $result['ok'] ? '#F5F3FF' : '#FEF2F2' }}">
                    <div class="d-flex justify-content-between align-items-center mb-1">
                        <span class="nj-badge {{ $result['ok'] ? 'nj-badge-dark' : 'text-danger border-danger' }}">{{ $result['status'] }}</span>
                        <span class="nj-mono small">{{ now()->format('H:i:s') }}</span>
                    </div>
                    <div class="fw-bold small {{ $result['ok'] ? 'text-dark' : 'text-danger' }}">{{ $result['message'] }}</div>
                    @if (! empty($result['ticket']))
                        <div class="small text-secondary mt-1">
                            Event: <strong>{{ $result['ticket']['event_name'] ?? '-' }}</strong><br>
                            Tier: {{ $result['ticket']['ticket_name'] ?? '-' }} &bull; Kode: <code>{{ $result['ticket']['ticket_code'] ?? '-' }}</code>
                        </div>
                    @endif
                </div>
            @endif
        </div>

        <div class="nj-card p-3">
            <div class="nj-mono fw-bold small mb-2">QUICK-FILL TOKEN UNTUK PENGUJIAN:</div>
            <div class="d-flex flex-column gap-2">
                @foreach ($sampleTickets as $st)
                <button type="button" class="btn btn-sm nj-btn-outline text-start d-flex justify-content-between align-items-center"
                        onclick="document.getElementById('qrTokenInput').value='{{ $st->qr_token }}'">
                    <span class="nj-mono" style="font-size:0.74rem">{{ $st->qr_token }}</span>
                    <span class="nj-badge {{ $st->status === 'Valid' ? 'nj-badge-dark' : '' }}">{{ $st->status }}</span>
                </button>
                @endforeach
            </div>
        </div>
    </div>

    <div class="col-lg-7">
        <div class="nj-card overflow-hidden">
            <div class="p-3 border-bottom border-2 border-dark fw-bold d-flex justify-content-between" style="background:var(--nj-paper)">
                <span>Riwayat Check-In Venue Terbaru</span>
                <span class="nj-mono small">{{ $recentChecks->count() }} RECORDS</span>
            </div>
            <div class="table-responsive">
                <table class="table table-sm align-middle mb-0">
                    <thead class="border-bottom border-dark nj-mono small">
                        <tr><th>TICKET</th><th>ATTENDEE</th><th>EVENT</th><th>OFFICER</th><th>TIME</th></tr>
                    </thead>
                    <tbody>
                        @forelse ($recentChecks as $ci)
                        <tr>
                            <td class="nj-mono fw-bold small">{{ $ci->eTicket->ticket_code }}</td>
                            <td class="small">{{ $ci->eTicket->attendee_name }}</td>
                            <td class="small">{{ \Illuminate\Support\Str::limit($ci->eTicket->event->event_name, 26) }}</td>
                            <td class="small">{{ $ci->officer->name }}</td>
                            <td class="nj-mono small">{{ $ci->checkin_time->format('d/m H:i') }}</td>
                        </tr>
                        @empty
                        <tr><td colspan="5" class="text-center py-4 text-secondary">Belum ada aktivitas check-in.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
