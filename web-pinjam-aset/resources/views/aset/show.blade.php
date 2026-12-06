@extends('layouts.app')
@section('title', $aset->nama)

@section('content')
@php $admin = auth()->user()->isAdmin(); @endphp
<a href="{{ route('aset.index') }}" class="small text-decoration-none"><i class="bi bi-arrow-left me-1"></i>Kembali ke daftar aset</a>

<div class="d-flex flex-wrap justify-content-between align-items-start gap-3 mt-2 mb-4">
    <div class="d-flex gap-3 align-items-center">
        <span class="ikon-aset" style="width:3.2rem;height:3.2rem;font-size:1.5rem"><i class="bi {{ $aset->ikon() }}"></i></span>
        <div>
            <h1 class="h3 fw-bold mb-0">{{ $aset->nama }}</h1>
            <div class="text-body-secondary">{{ $aset->kode }} · {{ $aset->kategori }}@if ($aset->lokasi) · {{ $aset->lokasi }}@endif</div>
        </div>
    </div>
    <div class="d-flex gap-2">
        @if ($admin)
            <a href="{{ route('aset.edit', $aset) }}" class="btn btn-outline-secondary"><i class="bi bi-pencil me-1"></i>Ubah</a>
            <form method="POST" action="{{ route('aset.destroy', $aset) }}" class="m-0" data-konfirmasi="Hapus {{ $aset->nama }}?">
                @csrf @method('DELETE')
                <button class="btn btn-outline-danger"><i class="bi bi-trash me-1"></i>Hapus</button>
            </form>
        @elseif ($aset->bisa_dipinjam)
            <a href="{{ route('peminjaman.create', ['aset' => $aset->id]) }}" class="btn btn-primary"><i class="bi bi-calendar-plus me-1"></i>Pinjam aset ini</a>
        @endif
    </div>
</div>

<div class="row g-4">
    <div class="col-lg-4">
        <div class="card mb-4">
            <div class="card-header">Status sekarang</div>
            <div class="card-body">
                @if (! $aset->bisa_dipinjam)
                    <span class="badge text-bg-secondary mb-2"><i class="bi bi-wrench me-1"></i>Tidak bisa dipinjam</span>
                    <p class="small text-body-secondary mb-0">Aset sedang diperbaiki atau tidak dipinjamkan.</p>
                @elseif ($sekarang)
                    <span class="badge text-bg-warning mb-2"><i class="bi bi-broadcast me-1"></i>Sedang dipakai</span>
                    <p class="small mb-0">{{ $sekarang->pengguna->nama }} · s.d. {{ $sekarang->selesai->format('d/m/Y H.i') }}</p>
                @else
                    <span class="badge text-bg-success"><i class="bi bi-check-circle me-1"></i>Bebas sekarang</span>
                @endif
            </div>
        </div>
        @if ($aset->keterangan)
            <div class="card">
                <div class="card-header">Keterangan</div>
                <div class="card-body small" style="white-space:pre-line">{{ $aset->keterangan }}</div>
            </div>
        @endif
    </div>

    <div class="col-lg-8">
        <div class="card mb-4">
            <div class="card-header"><i class="bi bi-calendar-week me-1"></i>Jadwal terpakai (sudah disetujui)</div>
            @if ($jadwal->isEmpty())
                <div class="kosong"><i class="bi bi-calendar-check"></i>Belum ada jadwal. Aset bebas dipinjam kapan saja.</div>
            @else
                <ul class="list-group list-group-flush">
                    @foreach ($jadwal as $p)
                        <li class="list-group-item d-flex justify-content-between align-items-center gap-2">
                            <div>
                                <div class="fw-semibold">{{ $p->jadwal() }}</div>
                                <div class="small text-body-secondary">{{ $p->pengguna->nama }} · {{ $p->keperluan }}</div>
                            </div>
                            @if ($p->terlambat())
                                <span class="badge text-bg-danger">Lewat waktu</span>
                            @elseif ($p->sedangBerjalan())
                                <span class="badge text-bg-warning">Berjalan</span>
                            @endif
                        </li>
                    @endforeach
                </ul>
            @endif
        </div>

        @if ($menunggu->isNotEmpty())
            <div class="card">
                <div class="card-header"><i class="bi bi-hourglass-split me-1 text-warning"></i>Pengajuan menunggu persetujuan</div>
                <ul class="list-group list-group-flush">
                    @foreach ($menunggu as $p)
                        <li class="list-group-item d-flex justify-content-between align-items-center gap-2">
                            <div>
                                <div class="fw-semibold">{{ $p->jadwal() }}</div>
                                <div class="small text-body-secondary">{{ $p->pengguna->nama }} · {{ $p->keperluan }}</div>
                            </div>
                            @if ($admin) @include('partials.aksi-admin') @endif
                        </li>
                    @endforeach
                </ul>
            </div>
        @endif
    </div>
</div>

@if ($admin) @include('partials.modal-catatan') @endif
@endsection
