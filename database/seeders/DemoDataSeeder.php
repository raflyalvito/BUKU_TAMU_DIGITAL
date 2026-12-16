<?php

namespace Database\Seeders;

use App\Models\Kunjungan;
use App\Models\Pos;
use App\Models\Tamu;
use App\Models\User;
use App\Models\Verifikasi;
use Illuminate\Database\Seeder;

class DemoDataSeeder extends Seeder
{
    public function run(): void
    {
        if (Kunjungan::exists()) {
            return;
        }

        $posOperasional = Pos::where('jenis', 'Area Operasional')->first();
        $petugasOps = User::where('username', 'operasional')->first();

        $samples = [
            [
                'tamu' => [
                    'nama' => 'Andi Pratama',
                    'instansi' => 'PT Mitra Energi Nusantara',
                    'nomor_identitas' => '1571011205940001',
                    'nomor_hp' => '081274001122',
                ],
                'kunjungan' => [
                    'tujuan' => 'Inspeksi rutin kalibrasi pressure gauge',
                    'area_tujuan' => Kunjungan::AREA_OPERASIONAL,
                    'pihak_dituju' => 'Departemen Maintenance & Instrument',
                    'tanggal_kunjungan' => today(),
                    'status' => Kunjungan::STATUS_TERDAFTAR,
                    'waktu_dibuat' => now()->subMinutes(45),
                ],
            ],
            [
                'tamu' => [
                    'nama' => 'Siti Rahmawati',
                    'instansi' => 'SKK Migas Perwakilan Sumbagsel',
                    'nomor_identitas' => '1571024808900003',
                    'nomor_hp' => '081366224488',
                ],
                'kunjungan' => [
                    'tujuan' => 'Rapat koordinasi pelaporan produksi bulanan',
                    'area_tujuan' => Kunjungan::AREA_OFFICE,
                    'pihak_dituju' => 'Field Manager Office',
                    'tanggal_kunjungan' => today(),
                    'status' => Kunjungan::STATUS_TERDAFTAR,
                    'waktu_dibuat' => now()->subHours(2),
                ],
            ],
            [
                'tamu' => [
                    'nama' => 'Dedi Kurniawan',
                    'instansi' => 'PT Jaya Teknik Mandiri',
                    'nomor_identitas' => '1505011503880002',
                    'nomor_hp' => '085266991100',
                ],
                'kunjungan' => [
                    'tujuan' => 'Pengiriman suku cadang pompa injeksi',
                    'area_tujuan' => Kunjungan::AREA_OPERASIONAL,
                    'pihak_dituju' => 'Warehouse & Logistics BGP',
                    'tanggal_kunjungan' => today(),
                    'status' => Kunjungan::STATUS_DISETUJUI,
                    'waktu_dibuat' => now()->subHours(3),
                ],
                'verifikasi' => [
                    'keputusan' => Verifikasi::KEPUTUSAN_DISETUJUI,
                    'catatan' => 'Identitas KTP sesuai, APD lengkap (helm, safety shoes, vest).',
                    'waktu' => now()->subHours(2)->subMinutes(40),
                ],
            ],
            [
                'tamu' => [
                    'nama' => 'Rizky Hidayat',
                    'instansi' => 'CV Catering Sejahtera',
                    'nomor_identitas' => '1571042107950004',
                    'nomor_hp' => '082188334455',
                ],
                'kunjungan' => [
                    'tujuan' => 'Pengantaran logistik bahan makanan mess',
                    'area_tujuan' => Kunjungan::AREA_CAMP,
                    'pihak_dituju' => 'Camp Supervisor',
                    'tanggal_kunjungan' => today(),
                    'status' => Kunjungan::STATUS_SELESAI,
                    'waktu_dibuat' => now()->subHours(5),
                    'waktu_selesai' => now()->subHours(3)->subMinutes(15),
                ],
            ],
            [
                'tamu' => [
                    'nama' => 'Fajar Nugroho',
                    'instansi' => 'PT Global Safety Indonesia',
                    'nomor_identitas' => '3273011004910005',
                    'nomor_hp' => '081122334455',
                ],
                'kunjungan' => [
                    'tujuan' => 'Survey lapangan tanpa surat izin kerja',
                    'area_tujuan' => Kunjungan::AREA_OPERASIONAL,
                    'pihak_dituju' => 'HSE Department',
                    'tanggal_kunjungan' => today()->subDay(),
                    'status' => Kunjungan::STATUS_DITOLAK,
                    'waktu_dibuat' => now()->subDay()->setHour(10),
                ],
                'verifikasi' => [
                    'keputusan' => Verifikasi::KEPUTUSAN_DITOLAK,
                    'catatan' => 'Tidak membawa dokumen pengantar resmi dan belum menggunakan APD standar.',
                    'waktu' => now()->subDay()->setHour(10)->setMinute(20),
                ],
            ],
        ];

        foreach ($samples as $item) {
            $tamu = Tamu::create($item['tamu']);

            $kunjungan = Kunjungan::create(array_merge($item['kunjungan'], [
                'tamu_id' => $tamu->id,
                'kode_qr' => Kunjungan::generateKodeQr(),
                'persetujuan_data' => true,
            ]));

            if (isset($item['verifikasi']) && $posOperasional && $petugasOps) {
                Verifikasi::create([
                    'kunjungan_id' => $kunjungan->id,
                    'pos_id' => $posOperasional->id,
                    'user_id' => $petugasOps->id,
                    'keputusan' => $item['verifikasi']['keputusan'],
                    'catatan' => $item['verifikasi']['catatan'],
                    'waktu' => $item['verifikasi']['waktu'],
                ]);
            }
        }
    }
}
