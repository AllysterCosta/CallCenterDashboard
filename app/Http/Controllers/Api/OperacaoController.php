<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Operacao;

class OperacaoController extends Controller
{
    public function index()
    {
        return response()->json(Operacao::all());
        return response()->json(
        Operacao::with('gestores')->get()
    );
    }
}