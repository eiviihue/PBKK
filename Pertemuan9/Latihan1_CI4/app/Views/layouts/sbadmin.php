<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= esc($title ?? 'SBAdmin CI4') ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        body { background-color: #f8f9fc; font-family: 'Segoe UI', system-ui, -apple-system, sans-serif; }
        .sidebar {
            width: 240px; min-height: 100vh;
            background: linear-gradient(180deg, #4e73df 10%, #224abe 100%);
            color: #fff; flex-shrink: 0;
        }
        .sidebar .brand { font-weight: 800; font-size: 1.1rem; letter-spacing: .04em; padding: 1.25rem 1rem; border-bottom: 1px solid rgba(255,255,255,.15); }
        .sidebar .nav-link { color: rgba(255,255,255,.85); padding: .75rem 1.2rem; font-size: .92rem; border-radius: .35rem; margin: .15rem .75rem; }
        .sidebar .nav-link:hover, .sidebar .nav-link.active { color: #fff; background: rgba(255,255,255,.16); font-weight: 600; }
        .topbar { height: 64px; background: #fff; box-shadow: 0 .15rem 1.75rem rgba(58,59,69,.1); }
        .card { border: none; box-shadow: 0 .15rem 1.75rem rgba(58,59,69,.08); border-radius: .5rem; }
        .border-left-primary { border-left: .25rem solid #4e73df !important; }
        .border-left-success { border-left: .25rem solid #1cc88a !important; }
        .border-left-info    { border-left: .25rem solid #36b9cc !important; }
        .border-left-warning { border-left: .25rem solid #f6c23e !important; }
    </style>
</head>
<body>
<div class="d-flex">
    <!-- Sidebar SBAdmin -->
    <aside class="sidebar d-flex flex-column">
        <div class="brand d-flex align-items-center gap-2">
            <i class="bi bi-box-seam-fill fs-4"></i>
            <span>SBADMIN CI4</span>
        </div>
        <div class="px-3 pt-3 pb-1 text-uppercase small text-white-50 fw-bold">Menu Utama</div>
        <ul class="nav flex-column mb-auto">
            <li class="nav-item">
                <a href="/dashboard" class="nav-link <?= uri_string() === 'dashboard' || uri_string() === '' ? 'active' : '' ?>">
                    <i class="bi bi-speedometer2 me-2"></i> Dashboard
                </a>
            </li>
            <li class="nav-item">
                <a href="/barang" class="nav-link <?= str_starts_with(uri_string(), 'barang') ? 'active' : '' ?>">
                    <i class="bi bi-table me-2"></i> Data Barang
                </a>
            </li>
            <?php if (session()->get('role') === 'admin'): ?>
            <li class="nav-item">
                <a href="/barang/create" class="nav-link <?= uri_string() === 'barang/create' ? 'active' : '' ?>">
                    <i class="bi bi-plus-circle me-2"></i> Tambah Barang
                </a>
            </li>
            <?php endif; ?>
        </ul>
        <div class="p-3 border-top border-white border-opacity-10 small text-white-50">
            <div>Login sebagai: <strong class="text-white"><?= esc(session()->get('user_name')) ?></strong></div>
            <div>Role: <span class="badge bg-warning text-dark text-uppercase"><?= esc(session()->get('role')) ?></span></div>
        </div>
    </aside>

    <!-- Main Content -->
    <div class="flex-grow-1 d-flex flex-column min-vh-100">
        <!-- Topbar -->
        <header class="topbar d-flex align-items-center justify-content-between px-4">
            <h5 class="mb-0 fw-semibold text-secondary"><?= esc($title ?? 'Dashboard') ?></h5>
            <div class="d-flex align-items-center gap-3">
                <span class="text-muted small">
                    <i class="bi bi-person-circle me-1"></i>
                    <?= esc(session()->get('email')) ?>
                    <span class="badge <?= session()->get('role') === 'admin' ? 'bg-primary' : 'bg-secondary' ?> ms-1">
                        <?= esc(strtoupper((string) session()->get('role'))) ?>
                    </span>
                </span>
                <a href="/logout" class="btn btn-sm btn-outline-danger">
                    <i class="bi bi-box-arrow-right me-1"></i> Logout
                </a>
            </div>
        </header>

        <main class="p-4 flex-grow-1">
            <?php if (session()->getFlashdata('success')): ?>
                <div class="alert alert-success alert-dismissible fade show">
                    <i class="bi bi-check-circle-fill me-2"></i><?= esc(session()->getFlashdata('success')) ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php endif; ?>
            <?php if (session()->getFlashdata('error')): ?>
                <div class="alert alert-danger alert-dismissible fade show">
                    <i class="bi bi-exclamation-triangle-fill me-2"></i><?= esc(session()->getFlashdata('error')) ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php endif; ?>

            <?= $this->renderSection('content') ?>
        </main>

        <footer class="bg-white py-3 px-4 text-center text-muted small border-top">
            Pertemuan 9 &bull; Latihan 1 CodeIgniter 4 + Bootstrap SBAdmin &bull; PBKK
        </footer>
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
