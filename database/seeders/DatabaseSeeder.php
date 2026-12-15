<?php

namespace Database\Seeders;

use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();
        User::factory()->create([
            'name' => 'gurumerah',
            'email' => 'gurumerah@example.com',
            'password' => bcrypt('password'),
            'role' => 'guru',
            'rumah_sukan_id' => 2,
        ]);

        User::factory()->create([
            'name' => 'gurubiru',
            'email' => 'gurubiru@example.com',
            'password' => bcrypt('password'),
            'role' => 'guru',
            'rumah_sukan_id' => 2,
        ]);

        User::factory()->create([
            'name' => 'gurukuning',
            'email' => 'gurukuning@example.com',
            'password' => bcrypt('password'),
            'role' => 'guru',
            'rumah_sukan_id' => 3,
        ]);

        User::factory()->create([
            'name' => 'guruhijau',
            'email' => 'guruhijau@example.com',
            'password' => bcrypt('password'),
            'role' => 'guru',
            'rumah_sukan_id' => 4,
        ]);
    }
}
