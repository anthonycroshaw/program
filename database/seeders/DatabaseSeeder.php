<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Program;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        Program::factory(10)->create();

        User::factory()->create([
            'name' => 'acroshaw',
            'email' => 'anthony.croshaw@gmail.com',
            'password' => bcrypt('Lanzarote2012'),
        ]);
    }
}
