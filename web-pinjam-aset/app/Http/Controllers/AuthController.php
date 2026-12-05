<?php

namespace App\Http\Controllers;

use App\Models\Pengguna;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;

class AuthController extends Controller
{
    public function create()
    {
        return view('auth.masuk');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'nama_pengguna' => ['required', 'string', 'max:50'],
            'password' => ['required', 'string'],
        ], [
            'nama_pengguna.required' => 'Isi username.',
            'password.required' => 'Isi password.',
        ]);

        // Cegah tebak password berulang: 5 kali gagal → tunggu 1 menit.
        $kunci = Str::lower($data['nama_pengguna']).'|'.$request->ip();
        if (RateLimiter::tooManyAttempts($kunci, 5)) {
            return back()->withInput($request->only('nama_pengguna'))
                ->withErrors(['nama_pengguna' => 'Terlalu banyak percobaan. Coba lagi dalam '.RateLimiter::availableIn($kunci).' detik.']);
        }

        // Username tidak peka huruf besar/kecil: "admin1" sama dengan "Admin1".
        $username = Pengguna::whereRaw('LOWER(nama_pengguna) = ?', [Str::lower(trim($data['nama_pengguna']))])->value('nama_pengguna');

        if (! $username || ! Auth::attempt(['nama_pengguna' => $username, 'password' => $data['password']], $request->boolean('ingat'))) {
            RateLimiter::hit($kunci, 60);

            return back()->withInput($request->only('nama_pengguna'))
                ->withErrors(['nama_pengguna' => 'Username atau password salah.']);
        }

        RateLimiter::clear($kunci);
        $request->session()->regenerate();

        return redirect()->intended(route('dashboard'));
    }

    public function destroy(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login')->with('sukses', 'Kamu sudah keluar.');
    }
}
