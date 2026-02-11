@extends('site.layouts.template')

@section('content')
<!DOCTYPE html>
<html lang="pt-br">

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

	#elemento {
		padding: 60px 50px;
	}

	input {

		background-color: #0097da;
		color: "dark grey";
	}

	.redes-socias {
		padding: 80px 20px;
	}

	/* .emzxwp .wixui .tAQsZB .zKbzSQ {
		color: var(--corvid-color, rgb(var(--txt, var(--color_15))));
		font: var(--fnt, var(--font_5));
		margin-bottom: 0;
		margin-left: var(--corvid-border-width, var(--brw, 0));
		margin-right: var(--corvid-border-width, var(--brw, 0));
		margin-top: calc(-1 * var(--corvid-border-width, var(--brw, 0)));
		position: relative;
		transition: var(--trans2, color .4s ease 0s);
		white-space: nowrap; */
</style>

<head>
	<meta charset="UTF-8">
	<meta http-equiv="X-UA-Compatible" content="IE=edge">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>Contato</title>

</head>

<section>
	<h1>Contato</h1>
	<hr style="border-top: 4px solid rgb(0 0 0 / 57%);">
	<div style="display: inline-block; width:100%;vertical-align: top;">


		@if (session()->has('message'))
		<div class="alert alert-success" style="background-color: #28A745; color: #fff;">
			{{ session('message') }}
		</div>
		@endif

		<form action="{{ route('create_contato') }}" method="POST">
			<input type="hidden" name="_token" value="{{csrf_token()}}">
			<div style="float: right; width: 60%;">
				<div>
					<div>
						<label for="nome"></label>
						<br>
						<input type="text" id="nome" name="nome" size="60" placeholder="Nome *" style="color:white">
					</div>
					<div>
						<label for="endereco"></label>
						<br>
						<input type="text" id="email" name="email" placeholder="Email *" size="60" style="color:white">
					</div>
					<div>
						<label for="telefone"></label>
						<br>
						<input type="text" id="assunto" name="assunto" placeholder="Assunto *" size="60" style="color:white">
					</div>
					<label for="observacoes"></label>
					<br>
					<input type="text" name="observacoes" placeholder="Observacões *" id="observacoes" style="height:200px ;width:500px; color:white ;padding: 10px 15px 95px" />
				</div>
				<br>
				<input type="submit" class="btn btn-primary" value="Enviar" style="margin-right: 8%;">
		</form>
	</div>

	<div class="redes-socias">
		<a href="http://www.facebook.com/cievs.pernambuco" target="_blank"> <img src="https://static.wixstatic.com/media/ed86bdfa6aecf88649d305e11d76ac33.wix_mp/v1/fill/w_28,h_28,al_c,usm_0.66_1.00_0.01,enc_auto/ed86bdfa6aecf88649d305e11d76ac33.wix_mp"></a>
		<a href="http://twitter.com/cievspe" target="_blank"> <img src="https://static.wixstatic.com/media/c9d3494be883cc2bd520386fed30f296.png/v1/fill/w_28,h_28,al_c,q_85,usm_0.66_1.00_0.01,enc_auto/c9d3494be883cc2bd520386fed30f296.png"></a>
		<a href="https://webmail.saude.pe.gov.br/owa/auth/logon.aspx?replaceCurrent=1&amp;url=https%3a%2f%2fwebmail.saude.pe.gov.br%2fowa%2f" target="blank"> <img src="class=emzxwp wixui-button_label">@</span></a>


		<div class="font_8" style="line-height:normal; font-size:13px; display: inline;" id="elemento">
			<p>Telefone: 3184-0192(Horário institucional)</p>
			<p>3184-0191(Horário institucional)</p>
			<p>Email <a href="mailto:cievs.pe.saude@gmail.com">cievs.pe.saude@gmail.com</a></p>
		</div>
	</div>


</html>
</section>

@endsection