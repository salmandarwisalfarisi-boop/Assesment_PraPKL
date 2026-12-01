<?php

namespace Database\Seeders;

use App\Models\Kunjungan;
use App\Models\Obat;
use App\Models\Siswa;
use Illuminate\Database\Seeder;

class KunjunganSeeder extends Seeder
{
    public function run(): void
    {
        Kunjungan::Create([
         'siswa_id' => '1',
         'obat_id' =>  '1',
         'tanggal_kunjungan' => '2026-12-1',
         'keluhan' => 'aku sakitt',
         'jumlah_obat' => '1',
         ]);
         
         Kunjungan::Create([
         'siswa_id' => '2',
         'obat_id' =>  '2',
         'tanggal_kunjungan' => '2026-11-30',
         'keluhan' => 'aku sakitt bangets',
         'jumlah_obat' => '1',
         ]);

        Kunjungan::Create([
         'siswa_id' => '3',
         'obat_id' =>  '3',
         'tanggal_kunjungan' => '2026-11-29',
         'keluhan' => 'aku sakitt banget',
         'jumlah_obat' => '1',
         ]);
     }
}
