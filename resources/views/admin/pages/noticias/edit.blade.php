@extends('adminlte::page')

@section('title', 'Editar Notícia')

<!-- summernote -->

<link href="https://cdn.jsdelivr.net/npm/summernote@0.8.18/dist/summernote.min.css" rel="stylesheet">

@section('content_header')
    <h1>Edição Produtos </h1>
@stop

@section('content')
    <div class="card">
    	<div class="card-body">
    		<form action="{{ route('noticias.update', $noticia->id) }}" class="form" method="POST">
    			@csrf

                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label>* Título:</label>
                            <input type="text" name="title" required class="form-control" placeholder="Título:"  value="{{ $noticia->title }}">
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label>* Descrição:</label>
                            <input type="text" name="description" required class="form-control" placeholder="Descrição:" value="{{ $noticia->description }}">
                        </div>
                    </div>
                </div>
                
                <div class="row">
                    <div class="col-md-12">          
                        <div class="form-group">
                        <label for="descricao">* Corpo da Notícia</label>
                            <textarea id="summernote" name="text" required >{{ $noticia->text }}</textarea>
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
@section("adminlte_js")
<!-- Summernote -->

<script src="https://cdn.jsdelivr.net/npm/summernote@0.8.18/dist/summernote.min.js"></script>
<script>
    $(document).ready(function() {
        $('#summernote').summernote();
    });
</script>

@stop