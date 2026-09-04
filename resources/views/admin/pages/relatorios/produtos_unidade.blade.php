@extends('adminlte::page')

@section('title', 'Relatório de Produtos por Unidade')

@section('content_header')
    <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="{{ route('admin.index') }}">Home</a></li>
        <li class="breadcrumb-item"><a href="{{ route('admin.relatorios') }}">Relatórios</a></li>
        <li class="breadcrumb-item active"><strong>Produtos por Unidade</strong></li>
    </ol>

    <h1>Relatório de Produtos por Unidade</h1>
@stop

@section('content')
<div class="card">
    <div class="card-body">
        <form action="{{ route('relatorios.produtos_unidade') }}" method="GET" class="mb-3">
            <div class="row">
                <div class="col-md-3">
                    <div class="form-group">
                        <label for="data_inicio">Data inicio</label>
                        <input type="date" name="data_inicio" id="data_inicio" class="form-control" value="{{ $filters['data_inicio'] ?? '' }}">
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="form-group">
                        <label for="data_fim">Data fim</label>
                        <input type="date" name="data_fim" id="data_fim" class="form-control" value="{{ $filters['data_fim'] ?? '' }}">
                    </div>
                </div>
                <div class="col-md-2">
                    <div class="form-group">
                        <label for="id_unidade">Unidade</label>
                        <select name="id_unidade" id="id_unidade" class="form-control">
                            <option value="">Todas</option>
                            @foreach ($unidades as $unidade)
                                <option value="{{ $unidade->id }}" {{ ($filters['id_unidade'] ?? '') == $unidade->id ? 'selected' : '' }}>
                                    {{ $unidade->nome }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                </div>
                <div class="col-md-2">
                    <div class="form-group">
                        <label for="id_produto">Produto</label>
                        <select name="id_produto" id="id_produto" class="form-control">
                            <option value="">Todos</option>
                            @foreach ($produtos as $produto)
                                <option value="{{ $produto->id }}" {{ ($filters['id_produto'] ?? '') == $produto->id ? 'selected' : '' }}>
                                    {{ $produto->nome }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                </div>
                <div class="col-md-2">
                    <div class="form-group">
                        <label for="tipo">Tipo</label>
                        <select name="tipo" id="tipo" class="form-control">
                            <option value="">Todos</option>
                            <option value="entrada" {{ ($filters['tipo'] ?? '') === 'entrada' ? 'selected' : '' }}>Entrada</option>
                            <option value="saida" {{ ($filters['tipo'] ?? '') === 'saida' ? 'selected' : '' }}>Saída</option>
                        </select>
                    </div>
                </div>
            </div>
            <div>
                <button type="submit" class="btn btn-dark">Filtrar</button>
                <a href="{{ route('relatorios.produtos_unidade') }}" class="btn btn-secondary">Limpar</a>
            </div>
        </form>

        <div class="mb-2">
            <strong>Emitido em:</strong> {{ $emitidoEm->format('d/m/Y H:i:s') }}
        </div>

        <h5>Quantidade de Produtos por Unidade</h5>
        <table class="table table-condensed">
            <thead>
                <tr>
                    <th>Unidade</th>
                    <th>Total de Produtos</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($totais as $total)
                    <tr>
                        <td>{{ $total->nome }}</td>
                        <td>{{ $total->total_produtos }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        <hr>

        <h5>Listagem de Produtos por Unidade</h5>
        @foreach ($totais as $total)
            <div class="mb-3">
                <h6>{{ $total->nome }}</h6>
                <table class="table table-condensed">
                    <thead>
                        <tr>
                            <th>Produto</th>
                            <th>Número Tombamento</th>
                        </tr>
                    </thead>
                    <tbody>
                        @php
                            $produtos = $produtosPorUnidade[$total->id] ?? collect();
                        @endphp
                        @if ($produtos->count() === 0)
                            <tr>
                                <td colspan="2">Sem produtos registrados</td>
                            </tr>
                        @else
                            @foreach ($produtos as $produto)
                                <tr>
                                    <td>{{ $produto->produto_nome }}</td>
                                    <td>{{ $produto->numero_tombamento }}</td>
                                </tr>
                            @endforeach
                        @endif
                    </tbody>
                </table>
            </div>
        @endforeach
    </div>
</div>
@stop
