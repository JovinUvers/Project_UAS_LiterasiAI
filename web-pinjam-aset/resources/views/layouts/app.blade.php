<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Beranda') · {{ config('app.name') }}</title>
    <link rel="icon" href="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 16 16' fill='%230f766e'%3E%3Cpath d='M0 2a1 1 0 0 1 1-1h14a1 1 0 0 1 1 1v2a1 1 0 0 1-1 1v7.5a2.5 2.5 0 0 1-2.5 2.5h-9A2.5 2.5 0 0 1 1 12.5V5a1 1 0 0 1-1-1zm2 3v7.5A1.5 1.5 0 0 0 3.5 14h9a1.5 1.5 0 0 0 1.5-1.5V5zm13-3H1v2h14zM5 7.5a.5.5 0 0 1 .5-.5h5a.5.5 0 0 1 0 1h-5a.5.5 0 0 1-.5-.5'/%3E%3C/svg%3E">
    <link rel="stylesheet" href="{{ asset('vendor/bootstrap/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('vendor/bootstrap-icons/bootstrap-icons.min.css') }}">
    <link rel="stylesheet" href="{{ asset('css/app.css') }}?v={{ filemtime(public_path('css/app.css')) }}">
</head>
<body>
@php
    $u = auth()->user();
    if ($u->isAdmin()) {
        $menunggu = \App\Models\Peminjaman::where('status', 'menunggu')->count();
        $menu = [
            ['Dashboard', 'dashboard', 'bi-speedometer2', $menunggu, 'dashboard'],
            ['Aset', 'aset.index', 'bi-grid', null, 'aset.*'],
            ['Peminjaman', 'peminjaman.index', 'bi-journal-text', null, 'peminjaman.*'],
            ['Pengguna', 'pengguna.index', 'bi-people', null, 'pengguna.*'],
        ];
    } else {
        $menu = [
            ['Beranda', 'dashboard', 'bi-house', null, 'dashboard'],
            ['Daftar Aset', 'aset.index', 'bi-grid', null, 'aset.*'],
            ['Riwayat Saya', 'peminjaman.index', 'bi-clock-history', null, 'peminjaman.index'],
        ];
    }
@endphp

<nav class="navbar navbar-expand-lg app-navbar" data-bs-theme="dark">
    <div class="container-xl">
        <a class="navbar-brand" href="{{ route('dashboard') }}">
            <span class="brand-mark"><i class="bi bi-calendar2-check"></i></span>
            <span>PinjamAset</span>
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#menuUtama" aria-label="Buka menu">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="menuUtama">
            <ul class="navbar-nav me-auto ms-lg-3 my-2 my-lg-0 gap-lg-1">
                @foreach ($menu as [$label, $rute, $ikon, $jumlah, $pola])
                    @php $aktif = request()->routeIs($pola); @endphp
                    <li class="nav-item">
                        <a class="nav-link {{ $aktif ? 'active' : '' }}" href="{{ route($rute) }}">
                            <i class="bi {{ $ikon }} me-1"></i>{{ $label }}
                            @if ($jumlah)<span class="badge rounded-pill text-bg-warning ms-1">{{ $jumlah }}</span>@endif
                        </a>
                    </li>
                @endforeach
            </ul>
            <div class="d-flex align-items-center gap-3 pb-2 pb-lg-0">
                @if ($u->isKaryawan())
                    <a href="{{ route('peminjaman.create') }}" class="btn btn-light btn-sm {{ request()->routeIs('peminjaman.create') ? 'active' : '' }}"><i class="bi bi-plus-lg me-1"></i>Pinjam Aset</a>
                @endif
                <span class="app-user">
                    <span class="avatar">{{ $u->inisial() }}</span>
                    <span><span class="fw-semibold">{{ $u->nama }}</span><small>{{ $u->labelPeran() }}</small></span>
                </span>
                <form method="POST" action="{{ route('logout') }}" class="m-0">
                    @csrf
                    <button class="btn btn-sm btn-outline-light" title="Keluar"><i class="bi bi-box-arrow-right"></i><span class="d-lg-none ms-1">Keluar</span></button>
                </form>
            </div>
        </div>
    </div>
</nav>

<main class="container-xl py-4">
    @include('partials.flash')
    @yield('content')
</main>

<footer class="app-footer py-3 mt-4">
    <div class="container-xl d-flex flex-column flex-sm-row justify-content-between gap-1">
        <span>PinjamAset · Aplikasi Peminjaman Aset Perusahaan</span>
        <span>Kelompok 13</span>
    </div>
</footer>

<script src="{{ asset('vendor/bootstrap/bootstrap.bundle.min.js') }}"></script>
<script>
    // Konfirmasi sederhana untuk tombol berisiko: <form data-konfirmasi="Yakin?">
    document.querySelectorAll('form[data-konfirmasi]').forEach(f =>
        f.addEventListener('submit', e => { if (!confirm(f.dataset.konfirmasi)) e.preventDefault(); }));
</script>
@stack('scripts')
</body>
</html>
