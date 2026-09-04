@extends('adminlte::page')

@section('title', "Permissões do usuário {$user->name}")

@section('content_header')
<div class="row">
      <div class="col-md-12">
        <ol class="breadcrumb float-sm-left">
          <li class="breadcrumb-item"><a href="{{ route('index') }}"><i class="fas fa-home"></i></a></li>
          <li class="breadcrumb-item"><a href="{{ route('admin.index') }}"><strong>DASHBOARD</strong></a></li>
          <li class="breadcrumb-item"><a href="{{ route('admin.users') }}"><strong>LISTAGEM DE USUÁRIOS</strong></a></li>
          <li class="breadcrumb-item">PERMISSÕES DO USUÁRIO <strong>{{$user->name}}</strong></li>
        </ol>
      </div>
    </div>
<br>



   
    <a href="{{ route('users.roles.available', $user->id) }}" class="btn btn-dark">ADD NOVA PERMISSÃO</a>

@stop

@section('content')
    <div class="card">
        <div class="card-body">
            <table class="table table-condensed">
                <thead>
                    <tr>
                        <th>Nome</th>
                        <th width="140" style="text-align: center;">Ações</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($roles as $role)
                        <tr>
                            <td>
                                {{ $role->name }}
                            </td>
                            <td style="text-align: center; white-space: nowrap;">
                                <a href="{{ route('users.role.detach', [$user->id, $role->id]) }}" class="btn btn-sm btn-danger">DESVINCULAR</a>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <div class="card-footer">
            @if (isset($filters))
                {!! $roles->appends($filters)->links() !!}
            @else
                {!! $roles->links() !!}
            @endif
        </div>
    </div>
@stop
