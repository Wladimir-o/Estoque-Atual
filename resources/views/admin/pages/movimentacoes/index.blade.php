@extends('adminlte::page')

@section('title', 'Movimentacoes')

@section('content_header')
    <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="{{ route('admin.index') }}">Home</a></li>
        <li class="breadcrumb-item active"><a href="{{ route('admin.movimentacoes') }}"><strong>Movimentacoes</strong></a></li>
    </ol>

    <h1>Movimentacoes <a href="{{ route('movimentacoes.create') }}" class="btn btn-dark"><i class="fas fa-plus-square"></i></a></h1>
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
                    <th>Produto</th>
                    <th>Unidade</th>
                    <th>Tipo</th>
                    <th>Numero SEI</th>
                    <th>Descricao</th>
                    <th width="200">Acoes</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($movimentacoes as $movimentacao)
                    <tr>
                        <td>{{ $movimentacao->produto ? $movimentacao->produto->nome : '--' }}</td>
                        <td>{{ $movimentacao->unidade ? $movimentacao->unidade->nome : '--' }}</td>
                        <td>{{ $movimentacao->tipo }}</td>
                        <td>{{ $movimentacao->numero_sei }}</td>
                        <td>{{ $movimentacao->descricao }}</td>
                        <td>
                            <a href="{{ route('movimentacoes.show', $movimentacao->id) }}" class="btn btn-info">Visualizar</a>
                            <a href="{{ route('movimentacoes.edit', $movimentacao->id) }}" class="btn btn-warning">Editar</a>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    <div class="card-footer">
        {!! $movimentacoes->links() !!}
    </div>
</div>
@stop
