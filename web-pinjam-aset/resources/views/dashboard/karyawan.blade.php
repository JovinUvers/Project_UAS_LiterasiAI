@extends('layouts.app')
@section('title', 'Beranda')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
    <div>
        <h1 class="h3 fw-bold mb-0">Halo, {{ auth()->user()->nama }}</h1>
        <p class="text-body-secondary mb-0">Pinjam ruang meeting, alat shooting, dan aset perusahaan lainnya.</p>
    </div>
    <a href="{{ route('peminjaman.create') }}" class="btn btn-primary"><i class="bi bi-plus-lg me-1"></i>Pinjam Aset</a>
</div>

<div class="card mb-4">
    <div class="card-header">Peminjaman aktif</div>
    @if ($aktif->isEmpty())
        <div class="kosong">
            <i class="bi bi-inbox"></i>
            Kamu belum punya jadwal peminjaman.
            <div class="mt-3"><a href="{{ route('aset.index') }}" class="btn btn-outline-primary btn-sm">Lihat daftar aset</a></div>
        </div>
    @else
        <ul class="list-group list-group-flush">
            @foreach ($aktif as $p)
                <li class="list-group-item d-flex gap-3 align-items-start py-3">
                    <span class="ikon-aset"><i class="bi {{ $p->aset->ikon() }}"></i></span>
                    <div class="flex-grow-1">
                        <div class="fw-semibold">{{ $p->aset->nama }}</div>
                        <div class="small text-body-secondary">{{ $p->kode }} · {{ $p->jadwal() }} · {{ $p->keperluan }}</div>
                        @if ($p->terlambat())
                            <div class="small text-danger fw-semibold mt-1"><i class="bi bi-alarm me-1"></i>Sudah lewat waktu selesai. Segera kembalikan / lapor ke admin.</div>
                        @elseif ($p->sedangBerjalan())
                            <div class="small text-primary fw-semibold mt-1"><i class="bi bi-broadcast me-1"></i>Sedang kamu pakai. Admin akan menandai selesai saat aset dikembalikan.</div>
                        @endif
                    </div>
                    <div class="d-flex flex-column align-items-end gap-2 text-nowrap">
                        <span class="badge {{ $p->warnaStatus() }}">{{ $p->labelStatus() }}</span>
                        @if ($p->bisaDibatalkan())
                            <form method="POST" action="{{ route('peminjaman.batal', $p) }}" class="m-0" data-konfirmasi="Batalkan peminjaman {{ $p->kode }}?">
                                @csrf
                                <button class="btn btn-sm btn-outline-secondary">Batalkan</button>
                            </form>
                        @endif
                    </div>
                </li>
            @endforeach
        </ul>
    @endif
</div>

<div class="card">
    <div class="card-header d-flex justify-content-between">
        <span>Riwayat terakhir</span>
        <a href="{{ route('peminjaman.index') }}" class="small fw-normal">Lihat semua</a>
    </div>
    @if ($terakhir->isEmpty())
        <div class="kosong"><i class="bi bi-clock-history"></i>Belum ada riwayat.</div>
    @else
        <ul class="list-group list-group-flush">
            @foreach ($terakhir as $p)
                <li class="list-group-item d-flex justify-content-between align-items-center gap-2">
                    <div>
                        {{ $p->aset->nama }}
                        <div class="small text-body-secondary">{{ $p->kode }} · {{ $p->jadwal() }}
                            @if ($p->status === 'ditolak' && $p->catatan_admin) · Alasan: {{ $p->catatan_admin }} @endif
                        </div>
                    </div>
                    <span class="badge {{ $p->warnaStatus() }}">{{ $p->labelStatus() }}</span>
                </li>
            @endforeach
        </ul>
    @endif
</div>
@endsection
