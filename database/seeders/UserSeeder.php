<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // 🧑‍💼 Usuario administrador
        User::create([
            'nombre' => 'Admin',
            'apellido' => 'Principal',
            'doc' => '100000001',
            'fecha_nac' => '1985-03-20',
            'licencia' => null,
            'telefono' => '3100000001',
            'email' => 'admin@delivery.com',
            'password' => Hash::make('password123'),
            'role' => 'admin',
        ]);

        // 🚚 Camionero 1
        User::create([
            'nombre' => 'Juan',
            'apellido' => 'Pérez',
            'doc' => '123456789',
            'fecha_nac' => '1990-05-15',
            'licencia' => 'LIC123456',
            'telefono' => '3101234567',
            'email' => 'camionero1@delivery.com',
            'password' => Hash::make('password123'),
            'role' => 'camionero',
        ]);

        // 🚛 Camionero 2
        User::create([
            'nombre' => 'Carlos',
            'apellido' => 'Gómez',
            'doc' => '987654321',
            'fecha_nac' => '1988-11-22',
            'licencia' => 'LIC654321',
            'telefono' => '3207654321',
            'email' => 'camionero2@delivery.com',
            'password' => Hash::make('password123'),
            'role' => 'camionero',
        ]);

        // 🚚 Camionero 3
        User::create([
            'nombre' => 'Luis',
            'apellido' => 'Martínez',
            'doc' => '1122334455',
            'fecha_nac' => '1992-07-09',
            'licencia' => 'LIC987654',
            'telefono' => '3009876543',
            'email' => 'camionero3@delivery.com',
            'password' => Hash::make('password123'),
            'role' => 'camionero',
        ]);
    }
}

