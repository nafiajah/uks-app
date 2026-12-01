<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Admin UKS')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="{{ asset('css/admin.css') }}" rel="stylesheet">
    @stack('styles')
</head>
<body>
<div class="admin-shell">
    <aside class="admin-sidebar">
        <a class="admin-brand" href="{{ route('admin.dashboard') }}">
            <span class="admin-brand-mark">U</span>
            <span>UKS <small>ADMIN PANEL</small></span>
        </a>

        <div class="sidebar-label">MENU UTAMA</div>
        <nav class="admin-nav" aria-label="Navigasi admin">
            <a href="{{ route('admin.dashboard') }}" @class(['active' => request()->routeIs('dashboard', 'admin.dashboard')])>
                <span class="nav-mark">D</span><span>Dashboard</span>
            </a>
            <a href="{{ route('siswa.index') }}" @class(['active' => request()->routeIs('siswa.*')])>
                <span class="nav-mark">S</span><span>Data Siswa</span>
            </a>
            <a href="{{ route('obat.index') }}" @class(['active' => request()->routeIs('obat.*')])>
                <span class="nav-mark">O</span><span>Data Obat</span>
            </a>
            <a href="{{ route('kunjungan.index') }}" @class(['active' => request()->routeIs('kunjungan.*')])>
                <span class="nav-mark">K</span><span>Kunjungan</span>
            </a>
        </nav>

        <div class="sidebar-bottom">
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit"><span class="nav-mark">↪</span><span>Keluar</span></button>
            </form>
        </div>
    </aside>

    <div class="admin-main">
        <header class="admin-topbar">
            <div class="topbar-title">@yield('topbar_title', 'Unit Kesehatan Sekolah')</div>
            <div class="admin-account">
                <span class="account-avatar">{{ strtoupper(substr(auth()->user()->name, 0, 1)) }}</span>
                <span class="account-details">
                    <strong>{{ auth()->user()->name }}</strong>
                    <small>{{ auth()->user()->isAdmin() ? 'Administrator' : 'Pengguna' }}</small>
                </span>
            </div>
        </header>

        <main class="admin-content">
            @if (session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="status">
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
                </div>
            @endif

            @if (session('error'))
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    {{ session('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
                </div>
            @endif

            @if ($errors->any())
                <div class="alert alert-danger" role="alert">
                    <p class="fw-semibold mb-1">Periksa kembali data yang dimasukkan.</p>
                    <ul class="mb-0">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @yield('content')
        </main>
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
@stack('scripts')
</body>
</html>
