<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<div class="row g-3 mb-4">
    <div class="col-md-7">
        <div class="card h-100">
            <div class="card-header bg-white fw-bold text-primary">Ambil Mata Kuliah (KRS)</div>
            <div class="card-body">
                <form method="post" action="/krs/store" class="row g-2">
                    <?= csrf_field() ?>
                    <div class="col-md-4">
                        <select name="mahasiswa_id" class="form-select" required>
                            <?php foreach ($mahasiswaList as $m): ?>
                                <option value="<?= $m['id'] ?>" <?= $selectedMhsId === (int) $m['id'] ? 'selected' : '' ?>><?= esc($m['nim']) ?> - <?= esc($m['nama']) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-md-5">
                        <select name="matakuliah_id" class="form-select" required>
                            <?php foreach ($matakuliahList as $mk): ?>
                                <option value="<?= $mk['id'] ?>"><?= esc($mk['kode_mk']) ?> - <?= esc($mk['nama_mk']) ?> (<?= $mk['sks'] ?> SKS)</option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-md-3"><button class="btn btn-success w-100">Tambah KRS</button></div>
                </form>
            </div>
        </div>
    </div>
    <div class="col-md-5">
        <div class="card h-100">
            <div class="card-header bg-white fw-bold text-primary">Filter Mahasiswa &amp; Ringkasan IPK</div>
            <div class="card-body d-flex justify-content-between align-items-center gap-2">
                <form method="get" action="/krs" class="d-flex gap-2">
                    <select name="mahasiswa_id" class="form-select form-select-sm" onchange="this.form.submit()">
                        <option value="0">-- Semua Mahasiswa --</option>
                        <?php foreach ($mahasiswaList as $m): ?>
                            <option value="<?= $m['id'] ?>" <?= $selectedMhsId === (int) $m['id'] ? 'selected' : '' ?>><?= esc($m['nama']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </form>
                <div class="text-end">
                    <div class="small text-muted">Total SKS Dinilai: <strong><?= esc($totalSks) ?></strong></div>
                    <div class="fs-5 fw-bold text-success">IPK: <?= number_format($ipk, 2) ?></div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-header bg-white fw-bold text-primary">Daftar KRS &amp; Kartu Hasil Studi (KHS)</div>
    <div class="card-body p-0">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-dark"><tr><th>NIM</th><th>Mahasiswa</th><th>Mata Kuliah</th><th>SKS</th><th>Tahun Akademik</th><th>Nilai</th><?php if (in_array(session()->get('role'), ['admin', 'dosen'], true)): ?><th>Input Nilai</th><?php endif; ?></tr></thead>
            <tbody>
                <?php foreach ($krsList as $row): ?>
                <tr>
                    <td><code><?= esc($row['nim']) ?></code></td>
                    <td class="fw-semibold"><?= esc($row['nama_mhs']) ?></td>
                    <td><?= esc($row['kode_mk']) ?> - <?= esc($row['nama_mk']) ?></td>
                    <td><?= esc($row['sks']) ?></td>
                    <td><?= esc($row['tahun_akademik']) ?></td>
                    <td>
                        <?php if ($row['nilai_huruf']): ?>
                            <span class="badge bg-primary"><?= esc($row['nilai_huruf']) ?> (<?= esc($row['nilai_angka']) ?>)</span>
                        <?php else: ?>
                            <span class="badge bg-secondary">Belum Dinilai</span>
                        <?php endif; ?>
                    </td>
                    <?php if (in_array(session()->get('role'), ['admin', 'dosen'], true)): ?>
                    <td>
                        <form method="post" action="/krs/nilai/<?= $row['id'] ?>" class="d-flex gap-1">
                            <?= csrf_field() ?>
                            <select name="nilai_huruf" class="form-select form-select-sm" style="width:80px">
                                <?php foreach (['A','AB','B','BC','C','D','E'] as $nh): ?>
                                    <option value="<?= $nh ?>" <?= $row['nilai_huruf'] === $nh ? 'selected' : '' ?>><?= $nh ?></option>
                                <?php endforeach; ?>
                            </select>
                            <button class="btn btn-sm btn-warning">Set</button>
                        </form>
                    </td>
                    <?php endif; ?>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
<?= $this->endSection() ?>
