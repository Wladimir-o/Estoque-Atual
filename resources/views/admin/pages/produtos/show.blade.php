@extends('adminlte::page')

@section('title', 'Produto')

@section('content_header')
<div class="row">
    <div class="col-md-12">
        <ol class="breadcrumb float-sm-left">
            <li class="breadcrumb-item"><a href="{{ route('admin.index') }}">Home</a></li>
            <li class="breadcrumb-item active"><a href="{{ route('admin.produtos') }}"><strong>Produtos</strong></a></li>
        </ol>
    </div>
</div>
<h1>Produto</h1>
@stop

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-body table-responsive p-0" style="height: 300px;">
                <table class="table table-head-fixed">
                    <thead>
                        <tr>
                            <th>Categoria</th>
                            <th>Nome</th>
                            <th>Numero Tombamento</th>
                            <th>Descricao</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>{{ $produto->categoria ? $produto->categoria->title : '--' }}</td>
                            <td>{{ $produto->nome }}</td>
                            <td>{{ $produto->numero_tombamento }}</td>
                            <td>{{ $produto->descricao }}</td>
                        </tr>
                    </tbody>
                </table>
            </div>
            <div class="card-footer clearfix">
                <a href="{{ route('produtos.edit', $produto->id) }}" class="btn btn-warning float-right"><i class="fas fa-exclamation-circle"></i>Editar</a>
                <a href="{{ route('produtos.destroy', $produto->id) }}" class="btn btn-danger float-right"><i class="fas fa-trash"></i>Deletar</a>
            </div>
        </div>
    </div>
</div>
@endsection
