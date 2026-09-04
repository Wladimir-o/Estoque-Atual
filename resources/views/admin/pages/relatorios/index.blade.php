@extends('adminlte::page')

@section('title', 'Relatórios')

@section('content_header')
    <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="{{ route('admin.index') }}">Home</a></li>
        <li class="breadcrumb-item active"><strong>Relatórios</strong></li>
    </ol>

    <h1>Relatórios</h1>
@stop

@section('content')
<div class="card">
    <div class="card-body">
        <ul>
            <li><a href="{{ route('relatorios.movimentacoes') }}">Relatório de Movimentações</a></li>
            <li><a href="{{ route('relatorios.produtos_unidade') }}">Relatório de Produtos por Unidade</a></li>
            <li><a href="{{ route('relatorios.entradas_saidas_produto') }}">Relatório de Entradas e Saídas por Produto</a></li>
        </ul>
    </div>
</div>
@stop
