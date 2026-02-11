@extends('adminlte::page')

@section('title', 'Editar Categoria')

@section('content_header')
    <h1>Editar Categoria </h1>
@stop

@section('content')
    <div class="card">
    	<div class="card-body">
    		<form action="{{ route('categorias.update', $categoria->id) }}" class="form" method="POST">
    			@csrf

                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label>Título:</label>
                            <input type="text" name="title" required class="form-control" placeholder="Título:"  value="{{ $categoria->title }}">
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label>Descrição:</label>
                            <input type="text" name="description" required class="form-control" placeholder="Descrição:" value="{{ $categoria->description }}">
                        </div>
                    </div>
                </div>
                
            
                
                <div class="form-group">
                    <button type="submit" class="btn btn-dark">Enviar</button>
                </div>
	   		</form>
    	</div>
    </div>

@endsection