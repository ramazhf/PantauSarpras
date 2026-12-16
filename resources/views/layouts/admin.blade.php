<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Admin Panel — PantauSarpras')</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; background-color: #f8fafc; color: #0f172a; }
        .sidebar { width: 260px; min-height: 100vh; background: #0f172a; color: #cbd5e1; }
        .sidebar .nav-link { color: #94a3b8; font-weight: 500; border-radius: 12px; padding: 0.7rem 1rem; margin-bottom: 4px; transition: 0.2s; }
        .sidebar .nav-link:hover, .sidebar .nav-link.active { background: #1e293b; color: #ffffff; }
        .sidebar .nav-link.active { background: #2563eb; color: #ffffff; box-shadow: 0 4px 12px rgba(37, 99, 235, 0.35); }
        .card-panel { background: #fff; border: 1px solid #e2e8f0; border-radius: 16px; box-shadow: 0 4px 20px -6px rgba(15, 23, 42, 0.05); }
        .status-badge { font-weight: 600; font-size: 0.75rem; padding: 0.4em 0.85em; border-radius: 50rem; }
        .status-pending { background-color: #fef3c7; color: #b45309; }
        .status-on_progress { background-color: #dbeafe; color: #1d4ed8; }
        .status-delayed { background-color: #ffedd5; color: #c2410c; }
        .status-done { background-color: #dcfce7; color: #15803d; }
    </style>
</head>
<body>
<div class="d-flex">
    <!-- Sidebar -->
    <aside class="sidebar p-3 d-flex flex-column justify-content-between">
        <div>
            <div class="d-flex align-items-center gap-2 px-2 py-3 mb-3 border-bottom border-secondary border-opacity-25">
                <div class="bg-primary text-white rounded-3 px-2 py-1"><i class="bi bi-building-gear fs-5"></i></div>
                <div>
                    <div class="fw-bold text-white">PantauSarpras</div>
                    <small class="text-secondary" style="font-size: 0.72rem;">Admin Control Panel</small>
                </div>
            </div>

            <div class="small text-uppercase text-secondary fw-bold px-2 mb-2" style="font-size: 0.7rem;">Menu Utama</div>
            <ul class="nav flex-column">
                <li class="nav-item">
                    <a href="{{ route('admin.dashboard') }}" class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                        <i class="bi bi-grid-1x2-fill me-2"></i> Dashboard
                    </a>
                </li>
                <li class="nav-item">
                    <a href="{{ route('admin.reports.index') }}" class="nav-link {{ request()->routeIs('admin.reports.*') ? 'active' : '' }}">
                        <i class="bi bi-clipboard2-pulse-fill me-2"></i> Laporan Kerusakan
                    </a>
                </li>
                <li class="nav-item">
                    <a href="{{ route('admin.facilities.index') }}" class="nav-link {{ request()->routeIs('admin.facilities.*') ? 'active' : '' }}">
                        <i class="bi bi-tools me-2"></i> Kategori Fasilitas
                    </a>
                </li>
                <li class="nav-item">
                    <a href="{{ route('admin.locations.index') }}" class="nav-link {{ request()->routeIs('admin.locations.*') ? 'active' : '' }}">
                        <i class="bi bi-geo-alt-fill me-2"></i> Master Lokasi
                    </a>
                </li>
            </ul>

            <div class="small text-uppercase text-secondary fw-bold px-2 mt-4 mb-2" style="font-size: 0.7rem;">Pintasan</div>
            <ul class="nav flex-column">
                <li class="nav-item">
                    <a href="{{ route('public.portal') }}" target="_blank" class="nav-link">
                        <i class="bi bi-box-arrow-up-right me-2"></i> Lihat Portal Publik
                    </a>
                </li>
            </ul>
        </div>

        <div class="border-top border-secondary border-opacity-25 pt-3">
            <div class="d-flex align-items-center gap-2 px-2 mb-3">
                <div class="bg-primary bg-opacity-25 text-primary rounded-circle d-flex align-items-center justify-content-center fw-bold" style="width:36px;height:36px;">
                    {{ substr(auth()->user()->name, 0, 1) }}
                </div>
                <div class="overflow-hidden">
                    <div class="small fw-semibold text-white text-truncate">{{ auth()->user()->name }}</div>
                    <div class="text-secondary text-truncate" style="font-size: 0.72rem;">{{ auth()->user()->email }}</div>
                </div>
            </div>
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button class="btn btn-outline-danger btn-sm w-100 rounded-3">
                    <i class="bi bi-box-arrow-left me-1"></i> Keluar
                </button>
            </form>
        </div>
    </aside>

    <!-- Konten Utama -->
    <main class="flex-fill p-4">
        @if (session('success'))
            <div class="alert alert-success border-0 shadow-sm rounded-3 alert-dismissible fade show">
                <i class="bi bi-check-circle-fill me-2"></i> {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @if ($errors->any())
            <div class="alert alert-danger border-0 shadow-sm rounded-3">
                <ul class="mb-0 small">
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