<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Meta;

class MetaController extends Controller
{
    public function porOperador($operador_id)
    {
        $metas = Meta::where('operador_id', $operador_id)->get();

        // Organiza metas em formato: { "TMA": { basica, meta, super }, ... }
        $formatadas = [];

        foreach ($metas as $meta) {
            $formatadas[$meta->indicador] = [
                'id' => $meta->id,
                'basica' => $meta->basica,
                'meta' => $meta->meta,
                'super' => $meta->super,
            ];
        }

        return response()->json($formatadas);
    }
    public function update(Request $request, $id)
    {
        $meta = Meta::find($id);
        if (!$meta) {
            return response()->json(['error' => 'Meta não encontrada'], 404);
        }

        // Atualiza apenas o campo enviado (pode ser 'basica', 'meta' ou 'super')
        $campo = array_key_first($request->all());
        $valor = $request->input($campo);

        $meta->$campo = $valor;
        $meta->save();

        return response()->json($meta);
    }
}



