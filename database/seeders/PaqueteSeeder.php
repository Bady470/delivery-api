<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class PaqueteSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('paquetes')->insert([
            [
                'descripcion' => 'Paquete de productos electrónicos',
                'camionero_id' => 2, // Asumiendo que el id 2 es un camionero
                'estado' => 'pendiente',
                'direccion' => 'Calle 45 #23-10, Bogotá',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'descripcion' => 'Paquete de ropa para tienda',
                'camionero_id' => 2,
                'estado' => 'pendiente',
                'direccion' => 'Carrera 12 #56-30, Medellín',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'descripcion' => 'Entrega de alimentos refrigerados',
                'camionero_id' => 2, // Aún no asignado
                'estado' => 'pendiente',
                'direccion' => 'Av. Principal 120, Cali',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'descripcion' => 'Paquete de químicos para laboratorio',
                'camionero_id' => 2,
                'estado' => 'pendiente',
                'direccion' => 'Zona Industrial, Cartagena',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}
