<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreUpdateCategorias;
use App\Models\Categoria;
//use App\Models\CategoriaPhoto;
use Illuminate\Http\Request;

class CategoriasController extends Controller
{
    protected $repository;

    public function __construct(Categoria $categorias)
    {
        $this->repository = $categorias;


    }

    public function index()

   
    {
        $categorias = $this->repository->paginate();

        return view('admin.pages.categorias.index', compact('categorias'));
    }

    public function search (Request $request){

    $categorias = $this->repository->where('title', 'LIKE',  '%'.$request->filter.'%')->paginate();

    return view('admin.pages.categorias.index', compact('categorias'));
 }

    public function create()
    {
        return view('admin.pages.categorias.create');
    }


    public function store(Request $request)
    {
    	$data = $request->all();
       // dd($data);
        $data['author_id'] = auth()->user()->id;
        $categoria = $this->repository->create($data);
        

       return redirect()->route('categorias.show', $categoria->id);
    }


    public function show($id)
    {
       $categoria = $this->repository->find($id);

     //  $arquivos =  CategoriaPhoto::where('categorias_id', $id)->get();
                            
        //dd($categoria->arquivos);
        return view('admin.pages.categorias.show', compact('categoria'));
    }


    public function edit($id)
    {
        $categoria = $this->repository->find($id);


        return view('admin.pages.categorias.edit', compact('categoria'));    
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(StoreUpdateCategorias $request, $id)
    {
         if (!$categoria = $this->repository->find($id)) {
            return redirect()->back();
        }

         $categoria->update($request->all());

       
         return redirect()->route('categorias.show', $categoria->id);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
         if (!$categoria = $this->repository->find($id)) {

            
            return redirect()->back();
        
        }

   //dd($categoria->title);
        
        $retorno = $categoria->delete();
    
        
        return redirect()->route('admin.categorias')->with('mensagem', 'Categoria Excluída com Sucesso');
        
     }

}
