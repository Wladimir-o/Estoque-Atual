@extends('adminlte::page')

@section('title', 'Cadastrar Movimentação')

@section('content_header')
    <h1>Cadastrar Movimentação</h1>
@stop

@section('content')
<div class="card">
    <div class="card-body">
        <form action="{{ route('movimentacoes.store') }}" class="form" method="POST">
            @csrf

            <div class="row">
                <div class="col-md-6">
                    <div class="form-group">
                        <label for="id_produto">Produto</label>
                        <select name="id_produto" id="id_produto" class="form-control" required>
                            <option value="">-- Selecione --</option>
                            @foreach ($produtos as $produto)
                                <option value="{{ $produto->id }}">{{ $produto->nome }}</option>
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
                                <option value="{{ $unidade->id }}">{{ $unidade->nome }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="col-md-3">
                    <div class="form-group">
                        <label for="tipo">Tipo</label>
                        <select name="tipo" id="tipo" class="form-control" required>
                            <option value="">-- Selecione --</option>
                            <option value="entrada">Entrada</option>
                            <option value="saida">Saída</option>
                        </select>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="form-group">
                        <label for="quantidade"><strong>Quantidade</strong></label>
                        <input type="number" name="quantidade" id="quantidade" class="form-control" min="1" step="1" required>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="form-group">
                        <label for="numero_sei">Número SEI</label>
                        <input type="text" name="numero_sei" id="numero_sei" class="form-control" required>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="form-group">
                        <label for="descricao">Descrição</label>
                        <textarea name="descricao" id="descricao" class="form-control" rows="2"></textarea>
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
