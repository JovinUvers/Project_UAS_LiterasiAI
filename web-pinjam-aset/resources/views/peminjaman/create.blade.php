@extends('layouts.app')
@section('title', 'Pinjam Aset')

@php
    $awal = now()->addHour()->startOfHour();
    $fmt = 'Y-m-d\TH:i';
@endphp

@section('content')
<a href="{{ route('aset.index') }}" class="small text-decoration-none"><i class="bi bi-arrow-left me-1"></i>Kembali ke daftar aset</a>
<h1 class="h3 fw-bold mt-2 mb-4">Pinjam Aset</h1>

<div class="row g-4">
    <div class="col-lg-7">
        <div class="card">
            <div class="card-body p-4">
                <form method="POST" action="{{ route('peminjaman.store') }}">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label" for="aset_id">Aset</label>
                        <select id="aset_id" name="aset_id" class="form-select @error('aset_id') is-invalid @enderror" required>
                            <option value="">— Pilih aset —</option>
                            @foreach ($aset->groupBy('kategori') as $kategori => $isi)
                                <optgroup label="{{ $kategori }}">
                                    @foreach ($isi as $a)
                                        <option value="{{ $a->id }}" @selected(old('aset_id', $dipilih?->id) == $a->id)>{{ $a->nama }}{{ $a->lokasi ? ' — '.$a->lokasi : '' }}</option>
                                    @endforeach
                                </optgroup>
                            @endforeach
                        </select>
                        @error('aset_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="row g-3 mb-3">
                        <div class="col-sm-6">
                            <label class="form-label" for="mulai">Mulai</label>
                            <input id="mulai" name="mulai" type="datetime-local" min="{{ today()->format($fmt) }}"
                                   value="{{ old('mulai', $awal->format($fmt)) }}" class="form-control @error('mulai') is-invalid @enderror" required>
                            @error('mulai')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-sm-6">
                            <label class="form-label" for="selesai">Selesai</label>
                            <input id="selesai" name="selesai" type="datetime-local" min="{{ today()->format($fmt) }}"
                                   value="{{ old('selesai', $awal->copy()->addHours(2)->format($fmt)) }}" class="form-control @error('selesai') is-invalid @enderror" required>
                            @error('selesai')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                    </div>
                    <div class="form-text mb-3 mt-n2">Boleh beberapa jam atau beberapa hari, tidak ada batas lama pinjam.</div>

                    <div class="mb-4">
                        <label class="form-label" for="keperluan">Keperluan</label>
                        <input id="keperluan" name="keperluan" maxlength="255" value="{{ old('keperluan') }}" class="form-control @error('keperluan') is-invalid @enderror" placeholder="misal: Rapat tim, shooting video produk" required>
                        @error('keperluan')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="d-flex gap-2">
                        <button class="btn btn-primary"><i class="bi bi-send me-1"></i>Kirim Pengajuan</button>
                        <a href="{{ route('dashboard') }}" class="btn btn-outline-secondary">Batal</a>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <div class="col-lg-5">
        <div class="card">
            <div class="card-header"><i class="bi bi-calendar-week me-1"></i>Jadwal terpakai{{ $dipilih ? ' · '.$dipilih->nama : '' }}</div>
            @if (! $dipilih)
                <div class="kosong"><i class="bi bi-hand-index"></i>Pilih aset untuk melihat jadwal yang sudah terisi.</div>
            @elseif ($jadwal->isEmpty())
                <div class="kosong"><i class="bi bi-calendar-check"></i>Belum ada jadwal. Bebas dipilih kapan saja.</div>
            @else
                <ul class="list-group list-group-flush">
                    @foreach ($jadwal as $p)
                        <li class="list-group-item">
                            <div class="fw-semibold small">{{ $p->jadwal() }}</div>
                            <div class="small text-body-secondary">{{ $p->pengguna->nama }}</div>
                        </li>
                    @endforeach
                </ul>
                <div class="card-body small text-body-secondary border-top">Pilih waktu di luar jadwal di atas supaya tidak bentrok.</div>
            @endif
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    // Ganti aset → muat ulang halaman supaya jadwal aset itu tampil. Karena itu pilih aset dulu, baru isi waktu.
    const pilih = document.getElementById('aset_id');
    pilih.addEventListener('change', () => {
        if (pilih.value) location.href = '{{ route('peminjaman.create') }}?aset=' + pilih.value;
    });
    // Selesai tidak boleh sebelum mulai.
    const mulai = document.getElementById('mulai'), selesai = document.getElementById('selesai');
    mulai.addEventListener('change', () => { selesai.min = mulai.value; if (selesai.value <= mulai.value) selesai.value = ''; });
</script>
@endpush
