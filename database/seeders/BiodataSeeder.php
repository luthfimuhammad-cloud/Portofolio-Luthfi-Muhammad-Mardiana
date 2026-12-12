<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class BiodataSeeder extends Seeder
{

    public function run(): void
    {
        DB::table('biodata')->insert([
            [
                'nama' => 'Luthfi Muhammad Mardiana',
                'nim' => '125103001',
                'jurusan' => 'Teknik Informatika',
                'tentang_saya' => 'Mahasiswa yang sedang mempelajari pengembangan web menggunakan framework Laravel.',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}
