<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::create([
            'name' => 'Gabriel',
            'email' => 'gabriel@correo.com',
            'password' => Hash::make('12345678'),
        ]);

        User::create([
            'name' => 'Maria',
            'email' => 'maria@correo.com',
            'password' => Hash::make('12345678'),
        ]);
    }
}
