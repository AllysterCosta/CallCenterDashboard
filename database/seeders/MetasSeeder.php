<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Meta;
use App\Models\Operador;

class MetasSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $operador = Operador::first();

        Meta::create([
            'operador_id' => $operador->id,
            'tipo' => 'meta',
            'descricao' => 'Meta de upgrade mensal',
            'valor_esperado' => 15,
        ]);
    }
}
