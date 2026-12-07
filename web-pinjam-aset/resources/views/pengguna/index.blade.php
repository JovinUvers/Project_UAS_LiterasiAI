@extends('layouts.app')
@section('title', 'Pengguna')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
    <div>
        <h1 class="h3 fw-bold mb-0">Kelola Pengguna</h1>
        <p class="text-body-secondary mb-0">Akun admin dan karyawan yang bisa masuk ke aplikasi.</p>
    </div>
    <a href="{{ route('pengguna.create') }}" class="btn btn-primary"><i class="bi bi-person-plus me-1"></i>Tambah Pengguna</a>
</div>

<div class="card">
    <div class="table-responsive">
        <table class="table table-hover">
            <thead><tr><th>Nama</th><th>Username</th><th>Jabatan</th><th>Peran</th><th class="text-center">Pinjaman aktif</th><th></th></tr></thead>
            <tbody>
            @foreach ($pengguna as $u)
                <tr>
                    <td>
                        <div class="d-flex align-items-center gap-2">
                            <span class="avatar">{{ $u->inisial() }}</span>
                            <span class="fw-semibold">{{ $u->nama }}</span>
                            @if ($u->is(auth()->user()))<span class="badge text-bg-secondary">Kamu</span>@endif
                        </div>
                    </td>
                    <td><code>{{ $u->nama_pengguna }}</code></td>
                    <td>{{ $u->jabatan ?: '–' }}</td>
                    <td><span class="badge {{ $u->isAdmin() ? 'text-bg-primary' : 'text-bg-secondary' }}">{{ $u->labelPeran() }}</span></td>
                    <td class="text-center">{{ $u->pinjaman_aktif }}</td>
                    <td class="text-end text-nowrap">
                        <a href="{{ route('pengguna.edit', $u) }}" class="btn btn-sm btn-outline-secondary"><i class="bi bi-pencil"></i><span class="visually-hidden">Ubah</span></a>
                        @unless ($u->is(auth()->user()))
                            <form method="POST" action="{{ route('pengguna.destroy', $u) }}" class="d-inline" data-konfirmasi="Hapus akun {{ $u->nama_pengguna }}?">
                                @csrf @method('DELETE')
                                <button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i><span class="visually-hidden">Hapus</span></button>
                            </form>
                        @endunless
                    </td>
                </tr>
            @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection
