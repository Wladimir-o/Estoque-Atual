<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreUpdatecamposCustomizados;
use App\Models\CamposCustomizados ;
use App\Models\Agravo;
//use App\Models\camposCustomizados Photo;
use Illuminate\Http\Request;

class CamposCustomizadosController extends Controller
{
    protected $repository;

    public function __construct(CamposCustomizados $camposCustomizados)
    {
        $this->repository = $camposCustomizados;


    }

    public function index() 
    {   
        $camposCustomizados = CamposCustomizados::join('agravos', 'campos_customizados.id_agravo', '=', 'agravos.id')
            ->select('agravos.title', 'campos_customizados.*')
            ->paginate();

        $filters = ['filter' => ''];
        return view('admin.pages.camposCustomizados.index', compact('camposCustomizados', 'filters'));
    }

    public function search (Request $request){

        $filter = $request->filter;
        $camposCustomizados = CamposCustomizados::join('agravos', 'campos_customizados.id_agravo', '=', 'agravos.id')
            ->select('agravos.title', 'campos_customizados.*')
            ->where('agravos.title', 'LIKE', '%'.$filter.'%')
            ->paginate();


      
    // $agravos = Agravo::where('ativo', 1)->get();

    // $camposCustomizados =  $this->repository->where('id_agravo', '',  '%'.$request->filter.'%')->paginate();

        $filters = ['filter' => $filter];
        return view('admin.pages.camposCustomizados.index', compact('camposCustomizados', 'filters'));
 }

    public function create()
    {   
        $agravos = Agravo::where('ativo', 1)->get();
        return view('admin.pages.camposCustomizados.create', compact('agravos'));
    }


    public function store(Request $request)
    {
        $data = $request->all();
        // $data['author_id'] = auth()->user()->id;
        $camposCustomizados = $this->repository->create($data);
    	//$data = $request->all();
       // dd($data);
       // $data['author_id'] = auth()->user()->id;
        //$agravo = $this->repository->create($data);
        //$title = $this->repository->create($data);
        //$description = $this->repository->create($data);
        //$ativo = $this->repository->create($data);
        

       return redirect()->route('admin.camposCustomizados')->with('mensagem', 'Campo Customizado cadastrado com Sucesso'); 

    //    $retorno = $agravo->cadastrado();
                            
        
    //    return redirect()->route('admin.agravos')
         
    }


    public function show($id)

   
    {
        $camposCustomizados = CamposCustomizados::join('agravos', 'campos_customizados.id_agravo', '=', 'agravos.id')
            ->select('agravos.title', 'campos_customizados.*')
            ->where('campos_customizados.id', $id)
            ->first();

        if (!$camposCustomizados) {
            return redirect()->back();
        }

        return view('admin.pages.camposCustomizados.show', compact('camposCustomizados'));
    }


    public function edit($id)
    
    {
        $camposCustomizado = $this->repository->find($id);
        if (!$camposCustomizado) {
            return redirect()->back();
        }
        $agravos = Agravo::where('ativo', 1)->get();

        return view('admin.pages.camposCustomizados.edit', compact('camposCustomizado', 'agravos'));
    }




    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
        public function update(Request $request, $id)
    {  
            if (!$camposCustomizados = $this->repository->find($id)) {
            return redirect()->back();
        }

 
         $camposCustomizados->update($request->all());

       
            return redirect()->route('camposCustomizados.show', $camposCustomizados->id);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
         if (!$camposCustomizados = $this->repository->find($id)) {

            
            return redirect()->back();
        
        }

   //dd($agravo->title);
        
        $retorno = $camposCustomizados->delete();
    
        
        return redirect()->route('admin.camposCustomizados')->with('mensagem', 'Campos Customizado Excluído com Sucesso');
        
     }

}
