@extends('adminlte::page')

@section('title', 'Movimentacao')

@section('content_header')
<div class="row">
    <div class="col-md-12">
        <ol class="breadcrumb float-sm-left">
            <li class="breadcrumb-item"><a href="{{ route('admin.index') }}">Home</a></li>
            <li class="breadcrumb-item active"><a href="{{ route('admin.camposCustomizados') }}"><strong>Movimentacao do Produto</strong></a></li>
        </ol>
    </div>
</div>
<h1>Movimentacao do Produto</h1>
@stop

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-body table-responsive p-0" style="height: 300px;">
                <table class="table table-head-fixed">
                    <thead>
                        <tr>
                            <th>Nome Campo</th>
                            <th>Categoria</th>
                            <th>Tipo do Campo</th>
                            <th>Descricao</th>
                            <th>Ativo</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>{{ $camposCustomizados->nome_campo }}</td>
                            <td>{{ $camposCustomizados->title }}</td>
                            <td>{{ $camposCustomizados->tipo_do_campo }}</td>
                            <td>{{ $camposCustomizados->opcoes_resposta }}</td>
                            <td>{{ $camposCustomizados->obrigatorio == 1 ? 'Sim' : 'Nao' }}</td>
                        </tr>
                    </tbody>
                </table>
            </div>
            <div class="card-footer clearfix">
                <a href="{{ route('camposCustomizados.edit', $camposCustomizados->id) }}" class="btn btn-warning float-right"><i class="fas fa-exclamation-circle"></i>Editar</a>
                <a href="{{ route('camposCustomizados.destroy', $camposCustomizados->id) }}" class="btn btn-danger float-right"><i class="fas fa-trash"></i>Deletar</a>
            </div>
        </div>
    </div>
</div>
@endsection