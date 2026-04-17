@extends('adminlte::page')

@section('title', 'Relatorios')

@section('content_header')
    <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="{{ route('admin.index') }}">Home</a></li>
        <li class="breadcrumb-item active"><strong>Relatorios</strong></li>
    </ol>

    <h1>Relatorios</h1>
@stop

@section('content')
<div class="card">
    <div class="card-body">
        <ul>
            <li><a href="{{ route('relatorios.movimentacoes') }}">Relatorio de Movimentacoes</a></li>
            <li><a href="{{ route('relatorios.produtos_unidade') }}">Relatorio de Produtos por Unidade</a></li>
        </ul>
    </div>
</div>
@stop
