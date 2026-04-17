@extends('adminlte::page')

@section('title', 'Editar Unidade')

@section('content_header')
    <h1>Editar Unidade</h1>
@stop

@section('content')
<div class="card">
    <div class="card-body">
        <form action="{{ route('unidades.update', $unidade->id) }}" class="form" method="POST">
            @csrf

            <div class="row">
                <div class="col-md-6">
                    <div class="form-group">
                        <label for="nome">Nome</label>
                        <input type="text" name="nome" id="nome" class="form-control" value="{{ $unidade->nome }}" required>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="form-group">
                        <label>Ativo</label>
                        <div>
                            <input type="radio" name="ativo" id="ativo_sim" value="1" {{ $unidade->ativo == 1 ? 'checked' : '' }}>
                            <label for="ativo_sim">Sim</label>
                            <input type="radio" name="ativo" id="ativo_nao" value="0" {{ $unidade->ativo == 0 ? 'checked' : '' }}>
                            <label for="ativo_nao">Nao</label>
                        </div>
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
