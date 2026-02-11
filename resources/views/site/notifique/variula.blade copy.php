<!DOCTYPE html>
<html lang="en">

<head>
	<meta charset="UTF-8">
	<meta http-equiv="X-UA-Compatible" content="IE=edge">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>formulario_1</title>
</head>

<body>



@extends('site.layouts.template')

@section('content')


<style type="text/css">
  .text-bold {
    font-weight: bold;
  }

  .panel-box {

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
    color: blue;
  }
</style>

<div class="container">
  <div class="row">
    <div class="col-sm" ; background-color: #fff;>

    </div>
    <div class="col-sm" style="text-align: center;">
      <h1>Notifique Aqui</h1>
    </div>
    <div class="col-sm">

    </div>
  </div>
</div>
<div class="container">
  <div class="row">
    <div class="col-sm" style="text-align: center;">
      <h3>NOVO FORMULÁRIO DE NOTIFICAÇÃO SRAG</h3>
    </div>

  </div>
</div>
<div class="col-sm" style="text-align: center;padding-top: 20px;">
  <h6>
    NOTIFIQUE AQUI OS CASOS DE SÍNDROME RESPIRATÓRIA AGUDA GRAVE (SRAG HOSPITALIZADO OU ÓBITO): Indivíduo com
    síndrome gripal* que apresente dispneia/desconforto respiratório OU pressão persistente no tórax OU saturação de
    O2 menor que 95% em ar ambiente OU coloração azulada dos lábios ou rosto OU que evoluiu para óbito por SRAG
    independente da internação. Em crianças: além dos itens anteriores, observar os batimentos de asa de nariz,
    cianose, tiragem intercostal, desidratação e inapetência.
  </h6>
</div>

<div class="form-group" style="text-align: center; margin-top: 30px;">
  <label><b>Dados Pessoais</b></label>
</div>

<form action="{{ route('notifique_formulario_srag_cadastrar') }}" method="POST">
  <input type="hidden" name="_token" value="{{csrf_token()}}">

  <div class="form-group panel-box fieldset" style="height: 820px;">
    <!-- Abre Fieldset ********************************** -->

    <div class="form-group">
      <label class="text-bold " for="exampleFormControlInput1">Nome Completo</label>
      <input type="text" class="form-control" name="nome_completo" id="nome_completo" required="require">
    </div>

    <div class="form-group" style="float: left; width: 47%">
      <label class="text-bold" for="exampleFormControlInput1">CPF</label>
      <input type="text" class="form-control" name="cpf" id="cpf" size="25" />
    </div>

    <div class="form-group " style="float: right; width: 47%">
      <label class="text-bold" for="exampleFormControlInput1">Cartão Nacional de Saúde (CNS)</label>
      <input type="text" class="form-control" name="cns" id="cns" size="25" />
    </div>

    <div class="form-group" style="float: left; width: 47%">
      <label class="text-bold" for="exampleFormControlSelect1">SEXO</label>
      <select id="sexo" name="sexo">
        <option></option>
        <option value="F">Feminino</option>
        <option value="M">Masculino</option>
      </select>
    </div>

    <div class="form-group" style="float: right; width: 47%">
      <label class="text-bold" for="raca-cor">Raça-Cor</label>
      <select id="raca" name="raca" value="raca">
        <option></option>
        <option value="Amarela">Amarela</option>
        <option value="Branca">Branca</option>
        <option value="Indígena">Indígena</option>
        <option value="Parda">Parda</option>
        <option value="Preta">Preta</option>
        <option value="Ignorado">Ignorado</option>
      </select>
    </div>

    <div class="form-group" style="float: left; width: 47%">
      <label class="text-bold" for="exampleFormControlInput1">Data de Nascimento</label>
      <input type="date" class="form-control" name="data_nascimento" id="data_nascimento" />
    </div>

    <div class="form-group" style="float: right; width: 47%;">
      <label class="text-bold" for="exampleFormControlInput1">Nome da Mãe</label>
      <input type="text" class="form-control" name="nome_mae" id="nome_mae" />
    </div>

    <div class="form-group" style="float: right; width: 47%">
      <label class="text-bold" for="exampleFormControlInput1">Idade**</label>
      <input type="text" class="form-control" name="Idade" id="idade" size="10" />
    </div>

    <div class="form-group" style="float: left; width: 47%">
      <label class="text-bold">Gestante**</label>
      <div>
        <input type="radio" id="gestante" name="gestante" value="sim">
        <label class="text-bold" for="sim">SIM</label>
        <input type="radio" id="gestante" name="gestante" value="nao">
        <label class="text-bold" for="nao">NÃO</label>
      </div>
    </div>

    <div class="form-group " style="float: left; width: 47%">
      <label class="text-bold">Comunidade/Povo Tradicional</label>
      <div>
        <input type="radio" name="comunidade" id="comunidade" value="sim">
        <label class="text-bold">SIM </label>

        <input type="radio" name="comunidade" id="comunidade" value="nao">
        <label class="text-bold">NÃO </label>

        <input type="radio" name="comunidade" value="ignorado">
        <label class="text-bold">Ignorado </label>
      </div>
    </div>

    <div class="form-group" style="float: right; width: 47%;">
      <label class="text-bold">Outro País?**</label>
      <div>
        <input type="radio" name="outro_pais_paciente" value="sim" />
        <label class="text-bold">SIM</label>

        <input type="radio" name="outro_pais_paciente" value="nao" />
        <label class="text-bold">NÃO</label>
      </div>
    </div>

    <div class="form-group  " style="float: left; width: 47%">
      <label class="text-bold" for="exampleFormControlSelect1">Estado de Residência**</label>
      <select class="form-control" name="outro_pais_notificador" id="outro_pais_notificador">
        <option></option>
        <option value="Acre">Acre</option>
        <option value="Alagoas">Alagoas</option>
        <option value="Amapá">Amapá</option>
        <option value="Amazonas">Amazonas</option>
        <option value="Bahia">Bahia</option>
        <option value="Ceará">Ceará</option>
        <option value="distrito federal">Distrito Federal</option>
      </select>
    </div>

    <div class="form-group " style="float: right; width: 47%">
      <label class="text-bold" for="exampleFormControlInput1">Municipio de Residência**</label>
      <input type="text" class="form-control" name="municipio_residencia" id="municipio_residencia" />
    </div>

    <div class="form-group " style="float: left; width: 47%">
      <label class="text-bold" for="exampleFormControlInput1">Logradouro** (Rua, Avenida, Etc)</label>
      <input type="text" class="form-control" name="logradouro" id="logradouro">
    </div>


    <div class="form-group " style="float: right; width: 47%">
      <label class="text-bold" for="exampleFormControlInput1"> Número**</label>
      <input type="text" class="form-control" name="numero" id="numero">
    </div>


    <div class="form-group  " style="float: left; width: 47%">
      <label class="text-bold" for="exampleFormControlInput1"> Complemento</label>
      <input type="complemento" class="form-control" name="complemento" id="complemento">
    </div>


    <div class="form-group  " style="float: right; width: 47%">
      <label class="text-bold" for="exampleFormControlInput1"> Bairro</label>
      <input type=" text" class="form-control" name="bairro" id="bairro">
    </div>


    <div class="form-group " style="float: left; width: 47%">
      <label class="text-bold" for="exampleFormControlInput1">CEP (Residencia)</label>
      <input type="text" class="form-control" name="cep" id="cep" />
    </div>

    <div class="form-group  " style="float: right; width: 47%">
      <label for="exampleFormControlInput1"> Telefone Paciente (Fixo / Celular)**</label>
      <input type="text" class="form-control" name="telefone_paciente" id="telefone_paciente" />
    </div>
  </div>


  <div class="form-group panel-box fieldset" style="float: right; height: 150px; width: 100%">
    <label><b>Dados Complementares</b></label><br><br>

    <div class="form-group " style="float: left; width: 37%">
      <label for="exampleFormControlSelect1"> Orientação Sexual**</label>
      <select class="form-control" name="orientacao_sexual" id="orientacao_sexual">
        <option></option>
        <option value="Bissexual">Bissexual</option>
        <option value="Heterossexual">Heterossexual</option>
        <option value="Homossexual">Homossexual (gay/lésbica)</option>
        <option value="Não se aplica">Não se aplica</option>
        <option value="Ignorado">Ignorado</option>
        <option value="Não Declarado">Não Declarado</option>
      </select>
    </div>


    <div class="form-group" style="float: right; width: 37%">
      <label for="exampleFormControlSelect1">Identidade de Gênero**</label>
      <select class="form-control" name="identidade_genero" id="identidade_genero">
        <option></option>
        <option value="Homem Cisgênero">Homem Cisgênero</option>
        <option value="Homem Transexual">Homem Transexual</option>
        <option value="Mulher Cisgênero">Mulher Cisgênero</option>
        <option value="Mulher Transexual">Mulher Transexual</option>
        <option value="Travesti">Travesti</option>
        <option value="Não se aplica">Não se aplica</option>
        <option value="Ignorado">Ignorado</option>
      </select>
    </div>
  </div>


  <div class="form-group panel-box fieldset" style="float: left; height: 322px; width: 100%">
    <label><b>Ocupação do Paciente**</b></label><br>
    <div class="form-group" style="float: right; width: 50%">

      <label class="text-bold">É Profissional de Saúde?**</label>
      <div class="form-group">
        <input type="radio" id="profissional_saude" name="profissional_saude" value="sim" />
        <label class="text-bold" for="sim">SIM</label>
        <input type="radio" id="profissional_saude" name="profissional_saude" value="nao" />
        <label class="text-bold" for="nao">NÃO</label>
      </div>
    </div>

    <div class="form-group" style="float: left; width: 47%">
      <label class="text-bold">É Serviço Público**</label>
      <div class="form-group">
        <input type="radio" id="serviço_publico" name="serviço_publico" value="sim" />
        <label class="text-bold" for="sim">SIM</label>
        <input type="radio" id="serviço_publico" name="serviço_publico" value="nao" />
        <label class="text-bold" for="nao">NÃO</label>
      </div>
    </div>


    <div class="form-group " style="float: left; width: 50%">
      <label class="text-bold">É Profissional de Segurança**</label>
      <div class="form-group">
        <input type="radio" id="profissional_seguranca_saude" name="profissional_seguranca_saude" value="sim" />
        <label class="text-bold" for="sim">SIM</label>
        <input type="radio" id="profissional_seguranca_saude" name="profissional_seguranca_saude" value="nao" />
        <label class="text-bold" for="nao">NÃO</label>
      </div>
    </div>

    <div class="form-group  " style="float: right; width: 50%">
      <label class="text-bold">Outra ocupação essencial?</label>
      <div class="form-group">
        <input type="radio" name="ocupacao_essencial" id="ocupacao_essencial" value="sim">
        <label class="text-bold" for="Sim">SIM</label>
        <input type="radio" name="ocupacao_essencial" id="ocupacao_essencial" value="nao">
        <label class="text-bold" for="Não">NÃO</label>
      </div>
    </div>

    <div class="form-group" style="float: left; width: 47%">
      <label class="text-bold">Contato próximo de profissional de saúde ou de segurança
        pública?</label>
      <div class="form-group">
        <input type="radio" name="contato_profissional" id="contato_profissional" value="sim">
        <label class="text-bold" for="Sim">SIM</label>
        <input type="radio" name="contato_profissional" id="contato_profissional" value="nao">
        <label class="text-bold" for="nao">NÃO</label>
      </div>
    </div>

  </div>

  <div class="form-group panel-box" style="float: right; height: 150px; width: 100%">
    <div class="form-group" style="float: left; width: 47%">
      <label class="text-bold"><b>Dados da Notificação?</b></label><br>
      <label class="text-bold">SRAG**</label>
      <input type="radio" name="srag" id="srag" value="sim">
      <label class="text-bold" type="radio">SIM</label>
      <input type="radio" name="srag" id="srag" value="nao">
      <label class="text-bold" for="Não">NÃO</label>
    </div>

    <div style="float: right; width: 37%">
      <label class="text-bold">Especificação do Evento?</label><br>

      <select class="form-control" id="especificacao_evento" name="especificacao_evento">
        <option></option>
        <option value="caso">Caso</option>
        <option value="obito">Óbito</option>
      </select>
    </div>


    <div class="form-group" style="float: left; width: 57%">
      <label class="text-bold">Internado**</label><br>

      <input type="radio" name="internado" id="internado" value="sim">
      <label class="text-bold" for="Sim">SIM</label>
      <input type="radio" name="internado" id="internado" value="nao">
      <label class="text-bold" for="Não">NÃO</label>
    </div>
  </div>

  <div class="form-group panel-box" style="float:  right; height: 115px; width: 100%">
    <label class="text-bold"><b>Sinais e Sintomas</b></label><br>
    <label class="text-bold">Sintomático?**</label>
    <div class="form-group">

      <input type="radio" name="sintomatico" id="sintomatico" value="sim">
      <label class="text-bold" for="SIM">SIM</label>
      <input type="radio" name="sintomatico" id="sintomatico" value="sim">
      <label class="text-bold" for="NÃO">NÃO</label>
    </div>
  </div>
  </div>


  <div class="form-group panel-box" style="float:  right; height: 115px; width: 100%">
    <label class="text-bold"><b>Morbidades Prévias</b></label><br>
    <label class="text-bold">Possui morbidades ou condições previas de saúde?**</label>
    <div class="form-group">
      <input type="radio" name="morbidades_saude" id="morbidades_saude" value="sim">
      <label class="text-bold" for="sim">SIM</label>
      <input type="radio" name="morbidades_saude" id="morbidades_saude" value="nao">
      <label class="text-bold" for="Não">NÃO</label>
    </div>
  </div>

  <div class="form-group panel-box" style="float:  right; height: 115px; width: 100%">
    <label class="text-bold"><b>Dados de Imunização</b></label><br>
    <label class="text-bold">Recebeu vacina para Covid-19?*</label>
    <div class="form-group">
      <input type="radio" name="recebeu_vacina" id="recebeu_vacina" value="sim">
      <label class="text-bold" for="Sim">SIM</label>
      <input type="radio" name="recebeu_vacina" id="recebeu_vacina" value="nao">
      <label class="text-bold" class="form-check-label" for="Não">NÃO</label>
      <input type="radio" name="recebeu_vacina" id="recebeu_vacina" value="ignorado">
      <label class="text-bold" for="Ignorado">IGNORADO</label>
    </div>
  </div>


  <div class="form-group panel-box" style="float:  right; height: 115px; width: 100%">
    <label class="text-bold"><b>Exames Laboratoriais</b></label><br>
    <label class="text-bold">Coleta*</label>
    <div class="form-group">
      <input type="radio" name="coleta" id="coleta" value="sim">
      <label class="text-bold" for="sim">SIM</label>
      <input type="radio" name="coleta" id="coleta" value="sim">
      <label class="text-bold" for="Não">NÃO</label>
    </div>
  </div>



  <div class="form-group panel-box" style="float:  right; height: 115px; width: 100%">
    <label class="text-bold"><b>Exames de Imagem**</b></label><br>
    <label class="text-bold">Realizou Tomografia?</label>
    <div class="form-group">
      <input type="radio" name="realizou_tomografia" id="realizou_tomografia" value="sim">
      <label class="text-bold" for="Sim">SIM</label>
      <input type="radio" name="realizou_tomografia" id="realizou_tomografia" value="nao">
      <label class="text-bold" class="form-check-label" for="Não">NÃO</label>
      <input type="radio" name="realizou_tomografia" id="realizou_tomografia" value="ignorado">
      <label class="text-bold" for="Ignorado">IGNORADO</label>
    </div>
  </div>

  <div class="form-group panel-box" style="float:  left; height: 710px; width: 100%">
    <label class="text-bold"><b>Notificador</b></label><br>
    <label class="text-bold">Nome do Notificador**</label>
    <div style="left: left; width: 45%">
      <input type="text" class="form-control" name="nome_notificador" id="nome_notificador" />
      <br>

      <div class="form-group " style="left: right; width: 75%">
        <label class="text-bold">Local/Setor De Trabalho Do Notificador**</label><br>
        <div class="form-group">
          <input type="text" class="form-control" name="setor_notificador" id="setor_notificador" size="75" />
        </div>
      </div>

      <div class="form-group" style="float: left; width: 75%">
        <label class="text-bold">Unidade Notificadora**</label>
        <select class="form-control" name="unidade_notificadora" id="unidade_notificadora">
          <option></option>
          <option value="Bissexual">Bissexual</option>
          <option value="Heterossexual">Heterossexual</option>
          <option value="Homossexual">Homossexual (gay/lésbica)</option>
          <option value="Não se aplica">Não se aplica</option>
          <option value="Ignorado">Ignorado</option>
          <option value="Não Declarado">Não Declarado</option>
        </select>
      </div>

      <div class="form-group" style="float: left; width: 77%">
        <label class="text-bold">Telefone De Contato Do Notificador/Unidade*</label>
        <div class="form-group">
          <input type="text" class="form-control" name="contato_notificante" id="contato_notificante" />
        </div>
      </div>



      <div class="form-group" style="float:left; width: 77%">
        <label class="text-bold">E-Mail Do Notificador/Unidade Notificante**</label>
        <div class="form-group">
          <input type="text" class="form-control" name="email_notificante" id="email_notificante" />
        </div>
      </div>



      <div class="form-group" style="float: left; width: 77%">
        <label class="text-bold">Estado-Notificador**</label>
        <div class="form-group">
          <select class="form-control" name="estado_notificacao" id="estado_notificacao">
            <option></option>
            <option value="Bissexual">Bissexual</option>
            <option value="Heterossexual">Heterossexual</option>
            <option value="Homossexual">Homossexual (gay/lésbica)</option>
            <option value="Não se aplica">Não se aplica</option>
            <option value="Ignorado">Ignorado</option>
            <option value="Não Declarado">Não Declarado</option>
          </select>
        </div>
      </div>

      <div class="form-group" style="float: left; width: 77%">
        <label class="text-bold">Município Da Notificação**</label>
        <div class="form-group">
          <input type="text" class="form-control" name="municipio_notificacao" id="municipio_notificacao" />
        </div>
      </div>

      <!-- <div class="form-group panel-box" style="float: left;  width:226%">
        <label class="text-bold"><b>Observações**</b></label>
        <div class="form-group">
          <input type="text" name="observacoes" id="observacoes" style="height:200px ;width:600px" />
        </div>

        <div class="form-group  " style="float: right; width: 100%">
          <label class="text-bold">Anexo-1</label>
          <input type="file" class="form-control-file" name="Arquivo-1" id="Arquivo-1">
        </div>

        <div class="form-group " style="float: right; width: 100%">
          <label class="text-bold">Anexo-2</label>
          <input type="file" class="form-control-file" name="Arquivo-2" id="Arquivo-2">
        </div>

        <div class="form-group " style="float: right; width: 100%">
          <label class="text-bold">Anexo-3</label>
          <input type="file" class="form-control-file" name="Arquivo-3" id="Arquivo-3"> -->
        </div>

        <div class="form-group" style="float: right; width: 100%"><br>
          <input type="submit" class="btn btn-primary" value="Cadastrar">



          <div class="modal -body">
            "cadastro Realizado com Sucesso"
          </div>
        </div>
      </div>
    </div>
  </div>
  </div>
  </div>
  </div>
  </div>

  </div>
</form>

</div>
@endsection


<!-- 

	<H1>run like the wind</H1>

	<div class="align-button">
		<a href="https://covid-form.alis.solutions/" class="btn btn-primary">Acessar</a>
	</div> -->
</body>

</html>