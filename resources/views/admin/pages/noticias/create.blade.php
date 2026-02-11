@extends('adminlte::page')

@section('adminlte_css_pre')

<!-- summernote -->

<link href="https://cdn.jsdelivr.net/npm/summernote@0.8.18/dist/summernote.min.css" rel="stylesheet">


@endsection
@section('title', 'Cadastrar Nova Produtos')

@section('content_header')
<h1>Cadastrar Novos Produtos </h1>
@stop

@section('content')
<div class="card">
    <div class="card-body">
        <form action="{{ route('noticias.store') }}" class="form" method="POST">
            @csrf
            <div class="row">
                <div class="col-md-6">
                    <div style="width: 100%;">
                        <label for="categoria">Infome A Categoria do Produto*</label>
                        <select name="categoria" id="categoria" style="margin-right: 10%;" class="select form-control" aria-hidden="true">
                            <option> -- SELECIONE --</option>
                            <?php foreach ($categorias as $value) { ?>
                                <option value="{{$value->id}}">{{$value->title}}</option>
                            <?php } ?>

                        </select>
                    </div>
                </div>
            </div>
          

                      
                <div class="col-md-6">
                    <div class="form-group">
                        <label>Descrição:</label>
                        <input type="text" name="text" required class="form-control" placeholder="Nome:">
               </div>
                         </div>
                    <div class="col-md-6">
                    <div class="form-group">
                        <label>Marca:</label>
                        <input type="text" name="title" required class="form-control" placeholder="Nome:">
                    </div>
                 </div>
            <div class="col-md-6">
                    <div class="form-group">
                        <label>Tombamento:</label>
                        <input type="text" name="description" required class="form-control" placeholder="Nome:">
                    </div>
                
                
            </div>
          
            </div>
            <!--   <div class="row">
                <div class="col-md-12">
                    <div class="form-group">
                        <label for="descricao">*Marca</label>
                        <textarea id="summernote" name="text"></textarea>
                    </div>/.col-->

            <div class="form-group">
                <button type="submit" class="btn btn-dark">Enviar</button>
            </div>
        </form>
        </div>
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