@extends('adminlte::page')

@section('title', 'Unidade')

@section('content_header')
<div class="row">
    <div class="col-md-12">
        <ol class="breadcrumb float-sm-left">
            <li class="breadcrumb-item"><a href="{{ route('admin.index') }}">Home</a></li>
            <li class="breadcrumb-item active"><a href="{{ route('admin.unidades') }}"><strong>Unidades</strong></a></li>
        </ol>
    </div>
</div>
<h1>Unidade</h1>
@stop

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-body table-responsive p-0" style="height: 300px;">
                <table class="table table-head-fixed">
                    <thead>
                        <tr>
                            <th>Nome</th>
                            <th>Ativo</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>{{ $unidade->nome }}</td>
                            <td>{{ $unidade->ativo == 1 ? 'Sim' : 'Não' }}</td>
                        </tr>
                    </tbody>
                </table>
            </div>
            <div class="card-footer clearfix">
                <a href="{{ route('unidades.edit', $unidade->id) }}" class="btn btn-warning float-right"><i class="fas fa-exclamation-circle"></i>Editar</a>
                <a href="{{ route('unidades.destroy', $unidade->id) }}" class="btn btn-danger float-right"><i class="fas fa-trash"></i>Deletar</a>
            </div>
        </div>
    </div>
</div>
@endsection
