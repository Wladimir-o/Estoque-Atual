@extends('adminlte::page')

@section('title', 'Respostas')

@section('content_header')
<ol class="breadcrumb">
    <li class="breadcrumb-item"><a href="{{ route('lista_resposta') }}">Home</a></li>
    <li class="breadcrumb-item active"><a href="{{ route('lista_resposta') }}"><strong>Respostas</strong></a></li>
</ol>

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
<input type="text" name="filter" placeholder="Filtrar:" class="form-control" value="{{ $filters['filter'] ?? ''  }}">
<button type="submit" class="btn btn-dark">Filtrar</button>
@endif

<div class="card">
    <div class="card-header">
        <form action="{{ route('lista_resposta') }}" method="POST" class="form form-inline">
            @csrf
        </form>
    </div>

<!-- Inicio do filtro dos Agravos -->
    <div class="card">
        <div class="card-header">
            <form action="{{ route('lista_resposta') }}" method="POST" class="form form-inline">
                @csrf
                <input type="text" name="filter" placeholder="Filtrar Por Produtos" class="form-control" value="{{ $filters['filter'] ?? ''  }}">
                <button type="submit" class="btn btn-dark" style="margin-left: 10px;">Filtrar</button>
            </form>
        </div>


        <div class="card-body">
            <table class="table table-condensed">
                <thead>
                    <tr>
                        <th>Itens</th>
                        <th width="200">Nome</th>
                        <th>Data de Cadastro</th>
                        <th width="20">Data de Saida</th>
                       
                        
                    </tr>
                </thead>
                <tbody>
                    @foreach($listarespostas as $listaresposta)
                    <tr>
                        <td>
                            {{$listaresposta->nome_agravo}}
                        </td>
                        <td>
                            {{ $listaresposta->nome }}
                        </td>
                        <td>
                            {{ $listaresposta->created_at ->format('d/m/Y ')}}
                        </td>

                        

                        <!--                             
                            <td>
                                {{ $listaresposta->gestante }}
                            </td>
                            
                             
                            <td>
                                {{ ($listaresposta->ativo == 1) ? "true": "false" }}
                            </td> -->

                        <td style="width: 10px;">


                            <a href="{{ route('lista_respostas.show', $listaresposta->id) }}" class="btn btn-warning">Formulário Itens</a>
                        </td>
                    </tr>

                    @endforeach

                </tbody>
            </table>

            <div class="col-lg-12">
                <a class="btn btn-default" style="margin-right: 35px;" href="{{ $listarespostas->previousPageUrl() }}"><- Pagina Anterior </a>

                        <a class="btn btn-default" href="{{ $listarespostas->nextPageUrl() }}">Próxima Pagina -></a>

                        <span style="margin-left: 40px;"> Pg Atual : {{$listarespostas->currentPage()}} </span>
                        <span style="margin-left: 40px;"> Total : {{$listarespostas->total()}} </span>
            </div>


        </div>

    </div>

    @stop