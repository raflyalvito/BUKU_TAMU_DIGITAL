<?php

namespace Database\Seeders;

use App\Models\Pos;
use App\Models\User;
use Illuminate\Database\Seeder;

class PosUserSeeder extends Seeder
{
    public function run(): void
    {
        $mainGate = Pos::firstOrCreate(
            ['nama_pos' => 'Pos Main Gate'],
            [
                'jenis' => 'Main Gate',
                'keterangan' => 'Gerbang utama masuk kompleks PCJL Site BGP',
                'aktif' => true,
            ]
        );

        $areaOperasional = Pos::firstOrCreate(
            ['nama_pos' => 'Pos Area Operasional'],
            [
                'jenis' => 'Area Operasional',
                'keterangan' => 'Pos pemeriksaan keamanan menuju fasilitas operasional',
                'aktif' => true,
            ]
        );

        User::firstOrCreate(
            ['username' => 'admin'],
            [
                'nama' => 'Administrator Sistem',
                'kata_sandi' => 'admin123',
                'peran' => 'admin',
                'pos_id' => null,
                'aktif' => true,
            ]
        );

        User::firstOrCreate(
            ['username' => 'maingate'],
            [
                'nama' => 'Budi Santoso',
                'kata_sandi' => 'petugas123',
                'peran' => 'petugas',
                'pos_id' => $mainGate->id,
                'aktif' => true,
            ]
        );

        User::firstOrCreate(
            ['username' => 'operasional'],
            [
                'nama' => 'Hendra Wijaya',
                'kata_sandi' => 'petugas123',
                'peran' => 'petugas',
                'pos_id' => $areaOperasional->id,
                'aktif' => true,
            ]
        );
    }
}
