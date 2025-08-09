<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Indicador;
use App\Models\Operador;
use Illuminate\Support\Carbon;

class IndicadoresSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $operador = Operador::first();

        Indicador::create([
            'operador_id' => $operador->id,
            'tma' => 120,
            'tmia' => null,
            'qualidade' => 85,
            'retencao' => 70,
            'nps' => 65,
            'upgrade' => 10,
            'referencia' => Carbon::now()->subMonth(),
        ]);
    }
}
