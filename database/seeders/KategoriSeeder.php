<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class KategoriSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        \App\Models\Kategori::updateOrCreate(['ket_kategori' => 'Sarana']);
        \App\Models\Kategori::updateOrCreate(['ket_kategori' => 'Prasarana']);
        \App\Models\Kategori::updateOrCreate(['ket_kategori' => 'Sarana dan Prasarana']);
    }
}
