<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class AdminUserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        User::create([
            'name' => 'Admin AMEPP',
            'email' => 'admin@amepp.com.ar',
            'password' => Hash::make('password'), // Contraseña por defecto, cambiar luego
            'role' => 'admin',
        ]);
    }
}
