@extends('adminlte::page')

@section('title', 'Produtos')

@section('content_header')
    <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="{{ route('admin.index') }}">Home</a></li>
        <li class="breadcrumb-item active"><a href="{{ route('admin.produtos') }}"><strong>Produtos</strong></a></li>
    </ol>

    <h1>Produtos <a href="{{ route('produtos.create') }}" class="btn btn-dark"><i class="fas fa-plus-square"></i></a></h1>
@stop

@section('content')
@if (Session::has('mensagem'))
    <div class="alert alert-success alert-dismissible" role="alert">
        <button type="button" class="close" data-dismiss="alert">
            <i class="fa fa-times"></i>
        </button>
        {{ session('mensagem') }}
    </div>
@endif

<div class="card">
    <div class="card-body">
        <table class="table table-condensed">
            <thead>
                <tr>
                    <th>Categoria</th>
                    <th>Nome</th>
                    <th>Número Tombamento</th>
                    <th>Descrição</th>
                    <th width="170" style="text-align: center;">Ações</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($produtos as $produto)
                    <tr>
                        <td>{{ $produto->categoria ? $produto->categoria->title : '--' }}</td>
                        <td>{{ $produto->nome }}</td>
                        <td>{{ $produto->numero_tombamento }}</td>
                        <td>{{ $produto->descricao }}</td>
                        <td style="text-align: center; white-space: nowrap;">
                            <a href="{{ route('produtos.show', $produto->id) }}" class="btn btn-sm btn-info">Visualizar</a>
                            <a href="{{ route('produtos.edit', $produto->id) }}" class="btn btn-sm btn-warning">Editar</a>
                            <a href="{{ route('produtos.destroy', $produto->id) }}" class="btn btn-sm btn-danger" onclick="return confirm('Tem certeza que deseja excluir este produto? Essa ação não poderá ser desfeita.')">Excluir</a>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    <div class="card-footer">
        {!! $produtos->links() !!}
    </div>
</div>
@stop
