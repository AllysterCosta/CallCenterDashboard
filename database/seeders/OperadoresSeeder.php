<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Operador;
use App\Models\Gestor;
use App\Models\Operacao;

class OperadoresSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $gestor1 = Gestor::first();
        $operacao1 = Operacao::where('nome', 'Central SAC')->first();

        Operador::create([
            'nome' => 'Carlos Oliveira',
            'gestor_id' => $gestor1->id,
            'operacao_id' => $operacao1->id,
        ]);

        Operador::create([
            'nome' => 'Ana Martins',
            'gestor_id' => $gestor1->id,
            'operacao_id' => $operacao1->id,
        ]);
    }
}
