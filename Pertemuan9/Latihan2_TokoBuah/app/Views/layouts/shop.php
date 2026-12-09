<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= esc($title ?? 'FreshFruit') ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        body { background: #f8fafc; font-family: 'Segoe UI', system-ui, sans-serif; }
        .navbar-fruit { background: linear-gradient(90deg, #15803d, #16a34a); }
        .card { border: none; box-shadow: 0 2px 12px rgba(0,0,0,.06); border-radius: .75rem; }
    </style>
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark navbar-fruit shadow-sm">
    <div class="container">
        <a class="navbar-brand fw-bold" href="/"><i class="bi bi-basket2-fill me-2"></i>FreshFruit</a>
        <div class="d-flex align-items-center gap-2">
            <a href="/" class="btn btn-sm btn-outline-light">Katalog Buah</a>
            <?php if (session()->get('logged_in')): ?>
                <a href="/cart" class="btn btn-sm btn-warning fw-semibold">
                    <i class="bi bi-cart3 me-1"></i>Keranjang (<?= count(session()->get('cart') ?? []) ?>)
                </a>
                <a href="/orders" class="btn btn-sm btn-outline-light">Pesanan</a>
                <?php if (session()->get('role') === 'admin'): ?>
                    <a href="/admin/buah" class="btn btn-sm btn-dark">Panel Admin</a>
                <?php endif; ?>
                <span class="text-white small ms-2"><?= esc(session()->get('user_name')) ?></span>
                <a href="/logout" class="btn btn-sm btn-danger">Logout</a>
            <?php else: ?>
                <a href="/login" class="btn btn-sm btn-light fw-semibold text-success">Login</a>
            <?php endif; ?>
        </div>
    </div>
</nav>

<main class="container py-4">
    <?php if (session()->getFlashdata('success')): ?>
        <div class="alert alert-success"><?= esc(session()->getFlashdata('success')) ?></div>
    <?php endif; ?>
    <?php if (session()->getFlashdata('error')): ?>
        <div class="alert alert-danger"><?= esc(session()->getFlashdata('error')) ?></div>
    <?php endif; ?>
    <?= $this->renderSection('content') ?>
</main>
</body>
</html>
