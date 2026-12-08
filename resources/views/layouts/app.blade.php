<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Dashboard') &middot; {{ config('app.name') }}</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        :root {
            --brand: #0f766e;
            --brand-2: #14b8a6;
            --ink: #0f172a;
        }

        * { font-family: 'Plus Jakarta Sans', system-ui, -apple-system, sans-serif; }

        body { background: #f1f5f9; color: var(--ink); }

        .app-shell { display: flex; min-height: 100vh; }

        .sidebar {
            width: 262px; flex-shrink: 0;
            background: linear-gradient(180deg, #0f172a 0%, #134e4a 100%);
            color: #e2e8f0; position: sticky; top: 0; height: 100vh; overflow-y: auto;
        }

        .sidebar .brand { padding: 22px 20px; display: flex; align-items: center; gap: 12px; border-bottom: 1px solid rgba(255,255,255,.08); }

        .sidebar .brand .logo {
            width: 42px; height: 42px; border-radius: 13px;
            background: linear-gradient(135deg, var(--brand-2), var(--brand));
            display: grid; place-items: center; font-size: 21px; color: #fff;
        }

        .sidebar a.nav-link {
            color: #cbd5e1; border-radius: 10px; padding: 10px 14px; margin: 3px 10px;
            display: flex; gap: 11px; align-items: center; font-weight: 500;
        }

        .sidebar a.nav-link:hover { background: rgba(255,255,255,.06); color: #fff; }

        .sidebar a.nav-link.active {
            background: linear-gradient(135deg, var(--brand-2), var(--brand));
            color: #fff; box-shadow: 0 8px 18px -6px rgba(20,184,166,.7);
        }

        .content { flex: 1; min-width: 0; }

        .topbar { background: #fff; border-bottom: 1px solid #e2e8f0; padding: 14px 26px; position: sticky; top: 0; z-index: 10; }

        .card { border: 0; border-radius: 16px; box-shadow: 0 1px 2px rgba(15,23,42,.06), 0 12px 28px -18px rgba(15,23,42,.35); }

        .stat-icon { width: 54px; height: 54px; border-radius: 15px; display: grid; place-items: center; font-size: 25px; }

        .thumb { width: 48px; height: 48px; object-fit: cover; border-radius: 11px; border: 1px solid #e2e8f0; background: #f8fafc; }

        .badge-baik { background: #dcfce7; color: #166534; }
        .badge-rusak_ringan { background: #fef3c7; color: #92400e; }
        .badge-rusak_berat { background: #fee2e2; color: #991b1b; }

        @media (max-width: 991px) {
            .sidebar { position: fixed; left: -280px; transition: .25s ease; z-index: 1045; }
            .sidebar.open { left: 0; box-shadow: 0 0 40px rgba(0,0,0,.4); }
        }
    </style>
    @stack('styles')
</head>
<body>
<div class="app-shell">
    <aside class="sidebar" id="sidebar">
        <div class="brand">
            <div class="logo"><i class="bi bi-box-seam"></i></div>
            <div>
                <div class="fw-bold">SIMPEL RT</div>
                <div class="small text-white-50">Rumah Tangga RSUD</div>
            </div>
        </div>
        <nav class="py-2">
            <a class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}" href="{{ route('dashboard') }}">
                <i class="bi bi-speedometer2"></i> Dashboard
            </a>
            <a class="nav-link {{ request()->routeIs('barang.*') ? 'active' : '' }}" href="{{ route('barang.index') }}">
                <i class="bi bi-box-seam"></i> Data Barang
            </a>
            <a class="nav-link {{ request()->routeIs('kategori.*') ? 'active' : '' }}" href="{{ route('kategori.index') }}">
                <i class="bi bi-tags"></i> Kategori
            </a>
            <a class="nav-link" href="{{ route('barang.export') }}">
                <i class="bi bi-filetype-csv"></i> Unduh Rekap
            </a>
        </nav>
    </aside>

    <div class="content">
        <header class="topbar d-flex align-items-center justify-content-between">
            <div class="d-flex align-items-center gap-3">
                <button class="btn btn-light d-lg-none" onclick="document.getElementById('sidebar').classList.toggle('open')">
                    <i class="bi bi-list"></i>
                </button>
                <div>
                    <div class="fw-bold fs-5">@yield('title', 'Dashboard')</div>
                    <div class="text-secondary small">@yield('subtitle', '')</div>
                </div>
            </div>
            <div class="dropdown">
                <a class="d-flex align-items-center gap-2 text-decoration-none text-dark dropdown-toggle" data-bs-toggle="dropdown" href="#">
                    <span class="rounded-circle bg-dark text-white d-grid" style="width:36px;height:36px;place-items:center;">
                        {{ strtoupper(substr(auth()->user()->name ?? 'A', 0, 1)) }}
                    </span>
                    <span class="d-none d-sm-inline fw-semibold">{{ auth()->user()->name ?? 'Admin' }}</span>
                </a>
                <ul class="dropdown-menu dropdown-menu-end shadow border-0">
                    <li>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button class="dropdown-item" type="submit"><i class="bi bi-box-arrow-right me-2"></i>Keluar</button>
                        </form>
                    </li>
                </ul>
            </div>
        </header>

        <main class="p-3 p-md-4">
            @yield('content')
        </main>
    </div>
</div>

<div class="toast-container position-fixed top-0 end-0 p-3" id="toastArea" style="z-index:1200;">
    @foreach (['success' => 'check-circle-fill', 'error' => 'exclamation-triangle-fill'] as $type => $icon)
        @if (session($type))
            <div class="toast align-items-center text-bg-{{ $type === 'error' ? 'danger' : 'success' }} border-0" role="alert">
                <div class="d-flex">
                    <div class="toast-body"><i class="bi bi-{{ $icon }} me-2"></i>{{ session($type) }}</div>
                    <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast"></button>
                </div>
            </div>
        @endif
    @endforeach
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
    document.querySelectorAll('#toastArea .toast').forEach(function (el) {
        new bootstrap.Toast(el, { delay: 4500 }).show();
    });
</script>
@stack('scripts')
</body>
</html>
