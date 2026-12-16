@extends('layouts.app')
@section('title', 'QR Check-In Validation — concerta')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
    <div>
        <h2 class="nj-wordmark fs-2 mb-0">qr gate validation</h2>
        <span class="nj-mono small text-secondary">LIVE CAMERA QR SCANNER &amp; ANTI-DUPLICATE CHECK-IN</span>
    </div>
    <span class="nj-badge nj-badge-dark nj-mono">OFFICER: {{ strtoupper(auth()->user()->name) }}</span>
</div>

<div class="row g-4">
    <div class="col-lg-5">
        <!-- Real Live Camera QR Scanner Card -->
        <div class="nj-card p-4 mb-4">
            <div class="d-flex justify-content-between align-items-center mb-2">
                <h5 class="fw-bold mb-0"><i class="bi bi-camera-video me-1"></i>Kamera QR Scanner</h5>
                <span id="camStatusBadge" class="nj-badge nj-mono d-inline-flex align-items-center gap-1" style="font-size:0.68rem">
                    <span id="camDot" class="rounded-circle d-inline-block" style="width:7px;height:7px;background:#6B7280;"></span>
                    <span id="camStatusText">CAMERA OFF</span>
                </span>
            </div>
            <p class="small text-secondary mb-3">
                Klik tombol di bawah untuk meminta izin kamera dan memindai langsung QR Code dari E-Ticket ID Card / PDF pengunjung.
            </p>

            <!-- Live Camera Viewfinder -->
            <div class="nj-scan-frame border border-2 border-dark rounded-3 mb-3 position-relative overflow-hidden"
                 style="background:#111111; min-height: 230px;">
                <div id="qrReader" style="width:100%;"></div>
                <div id="qrPlaceholder" class="d-flex flex-column align-items-center justify-content-center text-white text-center p-4" style="min-height:230px;">
                    <i class="bi bi-qr-code-scan fs-1 mb-2" style="color:var(--nj-lav)"></i>
                    <div class="nj-mono small fw-bold">KAMERA BELUM AKTIF</div>
                    <div class="small text-secondary mt-1">Tekan "Buka Kamera" lalu klik Allow pada prompt izin browser.</div>
                </div>
                <div id="camLaser" class="nj-scan-laser d-none" aria-hidden="true"></div>
            </div>

            <!-- Camera Controls -->
            <div class="row g-2 mb-2">
                <div class="col-7">
                    <button type="button" id="btnStartCam" class="btn nj-btn-lav w-100 btn-sm py-2">
                        <i class="bi bi-camera-fill me-1"></i>Buka Kamera &amp; Scan QR
                    </button>
                </div>
                <div class="col-5">
                    <button type="button" id="btnStopCam" class="btn nj-btn-outline w-100 btn-sm py-2" disabled>
                        <i class="bi bi-stop-circle me-1"></i>Stop Kamera
                    </button>
                </div>
            </div>

            <div class="row g-2 align-items-center mb-3">
                <div class="col-7">
                    <select id="cameraSelect" class="form-select form-select-sm border-2 border-dark nj-mono" style="font-size:0.72rem" disabled>
                        <option value="">Pilih kamera (otomatis belakang)</option>
                    </select>
                </div>
                <div class="col-5">
                    <label class="btn btn-sm nj-btn-outline w-100 mb-0" style="font-size:0.74rem; cursor:pointer;">
                        <i class="bi bi-image me-1"></i>Scan Gambar
                        <input type="file" id="qrFileInput" accept="image/*" class="d-none">
                    </label>
                </div>
            </div>

            <div id="camFeedback" class="d-none p-2 rounded-3 border border-2 border-dark small mb-3 nj-mono" style="background:#F5F3FF; font-size:0.74rem"></div>

            <!-- Manual Input & Auto-Submitted Form -->
            <form method="POST" action="{{ route('officer.checkin.validate') }}" id="checkinForm" class="border-top border-2 border-dark pt-3">
                @csrf
                <div class="mb-2">
                    <label class="form-label fw-bold small nj-mono mb-1">QR TOKEN / TICKET CODE (AUTO-FILL DARI SCAN)</label>
                    <input type="text" name="qr_token" id="qrTokenInput" class="form-control border-2 border-dark nj-mono" placeholder="CRT-QR-NJ26-8F91A2C4E7" required>
                </div>
                <button type="submit" class="btn nj-btn-ink w-100 py-2">Validasi &amp; Check-In Sekarang</button>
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

@push('scripts')
<script src="https://unpkg.com/html5-qrcode@2.3.8/html5-qrcode.min.js"></script>
<script>
(() => {
    let scanner = null;
    let isRunning = false;
    let isSubmitting = false;

    const btnStart    = document.getElementById('btnStartCam');
    const btnStop     = document.getElementById('btnStopCam');
    const camSelect   = document.getElementById('cameraSelect');
    const placeholder = document.getElementById('qrPlaceholder');
    const camLaser    = document.getElementById('camLaser');
    const statusText  = document.getElementById('camStatusText');
    const statusDot   = document.getElementById('camDot');
    const feedback    = document.getElementById('camFeedback');
    const tokenInput  = document.getElementById('qrTokenInput');
    const form        = document.getElementById('checkinForm');
    const fileInput   = document.getElementById('qrFileInput');

    function setStatus(label, color) {
        statusText.textContent = label;
        statusDot.style.background = color;
    }

    function showFeedback(msg, isError = false) {
        feedback.textContent = msg;
        feedback.classList.remove('d-none');
        feedback.style.background = isError ? '#FEF2F2' : '#F5F3FF';
        feedback.style.borderColor = isError ? '#DC2626' : '#111111';
        feedback.style.color = isError ? '#B91C1C' : '#111111';
    }

    function playBeep() {
        try {
            const ctx = new (window.AudioContext || window.webkitAudioContext)();
            const osc = ctx.createOscillator();
            const gain = ctx.createGain();
            osc.type = 'sine';
            osc.frequency.setValueAtTime(880, ctx.currentTime);
            gain.gain.setValueAtTime(0.12, ctx.currentTime);
            osc.connect(gain);
            gain.connect(ctx.destination);
            osc.start();
            osc.stop(ctx.currentTime + 0.14);
        } catch (_) {}
    }

    async function handleDecoded(decodedText) {
        if (isSubmitting) return;
        const clean = String(decodedText || '').trim();
        if (!clean) return;
        isSubmitting = true;
        playBeep();
        tokenInput.value = clean;
        setStatus('QR DETECTED', '#16A34A');
        showFeedback('QR terbaca: ' + clean + ' — memvalidasi tiket...');
        await stopCamera();
        form.submit();
    }

    async function startCamera(deviceId = null) {
        if (typeof Html5Qrcode === 'undefined') {
            showFeedback('Library QR Scanner gagal dimuat. Periksa koneksi internet Anda.', true);
            return;
        }
        if (!navigator.mediaDevices || !navigator.mediaDevices.getUserMedia) {
            showFeedback('Browser tidak mendukung akses kamera atau koneksi bukan HTTPS/localhost.', true);
            return;
        }

        try {
            setStatus('REQUESTING PERMISSION', '#D97706');
            showFeedback('Meminta izin akses kamera browser...');

            if (!scanner) {
                scanner = new Html5Qrcode('qrReader');
            }
            if (isRunning) {
                await stopCamera();
            }

            // Explicitly request camera list (triggers browser permission prompt)
            const devices = await Html5Qrcode.getCameras();
            if (!devices || devices.length === 0) {
                setStatus('NO CAMERA', '#DC2626');
                showFeedback('Tidak ada perangkat kamera yang terdeteksi.', true);
                return;
            }

            // Populate camera selector
            if (camSelect.options.length <= 1) {
                camSelect.innerHTML = '';
                devices.forEach((d, idx) => {
                    const opt = document.createElement('option');
                    opt.value = d.id;
                    opt.textContent = d.label || ('Camera ' + (idx + 1));
                    camSelect.appendChild(opt);
                });
                camSelect.disabled = false;
            }

            const preferred = deviceId
                || devices.find(d => /back|rear|environment/i.test(d.label || ''))?.id
                || devices[0].id;
            camSelect.value = preferred;

            placeholder.classList.add('d-none');
            await scanner.start(
                preferred,
                { fps: 12, qrbox: { width: 210, height: 210 }, aspectRatio: 1.333 },
                handleDecoded,
                () => {}
            );

            isRunning = true;
            btnStart.disabled = true;
            btnStop.disabled = false;
            camLaser.classList.remove('d-none');
            setStatus('SCANNING LIVE', '#7C3AED');
            showFeedback('Kamera aktif! Arahkan QR Code E-Ticket ke kotak pemindai.');
        } catch (err) {
            isRunning = false;
            placeholder.classList.remove('d-none');
            camLaser.classList.add('d-none');
            btnStart.disabled = false;
            btnStop.disabled = true;
            setStatus('PERMISSION DENIED', '#DC2626');
            showFeedback('Gagal membuka kamera: ' + (err?.message || err) + '. Pastikan izin kamera diizinkan di browser.', true);
        }
    }

    async function stopCamera() {
        if (scanner && isRunning) {
            try {
                await scanner.stop();
                await scanner.clear();
            } catch (_) {}
        }
        isRunning = false;
        btnStart.disabled = false;
        btnStop.disabled = true;
        camLaser.classList.add('d-none');
        placeholder.classList.remove('d-none');
        if (!isSubmitting) {
            setStatus('CAMERA OFF', '#6B7280');
        }
    }

    btnStart.addEventListener('click', () => startCamera(camSelect.value || null));
    btnStop.addEventListener('click', () => {
        stopCamera();
        showFeedback('Kamera dimatikan.');
    });
    camSelect.addEventListener('change', () => {
        if (isRunning && camSelect.value) {
            startCamera(camSelect.value);
        }
    });

    // Fallback: Scan QR from uploaded screenshot/image file
    fileInput.addEventListener('change', async (e) => {
        const file = e.target.files?.[0];
        if (!file) return;
        try {
            if (isRunning) await stopCamera();
            if (!scanner) scanner = new Html5Qrcode('qrReader');
            showFeedback('Memindai QR Code dari gambar...');
            const decoded = await scanner.scanFile(file, false);
            await handleDecoded(decoded);
        } catch (err) {
            showFeedback('QR Code tidak ditemukan pada gambar tersebut. Pastikan QR terlihat jelas.', true);
        } finally {
            fileInput.value = '';
        }
    });
})();
</script>
@endpush
