<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Operacao;
use App\Models\Gestor;
use App\Models\Operador;

class DashboardController extends Controller
{

    public function index()
    {
        $operacoes = Operacao::all();
        $gestores = Gestor::all();
        $operadores = Operador::with('gestor')->get();

        return view('dashboard', compact('operacoes', 'gestores', 'operadores'));
    }

}
