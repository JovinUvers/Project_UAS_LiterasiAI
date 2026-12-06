{{-- Tombol aksi admin untuk satu peminjaman. Butuh modal #modalCatatan (partials/modal-catatan). --}}
@if ($p->status === 'menunggu')
    <div class="d-flex gap-1 justify-content-end">
        <form method="POST" action="{{ route('peminjaman.setujui', $p) }}" class="m-0">
            @csrf
            <button class="btn btn-sm btn-primary text-nowrap"><i class="bi bi-check-lg me-1"></i>Setujui</button>
        </form>
        <button type="button" class="btn btn-sm btn-outline-danger" data-bs-toggle="modal" data-bs-target="#modalCatatan"
                data-aksi="{{ route('peminjaman.tolak', $p) }}" data-judul="Tolak {{ $p->kode }}" data-nama="alasan"
                data-label="Alasan penolakan (opsional)" data-tombol="Tolak" data-warna="btn-danger">
            Tolak
        </button>
    </div>
@elseif ($p->status === 'disetujui')
    <div class="d-flex justify-content-end">
        <button type="button" class="btn btn-sm btn-outline-primary text-nowrap" data-bs-toggle="modal" data-bs-target="#modalCatatan"
                data-aksi="{{ route('peminjaman.selesai', $p) }}" data-judul="Tandai {{ $p->kode }} selesai" data-nama="catatan"
                data-label="Catatan kondisi aset saat dikembalikan (opsional)" data-tombol="Tandai selesai" data-warna="btn-primary">
            <i class="bi bi-check2-square me-1"></i>Selesai
        </button>
    </div>
@endif
