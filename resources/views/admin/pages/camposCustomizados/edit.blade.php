@extends('adminlte::page')

@section('title', 'Editar Campos Customizados')

@section('content_header')
    <h1>Movimentacao do Produto</h1>
@stop

@section('content')
<div class="card">
    <div class="card-body">
        <form action="{{ route('camposCustomizados.update', $camposCustomizado->id) }}" class="form" method="POST">
            @csrf

            <div class="row">
                <div class="col-md-6">
                    <div class="form-group" style="text-align: left; margin-top: 2%;">
                        <label for="id_agravo">Categoria do Produto</label>
                        <select name="id_agravo" id="id_agravo" class="select form-control" aria-hidden="true">
                            <option value="">-- Selecione --</option>
                            @foreach ($agravos as $agravo)
                                <option value="{{ $agravo->id }}" {{ $camposCustomizado->id_agravo == $agravo->id ? 'selected' : '' }}>
                                    {{ $agravo->title }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="form-group" style="text-align: left; margin-top: 2%;">
                        <label for="nome_campo">Nome do Produto</label>
                        <input type="text" name="nome_campo" id="nome_campo" class="form-control" placeholder="Nome do produto" value="{{ $camposCustomizado->nome_campo }}">
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="col-md-6">
                    <div class="form-group" style="text-align: left; margin-top: 2%;">
                        <label for="tipo_do_campo">Informe o Tipo do Campo Resposta</label>
                        <select name="tipo_do_campo" id="tipo_do_campo" class="select form-control" aria-hidden="true">
                            <option value="">Selecione</option>
                            <option value="opcao_unica" {{ $camposCustomizado->tipo_do_campo === 'opcao_unica' ? 'selected' : '' }}>Opcao unica</option>
                            <option value="pode_marcar_varias_opcoes" {{ $camposCustomizado->tipo_do_campo === 'pode_marcar_varias_opcoes' ? 'selected' : '' }}>Pode marcar varias opcoes</option>
                            <option value="data" {{ $camposCustomizado->tipo_do_campo === 'data' ? 'selected' : '' }}>Data</option>
                            <option value="lista" {{ $camposCustomizado->tipo_do_campo === 'lista' ? 'selected' : '' }}>Lista</option>
                            <option value="campo_aberto" {{ $camposCustomizado->tipo_do_campo === 'campo_aberto' ? 'selected' : '' }}>Campo aberto</option>
                        </select>
                    </div>
                </div>
                <div class="col-md-6" style="text-align:left;">
                    <div class="form-group" style="margin-top: 2%;">
                        <label>Ativo</label>
                        <div>
                            <input type="radio" name="obrigatorio" id="ativo_sim" value="1" {{ $camposCustomizado->obrigatorio == 1 ? 'checked' : '' }}>
                            <label class="text-bold" for="ativo_sim">Sim</label>
                            <input type="radio" name="obrigatorio" id="ativo_nao" value="0" {{ $camposCustomizado->obrigatorio == 0 ? 'checked' : '' }}>
                            <label for="ativo_nao">Nao</label>
                        </div>
                    </div>
                </div>
            </div>

            <div class="form-group" style="text-align: left; margin-top: 2%;">
                <label for="opcoes_resposta">Opcoes de Resposta</label>
                <input type="text" name="opcoes_resposta" id="opcoes_resposta" class="form-control" placeholder="Opcoes de resposta" value="{{ $camposCustomizado->opcoes_resposta }}">
            </div>

            <div class="form-group">
                <button type="submit" class="btn btn-dark">Salvar</button>
            </div>
        </form>
    </div>
</div>
@endsection

@section("adminlte_js")
<script>
    $(document).ready(function() {
        $('#summernote').summernote();
    });
</script>
@stop