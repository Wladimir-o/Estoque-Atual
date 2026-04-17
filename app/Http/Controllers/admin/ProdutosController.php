<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Models\Categoria;
use App\Models\Produto;
use Illuminate\Http\Request;

class ProdutosController extends Controller
{
    public function index()
    {
        $produtos = Produto::with('categoria')->orderBy('id', 'desc')->paginate();

        return view('admin.pages.produtos.index', compact('produtos'));
    }

    public function create()
    {
        $categorias = Categoria::orderBy('title')->get();

        return view('admin.pages.produtos.create', compact('categorias'));
    }

    public function store(Request $request)
    {
        $data = $request->all();
        $data['user_id'] = auth()->id();

        $produto = Produto::create($data);

        return redirect()->route('produtos.show', $produto->id);
    }

    public function show($id)
    {
        $produto = Produto::with('categoria')->find($id);
        if (!$produto) {
            return redirect()->back();
        }

        return view('admin.pages.produtos.show', compact('produto'));
    }

    public function edit($id)
    {
        $produto = Produto::find($id);
        if (!$produto) {
            return redirect()->back();
        }

        $categorias = Categoria::orderBy('title')->get();

        return view('admin.pages.produtos.edit', compact('produto', 'categorias'));
    }

    public function update(Request $request, $id)
    {
        $produto = Produto::find($id);
        if (!$produto) {
            return redirect()->back();
        }

        $data = $request->except('user_id');
        $produto->update($data);

        return redirect()->route('produtos.show', $produto->id);
    }

    public function destroy($id)
    {
        $produto = Produto::find($id);
        if (!$produto) {
            return redirect()->back();
        }

        $produto->delete();

        return redirect()->route('admin.produtos')->with('mensagem', 'Produto excluido com sucesso');
    }
}
