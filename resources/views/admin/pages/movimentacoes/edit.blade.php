@extends('adminlte::page')

@section('title', 'Editar Movimentacao')

@section('content_header')
    <h1>Editar Movimentacao</h1>
@stop

@section('content')
<div class="card">
    <div class="card-body">
        <form action="{{ route('movimentacoes.update', $movimentacao->id) }}" class="form" method="POST">
            @csrf

            <div class="row">
                <div class="col-md-6">
                    <div class="form-group">
                        <label for="id_produto">Produto</label>
                        <select name="id_produto" id="id_produto" class="form-control" required>
                            <option value="">-- Selecione --</option>
                            @foreach ($produtos as $produto)
                                <option value="{{ $produto->id }}" {{ $movimentacao->id_produto == $produto->id ? 'selected' : '' }}>
                                    {{ $produto->nome }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="form-group">
                        <label for="id_unidade">Unidade</label>
                        <select name="id_unidade" id="id_unidade" class="form-control" required>
                            <option value="">-- Selecione --</option>
                            @foreach ($unidades as $unidade)
                                <option value="{{ $unidade->id }}" {{ $movimentacao->id_unidade == $unidade->id ? 'selected' : '' }}>
                                    {{ $unidade->nome }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="col-md-4">
                    <div class="form-group">
                        <label for="tipo">Tipo</label>
                        <select name="tipo" id="tipo" class="form-control" required>
                            <option value="">-- Selecione --</option>
                            <option value="entrada" {{ $movimentacao->tipo === 'entrada' ? 'selected' : '' }}>Entrada</option>
                            <option value="saida" {{ $movimentacao->tipo === 'saida' ? 'selected' : '' }}>Saida</option>
                        </select>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="form-group">
                        <label for="numero_sei">Numero SEI</label>
                        <input type="text" name="numero_sei" id="numero_sei" class="form-control" value="{{ $movimentacao->numero_sei }}" required>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="form-group">
                        <label for="descricao">Descricao</label>
                        <textarea name="descricao" id="descricao" class="form-control" rows="2">{{ $movimentacao->descricao }}</textarea>
                    </div>
                </div>
            </div>

            <div class="form-group">
                <button type="submit" class="btn btn-dark">Salvar</button>
            </div>
        </form>
    </div>
</div>
@stop
