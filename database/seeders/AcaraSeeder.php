<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Acara;

class AcaraSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Acara::create([
            'nama_acara' => 'Majlis Perkahwinan',
            'kategori' => 'Perkahwinan',
            'tarikh' => '2023-06-15',
        ]);

        Acara::create([
            'nama_acara' => 'Konsert Muzik',
            'kategori' => 'Konsert',
            'tarikh' => '2023-07-20',
        ]);

        Acara::create([
            'nama_acara' => 'Pameran Seni',
            'kategori' => 'Pameran',
            'tarikh' => '2023-08-10',
        ]);
    }
}
