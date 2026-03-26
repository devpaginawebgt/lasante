<!DOCTYPE html>
<html dir="ltr" lang="es">
<head>
	<meta http-equiv="content-type" content="text/html; charset=utf-8" />
	<meta name="google" content="notranslate" />
	<link rel="icon" type="image/png" href="<?php bloginfo('template_directory');?>/images/favicon.png">
	<meta name="viewport" content="width=device-width, initial-scale=1" />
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
<body <?php date_default_timezone_set('America/Guatemala'); body_class('no-transition stretched'); ?>>
