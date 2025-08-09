<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Indicador;

class IndicadorController extends Controller
{
    // Retorna os dados de indicadores por operador
    public function porOperador($id)
    {
        $indicador = Indicador::where('operador_id', $id)->first();

        if (!$indicador) {
            return response()->json([
                'message' => 'Indicadores não encontrados para este operador.'
            ], 404);
        }

        return response()->json($indicador);
    }
}
