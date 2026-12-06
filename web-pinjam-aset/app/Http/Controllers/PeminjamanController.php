<?php

namespace App\Http\Controllers;

use App\Models\Aset;
use App\Models\Peminjaman;
use Carbon\Carbon;
use Illuminate\Http\Request;

class PeminjamanController extends Controller
{
    /**
     * Admin: semua peminjaman (bisa disaring & dicetak).
     * Karyawan: peminjaman miliknya sendiri.
     */
    public function index(Request $request)
    {
        $user = $request->user();
        $status = $request->query('status');
        $dari = $request->query('dari');
        $sampai = $request->query('sampai');
        $cari = trim((string) $request->query('cari'));

        $peminjaman = Peminjaman::with(['pengguna', 'aset', 'admin'])
            ->when($user->isKaryawan(), fn ($q) => $q->where('pengguna_id', $user->id))
            ->when($status && isset(Peminjaman::STATUS[$status]), fn ($q) => $q->where('status', $status))
            ->when($dari, fn ($q) => $q->whereDate('mulai', '>=', $dari))
            ->when($sampai, fn ($q) => $q->whereDate('mulai', '<=', $sampai))
            ->when($cari !== '' && $user->isAdmin(), fn ($q) => $q->where(fn ($q) => $q
                ->whereHas('pengguna', fn ($q) => $q->where('nama', 'like', "%{$cari}%"))
                ->orWhereHas('aset', fn ($q) => $q->where('nama', 'like', "%{$cari}%"))))
            ->orderByDesc('mulai')
            ->paginate(20)
            ->withQueryString();

        return view('peminjaman.index', compact('peminjaman', 'status', 'dari', 'sampai', 'cari'));
    }

    /** Formulir pinjam — Karyawan. */
    public function create(Request $request)
    {
        $aset = Aset::where('bisa_dipinjam', true)->orderBy('kategori')->orderBy('nama')->get();
        $dipilih = $aset->firstWhere('id', (int) $request->query('aset'));

        return view('peminjaman.create', [
            'aset' => $aset,
            'dipilih' => $dipilih,
            'jadwal' => $dipilih?->jadwalMendatang(8) ?? collect(),
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'aset_id' => ['required', 'exists:aset,id'],
            'mulai' => ['required', 'date', 'after_or_equal:today'],
            'selesai' => ['required', 'date', 'after:mulai', 'after:now'],
            'keperluan' => ['required', 'string', 'max:255'],
        ], [
            'aset_id.required' => 'Pilih aset yang ingin dipinjam.',
            'mulai.after_or_equal' => 'Waktu mulai paling cepat hari ini.',
            'selesai.after' => 'Waktu selesai harus setelah waktu mulai dan belum lewat.',
        ]);

        $aset = Aset::findOrFail($data['aset_id']);
        $mulai = Carbon::parse($data['mulai']);
        $selesai = Carbon::parse($data['selesai']);

        if (! $aset->bisa_dipinjam) {
            return back()->withInput()->withErrors(['aset_id' => "{$aset->nama} sedang tidak bisa dipinjam."]);
        }
        if ($lain = $aset->bentrokDengan($mulai, $selesai)) {
            return back()->withInput()->withErrors(['mulai' => "Jadwal bentrok: {$aset->nama} sudah dipakai {$lain->pengguna->nama} pada {$lain->jadwal()}."]);
        }

        $p = Peminjaman::create([
            'pengguna_id' => $request->user()->id,
            'aset_id' => $aset->id,
            'mulai' => $mulai,
            'selesai' => $selesai,
            'keperluan' => $data['keperluan'],
            'status' => Peminjaman::MENUNGGU,
        ]);

        return redirect()->route('dashboard')->with('sukses', "Pengajuan {$p->kode} terkirim. Tunggu persetujuan admin.");
    }

    public function batal(Request $request, Peminjaman $peminjaman)
    {
        return $this->jalankan(fn () => $peminjaman->batalkan($request->user()), "Peminjaman {$peminjaman->kode} dibatalkan.");
    }

    public function setujui(Request $request, Peminjaman $peminjaman)
    {
        return $this->jalankan(fn () => $peminjaman->setujui($request->user()), "{$peminjaman->kode} disetujui.");
    }

    public function tolak(Request $request, Peminjaman $peminjaman)
    {
        $alasan = $request->validate(['alasan' => ['nullable', 'string', 'max:255']])['alasan'] ?? null;

        return $this->jalankan(fn () => $peminjaman->tolak($request->user(), $alasan), "{$peminjaman->kode} ditolak.");
    }

    public function selesai(Request $request, Peminjaman $peminjaman)
    {
        $catatan = $request->validate(['catatan' => ['nullable', 'string', 'max:255']])['catatan'] ?? null;

        return $this->jalankan(fn () => $peminjaman->selesaikan($request->user(), $catatan), "{$peminjaman->kode} ditandai selesai.");
    }

    private function jalankan(callable $aksi, string $pesan)
    {
        try {
            $aksi();
        } catch (\DomainException $e) {
            return back()->with('gagal', $e->getMessage());
        }

        return back()->with('sukses', $pesan);
    }
}
