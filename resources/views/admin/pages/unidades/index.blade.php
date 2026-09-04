@extends('adminlte::page')

@section('title', 'Unidades')

@section('content_header')
    <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="{{ route('admin.index') }}">Home</a></li>
        <li class="breadcrumb-item active"><a href="{{ route('admin.unidades') }}"><strong>Unidades</strong></a></li>
    </ol>

    <h1>Unidades <a href="{{ route('unidades.create') }}" class="btn btn-dark"><i class="fas fa-plus-square"></i></a></h1>
@stop

@section('content')
@if (Session::has('mensagem'))
    <div class="alert alert-success alert-dismissible" role="alert">
        <button type="button" class="close" data-dismiss="alert">
            <i class="fa fa-times"></i>
        </button>
        {{ session('mensagem') }}
    </div>
@endif

<div class="card">
    <div class="card-body">
        <table class="table table-condensed">
            <thead>
                <tr>
                    <th>Nome</th>
                    <th>Ativo</th>
                    <th width="170" style="text-align: center;">Ações</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($unidades as $unidade)
                    <tr>
                        <td>{{ $unidade->nome }}</td>
                        <td>{{ $unidade->ativo == 1 ? 'Sim' : 'Não' }}</td>
                        <td style="text-align: center; white-space: nowrap;">
                            <a href="{{ route('unidades.show', $unidade->id) }}" class="btn btn-sm btn-info">Visualizar</a>
                            <a href="{{ route('unidades.edit', $unidade->id) }}" class="btn btn-sm btn-warning">Editar</a>
                            <a href="{{ route('unidades.destroy', $unidade->id) }}" class="btn btn-sm btn-danger" onclick="return confirm('Tem certeza que deseja excluir esta unidade? Essa ação não poderá ser desfeita.')">Excluir</a>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    <div class="card-footer">
        {!! $unidades->links() !!}
    </div>
</div>
@stop
