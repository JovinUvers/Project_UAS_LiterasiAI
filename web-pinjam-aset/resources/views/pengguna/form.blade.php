@extends('layouts.app')
@php $baru = ! $pengguna->exists; @endphp
@section('title', $baru ? 'Tambah Pengguna' : 'Ubah Pengguna')

@section('content')
<a href="{{ route('pengguna.index') }}" class="small text-decoration-none"><i class="bi bi-arrow-left me-1"></i>Kembali ke daftar pengguna</a>
<h1 class="h3 fw-bold mt-2 mb-4">{{ $baru ? 'Tambah Pengguna' : 'Ubah Akun '.$pengguna->nama_pengguna }}</h1>

<div class="card" style="max-width:640px">
    <div class="card-body p-4">
        <form method="POST" action="{{ $baru ? route('pengguna.store') : route('pengguna.update', $pengguna) }}">
            @csrf
            @unless ($baru) @method('PUT') @endunless

            <div class="row g-3">
                <div class="col-sm-6">
                    <label class="form-label" for="nama">Nama lengkap</label>
                    <input id="nama" name="nama" class="form-control @error('nama') is-invalid @enderror" value="{{ old('nama', $pengguna->nama) }}" required maxlength="100">
                    @error('nama')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col-sm-6">
                    <label class="form-label" for="jabatan">Jabatan / bagian <span class="text-body-secondary fw-normal">(opsional)</span></label>
                    <input id="jabatan" name="jabatan" class="form-control @error('jabatan') is-invalid @enderror" value="{{ old('jabatan', $pengguna->jabatan) }}" maxlength="100">
                    @error('jabatan')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col-sm-6">
                    <label class="form-label" for="nama_pengguna">Username</label>
                    <input id="nama_pengguna" name="nama_pengguna" class="form-control @error('nama_pengguna') is-invalid @enderror" value="{{ old('nama_pengguna', $pengguna->nama_pengguna) }}" required maxlength="50" autocomplete="off">
                    @error('nama_pengguna')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col-sm-6">
                    <label class="form-label" for="peran">Peran</label>
                    <select id="peran" name="peran" class="form-select @error('peran') is-invalid @enderror">
                        @foreach (\App\Models\Pengguna::PERAN as $kunci => $label)
                            <option value="{{ $kunci }}" @selected(old('peran', $pengguna->peran) === $kunci)>{{ $label }}</option>
                        @endforeach
                    </select>
                    @error('peran')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col-12">
                    <label class="form-label" for="password">Password</label>
                    <input id="password" name="password" type="password" class="form-control @error('password') is-invalid @enderror" {{ $baru ? 'required' : '' }} minlength="5" autocomplete="new-password">
                    @error('password')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    <div class="form-text">{{ $baru ? 'Minimal 5 karakter.' : 'Kosongkan bila password tidak diganti.' }}</div>
                </div>
            </div>

            <div class="d-flex gap-2 mt-4">
                <button class="btn btn-primary"><i class="bi bi-save me-1"></i>Simpan</button>
                <a href="{{ route('pengguna.index') }}" class="btn btn-outline-secondary">Batal</a>
            </div>
        </form>
    </div>
</div>
@endsection
