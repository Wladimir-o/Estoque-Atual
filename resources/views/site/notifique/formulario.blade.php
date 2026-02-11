@extends('site.layouts.template')

@section('content')


<style>
    .topbar {
        display: block;
        width: 200px;
        height: 400px;
        overflow: none;
        padding: 15px;
        text-align: center;
        background-color: #fff;
        border: px solid black;
        border-radius: 15px;
        box-shadow: 8px 8px 8px 0px rgb(0 0 0 / 16%), 0 4px 6px rgb(0 0 0 / 45%);
    }

    .align-area {
        height: 120px;
        width: 100%;
        text-align: center;
        background-color: aliceblue
    }

    .align-button {
        text-align: center;
        height: 35px;
        padding-top: 2px;
    }

    .align-img {
        text-align: center;
        height: 180px
    }

    .breakLine {
        padding-top: 30px;
    }

    ​
</style>

<div class="container">
    <div class="row">
        <div class="col-sm">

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
            <h3>Formulários eletrônicos para doenças de notificação compulsórias imediata</h3>
        </div>

    </div>
</div>

<div class="col-sm" style="text-align: center;padding-top: 20px;">
    <h6>
        A página Notifique Aqui disponibiliza formulários eletrônicos para a notificação de Doenças de Notificação Compulsória Imediata (DNCI) de acordo com a Portaria SES/PE Nº 390 de 2016 e a Portaria Nacional Nº 264 de 2020. Este espaço é destinado aos serviços de saúde (públicos e privados), profissionais de saúde, laboratórios e população.
    </h6>

</div>

<div class="container" style="padding-top: 20px;">

    @if (session()->has('message'))
        <div class="alert alert-success" style="background-color: #28A745; color: #fff;">
            {{ session('message') }}
        </div>

        @endif

   

    <div class="row">
        <!-- Card #1 -->
        <div class="col-sm">
            <div class="topbar">
                <div class="align-img">
                    <img src=" {{ asset('site/img/Tosse_cinza_edited.webp') }}" alt="Card image cap">
                </div>
                <div class="align-area" style="padding-top: 35px;">
                    <h5>SRAG Notifique Aqui (Covid-19)</h5>
                </div>
                <div class="align-button">
                <a href="{{ route('notifique_formulario_srag') }}" class="btn btn-primary">Acessar</a>
                </div>
            </div>
        </div>
        <!-- Card #2 - ...  -->
        <div class="col-sm">
            <div class="topbar">
                <div class="align-img">
                    <img src="{{ asset('site/img/Coronavirus_edited.webp')}}" alt="Card image cap">
                </div>
                <div class="align-area" style="padding-top: 25px;">
                    <h5>Casos e suspeito de Reinfecção pelo Sras Cov-2</h5>
                </div>
                <div class="align-button">
                    <a href="https://covid-form.alis.solutions/" class="btn btn-primary">Acessar</a>
                </div>
            </div>
        </div>
        <!-- Card #3 - ...  -->
        <div class="col-sm">
            <div class="topbar">
                <div class="align-img" style="padding-top: 30px">
                    <img src="{{ asset('site/img/SIMP_edited.webp')}}" alt="Card image cap">
                </div>
                <div class="align-area" style="padding-top: 10px;">
                    <h5>Síndrome Inflamatória Multissistêmica Pediátrica (SIM-P) </h5>
                </div>
                <div class="align-button">
                    <a href="https://covid-form.alis.solutions/" class="btn btn-primary">Acessar</a>
                </div>
            </div>
        </div>
        <!-- Card #4 - ...  -->
        <div class="col-sm">
            <div class="topbar">
                <div class="align-img">
                    <img src=" {{ asset('site/img/Gripe_edited_edited.webp')}}" alt="Card image cap" style="height:160px">
                </div>
                <div class="align-area">
                    <h5>Influenza (Exclusivo para notificação pelos municípios de residências)</h5>
                </div>
                <div class="align-button">
                    <a href="https://covid-form.alis.solutions/" class="btn btn-primary">Acessar</a>
                </div>
            </div>
        </div>

    </div>
    <div class="row breakLine">
        <!-- Card #5 - ...  -->
        <div class="col-sm">
            <div class="topbar">
                <div class="align-img">
                    <img src="{{ asset('site/img/Acidente de Trabalho Grave.webp')}}" alt="Card image cap">
                </div>
                <div class="align-area" style="padding-top: 25px;">
                    <h5>Acidente de Trabalho Grave </h5>
                </div>
                <div class="align-button">
                    <a href="https://covid-form.alis.solutions/" class="btn btn-primary">Acessar</a>
                </div>
            </div>
        </div>
        <!-- Card #6 - ...  -->
        <div class="col-sm">
            <div class="topbar">
                <div class="align-img">
                    <img src="{{ asset('site/img/Icone_Violência.webp')}}" alt="Card image cap">
                </div>
                <div class="align-area" style="padding-top: 25px;">
                    <h5>Violência Sexual Tentativa de Suicídio </h5>
                </div>
                <div class="align-button">
                    <a href="https://covid-form.alis.solutions/" class="btn btn-primary">Acessar</a>
                </div>
            </div>
        </div>
        <!-- Card #7 - ...  -->
        <div class="col-sm">
            <div class="topbar">
                <div class="align-img">
                    <img src="{{ asset('site/img/ícone_DCNI.webp')}}" alt="Card image cap">
                </div>
                <div class="align-area" style="padding-top: 25px;">
                    <h5>Notificação de Doenças Agravos Eventos de Saúde Publica </h5>
                </div>
                <div class="align-button">
                    <a href="https://covid-form.alis.solutions/" class="btn btn-primary">Acessar</a>
                </div>
            </div>
        </div>
        <!-- Card #8 - ...  -->
        <div class="col-sm">
            <div class="topbar">
                <div class="align-img">
                    <img src="{{ asset('site/img/Óbito materno ou infantil.webp')}}" alt="Card image cap">
                </div>
                <div class="align-area" style="padding-top: 25px;">
                    <h5>Óbito Materno Óbito Infantil</h5>
                </div>
                <div class="align-button">
                    <a href="https://covid-form.alis.solutions/" class="btn btn-primary">Acessar</a>
                </div>
            </div>
        </div>
    </div>
    <div class="row breakLine">
        <!-- Card #9 - ...  -->
        <div class="col-sm">
            <div class="topbar">
                <div class="align-img">
                    <img src="{{ asset('site/img/sarampo.webp')}}" alt="Card image cap">
                </div>
                <div class="align-area" style="padding-top: 25px;">
                    <h5>Sarampo Rubéola</h5>
                </div>
                <div class="align-button">
                    <a href="https://covid-form.alis.solutions/" class="btn btn-primary">Acessar</a>
                </div>
            </div>
        </div>
        <!-- Card #10 - ...  -->
        <div class="col-sm">
            <div class="topbar">
                <div class="align-img">
                    <img src="{{ asset('site/img/Icone Meningite_edited.webp')}}" alt="Card image cap">
                </div>
                <div class="align-area" style="padding-top: 10px;">
                    <h5>Doença meningocócica e outras meningites PFA-Poliomielite </h5>
                </div>
                <div class="align-button">
                    <a href="https://covid-form.alis.solutions/" class="btn btn-primary">Acessar</a>
                </div>
            </div>
        </div>
        <!-- Card #11 - ...  -->
        <div class="col-sm">
            <div class="topbar">
                <div class="align-img">
                    <img src="{{ asset('site/img/sarampo.webp')}}" alt="Card image cap">
                </div>
                <div class="align-area" style="padding-top: 25px;">
                    <h5>Varicela<br>Caxumba</h5>
                </div>
                <div class="align-button">
                    <a href="https://covid-form.alis.solutions/" class="btn btn-primary">Acessar</a>
                </div>
            </div>
        </div>
        <!-- Card #12 - ...  -->
        <div class="col-sm">
            <div class="topbar">
                <div class="align-img">
                    <img src="{{ asset('site/img/Icone Coqueluche_PNG.webp')}}" alt="Card image cap">
                </div>
                <div class="align-area" style="padding-top: 25px;">
                    <h5>Coqueluche Difteria</h5>
                </div>
                <div class="align-button">
                    <a href="https://covid-form.alis.solutions/" class="btn btn-primary">Acessar</a>
                </div>
            </div>
        </div>
    </div>

    <div class="row breakLine">
        <!-- Card #13 - ...  -->
        <div class="col-sm">
            <div class="topbar">
                <div class="align-img">
                    <img src="{{ asset('site/img/Icone Tétano.webp')}}" alt="Card image cap">
                </div>
                <div class="align-area" style="padding-top: 25px;">
                    <h5>Tétano Neonatal </h5>
                </div>
                <div class="align-button">
                    <a href="https://covid-form.alis.solutions/" class="btn btn-primary">Acessar</a>
                </div>
            </div>
        </div>
        <!-- Card #14 - ...  -->
        <div class="col-sm">
            <div class="topbar">
                <div class="align-img">
                    <img src="{{ asset('site/img/ícone gestante_exant2.webp')}}" alt="Card image cap">
                </div>
                <div class="align-area" style="padding-top: 25px;">
                    <h5>Síndrome da Rubéola Congênita </h5>
                </div>
                <div class="align-button">
                    <a href="https://covid-form.alis.solutions/" class="btn btn-primary">Acessar</a>
                </div>
            </div>
        </div>
        <!-- Card #15 - ...  -->
        <div class="col-sm">
            <div class="topbar">
                <div class="align-img">
                    <img src="{{ asset('site/img/ícone_chagas peb_edited.webp')}}" alt="Card image cap">
                </div>
                <div class="align-area" style="padding-top: 25px;">
                    <h5>Doença de Chagas Aguda</h5>
                </div>
                <div class="align-button">
                    <a href="https://covid-form.alis.solutions/" class="btn btn-primary">Acessar</a>
                </div>
            </div>
        </div>
        <!-- Card #16 - ...  -->
        <div class="col-sm">
            <div class="topbar">
                <div class="align-img">
                    <img src="{{ asset('site/img/Febre Amarela.webp')}}" alt="Card image cap">
                </div>
                <div class="align-area" style="padding-top: 25px;">
                    <h5>Malária </h5>
                </div>
                <div class="align-button">
                    <a href="https://covid-form.alis.solutions/" class="btn btn-primary">Acessar</a>
                </div>
            </div>
        </div>
    </div>

    <div class="row breakLine">
        <!-- Card #17 - ...  -->
        <div class="col-sm">
            <div class="topbar">
                <div class="align-img">
                    <img src="{{ asset('site/img/Febre Amarela.webp')}}" alt="Card image cap">
                </div>
                <div class="align-area" style="padding-top: 25px;">
                    <h5>Óbitos por Arboviroses</h5>
                </div>
                <div class="align-button">
                    <a href="https://covid-form.alis.solutions/" class="btn btn-primary">Acessar</a>
                </div>
            </div>
        </div>
        <!-- Card #18 - ...  -->
        <div class="col-sm">
            <div class="topbar">
                <div class="align-img">
                    <img src="{{ asset('site/img/gestante_JPG.webp')}}" alt="Card image cap">
                </div>
                <div class="align-area" style="padding-top: 25px;">
                    <h5>Gestante com suspeita de Arboviroses </h5>
                </div>
                <div class="align-button">
                    <a href="https://covid-form.alis.solutions/" class="btn btn-primary">Acessar</a>
                </div>
            </div>
        </div>
        <!-- Card #19 - ...  -->
        <div class="col-sm">
            <div class="topbar">
                <div class="align-img">
                    <img src="{{ asset('site/img/Febre Amarela.webp')}}" alt="Card image cap">
                </div>
                <div class="align-area" style="padding-top: 35px;">
                    <h5>Febre Amarela</h5>
                </div>
                <div class="align-button">
                    <a href="https://covid-form.alis.solutions/" class="btn btn-primary">Acessar</a>
                </div>
            </div>
        </div>
        <!-- Card #20 - ...  -->
        <div class="col-sm">
            <div class="topbar">
                <div class="align-img">
                    <img src="{{ asset('site/img/negativa.webp')}}" alt="Card image cap">
                </div>
                <div class="align-area" style="padding-top: 25px;">
                    <h5>Notificação Negativa de Evento</h5>
                </div>
                <div class="align-button">
                    <a href="https://covid-form.alis.solutions/" class="btn btn-primary">Acessar</a>
                </div>
            </div>
        </div>
    </div>

    <div class="row breakLine">
        <!-- Card #21 - ...  -->
        <div class="col-sm">
            <div class="topbar">
                <div class="align-img">
                    <img src="{{ asset('site/img/Design sem nome_edited.webp')}}" alt="Card image cap">
                </div>
                <div class="align-area" style="padding-top: 25px;">
                    <h5>Surto de Doenças de Transmissão Hídrica e Alimentar</h5>
                </div>
                <div class="align-button">
                    <a href="https://covid-form.alis.solutions/" class="btn btn-primary">Acessar</a>
                </div>
            </div>
        </div>
        <!-- Card #22 - ...  -->
        <div class="col-sm">
            <div class="topbar">
                <div class="align-img">
                    <img src="{{ asset('site/img/rabdomiólise.webp')}}" alt="Card image cap">
                </div>
                <div class="align-area" style="padding-top: 20px;">
                    <h5>Rabdomiólise (Doença de Haff)</h5>
                </div>
                <div class="align-button">
                    <a href="https://covid-form.alis.solutions/" class="btn btn-primary">Acessar</a>
                </div>
            </div>
        </div>
        <!-- Card #23 - ...  -->
        <div class="col-sm">
            <div class="topbar">
                <div class="align-img">
                    <img src="{{ asset('site/img/Microscópio.webp')}}" alt="Card image cap">
                </div>
                <div class="align-area" style="padding-top: 25px;">
                    <h5>Notificação Laboratorial</h5>
                </div>
                <div class="align-button">
                    <a href="https://covid-form.alis.solutions/" class="btn btn-primary">Acessar</a>
                </div>
            </div>
        </div>
        <!-- Card #24 - ...  -->
        <div class="col-sm">
            <div class="topbar">
                <div class="align-img">
                    <img src="{{ asset('site/img/Ícone fungo_2_edited_edited.webp')}}" alt="Card image cap">
                </div>
                <div class="align-area" style="padding-top: 17px;">
                    <h6>Infecções Fúngicas Invasivas Relacionadas á Covid-19<b>Aspergilosse,Candidemia,Mucormicose</b></h6>
                </div>
                <div class="align-button">
                    <a href="https://covid-form.alis.solutions/" class="btn btn-primary">Acessar</a>
                </div>
            </div>
        </div>
    </div>

    <div class="row breakLine">
        <!-- Card #25 - ...  -->
        <div class="col-sm">
            <div class="topbar">
                <div class="align-img">
                    <img src="{{ asset('site/img/Febre maculosa_pb_edited_edited.webp')}}" alt="Card image cap">
                </div>
                <div class="align-area" style="padding-top: 25px;">
                    <h5>Febre Maculosa</h5>
                </div>
                <div class="align-button">
                    <a href="https://covid-form.alis.solutions/" class="btn btn-primary">Acessar</a>
                </div>
            </div>
        </div>
        <!-- Card #26 - ...  -->
        <div class="col-sm">
            <div class="topbar">
                <div class="align-img">
                    <img src="{{ asset('site/img/hepatite.webp')}}" alt="Card image cap">
                </div>
                <div class="align-area" style="padding-top: 25px;">
                    <h5>Hepatite Aguda Grave de Etiologia Desconhecida</h5>
                </div>
                <div class="align-button">
                    <a href="https://covid-form.alis.solutions/" class="btn btn-primary">Acessar</a>
                </div>
            </div>
        </div>
        <!-- Card #27 - ...  -->
        <div class="col-sm">
            <div class="topbar">
                <div class="align-img">
                    <img src="{{ asset('site/img/leptospiros.webp')}}" alt="Card image cap">
                </div>
                <div class="align-area" style="padding-top: 25px;">
                    <h5>Leptospirose Caso grave e Óbitoa</h5>
                </div>
                <div class="align-button">
                    <a href="https://covid-form.alis.solutions/" class="btn btn-primary">Acessar</a>
                </div>
            </div>
        </div>
        <!-- Card #28 - ...  -->
        <div class="col-sm">
            <div class="topbar">
                <div class="align-img">
                    <img src="{{ asset('site/img/monkeypox.webp')}}" alt="Card image cap">
                </div>
                <div class="align-area" style="padding-top: 35px;">
                    <h5>Monkeypox</h5>
                </div>
                <div class="align-button">
                    <a href="https://covid-form.alis.solutions/" class="btn btn-primary">Acessar</a>
                </div>
            </div>
        </div>
    </div>

@endsection