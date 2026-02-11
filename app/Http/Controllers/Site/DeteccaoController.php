<?php

namespace App\Http\Controllers\Site;


use App\Http\Controllers\Controller;
use App\Http\Requests\StoreUpdateNoticias;
use App\Models\Noticia;
use App\Models\NoticiaPhoto;
use Illuminate\Http\Request;

class DeteccaoController extends Controller
{
    protected $repository, $noticiaPhoto;

    public function __construct(Noticia $noticias, NoticiaPhoto $noticiaPhoto)
    {
        //echo "CHEGUEI NA INDEX"; die;
        $this->repository = $noticias;

        $this->noticiaPhoto = $noticiaPhoto;
    }

    public function index()
    {
        
        $noticias = $this->repository->paginate();

        return view('site.notifique.deteccao', compact('noticias'));

    }


    public function deteccao()
    {
        //echo "CHEGUEI NA deteccao"; die;
        $noticias = $this->repository->paginate();

        return view('site.notifique.deteccao', compact('noticias'));
    }



    public function search(Request $request)
    {

        $noticias = $this->repository->where('title', 'LIKE',  '%' . $request->filter . '%')->paginate();

        return view('admin.pages.noticias.index', compact('noticias'));
    }

    public function create()
    {
        return view('admin.pages.noticias.create');
    }


    public function store(Request $request)
    {
        $data = $request->all();
        // dd($data);
        $data['author_id'] = auth()->user()->id;
        $noticia = $this->repository->create($data);


        return redirect()->route('noticia.show', $noticia->id);
    }


    public function show($id)
    {
        $noticia = $this->repository->find($id);

        //  $arquivos =  NoticiaPhoto::where('noticias_id', $id)->get();

        //dd($noticia->arquivos);
        return view('admin.pages.noticias.show', compact('noticia'));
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
}
