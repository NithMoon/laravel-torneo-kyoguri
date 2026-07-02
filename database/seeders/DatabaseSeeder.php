<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::factory()->create([
            'name' => 'Admin Torneo',
            'email' => 'admin@torneo.test',
            'password' => Hash::make('password'),
            'rol' => 'admin',
        ]);

        User::factory()->create([
            'name' => 'Organizador Torneo',
            'email' => 'organizador@torneo.test',
            'password' => Hash::make('password'),
            'rol' => 'organizador',
        ]);

        User::factory()->create([
            'name' => 'Arbitro Torneo',
            'email' => 'arbitro@torneo.test',
            'password' => Hash::make('password'),
            'rol' => 'arbitro',
        ]);

        User::factory()->create([
            'name' => 'Coach Torneo',
            'email' => 'coach@torneo.test',
            'password' => Hash::make('password'),
            'rol' => 'coach',
        ]);
    }
}
