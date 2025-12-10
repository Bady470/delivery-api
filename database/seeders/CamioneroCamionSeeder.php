<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use App\Models\User;
use App\Models\Camion;
use Carbon\Carbon;

class CamioneroCamionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Obtener los camioneros y camiones
        $camioneros = User::where('role', 'camionero')->get();
        $camiones = Camion::all();

        // Validar que existan datos antes de insertar
        if ($camioneros->isEmpty() || $camiones->isEmpty()) {
            $this->command->warn('⚠️ No hay camioneros o camiones disponibles para asignar.');
            return;
        }

        // Asignar camioneros a camiones (uno a uno mientras existan)
        foreach ($camioneros as $index => $camionero) {
            $camion = $camiones[$index % $camiones->count()]; // si hay menos camiones que camioneros, se reparten

            DB::table('camionero_camiones')->insert([
                'camion_id' => $camion->id,
                'user_id' => $camionero->id,
                'fecha_asignacion' => Carbon::now()->subDays(rand(1, 30)),
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }

        $this->command->info('✅ Seeder de CamioneroCamion ejecutado correctamente.');
    }
}
