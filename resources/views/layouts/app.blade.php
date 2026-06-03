<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title') - Sistem Inventaris</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        :root {
            --primary-color: #4e73df;
            --secondary-color: #858796;
        }

        body {
            background-color: #f8f9fc;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        .sidebar {
            position: fixed;
            left: 0;
            top: 0;
            height: 100vh;
            width: 250px;
            background: linear-gradient(180deg, #4e73df 10%, #224abe 100%);
            padding-top: 20px;
            overflow-y: auto;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
        }

        .sidebar .nav-item {
            margin: 0;
        }

        .sidebar .nav-link {
            color: rgba(255,255,255,0.8);
            padding: 1rem 1.5rem;
            border-left: 3px solid transparent;
            transition: all 0.3s ease;
        }

        .sidebar .nav-link:hover,
        .sidebar .nav-link.active {
            color: #fff;
            background-color: rgba(255,255,255,0.1);
            border-left-color: #fff;
        }

        .main-content {
            margin-left: 250px;
            padding: 20px;
        }

        .navbar {
            background: white;
            border-bottom: 2px solid #e3e6f0;
            margin-bottom: 30px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.05);
        }

        .navbar-brand {
            color: var(--primary-color) !important;
            font-weight: bold;
            font-size: 1.3rem;
        }

        .card {
            border: none;
            box-shadow: 0 0.15rem 1.75rem 0 rgba(58, 59, 69, 0.15);
            border-radius: 0.35rem;
        }

        .card-header {
            background-color: var(--primary-color);
            color: white;
            border: none;
            border-radius: 0.35rem 0.35rem 0 0;
        }

        .btn-primary {
            background-color: var(--primary-color);
            border-color: var(--primary-color);
        }

        .btn-primary:hover {
            background-color: #224abe;
            border-color: #224abe;
        }

        .alert {
            border: none;
            border-radius: 0.35rem;
        }

        .stat-card {
            border-left: 4px solid var(--primary-color);
            background: white;
            padding: 20px;
            border-radius: 5px;
            box-shadow: 0 0.15rem 1.75rem 0 rgba(58, 59, 69, 0.15);
        }

        .stat-card.info {
            border-left-color: #4e73df;
        }

        .stat-card.warning {
            border-left-color: #f6c23e;
        }

        .stat-card.danger {
            border-left-color: #e74a3b;
        }

        .stat-card.success {
            border-left-color: #1cc88a;
        }

        .stat-value {
            font-size: 2rem;
            font-weight: bold;
            color: var(--primary-color);
        }

        .stat-label {
            color: #858796;
            font-size: 0.9rem;
        }

        table {
            background: white;
        }

        th {
            background-color: var(--primary-color);
            color: white;
            border: none;
        }

        .badge {
            padding: 0.5rem 0.75rem;
        }

        .breadcrumb {
            background-color: transparent;
            margin-bottom: 20px;
        }

        .breadcrumb-item.active {
            color: var(--primary-color);
        }

        .search-box {
            margin-bottom: 20px;
        }

        .form-control:focus,
        .form-select:focus {
            border-color: var(--primary-color);
            box-shadow: 0 0 0 0.2rem rgba(78, 115, 223, 0.25);
        }

        @media (max-width: 768px) {
            .sidebar {
                width: 0;
                left: -250px;
            }
            .main-content {
                margin-left: 0;
            }
        }
    </style>
    @yield('extra-css')
</head>
<body>
    <div class="sidebar">
        <nav class="nav flex-column">
            @auth
                @if(auth()->user()->role === 'admin')
                    <a class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}" href="{{ route('admin.dashboard') }}">
                        <i class="fas fa-chart-line"></i> Dashboard
                    </a>
                    <a class="nav-link {{ request()->routeIs('barang.*') ? 'active' : '' }}" href="{{ route('barang.index') }}">
                        <i class="fas fa-cube"></i> Barang
                    </a>
                    <a class="nav-link {{ request()->routeIs('peminjaman.*') ? 'active' : '' }}" href="{{ route('peminjaman.index') }}">
                        <i class="fas fa-exchange-alt"></i> Peminjaman
                    </a>
                @elseif(auth()->user()->role === 'petugas')
                    <a class="nav-link {{ request()->routeIs('petugas.dashboard') ? 'active' : '' }}" href="{{ route('petugas.dashboard') }}">
                        <i class="fas fa-chart-line"></i> Dashboard
                    </a>
                    <a class="nav-link {{ request()->routeIs('petugas.barang.*') ? 'active' : '' }}" href="{{ route('petugas.barang.index') }}">
                        <i class="fas fa-cube"></i> Barang
                    </a>
                    <a class="nav-link {{ request()->routeIs('petugas.peminjaman.*') ? 'active' : '' }}" href="{{ route('petugas.peminjaman.index') }}">
                        <i class="fas fa-exchange-alt"></i> Peminjaman
                    </a>
                @else
                    <a class="nav-link {{ request()->routeIs('user.dashboard') ? 'active' : '' }}" href="{{ route('user.dashboard') }}">
                        <i class="fas fa-home"></i> Dashboard
                    </a>
                    <a class="nav-link {{ request()->routeIs('barang.user') ? 'active' : '' }}" href="{{ route('barang.user') }}">
                        <i class="fas fa-cube"></i> Barang
                    </a>
                    <a class="nav-link {{ request()->routeIs('peminjaman.user*') ? 'active' : '' }}" href="{{ route('peminjaman.user') }}">
                        <i class="fas fa-exchange-alt"></i> Peminjaman
                    </a>
                @endif
            @endauth
        </nav>
    </div>

    <div class="main-content">
        <nav class="navbar navbar-expand-lg navbar-light">
            <div class="container-fluid">
                <span class="navbar-brand">Sistem Inventaris Peminjaman Barang</span>
                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                    <span class="navbar-toggler-icon"></span>
                </button>
                <div class="collapse navbar-collapse" id="navbarNav">
                    <ul class="navbar-nav ms-auto">
                        @auth
                            <li class="nav-item">
                                <span class="nav-link">
                                    <i class="fas fa-user"></i> {{ auth()->user()->name }}
                                    <span class="badge bg-primary ms-2">{{ auth()->user()->role === 'admin' ? 'Admin' : 'User' }}</span>
                                </span>
                            </li>
                            <li class="nav-item">
                                <form action="{{ route('auth.logout') }}" method="POST" style="display:inline;">
                                    @csrf
                                    <button type="submit" class="nav-link btn btn-link" style="color: #6c757d;">
                                        <i class="fas fa-sign-out-alt"></i> Logout
                                    </button>
                                </form>
                            </li>
                        @else
                            <li class="nav-item">
                                <a class="nav-link" href="{{ route('auth.login.view') }}">
                                    <i class="fas fa-sign-in-alt"></i> Login
                                </a>
                            </li>
                        @endauth
                    </ul>
                </div>
            </div>
        </nav>

        @if ($errors->any())
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <strong>Error!</strong>
                <ul class="mb-0">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @if (session('error'))
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                {{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        <!-- Notifikasi Stok Menipis -->
        @php
            $barangMenipis = \App\Models\Barang::where('stok', '<=', 5)->get();
        @endphp

        @if($barangMenipis->count() > 0)
            <div class="alert alert-warning alert-dismissible fade show" role="alert">
                <strong><i class="fas fa-bell"></i> Peringatan Stok Menipis!</strong><br>
                Barang-barang berikut memiliki stok yang menipis:
                <ul class="mb-0 mt-2">
                    @foreach($barangMenipis as $barang)
                        <li><strong>{{ $barang->nama_barang }}</strong> - Stok: {{ $barang->stok }} unit</li>
                    @endforeach
                </ul>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @yield('content')
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js@3.7.0/dist/chart.min.js"></script>
    @yield('extra-js')
</body>
</html>
