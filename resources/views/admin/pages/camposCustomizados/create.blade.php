@extends('adminlte::page')

@section('adminlte_css_pre')

<!-- summernote -->

<link href="https://cdn.jsdelivr.net/npm/summernote@0.8.18/dist/summernote.min.css" rel="stylesheet">


@endsection
@section('title', 'Movimentação')

@section('content_header')
<h1> Movimetação do Produto</h1>
@stop

@section('content')
<div class="card">
    <div class="card-body">
        <form action="{{ route('camposCustomizados.store') }}" class="form" method="POST">


            @csrf
           
            <div class="row">
                <div class="col-md-6">
                    <div class="container" style="text-align: left; margin-top: 1%; margin-bottom: 1%;">

                        <div style="width: 50%;">
                            <label for="agravos"> Categoria  do Produto</label>
                            <select name="id_produto" style="margin-right: 10%;" class="select form-control" aria-hidden="true">
                                <option value="">-- Produto--</option>
                                <?php foreach ($agravos as $value) { ?>
                                    <option value="{{$value->id}}">{{ $value->title }}</option>
                                <?php } ?>
                            </select>
                        </div>
                    </div>


                </div>
        

                <div class="col-md-6" style="text-align:left;">
                    <div class="form-group" style="margin-left: 2%; margin-top: 2%;">
                        

                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-md-6">
                <div class="container" style="text-align: left; margin-top: 2%; margin-bottom: 2%;">
                    <div style="width: 50%;">
                        <label for="tipo_do_campo">Tipo de Movimentação</label>
                        <select name="tipo_do_campo"id="tipo_do_campo" style="margin-right: 10%;" class="select form-control" aria-hidden="true">
                            <option> -- SELECIONE --</option>
                            <option value="entrada">Entrata</option>
                            <option value="saida">Saida</option>
                        </select>
                    </div>
                 </div>

                 <div class="row">
                <div class="col-md-6">
                    <div class="container" style="text-align: left; margin-top: 5%; margin-bottom: 5%;">

                        <div style="width: 100%;">
                            <label for="agravos">Produto</label>
                            <select name="id_setor" id="id_setor"style="margin-right: 10%;" class="select form-control" aria-hidden="true">
                                <option value="">-- Produto--</option>
                                <?php foreach ($agravos as $value) { ?>
                                    <option value="{{$value->id}}">{{ $value->title }}</option>
                                <?php } ?>
                            </select>
                        </div>
                    </div>


                </div>
            </div>
















                 <div class="row">
                <div class="col-md-6">
                    <div class="container" style="text-align: left; margin-top: 5%; margin-bottom: 5%;">

                        <div style="width: 100%;">
                            <label for="agravos">Enviado para (setor*)</label>
                            <select name="id_setor" id="id_setor"style="margin-right: 10%;" class="select form-control" aria-hidden="true">
                                <option value="">-- Produto--</option>
                                <?php foreach ($agravos as $value) { ?>
                                    <option value="{{$value->id}}">{{ $value->title }}</option>
                                <?php } ?>
                            </select>
                        </div>
                    </div>


                </div>
            </div>

            <div class="col-md-6">
                    <div class="form-group">
                        <label>Tombamento</label>
                        <input type="text" name="tombamento" id="tombamento" class="form-control" placeholder="Tombamento">
                        dd()
                    </div>
                </div>
            </div>
                 
    </div>
</div>


<div class="form-group panel-box" style="float: left;  width:226%">
        <label class="text-bold"><b>Observações*</b></label>
        <div class="form-group">
          <input type="text" name="observacoes" id="observacoes" style="height:200px ;width:400px" />
        </div>


<div class="form-group">
    <button type="submit" class="btn btn-dark">SALVAR</button>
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