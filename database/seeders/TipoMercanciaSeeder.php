<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\TipoMercancia;
use Illuminate\Support\Facades\DB;



class TipoMercanciaSeeder extends Seeder
{
        public function run(): void
        {
           DB::table('tipo_mercancias')->insert([
    ['tipo' => 'Electrónicos'],
    ['tipo' => 'Ropa'],
    ['tipo' => 'Alimentos'],
    ['tipo' => 'Productos Químicos'],
]);

        }
}
