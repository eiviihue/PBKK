<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<?php if (session()->get('role') === 'admin'): ?>
<div class="card mb-4">
    <div class="card-header bg-white fw-bold text-primary">Tambah Dosen Pengampu</div>
    <div class="card-body">
        <form method="post" action="/dosen/store" class="row g-2">
            <?= csrf_field() ?>
            <div class="col-md-2"><input type="text" name="nidn" class="form-control" placeholder="NIDN" required></div>
            <div class="col-md-4"><input type="text" name="nama" class="form-control" placeholder="Nama & Gelar" required></div>
            <div class="col-md-3"><input type="text" name="bidang" class="form-control" placeholder="Bidang Keahlian" required></div>
            <div class="col-md-2"><input type="email" name="email" class="form-control" placeholder="Email" required></div>
            <div class="col-md-1"><button class="btn btn-primary w-100">Tambah</button></div>
        </form>
    </div>
</div>
<?php endif; ?>
<div class="card">
    <div class="card-header bg-white fw-bold text-primary">Daftar Dosen</div>
    <div class="card-body p-0">
        <table class="table table-striped mb-0">
            <thead class="table-dark"><tr><th>NIDN</th><th>Nama Dosen</th><th>Bidang Keahlian</th><th>Email</th><?php if (session()->get('role') === 'admin'): ?><th>Aksi</th><?php endif; ?></tr></thead>
            <tbody>
                <?php foreach ($dosen as $d): ?>
                <tr>
                    <td><code><?= esc($d['nidn']) ?></code></td>
                    <td class="fw-semibold"><?= esc($d['nama']) ?></td>
                    <td><?= esc($d['bidang']) ?></td>
                    <td><?= esc($d['email']) ?></td>
                    <?php if (session()->get('role') === 'admin'): ?>
                    <td>
                        <form method="post" action="/dosen/delete/<?= $d['id'] ?>" class="d-inline"><?= csrf_field() ?><button class="btn btn-sm btn-danger">Hapus</button></form>
                    </td>
                    <?php endif; ?>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
<?= $this->endSection() ?>
