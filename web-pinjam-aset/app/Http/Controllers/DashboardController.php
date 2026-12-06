<?php

namespace App\Http\Controllers;

use App\Models\Aset;
use App\Models\Peminjaman;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function __invoke(Request $request)
    {
        $user = $request->user();

        if ($user->isAdmin()) {
            $disetujui = Peminjaman::with(['pengguna', 'aset'])->where('status', Peminjaman::DISETUJUI)->orderBy('mulai')->get();

            return view('dashboard.admin', [
                'jumlahAset' => Aset::count(),
                'menunggu' => Peminjaman::with(['pengguna', 'aset'])->where('status', Peminjaman::MENUNGGU)->orderBy('mulai')->get(),
                'berjalan' => $disetujui->filter->sedangBerjalan(),
                'mendatang' => $disetujui->reject->sedangBerjalan()->take(8),
                'hariIni' => $disetujui->filter(fn ($p) => $p->mulai->isToday())->count(),
            ]);
        }

        $milikSaya = Peminjaman::with('aset')->where('pengguna_id', $user->id);

        return view('dashboard.karyawan', [
            'aktif' => (clone $milikSaya)->whereIn('status', [Peminjaman::MENUNGGU, Peminjaman::DISETUJUI])->orderBy('mulai')->get(),
            'terakhir' => (clone $milikSaya)->whereNotIn('status', [Peminjaman::MENUNGGU, Peminjaman::DISETUJUI])->latest('updated_at')->limit(5)->get(),
        ]);
    }
}
