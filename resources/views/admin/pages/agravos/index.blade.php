@extends('adminlte::page')

@section('title', 'Produtos')

@section('content_header')
    <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="{{ route('admin.index') }}">Home</a></li>
        <li class="breadcrumb-item active"><a href="{{ route('admin.agravos') }}"><strong>Produtos</strong></a></li>
    </ol>

    <h1>Produtos <a href="{{ route('agravos.create') }}" class="btn btn-dark"><i class="fas fa-plus-square"></i></a></h1>

@stop

@section('content')
{{-- Message --}}
@if (Session::has('mensagem'))
    <div class="alert alert-success alert-dismissible" role="alert">
        <button type="button" class="close" data-dismiss="alert">
            <i class="fa fa-times"></i>
        </button>
        {{ session('mensagem') }}
    </div>
@endif

       <div class="card">
        <div class="card-header">
        <form action="{{ route('agravos.search') }}" method="POST" class="form form-inline">
            @csrf
            <input type="text" name="filter" placeholder="Filtrar Por Título" class="form-control" value="{{ $filters['filter'] ?? ''  }}">
            <button type="submit" class="btn btn-dark">Filtrar</button>
        </form>
        </div>
        <div class="card-body">
            <table class="table table-condensed">
                <thead>
                    <tr>
                        <th>Título</th>
                        <th width="690">Descrição</th>
                        <th>Ativo</th>
                        <th width="120" style="text-align: center;">Ações</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($agravos as $agravo)
                        <tr>
                            <td>
                                {{ $agravo->title }}
                            </td>
                             <td>
                                {{ $agravo->description }}
                            </td> 
                            
                            <td>
                                {{ ($agravo->ativo==1) ? "Sim" : "Não" }}
                            </td>
                       
                            <td style="text-align: center; white-space: nowrap;">
                                <a href="{{ route('agravos.show', $agravo->id) }}" class="btn btn-sm btn-warning">Detalhes</a>
                            </td>
                        </tr>
                    @endforeach    
                </tbody>
            </table>
        </div>
        <div class="card-footer">
            @if(isset($filters))
                {!! $users->appends($filters)->links() !!}
            @else

            {!! $agravos->links() !!}
            @endif

            <div class="modal -body">
            "cadastro Realizado com Sucesso"
          </div>
        </div>
    </div>

@stop