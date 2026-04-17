<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Models\Unidade;
use Illuminate\Http\Request;

class UnidadesController extends Controller
{
    public function index()
    {
        $unidades = Unidade::orderBy('id', 'desc')->paginate();

        return view('admin.pages.unidades.index', compact('unidades'));
    }

    public function create()
    {
        return view('admin.pages.unidades.create');
    }

    public function store(Request $request)
    {
        $data = $request->all();
        $unidade = Unidade::create($data);

        return redirect()->route('unidades.show', $unidade->id);
    }

    public function show($id)
    {
        $unidade = Unidade::find($id);
        if (!$unidade) {
            return redirect()->back();
        }

        return view('admin.pages.unidades.show', compact('unidade'));
    }

    public function edit($id)
    {
        $unidade = Unidade::find($id);
        if (!$unidade) {
            return redirect()->back();
        }

        return view('admin.pages.unidades.edit', compact('unidade'));
    }

    public function update(Request $request, $id)
    {
        $unidade = Unidade::find($id);
        if (!$unidade) {
            return redirect()->back();
        }

        $unidade->update($request->all());

        return redirect()->route('unidades.show', $unidade->id);
    }

    public function destroy($id)
    {
        $unidade = Unidade::find($id);
        if (!$unidade) {
            return redirect()->back();
        }

        $unidade->delete();

        return redirect()->route('admin.unidades')->with('mensagem', 'Unidade excluida com sucesso');
    }
}
