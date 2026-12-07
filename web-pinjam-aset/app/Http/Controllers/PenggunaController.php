<?php

namespace App\Http\Controllers;

use App\Models\Pengguna;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

/** Kelola akun Admin & Karyawan — khusus Admin. */
class PenggunaController extends Controller
{
    public function index()
    {
        $pengguna = Pengguna::withCount(['peminjaman as pinjaman_aktif' => fn ($q) => $q->where('status', 'disetujui')])
            ->orderBy('peran')->orderBy('nama')->get();

        return view('pengguna.index', compact('pengguna'));
    }

    public function create()
    {
        return view('pengguna.form', ['pengguna' => new Pengguna(['peran' => Pengguna::KARYAWAN])]);
    }

    public function store(Request $request)
    {
        $pengguna = Pengguna::create($this->validasi($request));

        return redirect()->route('pengguna.index')->with('sukses', "Akun {$pengguna->nama_pengguna} dibuat.");
    }

    public function edit(Pengguna $pengguna)
    {
        return view('pengguna.form', compact('pengguna'));
    }

    public function update(Request $request, Pengguna $pengguna)
    {
        $data = $this->validasi($request, $pengguna);

        if ($pengguna->is($request->user()) && $data['peran'] !== Pengguna::ADMIN) {
            return back()->withInput()->withErrors(['peran' => 'Kamu tidak bisa menurunkan peran akunmu sendiri.']);
        }
        if (empty($data['password'])) {
            unset($data['password']);   // kosong = password tidak diganti
        }

        $pengguna->update($data);

        return redirect()->route('pengguna.index')->with('sukses', "Akun {$pengguna->nama_pengguna} diperbarui.");
    }

    public function destroy(Request $request, Pengguna $pengguna)
    {
        if ($pengguna->is($request->user())) {
            return back()->with('gagal', 'Kamu tidak bisa menghapus akunmu sendiri.');
        }
        if ($pengguna->peminjaman()->exists()) {
            return back()->with('gagal', "{$pengguna->nama} sudah punya riwayat peminjaman, jadi akunnya tidak bisa dihapus.");
        }

        $pengguna->delete();

        return redirect()->route('pengguna.index')->with('sukses', "Akun {$pengguna->nama_pengguna} dihapus.");
    }

    private function validasi(Request $request, ?Pengguna $pengguna = null): array
    {
        return $request->validate([
            'nama_pengguna' => ['required', 'string', 'max:50', 'alpha_dash', Rule::unique('pengguna', 'nama_pengguna')->ignore($pengguna?->id)],
            'nama' => ['required', 'string', 'max:100'],
            'jabatan' => ['nullable', 'string', 'max:100'],
            'peran' => ['required', Rule::in(array_keys(Pengguna::PERAN))],
            'password' => [$pengguna ? 'nullable' : 'required', 'string', 'min:5', 'max:100'],
        ], [
            'nama_pengguna.unique' => 'Username ini sudah dipakai.',
            'nama_pengguna.alpha_dash' => 'Username hanya boleh huruf, angka, - dan _ (tanpa spasi).',
        ]);
    }
}
