@extends('adminlte::page')

@section('title', 'Editar Agravos')

@section('content_header')
    <h1>Editar Agravos </h1>
@stop

@section('content')
    <div class="card">
    	<div class="card-body">
    		<form action="{{route('agravos.update', $agravo->id) }}" class="form" method="POST">
    			@csrf

                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label>Título:</label>
                            <input type="text" name="title" required class="form-control" placeholder="Título:"  value="{{ $agravo->title }}">
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label>Descrição:</label>
                            <input type="text" name="description" class="form-control" placeholder="Descrição:" value="{{ $agravo->description }}">

                            
                            <div class="form-group"  class="col-md-6">
                            <label>ATIVO</label><br>
                            <input type="radio" name="ativo" id="true" value="1" checked>
                            <label class="text-bold" for="sim">Sim</label>
                            <input type="radio" name="ativo" id="false" value="0">
                            <label for="Não">Não</label>

                        </div>
                    </div>
                </div>
                
            
                
                <div class="form-group" >
                    <button type="submit" class="btn btn-dark">Enviar</button>
                </div>
	   		</form>
    	</div>
    </div>

@endsection