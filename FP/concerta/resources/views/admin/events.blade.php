@extends('layouts.app')
@section('title', 'Manage Events & Tickets — concerta')

@section('content')
<h2 class="nj-wordmark fs-2 mb-3">events &amp; ticket quotas</h2>
@include('admin._nav')

<div class="nj-card p-4 mb-4">
    <h6 class="fw-bold mb-3">+ Publikasikan Konser K-Pop Baru</h6>
    <form method="POST" action="{{ route('admin.events.store') }}" enctype="multipart/form-data" class="row g-2">
        @csrf
        <div class="col-md-4"><input type="text" name="event_name" class="form-control border-2 border-dark" placeholder="Nama Konser / Fanmeeting" required></div>
        <div class="col-md-2">
            <select name="category_id" class="form-select border-2 border-dark" required>
                @foreach ($categories as $c)<option value="{{ $c->id }}">{{ $c->category_name }}</option>@endforeach
            </select>
        </div>
        <div class="col-md-2"><input type="date" name="event_date" class="form-control border-2 border-dark" value="2027-03-01" required></div>
        <div class="col-md-2"><input type="text" name="start_time" class="form-control border-2 border-dark" value="19:00" required></div>
        <div class="col-md-2"><input type="text" name="end_time" class="form-control border-2 border-dark" value="22:00" required></div>

        <div class="col-md-3"><input type="text" name="venue" class="form-control border-2 border-dark" placeholder="Venue (e.g. Indonesia Arena)" required></div>
        <div class="col-md-3"><input type="text" name="address" class="form-control border-2 border-dark" placeholder="Kota / Alamat" required></div>
        <div class="col-md-2"><input type="text" name="ticket_name" class="form-control border-2 border-dark" placeholder="Tier Awal (VIP)" value="Regular Standing" required></div>
        <div class="col-md-2"><input type="number" name="ticket_price" class="form-control border-2 border-dark" placeholder="Harga" value="1500000" required></div>
        <div class="col-md-2"><input type="number" name="ticket_quota" class="form-control border-2 border-dark" placeholder="Kuota" value="500" required></div>
        <div class="col-md-5"><input type="text" name="description" class="form-control border-2 border-dark" placeholder="Deskripsi singkat konser..."></div>
        <div class="col-md-4"><input type="file" name="poster" class="form-control border-2 border-dark" accept="image/*"></div>
        <div class="col-md-3"><button type="submit" class="btn nj-btn-ink w-100">Publish Konser</button></div>
    </form>
</div>

<div class="nj-card overflow-hidden">
    <div class="table-responsive">
        <table class="table align-middle mb-0">
            <thead style="background:var(--nj-paper); border-bottom:2px solid #111111" class="nj-mono small">
                <tr><th>POSTER</th><th>CONCERT</th><th>DATE &amp; VENUE</th><th>TICKET TIERS (AVAIL/QUOTA)</th><th>ACTION</th></tr>
            </thead>
            <tbody>
                @foreach ($events as $ev)
                <tr>
                    <td><img src="/uploads/posters/{{ $ev->poster }}" width="64" height="48" class="rounded border border-2 border-dark object-fit-cover" style="object-position:center 20%"></td>
                    <td>
                        <div class="fw-bold">{{ $ev->event_name }}</div>
                        <span class="nj-badge">{{ $ev->category->category_name }}</span>
                    </td>
                    <td class="small">{{ $ev->event_date->format('d M Y') }}<br><span class="text-secondary">{{ $ev->venue }}</span></td>
                    <td class="small">
                        @foreach ($ev->ticketCategories as $t)
                            <div><strong>{{ $t->ticket_name }}</strong>: Rp {{ number_format($t->price, 0, ',', '.') }} <span class="nj-mono text-secondary">({{ $t->available }}/{{ $t->quota }})</span></div>
                        @endforeach
                    </td>
                    <td>
                        <form method="POST" action="{{ route('admin.events.destroy', $ev) }}">
                            @csrf @method('DELETE')
                            <button type="submit" class="btn btn-sm nj-btn-outline text-danger">Arsipkan</button>
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection
