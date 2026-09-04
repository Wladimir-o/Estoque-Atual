@extends('adminlte::page')

@section('title', 'Categorias')

@section('content_header')
    <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="{{ route('admin.index') }}">Home</a></li>
        <li class="breadcrumb-item active"><a href="{{ route('admin.categorias') }}"><strong>Categorias</strong></a></li>
    </ol>

    <h1>Categorias <a href="{{ route('categorias.create') }}" class="btn btn-dark"><i class="fas fa-plus-square"></i></a></h1>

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
        <form action="{{ route('categorias.search') }}" method="POST" class="form form-inline">
            @csrf
            <input type="text" name="filter" placeholder="Filtrar Por Título" class="form-control" value="{{ $filters['filter'] ?? ''  }}">
            <button type="submit" class="btn btn-dark">Filtrar</button>
        </form>
        </div>
        <div class="card-body">
            <table class="table table-condensed">
                <thead>
                    <tr>
                        <th>Título</th>
                        <th>Descrição</th>
                        <th width="170" style="text-align: center;">Ações</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($categorias as $categoria)
                        <tr>
                            <td>
                                {{ $categoria->title }}
                            </td>
                             <td>
                                {{ $categoria->description }}
                            </td>
                       
                            <td style="text-align: center; white-space: nowrap;">
                                <a href="{{ route('categorias.show', $categoria->id) }}" class="btn btn-sm btn-info">Visualizar</a>
                                <a href="{{ route('categorias.edit', $categoria->id) }}" class="btn btn-sm btn-warning">Editar</a>
                                <a href="{{ route('categoria.destroy', $categoria->id) }}" class="btn btn-sm btn-danger" onclick="return confirm('Tem certeza que deseja excluir esta categoria? Essa ação não poderá ser desfeita.')">Excluir</a>
                            </td>
                        </tr>
                    @endforeach    
                </tbody>
            </table>
        </div>
        <div class="card-footer">
            @if(isset($filters))
                {!! $users->appends($filters)->links() !!}
            @else

            {!! $categorias->links() !!}
            @endif

        </div>
    </div>

@stop