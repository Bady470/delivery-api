<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Camion;
use App\Models\User;

class CamionSeeder extends Seeder
{
    public function run(): void
    {
        $camioneros = User::where('role', 'camionero')->get();

        foreach ($camioneros as $camionero) {
            Camion::create([
                'placa' => strtoupper(substr(md5(uniqid()), 0, 6)),
                'modelo' => 'Volvo FH',
              
            ]);
        }
    }
}
