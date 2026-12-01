<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'UKS Sekolah')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="{{ asset('css/app.css') }}" rel="stylesheet">
    @stack('styles')
</head>
<body class="{{ request()->routeIs('login') ? 'login-page' : 'bg-body-tertiary' }}">
    @unless (request()->routeIs('login'))
    <nav class="navbar navbar-expand-lg navbar-dark uks-navbar shadow-sm">
        <div class="container">
            @auth
                <a class="navbar-brand fw-semibold" href="{{ route('dashboard') }}">UKS Sekolah</a>
            @else
                <a class="navbar-brand fw-semibold" href="{{ route('login') }}">UKS Sekolah</a>
            @endauth

            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNavbar"
                aria-controls="mainNavbar" aria-expanded="false" aria-label="Buka navigasi">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="mainNavbar">
                @auth
                    <ul class="navbar-nav me-auto">
                        <li class="nav-item"><a class="nav-link" href="{{ route('dashboard') }}">Dashboard</a></li>
                        <li class="nav-item"><a class="nav-link" href="{{ route('siswa.index') }}">Siswa</a></li>
                        <li class="nav-item"><a class="nav-link" href="{{ route('obat.index') }}">Obat</a></li>
                        <li class="nav-item"><a class="nav-link" href="{{ route('kunjungan.index') }}">Kunjungan</a></li>
                    </ul>
                    <div class="uks-navbar-account">
                        <span class="uks-account-avatar" aria-hidden="true">{{ strtoupper(substr(auth()->user()->name, 0, 1)) }}</span>
                        <span class="uks-account-details">
                            <span class="uks-account-name">{{ auth()->user()->name }}</span>
                            <span class="uks-account-role">{{ ucfirst(auth()->user()->role) }}</span>
                        </span>
                        <form class="uks-logout-form" action="{{ route('logout') }}" method="POST">
                            @csrf
                            <button type="submit" class="btn btn-sm uks-logout-btn">Keluar</button>
                        </form>
                    </div>
                @endauth
            </div>
        </div>
    </nav>
    @endunless

    <main class="{{ request()->routeIs('login') ? 'login-main' : 'container py-4 py-lg-5' }}">
        @if (session('error'))
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                {{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
            </div>
        @endif

        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="status">
                {{ session('success') }}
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

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
