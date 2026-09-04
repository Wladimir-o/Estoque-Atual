@extends('adminlte::page')

@section('title', 'Movimentação')

@section('content_header')
<ol class="breadcrumb">
    <li class="breadcrumb-item"><a href="{{ route('admin.index') }}">Home</a></li>
    <li class="breadcrumb-item active"><a href="{{ route('admin.camposCustomizados') }}"><strong>Movimentações </strong></a></li>
</ol>

<h1>Movimentação do Produto<a href="{{ route('camposCustomizados.create') }}" class="btn btn-dark"><i class="fas fa-plus-square"></i></a></h1>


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
        <form action="{{ route('camposCustomizados.search') }}" method="POST" class="form form-inline">
            @csrf
            <input type="text" name="filter" placeholder="Filtrar por categoria" class="form-control" value="{{ $filters['filter'] ?? ''  }}">
            <button type="submit" class="btn btn-dark">Filtrar</button>
        </form>
    </div>
    <div class="card-body">
        <table class="table table-condensed">
            <thead>
                <tr>
                    <th>Categoria</th>
                    <th>Nome Campo</th>
                    <th>Tipo do Campo</th>
                    <th>Descrição</th>
                    <th>Ativo</th>
                    <th width="120" style="text-align: center;">Ações</th>
                </tr>
            </thead>
            <tbody>
                @foreach($camposCustomizados as $valor)
                <tr>
                    <td>
                        {{ $valor->title }}
                    </td>
                    <td>
                        {{ $valor->nome_campo }}
                    </td>
                    <td>
                        {{ $valor->tipo_do_campo }}
                    </td>
                    <td>
                        {{ $valor->opcoes_resposta }}
                    </td>
                    <td style="width: 40%;">
                        {{ $valor->obrigatorio == 1 ? 'Sim' : 'Não' }}
                    </td>
                    <td style="text-align: center; white-space: nowrap;">
                        <a href="{{ route('camposCustomizados.show', $valor->id) }}" class="btn btn-sm btn-warning">Detalhes</a>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    @stop