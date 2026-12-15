<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Rumah_Sukan;

class Rumah_SukanSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Rumah_Sukan::create([
            'nama_rumah' => 'Alfa',
            'warna' => 'Merah',
        ]);

        Rumah_Sukan::create([
            'nama_rumah' => 'Beta',
            'warna' => 'Biru',
        ]);

        Rumah_Sukan::create([
            'nama_rumah' => 'Sigma',
            'warna' => 'Kuning',
        ]);

        Rumah_Sukan::create([
            'nama_rumah' => 'Gamma',
            'warna' => 'Hijau',
        ]);
    }
}
