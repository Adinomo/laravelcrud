<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class Bukuseeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $buku = [
            [
                'judul' => 'Pemrograman JavaScript Modern',
                'pengarang' => 'Joko Santoso',
                'tahun_terbit' => 2022,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'judul' => 'Pemrograman Laravel Modern',
                'pengarang' => 'Adi nomo',
                'tahun_terbit' => 2025,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            ];
            DB::table('buku')->insert($buku);
    }
}
