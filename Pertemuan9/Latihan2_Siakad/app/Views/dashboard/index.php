<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<div class="row g-3 mb-4">
    <div class="col-md-3"><div class="card p-3 border-start border-4 border-primary"><small class="text-muted fw-bold">MAHASISWA AKTIF</small><h3 class="fw-bold mb-0"><?= esc($totalMhs) ?></h3></div></div>
    <div class="col-md-3"><div class="card p-3 border-start border-4 border-success"><small class="text-muted fw-bold">DOSEN PENGAMPU</small><h3 class="fw-bold mb-0"><?= esc($totalDosen) ?></h3></div></div>
    <div class="col-md-3"><div class="card p-3 border-start border-4 border-info"><small class="text-muted fw-bold">MATA KULIAH</small><h3 class="fw-bold mb-0"><?= esc($totalMk) ?></h3></div></div>
    <div class="col-md-3"><div class="card p-3 border-start border-4 border-warning"><small class="text-muted fw-bold">TOTAL KRS TERCATAT</small><h3 class="fw-bold mb-0"><?= esc($totalKrs) ?></h3></div></div>
</div>

<div class="card">
    <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
        <h6 class="m-0 fw-bold text-primary">Aktivitas KRS &amp; Penilaian Terbaru</h6>
        <a href="/krs" class="btn btn-sm btn-primary">Kelola KRS &amp; KHS</a>
    </div>
    <div class="card-body p-0">
        <table class="table table-hover mb-0">
            <thead class="table-light">
                <tr><th>NIM</th><th>Mahasiswa</th><th>Mata Kuliah</th><th>SKS</th><th>Semester</th><th>Nilai</th></tr>
            </thead>
            <tbody>
                <?php foreach ($recentKrs as $row): ?>
                <tr>
                    <td><code><?= esc($row['nim']) ?></code></td>
                    <td class="fw-semibold"><?= esc($row['nama_mhs']) ?></td>
                    <td><?= esc($row['kode_mk']) ?> - <?= esc($row['nama_mk']) ?></td>
                    <td><?= esc($row['sks']) ?></td>
                    <td><?= esc($row['tahun_akademik']) ?></td>
                    <td><span class="badge bg-success"><?= esc($row['nilai_huruf'] ?? 'Belum dinilai') ?></span></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
<?= $this->endSection() ?>
