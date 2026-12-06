{{-- Satu modal dipakai bersama untuk "Tolak" dan "Kembalikan" --}}
<div class="modal fade" id="modalCatatan" tabindex="-1" aria-labelledby="judulModalCatatan" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <form method="POST" class="modal-content">
            @csrf
            <div class="modal-header">
                <h2 class="modal-title h5 fw-bold" id="judulModalCatatan">Catatan</h2>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
            </div>
            <div class="modal-body">
                <label class="form-label" for="isiCatatan">Catatan</label>
                <textarea class="form-control" id="isiCatatan" rows="3" maxlength="255"></textarea>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Batal</button>
                <button type="submit" class="btn btn-primary">Simpan</button>
            </div>
        </form>
    </div>
</div>
@push('scripts')
<script>
    document.getElementById('modalCatatan').addEventListener('show.bs.modal', function (e) {
        const t = e.relatedTarget.dataset, form = this.querySelector('form'), tombol = form.querySelector('[type=submit]');
        form.action = t.aksi;
        this.querySelector('.modal-title').textContent = t.judul;
        this.querySelector('label').textContent = t.label;
        const isi = this.querySelector('textarea'); isi.name = t.nama; isi.value = '';
        tombol.textContent = t.tombol; tombol.className = 'btn ' + t.warna;
    });
</script>
@endpush
