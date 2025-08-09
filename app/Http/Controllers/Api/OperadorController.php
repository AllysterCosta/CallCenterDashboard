<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Operador;

class OperadorController extends Controller
{
    public function index(Request $request)
    {
        $operacaoId = $request->query('operacao_id');

        $operadores = Operador::with('gestor')
            ->when($operacaoId, fn($q) => $q->where('operacao_id', $operacaoId))
            ->get()
            ->map(function ($op) {
                return [
                    'id' => $op->id,
                    'nome' => $op->nome,
                    'gestor' => $op->gestor ? ['id' => $op->gestor->id, 'nome' => $op->gestor->nome] : null,
                ];
            });

        return response()->json($operadores);
    }
}
