@extends('adminlte::page')

@section('adminlte_css_pre')

<!-- summernote -->

<link href="https://cdn.jsdelivr.net/npm/summernote@0.8.18/dist/summernote.min.css" rel="stylesheet">


    @endsection
    @section('title', 'Cadastrar Nova Agravo')

    @section('content_header')
    <h1>Cadastrar Novo Agravo </h1>
    @stop

    @section('content')
    <div class="card">
        <div class="card-body">
            <form action="{{ route('agravos.store') }}" class="form" method="POST">


                @csrf


                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label>* Título:</label>
                            <input type="text" name="title" required class="form-control" placeholder="Nome:">
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group">
                            <label>* Descrição:</label>
                            <input type="text" name="description" class="form-control" placeholder="Nome:">


                            <div class="form-group"  class="col-md-6">
                            <label>ATIVO</label><br>
                            <input type="radio" name="ativo" id="true" value="1" checked>
                            <label class="text-bold" for="sim">True</label>
                            <input type="radio" name="ativo" id="false" value="0">
                            <label for="Não">False</label>

                          

                           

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