@extends('adminlte::page')

@section('title', "Respostas")

@section('content_header')
<style type="text/css">
    .text-bold {
        nt-weight: bold;
    }

    .p anel-box {

        padding: 20px;
        border-color: gray;
        border-style: solid;
        border-radius: 7px;
        border-width: 2px;
        padding: 10px;
        border: #b8c9dc 1px solid;
    }

    .fieldset {
        color: black;
        padding: 0.5px;
        border: 1px;
        width: initial;
        font-size: 16px;
        font-weight: bold;
        padding: 3px;
        border: green 1px solid;
    }

    .form-group label b {
        color: #616161;
    }

    label {
        color: #3282F6;
    }

    #deslocar {
        margin: 25px
    }

    .li {
        border-radius: 50px;
    }

    h3 {
        margin: 15px;
        color: orange;
    }

    .text-input {
        width: 300px
    }
</style>

<div class="row">
    <div class="col-md-12">
        <ol class="breadcrumb float-sm-left">
            <li class="breadcrumb-item"><a href="{{ route('admin.index') }}">Home</a></li>
            <li class="breadcrumb-item active"><a href="{{ route('lista_resposta') }}"><strong>Respostas</strong></a>
            </li>
        </ol>
    </div>
</div>

@stop
<?php // dd($respostas_dinamicas);
?>
@section('content')
<!--     INICIO DADOS PESSOAIS -->
<h4>Formulário Respondido em : <b>{{ date_format($lista_resposta->created_at, 'd/m/Y H:i')  }}</b> </h4>
<div class="form-group" style="text-align: left; margin-top: 30px; border-top: 3px solid rgb(0 0 0 / 57%);">

</div>

<div class="row">
    <div class="col-12">
        <div class="card">

            <div class="card-body table-responsive p-0" style="height: 600px">
                <label id="deslocar">
                    <font color="#616161"><b>Dados Pessoais</b></font>
                </label>

                <div class="container">

                    <div class="row" style="margin-top: 15px; margin-bottom: 15px;">
                        <div class="col-md-4">
                            <div class="form-group">

                                <label for="pergunta1">Nome Completo :</label>
                                <input type="text" class="form-control" id="pergunta1" readonly value="{{$lista_resposta->nome}}">
                            </div>
                        </div>

                        <div class="col-md-2">
                            <div class="form-group">
                                <label for="pergunta2">Cpf :</label>
                                <input type="text" class="form-control" id="pergunta2" readonly value="{{$lista_resposta->cpf}}">
                            </div>
                        </div>

                        <div class="col-md-2">
                            <div class="form-group">
                                <label for="pergunta3">Cns :</label>
                                <input type="text" class="form-control" id="pergunta3" readonly value="{{$lista_resposta->cns}}">
                            </div>
                        </div>

                        <div class="col-md-2">
                            <div class="form-group">
                                <label for="resposta1">Sexo :</label>
                                <input type="text" class="form-control" id="resposta1" readonly value="{{$lista_resposta->sexo}}">
                            </div>
                        </div>
                    </div>

                    <div class="row" style="margin-top: 15px; margin-bottom: 15px;">
                        <div class="col-md-2">
                            <div class="form-group">
                                <label f or="resposta2">Raça-Cor :</label>
                                <input type="text" class="form-control" id="resposta2" readonly value="{{$lista_resposta->raca}}">
                            </div>
                        </div>

                        <div class="col-md-3">
                            <div class="form-group">
                                <label for="resposta3">Comunidade /Povo Tradicional :</label>
                                <input type="text" class="form-control" id="resposta3" readonly value="{{$lista_resposta->nome_comunidade }}">
                            </div>
                        </div>

                        <div class="col-md-3">
                            <div class="form-group">
                                <label for="pergunta1">Outro País :</label>
                                <input type="text" class="form-control" id="pergunta1" readonly value="{{$lista_resposta->outro_pais_paciente}}">
                            </div>
                        </div>

                        <div class="col-md-2">
                            <div class="form-group">
                                <label for="pergunta2">Data de Nascimento :</label>
                                <input type="text" class="form-control" id="pergunta2" readonly value="{{$lista_resposta->cpf}}">
                            </div>
                        </div>

                        <div class="container">

                            <div class="row" style="margin-top: 15px; margin-bottom: 15px;">
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label for="resposta1">Nome da Mãe :</label>
                                        <input type="text" class="form-control" id="resposta1" readonly value="{{$lista_resposta->nome_mae}}">
                                    </div>
                                </div>

                                <div class="col-md-2">
                                    <div class="form-group">
                                        <label for="resposta3">Gestante :</label>
                                        <input type="text" class="form-control" id="resposta3" readonly value="{{$lista_resposta->gestante}}">
                                    </div>
                                </div>

                                <div class="col-md-2">
                                    <div class="form-group">
                                        <label for="pergunta3">Idade :</label>
                                        <input type="text" class="form-control" id="pergunta3" readonly value="{{$lista_resposta->idade}}">
                                    </div>
                                </div>

                                <div class="col-md-2">
                                    <div class="form-group">
                                        <label for="pergunta1">Estado de Residência :</label>
                                        <input type="text" class="form-control" id="pergunta1" readonly value="{{$lista_resposta->estado_residencia}}">
                                    </div>
                                </div>
                            </div>
                        </div>

                    </div>
                </div>

                <div class="container">
                    <div class="row" style="margin-top: 15px; margin-bottom: 15px;">
                        <div class="col-md-3">
                            <div class="form-group">
                                <label for="pergunta2">Municipio de Residência :</label>
                                <input type="text" class="form-control" id="pergunta2" readonly value="{{$lista_resposta->municipio_residencia}}">
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group">
                                <label for="pergunta3">Logradouro/(Rua, Avenida, Etc) :</label>
                                <input type="text" class="form-control" id="pergunta3" readonly value="{{$lista_resposta->logradouro}}">
                            </div>
                        </div>
                        <div class="col-md-2">
                            <div class="form-group">
                                <label for="resposta1">Número :</label>
                                <input type="text" class="form-control" id="resposta1" readonly value="{{$lista_resposta->numero}}">
                            </div>
                        </div>
                        <div class="col-md-2">
                            <div class="form-group">
                                <label for="resposta2">Complemento :</label>
                                <input type="text" class="form-control" id="resposta2" readonly value="{{$lista_resposta->complemento}}">
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="resposta3">Bairro :</label>
                                <input type="text" class="form-control" id="resposta3" readonly value="{{$lista_resposta->bairro}}">
                            </div>
                        </div>

                        <div class="col-md-3">
                            <div class="form-group">
                                <label for="resposta2">CEP/(Residencia) :</label>
                                <input type="text" class="form-control" id="resposta2" readonly value="{{$lista_resposta->cep}}">
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group">
                                <label for="resposta3">Telefone Paciente (Fixo /Celular) :</label>
                                <input type="text" class="form-control" id="resposta3" readonly value="{{$lista_resposta->telefone_paciente}}">
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!-- FIM DADOS PESSOAIS -->

            <!-- INICIO DADOS COMPLEMENTARES -->

            <div class="form-group" style="text-align: left; margin-top: 30px; border-top: 3px solid rgb(0 0 0 / 57%);">
                <label id="deslocar"><b> Dados Complementares</b></label>
                <div class="row">
                    <div class="col-12">
                        <div class="card">

                            <div class="card-body table-responsive p-0" style="height: 180px;">

                                <div class="container">
                                    <form>
                                        <div class="row" style="margin-top: 15px; margin-bottom: 15px;">
                                            <div class="col-md-4">
                                                <div class="form-group">
                                                    <label for="pergunta1">Orientação Sexual :</label>
                                                    <input type="text" class="form-control" id="pergunta1" readonly value="{{$lista_resposta->orientacao_sexual}}">
                                                </div>
                                            </div>
                                            <div class="col-md-4">
                                                <div class="form-group">
                                                    <label for="resposta1">Identidade de Gênero :</label>
                                                    <input type="text" class="form-control" id="resposta1" readonly value="{{$lista_resposta->identidade_genero}}">
                                                </div>
                                            </div>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- FIM DADOS COMPLEMENTARES -->

                <!-- INICIO DADOS NOTIFICADOR -->

                <div class="form-group" style="text-align: left; margin-top: 30px; border-top: 3px solid rgb(0 0 0 / 57%);">
                    <label id="deslocar"><b>Dados Notificador</b></label>
                    <div class="card">
                        <div class="card-body table-responsive p-0" style="height: 250px;">
                            <div class="container">

                                <div class="row" style="margin-top: 15px; margin-bottom: 15px;">
                                    <div class="col-md-5">
                                        <div class="form-group">
                                            <label for="pergunta1">Nome do Notificador :</label>
                                            <input type="text" class="form-control" id="pergunta1" readonly value="{{$lista_resposta->nome_notificador}}">
                                        </div>
                                    </div>

                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label for="resposta1">Local/Setor De Trabalho Do Notificador :</label>
                                            <input type="text" class="form-control" id="resposta1" readonly value="{{$lista_resposta->setor_notificador}}">
                                        </div>
                                    </div>


                                    <div class="col-md-5">
                                        <div class="form-group">
                                            <label for="pergunta1">Nome do Notificador :</label>
                                            <input type="text" class="form-control" id="pergunta1" readonly value="{{$lista_resposta->nome_notificador}}">
                                        </div>
                                    </div>

                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label for="resposta1">Local/Setor De Trabalho Do Notificador :</label>
                                            <input type="text" class="form-control" id="resposta1" readonly value="{{$lista_resposta->setor_notificador}}">
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- FIM DADOS NOTIFICADOR-->


                <!-- CONTAINER AGRAVO DINAMICO -->
                <?php if (isset($respostas_dinamicas[0]->nome_agravo)) { ?>
                    <div class="form-group" style="text-align: left; margin-top: 30px; border-top: 3px solid rgb(0 0 0 / 57%);">
                        <h3>Formulário do Produto  : <b>{{ $respostas_dinamicas[0]->nome_agravo }}</b> </h3>
                    </div>
                    <div class="row">
                        <div class="col-12">
                            <div class="card">

                                <div class="card-body table-responsive p-0" style="height: 500px;">
                                    <table class="table table-head-fixed">
                                        <thead>
                                            <tr>
                                                <th style="width: 25%;">Tipo do Campo :</th>
                                                <th>Pergunta :</th>
                                                <th style="width: 45%;">Resposta :</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php foreach ($respostas_dinamicas as $value) { ?>
                                                <tr>
                                                    <td>{{ $value->tipo_do_campo }}</td>
                                                    <td>{{ $value->nome_campo }}</td>
                                                    <td>{{ $value->resposta }}</td>
                                                </tr>
                                            <?php } ?>
                                        </tbody>
                                    </table>
                                </div>
                                <div class="card-footer clearfix">
                                </div>
                            </div>
                        </div>
                    </div>
                <?php } ?>
                </tr>
                </thead>
                <tbody>
                </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
</div>

@endsection