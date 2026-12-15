<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class MasterKamarBedSeeder extends Seeder
{
    public function run(): void
    {
        $now = now();

        $beds = [
            ['kode_bed' => 'VVIP-01', 'nama_ruangan' => 'Ruang Anggrek VVIP', 'kelas_perawatan' => 'VVIP', 'status_bed' => 'Kosong'],
            ['kode_bed' => 'K1-01',   'nama_ruangan' => 'Ruang Melati 1',     'kelas_perawatan' => 'Kelas 1', 'status_bed' => 'Kosong'],
            ['kode_bed' => 'K1-02',   'nama_ruangan' => 'Ruang Melati 1',     'kelas_perawatan' => 'Kelas 1', 'status_bed' => 'Kosong'],
            ['kode_bed' => 'K2-01',   'nama_ruangan' => 'Ruang Mawar 2',      'kelas_perawatan' => 'Kelas 2', 'status_bed' => 'Kosong'],
            ['kode_bed' => 'K2-02',   'nama_ruangan' => 'Ruang Mawar 2',      'kelas_perawatan' => 'Kelas 2', 'status_bed' => 'Kosong'],
            ['kode_bed' => 'K3-01',   'nama_ruangan' => 'Ruang Kenanga 3',    'kelas_perawatan' => 'Kelas 3', 'status_bed' => 'Kosong'],
            ['kode_bed' => 'K3-02',   'nama_ruangan' => 'Ruang Kenanga 3',    'kelas_perawatan' => 'Kelas 3', 'status_bed' => 'Kosong'],
            ['kode_bed' => 'ISO-01',  'nama_ruangan' => 'Ruang Isolasi Utama','kelas_perawatan' => 'Isolasi', 'status_bed' => 'Kosong'],
        ];

        foreach ($beds as &$bed) {
            $bed['created_at'] = $now;
            $bed['updated_at'] = $now;
        }

        DB::table('master_kamar_bed')->insert($beds);
    }
}