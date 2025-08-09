<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Gestor;
use Illuminate\Http\Request;


class GestorController extends Controller
{
    public function index(Request $request)
    {
        $operacaoId = $request->query('operacao_id');
        $gestores = Gestor::when($operacaoId, fn($q) => $q->whereHas('operadores', fn($q2) => $q2->where('operacao_id', $operacaoId)))->get();
        return response()->json($gestores);
    }
    public function byOperacao($operacaoId)
    {
        $gestores = Gestor::whereHas('operadores', function ($query) use ($operacaoId) {
            $query->where('operacao_id', $operacaoId);
        })->get();

        return response()->json($gestores);
    }
}
