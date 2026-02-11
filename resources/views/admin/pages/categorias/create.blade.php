@extends('adminlte::page')

@section('adminlte_css_pre')

<!-- summernote -->

<link href="https://cdn.jsdelivr.net/npm/summernote@0.8.18/dist/summernote.min.css" rel="stylesheet">


    @endsection
    @section('title', 'Cadastrar Nova Categoria')

    @section('content_header')
    <h1>Cadastrar Nova Categoria </h1>
    @stop

    @section('content')
    <div class="card">
        <div class="card-body">
            <form action="{{ route('categorias.store') }}" class="form" method="POST">
                @csrf

                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label>* Título:</label>
                            <input type="text" name="title" required class="form-control" placeholder="Nome:">
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label>* Descrição:</label>
                            <input type="text" name="description" required class="form-control" placeholder="Nome:">
                        </div>
                    </div>
                </div>


        </div>
    </div>


    <!-- /.col-->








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