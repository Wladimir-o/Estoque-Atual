<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreUpdateAgravos;
use App\Models\Agravo;
//use App\Models\AgravoPhoto;
use Illuminate\Http\Request;

class AgravosController extends Controller
{
    protected $repository;

    public function __construct(Agravo $agravos)
    {
        $this->repository = $agravos;


    }

    public function index() 
    {   
        $agravos = $this->repository->paginate();
        

        return view('admin.pages.agravos.index', compact('agravos'));
    }

    public function search (Request $request){

    $agravos = $this->repository->where('title', 'LIKE',  '%'.$request->filter.'%')->paginate();

    return view('admin.pages.agravos.index', compact('agravos'));
 }

    public function create()
    {
        return view('admin.pages.agravos.create');
    }


    public function store(Request $request)
    {
        $data = $request->all();
        // $data['author_id'] = auth()->user()->id;
         $agravo = $this->repository->create($data);


    	//$data = $request->all();
       // dd($data);
       // $data['author_id'] = auth()->user()->id;
        //$agravo = $this->repository->create($data);
        //$title = $this->repository->create($data);
        //$description = $this->repository->create($data);
        //$ativo = $this->repository->create($data);
        

       return redirect()->route('admin.agravos')->with('mensagem', 'Agravo cadastrado com Sucesso');; 

    //    $retorno = $agravo->cadastrado();
                            
        
    //    return redirect()->route('admin.agravos')
         
    }


    public function show($id)
    {
       $agravo = $this->repository->find($id);

     //  $arquivos =  AgravoPhoto::where('agravo_id', $id)->get();
                            
        //dd($agravo->arquivos);
        return view('admin.pages.agravos.show', compact('agravo'));
    }


    public function edit($id)
    {
        $agravo = $this->repository->find($id);


        return view('admin.pages.agravos.edit', compact('agravo'));    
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
         if (!$agravo = $this->repository->find($request->id)) {
            return redirect()->back();
        }

         $agravo->update($request->all());

       
         return redirect()->route('agravos.show', $agravo->id);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
         if (!$agravo = $this->repository->find($id)) {

            
            return redirect()->back();
        
        }

   //dd($agravo->title);
        
        $retorno = $agravo->delete();
    
        
        return redirect()->route('admin.agravos')->with('mensagem', 'Agravo Excluída com Sucesso');
        
     }

}
