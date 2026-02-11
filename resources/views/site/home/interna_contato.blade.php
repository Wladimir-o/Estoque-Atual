@extends('site.layouts.template')

@section('content')

<section class="highlights" id="slideshow" >

	
    <div>
		<header>
			<h2 id="titulo-paginaAA" class="page-title" style="font-size: 40px;">{{$contato->nome}}</h2>
												<!-- -->
				 
				<!-- -->
																			<div class="header-title">
					<h3 id="subtitulo-pagina" style="font-size: 15px;">{{$contato->assunto}}</h3>
				</div>
	</header>
 
	<span> <?php  echo $contato->nome; ?> </span>
	</div>	
</section>
	

@endsection