@extends('adminlte::page')

@section('title', 'Cadastrar Novo Usuário')

@section('content_header')
    <h1>Cadastrar Novo Usuário </h1>
@stop

@section('content')
    <div class="card">
    	<div class="card-body">
    		<form action="{{ route('users.store') }}" class="form" method="POST">
    			@csrf


                <div class="form-group">
                    <label>Nome:</label>
                    <input type="text" name="name" required class="form-control" placeholder="Nome:">
                </div>

                <div class="form-group">
                    <label>E-mail:</label>
                    <input type="email" name="email" required class="form-control" placeholder="E-mail:" >
                </div>

                <div class="form-group">
                    <label>Senha:</label>
                    <input type="password" name="password" required class="form-control" placeholder="senha:">
                </div>
                <div class="form-group">
                    <label>Tipo de Usuário:</label>
                    <select name="tipo" class="form-control" required>
                        <option value="administrador">Administrador</option>
                        <option value="operador">Operador</option>
                    </select>
                </div>
                <div class="form-group">
                    <button type="submit" class="btn btn-dark">Enviar</button>
                </div>
	   		</form>
    	</div>
    </div>

@endsection