<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Models\Movimentacao;
use App\Models\Produto;
use App\Models\Unidade;
use Illuminate\Http\Request;

class MovimentacoesController extends Controller
{
    public function index()
    {
        $movimentacoes = Movimentacao::with(['produto', 'unidade'])
            ->orderBy('id', 'desc')
            ->paginate();

        return view('admin.pages.movimentacoes.index', compact('movimentacoes'));
    }

    public function create()
    {
        $produtos = Produto::orderBy('nome')->get();
        $unidades = Unidade::where('ativo', 1)->orderBy('nome')->get();

        return view('admin.pages.movimentacoes.create', compact('produtos', 'unidades'));
    }

    public function store(Request $request)
    {
        $data = $request->all();
        $data['user_id'] = auth()->id();

        $movimentacao = Movimentacao::create($data);

        return redirect()->route('movimentacoes.show', $movimentacao->id);
    }

    public function show($id)
    {
        $movimentacao = Movimentacao::with(['produto', 'unidade'])->find($id);
        if (!$movimentacao) {
            return redirect()->back();
        }

        return view('admin.pages.movimentacoes.show', compact('movimentacao'));
    }

    public function edit($id)
    {
        $movimentacao = Movimentacao::find($id);
        if (!$movimentacao) {
            return redirect()->back();
        }

        $produtos = Produto::orderBy('nome')->get();
        $unidades = Unidade::where('ativo', 1)->orderBy('nome')->get();

        return view('admin.pages.movimentacoes.edit', compact('movimentacao', 'produtos', 'unidades'));
    }

    public function update(Request $request, $id)
    {
        $movimentacao = Movimentacao::find($id);
        if (!$movimentacao) {
            return redirect()->back();
        }

        $data = $request->except('user_id');
        $movimentacao->update($data);

        return redirect()->route('movimentacoes.show', $movimentacao->id);
    }

    public function destroy($id)
    {
        $movimentacao = Movimentacao::find($id);
        if (!$movimentacao) {
            return redirect()->back();
        }

        $movimentacao->delete();

        return redirect()->route('admin.movimentacoes')->with('mensagem', 'Movimentacao excluida com sucesso');
    }
}
