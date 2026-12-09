<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= esc($title ?? 'ShopEase') ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        :root {
            --se-bg: #F8FAFC;
            --se-surface: #FFFFFF;
            --se-ink: #111827;
            --se-accent: #2563EB;
            --se-border: #E2E8F0;
        }
        body { background: var(--se-bg); color: var(--se-ink); font-family: 'Segoe UI', system-ui, sans-serif; }
        .navbar-shop { background: var(--se-surface); border-bottom: 1px solid var(--se-border); }
        .navbar-shop .navbar-brand { color: var(--se-ink); font-weight: 800; letter-spacing: -.02em; }
        .navbar-shop .nav-link { color: #475569; font-weight: 500; }
        .navbar-shop .nav-link:hover { color: var(--se-accent); }
        .card { background: var(--se-surface); border: 1px solid var(--se-border); box-shadow: 0 1px 4px rgba(17,24,39,.04); border-radius: .75rem; }
        .btn-se-primary { background: var(--se-ink); color: #fff; border: 1px solid var(--se-ink); }
        .btn-se-primary:hover { background: var(--se-accent); border-color: var(--se-accent); color: #fff; }
        .btn-se-accent { background: var(--se-accent); color: #fff; border: 1px solid var(--se-accent); }
        .btn-se-outline { background: #fff; color: var(--se-ink); border: 1px solid var(--se-border); }
        .btn-se-outline:hover { border-color: var(--se-ink); color: var(--se-ink); }
        .text-accent { color: var(--se-accent) !important; }
        .badge-cat { background: #EFF6FF; color: var(--se-accent); font-weight: 600; }
    </style>
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-shop py-3">
    <div class="container">
        <a class="navbar-brand fs-4" href="/"><i class="bi bi-bag-fill text-accent me-2"></i>ShopEase</a>
        <div class="d-flex gap-2 align-items-center flex-wrap">
            <a href="/" class="nav-link px-2">Home</a>
            <a href="/catalog" class="nav-link px-2">Katalog</a>
            <?php if (session()->get('logged_in')): ?>
                <?php $role = session()->get('role'); ?>
                <?php if ($role === 'admin' || $role === 'operator'): ?>
                    <a href="<?= $role === 'admin' ? '/admin/dashboard' : '/operator/dashboard' ?>" class="btn btn-sm btn-se-outline">Dashboard</a>
                    <a href="/admin/categories" class="btn btn-sm btn-se-outline">Kategori</a>
                    <a href="/admin/products" class="btn btn-sm btn-se-outline">Produk</a>
                    <a href="/admin/orders" class="btn btn-sm btn-se-outline">Pesanan</a>
                <?php else: ?>
                    <a href="/cart" class="btn btn-sm btn-se-outline"><i class="bi bi-cart3 me-1"></i>Keranjang</a>
                    <a href="/orders" class="btn btn-sm btn-se-outline">Pesanan Saya</a>
                <?php endif; ?>
                <span class="badge badge-cat px-2 py-1"><?= esc(session()->get('name')) ?></span>
                <a href="/logout" class="btn btn-sm btn-se-primary">Logout</a>
            <?php else: ?>
                <a href="/login" class="btn btn-sm btn-se-outline">Login</a>
                <a href="/register" class="btn btn-sm btn-se-primary">Daftar</a>
            <?php endif; ?>
        </div>
    </div>
</nav>
<main class="container py-4">
    <?php if (session()->getFlashdata('success')): ?>
        <div class="alert alert-light border border-primary text-primary"><?= esc(session()->getFlashdata('success')) ?></div>
    <?php endif; ?>
    <?php if (session()->getFlashdata('error')): ?>
        <div class="alert alert-light border border-danger text-danger"><?= esc(session()->getFlashdata('error')) ?></div>
    <?php endif; ?>
    <?= $this->renderSection('content') ?>
</main>
<footer class="bg-white border-top py-3 text-center text-secondary small mt-5">
    ShopEase &bull; Minimalist Online Store &bull; CodeIgniter 4 (Final)
</footer>
</body>
</html>
