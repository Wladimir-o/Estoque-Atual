@extends('adminlte::page')

@section('title', "Categoria ")

@section('content_header')
<div class="row">
  <div class="col-md-12">
  <ol class="breadcrumb float-sm-left">
      <li class="breadcrumb-item"><a href="{{ route('admin.index') }}">Home</a></li>
        <li class="breadcrumb-item active"><a href="{{ route('admin.categorias') }}"><strong>Categorias</strong></a></li>
      </ol>
    </div>
  </div>
    <h1>Categoria <b>{{ $categoria->title }}</b> </h1>
@stop

@section('content')
    <div class="row">
          <div class="col-12">
            <div class="card">
              
              <div class="card-body table-responsive p-0" style="height: 300px;">
                <table class="table table-head-fixed">
                  <thead>
                    <tr>
                        <th>Título</th>
                        <th>Descrição</th>
                    </tr>
                  </thead>
                  <tbody>
                    <tr>
                       <td>{{ $categoria->title }}</td>
                       <td>{{ $categoria->description }}</td>
                    </tr>
                   </tbody>
                </table>

              
                
              </div>
              <div class="card-footer clearfix">
                <a href="{{ route('categorias.edit', $categoria->id) }}" class="btn btn-warning float-right"><i class="fas fa-exclamation-circle"></i>Editar</a>
                <a href="{{ route('categoria.destroy', $categoria->id) }}" class="btn btn-danger float-right"><i class="fas fa-trash"></i>Deletar</a>
              </div>
            </div>
          </div>
        </div>

       
                    </tr>
                    </thead>
                    <tbody>
                  


                   
                    </tbody>
                  </table>
                </div>
              </div>
            </div>
            </div>
        </div>


    <div class="modal fade" id="modal-lg" style="display: none;" aria-hidden="true">
      <div class="modal-dialog modal-lg">
        <div class="modal-content">
          <div class="modal-header">
            <h4 class="modal-title">ADICIONAR IMAGEM</h4>
               <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                <span aria-hidden="true">×</span>
               </button>
            </div>
    
            <form action="{{ route('categorias.file', $categoria->id) }}"  method="POST" enctype="multipart/form-data">
              @csrf
                <div class="modal-body">
                  <div class="row">
                    <div class="col-sm-12">
                      <div class="form-group">
                        <label for="arquivo"> * Imagem/Documento</label>
                          <input type="file" class="form-control"  name="arquivo" required >
                      </div>
                    </div>
                </div>
                  <div class="col-sm-6">
                    <div class="form-group">
                       <label for="arquivo"> * Tipo</label>
                          <select class="form-control" required name="tipo">
                              <option value="" disabled="" selected="">Selecione o tipo do arquivo</option>
                              <option value="imagem">Imagem</option>
                              <option value="arquivo">Documento</option>
                          </select>
                        </div>
                      </div>

                    <div class="card-footer">
                        <button type="submit" class="btn btn-success formButton" id="send">Salvar</button>
                        <button type="button" class="btn btn-danger float-right" data-dismiss="modal">Cancelar</button>
                    </div>
                  </form>
                </div>
              </div>
            </div>
 
@endsection