@extends('site.layouts.template')

@section('content')

<section class="highlights" id="slideshow" >

	
    <div>
		<header>
			<h2 id="titulo-paginaAA" class="page-title" style="font-size: 20px;">{{$noticia->title}}</h2>
												<!-- -->
				 
				<!-- -->
																			<div class="header-title">
					<h3 id="subtitulo-pagina" style="font-size: 15px;">{{$noticia->description}}</h3>
				</div>
	</header>
 
	<span> <?php  echo $noticia->text; ?> </span>
	</div>	
</section>
	

@endsection