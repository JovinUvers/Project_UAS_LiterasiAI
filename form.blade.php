@extends('layouts.app')
@php $baru = ! $aset->exists; @endphp
@section('title', $baru ? 'Tambah Aset' : 'Ubah Aset')

@section('content')
<a href="{{ $baru ? route('aset.index') : route('aset.show', $aset) }}" class="small text-decoration-none"><i class="bi bi-arrow-left me-1"></i>Kembali</a>
<h1 class="h3 fw-bold mt-2 mb-4">{{ $baru ? 'Tambah Aset' : 'Ubah '.$aset->nama }}</h1>

<div class="card" style="max-width:760px">
    <div class="card-body p-4">
        <form method="POST" action="{{ $baru ? route('aset.store') : route('aset.update', $aset) }}">
            @csrf
            @unless ($baru) @method('PUT') @endunless

            <div class="row g-3">
                <div class="col-sm-4">
                    <label class="form-label" for="kode">Kode</label>
                    <input id="kode" name="kode" class="form-control @error('kode') is-invalid @enderror" value="{{ old('kode', $aset->kode) }}" required maxlength="20">
                    @error('kode')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col-sm-8">
                    <label class="form-label" for="nama">Nama aset</label>
                    <input id="nama" name="nama" class="form-control @error('nama') is-invalid @enderror" value="{{ old('nama', $aset->nama) }}" required maxlength="100" placeholder="misal: Ruang Meeting Mawar, Kamera Sony A7 IV">
                    @error('nama')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col-sm-6">
                    <label class="form-label" for="kategori">Kategori</label>
                    <input id="kategori" name="kategori" list="daftarKategori" class="form-control @error('kategori') is-invalid @enderror" value="{{ old('kategori', $aset->kategori) }}" required maxlength="50">
                    <datalist id="daftarKategori">
                        @foreach (\App\Models\Aset::daftarKategori() as $k)<option value="{{ $k }}">@endforeach
                    </datalist>
                    <div class="form-text">Pilih dari saran atau ketik kategori baru.</div>
                    @error('kategori')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col-sm-6">
                    <label class="form-label" for="lokasi">Lokasi <span class="text-body-secondary fw-normal">(opsional)</span></label>
                    <input id="lokasi" name="lokasi" class="form-control @error('lokasi') is-invalid @enderror" value="{{ old('lokasi', $aset->lokasi) }}" maxlength="100" placeholder="misal: Lantai 2">
                    @error('lokasi')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col-12">
                    <label class="form-label" for="keterangan">Keterangan <span class="text-body-secondary fw-normal">(opsional)</span></label>
                    <textarea id="keterangan" name="keterangan" rows="3" class="form-control @error('keterangan') is-invalid @enderror" placeholder="Kapasitas, spesifikasi, kelengkapan, aturan pemakaian…">{{ old('keterangan', $aset->keterangan) }}</textarea>
                    @error('keterangan')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col-12">
                    <div class="form-check form-switch">
                        <input class="form-check-input" type="checkbox" role="switch" id="bisa_dipinjam" name="bisa_dipinjam" value="1" @checked(old('bisa_dipinjam', $aset->bisa_dipinjam))>
                        <label class="form-check-label" for="bisa_dipinjam">Bisa dipinjam</label>
                    </div>
                    <div class="form-text">Matikan bila aset sedang diperbaiki atau tidak dipinjamkan untuk sementara.</div>
                </div>
            </div>

            <div class="d-flex gap-2 mt-4">
                <button class="btn btn-primary"><i class="bi bi-save me-1"></i>Simpan</button>
                <a href="{{ $baru ? route('aset.index') : route('aset.show', $aset) }}" class="btn btn-outline-secondary">Batal</a>
            </div>
        </form>
    </div>
</div>
@endsection
