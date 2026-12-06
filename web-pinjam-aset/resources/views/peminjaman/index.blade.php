@extends('layouts.app')
@php $admin = auth()->user()->isAdmin(); @endphp
@section('title', $admin ? 'Peminjaman' : 'Riwayat Saya')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
    <div>
        <h1 class="h3 fw-bold mb-0">{{ $admin ? 'Data Peminjaman' : 'Riwayat Peminjaman Saya' }}</h1>
        <p class="text-body-secondary mb-0">{{ $peminjaman->total() }} data</p>
    </div>
    <button type="button" class="btn btn-outline-secondary no-print" onclick="window.print()"><i class="bi bi-printer me-1"></i>Cetak</button>
</div>

<div class="hanya-cetak mb-3">
    <h2 class="h5 fw-bold mb-0">Laporan Peminjaman Aset Perusahaan</h2>
    <div class="small">
        Status: {{ $status ? \App\Models\Peminjaman::STATUS[$status][0] : 'Semua' }}
        @if ($dari || $sampai) · Periode: {{ $dari ?: '…' }} s.d. {{ $sampai ?: '…' }} @endif
        · Dicetak {{ now()->format('d/m/Y H:i') }}
    </div>
</div>

<form method="GET" class="card card-body mb-3 no-print">
    <div class="row g-2 align-items-end">
        <div class="col-sm-6 col-lg-3">
            <label class="form-label small" for="status">Status</label>
            <select id="status" name="status" class="form-select">
                <option value="">Semua status</option>
                @foreach (\App\Models\Peminjaman::STATUS as $kunci => [$label])
                    <option value="{{ $kunci }}" @selected($status === $kunci)>{{ $label }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-6 col-lg-2">
            <label class="form-label small" for="dari">Mulai dari</label>
            <input id="dari" type="date" name="dari" value="{{ $dari }}" class="form-control">
        </div>
        <div class="col-6 col-lg-2">
            <label class="form-label small" for="sampai">Mulai sampai</label>
            <input id="sampai" type="date" name="sampai" value="{{ $sampai }}" class="form-control">
        </div>
        @if ($admin)
            <div class="col-sm-6 col-lg-3">
                <label class="form-label small" for="cari">Cari</label>
                <input id="cari" type="search" name="cari" value="{{ $cari }}" class="form-control" placeholder="Nama peminjam / aset">
            </div>
        @endif
        <div class="col-auto">
            <button class="btn btn-primary">Saring</button>
            <a href="{{ route('peminjaman.index') }}" class="btn btn-link">Reset</a>
        </div>
    </div>
</form>

<div class="card">
    @if ($peminjaman->isEmpty())
        <div class="kosong"><i class="bi bi-journal"></i>Belum ada data peminjaman.</div>
    @else
        <div class="table-responsive">
            <table class="table table-hover">
                <thead>
                <tr>
                    <th>No.</th>
                    @if ($admin)<th>Peminjam</th>@endif
                    <th>Aset</th><th>Jadwal</th><th>Status</th><th>Keperluan</th>
                    <th class="no-print"></th>
                </tr>
                </thead>
                <tbody>
                @foreach ($peminjaman as $p)
                    <tr>
                        <td class="fw-semibold text-nowrap">{{ $p->kode }}</td>
                        @if ($admin)
                            <td>{{ $p->pengguna->nama }}<div class="small text-body-secondary">{{ $p->pengguna->jabatan }}</div></td>
                        @endif
                        <td><a href="{{ route('aset.show', $p->aset) }}" class="text-reset">{{ $p->aset->nama }}</a><div class="small text-body-secondary">{{ $p->aset->kategori }}</div></td>
                        <td class="text-nowrap small">
                            {{ $p->jadwal() }}
                            @if ($p->selesai_pada)<div class="text-body-secondary">Dikembalikan {{ $p->selesai_pada->format('d/m/Y H.i') }}</div>@endif
                        </td>
                        <td>
                            <span class="badge {{ $p->warnaStatus() }}">{{ $p->labelStatus() }}</span>
                            @if ($p->terlambat())<span class="badge text-bg-danger">Lewat waktu</span>@endif
                        </td>
                        <td class="small" style="min-width:11rem">
                            {{ $p->keperluan }}
                            @if ($p->catatan_admin)<div class="text-body-secondary"><i class="bi bi-chat-left-text me-1"></i>{{ $p->catatan_admin }}</div>@endif
                        </td>
                        <td class="no-print text-nowrap">
                            @if ($admin)
                                @include('partials.aksi-admin')
                            @elseif ($p->bisaDibatalkan())
                                <form method="POST" action="{{ route('peminjaman.batal', $p) }}" class="m-0" data-konfirmasi="Batalkan peminjaman {{ $p->kode }}?">
                                    @csrf
                                    <button class="btn btn-sm btn-outline-secondary">Batalkan</button>
                                </form>
                            @endif
                        </td>
                    </tr>
                @endforeach
                </tbody>
            </table>
        </div>
    @endif
</div>

<div class="mt-3">{{ $peminjaman->links() }}</div>

@if ($admin) @include('partials.modal-catatan') @endif
@endsection
