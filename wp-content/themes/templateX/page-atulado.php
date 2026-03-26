<?php 
/**
 * The template for displaying all single posts
 * Template Name: Atulado
 */
get_header();
//Buscar departamentos y farmacias
global $wpdb;

$tablaProductos=$wpdb->prefix.'atulado_productos';
$productos=$wpdb->get_results("SELECT * FROM ".$tablaProductos." ORDER BY nombre ASC");


?>
<link rel="stylesheet" type="text/css" href="<?php bloginfo('template_directory');?>/plugin/slick/slick.css"/>
<link rel="stylesheet" type="text/css" href="<?php bloginfo('template_directory');?>/plugin/slick/slick-theme.css"/>

<main id="contenedor_principal">
	<section id="" class="container">
		<div class="row">
			<div class="col-md-4 infoHome1">
				<div class="row">
					<h1 class="grande w-100"><?php the_title() ?></h1>
          <div class="lineaVertical"></div>					
				</div>
			</div>
			<div class="col-md-8 infoInternaTitulo">
				<div class="row">
          			<p class="especialParrafo">Es un programa enfocado en mejorar el nivel de adhesión al tratamiento de parte del paciente crónico, compartiendo, parte del costo y con ello, mejorar las posibilidades, que no exista abandono del tratamiento, de parte del paciente.</p>
				</div>
			</div>
			<div class="col-md-12" style="text-align: center;">
				<img class="img-fluid" src="<?php bloginfo('template_directory');?>/images/atulado-proceso.jpg" alt="">
			</div>
		</div>		
	</section>
</main>


<?php get_footer(); ?>