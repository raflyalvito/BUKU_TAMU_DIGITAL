<?php

namespace Tests\Feature;

use App\Models\Kunjungan;
use App\Models\Pos;
use App\Models\Tamu;
use App\Models\User;
use Database\Seeders\PosUserSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class BukuTamuBlackBoxTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(PosUserSeeder::class);
    }

    public function test_halaman_pendaftaran_publik_dapat_diakses(): void
    {
        $response = $this->get('/');

        $response->assertStatus(200);
        $response->assertSee('Formulir Pendaftaran Tamu');
    }

    public function test_pendaftaran_tamu_valid_menghasilkan_kode_qr_acak_tanpa_data_pribadi(): void
    {
        $response = $this->post('/pendaftaran', [
            'nama' => 'Budi Tamu',
            'instansi' => 'PT Uji Coba',
            'nomor_identitas' => '1571019988776655',
            'nomor_hp' => '081234567890',
            'tujuan' => 'Audit keselamatan kerja',
            'area_tujuan' => 'Area Operasional',
            'pihak_dituju' => 'HSE Dept',
            'tanggal_kunjungan' => today()->toDateString(),
            'persetujuan_data' => '1',
        ]);

        $kunjungan = Kunjungan::with('tamu')->firstOrFail();
        $response->assertRedirect(route('pendaftaran.sukses', $kunjungan->kode_qr));

        $this->assertSame('Terdaftar', $kunjungan->status);
        $this->assertStringStartsWith('PCJL-', $kunjungan->kode_qr);
        $this->assertStringNotContainsString('Budi Tamu', $kunjungan->kode_qr);
        $this->assertStringNotContainsString('1571019988776655', $kunjungan->kode_qr);

        $tiket = $this->get(route('pendaftaran.sukses', $kunjungan->kode_qr));
        $tiket->assertStatus(200);
        $tiket->assertSee($kunjungan->kode_qr);
        $tiket->assertSee('BUDI TAMU');
    }

    public function test_data_input_tamu_tampil_kapital_di_kedua_login_petugas(): void
    {
        $mainGate = User::where('username', 'maingate')->firstOrFail();
        $operasional = User::where('username', 'operasional')->firstOrFail();
        $kunjungan = $this->buatKunjungan('Area Operasional', today()->toDateString(), 'andi pratama');

        foreach ([$mainGate, $operasional] as $petugas) {
            $this->actingAs($petugas)->get(route('petugas.beranda'))
                ->assertStatus(200)
                ->assertSee('ANDI PRATAMA')
                ->assertSee('PT PENGUJI')
                ->assertSee('OPERASIONAL BGP');

            $this->actingAs($petugas)->get(route('petugas.tamu'))
                ->assertStatus(200)
                ->assertSee('ANDI PRATAMA')
                ->assertSee('PT PENGUJI');

            $this->actingAs($petugas)->get(route('petugas.kunjungan.show', $kunjungan))
                ->assertStatus(200)
                ->assertSee('ANDI PRATAMA')
                ->assertSee('PT PENGUJI')
                ->assertSee('OPERASIONAL BGP')
                ->assertSee('KEPERLUAN PENGUJIAN SISTEM');
        }
    }

    public function test_pendaftaran_tanpa_persetujuan_atau_input_invalid_ditolak(): void
    {
        $response = $this->from('/')->post('/pendaftaran', [
            'nama' => '',
            'instansi' => 'PT Uji',
            'nomor_identitas' => '12',
            'nomor_hp' => 'abc',
            'tujuan' => 'Meeting',
            'area_tujuan' => 'Office',
            'pihak_dituju' => 'HR',
            'tanggal_kunjungan' => today()->toDateString(),
        ]);

        $response->assertRedirect('/');
        $response->assertSessionHasErrors(['nama', 'nomor_identitas', 'nomor_hp', 'persetujuan_data']);
        $this->assertDatabaseCount('kunjungan', 0);
    }

    public function test_login_valid_dan_invalid_serta_akun_nonaktif(): void
    {
        // Password salah
        $this->from('/login')->post('/login', [
            'username' => 'operasional',
            'kata_sandi' => 'salah-sekali',
        ])->assertRedirect('/login')->assertSessionHasErrors('username');

        $this->assertGuest();

        // Akun nonaktif
        $nonaktif = User::where('username', 'maingate')->firstOrFail();
        $nonaktif->update(['aktif' => false]);

        $this->from('/login')->post('/login', [
            'username' => 'maingate',
            'kata_sandi' => 'petugas123',
        ])->assertRedirect('/login')->assertSessionHasErrors('username');

        $this->assertGuest();

        // Login valid
        $this->post('/login', [
            'username' => 'operasional',
            'kata_sandi' => 'petugas123',
        ])->assertRedirect(route('petugas.beranda'));

        $this->assertAuthenticated();
    }

    public function test_pembatasan_hak_akses_berdasarkan_peran_dan_pos(): void
    {
        $mainGate = User::where('username', 'maingate')->firstOrFail();
        $operasional = User::where('username', 'operasional')->firstOrFail();
        $admin = User::where('username', 'admin')->firstOrFail();

        $kunjungan = $this->buatKunjungan('Area Operasional', today()->toDateString());

        // Petugas Main Gate tidak boleh buka halaman Admin (403), tidak boleh Verifikasi (403) atau Keluar Operasional (403)
        // Namun boleh membuka Pindai QR (200) untuk Check-out Final
        $this->actingAs($mainGate)->get(route('admin.beranda'))->assertStatus(403);
        $this->actingAs($mainGate)->get(route('petugas.pindai'))->assertStatus(200);
        $this->actingAs($mainGate)->post(route('petugas.kunjungan.verifikasi', $kunjungan), [
            'keputusan' => 'Disetujui',
        ])->assertStatus(403);
        $this->actingAs($mainGate)->post(route('petugas.kunjungan.checkout_operasional', $kunjungan))
            ->assertStatus(403);

        // Petugas Main Gate boleh melihat daftar tamu dan detail
        $this->actingAs($mainGate)->get(route('petugas.tamu'))->assertStatus(200);
        $this->actingAs($mainGate)->get(route('petugas.kunjungan.show', $kunjungan))->assertStatus(200);

        // Petugas Area Operasional tidak boleh buka halaman Admin (403) atau Check-out Final Main Gate (403)
        $this->actingAs($operasional)->get(route('admin.pengguna.index'))->assertStatus(403);
        $this->actingAs($operasional)->get(route('petugas.pindai'))->assertStatus(200);
        $this->actingAs($operasional)->post(route('petugas.kunjungan.checkout', $kunjungan))
            ->assertStatus(403);

        // Admin tidak boleh buka halaman petugas (403), boleh buka admin
        $this->actingAs($admin)->get(route('petugas.pindai'))->assertStatus(403);
        $this->actingAs($admin)->get(route('admin.beranda'))->assertStatus(200);
    }

    public function test_pemindaian_qr_dan_verifikasi_setujui_dan_tolak(): void
    {
        $operasional = User::where('username', 'operasional')->firstOrFail();
        $kunjungan1 = $this->buatKunjungan('Area Operasional', today()->toDateString());
        $kunjungan2 = $this->buatKunjungan('Area Operasional', today()->toDateString(), 'Tamu Kedua');

        // Scan QR tidak dikenal
        $this->actingAs($operasional)
            ->postJson(route('petugas.pindai.cari'), ['kode_qr' => 'PCJL-TIDAKADA'])
            ->assertStatus(404)
            ->assertJson(['ditemukan' => false, 'kondisi' => 'tidak_dikenal']);

        // Scan QR valid
        $this->actingAs($operasional)
            ->postJson(route('petugas.pindai.cari'), ['kode_qr' => $kunjungan1->kode_qr])
            ->assertStatus(200)
            ->assertJson(['ditemukan' => true, 'kondisi' => 'valid']);

        // Setujui kunjungan 1
        $this->actingAs($operasional)
            ->post(route('petugas.kunjungan.verifikasi', $kunjungan1), [
                'keputusan' => 'Disetujui',
                'catatan' => 'APD lengkap',
            ])->assertRedirect(route('petugas.kunjungan.show', $kunjungan1));

        $kunjungan1->refresh();
        $this->assertSame('Disetujui', $kunjungan1->status);
        $this->assertDatabaseHas('verifikasi', [
            'kunjungan_id' => $kunjungan1->id,
            'keputusan' => 'Disetujui',
            'user_id' => $operasional->id,
        ]);

        // Scan ulang QR yang sudah Disetujui oleh Operasional -> siap Check-out Tahap 1 (Keluar Operasional)
        $this->actingAs($operasional)
            ->postJson(route('petugas.pindai.cari'), ['kode_qr' => $kunjungan1->kode_qr])
            ->assertStatus(200)
            ->assertJson([
                'kondisi' => 'siap_checkout_operasional',
                'actions' => ['bisa_checkout_operasional' => true],
            ]);

        // Tolak tanpa alasan wajib gagal validasi
        $this->actingAs($operasional)
            ->from(route('petugas.kunjungan.show', $kunjungan2))
            ->post(route('petugas.kunjungan.verifikasi', $kunjungan2), [
                'keputusan' => 'Ditolak',
                'catatan' => '',
            ])->assertSessionHasErrors('catatan');

        // Tolak dengan alasan berhasil
        $this->actingAs($operasional)
            ->post(route('petugas.kunjungan.verifikasi', $kunjungan2), [
                'keputusan' => 'Ditolak',
                'catatan' => 'Tidak membawa helm keselamatan',
            ])->assertRedirect(route('petugas.kunjungan.show', $kunjungan2));

        $this->assertSame('Ditolak', $kunjungan2->fresh()->status);

        // Scan QR yang sudah Ditolak -> sudah_diverifikasi
        $this->actingAs($operasional)
            ->postJson(route('petugas.pindai.cari'), ['kode_qr' => $kunjungan2->kode_qr])
            ->assertStatus(200)
            ->assertJson(['kondisi' => 'sudah_diverifikasi']);
    }

    public function test_qr_kedaluwarsa_dan_tujuan_office_tidak_dapat_diverifikasi(): void
    {
        $operasional = User::where('username', 'operasional')->firstOrFail();

        $kedaluwarsa = $this->buatKunjungan('Area Operasional', today()->subDay()->toDateString(), 'Tamu Kemarin');
        $office = $this->buatKunjungan('Office', today()->toDateString(), 'Tamu Office');

        $this->actingAs($operasional)
            ->postJson(route('petugas.pindai.cari'), ['kode_qr' => $kedaluwarsa->kode_qr])
            ->assertStatus(200)
            ->assertJson(['kondisi' => 'kedaluwarsa']);

        $this->actingAs($operasional)
            ->post(route('petugas.kunjungan.verifikasi', $kedaluwarsa), [
                'keputusan' => 'Disetujui',
            ])->assertSessionHas('error');

        $this->assertSame('Terdaftar', $kedaluwarsa->fresh()->status);

        $this->actingAs($operasional)
            ->postJson(route('petugas.pindai.cari'), ['kode_qr' => $office->kode_qr])
            ->assertStatus(200)
            ->assertJson([
                'kondisi' => 'bisa_dialihkan_operasional',
                'actions' => ['bisa_alihkan_operasional' => true],
            ]);

        // Sebelum dialihkan, verifikasi masuk ditolak
        $this->actingAs($operasional)
            ->post(route('petugas.kunjungan.verifikasi', $office), [
                'keputusan' => 'Disetujui',
            ])->assertSessionHas('error');
    }

    public function test_tamu_tujuan_camp_dapat_dialihkan_ke_area_operasional_dan_diverifikasi(): void
    {
        $operasional = User::where('username', 'operasional')->firstOrFail();
        $kunjungan = $this->buatKunjungan('Camp', today()->toDateString(), 'Tamu Camp Dialihkan');

        $this->actingAs($operasional)
            ->postJson(route('petugas.kunjungan.alihkan_operasional', $kunjungan), [
                'catatan_pengalihan' => 'Diarahkan supervisor ke area produksi',
            ])
            ->assertStatus(200)
            ->assertJson(['ok' => true]);

        $kunjungan->refresh();
        $this->assertSame('Camp', $kunjungan->area_awal);
        $this->assertSame('Area Operasional', $kunjungan->area_tujuan);
        $this->assertSame('Diarahkan supervisor ke area produksi', $kunjungan->catatan_pengalihan);

        // Setelah dialihkan, scan QR menjadi valid dan siap diverifikasi
        $this->actingAs($operasional)
            ->postJson(route('petugas.pindai.cari'), ['kode_qr' => $kunjungan->kode_qr])
            ->assertStatus(200)
            ->assertJson([
                'kondisi' => 'valid',
                'actions' => ['bisa_verifikasi' => true],
            ]);

        $this->actingAs($operasional)
            ->post(route('petugas.kunjungan.verifikasi', $kunjungan), [
                'keputusan' => 'Disetujui',
                'catatan' => 'APD sudah disiapkan',
            ])->assertRedirect(route('petugas.kunjungan.show', $kunjungan));

        $this->assertSame('Disetujui', $kunjungan->fresh()->status);
    }

    public function test_halaman_log_aktivitas_admin_sudah_dihilangkan(): void
    {
        $admin = User::where('username', 'admin')->firstOrFail();

        $this->actingAs($admin)->get('/admin/log-aktivitas')->assertStatus(404);
    }

    public function test_petugas_dapat_memfilter_riwayat_kunjungan_tanpa_server_error(): void
    {
        $petugas = User::where('username', 'operasional')->firstOrFail();
        $kunjungan = $this->buatKunjungan('Area Operasional', today()->subDay()->toDateString(), 'Tamu Riwayat');

        $this->actingAs($petugas)
            ->get(route('petugas.riwayat', [
                'q' => $kunjungan->kode_qr,
                'tanggal_dari' => today()->subDays(2)->toDateString(),
                'tanggal_sampai' => today()->toDateString(),
                'status' => Kunjungan::STATUS_TERDAFTAR,
                'area_tujuan' => Kunjungan::AREA_OPERASIONAL,
            ]))
            ->assertOk()
            ->assertSee('TAMU RIWAYAT');
    }

    public function test_checkout_tamu_mengubah_status_menjadi_selesai(): void
    {
        $mainGate = User::where('username', 'maingate')->firstOrFail();
        $kunjungan = $this->buatKunjungan('Office', today()->toDateString(), 'Tamu Keluar');

        // Scan QR oleh Main Gate untuk tujuan Office -> siap_checkout_final
        $this->actingAs($mainGate)
            ->postJson(route('petugas.pindai.cari'), ['kode_qr' => $kunjungan->kode_qr])
            ->assertStatus(200)
            ->assertJson([
                'kondisi' => 'siap_checkout_final',
                'actions' => ['bisa_checkout_final' => true],
            ]);

        $this->actingAs($mainGate)
            ->post(route('petugas.kunjungan.checkout', $kunjungan))
            ->assertSessionHas('sukses');

        $kunjungan->refresh();
        $this->assertSame('Selesai', $kunjungan->status);
        $this->assertNotNull($kunjungan->waktu_selesai);
        $this->assertSame($mainGate->id, $kunjungan->petugas_selesai_id);
    }

    public function test_checkout_dua_tahap_area_operasional_melalui_scan_qr(): void
    {
        $mainGate = User::where('username', 'maingate')->firstOrFail();
        $operasional = User::where('username', 'operasional')->firstOrFail();
        $kunjungan = $this->buatKunjungan('Area Operasional', today()->toDateString(), 'Tamu Ops 2 Tahap');

        // Masuk: Operasional menyetujui
        $this->actingAs($operasional)->post(route('petugas.kunjungan.verifikasi', $kunjungan), [
            'keputusan' => 'Disetujui',
            'catatan' => 'Lengkap',
        ])->assertRedirect();

        // Tahap 1 Keluar: Operasional scan -> catat keluar operasional (status tetap Disetujui)
        $this->actingAs($operasional)
            ->postJson(route('petugas.kunjungan.checkout_operasional', $kunjungan))
            ->assertStatus(200)
            ->assertJson(['ok' => true, 'status' => 'Disetujui']);

        $kunjungan->refresh();
        $this->assertNotNull($kunjungan->waktu_keluar_operasional);
        $this->assertSame($operasional->id, $kunjungan->petugas_keluar_operasional_id);
        $this->assertSame('Disetujui', $kunjungan->status);

        // Scan ulang oleh Operasional -> sudah_keluar_operasional
        $this->actingAs($operasional)
            ->postJson(route('petugas.pindai.cari'), ['kode_qr' => $kunjungan->kode_qr])
            ->assertStatus(200)
            ->assertJson([
                'kondisi' => 'sudah_keluar_operasional',
                'actions' => ['bisa_checkout_operasional' => false],
            ]);

        // Tahap 2 Final: Main Gate scan -> siap_checkout_final -> proses checkout final (Selesai)
        $this->actingAs($mainGate)
            ->postJson(route('petugas.pindai.cari'), ['kode_qr' => $kunjungan->kode_qr])
            ->assertStatus(200)
            ->assertJson([
                'kondisi' => 'siap_checkout_final',
                'actions' => ['bisa_checkout_final' => true],
            ]);

        $this->actingAs($mainGate)
            ->postJson(route('petugas.kunjungan.checkout', $kunjungan))
            ->assertStatus(200)
            ->assertJson(['ok' => true, 'status' => 'Selesai']);

        $kunjungan->refresh();
        $this->assertSame('Selesai', $kunjungan->status);
        $this->assertNotNull($kunjungan->waktu_selesai);
        $this->assertSame($mainGate->id, $kunjungan->petugas_selesai_id);

        // Scan ulang di Main Gate setelah selesai -> sudah_selesai
        $this->actingAs($mainGate)
            ->postJson(route('petugas.pindai.cari'), ['kode_qr' => $kunjungan->kode_qr])
            ->assertStatus(200)
            ->assertJson([
                'kondisi' => 'sudah_selesai',
                'actions' => ['bisa_checkout_final' => false],
            ]);
    }

    public function test_maingate_tetap_bisa_checkout_final_jika_tahap_operasional_terlewat(): void
    {
        $mainGate = User::where('username', 'maingate')->firstOrFail();
        $operasional = User::where('username', 'operasional')->firstOrFail();
        $kunjungan = $this->buatKunjungan('Area Operasional', today()->toDateString(), 'Tamu Terlewat Ops');

        $this->actingAs($operasional)->post(route('petugas.kunjungan.verifikasi', $kunjungan), [
            'keputusan' => 'Disetujui',
        ]);

        $this->actingAs($mainGate)
            ->postJson(route('petugas.pindai.cari'), ['kode_qr' => $kunjungan->kode_qr])
            ->assertStatus(200)
            ->assertJson([
                'kondisi' => 'siap_checkout_final_belum_ops',
                'actions' => ['bisa_checkout_final' => true],
            ]);

        $this->actingAs($mainGate)
            ->postJson(route('petugas.kunjungan.checkout', $kunjungan))
            ->assertStatus(200)
            ->assertJson(['ok' => true, 'status' => 'Selesai']);

        $kunjungan->refresh();
        $this->assertNotNull($kunjungan->waktu_keluar_operasional);
        $this->assertNotNull($kunjungan->waktu_selesai);
        $this->assertSame($kunjungan->waktu_selesai->toDateTimeString(), $kunjungan->waktu_keluar_operasional->toDateTimeString());
        $this->assertNull($kunjungan->petugas_keluar_operasional_id);
        $this->assertSame($mainGate->id, $kunjungan->petugas_selesai_id);
    }

    public function test_admin_dapat_mengelola_pengguna_pos_dan_ekspor_laporan_csv(): void
    {
        $admin = User::where('username', 'admin')->firstOrFail();
        $this->buatKunjungan('Area Operasional', today()->toDateString(), 'Tamu Laporan');

        // Tambah Pos
        $this->actingAs($admin)->post(route('admin.pos.store'), [
            'nama_pos' => 'Pos Gerbang Timur',
            'jenis' => 'Area Operasional',
            'keterangan' => 'Akses area timur',
            'aktif' => '1',
        ])->assertSessionHas('sukses');

        $posBaru = Pos::where('nama_pos', 'Pos Gerbang Timur')->firstOrFail();

        // Tambah Pengguna
        $this->actingAs($admin)->post(route('admin.pengguna.store'), [
            'nama' => 'Petugas Timur',
            'username' => 'timur01',
            'kata_sandi' => 'rahasia123',
            'peran' => 'petugas',
            'pos_id' => $posBaru->id,
            'aktif' => '1',
        ])->assertSessionHas('sukses');

        $this->assertDatabaseHas('users', ['username' => 'timur01', 'pos_id' => $posBaru->id]);

        // Ekspor Excel
        $csv = $this->actingAs($admin)->get(route('admin.laporan.ekspor', [
            'tanggal_dari' => today()->toDateString(),
            'tanggal_sampai' => today()->toDateString(),
        ]));

        $csv->assertStatus(200);
        $this->assertStringContainsString('spreadsheetml.sheet', (string) $csv->headers->get('content-type'));
    }

    public function test_maingate_menolak_checkout_sebelum_tanggal_kunjungan_dan_mengizinkan_tanggal_lewat(): void
    {
        $mainGate = User::where('username', 'maingate')->firstOrFail();

        $masaDepan = $this->buatKunjungan('Office', today()->addDays(2)->toDateString(), 'Tamu Lusa');
        $this->assertFalse($masaDepan->bisaCheckOut());

        $this->actingAs($mainGate)
            ->postJson(route('petugas.pindai.cari'), ['kode_qr' => $masaDepan->kode_qr])
            ->assertOk()
            ->assertJsonPath('kondisi', 'belum_berlaku')
            ->assertJsonPath('actions.bisa_checkout_final', false)
            ->assertJsonPath('kunjungan.is_belum_berlaku', true);

        $this->actingAs($mainGate)
            ->postJson(route('petugas.kunjungan.checkout', $masaDepan))
            ->assertStatus(422)
            ->assertJsonPath('ok', false);

        $this->assertSame(Kunjungan::STATUS_TERDAFTAR, $masaDepan->fresh()->status);

        $masaLalu = $this->buatKunjungan('Office', today()->subDay()->toDateString(), 'Tamu Kemarin');
        $this->assertTrue($masaLalu->bisaCheckOut());

        $this->actingAs($mainGate)
            ->postJson(route('petugas.pindai.cari'), ['kode_qr' => $masaLalu->kode_qr])
            ->assertOk()
            ->assertJsonPath('kondisi', 'siap_checkout_final')
            ->assertJsonPath('actions.bisa_checkout_final', true)
            ->assertJsonPath('kunjungan.is_kedaluwarsa', true);

        $this->actingAs($mainGate)
            ->postJson(route('petugas.kunjungan.checkout', $masaLalu))
            ->assertOk()
            ->assertJsonPath('ok', true)
            ->assertJsonPath('status', Kunjungan::STATUS_SELESAI);
    }

    private function buatKunjungan(string $area, string $tanggal, string $nama = 'Pengunjung Uji'): Kunjungan
    {
        $tamu = Tamu::create([
            'nama' => $nama,
            'instansi' => 'PT Penguji',
            'nomor_identitas' => '1571010000112233',
            'nomor_hp' => '081234567899',
        ]);

        return Kunjungan::create([
            'tamu_id' => $tamu->id,
            'tujuan' => 'Keperluan pengujian sistem',
            'area_tujuan' => $area,
            'pihak_dituju' => 'Operasional BGP',
            'tanggal_kunjungan' => $tanggal,
            'kode_qr' => Kunjungan::generateKodeQr(),
            'status' => Kunjungan::STATUS_TERDAFTAR,
            'persetujuan_data' => true,
            'waktu_dibuat' => now(),
        ]);
    }
}
