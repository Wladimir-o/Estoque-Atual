@extends('adminlte::page')

@section('title', 'Produtos')

@section('content_header')
<ol class="breadcrumb">
    <li class="breadcrumb-item"><a href="{{ route('admin.index') }}">Home</a></li>
    <li class="breadcrumb-item active"><a href="{{ route('admin.noticias') }}"><strong>Produto</strong></a></li>
</ol>

<h1>Produto <a href="{{ route('noticias.create') }}" class="btn btn-dark"><i class="fas fa-plus-square"></i></a></h1>

@stop

@section('content')
{{-- Message --}}
@if (Session::has('mensagem'))
<div class="alert alert-success alert-dismissible" role="alert">
    <button type="button" class="close" data-dismiss="alert">
        <i class="fa fa-times"></i>
    </button>
    {{ session('mensagem') }}
</div>
@endif


<div class="card">
    <div class="card-header">
        <form action="{{ route('noticias.search') }}" method="POST" class="form form-inline">
            @csrf
            <input type="text" name="filter" placeholder="Filtrar Por Título" class="form-control" value="{{ $filters['filter'] ?? ''  }}">
            <button type="submit" class="btn btn-dark">Filtrar</button>
        </form>
    </div>
    <div class="card-body">
        <table class="table table-condensed">
            <thead>
                <tr> 
                <th>Marca </th>
                <th>Descrição</th>
              <th>Categoria</th>
              <th>Tombamento</th>
              
            {{-- Message  <th>Descrição</th>
              <th>Marca</th>
              <th>Descrição</th>
              <th>Nome </th>
              <th>Categoria </th>
              <th>N.Serie </th>
              <th>Tag</th>--}} 
                    <th width="90" style="text-align: center;">Ações</th>
                </tr>
            </thead>
            <tbody>
                @foreach($noticias as $noticia)
                <tr>
                    <td>
                        {{ $noticia->title }}
                    </td>
                    <td>
                        {{ $noticia->text }}
                    </td>
                    <td>
                        <?php if ($noticia->nome_categoria == null) { ?>
                            <span style="font-style: italic;">Sem Categoria </span>
                        <?php } else { ?>
                            <span style="font-size: large;"> {{ $noticia->nome_categoria }} </span>
                        <?php } ?>
                    </td>
                    <td>
                        {{ $noticia->description }}
                    </td>
                    <td style="width: 50px; text-align: center;">
                        <a href="{{ route('noticia.show', $noticia->id) }}" class="btn btn-info">Visualizar</a>
                        <a href="{{ route('noticia.edit', $noticia->id) }}" class="btn btn-warning"><i class="fas fa- exclamation-circle" style="width: 10px;"></i>Editar</a>
                    </td>    
    </div>


    @endforeach
    </tbody>
    </table>
</div>
<div class="card-footer">
    @if(isset($filters))
    {!! $users->appends($filters)->links() !!}
    @else

    {!! $noticias->links() !!}
    @endif

</div>
</div>

@stop