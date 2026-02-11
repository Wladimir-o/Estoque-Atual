@extends('adminlte::page')

@section('title', 'Editar CamposCustomizados')

@section('content_header')
    <h1> Movimetação do Produto </h1>
@stop

@section('content')
    <div class="card">
    	<div class="card-body">
    		<form action="{{route('camposCustomizados.update', $camposCustomizado->id) }}" class="form" method="POST">
            @csrf
            <div class="row">
            <div class="col-md-6">
            <div style="width: 100%; margin-bottom: 4%;">
               <label for="agravos">Categoria do Produto:</label>
                    <select name="id_agravo" style="margin-right: 10%;" class="select form-control" aria-hidden="true">
                         <option value="" >-- Selec. o Agravo --</option>
                             <?php foreach ($agravos as $value) { ?>
                                  <option value="{{$value->id}}" 
                                  <?php 
                                     if($camposCustomizado->id_agravo == $value->id){
                                        echo "selected";
                                     }
                                  ?>
                                  >{{ $value->title }}</option>
                            <?php } ?>   
                    </select>
            </div> 
           </div>   
            </div>
                  <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label>Nome Produto:</label>
                            <input type="text" name="nome_campo" required class="form-control" placeholder="nome_campo:" value="<?php
                            echo $camposCustomizado->nome_campo; ?>">
                        </div>
                    </div>
                    <div class="col-md-6" style="text-align:left;">
                        <div class="form-group" style="margin-left: 9%; margin-top: 2%;">
                            <label>Ativo:</label>
                            
                            <div class="form-group"  class="col-md-6">
                            <input type="radio" name="obrigatorio" id="true" value="1" checked>
                            <label class="text-bold" for="sim">Sim</label>
                            <input type="radio" name="obrigatorio" id="false" value="0">
                            <label for="Não">Não</label>
                           

                        </div>
                    </div>
                </div>
                </div>
                <div class="row">
                <div class="col-md-6">
                
                <div style="width: 100%;">
                            <label for="tipo_do_campo">Infome o Tipo do Campo Resposta</label>
                             
                            <?php 
                            $marcado_opcao_unica = false;
                            $marcado_pode_marcar_varias_opcoes = false;
                            $marcado_data = false;
                            $marcado_lista = false;
                            $marcado_campo_aberto = false;

                            if($camposCustomizado->tipo_do_campo == "opcao_unica"){
                                $marcado_opcao_unica = "selected";
                            }elseif($camposCustomizado->tipo_do_campo == "lista"){
                                $marcado_lista = "selected";
                            }elseif($camposCustomizado->tipo_do_campo == "pode_marcar_varias_opcoes"){
                                $marcado_pode_marcar_varias_opcoes = "selected";
                            }elseif($camposCustomizado->tipo_do_campo == "data"){
                                $marcado_data = "selected";
                            }elseif($camposCustomizado->tipo_do_campo == "campo_aberto"){
                                $marcado_campo_aberto = "selected";
                            }

                            ?>
                            <select name="tipo_do_campo" style="margin-right: 10%;" class="select form-control" aria-hidden="true">
                            <option value="" > Selecione </option>
                             <option value="opcao_unica" {{$marcado_opcao_unica}} >Opção única</option>
                             <option value="pode_marcar_varias_opcoes" {{$marcado_pode_marcar_varias_opcoes}} >Pode marcar várias opções</option>
                             <option value="data" {{$marcado_data}} >Data</option>
                             <option value="lista" {{$marcado_lista}} >Lista</option>
                             <option value="campo_aberto" {{$marcado_campo_aberto}} >Campo Aberto</option> 
                            </select>

                         </div>
                       
                  </div>
                
                <div class="col-md-6">
                        <div class="form-group">
                            <label>Opções Resposta:</label>
                            <input type="text" name="opcoes_resposta" id="opcoes_resposta" required class="form-control" placeholder="Opeções de Resposta..." value="{{$camposCustomizado->opcoes_resposta}}">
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

     <script src="https://cdn.jsdelivr.net/npm/summernote@0.8.18/dist/summernote.min.js"></script>
    <script>
        $(document).ready(function() {
            $('#summernote').summernote();
        });
    </script>

    @stop