@extends('adminlte::page')

@section('title', 'Movimentação')

@section('content_header')
<div class="row">
    <div class="col-md-12">
        <ol class="breadcrumb float-sm-left">
            <li class="breadcrumb-item"><a href="{{ route('admin.index') }}">Home</a></li>
            <li class="breadcrumb-item active"><a href="{{ route('admin.movimentacoes') }}"><strong>Movimentações</strong></a></li>
        </ol>
    </div>
</div>
<h1>Movimentação</h1>
@stop

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-body table-responsive p-0" style="height: 300px;">
                <table class="table table-head-fixed">
                    <thead>
                        <tr>
                            <th>Produto</th>
                            <th>Unidade</th>
                            <th>Tipo</th>
                            <th>Quantidade</th>
                            <th>Número SEI</th>
                            <th>Descrição</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>{{ $movimentacao->produto ? $movimentacao->produto->nome : '--' }}</td>
                            <td>{{ $movimentacao->unidade ? $movimentacao->unidade->nome : '--' }}</td>
                            <td>{{ $movimentacao->tipo }}</td>
                            <td>{{ $movimentacao->quantidade }}</td>
                            <td>{{ $movimentacao->numero_sei }}</td>
                            <td>{{ $movimentacao->descricao }}</td>
                        </tr>
                    </tbody>
                </table>
            </div>
            <div class="card-footer clearfix">
                <a href="{{ route('movimentacoes.edit', $movimentacao->id) }}" class="btn btn-warning float-right"><i class="fas fa-exclamation-circle"></i>Editar</a>
                <a href="{{ route('movimentacoes.destroy', $movimentacao->id) }}" class="btn btn-danger float-right"><i class="fas fa-trash"></i>Deletar</a>
            </div>
        </div>
    </div>
</div>
@endsection
