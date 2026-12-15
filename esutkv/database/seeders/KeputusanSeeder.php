<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Keputusan;

class KeputusanSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Keputusan::create([
            'peserta_id' => 1,
            'rumah_id' => 3,
            'acara_id' => 1,
            'kedudukan' => 1,
            'mata' => 10,
        ]);

        Keputusan::create([
            'rumah_id' => 4,
            'acara_id' => 1,
            'kedudukan' => 2,
            'mata' => 8,
        ]);

        Keputusan::create([
            'peserta_id' => 2,
            'acara_id' => 1,
            'kedudukan' => 2,
            'mata' => 8,
        ]);

        Keputusan::create([
            'peserta_id' => 2,
            'rumah_id' => 4,
            'kedudukan' => 2,
            'mata' => 8,
        ]);
    }
}
