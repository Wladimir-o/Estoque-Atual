@extends('adminlte::page')

@section('title', 'Relatório de Movimentações')

@section('content_header')
    <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="{{ route('admin.index') }}">Home</a></li>
        <li class="breadcrumb-item"><a href="{{ route('admin.relatorios') }}">Relatórios</a></li>
        <li class="breadcrumb-item active"><strong>Movimentações</strong></li>
    </ol>

    <h1>Relatório de Movimentações</h1>
@stop

@section('content')
<div class="card">
    <div class="card-body">
        <form action="{{ route('relatorios.movimentacoes') }}" method="GET" class="mb-3">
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
                <a href="{{ route('relatorios.movimentacoes') }}" class="btn btn-secondary">Limpar</a>
            </div>
        </form>

        <div class="mb-2">
            <strong>Emitido em:</strong> {{ $emitidoEm->format('d/m/Y H:i:s') }}
        </div>
        <div class="mb-3">
            <a href="{{ route('relatorios.movimentacoes.export', $filters ?? []) }}" class="btn btn-dark">Exportar Excel</a>
        </div>

        <table class="table table-condensed">
            <thead>
                <tr>
                    <th>Data Hora Movimentação</th>
                    <th>Produto</th>
                    <th>Categoria</th>
                    <th>Número SEI</th>
                    <th>Tipo</th>
                    <th>Usuário</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($movimentacoes as $movimentacao)
                    <tr>
                        <td>{{ $movimentacao->created_at ? $movimentacao->created_at->format('d/m/Y H:i:s') : '--' }}</td>
                        <td>{{ $movimentacao->produto ? $movimentacao->produto->nome : '--' }}</td>
                        <td>{{ $movimentacao->produto && $movimentacao->produto->categoria ? $movimentacao->produto->categoria->title : '--' }}</td>
                        <td>{{ $movimentacao->numero_sei }}</td>
                        <td>
                            <span class="badge {{ $movimentacao->tipo === 'entrada' ? 'badge-success' : 'badge-danger' }}">
                                {{ $movimentacao->tipo }}
                            </span>
                        </td>
                        <td>{{ $movimentacao->user ? $movimentacao->user->name : '--' }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@stop
