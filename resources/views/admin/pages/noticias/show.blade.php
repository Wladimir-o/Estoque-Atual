@extends('adminlte::page')

@section('title', "Produtos ")

@section('content_header')
<div class="row">
  <div class="col-md-12">
    <ol class="breadcrumb float-sm-left">
      <li class="breadcrumb-item"><a href="{{ route('admin.index') }}">Home</a></li>
      <li class="breadcrumb-item active"><a href="{{ route('admin.noticias') }}"><strong>Produto</strong></a></li>
    </ol>
  </div>
</div>
<h1><b>Produtos</b></h1>
@stop

@section('content')
<div class="row">    
  <div class="col-12">
    <div class="card">

      <div class="card-body table-responsive p-0" style="height: 700px;">
        <table class="table table-head-fixed">
          <thead>
            <tr>
              <th>Nome</th>
              <th>Descrição</th>
              <th>N.Serie</th>
              <th>Categoria</th>
              <th>Descrição</th>
              <th>Tag</th>
            </tr>
          </thead>
          <tbody>
            <tr>
              <td>{{ $noticia->title }}</td>
              <td>{{ $noticia->description }}</td>
              <td>{{ $categorias[0]->nome_categoria }}</td>
            </tr>
          </tbody>
        </table>

        <table class="table table-head-fixed">
          <thead>
            <tr>
              <th>Descrição Produtos </th>
            </tr>
          </thead>
          <tbody>
            <tr>
              <!--  -->
              <td><?php echo $noticia->text; ?> </td>
            </tr>
          </tbody>
        </table>

      </div>
      <div class="card-footer clearfix">
        <a href="{{ route('noticia.edit', $noticia->id) }}" class="btn btn-warning float-right"><i class="fas fa-exclamation-circle"></i>Editar</a>
        <a href="{{ route('noticia.destroy', $noticia->id) }}" class="btn btn-danger float-right"><i class="fas fa-trash"></i>Deletar</a>
      </div>
    </div>
  </div>
</div>

<div class="row">
  <div class="col-md-12">
    <div class="card">
      <div class="card-header border-transparent">
        <h3 class="card-title">Arquivos/Imagens</h3>

        <div class="card-tools">
          <button type="submit" class="btn btn-info" data-toggle="modal" data-target="#modal-lg"><i class="fas fa-upload"></i> Adicionar Imagem ou Arquivos</button>
        </div>
      </div>
      <div class="card-body p-0">
        <div class="table-responsive">
          <table class="table m-0">
            <thead>
              <tr>
                <th></th>
              </tr>
            </thead>
            <tbody>
              @forelse($noticia->arquivos as $arquivo)
              <tr>
                <td>
                  {{ $arquivo->arquivo }}
                </td>
                <td>
                  <a href="#" class="btn btn-danger"><i class="fas fa-trash"></i> DELETAR</a>
                </td>
              </tr>
              @empty
              <p>Não possui Arquivos/Imagens.</p>
              @endforelse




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

      <form action="{{ route('noticias.file', $noticia->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        <div class="modal-body">
          <div class="row">
            <div class="col-sm-12">
              <div class="form-group">
                <label for="arquivo"> * Imagem/Documento</label>
                <input type="file" class="form-control" name="arquivo" required>
              </div>
            </div>
          </div>
          <div class="col-sm-6">
            <div class="form-group">
              <label for="arquivo">*Tipo</label>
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