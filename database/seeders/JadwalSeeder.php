<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class JadwalSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('jadwal')->truncate(); // Hapus data lama sebelum menambahkan yang baru
        DB::table('jadwal')->insert([
            ['hari' => 'Senin',   'seragam' => 'Kemeja Lengan Panjang OMS Biru (Navy)'],
            ['hari' => 'Selasa',  'seragam' => 'Baju Kemeja (Warna dan Motif Bebas)ga'],
            ['hari' => 'Rabu',    'seragam' => 'Baju Kemeja Warna Dasar Putih (Motif
Bebas)'],
            ['hari' => 'Kamis',   'seragam' => 'Kaos OMS (Minggu Ganjil 1 dan 3)
Kaos Bebas (Minggu Genap 2 dan 4)'],
            ['hari' => 'Jumat',   'seragam' => 'Baju Kemeja Batik (Warna dan Motif
Bebas)'],
        ]);
    }
}
