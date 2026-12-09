<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Inventory Management System')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        body { background: #f3f4f6; font-family: 'Segoe UI', system-ui, sans-serif; }
        .sidebar { width: 250px; min-height: 100vh; background: #1e293b; color: #e2e8f0; flex-shrink: 0; }
        .sidebar .nav-link { color: #cbd5e1; padding: .65rem 1rem; margin: .15rem .75rem; border-radius: .4rem; font-size: .92rem; }
        .sidebar .nav-link:hover, .sidebar .nav-link.active { background: #0f766e; color: #fff; font-weight: 600; }
        .card { border: none; box-shadow: 0 1px 6px rgba(0,0,0,.06); border-radius: .6rem; }
        @media print { .sidebar, .topbar, .no-print { display: none !important; } }
    </style>
</head>
<body>
<div class="d-flex">
    <aside class="sidebar d-flex flex-column">
        <div class="p-3 border-bottom border-secondary">
            <div class="fw-bold fs-5 text-white"><i class="bi bi-boxes me-2 text-info"></i>Laravel IMS</div>
            <small class="text-secondary">Inventory Management System</small>
        </div>
        <ul class="nav flex-column mt-3 mb-auto">
            <li class="nav-item"><a href="{{ route('dashboard') }}" class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}"><i class="bi bi-speedometer2 me-2"></i>Dashboard</a></li>
            <li class="nav-item"><a href="{{ route('categories.index') }}" class="nav-link {{ request()->routeIs('categories.*') ? 'active' : '' }}"><i class="bi bi-tags me-2"></i>Category</a></li>
            <li class="nav-item"><a href="{{ route('products.index') }}" class="nav-link {{ request()->routeIs('products.*') ? 'active' : '' }}"><i class="bi bi-box-seam me-2"></i>Product</a></li>
            <li class="nav-item"><a href="{{ route('customers.index') }}" class="nav-link {{ request()->routeIs('customers.*') ? 'active' : '' }}"><i class="bi bi-people me-2"></i>Customer</a></li>
            <li class="nav-item"><a href="{{ route('suppliers.index') }}" class="nav-link {{ request()->routeIs('suppliers.*') ? 'active' : '' }}"><i class="bi bi-truck me-2"></i>Supplier</a></li>
            <li class="nav-item"><a href="{{ route('purchases.index') }}" class="nav-link {{ request()->routeIs('purchases.*') ? 'active' : '' }}"><i class="bi bi-cart-plus me-2"></i>Purchase Products</a></li>
            <li class="nav-item"><a href="{{ route('sales.index') }}" class="nav-link {{ request()->routeIs('sales.*') ? 'active' : '' }}"><i class="bi bi-box-arrow-up-right me-2"></i>Outgoing Products</a></li>
            <li class="nav-item"><a href="{{ route('users.index') }}" class="nav-link {{ request()->routeIs('users.*') ? 'active' : '' }}"><i class="bi bi-person-gear me-2"></i>System Users</a></li>
        </ul>
        <div class="p-3 border-top border-secondary small">
            <div class="fw-semibold text-white">{{ auth()->user()->name }}</div>
            <span class="badge bg-info text-dark text-uppercase">{{ auth()->user()->role }}</span>
        </div>
    </aside>

    <div class="flex-grow-1 d-flex flex-column min-vh-100">
        <header class="topbar bg-white shadow-sm px-4 py-3 d-flex justify-content-between align-items-center">
            <h5 class="mb-0 fw-bold">@yield('page_title', 'Dashboard')</h5>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button class="btn btn-sm btn-outline-danger"><i class="bi bi-box-arrow-right me-1"></i>Logout</button>
            </form>
        </header>

        <main class="p-4 flex-grow-1">
            @if (session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
            @endif
            @if (session('error'))
                <div class="alert alert-danger">{{ session('error') }}</div>
            @endif
            @if ($errors->any())
                <div class="alert alert-danger">
                    <ul class="mb-0">@foreach ($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul>
                </div>
            @endif
            @yield('content')
        </main>
    </div>
</div>
</body>
</html>
