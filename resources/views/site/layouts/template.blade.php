<style>
	.notifique b {
		color: white;
	}
</style>


<html lang="pt-BR">


<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0" />
	<meta http-equiv="X-UA-Compatible" content="IE=edge" />
	<meta name="description" content="Mais do que você imagina." />
	<meta name="keywords" content="governo,estado de pernambuco,pe,gov,gov pe, perícias médicas, sassepe, hse, hospital dos servidores, irh" />
	<meta property="og:locale" content="pt_BR">
	<meta property="og:url" content="http://www.irh.pe.gov.br/">
	<meta property="og:title" content=" ESTOQUE ">
	<meta property="og:site_name" content=" CIEVSSSS">
	<meta property="og:description" content="Mais do que você imagina.">
	<meta property="og:type" content="website">
	<meta property="og:image" content="http://www.irh.pe.gov.br/images/imagem-capa-fb.png">
		<meta property="og:image:type" content="image/png" -->
		<meta property="og:image:width" content="800">
		<meta property="og:image:height" content="600">
		<meta property="fb:app_id" content="1922752594625313" />

		<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.0.0/dist/css/bootstrap.min.css" integrity="sha384-Gn5384xqQ1aoWXA+058RXPxPg6fy4IWvTNh0E263XmFcJlSAwiGgFAW/dAiS6JXm" crossorigin="anonymous">

		<link rel="canonical" href="http://www.pe.gov.br/" />
		<link rel="shortcut icon" type="image/x-icon" href="/templates/govpe/favicon.ico">
		<link href="https://fonts.googleapis.com/css?family=Lato:400,700,900" rel="stylesheet">
		<link rel="stylesheet" href=" {{ asset('site/css/style.css') }}">

		<link rel="stylesheet" href="{{ asset('site/css/font-awesome.css') }}">
		<link rel="stylesheet" href=" {{ asset('site/css/selectric.css') }}">
		<!-- Joomla! includes -->

		<base href="#" />
		<meta http-equiv="content-type" content="text/html; charset=utf-8" />
		<meta name="keywords" content="governo,estado de pernambuco,pe,gov,gov pe, perícias médicas, sassepe, hse, hospital dos servidores, irh" />
		<meta name="description" content="Mais do que você imagina." />

		<title> Inventário Ses</title>

		<link href="/templates/govpe/favicon.ico" rel="shortcut icon" type="image/vnd.microsoft.icon" />
		<link href="{{ asset('site/css/template.css') }}" rel="stylesheet" type="text/css" />
		<link href="{{ asset('site/css/contrast.css') }}" rel="stylesheet" type="text/css" />
		<link href=" {{ asset('site/css/unslider-dots.css') }}" rel="stylesheet" type="text/css" />
		<link href=" {{ asset('site/css/unslider.css') }}" rel="stylesheet" type="text/css" />

		<script src=" {{ asset('site/js/jquery.min.js') }}" type="text/javascript"></script>
		<script src="{{ asset('site/js/jquery-noconflict.js') }}" type="text/javascript"></script>
		<script src=" {{ asset('site/js/jquery-migrate.min.js') }}" type="text/javascript"></script>
		<script src=" {{ asset('site/js/caption.js') }}" type="text/javascript"></script>
		<script src=" {{ asset('site/js/logic.js') }}" type="text/javascript"></script>
		<script src="{{ asset('site/js/unslider-min.js') }}" type="text/javascript"></script>
		<script src=" {{ asset('site/js/mod_destcarr.js') }}" type="text/javascript"></script>

		<script type="text/javascript">
			jQuery(window).on('load', function() {
				new JCaption('img.caption');
			});
		</script>

</head>

<body style="visibility:hidden" onload="document.getElementsByTagName('body')[0].style.cssText ='';">
	<script src="{{ asset('site/js/scripts.js') }}"></script>
	<script src="{{ asset('site/js/jquery.selectric.min.js') }}"></script>
	<script src="{{ asset('site/js/tabs.js') }}"></script>


	<div id="container">
		<header id="main_header">
			<div class="row">
				<div class="mobile-four twelve columns nopadding">
					<div class="side-menu">

						<script type="text/javascript">
							jQuery.noConflict();
							(function($) {
								$(function() {
									$('.active > ul').toggle();
									$('.active_filho').click().parent().parent().addClass('active');
									$('.active > ul').show();
								});
							})(jQuery);
						</script>
					</div>
					<div class="top-menu">
						<script>
							// Read cookie
							function getCookie(strCookie) {
								var strName = strCookie + "=";
								var arrCookies = document.cookie.split(';');
								for (var i = 0; i < arrCookies.length; i++) {
									var strValorCookie = arrCookies[i];
									while (strValorCookie.charAt(0) == ' ') {
										strValorCookie = strValorCookie.substring(1, strValorCookie.length);
									}
									if (strValorCookie.indexOf(strName) == 0) {
										return strValorCookie.substring(strName.length, strValorCookie.length);
									}
								}
								return '';
							}

							// Set cookie
							function setCookie(name, value, expires, path, domain, secure) {
								// set time, it's in milliseconds
								var today = new Date();
								today.setTime(today.getTime());

								/* if the expires variable is set, make the correct expires time, the current script below will set
								it for x number of days, to make it for hours, delete * 24, for minutes, delete * 60 * 24 */
								path = '/';
								if (expires) {
									expires = expires * 1000 * 60 * 60 * 24;
								}
								var expires_date = new Date(today.getTime() + (expires));
								document.cookie = name + "=" + escape(value) +
									((expires) ? ";expires=" + expires_date.toGMTString() : "") +
									((path) ? ";path=" + path : "") +
									((domain) ? ";domain=" + domain : "") +
									((secure) ? ";secure" : "");
							}

							// Erase cookie
							function eraseCookie(name) {
								setCookie(name, '', -1);
							}

							jQuery.noConflict();
							(function($) {
								$(function() {
									//Pega a temperatura 
									$.ajax({
										url: 'http://api.weatherunlocked.com/api/current/-8.05428,-34.8813?app_id=6ec55f2f&app_key=ebefdb91fcc7ba69d7bbc624a7534ec4',
										type: 'GET',
										crossDomain: true,
										dataType: 'text',
										success: function(data) {
											let jsonObject = JSON.parse(data);
											$(".weather").empty();
											$(".weather").append(jsonObject.temp_c + "° C");
										}
									});

									//aumenta o tamanho da fonte 

									$("#aumentar-fonte").click(function() {
										var size = $("*").css('font-size');

										size = size.replace('px', '');
										size = parseInt(size) + 1;

										$("*").animate({
											'font-size': size + 'px'
										});
										return false;
									});

									$("#diminuir-fonte").click(function() {
										var size = $("*").css('font-size');

										size = size.replace('px', '');
										size = parseInt(size) - 1;

										$("*").animate({
											'font-size': size + 'px'
										});
										return false;
									});

									//controle de contraste
									var cookieContrast = getCookie("highContrast");
									if (cookieContrast == "highContrast") {
										$("body").addClass("highContrast");
									}
									$("a.highContrast").click(function() {
										var x = getCookie("highContrast");
										if (x == "highContrast") {
											$("body").removeClass("highContrast");
											eraseCookie("highContrast");
										} else {
											$("body").addClass("highContrast");
											setCookie("highContrast", "highContrast");
										}
										return (false);
									});

								});
							})(jQuery);
						</script>

						<span class="weather">28° C</span>
						<ul class="social-list">
							<li><a target="_blank" href="https://www.facebook.com/IRH-Instituto-de-Recursos-Humanos-525542520889651/"></a></li>
							<li><a target="_blank" href="https://www.flickr.com/photos/135664237@N06/"></a></li>
							<li><a target="_blank" href="/"></a></li>
							<li><a target="_blank" href="https://www.youtube.com/channel/UCXysBPARJtve3HKTsHJTu4A"></a></li>
						</ul>
						<ul class="accessibility">
							<li><a id="aumentar-fonte" href="javascript:void(0);">A+</a></li>
							<li><a id="diminuir-fonte" href="javascript:void(0);">A-</a></li>
							<li><a id="acessibilidade" href="/acessibilidade/41-acessibilidade/34-acessibilidade">Acessibilidade</a></li>
							<li><a href="javascript:void(0);" class="change-contrast">Alto Contraste</a></li>
							<li><a href="/mapa-do-site/42-mapa-do-site/35-mapa-do-site">Mapa do Site</a></li>
						</ul>
					</div>

					<style type="text/css">
						.logo {
							background: url('http://localhost/estoque/public/site/img/cievs.png') center top no-repeat !important;


						}
					</style>
					<h1><br><br><br><br>
						<div class="logo" style="width: 900px;height: 292px;float:left;">
						</div>/


						<div class="wrap-show-menu">
							<a href="javascript:void(0);" class="show-menu c-hamburger c-hamburger--htx "><span>&#9776;</span></a>
						</div><br><br>

						<ul class="aux-menu" ; style="padding-right: 50px;    margin-left: 186px">
						</ul>
						<!--                    
						<div class="search-bar">
							<div id="busca-home" class="search" method="get">
								<label style="margin-bottom: -1px;">
									<select id="category-select" name="category-select">
										<option value="" selected="selected">Assunto</option>

										<option value="13">Notícias</option>
										<option value="19">Agravos</option>
									</select>
								</label>

							<input type="text" name="s" id="s" placeholder="Pesquisar">
								<input id="boom" type="submit" value="" style="padding: 28px 40px 19px 40px;"> -->
				</div>

				<script type="text/javascript">
					jQuery.noConflict();
					(function($) {
						$(function() {
							$("#boom").click(function(event) {

								var category_selected = $("#category-select").val();
								var campo_busca = $("#s").val();
								var url = 'index.php?option=com_buscasite&busca=' + campo_busca + '&catid=' + category_selected;

								window.location.href = url;

							});

							// $('#s').keypress(function(e) {
							//     if(e.which == 13) {
							// 		var category_selected = $("#category-select").val();
							// 		var campo_busca = $(this).val();
							// 		var url = 'index.php?option=com_buscasite&busca='+campo_busca+'&catid='+category_selected;

							// 		window.location.href= url;
							//     }
							// });

						})(jQuery);



					});

					jQuery(document).ready(function() {
						jQuery('#s').keypress(function(e) {
							if (e.which == 13) {
								var category_selected = jQuery("#category-select").val();
								var campo_busca = jQuery(this).val();
								var url = 'index.php?option=com_buscasite&busca=' + campo_busca + '&catid=' + category_selected;

								window.location.href = url;
							}
						});

					});
					jQuery(document).ready(function() {
						jQuery('#boom').click(function(e) {

							var category_selected = jQuery("#category-select").val();
							var campo_busca = jQuery("#s").val();
							var url = 'index.php?option=com_buscasite&busca=' + campo_busca + '&catid=' + category_selected;

							window.location.href = url;
						});

					});
				</script>
			</div>
	</div>
	</div>
	</header>
	<div id="content" class="descubra-pe internal page-governo contato governo-mapa_do_trabalho governo mapa_do_site secretarias servicos orgaos governo-prefeituras governo-governador ">
		<div class="row">
			<div class="mobile-four push-two ten columns">
				<style type="text/css">
					.page-header {
						display: none;
					}
				</style>
				<div id="content">
					<div class="row">
						<div class="mobile-four twelve columns nopadding">
							<div class="home">
								<!-- Módulo de destaque -->
								<link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">
								<style type="text/css">
									.unslider-arrow {
										margin-top: -25%;
									}

									.wrap-image>img {
										max-width: 480px;
									}

									.unslider-arrow>i {
										font-size: 100px;
										color: #25AAE1;
									}
								</style>
								<div id="teste">

									@yield("content")

									<br><br><br>

									<!-- Módulo de acontece -->
									<?php $rota = Route::getCurrentRoute()->getName();
									if ($rota != 'notifique_formulario_dinamico' and $rota != 'notifique.contato') {
									?>
										<?php if (isset($noticias)) { ?>
											<div style="margin-top: 35px" class="modulo-noticias  page-content page-governo blog blog-list post post-header">

												<!-- <h3>Ultimas<br><span>Notícias</span></h3>
													<div class="row" style="background-color:white">
														<div class="mobile-four twelve columns">
															<div class="blog-list">
																intem 
																@forelse($noticias as $noticia)
																<div class="post row">
																	<div class="post-img mobile-four two columns" style="display:none">
																		<figure>
																			<img src="/" alt="" />
																		</figure>
																	</div>
																	<div class="post-header mobile-four ten columns">
																		<small class="categories">
																			<a href="/noticias" title="Notícias">
																				Matérias</a>
																		</small>
																		<h2>
																			<a href="{{ route('noticias.index_interna', $noticia->id) }}">
																				{{$noticia->title}} </a>
																		</h2>


																	</div>-->
												<!--<div class="post-footer mobile-four two columns">
																		<ul class="datetime">
																			<li>
																				<i class="icon icon-calendar"></i> {{$noticia->created_at->format('d/m/Y ')}}
																			</li>
																			<li>
																				<i class="icon icon-time"></i> {{$noticia->created_at->format('H:i')}}
																			</li>
																		</ul>
																		<div class="addthis_inline_share_toolbox"></div>
																	</div>
																</div>
																@empty
																<p>Não possui Notícias.</p>
																@endforelse
																 intem -->

											</div>
								</div>
							</div>
						</div>
					<?php }  ?>
					<div class="row">

						<p>&nbsp;</p>
						<?php if (count($noticias) < 0) { ?>
							<a href="/noticias" target="_blank"><button style="margin-top: 20px;" class="btn btn-blue" type="button" name="button">Leia Mais</button></a>
						<?php } ?>
						<p>&nbsp;</p>
					</div>

					<!-- Módulo de serviços 
											<section class="online-services">
												<br>
												{{-- <h3 class="title-section">Portal<span>CIEVSWWW</span></h3> --}}
												<div id="tabs" class="c-tabs no-js">
													<div class="c-tabs-nav">

														<a href="" class="c-tabs-nav__link is-active">
															<span class="wrap-icon">
																<i class="icon" style="background-image: url('/images/icons/icon-usario-sassepe.png');background-size:60%;background-position:center"></i>

													
														
									</div>
								</div>
							</div>
						</div>
						

						<div class="row">
							<div class="mobile-four twelve  columns">


				

							

									<figure class="row">
									</figure>



									


								</div>
							<?php } ?>
							</div>

						</div>

					</div>

				</div>

			</div>

			<footer>
				<div class="row">
					<div class="mobile-four push-two ten columns">

						<div class="wrap-sitemap">
							<ul>
								<li class="sitemap-title">
									<a href="{{ route('index')}}">
									
									</a>
								</li>

							
							<ul>
								

							</ul>

							
						</div>
			</footer>
		</div>  End container -->
					<script src="https://code.jquery.com/jquery-3.2.1.slim.min.js" integrity="sha384-KJ3o2DKtIkvYIK3UENzmM7KCkRr/rE9/Qpg6aAZGJwFDMVNA/GpGFF93hXpG5KkN" crossorigin="anonymous"></script>
					<script src="https://cdn.jsdelivr.net/npm/popper.js@1.12.9/dist/umd/popper.min.js" integrity="sha384-ApNbgh9B+Y1QKtv3Rn7W3mgPxhU9K/ScQsAP7hUibX39j7fakFPskvXusvfa0b4Q" crossorigin="anonymous"></script>
					<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.0.0/dist/js/bootstrap.min.js" integrity="sha384-JZR6Spejh4U02d8jOt6vLEHfe/JQGiRRSQQxSfFWpi1MquVdAyjUar5+76PVCmYl" crossorigin="anonymous"></script>
</body>

</html>