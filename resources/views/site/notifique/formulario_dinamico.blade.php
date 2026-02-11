@extends('site.layouts.template')

@section('content')

<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.3/jquery.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datepicker/1.9.0/js/bootstrap-datepicker.min.js"></script>
<link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datepicker/1.9.0/css/bootstrap-datepicker.css" rel="stylesheet" />
<script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datepicker/1.9.0/locales/bootstrap-datepicker.pt-BR.min.js"></script>

<style type="text/css">
  .text-bold {
    font-weight: bold;
  }

  .panel-box {

    padding: 30px;
    border-color: gray;
    border-style: solid;
    border-radius: 7px;
    border-width: 2px;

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
    color: #00659c;
    font-size: 19px;
    font-weight: bold;
  }
</style>
<section class="content">
  @if (session()->has('message'))
  <div class="alert alert-success" style="background-color: #28A745; color: #fff;">
    {{ session('message') }}
  </div>

  @endif
  <!--  #00659c blue claro -->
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
        <h3>NOVO FORMULÁRIO DE NOTIFICAÇÃO GERAL</h3>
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
  </div><br>


  <!-- INICIA SELECAO DINAMICA #00659c-->
  <?php if (isset($agravos)) { ?>
    <div class="form-group panel-box" style="float: left; height: 118px; width: 100%">
      <!-- <div class="form-group " style="float: left; width: 100%; margin-bottom: 5%; margin-top: 3%;"> -->
      <label class="text-bold" for="agravo">Selecione o Agravo : </label>
      <select class="form-control" name="agravo" id="agravo" onchange="montaForm()">
        <option value="selecione">-- Selecione --</option>
        <?php foreach ($agravos as $value) {
        ?> <option value="{{$value->id}}">{{$value->title}}</option>
        <?php } ?>
      </select>
    </div>
  <?php } ?>


  <div class="form-group" style="text-align: center; margin-top: 30px; display: none;">
  </div>
  <div id="container_t_agravo" name="container_t_agravo"></div>

  <form action="{{ route('notifique_formulario_dinamico_cadastrar') }}" method="POST" id="dinamico-form" name="dinamico-form">
    <input type="hidden" name="_token" value="{{csrf_token()}}">

    <div class="form-group" style="height: 868px; margin-top: 0%; display: none;" id="dados_pessoais" name="dados_pessoais">
      <!-- Abre Fieldset ********************************** -->
      <!-- <hr style="border-top: 1px solid rgb(0 0 0 / 57%);"> -->
      <div class="form-group panel-box" style="float: left; height: 1100px; width: 100%">
        <label><b>Dados Pessoais</b></label><br><br>
        <div class="form-group">
          <label class="text-bold " for="exampleFormControlInput1">Nome Completo</label>
          <input type="text" class="form-control" name="nome_completo" id="nome_completo" required="require">
        </div>
        <div class="form-group" style="float: left; width: 47%">
          <label class="text-bold" for="exampleFormControlInput1">Cpf</label>
          <input type="text" class="form-control" name="cpf" id="cpf" size="25" required="require" />
        </div>

        <div class="form-group " style="float: right; width: 47%">
          <label class="text-bold" for="exampleFormControlInput1">Cartão Nacional de Saúde(CNS)*</label>
          <input type="text" class="form-control" name="cns" id="cns" size="25" required="require" />
        </div>



        <div class="form-group" style="float: left; width: 47%">
          <label class="text-bold" for="exampleFormControlSelect1">Sexo</label>
          <select class="form-control" id="sexo" name="sexo" required="require">
            <option></option>
            <option value="Feminino">Feminino</option>
            <option value="Masculino">Masculino</option>
          </select>
        </div>

        <div class="form-group" style="float: right; width: 47%" required="require">
          <label class="text-bold" for="raca-cor">Raça-Cor</label>
          <select class="form-control" id="raca" name="raca" value="raca">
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
          <input type="date" class="form-control" name="data_nascimento" id="data_nascimento" required="require" />
        </div>

        <div class="form-group" style="float: right; width: 47%;">
          <label class="text-bold" for="exampleFormControlInput1">Nome da Mãe*</label>
          <input type="text" class="form-control" name="nome_mae" id="nome_mae" required="require" />
        </div>

        <div class="form-group" style="float: right; width: 47%">
          <label class="text-bold" for="exampleFormControlInput1">Idade*</label>
          <input type="text" class="form-control" name="Idade" id="idade" size="10" required="require" />
        </div>

        <div class="form-group" style="float: left; width: 47%">
          <label class="text-bold">Gestante*</label>
          <div>
            <input type="radio" id="gestante" name="gestante" value="sim" required="require">
            <label class="text-bold" for="sim">SIM</label>
            <input type="radio" id="gestante" name="gestante" value="nao" required="require">
            <label class="text-bold" for="nao">NÃO</label>
          </div>
        </div>

        <div class="form-group " style="float: left; width: 54%">
          <label class="text-bold btn2">Comunidade/Povo Tradicional*</label>
          <div>
            <input type="radio" name="comunidade" id="comunidadeSim" value="sim" required="require">
            <label class="text-bold">SIM </label>

            <input type="radio" name="comunidade" id="comunidadeNao" value="nao" required="require">
            <label class="text-bold">NÃO </label>

            <input type="radio" name="comunidade" value="ignorado" required="require">
            <label class="text-bold">Ignorado </label>
          </div>
        </div>

        <div id="panelComunidade" class="form-group" style="width: 47%">
          <label class="text-bold" for="panelComunidade">&nbsp;</label>
          <select class="form-control" name="nome_comunidade" id="nome_comunidade">
            <option></option>
            <option value="ACAMPADA">ACAMPADA</option>
            <option value="AGROEXTRATIVISTAS">AGROEXTRATIVISTAS</option>
            <option value="ANDIROBEIRAS">ANDIROBEIRAS</option>
            <option value="APATRIDAS">APATRIDAS</option>
            <option value="ASSENTADA">ASSENTADA</option>
            <option value="CAATINGUEIROS">CAATINGUEIROS</option>
            <option value="CAICARAS">CAICARAS</option>
            <option value="CAMPONESES">CAMPONESES</option>
            <option value="CASTANHEIRAS">CASTANHEIRAS</option>
            <option value="CATADORES DE MANGABA">CATADORES DE MANGABA</option>
            <option value="CERRADO">CERRADO</option>
            <option value="COMUNIDADES DE FUNDO E FECHO DE PASTO">COMUNIDADES DE FUNDO E FECHO DE PASTO</option>
            <option value="EXTRATIVISTAS">EXTRATIVISTAS</option>
            <option value="FAXINALENSES">FAXINALENSES</option>
            <option value="GERAIZEIROS">GERAIZEIROS</option>
            <option value="ISQUEIROS">ISQUEIROS</option>
            <option value="JANGADEIROS">JANGADEIROS</option>
            <option value="MARISQUEIROS">MARISQUEIROS</option>
            <option value="MIGRANTES">MIGRANTES</option>
            <option value="MORROQUIANOS">MORROQUIANOS</option>
            <option value="PANTANEIROS">PANTANEIROS</option>
            <option value="PESCADORES ARTESANAIS">PESCADORES ARTESANAIS</option>
            <option value="POMERANOS">POMERANOS</option>
            <option value="POPULACOES ATINGIDAS POR BARRAGENS">POPULACOES ATINGIDAS POR BARRAGENS</option>
            <option value="POPULACAO CIRCENSE ">POPULACAO CIRCENSE</option>
            <option value="POVOS DE TERREIRO / MATRIZ AFRICANA">POVOS DE TERREIRO / MATRIZ AFRICANA</option>
            <option value="POVOS INDIGENAS">POVOS INDIGENAS</option>
            <option value="POVOS QUILOMBOLAS">POVOS QUILOMBOLAS</option>
            <option value="QUEBRADEIRAS DE COCO BABACU">QUEBRADEIRAS DE COCO BABACU</option>
            <option value="REFUGIADOS">REFUGIADOS</option>
            <option value="RETIREIROS">RETIREIROS</option>
            <option value="SERINGUEIROS">SERINGUEIROS</option>
            <option value="TRABALHADORES RURAIS ASSALARIADOS">TRABALHADORES RURAIS ASSALARIADOS</option>
            <option value="TRABALHADORES RURAIS TEMPORARIOS">TRABALHADORES RURAIS TEMPORARIOS</option>
            <option value="VARJEIRO">VARJEIRO</option>
            <option value="PANTANEIROS">PANTANEIROS</option>
            <option value="VAZANTEIROS">VAZANTEIROS</option>
            <option value="POMERANOS">POMERANOS</option>
            <option value="OUTROS">OUTROS</option>
          </select>
        </div>

        <div class="form-group" style="float: right; width: 47%;">
          <label class="text-bold">Outro País*</label>
          <div>
            <input type="radio" name="outro_pais_paciente" value="sim" required="require" />
            <label class="text-bold">SIM</label>
            <input type="radio" name="outro_pais_paciente" value="nao" required="require" />
            <label class="text-bold">NÃO</label>
          </div>
        </div>




        <div class="form-group " style="float: left; width: 47%">
          <label class="text-bold" for="exampleFormControlInput1">Cep (Residencia)</label>
          <input type="text" class="form-control" name="cep" id="cep" />
        </div>

        <div class="form-group " style="float: right; width: 47%">
          <label class="text-bold" for="exampleFormControlInput1">Municipio de Residência</label>
          <input type="text" class="form-control" name="municipio_residencia" id="municipio_residencia" required="require" />
        </div>

        <div class="form-group " style="float: left; width: 47%">
          <label class="text-bold" for="exampleFormControlInput1">Logradouro*(Rua, Avenida, Etc)</label>
          <input type="text" class="form-control" name="logradouro" id="logradouro" required="require">
        </div>


        <div class="form-group " style="float: right; width: 47%">
          <label class="text-bold" for="exampleFormControlInput1"> Número*</label>
          <input type="text" class="form-control" name="numero" id="numero" required="require">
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
          <label class="text-bold" for="exampleFormControlSelect1">Estado de Residência</label>
          <select class="form-control" name="estado_residencia" id="estado_residencia" required="require">
            <option></option>
            <option value="AC">Acre</option>
            <option value="AL">Alagoas</option>
            <option value="AP">Amapá</option>
            <option value="AM">Amazonas</option>
            <option value="BA">Bahia</option>
            <option value="CE">Ceará</option>
            <option value="DF">Distrito Federal</option>
            <option value="ES">Espírito Santo</option>
            <option value="GO">Goiás</option>
            <option value="MA">Maranhão</option>
            <option value="MT">Mato Grosso</option>
            <option value="MS">Mato Grosso do Sul</option>
            <option value="MG"> Minas Gerais</option>
            <option value="PA">Pará</option>
            <option value="PB">Paraíba</option>
            <option value="	PR">Paraná</option>
            <option value="PE">Pernambuco</option>
            <option value="PI">Piauí</option>
            <option value="RJ">Rio de Janeiro</option>
            <option value="RN">Rio Grande do Norte</option>
            <option value="RS">Rio Grande do Sul</option>
            <option value="RO">Rondônia</option>
            <option value="RR">Roraima</option>
            <option value="SC">Santa Catarina</option>
            <option value="SP">São Paulo</option>
            <option value="SE">Sergipe</option>
            <option value="TO">Tocantins</option>
          </select>
        </div>

        <!-- 
      <div class="form-group " style="float: left; width: 47%">
        <label class="text-bold" for="exampleFormControlInput1">Cep(Residencia)</label>
        <input type="text" class="form-control" name="cep" id="cep" />
      </div> -->

        <div class="text-bold" style="float: right; width: 47%">
          <label for="exampleFormControlInput1"> Telefone Paciente (Fixo / Celular)*</label>
          <input type="text" class="form-control" name="telefone_paciente" id="telefone_paciente" required="require" />
        </div>
      </div>


      <!-- <div id="dados_complementares" name="dados_complementares" class="form-group " style="float: right; height: 150px; width: 100%; display: none;"> -->
      <!-- <hr style="border-top: 1px solid rgb(0 0 0 / 57%);"> -->
      <div class="form-group panel-box" style="float: left; height: 175px; width: 100%">
        <label><b>Dados Complementares</b></label><br><br>
        <div class="text-bold" style="float: left; width: 37%">
          <label for="text-bold"> Orientação Sexual*</label>
          <select class="form-control" name="orientacao_sexual" id="orientacao_sexual" required="require">
            <option></option>
            <option value="Bissexual">Bissexual</option>
            <option value="Heterossexual">Heterossexual</option>
            <option value="Homossexual">Homossexual (gay/lésbica)</option>
            <option value="Não se aplica">Não se aplica</option>
            <option value="Ignorado">Ignorado</option>
            <option value="Não Declarado">Não Declarado</option>
          </select>
        </div>

        <div class="text-bold" style="float: right; width: 37%">
          <label for="text-bold">Identidade de Gênero*</label>
          <select class="form-control" name="identidade_genero" id="identidade_genero" required="require">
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
      <!-- 
  <div id="sinais-sintomas" class="form-group" style="float: left; height: 115px; width: 100%; display: none;">
    <hr style="border-top: 1px solid rgb(0 0 0 / 80%);" /> -->
      <div class="form-group panel-box" style="float: left; height: 160px; width: 100%">
        <label class="text-bold"><b>Sinais e Sintomas</b></label><br><br>
        <label class="text-bold">Sintomático?**</label>
        <div class="form-group">
          <input type="radio" name="sintomatico" id="sintomatico" value="sim">
          <label class="text-bold" for="SIM">SIM</label>
          <input type="radio" name="sintomatico" id="sintomatico" value="sim">
          <label class="text-bold" for="NÃO">NÃO</label>
        </div>
      </div>

      <!-- <div id="dados_notificador" name="dados_notificador" class="form-group" style="float: left; height: 410px; width: 100%; display: none;">
    <hr style="border-top: 1px solid rgb(0 0 0 / 57%);"> -->
      <div class="form-group panel-box" style="float: left; height: 470px; width: 100%">
        <label class="text-bold"><b>Dados Notificador</b></label><br><br>

        <div class="form-group" style="float: left; width: 47%">
          <div class="form-group">
            <label class="text-bold">Nome do Notificador</label>
            <input type="text" class="form-control" name="nome_notificador" id="nome_notificador" required="require" />
          </div>
        </div>

        <div class="form-group " style="float: right; width: 47%">
          <label class="text-bold">Local/Setor De Trabalho Do Notificador*</label>
          <div class="form-group">
            <input type="text" class="form-control" name="setor_notificador" id="setor_notificador" size="75" required="require" />
          </div>
        </div>

        <div class="form-group" style="float: left; width: 47%">
          <label class="text-bold">Unidade Notificadora*</label>
          <select class="form-control" name="unidade_notificadora" id="unidade_notificadora" required="require">
            <option></option>
            <option value="CISAM MATERNIDADE">CISAM MATERNIDADE</option>
            <option value="HOSPITAL AGAMENON MAGALHÃES">HOSPITAL AGAMENON MAGALHÃES</option>
            <option value="HOSPITAL BARÃO DE LUCENA">HOSPITAL BARÃO DE LUCENA</option>
            <option value="HOSPITAL CORREIA PICANÇO">HOSPITAL CORREIA PICANÇO </option>
            <option value="HOSPITAL ESPERANÇA">HOSPITAL ESPERANÇA</option>
            <option value="HOSPITAL DA RESTAURAÇÃO">HOSPITAL DA RESTAURAÇÃO</option>
            <option value="HOSPITAL DAS CLÍNICAS">HOSPITAL DAS CLÍNICAS</option>
            <option value="HOSPITAL DOM HÉLDER">HOSPITAL DOM HÉLDER</option>
            <option value="HOSPITAL DOS SERVIDORES DO ESTADO">HOSPITAL DOS SERVIDORES DO ESTADO</option>
            <option value=" HOSPITAL GERAL MATERNO INFANTIL UNIMED - HGMI">HOSPITAL GERAL MATERNO INFANTIL UNIMED - HGMI</option>
            <option value="HOSPITAL GETÚLIO VARGAS">HOSPITAL GETÚLIO VARGAS</option>

          </select>
        </div>

        <div class="form-group" style="float: right; width: 47%">
          <label class="text-bold">Telefone De Contato Do Notificador/Unidade</label>
          <div class="form-group">
            <input type="text" class="form-control" name="contato_notificante" id="contato_notificante" required="require" />
          </div>
        </div>

        <div class="form-group" style="float:left; width: 47%;  margin-top: 18px;">
          <label class="text-bold">E-Mail Do Notificador/Unidade Notificante</label>
          <div class="form-group">
            <input type="text" class="form-control" name="email_notificante" id="email_notificante" required="require" />
          </div>
        </div>




        <div class="form-group" style="float: right; width: 47%;">
          <label class="text-bold">Município Da Notificação*</label>
          <div class="form-group">
            <input type="text" class="form-control" name="municipio_notificacao" id="municipio_notificacao" required="require" />
          </div>
        </div>


        <!-- <div style="float: right; width: 47%"> -->
        <div class="form-group " style="float: left; width: 47%; margin-top: -14px; margin-right: 60px;">
          <label class="text-bold">Estado Notificador*</label>
          <div class="form-group">
            <select class="form-control" name="estado_notificacao" id="estado_notificacao" required="require">
              <option></option>
              <option value="Acre">Acre</option>
              <option value="Alagoas">Alagoas</option>
              <option value="Amapá">Amapá</option>
              <option value="Amazonas">Amazonas</option>
              <option value="Bahia">Bahia</option>
              <option value="Ceará">Ceará</option>
              <option value="distrito federal">Distrito Federal</option>
              <option value="Espírito Santo">Espírito Santo</option>
              <option value="Goiás">Goiás</option>
              <option value="Maranhão">Maranhão</option>
              <option value="Mato Grosso">Mato Grosso</option>
              <option value="Mato Grosso do Sul">Mato Grosso do Sul</option>
              <option value="	Minas Gerais"> Minas Gerais</option>
              <option value="Pará">Pará</option>
              <option value="Paraíba">Paraíba</option>
              <option value="	Paraná">Paraná</option>
              <option value="Pernambuco">Pernambuco</option>
              <option value="Piauí">Piauí</option>
              <option value="Rio de Janeiro">Rio de Janeiro</option>
              <option value="Rio Grande do Norte">Rio Grande do Norte</option>
              <option value="Rio Grande do Sul">Rio Grande do Sul</option>
              <option value="Rondônia">Rondônia</option>
              <option value="Roraima">Roraima</option>
              <option value="Santa Catarina">Santa Catarina</option>
              <option value="São Paulo">São Paulo</option>
              <option value="Sergipe">Sergipe</option>
            </select>
          </div>
        </div>


      </div>
    </div>
    </div>


    <div id="dados_dinamicos" name="dados_dinamicos" class="form-group" style="float: left; height: 40%; width: 100%; display: none;">
      <!-- <label><b>Dados do Agravo</b></label><br><br> -->
      <span id="l_1" name="l_1"> CARREGANDO... </span>
      <div id="dados_dinamicos_inputs"><br>
      </div>


      <div class="form-group" style="float: right; width: 100%"><br>
        <input type="button" class="btn btn-primary" value="Voltar" style="margin-right: 4%;">
        <input type="submit" class="btn btn-success" value="Salvar Cadastro">
      </div>
    </div>

    <!-- <div id="conteudo_d" name="conteudo_d"></div> -->
  </form>
  @endsection
  </div>



</section>

<!--<função do slide  -->
<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.3/jquery.min.js"></script>
<script>
  $(document).ready(function() {
    $("#panelComunidade").hide();

    $("#comunidadeSim").click(function() {
      $("#panelComunidade").slideDown();
    });
    $("#comunidadeNao").click(function() {
      $("#panelComunidade").slideUp();
    });


    $(document).on('blur', '#cep', function() {

      const cep = $(this).val();

      $.ajax({
        url: 'https://viacep.com.br/ws/' + cep + '/json/',
        method: 'GET',
        dataType: 'json',
        success: function(dados) {
          console.log(dados);
          if (typeof dados.erro != "undefined") {
            alert('Endereço não encontrado!');
          }

          $('#estado_residencia').val(dados.uf);
          $('#municipio_residencia').val(dados.localidade);
          $('#logradouro').val(dados.logradouro);
          $('#bairro').val(dados.bairro);
          $('#complemento').val(dados.complemento);



        }

      });

    });
  });

  function montaForm() {
    var id = $("#agravo").val();

    $.ajax({
        url: "{{ route('monta_formulario_dinamico') }}",
        type: 'get',
        data: {
          id: id,
        },
        beforeSend: function() {
          // $("#resultado").html("ENVIANDO...");
          //  var loading = $("#loading");
          //   loading.css({display:"flow-root"});
        }
      })
      .done(function(ret) {
        // var loading = $("#loading");
        // loading.css({display:"none"});
        if (ret.length === 0) {
          $("#dados_pessoais").css({
            display: "none"
          });
          $("#dados_complementares").css({
            display: "none"
          });
          $("#dados_notificador").css({
            display: "none"
          });
          $("#dados_dinamicos").css({
            display: "none"
          });
          $("#sinais-sintomas").css({
            display: "none"
          });
          $("button:contains('Leia Mais')").parent().parent().css({
            float: 'none'
          })
          alert("não foi possível carregar o formulário, O agravo não possui campos configurados.");
        } else {
          //console.log(ret);

          $("#dados_pessoais").fadeIn();
          $("#dados_complementares").fadeIn();
          $("#dados_notificador").fadeIn();
          $("#dados_dinamicos").fadeIn();
          $("#sinais-sintomas").fadeIn();
          $("#l_1").css({
            display: "none"
          });
          //$("#dados_dinamicos_inputs").prepend(ret);
          $("#container_t_agravo").html("");
          $("#estrutura").remove();
          $("#container_t_agravo").prepend('<label id="titulo_agravo" name="titulo_agravo" style="color: #00659c; margin-bottom: 1.5rem;"><b>Dados do Agravo </b></label>');
          $('#dinamico-form').prepend(ret);

          $("button:contains('Leia Mais')").parent().parent().css({
            float: 'left'
          })


        }



        // public function listaresposta()

        // FormDinamico::where()->get());


        //  $FormDinamico = $this->repository->find($id);

        // }


        // return view('admin.pages.camposCustomizados.edit', compact('formdinamico');    




        // $('#imagemProd').attr('src', ret['imagem']);
        //$("#bt_excluir_normalizacao").removeAttr("disabled");
        // laco de construcao dos itens na table de normalizados



      })
      .fail(function(jqXHR, textStatus, msg) {
        alert("não foi possível carregar o formulário, tente novamente mais tarde!");
      });

  }
</script>