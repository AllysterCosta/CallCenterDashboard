<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Gestor;

class GestoresSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Gestor::create(['nome' => 'Maria Silva']);
        Gestor::create(['nome' => 'João Costa']);
        Gestor::create(['nome' => 'Carlos Silva']);
        Gestor::create(['nome' => 'Mariana Sousa']);
    }
}
