<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Sistem Informasi Laundry') - LaundryAlfi</title>
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <style>
        body {
            font-family: system-ui, -apple-system, "Segoe UI", Roboto, "Helvetica Neue", Arial, sans-serif;
            background-color: #f8fafc;
        }

        /* TEMA KHUSUS ADMIN (Nuansa Executive Slate Dark / Indigo) */
        body.theme-admin {
            background-color: #f1f5f9;
        }
        body.theme-admin .main-navbar {
            background: linear-gradient(135deg, #0f172a 0%, #1e293b 100%) !important;
            border-bottom: 2px solid #3b82f6;
        }
        body.theme-admin .role-badge {
            background-color: #3b82f6 !important;
            color: #ffffff !important;
            box-shadow: 0 0 10px rgba(59, 130, 246, 0.5);
        }

        /* TEMA KHUSUS KASIR (Nuansa POS Kasir Ceria / Emerald Teal Fresh) */
        body.theme-kasir {
            background-color: #f0fdf4;
        }
        body.theme-kasir .main-navbar {
            background: linear-gradient(135deg, #065f46 0%, #047857 100%) !important;
            border-bottom: 2px solid #10b981;
        }
        body.theme-kasir .role-badge {
            background-color: #f59e0b !important;
            color: #000000 !important;
            box-shadow: 0 0 10px rgba(245, 158, 11, 0.4);
        }

        .card {
            border: none;
            box-shadow: 0 0.125rem 0.25rem rgba(0, 0, 0, 0.05);
            border-radius: 0.85rem;
        }
        .service-card {
            cursor: pointer;
            transition: all 0.25s ease-in-out;
            border: 2px solid transparent !important;
        }
        .service-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 12px 24px rgba(0,0,0,0.12) !important;
        }
        .service-card.selected {
            border-color: #0d6efd !important;
            background-color: #f0f7ff !important;
            box-shadow: 0 0 0 4px rgba(13, 110, 253, 0.25) !important;
        }
        .service-card.selected-kasir {
            border-color: #059669 !important;
            background-color: #ecfdf5 !important;
            box-shadow: 0 0 0 4px rgba(16, 185, 129, 0.25) !important;
        }
    </style>
</head>
<body class="@auth {{ Auth::user()->isAdmin() ? 'theme-admin' : 'theme-kasir' }} @endauth">
    @auth
    <nav class="navbar navbar-expand-lg navbar-dark main-navbar sticky-top shadow">
        <div class="container">
            <a class="navbar-brand d-flex align-items-center gap-2 fw-bold" href="{{ route('dashboard') }}">
                <i class="bi bi-water text-cyan"></i> LaundryAlfi
                @if(Auth::user()->isAdmin())
                    <span class="badge bg-primary fs-7 text-uppercase ms-1 px-2 py-1">Admin Panel</span>
                @else
                    <span class="badge bg-warning text-dark fs-7 text-uppercase ms-1 px-2 py-1">Kasir POS</span>
                @endif
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('dashboard') ? 'active fw-bold' : '' }}" href="{{ route('dashboard') }}">
                            <i class="bi bi-speedometer2 me-1"></i> Dashboard
                        </a>
                    </li>

                    @if(Auth::user()->isKasir())
                    <!-- Kasir Memiliki Menu Utama Pemesanan Kasir Cepat -->
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('transactions.create') ? 'active fw-bold' : '' }} text-warning" href="{{ route('transactions.create') }}">
                            <i class="bi bi-plus-circle-fill me-1"></i> <strong>Order Laundry Baru</strong>
                        </a>
                    </li>
                    @endif

                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('transactions.*') && !request()->routeIs('transactions.create') ? 'active fw-bold' : '' }}" href="{{ route('transactions.index') }}">
                            <i class="bi bi-receipt-cutoff me-1"></i> Rekap Transaksi
                        </a>
                    </li>

                    @if(Auth::user()->isAdmin())
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('services.*') ? 'active fw-bold' : '' }}" href="{{ route('services.index') }}">
                            <i class="bi bi-tags me-1"></i> Kelola Layanan
                        </a>
                    </li>
                    @endif

                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('reports.*') ? 'active fw-bold' : '' }}" href="{{ route('reports.index') }}">
                            <i class="bi bi-file-earmark-bar-graph me-1"></i> Laporan Keuangan
                        </a>
                    </li>
                </ul>

                <div class="d-flex align-items-center gap-3">
                    <div class="text-white text-end d-none d-md-block">
                        <div class="small fw-semibold">{{ Auth::user()->name }}</div>
                        <span class="badge role-badge text-uppercase">{{ Auth::user()->role }}</span>
                    </div>
                    <form action="{{ route('logout') }}" method="POST" class="d-inline">
                        @csrf
                        <button type="submit" class="btn btn-danger btn-sm fw-semibold shadow-sm" onclick="return confirm('Apakah Anda yakin ingin keluar / logout?')">
                            <i class="bi bi-box-arrow-right me-1"></i> Logout
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </nav>
    @else
    <nav class="navbar navbar-expand-lg navbar-dark bg-primary sticky-top shadow-sm">
        <div class="container">
            <a class="navbar-brand d-flex align-items-center gap-2 fw-bold" href="{{ route('home') }}">
                <i class="bi bi-water"></i> LaundryAlfi
            </a>
            <div class="d-flex gap-2">
                <a href="{{ route('login') }}" class="btn btn-outline-light btn-sm {{ request()->routeIs('login') ? 'active' : '' }}">
                    <i class="bi bi-box-arrow-in-right me-1"></i> Login
                </a>
                <a href="{{ route('register') }}" class="btn btn-light btn-sm fw-semibold {{ request()->routeIs('register') ? 'active' : '' }}">
                    <i class="bi bi-person-plus me-1"></i> Register
                </a>
            </div>
        </div>
    </nav>
    @endauth

    <main class="py-4">
        <div class="container">
            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show shadow-sm" role="alert">
                    <i class="bi bi-check-circle-fill me-2"></i> {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            @if(session('error'))
                <div class="alert alert-danger alert-dismissible fade show shadow-sm" role="alert">
                    <i class="bi bi-exclamation-triangle-fill me-2"></i> {{ session('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            @yield('content')
        </div>
    </main>

    <footer class="text-center text-muted py-3 mt-4">
        <small>&copy; {{ date('Y') }} Sistem Informasi LaundryAlfi - Aplikasi Manajemen Laundry Berbasis Web</small>
    </footer>

    <!-- Bootstrap Bundle with Popper -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    @yield('scripts')
</body>
</html>
