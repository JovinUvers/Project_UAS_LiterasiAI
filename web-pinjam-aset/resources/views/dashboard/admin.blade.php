@extends('layouts.app')
@section('title', 'Dashboard')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
    <div>
        <h1 class="h3 fw-bold mb-0">Dashboard Admin</h1>
        <p class="text-body-secondary mb-0">{{ now()->translatedFormat('l, d F Y') }}</p>
    </div>
    <a href="{{ route('aset.create') }}" class="btn btn-primary"><i class="bi bi-plus-lg me-1"></i>Tambah Aset</a>
</div>

<div class="row g-3 mb-4">
    @foreach ([
        ['Aset terdaftar', $jumlahAset, 'bi-grid', '#ccfbf1', '#0f766e', route('aset.index')],
        ['Menunggu persetujuan', $menunggu->count(), 'bi-hourglass-split', '#fef3c7', '#92400e', route('peminjaman.index', ['status' => 'menunggu'])],
        ['Sedang dipakai', $berjalan->count(), 'bi-broadcast', '#cffafe', '#155e75', route('peminjaman.index', ['status' => 'disetujui'])],
        ['Jadwal hari ini', $hariIni, 'bi-calendar-day', '#e0e7ff', '#3730a3', route('peminjaman.index', ['status' => 'disetujui', 'dari' => today()->toDateString(), 'sampai' => today()->toDateString()])],
    ] as [$label, $angka, $ikon, $bg, $fg, $link])
        <div class="col-6 col-lg-3">
            <a href="{{ $link }}" class="card h-100 text-decoration-none text-reset">
                <div class="card-body stat">
                    <span class="stat-ikon" style="background:{{ $bg }};color:{{ $fg }}"><i class="bi {{ $ikon }}"></i></span>
                    <div><div class="stat-angka">{{ $angka }}</div><div class="stat-label">{{ $label }}</div></div>
                </div>
            </a>
        </div>
    @endforeach
</div>

<div class="card mb-4">
    <div class="card-header"><i class="bi bi-hourglass-split me-1 text-warning"></i>Pengajuan menunggu persetujuan</div>
    @if ($menunggu->isEmpty())
        <div class="kosong"><i class="bi bi-inbox"></i>Tidak ada pengajuan baru.</div>
    @else
        <div class="table-responsive">
            <table class="table table-hover">
                <thead><tr><th>No.</th><th>Peminjam</th><th>Aset</th><th>Jadwal</th><th>Keperluan</th><th></th></tr></thead>
                <tbody>
                @foreach ($menunggu as $p)
                    @php $bentrok = $p->aset->bentrokDengan($p->mulai, $p->selesai, $p->id); @endphp
                    <tr>
                        <td class="text-nowrap fw-semibold">{{ $p->kode }}</td>
                        <td>{{ $p->pengguna->nama }}</td>
                        <td><a href="{{ route('aset.show', $p->aset) }}" class="text-reset">{{ $p->aset->nama }}</a></td>
                        <td class="small text-nowrap">
                            {{ $p->jadwal() }}
                            @if ($bentrok)<div class="text-danger fw-semibold"><i class="bi bi-exclamation-triangle me-1"></i>Bentrok dengan {{ $bentrok->kode }}</div>@endif
                        </td>
                        <td>{{ $p->keperluan }}</td>
                        <td>@include('partials.aksi-admin')</td>
                    </tr>
                @endforeach
                </tbody>
            </table>
        </div>
    @endif
</div>

<div class="row g-4">
    <div class="col-lg-6">
        <div class="card h-100">
            <div class="card-header"><i class="bi bi-broadcast me-1 text-info"></i>Sedang dipakai</div>
            @if ($berjalan->isEmpty())
                <div class="kosong"><i class="bi bi-check2-circle"></i>Tidak ada aset yang sedang dipakai.</div>
            @else
                <ul class="list-group list-group-flush">
                    @foreach ($berjalan as $p)
                        <li class="list-group-item d-flex gap-2 align-items-center">
                            <div class="flex-grow-1">
                                <div class="fw-semibold">{{ $p->aset->nama }}</div>
                                <div class="small text-body-secondary">{{ $p->pengguna->nama }} · s.d. {{ $p->selesai->format('d/m H.i') }}
                                    @if ($p->terlambat())<span class="badge text-bg-danger ms-1">Lewat waktu</span>@endif
                                </div>
                            </div>
                            @include('partials.aksi-admin')
                        </li>
                    @endforeach
                </ul>
            @endif
        </div>
    </div>
    <div class="col-lg-6">
        <div class="card h-100">
            <div class="card-header"><i class="bi bi-calendar-week me-1 text-primary"></i>Jadwal berikutnya</div>
            @if ($mendatang->isEmpty())
                <div class="kosong"><i class="bi bi-calendar"></i>Belum ada jadwal yang disetujui.</div>
            @else
                <ul class="list-group list-group-flush">
                    @foreach ($mendatang as $p)
                        <li class="list-group-item">
                            <div class="fw-semibold">{{ $p->aset->nama }}</div>
                            <div class="small text-body-secondary">{{ $p->jadwal() }} · {{ $p->pengguna->nama }}</div>
                        </li>
                    @endforeach
                </ul>
            @endif
        </div>
    </div>
</div>

@include('partials.modal-catatan')
@endsection
