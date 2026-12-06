<?php

namespace App\Http\Controllers;

use App\Models\Aset;
use App\Models\Peminjaman;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class AsetController extends Controller
{
    /** Daftar aset — dilihat Admin dan Karyawan. */
    public function index(Request $request)
    {
        $cari = trim((string) $request->query('cari'));
        $kategori = $request->query('kategori');

        $aset = Aset::query()
            ->when($cari !== '', fn ($q) => $q->where(fn ($q) => $q
                ->where('nama', 'like', "%{$cari}%")
                ->orWhere('kode', 'like', "%{$cari}%")
                ->orWhere('lokasi', 'like', "%{$cari}%")))
            ->when($kategori, fn ($q) => $q->where('kategori', $kategori))
            ->orderBy('kategori')->orderBy('nama')
            ->get();

        // Peminjaman yang sedang berjalan, untuk label "Sedang dipakai" (satu query untuk semua aset).
        $dipakai = Peminjaman::with('pengguna')
            ->where('status', Peminjaman::DISETUJUI)
            ->where('mulai', '<=', now())
            ->whereIn('aset_id', $aset->pluck('id'))
            ->get()->keyBy('aset_id');

        return view('aset.index', [
            'aset' => $aset,
            'dipakai' => $dipakai,
            'cari' => $cari,
            'kategori' => $kategori,
            'semuaKategori' => Aset::query()->distinct()->orderBy('kategori')->pluck('kategori'),
        ]);
    }

    /** Detail aset + jadwal pemakaiannya. */
    public function show(Aset $aset)
    {
        return view('aset.show', [
            'aset' => $aset,
            'sekarang' => $aset->pemakaianSekarang(),
            'jadwal' => $aset->jadwalMendatang(20),
            'menunggu' => $aset->peminjaman()->with('pengguna')->where('status', Peminjaman::MENUNGGU)->orderBy('mulai')->get(),
        ]);
    }

    public function create()
    {
        return view('aset.form', ['aset' => new Aset(['kode' => Aset::kodeBerikutnya(), 'bisa_dipinjam' => true])]);
    }

    public function store(Request $request)
    {
        $aset = Aset::create($this->validasi($request));

        return redirect()->route('aset.index')->with('sukses', "Aset {$aset->nama} ditambahkan.");
    }

    public function edit(Aset $aset)
    {
        return view('aset.form', compact('aset'));
    }

    public function update(Request $request, Aset $aset)
    {
        $aset->update($this->validasi($request, $aset));

        return redirect()->route('aset.show', $aset)->with('sukses', "Aset {$aset->nama} diperbarui.");
    }

    public function destroy(Aset $aset)
    {
        if ($aset->peminjaman()->exists()) {
            return back()->with('gagal', "{$aset->nama} sudah punya riwayat peminjaman, jadi tidak bisa dihapus. Matikan \"Bisa dipinjam\" bila aset sudah tidak dipakai.");
        }

        $aset->delete();

        return redirect()->route('aset.index')->with('sukses', "Aset {$aset->nama} dihapus.");
    }

    private function validasi(Request $request, ?Aset $aset = null): array
    {
        $data = $request->validate([
            'kode' => ['required', 'string', 'max:20', Rule::unique('aset', 'kode')->ignore($aset?->id)],
            'nama' => ['required', 'string', 'max:100'],
            'kategori' => ['required', 'string', 'max:50'],
            'lokasi' => ['nullable', 'string', 'max:100'],
            'keterangan' => ['nullable', 'string', 'max:1000'],
        ], [
            'kode.unique' => 'Kode ini sudah dipakai aset lain.',
        ]);

        return $data + ['bisa_dipinjam' => $request->boolean('bisa_dipinjam')];
    }
}
