<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<?php if (session()->get('role') === 'admin'): ?>
<div class="card mb-4">
    <div class="card-header bg-white fw-bold text-primary">Tambah Mata Kuliah</div>
    <div class="card-body">
        <form method="post" action="/matakuliah/store" class="row g-2">
            <?= csrf_field() ?>
            <div class="col-md-2"><input type="text" name="kode_mk" class="form-control" placeholder="Kode MK" required></div>
            <div class="col-md-4"><input type="text" name="nama_mk" class="form-control" placeholder="Nama Mata Kuliah" required></div>
            <div class="col-md-1"><input type="number" name="sks" class="form-control" value="3" required></div>
            <div class="col-md-1"><input type="number" name="semester" class="form-control" value="5" required></div>
            <div class="col-md-3">
                <select name="dosen_id" class="form-select" required>
                    <?php foreach ($dosenList as $d): ?>
                        <option value="<?= $d['id'] ?>"><?= esc($d['nama']) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-1"><button class="btn btn-primary w-100">Simpan</button></div>
        </form>
    </div>
</div>
<?php endif; ?>
<div class="card">
    <div class="card-header bg-white fw-bold text-primary">Daftar Mata Kuliah &amp; Dosen Pengampu</div>
    <div class="card-body p-0">
        <table class="table table-striped mb-0">
            <thead class="table-dark"><tr><th>Kode</th><th>Nama Mata Kuliah</th><th>SKS</th><th>Semester</th><th>Dosen Pengampu</th><?php if (session()->get('role') === 'admin'): ?><th>Aksi</th><?php endif; ?></tr></thead>
            <tbody>
                <?php foreach ($matakuliah as $mk): ?>
                <tr>
                    <td><code><?= esc($mk['kode_mk']) ?></code></td>
                    <td class="fw-semibold"><?= esc($mk['nama_mk']) ?></td>
                    <td><?= esc($mk['sks']) ?></td>
                    <td>Semester <?= esc($mk['semester']) ?></td>
                    <td><?= esc($mk['nama_dosen']) ?></td>
                    <?php if (session()->get('role') === 'admin'): ?>
                    <td><form method="post" action="/matakuliah/delete/<?= $mk['id'] ?>" class="d-inline"><?= csrf_field() ?><button class="btn btn-sm btn-danger">Hapus</button></form></td>
                    <?php endif; ?>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
<?= $this->endSection() ?>
