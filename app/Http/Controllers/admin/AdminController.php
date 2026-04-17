<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Movimentacao;
use App\Models\Unidade;

class AdminController extends Controller
{
    public function index(Request $request)
    {
        $viewMode = $request->input('view', 'movimentacoes');
        if (!in_array($viewMode, ['movimentacoes', 'produtos'], true)) {
            $viewMode = 'movimentacoes';
        }

        $qtd_unidades = Unidade::leftJoin('movimentacoes', 'movimentacoes.id_unidade', '=', 'unidades.id')
            ->select('unidades.id', 'unidades.nome')
            ->selectRaw('COUNT(movimentacoes.id) as total')
            ->groupBy('unidades.id', 'unidades.nome')
            ->orderBy('total', 'desc')
            ->get();

        $qtd_produtos = Movimentacao::join('produtos', 'produtos.id', '=', 'movimentacoes.id_produto')
            ->select('produtos.id', 'produtos.nome')
            ->selectRaw('COUNT(movimentacoes.id) as total')
            ->groupBy('produtos.id', 'produtos.nome')
            ->orderBy('total', 'desc')
            ->get();

        return view('admin.pages.home.index', compact('qtd_unidades', 'qtd_produtos', 'viewMode'));
    }
}
