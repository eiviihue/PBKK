<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= esc($title ?? 'SIAKAD Sederhana') ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        body { background: #f1f5f9; font-family: 'Segoe UI', system-ui, sans-serif; }
        .sidebar { width: 245px; min-height: 100vh; background: #0f172a; color: #e2e8f0; flex-shrink: 0; }
        .sidebar .nav-link { color: #cbd5e1; border-radius: .4rem; margin: .15rem .75rem; padding: .65rem 1rem; }
        .sidebar .nav-link:hover, .sidebar .nav-link.active { background: #1d4ed8; color: #fff; font-weight: 600; }
        .card { border: none; box-shadow: 0 2px 10px rgba(15,23,42,.06); border-radius: .6rem; }
    </style>
</head>
<body>
<div class="d-flex">
    <aside class="sidebar d-flex flex-column">
        <div class="p-3 border-bottom border-secondary">
            <div class="fw-bold fs-5 text-white"><i class="bi bi-mortarboard-fill me-2 text-info"></i>SIAKAD CI4</div>
            <small class="text-secondary">Sistem Informasi Akademik</small>
        </div>
        <ul class="nav flex-column mt-3 mb-auto">
            <li class="nav-item"><a href="/dashboard" class="nav-link <?= uri_string() === 'dashboard' || uri_string() === '' ? 'active' : '' ?>"><i class="bi bi-speedometer2 me-2"></i>Dashboard</a></li>
            <li class="nav-item"><a href="/mahasiswa" class="nav-link <?= str_starts_with(uri_string(), 'mahasiswa') ? 'active' : '' ?>"><i class="bi bi-people me-2"></i>Mahasiswa</a></li>
            <li class="nav-item"><a href="/dosen" class="nav-link <?= str_starts_with(uri_string(), 'dosen') ? 'active' : '' ?>"><i class="bi bi-person-badge me-2"></i>Dosen</a></li>
            <li class="nav-item"><a href="/matakuliah" class="nav-link <?= str_starts_with(uri_string(), 'matakuliah') ? 'active' : '' ?>"><i class="bi bi-journal-bookmark me-2"></i>Mata Kuliah</a></li>
            <li class="nav-item"><a href="/krs" class="nav-link <?= str_starts_with(uri_string(), 'krs') ? 'active' : '' ?>"><i class="bi bi-card-checklist me-2"></i>KRS &amp; Nilai (KHS)</a></li>
        </ul>
        <div class="p-3 border-top border-secondary small">
            <div class="text-white fw-semibold"><?= esc(session()->get('user_name')) ?></div>
            <span class="badge bg-info text-dark text-uppercase"><?= esc(session()->get('role')) ?></span>
        </div>
    </aside>

    <div class="flex-grow-1 d-flex flex-column min-vh-100">
        <header class="bg-white shadow-sm px-4 py-3 d-flex justify-content-between align-items-center">
            <h5 class="mb-0 fw-bold text-dark"><?= esc($title ?? 'SIAKAD') ?></h5>
            <a href="/logout" class="btn btn-sm btn-outline-danger"><i class="bi bi-box-arrow-right me-1"></i>Logout</a>
        </header>

        <main class="p-4 flex-grow-1">
            <?php if (session()->getFlashdata('success')): ?>
                <div class="alert alert-success"><?= esc(session()->getFlashdata('success')) ?></div>
            <?php endif; ?>
            <?php if (session()->getFlashdata('error')): ?>
                <div class="alert alert-danger"><?= esc(session()->getFlashdata('error')) ?></div>
            <?php endif; ?>
            <?= $this->renderSection('content') ?>
        </main>
    </div>
</div>
</body>
</html>
