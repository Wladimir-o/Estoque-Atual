@extends('adminlte::page')

@section('title', 'Usuários')

@section('content_header')
    <ol class="breadcrumb">
         <li class="breadcrumb-item"><a href="{{ route('admin.index') }}">Home</a></li>
        <li class="breadcrumb-item active"><a href="{{ route('admin.users') }}"><strong>Usuários</strong></a></li>
    </ol>
    <br>
    <h1>Usuários <a href="{{ route('users.create') }}" class="btn btn-dark"><i class="fas fa-plus-square"></i></a></h1>

@stop

@section('content')
   
       <div class="card">
        <div class="card-header">
        <form action="{{ route('users.search') }}" method="POST" class="form form-inline">
            @csrf
            <input type="text" name="filter" placeholder="Filtrar:" class="form-control" value="{{ $filters['filter'] ?? ''  }}">
            <button type="submit" class="btn btn-dark">Filtrar</button>
        </form>
        </div>
        <div class="card-body">
            <table class="table table-condensed">
                <thead>
                    <tr>
                        <th>Nome</th>
                        <th>E-mail</th>
                        <th>Tipo</th>
                        <th width="150" style="text-align: center;">Ações</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($users as $user)
                        <tr>
                            <td>
                                {{ $user->name }}
                            </td>
                             <td>
                                {{ $user->email }}
                            </td>
                            <td>
                                @if($user->tipo === 'administrador')
                                    <span class="badge badge-danger">Administrador</span>
                                @else
                                    <span class="badge badge-secondary">Operador</span>
                                @endif
                            </td>
                            <td style="text-align: center; white-space: nowrap;">
                               <!-- <a href="{{ route('users.edit', $user->id) }}" class="btn btn-warning">Editar</a>-->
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

            {!! $users->links() !!}
            @endif

        </div>
    </div>

@stop