<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'PantauSarpras - Sistem Pelaporan Sarana & Prasarana')</title>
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
            font-size: 0.94rem;
        }
        .navbar-sarpras {
            background-color: var(--sarpras-primary);
            border-bottom: 2px solid var(--sarpras-primary-dark);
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
        .btn-outline-sarpras {
            color: var(--sarpras-primary);
            border-color: var(--sarpras-primary);
        }
        .btn-outline-sarpras:hover {
            background-color: var(--sarpras-primary);
            color: #fff;
        }
        .card-box {
            background: #fff;
            border: 1px solid var(--sarpras-border);
            border-radius: 6px;
        }
        .card-box .card-header {
            background-color: #f8f9fa;
            border-bottom: 1px solid var(--sarpras-border);
            font-weight: 600;
            padding: 0.75rem 1rem;
        }
        .status-tag {
            display: inline-block;
            font-size: 0.76rem;
            font-weight: 600;
            padding: 0.25rem 0.55rem;
            border-radius: 4px;
            border: 1px solid transparent;
        }
        .status-pending { background-color: #fff8e1; color: #8a5a00; border-color: #f5d78e; }
        .status-on_progress { background-color: #e8f1fb; color: #164e8c; border-color: #b8d4f2; }
        .status-delayed { background-color: #fdeee8; color: #9a3412; border-color: #f3c1ae; }
        .status-done { background-color: #e8f5ee; color: #14532d; border-color: #b5dfc7; }
    </style>
</head>
<body>
    @yield('content')
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    @stack('scripts')
</body>
</html>