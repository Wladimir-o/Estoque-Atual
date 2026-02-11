<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreUpdateLista_Respostas;
use App\Models\Agravo;
use App\Models\FormDinamico;
use App\Models\lista_respostas;
//use App\Models\lista_respostasPhoto;
use App\Models\ResultadoDinamico;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class ListaRespostasController extends Controller
{
    protected $repository;

    public function __construct(FormDinamico $listarespostas)
    {
        $this->repository = $listarespostas;
    }


    // public function index() 
    // {   

    //     $lista_resposta = $this->repository->orderBy('55', 'desc')->paginate();


    //     return view('admin.pages.admin.listaresposta');
    // }

    public function listaresposta(Request $request)
    {
        // $listarespostas = FormDinamico::paginate();

        $listarespostas = $this->repository
        ->join('resultados_dinamicos', 'resultados_dinamicos.id_formulario_dinamico', '=', 'form_dinamico.id')
        ->join('agravos', 'agravos.id', '=', 'resultados_dinamicos.id_agravo')
        ->select('resultados_dinamicos.id_agravo', 'form_dinamico.*', 'agravos.title as nome_agravo')
        ->where('agravos.title','like','%'. $request->filter.'%')
        ->orderBy('form_dinamico.id', 'desc')
        ->groupBy('form_dinamico.id')
        ->Paginate(30);
        
       // $lista = $listarespostas->groupBy('nome_agravo');
       // dd($lista);
        return view('admin.pages.respostas.lista_resposta', compact('listarespostas'));
    }

    public function search(Request $request)
    {

        $lista_respostas = $this->repository->where('title', 'LIKE', '%' . $request->filter . '%')->paginate();

        return view('admin.respostas.lista_resposta.index', compact('listarespostas'));
    }

    public function create()
    {
        return view('admin.pages.lista_respostas.create');
    }


    public function store(Request $request)
    {
        $data = $request->all();
        // $data['author_id'] = auth()->user()->id;
        $lista_respostas = $this->repository->create($data);


        //$data = $request->all();
        // dd($data);
        // $data['author_id'] = auth()->user()->id;
        //$lista_respostas = $this->repository->create($data);
        //$title = $this->repository->create($data);
        //$description = $this->repository->create($data);
        //$ativo = $this->repository->create($data);


        return redirect()->route('admin.lista_respostas')->with('mensagem', 'lista_respostas cadastrado com Sucesso');;

        //    $retorno = $lista_respostas->cadastrado();


        //    return redirect()->route('admin.lista_respostass')

    }


    public function show($id)
    {

        $lista_resposta = $this->repository->find($id);

        $respostas_dinamicas = ResultadoDinamico::select(
            'resultados_dinamicos.*',
            'campos_customizados.nome_campo',
            'campos_customizados.tipo_do_campo',
            'agravos.title as nome_agravo'
        )
            ->join('campos_customizados', 'resultados_dinamicos.id_campo_customizado', '=', 'campos_customizados.id')
            ->join('agravos', 'resultados_dinamicos.id_agravo', '=', 'agravos.id')
            ->where('id_formulario_dinamico', $id)->get();

        return view('admin.pages.respostas.show', compact('lista_resposta'), compact('respostas_dinamicas'));
    }

    public function edit($id)
    {
        $lista_respostas = $this->repository->find($id);


        return view('admin.pages.lista_respostas.edit', compact('lista_respostas'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request)
    {
        if (!$lista_respostas = $this->repository->find($request->id)) {
            return redirect()->back();
        }

        $lista_respostas->update($request->all());


        return redirect()->route('lista_respostas.show', $lista_respostas->id);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        if (!$lista_respostas = $this->repository->find($id)) {


            return redirect()->back();
        }

        //dd($lista_respostas->title);

        $retorno = $lista_respostas->delete();


        return redirect()->route('admin.lista_respostas')->with('mensagem', 'lista_respostas Excluída com Sucesso');
    }
}
