<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<?php if (session()->get('role') === 'admin'): ?>
<div class="card mb-4">
    <div class="card-header bg-white fw-bold text-primary">Tambah Mahasiswa Baru</div>
    <div class="card-body">
        <form method="post" action="/mahasiswa/store" class="row g-2">
            <?= csrf_field() ?>
            <div class="col-md-2"><input type="text" name="nim" class="form-control" placeholder="NIM" required></div>
            <div class="col-md-3"><input type="text" name="nama" class="form-control" placeholder="Nama Lengkap" required></div>
            <div class="col-md-3"><input type="text" name="prodi" class="form-control" placeholder="Program Studi" value="Teknik Informatika" required></div>
            <div class="col-md-1"><input type="number" name="angkatan" class="form-control" value="2024" required></div>
            <div class="col-md-2"><input type="email" name="email" class="form-control" placeholder="Email" required></div>
            <div class="col-md-1"><button class="btn btn-primary w-100">Simpan</button></div>
        </form>
    </div>
</div>
<?php endif; ?>

<div class="card">
    <div class="card-header bg-white d-flex justify-content-between align-items-center">
        <span class="fw-bold text-primary">Daftar Mahasiswa</span>
        <form method="get" action="/mahasiswa" class="d-flex gap-2">
            <input type="text" name="q" class="form-control form-control-sm" value="<?= esc($q) ?>" placeholder="Cari NIM / Nama / Prodi...">
            <button class="btn btn-sm btn-outline-primary">Cari</button>
        </form>
    </div>
    <div class="card-body p-0">
        <table class="table table-striped mb-0 align-middle">
            <thead class="table-dark"><tr><th>NIM</th><th>Nama</th><th>Program Studi</th><th>Angkatan</th><th>Email</th><th>Aksi</th></tr></thead>
            <tbody>
                <?php foreach ($mahasiswa as $m): ?>
                <tr>
                    <td><code><?= esc($m['nim']) ?></code></td>
                    <td class="fw-semibold"><?= esc($m['nama']) ?></td>
                    <td><?= esc($m['prodi']) ?></td>
                    <td><?= esc($m['angkatan']) ?></td>
                    <td><?= esc($m['email']) ?></td>
                    <td>
                        <a href="/krs?mahasiswa_id=<?= $m['id'] ?>" class="btn btn-sm btn-info text-white">Lihat KHS</a>
                        <?php if (session()->get('role') === 'admin'): ?>
                        <form method="post" action="/mahasiswa/delete/<?= $m['id'] ?>" class="d-inline">
                            <?= csrf_field() ?>
                            <button class="btn btn-sm btn-danger">Hapus</button>
                        </form>
                        <?php endif; ?>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
<?= $this->endSection() ?>
