<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Agravo;
use App\Models\FormDinamico;
use App\Models\ResultadoDinamico;

class AdminController extends Controller
{
    public function index()
    {
        $resultado = 'Sarampo';
        
        // buscar contadores para dashboard
        $qtd_agravos = ResultadoDinamico::
        join('agravos', 'agravos.id', '=', 'resultados_dinamicos.id_agravo')
        ->select('agravos.title')
        ->selectRaw('resultados_dinamicos.id_agravo, COUNT(resultados_dinamicos.id_agravo) as total')
        ->groupBy('resultados_dinamicos.id_agravo', 'agravos.title')
        ->orderBy('total', 'desc')
        ->get();
        //dd($qtd_agravos);

        return view('admin.pages.home.index', compact('qtd_agravos'));
    }
}
