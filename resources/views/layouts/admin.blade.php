<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>Admin Panel - InvenKampus</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700;900&display=swap" rel="stylesheet">
    <link href="{{ asset('css/invenkampus.css') }}" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <link href="{{ asset('css/admin.css') }}" rel="stylesheet">
</head>
<body>
<div class="admin-body">
    <div class="d-flex">
        <div class="sidebar">
            <div class="sidebar-heading">
                <i class="bi bi-shield-check" style="font-size:1.5rem;display:block;margin-bottom:.3rem"></i>
                ADMIN PANEL
            </div>
            <div class="nav flex-column">
                <a href="{{ route('admin.dashboard') }}" class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}"><i class="bi bi-speedometer2"></i><span>Dashboard</span></a>
                <a href="{{ route('admin.users.index') }}" class="nav-link {{ request()->routeIs('admin.users.*') ? 'active' : '' }}"><i class="bi bi-people"></i><span>Data Pengguna</span></a>
                <a href="{{ route('admin.items.index') }}" class="nav-link {{ request()->routeIs('admin.items.*') ? 'active' : '' }}"><i class="bi bi-box-seam"></i><span>Daftar Barang</span></a>
                <a href="{{ route('admin.loans.index') }}" class="nav-link {{ request()->routeIs('admin.loans.*') ? 'active' : '' }}"><i class="bi bi-list-check"></i><span>Manajemen Peminjaman</span></a>
                <a href="{{ route('admin.reports.index') }}" class="nav-link {{ request()->routeIs('admin.reports.*') ? 'active' : '' }}"><i class="bi bi-clipboard-data"></i><span>Laporan & Riwayat</span></a>
            </div>
            <div style="position:absolute;bottom:1rem;left:0;right:0;padding:0 1rem">
                <form method="post" action="{{ route('admin.logout') }}">
                    @csrf
                    <button type="submit" class="nav-link" style="color:rgba(255,255,255,0.5);font-size:.85rem;background:none;border:none;width:100%;text-align:left;cursor:pointer;display:flex;align-items:center;gap:.6rem;padding:.85rem 1.2rem">
                        <i class="bi bi-box-arrow-right"></i><span>Keluar</span>
                    </button>
                </form>
            </div>
        </div>
        <div id="content-wrapper">
            <div class="topbar">
                <h1>@yield('admin-title', 'Dashboard')</h1>
                <div class="d-flex align-items-center gap-2">
                    <span class="text-muted small">Halo, {{ session('admin_name', 'Admin') }}</span>
                </div>
            </div>
            @if(session('success'))
                <div class="alert alert-success m-3">{{ session('success') }}</div>
            @endif
            @if(session('error'))
                <div class="alert alert-danger m-3">{{ session('error') }}</div>
            @endif
            @if($errors->any())
                <div class="alert alert-danger m-3">{{ $errors->first() }}</div>
            @endif
            @yield('content')
        </div>
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
