<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Admin - PantauSarpras')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        :root {
            --sarpras-primary: #1b4d3e;
            --sarpras-primary-dark: #143b2f;
            --sarpras-bg: #f4f6f8;
            --sarpras-border: #d8dee4;
        }
        body {
            font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, "Helvetica Neue", Arial, sans-serif;
            background-color: var(--sarpras-bg);
            color: #212529;
            font-size: 0.93rem;
        }
        .topbar {
            background-color: var(--sarpras-primary);
            border-bottom: 2px solid var(--sarpras-primary-dark);
            min-height: 54px;
        }
        .admin-wrapper {
            display: flex;
            min-height: calc(100vh - 54px);
        }
        .sidebar {
            width: 235px;
            flex-shrink: 0;
            background: #ffffff;
            border-right: 1px solid var(--sarpras-border);
        }
        .sidebar-heading {
            font-size: 0.72rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            color: #6c757d;
            padding: 0.9rem 1rem 0.4rem;
        }
        .sidebar .nav-link {
            color: #343a40;
            font-weight: 500;
            padding: 0.55rem 1rem;
            border-left: 3px solid transparent;
            border-radius: 0;
            font-size: 0.9rem;
        }
        .sidebar .nav-link:hover {
            background-color: #f1f5f3;
            color: var(--sarpras-primary);
        }
        .sidebar .nav-link.active {
            background-color: #eaf3ef;
            color: var(--sarpras-primary);
            border-left-color: var(--sarpras-primary);
            font-weight: 600;
        }
        .btn-sarpras {
            background-color: var(--sarpras-primary);
            border-color: var(--sarpras-primary);
            color: #fff;
        }
        .btn-sarpras:hover, .btn-sarpras:focus {
            background-color: var(--sarpras-primary-dark);
            border-color: var(--sarpras-primary-dark);
            color: #fff;
        }
        .card-box {
            background: #ffffff;
            border: 1px solid var(--sarpras-border);
            border-radius: 6px;
        }
        .card-box .card-header {
            background-color: #f8f9fa;
            border-bottom: 1px solid var(--sarpras-border);
            font-weight: 600;
            padding: 0.7rem 1rem;
        }
        .status-tag {
            display: inline-block;
            font-size: 0.75rem;
            font-weight: 600;
            padding: 0.22rem 0.55rem;
            border-radius: 4px;
            border: 1px solid transparent;
        }
        .status-pending { background-color: #fff8e1; color: #8a5a00; border-color: #f5d78e; }
        .status-on_progress { background-color: #e8f1fb; color: #164e8c; border-color: #b8d4f2; }
        .status-delayed { background-color: #fdeee8; color: #9a3412; border-color: #f3c1ae; }
        .status-done { background-color: #e8f5ee; color: #14532d; border-color: #b5dfc7; }
        @media (max-width: 768px) {
            .admin-wrapper { flex-direction: column; }
            .sidebar { width: 100%; border-right: 0; border-bottom: 1px solid var(--sarpras-border); }
        }
    </style>
</head>
<body>
    <header class="topbar navbar navbar-dark px-3">
        <div class="d-flex align-items-center gap-2">
            <a href="{{ route('admin.dashboard') }}" class="navbar-brand fw-semibold mb-0 fs-6">
                <i class="bi bi-building-gear me-1"></i> PantauSarpras
            </a>
            <span class="text-white-50 small d-none d-sm-inline">| Panel Admin</span>
        </div>
        <div class="d-flex align-items-center gap-3">
            <div class="text-end text-white small d-none d-md-block">
                <div class="fw-semibold lh-1">{{ auth()->user()->name }}</div>
                <span class="text-white-50" style="font-size: 0.75rem;">{{ auth()->user()->email }}</span>
            </div>
            <form action="{{ route('logout') }}" method="POST" class="m-0">
                @csrf
                <button type="submit" class="btn btn-outline-light btn-sm">
                    <i class="bi bi-box-arrow-right me-1"></i> Keluar
                </button>
            </form>
        </div>
    </header>

    <div class="admin-wrapper">
        <aside class="sidebar py-2">
            <div class="sidebar-heading">Menu</div>
            <ul class="nav flex-column">
                <li class="nav-item">
                    <a href="{{ route('admin.dashboard') }}" class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                        <i class="bi bi-speedometer2 me-2"></i> Dashboard
                    </a>
                </li>
                <li class="nav-item">
                    <a href="{{ route('admin.reports.index') }}" class="nav-link {{ request()->routeIs('admin.reports.*') ? 'active' : '' }}">
                        <i class="bi bi-file-earmark-text me-2"></i> Data Laporan
                    </a>
                </li>
                <li class="nav-item">
                    <a href="{{ route('admin.facilities.index') }}" class="nav-link {{ request()->routeIs('admin.facilities.*') ? 'active' : '' }}">
                        <i class="bi bi-tools me-2"></i> Kategori Fasilitas
                    </a>
                </li>
                <li class="nav-item">
                    <a href="{{ route('admin.locations.index') }}" class="nav-link {{ request()->routeIs('admin.locations.*') ? 'active' : '' }}">
                        <i class="bi bi-geo-alt me-2"></i> Data Lokasi
                    </a>
                </li>
            </ul>

            <div class="sidebar-heading mt-2">Lainnya</div>
            <ul class="nav flex-column">
                <li class="nav-item">
                    <a href="{{ route('public.portal') }}" target="_blank" class="nav-link">
                        <i class="bi bi-box-arrow-up-right me-2"></i> Portal Pelapor
                    </a>
                </li>
            </ul>
        </aside>

        <main class="flex-fill p-3 p-md-4">
            @if (session('success'))
                <div class="alert alert-success alert-dismissible fade show py-2 small" role="alert">
                    <i class="bi bi-check-circle me-1"></i> {{ session('success') }}
                    <button type="button" class="btn-close btn-sm" data-bs-dismiss="alert"></button>
                </div>
            @endif

            @if ($errors->any())
                <div class="alert alert-danger py-2 small">
                    <ul class="mb-0 ps-3">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @yield('content')
        </main>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>