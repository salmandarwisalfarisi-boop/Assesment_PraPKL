<?php

namespace Database\Seeders;

use App\Models\Siswa;
use Illuminate\Database\Seeder;

class SiswaSeeder extends Seeder
{
    public function run(): void
    {
        $siswa = [
            [
                'nama' => 'Ahmad Fauzan',
                'kelas' => 'XI PPLG 1',
                'jurusan' => 'PPLG',
                'jenis_kelamin' => 'L',
                'no_hp' => '081234567890',
            ],
            [
                'nama' => 'Rizky Pratama',
                'kelas' => 'XI PPLG 2',
                'jurusan' => 'PPLG',
                'jenis_kelamin' => 'L',
                'no_hp' => '081234567891',
            ],
            [
                'nama' => 'Dinda Putri',
                'kelas' => 'XI PPLG 1',
                'jurusan' => 'PPLG',
                'jenis_kelamin' => 'P',
                'no_hp' => '081234567892',
            ],
        ];

        foreach ($siswa as $item) {
            Siswa::create($item);
        }
    }
}
