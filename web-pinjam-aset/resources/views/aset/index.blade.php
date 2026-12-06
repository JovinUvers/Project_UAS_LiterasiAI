@extends('layouts.app')
@section('title', 'Daftar Aset')

@section('content')
@php $admin = auth()->user()->isAdmin(); @endphp
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
    <div>
        <h1 class="h3 fw-bold mb-0">{{ $admin ? 'Aset Perusahaan' : 'Daftar Aset' }}</h1>
        <p class="text-body-secondary mb-0">{{ $aset->count() }} aset{{ $kategori ? ' · '.$kategori : '' }} · klik aset untuk melihat jadwalnya</p>
    </div>
    @if ($admin)
        <a href="{{ route('aset.create') }}" class="btn btn-primary"><i class="bi bi-plus-lg me-1"></i>Tambah Aset</a>
    @endif
</div>

<form method="GET" class="mb-3" role="search">
    @if ($kategori)<input type="hidden" name="kategori" value="{{ $kategori }}">@endif
    <div class="input-group">
        <span class="input-group-text bg-white"><i class="bi bi-search"></i></span>
        <input type="search" name="cari" value="{{ $cari }}" class="form-control" placeholder="Cari nama, kode, atau lokasi…" aria-label="Cari aset">
        <button class="btn btn-outline-primary">Cari</button>
    </div>
</form>

<div class="d-flex flex-wrap gap-2 mb-3">
    <a href="{{ route('aset.index', array_filter(['cari' => $cari])) }}" class="chip {{ ! $kategori ? 'active' : '' }}">Semua</a>
    @foreach ($semuaKategori as $nama)
        <a href="{{ route('aset.index', array_filter(['kategori' => $nama, 'cari' => $cari])) }}" class="chip {{ $kategori === $nama ? 'active' : '' }}">
            <i class="bi {{ \App\Models\Aset::KATEGORI[$nama] ?? 'bi-box-seam' }} me-1"></i>{{ $nama }}
        </a>
    @endforeach
</div>

@if ($aset->isEmpty())
    <div class="card"><div class="kosong"><i class="bi bi-search"></i>Tidak ada aset yang cocok.</div></div>
@else
    <div class="row g-3">
        @foreach ($aset as $a)
            @php $pakai = $dipakai[$a->id] ?? null; @endphp
            <div class="col-sm-6 col-lg-4">
                <div class="card h-100">
                    <div class="card-body d-flex flex-column">
                        <div class="d-flex gap-2 align-items-start mb-2">
                            <span class="ikon-aset"><i class="bi {{ $a->ikon() }}"></i></span>
                            <div class="flex-grow-1">
                                <a href="{{ route('aset.show', $a) }}" class="fw-semibold text-reset text-decoration-none stretched-link">{{ $a->nama }}</a>
                                <div class="small text-body-secondary">{{ $a->kode }} · {{ $a->kategori }}</div>
                            </div>
                        </div>
                        @if ($a->lokasi)<div class="small"><i class="bi bi-geo-alt me-1 text-body-secondary"></i>{{ $a->lokasi }}</div>@endif
                        @if ($a->keterangan)<div class="small text-body-secondary mt-1">{{ \Illuminate\Support\Str::limit($a->keterangan, 80) }}</div>@endif
                        <div class="mt-auto pt-3">
                            @if (! $a->bisa_dipinjam)
                                <span class="badge text-bg-secondary"><i class="bi bi-wrench me-1"></i>Tidak bisa dipinjam</span>
                            @elseif ($pakai)
                                <span class="badge text-bg-warning"><i class="bi bi-broadcast me-1"></i>Dipakai {{ $pakai->pengguna->nama }} s.d. {{ $pakai->selesai->format('d/m H.i') }}</span>
                            @else
                                <span class="badge text-bg-success"><i class="bi bi-check-circle me-1"></i>Bebas sekarang</span>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
@endif
@endsection
