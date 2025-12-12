<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // Usuario Administrador - firstOrCreate evita duplicados
        $admin = User::firstOrCreate(
            ['email' => 'admin@magidomus.com'], // Busca por este email
            [ // Si no existe, crea con estos datos
                'name' => 'Merlín el Grande',
                'password' => Hash::make('admin123'),
                'role' => 'admin',
                'email_verified_at' => now(),
            ]
        );

        // Usuario Normal 1
        $user1 = User::firstOrCreate(
            ['email' => 'harry@hogwarts.com'],
            [
                'name' => 'Harry Potter',
                'password' => Hash::make('usuario123'),
                'role' => 'user',
                'email_verified_at' => now(),
            ]
        );
    }
}
