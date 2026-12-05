<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Masuk · {{ config('app.name') }}</title>
    <link rel="stylesheet" href="{{ asset('vendor/bootstrap/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('vendor/bootstrap-icons/bootstrap-icons.min.css') }}">
    <link rel="stylesheet" href="{{ asset('css/app.css') }}?v={{ filemtime(public_path('css/app.css')) }}">
</head>
<body class="halaman-masuk d-flex align-items-center justify-content-center p-3">
<main class="kotak-masuk w-100">
    <div class="text-center text-white mb-4">
        <span class="brand-mark mb-2" style="width:3.2rem;height:3.2rem;font-size:1.5rem"><i class="bi bi-calendar2-check"></i></span>
        <h1 class="h4 fw-bold mb-1">PinjamAset</h1>
        <p class="mb-0" style="color:#ccfbf1">Aplikasi Peminjaman Aset Perusahaan</p>
    </div>

    <div class="card shadow">
        <div class="card-body p-4">
            <h2 class="h5 fw-bold mb-3">Masuk</h2>
            @include('partials.flash')
            <form method="POST" action="{{ route('login.store') }}" novalidate>
                @csrf
                <div class="mb-3">
                    <label for="nama_pengguna" class="form-label">Username</label>
                    <input type="text" id="nama_pengguna" name="nama_pengguna" value="{{ old('nama_pengguna') }}"
                           class="form-control @error('nama_pengguna') is-invalid @enderror" autocomplete="username" autofocus required>
                    @error('nama_pengguna')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="mb-3">
                    <label for="password" class="form-label">Password</label>
                    <input type="password" id="password" name="password"
                           class="form-control @error('password') is-invalid @enderror" autocomplete="current-password" required>
                    @error('password')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="form-check mb-3">
                    <input class="form-check-input" type="checkbox" name="ingat" id="ingat" value="1">
                    <label class="form-check-label" for="ingat">Ingat saya</label>
                </div>
                <button class="btn btn-primary w-100 py-2"><i class="bi bi-box-arrow-in-right me-1"></i>Masuk</button>
            </form>

            @if (config('app.env') === 'local')
                <div class="akun-demo p-3 mt-4">
                    <div class="fw-semibold mb-1"><i class="bi bi-info-circle me-1"></i>Akun percobaan</div>
                    <div>Admin: <code>Admin1</code> / <code>Admin</code></div>
                    <div>Karyawan: <code>Victor</code> / <code>Karyawan1</code></div>
                </div>
            @endif
        </div>
    </div>
</main>
</body>
</html>
