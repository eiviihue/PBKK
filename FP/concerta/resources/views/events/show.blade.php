@extends('layouts.app')
@section('title', $event->event_name . ' — concerta')

@section('content')
<div class="mb-3">
    <a href="{{ route('home') }}" class="btn btn-sm nj-btn-outline px-3">&larr; Kembali ke Lineup</a>
</div>

<div class="row g-4">
    <div class="col-lg-7">
        <div class="nj-card overflow-hidden mb-4">
            <img src="/uploads/posters/{{ $event->poster }}" alt="{{ $event->event_name }}" class="w-100 object-fit-cover border-bottom border-2 border-dark" height="340" style="object-position:center 20%">
            <div class="p-4">
                <div class="d-flex flex-wrap gap-2 mb-2">
                    <span class="nj-badge nj-badge-dark">{{ $event->category->category_name }}</span>
                    <span class="nj-badge nj-mono">AVAILABLE: {{ $event->total_available }} SEATS</span>
                </div>
                <h2 class="fw-bold mb-2">{{ $event->event_name }}</h2>
                <p class="text-secondary mb-4">{{ $event->description }}</p>

                <div class="border-top border-2 border-dark pt-3">
                    <div class="nj-ruled-row d-flex justify-content-between small">
                        <span class="nj-mono text-secondary">DATE &amp; TIME</span>
                        <strong>{{ $event->event_date->format('D, d M Y') }} &bull; {{ $event->start_time }} - {{ $event->end_time }} WIB</strong>
                    </div>
                    <div class="nj-ruled-row d-flex justify-content-between small">
                        <span class="nj-mono text-secondary">VENUE</span>
                        <strong>{{ $event->venue }}</strong>
                    </div>
                    <div class="nj-ruled-row d-flex justify-content-between small">
                        <span class="nj-mono text-secondary">ADDRESS</span>
                        <strong>{{ $event->address }}</strong>
                    </div>
                    <div class="pt-2 d-flex justify-content-between small">
                        <span class="nj-mono text-secondary">PROMOTER</span>
                        <strong>{{ $event->organizer->name }}</strong>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-lg-5">
        <div class="nj-card p-4">
            <div class="d-flex justify-content-between align-items-center border-bottom border-2 border-dark pb-2 mb-3">
                <h5 class="nj-wordmark fs-4 mb-0">pesan tiket</h5>
                <span class="nj-mono small text-secondary">MAX 4 / ORDER</span>
            </div>

            @auth
                <form method="POST" action="{{ route('customer.bookings.store') }}" id="bookingForm">
                    @csrf
                    <input type="hidden" name="event_id" value="{{ $event->id }}">

                    <label class="form-label fw-bold small">1. Pilih Kategori Tiket</label>
                    <div class="d-flex flex-column gap-2 mb-3">
                        @foreach ($event->ticketCategories as $i => $tier)
                        <label class="nj-card-flat nj-tier-option p-3 d-flex justify-content-between align-items-center" style="cursor:pointer; {{ $tier->available === 0 ? 'opacity:.5' : '' }}">
                            <div class="d-flex align-items-center gap-2">
                                <input type="radio" name="ticket_category_id" value="{{ $tier->id }}" data-price="{{ $tier->price }}"
                                       class="form-check-input border-dark mt-0" {{ $i === 0 && $tier->available > 0 ? 'checked' : '' }} {{ $tier->available === 0 ? 'disabled' : '' }} required>
                                <div>
                                    <div class="fw-bold small">{{ $tier->ticket_name }}</div>
                                    <div class="nj-mono text-secondary" style="font-size:0.72rem">Sisa {{ $tier->available }} / {{ $tier->quota }}</div>
                                </div>
                            </div>
                            <span class="fw-bold" style="color:var(--nj-violet)">Rp {{ number_format($tier->price, 0, ',', '.') }}</span>
                        </label>
                        @endforeach
                    </div>

                    <div class="row g-2 mb-3">
                        <div class="col-4">
                            <label class="form-label fw-bold small">Jumlah</label>
                            <input type="number" name="quantity" id="qtyInput" value="1" min="1" max="4" class="form-control border-2 border-dark" required>
                        </div>
                        <div class="col-8">
                            <label class="form-label fw-bold small">Metode Pembayaran</label>
                            <select name="payment_method" class="form-select border-2 border-dark" required>
                                <option value="QRIS">QRIS (Instant)</option>
                                <option value="Virtual Account BCA">Virtual Account BCA</option>
                                <option value="E-Wallet GoPay / OVO">E-Wallet GoPay / OVO</option>
                                <option value="Transfer Bank Mandiri">Transfer Bank Mandiri</option>
                            </select>
                        </div>
                    </div>

                    <div class="mb-2">
                        <label class="form-label fw-bold small">Nama Pemegang Tiket (E-Ticket ID Card)</label>
                        <input type="text" name="attendee_name" class="form-control border-2 border-dark" value="{{ old('attendee_name', auth()->user()->name) }}" required>
                    </div>
                    <div class="row g-2 mb-3">
                        <div class="col-6">
                            <label class="form-label fw-bold small">Email</label>
                            <input type="email" name="attendee_email" class="form-control border-2 border-dark" value="{{ old('attendee_email', auth()->user()->email) }}" required>
                        </div>
                        <div class="col-6">
                            <label class="form-label fw-bold small">No. HP</label>
                            <input type="text" name="attendee_phone" class="form-control border-2 border-dark" value="{{ old('attendee_phone', auth()->user()->phone ?: '081234567890') }}" required>
                        </div>
                    </div>

                    <div class="p-3 rounded-3 border border-2 border-dark mb-3" style="background:var(--nj-paper)">
                        <div class="d-flex justify-content-between small"><span>Subtotal</span><span id="subtotalText" class="nj-mono">-</span></div>
                        <div class="d-flex justify-content-between small"><span>Biaya Admin</span><span class="nj-mono">Rp 15.000</span></div>
                        <div class="d-flex justify-content-between fw-bold fs-5 border-top border-dark pt-2 mt-2">
                            <span>Total</span>
                            <span id="totalText" style="color:var(--nj-violet)">-</span>
                        </div>
                    </div>

                    <button type="submit" class="btn nj-btn-ink w-100 py-2">Buat Booking &amp; Lanjut Bayar</button>
                </form>
            @else
                <div class="p-3 rounded-3 border border-2 border-dark text-center mb-3" style="background:var(--nj-paper)">
                    <p class="small fw-semibold mb-2">Masuk akun CONCERTA untuk memesan tiket dan menerbitkan E-Ticket ID Card.</p>
                    <a href="{{ route('login') }}" class="btn nj-btn-ink btn-sm px-4">Sign In Sekarang</a>
                </div>
            @endauth
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
function recalc() {
    document.querySelectorAll('.nj-tier-option').forEach(lbl => {
        const r = lbl.querySelector('input[type="radio"]');
        lbl.classList.toggle('is-selected', Boolean(r && r.checked));
    });
    const radio = document.querySelector('input[name="ticket_category_id"]:checked');
    const qtyEl = document.getElementById('qtyInput');
    if (!radio || !qtyEl) return;
    const price = parseInt(radio.dataset.price || '0', 10);
    const qty = Math.max(1, parseInt(qtyEl.value || '1', 10));
    const sub = price * qty;
    const tot = sub + 15000;
    const totalEl = document.getElementById('totalText');
    document.getElementById('subtotalText').textContent = 'Rp ' + sub.toLocaleString('id-ID');
    totalEl.textContent = 'Rp ' + tot.toLocaleString('id-ID');
    totalEl.classList.remove('nj-pop-in');
    void totalEl.offsetWidth;
    totalEl.classList.add('nj-pop-in');
}
document.querySelectorAll('input[name="ticket_category_id"]').forEach(r => r.addEventListener('change', recalc));
document.getElementById('qtyInput')?.addEventListener('input', recalc);
recalc();
</script>
@endpush
