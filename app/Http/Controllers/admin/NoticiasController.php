<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreUpdateNoticias;
use App\Models\Categoria;
use App\Models\CategoriasNoticias;
use App\Models\Noticia;
use App\Models\NoticiaPhoto;
use Illuminate\Http\Request;

class NoticiasController extends Controller
{
    protected $repository, $noticiaPhoto;

    public function __construct(Noticia $noticias, NoticiaPhoto $noticiaPhoto)
    {
        $this->repository = $noticias;

        $this->noticiaPhoto = $noticiaPhoto;

    }

    public function index()
    {
        
        //$noticias = $this->repository->paginate();
        $noticias = Noticia::Leftjoin('categorias_noticias', 'noticias.id', '=', 'categorias_noticias.id_noticia')
        ->Leftjoin('categorias', 'categorias.id', '=', 'categorias_noticias.id_categoria')
        ->select('categorias.title as nome_categoria', 'noticias.*')
        ->orderBy('noticias.id', 'desc')->paginate(30);
        
        return view('admin.pages.noticias.index', compact('noticias'));

    }

        public function search (Request $request){

            $noticias = $this->repository->where('title', 'LIKE',  '%'.$request->filter.'%')->paginate();
        
            return view('admin.pages.noticias.index', compact('noticias'));
         }

    public function create()
    {
        $categorias = Categoria::get();
        //dd($categorais);
        return view('admin.pages.noticias.create',  compact('categorias'));
    }


    public function store(Request $request)
    {
    	$data = $request->all();
        
        //dd($data);
        $data['author_id'] = auth()->user()->id;
        $noticia = $this->repository->create($data);
        
        $dataNotCat['id_noticia'] = $noticia->id;
        $dataNotCat['id_categoria'] = $request->categoria;
        $dataNotCat['user_id'] = auth()->user()->id; 
        
        CategoriasNoticias::create($dataNotCat);

       return redirect()->route('noticia.show', $noticia->id);
    }


    public function show($id)
    {
       $noticia = $this->repository->find($id);
   // dd($noticia);
        $categorias = CategoriasNoticias::
        join('categorias', 'categorias.id', '=', 'categorias_noticias.id_categoria')
        ->select('categorias_noticias.*', 'categorias.title as nome_categoria')
        ->where('categorias_noticias.id_noticia', $id)->get();
                            
       
        return view('admin.pages.noticias.show', compact('noticia'), compact('categorias'));
    }


    public function file(Request $request, $id)
    {
        //dd($request->all());
        $noticia = $this->repository->find($id);


        $arquivo = new NoticiaPhoto();
        $arquivo->noticias_id = $id;
        $arquivo->tipo =  $request->input('tipo'); 

        $name = $request->arquivo->getClientOriginalName();
        $arquivo->arquivo = $request->arquivo->storeAs('arquivo', $name);

        $arquivo->save();
        //dd($arquivo);
       
        return redirect()->route('noticia.show', $noticia->id);
    } 



    public function edit($id)
    {
        $noticia = $this->repository->find($id);


        return view('admin.pages.noticias.edit', compact('noticia'));    
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(StoreUpdateNoticias $request, $id)
    {
         if (!$noticia = $this->repository->find($id)) {
            return redirect()->back();
        }

         $noticia->update($request->all());

       
         return redirect()->route('noticia.show', $noticia->id);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
         if (!$noticia = $this->repository->find($id)) {
            return redirect()->back();
        }
   $retorno = $noticia->delete();

      // return redirect()->route('admin.noticias');
        return redirect()->route('admin.noticias')->with('mensagem', 'Noticia Excluída com Sucesso');

     }

     public function indexInterna(Request $request){

        $noticia = $this->repository->find($request->id);
        $noticias = [];
        return view('site.home.interna_noticia', compact('noticia'), compact('noticias'));
     }


}
