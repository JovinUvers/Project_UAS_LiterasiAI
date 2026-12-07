<?php

namespace Tests\Feature;

use App\Models\Aset;
use App\Models\Peminjaman;
use App\Models\Pengguna;
use Database\Seeders\ContohSeeder;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AplikasiTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);
    }

    private function admin(): Pengguna
    {
        return Pengguna::where('nama_pengguna', 'Admin1')->first();
    }

    private function victor(): Pengguna
    {
        return Pengguna::where('nama_pengguna', 'Victor')->first();
    }

    private function ruang(): Aset
    {
        return Aset::where('kode', 'AST-001')->first();   // Ruang Meeting Mawar
    }

    /** Data formulir pinjam: besok jam $dari s.d. $sampai. */
    private function pinjam(Aset $aset, string $dari, string $sampai, int $hari = 1): array
    {
        $tgl = today()->addDays($hari)->toDateString();

        return ['aset_id' => $aset->id, 'mulai' => "{$tgl}T{$dari}", 'selesai' => "{$tgl}T{$sampai}", 'keperluan' => 'Rapat tim'];
    }

    public function test_masuk_dengan_akun_bawaan(): void
    {
        $this->post('/masuk', ['nama_pengguna' => 'Admin1', 'password' => 'Admin'])->assertRedirect('/');
        $this->assertAuthenticatedAs($this->admin());
        $this->post('/keluar');

        $this->post('/masuk', ['nama_pengguna' => 'Victor', 'password' => 'Karyawan1'])->assertRedirect('/');
        $this->assertAuthenticatedAs($this->victor());
        $this->post('/keluar');

        $this->post('/masuk', ['nama_pengguna' => 'victor', 'password' => 'Karyawan1']);   // huruf kecil tetap bisa
        $this->assertAuthenticatedAs($this->victor());
    }

    public function test_password_salah_ditolak(): void
    {
        $this->post('/masuk', ['nama_pengguna' => 'Victor', 'password' => 'karyawan1'])->assertSessionHasErrors('nama_pengguna');
        $this->assertGuest();
    }

    public function test_semua_halaman_bisa_dibuka(): void
    {
        $a = $this->ruang();

        $this->actingAs($this->admin());
        foreach (['/', '/aset', '/aset?kategori=Kendaraan', '/aset?kategori=Alat+Tulis+Kantor', "/aset/{$a->id}", '/aset/create', "/aset/{$a->id}/edit", '/peminjaman', '/peminjaman?status=disetujui', '/pengguna', '/pengguna/create'] as $url) {
            $this->get($url)->assertOk();
        }

        $this->actingAs($this->victor());
        foreach (['/', '/aset', "/aset/{$a->id}", '/peminjaman', '/peminjaman/ajukan', "/peminjaman/ajukan?aset={$a->id}"] as $url) {
            $this->get($url)->assertOk();
        }
    }

    public function test_karyawan_tidak_bisa_buka_halaman_admin(): void
    {
        $this->actingAs($this->victor());
        $this->get('/pengguna')->assertForbidden();
        $this->get('/aset/create')->assertForbidden();
    }

    public function test_alur_pinjam_setujui_selesai(): void
    {
        $this->actingAs($this->victor())->post('/peminjaman', $this->pinjam($this->ruang(), '09:00', '11:00'))->assertRedirect('/');

        $p = Peminjaman::first();
        $this->assertSame('menunggu', $p->status);

        $this->actingAs($this->admin())->post("/peminjaman/{$p->id}/setujui");
        $this->assertSame('disetujui', $p->fresh()->status);

        $this->post("/peminjaman/{$p->id}/selesai", ['catatan' => 'Ruangan rapi']);
        $this->assertSame('selesai', $p->fresh()->status);
        $this->assertNotNull($p->fresh()->selesai_pada);
    }

    public function test_jadwal_bentrok_ditolak_dan_yang_bersebelahan_boleh(): void
    {
        $ruang = $this->ruang();
        $this->actingAs($this->victor())->post('/peminjaman', $this->pinjam($ruang, '09:00', '11:00'));
        $this->actingAs($this->admin())->post('/peminjaman/'.Peminjaman::first()->id.'/setujui');

        // 10.00–12.00 bertabrakan dengan 09.00–11.00
        $this->actingAs($this->victor())->post('/peminjaman', $this->pinjam($ruang, '10:00', '12:00'))->assertSessionHasErrors('mulai');
        // 11.00–12.00 tepat setelahnya: boleh
        $this->post('/peminjaman', $this->pinjam($ruang, '11:00', '12:00'))->assertSessionHasNoErrors();
        // aset lain di jam yang sama: boleh, tidak ada batas jumlah pinjaman
        $this->post('/peminjaman', $this->pinjam(Aset::where('kode', 'AST-005')->first(), '09:00', '11:00'))->assertSessionHasNoErrors();

        $this->assertSame(3, Peminjaman::count());
    }

    public function test_dua_pengajuan_bentrok_hanya_satu_bisa_disetujui(): void
    {
        $ruang = $this->ruang();
        $this->actingAs($this->victor());
        $this->post('/peminjaman', $this->pinjam($ruang, '13:00', '15:00'));
        $this->post('/peminjaman', $this->pinjam($ruang, '14:00', '16:00'));
        [$a, $b] = Peminjaman::orderBy('id')->get();

        $this->actingAs($this->admin());
        $this->post("/peminjaman/{$a->id}/setujui");
        $this->post("/peminjaman/{$b->id}/setujui")->assertSessionHas('gagal');
        $this->assertSame('menunggu', $b->fresh()->status);
    }

    public function test_pinjam_beberapa_hari_dan_validasi_waktu(): void
    {
        $kamera = Aset::where('kode', 'AST-005')->first();
        $this->actingAs($this->victor());

        $this->post('/peminjaman', ['aset_id' => $kamera->id, 'keperluan' => 'Shooting luar kota',
            'mulai' => today()->addDay()->toDateString().'T08:00', 'selesai' => today()->addDays(4)->toDateString().'T17:00'])
            ->assertSessionHasNoErrors();

        $this->post('/peminjaman', $this->pinjam($kamera, '15:00', '14:00', 10))->assertSessionHasErrors('selesai');
        $this->post('/peminjaman', $this->pinjam($kamera, '09:00', '10:00', -2))->assertSessionHasErrors('mulai');
    }

    public function test_aset_tidak_bisa_dipinjam(): void
    {
        $drone = Aset::where('kode', 'AST-010')->first();
        $drone->update(['bisa_dipinjam' => false]);

        $this->actingAs($this->victor())->post('/peminjaman', $this->pinjam($drone, '09:00', '10:00'))->assertSessionHasErrors('aset_id');
    }

    public function test_tolak_dan_batal(): void
    {
        $ruang = $this->ruang();
        $this->actingAs($this->victor());
        $this->post('/peminjaman', $this->pinjam($ruang, '09:00', '10:00'));
        $this->post('/peminjaman', $this->pinjam($ruang, '13:00', '14:00'));
        [$p1, $p2] = Peminjaman::orderBy('id')->get();

        $this->post("/peminjaman/{$p1->id}/batal");
        $this->assertSame('dibatalkan', $p1->fresh()->status);

        $this->actingAs($this->admin())->post("/peminjaman/{$p2->id}/tolak", ['alasan' => 'Dipakai direksi']);
        $this->assertSame('ditolak', $p2->fresh()->status);
        $this->assertSame('Dipakai direksi', $p2->fresh()->catatan_admin);
    }

    public function test_admin_tambah_aset_kategori_bebas_dan_kelola_pengguna(): void
    {
        $this->actingAs($this->admin());

        $this->post('/aset', ['kode' => 'AST-099', 'nama' => 'Booth Pameran', 'kategori' => 'Perlengkapan Event', 'bisa_dipinjam' => '1'])
            ->assertRedirect('/aset');
        $booth = Aset::where('kode', 'AST-099')->first();
        $this->assertTrue($booth->bisa_dipinjam);
        $this->get('/aset')->assertSee('Perlengkapan Event');

        $this->put("/aset/{$booth->id}", ['kode' => 'AST-099', 'nama' => 'Booth Pameran 3x3', 'kategori' => 'Perlengkapan Event']);
        $this->assertFalse($booth->fresh()->bisa_dipinjam);   // sakelar tidak dicentang = mati
        $this->delete("/aset/{$booth->id}");
        $this->assertNull($booth->fresh());

        $this->post('/pengguna', ['nama' => 'Sinta', 'nama_pengguna' => 'Sinta', 'peran' => 'karyawan', 'password' => 'Karyawan2'])
            ->assertRedirect('/pengguna');
        $this->post('/keluar');
        $this->post('/masuk', ['nama_pengguna' => 'Sinta', 'password' => 'Karyawan2']);
        $this->assertAuthenticated();
    }

    public function test_data_contoh_bisa_dimuat(): void
    {
        Aset::query()->delete();
        Pengguna::query()->delete();
        $this->seed(ContohSeeder::class);

        $this->assertSame(10, Peminjaman::count());
        $this->assertSame(30, Aset::count());
        $this->actingAs($this->admin())->get('/')->assertOk()->assertSee('Lewat waktu');
        $this->get('/aset')->assertSee('Dipakai Victor');
    }
}
