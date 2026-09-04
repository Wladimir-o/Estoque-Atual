@extends('adminlte::page')

@section('title', 'Entradas e Saidas por Produto')

@section('content_header')
    <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="{{ route('admin.index') }}">Home</a></li>
        <li class="breadcrumb-item"><a href="{{ route('admin.relatorios') }}">Relatórios</a></li>
        <li class="breadcrumb-item active"><strong>Entradas e Saidas por Produto</strong></li>
    </ol>

    <h1>Relatório de Entradas e Saídas por Produto</h1>
@stop

@section('content')
<div class="card">
    <div class="card-body">
        <form action="{{ route('relatorios.entradas_saidas_produto') }}" method="GET" class="mb-3">
            <div class="row">
                <div class="col-md-4">
                    <div class="form-group">
                        <label for="id_produto">Produto</label>
                        <select name="id_produto" id="id_produto" class="form-control" required>
                            <option value="">-- Selecione um produto --</option>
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
                        <label for="data_inicio">Data inicio</label>
                        <input type="date" name="data_inicio" id="data_inicio" class="form-control" value="{{ $filters['data_inicio'] ?? '' }}">
                    </div>
                </div>
                <div class="col-md-2">
                    <div class="form-group">
                        <label for="data_fim">Data fim</label>
                        <input type="date" name="data_fim" id="data_fim" class="form-control" value="{{ $filters['data_fim'] ?? '' }}">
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
                <a href="{{ route('relatorios.entradas_saidas_produto') }}" class="btn btn-secondary">Limpar</a>
            </div>
        </form>

        <div class="mb-2">
            <strong>Emitido em:</strong> {{ $emitidoEm->format('d/m/Y H:i:s') }}
        </div>

        @if (empty($filters['id_produto']))
            <div class="alert alert-info">Selecione um produto para visualizar as entradas e saidas.</div>
        @else
            <div class="row mb-3">
                <div class="col-md-3">
                    <div class="info-box">
                        <span class="info-box-icon bg-success"><i class="fas fa-arrow-down"></i></span>
                        <div class="info-box-content">
                            <span class="info-box-text">Total de Entradas</span>
                            <span class="info-box-number">{{ $totalEntradas }}</span>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="info-box">
                        <span class="info-box-icon bg-danger"><i class="fas fa-arrow-up"></i></span>
                        <div class="info-box-content">
                            <span class="info-box-text">Total de Saidas</span>
                            <span class="info-box-number">{{ $totalSaidas }}</span>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="info-box">
                        <span class="info-box-icon bg-primary"><i class="fas fa-balance-scale"></i></span>
                        <div class="info-box-content">
                            <span class="info-box-text">Saldo</span>
                            <span class="info-box-number">{{ $totalEntradas - $totalSaidas }}</span>
                        </div>
                    </div>
                </div>
            </div>

            <h5>Movimentações</h5>
            <table class="table table-condensed">
                <thead>
                    <tr>
                        <th>Data Hora</th>
                        <th>Unidade</th>
                        <th>Tipo</th>
                        <th>Quantidade</th>
                        <th>Número SEI</th>
                        <th>Usuário</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($movimentacoes as $movimentacao)
                        <tr>
                            <td>{{ $movimentacao->created_at ? $movimentacao->created_at->format('d/m/Y H:i:s') : '--' }}</td>
                            <td>{{ $movimentacao->unidade ? $movimentacao->unidade->nome : '--' }}</td>
                            <td>
                                @if ($movimentacao->tipo === 'entrada')
                                    <span class="badge badge-success">Entrada</span>
                                @else
                                    <span class="badge badge-danger">Saída</span>
                                @endif
                            </td>
                            <td>{{ $movimentacao->quantidade }}</td>
                            <td>{{ $movimentacao->numero_sei }}</td>
                            <td>{{ $movimentacao->user ? $movimentacao->user->name : '--' }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center">Nenhuma movimentação encontrada para este produto.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        @endif
    </div>
</div>
@stop
