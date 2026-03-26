<!DOCTYPE html>
<html dir="ltr" lang="es">
<head>
	<meta http-equiv="content-type" content="text/html; charset=utf-8" />
	<link rel="icon" type="image/png" href="<?php bloginfo('template_directory');?>/images/favicon.png">
	<meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
	<meta name="theme-color" content="#f59f13">
	<link href="https://fonts.googleapis.com/css?family=Roboto:400,700&display=swap" rel="stylesheet">
	<?php wp_head(); ?>
	<!-- ****Open Graph**** -->
	<meta property="og:title" content="<?php the_title();?>" />
	<meta property="og:description" content="" />
	<meta property="og:url" content="<?php echo get_permalink(get_the_ID()) ?>" />
	<!-- 
		Utiliza imágenes de al menos 1.200 × 630 píxeles para optimizar la visualización en dispositivos de mayor resolución. Como mínimo, utiliza imágenes de 600 × 315 píxeles, con el fin de mostrar publicaciones de la página con enlace que incluyan imágenes de mayor tamaño.
	-->
	<meta property="og:image" content="" />
	<meta property="og:type"   content="website" /> 
	<meta property="og:locale" content="es_GT" />
	<meta property="og:site_name" content="IMDb" />
	<link href="https://fonts.googleapis.com/css?family=Open+Sans:400,600,700&display=swap" rel="stylesheet">
</head>
<style>
	.prueba{display: block;}
</style>
<!-- Google tag (gtag.js) -->
<script async src="https://www.googletagmanager.com/gtag/js?id=G-56P6QZY79F"></script>
<script>
  window.dataLayer = window.dataLayer || [];
  function gtag(){dataLayer.push(arguments);}
  gtag('js', new Date());

  gtag('config', 'G-56P6QZY79F');
</script>
<body <?php 
date_default_timezone_set('America/Guatemala');
body_class('no-transition stretched'); 
?>>
<?php
	//Variables de los paises
	$codigoArea='502';
	$telefono='2323-0000';
	$telefonoCodigo=$codigoArea.'23230000';
	$celular='4218-0844';
	$celularCodigo=$codigoArea.'42180844';
	$tipoDocumento='DPI';
	/*
	if($_SESSION['pais']=='HN'){
		$codigoArea='504';
		$telefono='9499-0484';
		$telefonoCodigo=$codigoArea.'94990484';
		$celular='9499-0484';
		$celularCodigo=$codigoArea.'94990484';
		$tipoDocumento='Cédula';
	}
	if($_SESSION['pais']=='PA'){
		$codigoArea='507';
		$telefono='6345-3320';
		$telefonoCodigo=$codigoArea.'63453320';
		$celular='6345-3320';
		$celularCodigo=$codigoArea.'63453320';
		$tipoDocumento='CIP';
	}
	if($_SESSION['pais']=='NI'){
		$codigoArea='505';
		$telefono='6345-3320';
		$telefonoCodigo=$codigoArea.'63453320';
		$celular='6345-3320';
		$celularCodigo=$codigoArea.'63453320';
		$tipoDocumento='Cédula';
	}
	if($_SESSION['pais']=='CR'){
		$codigoArea='502';
		$telefono='4218-0844';
		$telefonoCodigo=$codigoArea.'42180844';
		$celular='4218-0844';
		$celularCodigo=$codigoArea.'42180844';
		$tipoDocumento='Cédula';
	}*/
?>

<header class="menu-principal">	
	<nav id="menuSecunadario">
		<div class="container">
			<div class="row centrarContenido">
				<div class="infoMenuSecunadario">
					<div class="mail iconosInfoMS">
						<i class="far fa-envelope"></i>
						<span>soporte@paginawebguatemala.com</span>
					</div>					
					<div class="lineaVertical2"></div>
					<div class="whatapps iconosInfoMS">
						<i class="fab fa-whatsapp"></i> <a href="https://api.whatsapp.com/send?phone=<?php echo $celularCodigo;?>" style="color: #fff;text-decoration: none;" target="_blank"><span><a class="numeroTel" href="tel:<?php echo $celularCodigo;?>">(<?php echo $codigoArea;?>) <?php echo $celular;?></a></span></a>
					</div>
					 
				</div>
				<?php
						wp_nav_menu( array(
						    'theme_location'    => 'secundario',
						));
				?>
				<div class="paises">
				<?php
					if($_SESSION['pais']=='HN'){
				?>
					<p class="tituloPaisSelec"><img class="img-fluid banderaHome" src="<?php bloginfo('template_directory');?>/images/bandera-honduras.jpg"> Honduras <span><i class="fas fa-sort-down"></i></span></p> 
					<div class="menuPaises">
						<p><a href="<?php echo get_permalink(6) ?>/?pais=GT"><img class="img-fluid banderaHome" src="<?php bloginfo('template_directory');?>/images/bandera-guatemala.jpg"> Guatemala</a></p>
						<p><a href="<?php echo get_permalink(6) ?>/?pais=NI"><img class="img-fluid banderaHome" src="<?php bloginfo('template_directory');?>/images/bandera-nicaragua.jpg"> Nicaragua</a></p>
						<p><a href="<?php echo get_permalink(6) ?>/?pais=PA"><img class="img-fluid banderaHome" src="<?php bloginfo('template_directory');?>/images/bandera-panama.jpg"> Panamá</a></p>
						<p><a href="<?php echo get_permalink(6) ?>/?pais=CR"><img class="img-fluid banderaHome" src="<?php bloginfo('template_directory');?>/images/bandera-costarica.jpg"> Costa Rica</a></p>
					</div>
				<?php
					}elseif($_SESSION['pais']=='PA'){
				?>
					<p class="tituloPaisSelec"><img class="img-fluid banderaHome" src="<?php bloginfo('template_directory');?>/images/bandera-panama.jpg"> Panamá <span><i class="fas fa-sort-down"></i></span></p> 
					<div class="menuPaises">
						<p><a href="<?php echo get_permalink(6) ?>/?pais=GT"><img class="img-fluid banderaHome" src="<?php bloginfo('template_directory');?>/images/bandera-guatemala.jpg"> Guatemala</a></p>
						<p><a href="<?php echo get_permalink(6) ?>/?pais=HN"><img class="img-fluid banderaHome" src="<?php bloginfo('template_directory');?>/images/bandera-honduras.jpg"> Honduras</a></p>
						<p><a href="<?php echo get_permalink(6) ?>/?pais=NI"><img class="img-fluid banderaHome" src="<?php bloginfo('template_directory');?>/images/bandera-nicaragua.jpg"> Nicaragua</a></p>
						<p><a href="<?php echo get_permalink(6) ?>/?pais=CR"><img class="img-fluid banderaHome" src="<?php bloginfo('template_directory');?>/images/bandera-costarica.jpg"> Costa Rica</a></p>
					</div>
				<?php
					}elseif($_SESSION['pais']=='NI'){
				?>
							<p class="tituloPaisSelec"><img class="img-fluid banderaHome" src="<?php bloginfo('template_directory');?>/images/bandera-nicaragua.jpg"> Nicaragua <span><i class="fas fa-sort-down"></i></span></p> 
							<div class="menuPaises">
								<p><a href="<?php echo get_permalink(6) ?>/?pais=GT"><img class="img-fluid banderaHome" src="<?php bloginfo('template_directory');?>/images/bandera-guatemala.jpg"> Guatemala</a></p>
								<p><a href="<?php echo get_permalink(6) ?>/?pais=HN"><img class="img-fluid banderaHome" src="<?php bloginfo('template_directory');?>/images/bandera-honduras.jpg"> Honduras</a></p>
								<p><a href="<?php echo get_permalink(6) ?>/?pais=PA"><img class="img-fluid banderaHome" src="<?php bloginfo('template_directory');?>/images/bandera-panama.jpg"> Panamá</a></p>
								<p><a href="<?php echo get_permalink(6) ?>/?pais=CR"><img class="img-fluid banderaHome" src="<?php bloginfo('template_directory');?>/images/bandera-costarica.jpg"> Costa Rica</a></p>
							</div>
							<?php
					}elseif($_SESSION['pais']=='CR'){
				?>
							<p class="tituloPaisSelec"><img class="img-fluid banderaHome" src="<?php bloginfo('template_directory');?>/images/bandera-costarica.jpg"> Costa Rica <span><i class="fas fa-sort-down"></i></span></p> 
							<div class="menuPaises">
								<p><a href="<?php echo get_permalink(6) ?>/?pais=GT"><img class="img-fluid banderaHome" src="<?php bloginfo('template_directory');?>/images/bandera-guatemala.jpg"> Guatemala</a></p>
								<p><a href="<?php echo get_permalink(6) ?>/?pais=HN"><img class="img-fluid banderaHome" src="<?php bloginfo('template_directory');?>/images/bandera-honduras.jpg"> Honduras</a></p>
								<p><a href="<?php echo get_permalink(6) ?>/?pais=NI"><img class="img-fluid banderaHome" src="<?php bloginfo('template_directory');?>/images/bandera-nicaragua.jpg"> Nicaragua</a></p>
								<p><a href="<?php echo get_permalink(6) ?>/?pais=PA"><img class="img-fluid banderaHome" src="<?php bloginfo('template_directory');?>/images/bandera-panama.jpg"> Panamá</a></p>
							</div>
				<?php
					}else{
						
				?>
					<p class="tituloPaisSelec"><img class="img-fluid banderaHome" src="<?php bloginfo('template_directory');?>/images/bandera-guatemala.jpg"> Guatemala <span><i class="fas fa-sort-down"></i></span></p> 
					
					<div class="menuPaises">
						<p><a href="<?php echo get_permalink(6) ?>/?pais=HN"><img class="img-fluid banderaHome" src="<?php bloginfo('template_directory');?>/images/bandera-honduras.jpg"> Honduras</a></p>
						<p><a href="<?php echo get_permalink(6) ?>/?pais=NI"><img class="img-fluid banderaHome" src="<?php bloginfo('template_directory');?>/images/bandera-nicaragua.jpg"> Nicaragua</a></p>
						<p><a href="<?php echo get_permalink(6) ?>/?pais=PA"><img class="img-fluid banderaHome" src="<?php bloginfo('template_directory');?>/images/bandera-panama.jpg"> Panamá</a></p>
						<p><a href="<?php echo get_permalink(6) ?>/?pais=CR"><img class="img-fluid banderaHome" src="<?php bloginfo('template_directory');?>/images/bandera-costarica.jpg"> Costa Rica</a></p>
					</div>
					 
				<?php
					}
				?>
				</div>


			</div>
		</div>
	</nav>	
	<nav id="menuPrincipal" class="navbar navbar-expand-md navbar-light" role="navigation">		
		<div class="container">	
			<div class="row centrarInfo" style="flex: 1">
				<!-- Brand and toggle get grouped for better mobile display -->
				<div id="logo" class="mr-auto">
					<a class="navbar-brand" href="<?php echo esc_url(home_url('/')) ?>">
						<img class="img-fluid" src="<?php bloginfo('template_directory');?>/images/logo_mas_salud.png" alt="Mas Salud - Farmandia">
					</a>
				</div>
				<div class="botonMenuCel">
					<button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
					    <span class="navbar-toggler-icon"></span>
					</button>
				</div>
				<div class="itemsMenu">
					<?php
						wp_nav_menu( array(
						    'theme_location'    => 'primary',
						    'depth'             => 2,
						    'container'         => 'div',
						    'container_class'   => 'collapse navbar-collapse',
						    'container_id'      => 'navbarSupportedContent',
						    'menu_class'        => 'nav navbar-nav',
						    'fallback_cb'       => 'WP_Bootstrap_Navwalker::fallback',
						    'walker'            => new WP_Bootstrap_Navwalker()
						));
					?>
				</div>
			</div>
		</div>
	</nav>	
</header>
<?php 
$id = get_the_ID(); 
if($id==6){

?>
<section id="bannerPrincipal">
	<div class="contenedorBanner">
  		<div id="carouselCaptions" class="carousel slide" data-ride="carousel">
    		<div class="carousel-inner">
      			<div class="carousel-item active">
        			<img 
        				srcset="
        					<?php bloginfo('template_directory');?>/images/banner1.jpg 1x" 
        				src="<?php bloginfo('template_directory');?>/images/banner1.jpg"  
        				class="d-block w-100" 
        				alt="...">
      			</div>
				<div class="carousel-item">
        			<img 
        				srcset="
        					<?php bloginfo('template_directory');?>/images/banner2.jpg 1x" 
        				src="<?php bloginfo('template_directory');?>/images/banner2.jpg" 
        				class="d-block w-100" 
        				alt="...">
      			</div>
    		</div>
    		<a class="carousel-control-prev" href="#carouselCaptions" role="button" data-slide="prev">
      			<span class="carousel-control-prev-icon" aria-hidden="true"></span>
      			<span class="sr-only">Previous</span>
    		</a>
    		<a class="carousel-control-next" href="#carouselCaptions" role="button" data-slide="next">
      			<span class="carousel-control-next-icon" aria-hidden="true"></span>
      			<span class="sr-only">Next</span>
    		</a>
  		</div>
	</div>
</section>
<?php 
}else{
	if($id!=223 and $id!=277 and $id!=279 and $id!=280 and $id!=282 and $id!=328 and $id!=326 and $id!=324 and $id!=492 and $id!=705){

	
?>
<section id="bannerPrincipal">
	<div class="contenedorBanner">
  		<div id="carouselCaptions" class="carousel slide" data-ride="carousel">
    		<div class="carousel-inner">
      			<div class="carousel-item active">
        			<img 
        				src="<?php bloginfo('template_directory');?>/images/banner-interno.jpg"  
        				class="d-block w-100" 
        				alt="...">
      			</div>
				<div class="carousel-item">
        			<img 
        				 
        				src="<?php bloginfo('template_directory');?>/images/banner-interno.jpg"  
        				class="d-block w-100" 
        				alt="...">
      			</div>
    		</div>
    		<a class="carousel-control-prev" href="#carouselCaptions" role="button" data-slide="prev">
      			<span class="carousel-control-prev-icon" aria-hidden="true"></span>
      			<span class="sr-only">Previous</span>
    		</a>
    		<a class="carousel-control-next" href="#carouselCaptions" role="button" data-slide="next">
      			<span class="carousel-control-next-icon" aria-hidden="true"></span>
      			<span class="sr-only">Next</span>
    		</a>
  		</div>
	</div>
</section>
<?php } }?>