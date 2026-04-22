<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;


class DatabaseSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('home')->insert([
            'Judul' => 'Banjir Aceh Dapat Bantuan',
            'deskripsi' => 'Pemerintah kirim bantuan untuk korban banjir'
        ]);
    }
}
