<?php 
/**
 * The template for displaying all single posts
 * Template Name: Promociones
 */
get_header();
//Buscar departamentos y farmacias
global $wpdb;

$tipoProducto='1';
$whereProducto='guatemala=1';
if($_SESSION['pais']=='HN'){
	$tipoProducto='2';
	$whereProducto='honduras=2';
}
if($_SESSION['pais']=='PA'){
	$tipoProducto='3';
	$whereProducto='panama=3';
}
$tablaProductos=$wpdb->prefix.'atulado_productos';
$productos=$wpdb->get_results("SELECT * FROM ".$tablaProductos." WHERE $whereProducto ORDER BY nombre ASC");


?>
<link rel="stylesheet" type="text/css" href="<?php bloginfo('template_directory');?>/plugin/slick/slick.css"/>
<link rel="stylesheet" type="text/css" href="<?php bloginfo('template_directory');?>/plugin/slick/slick-theme.css"/>

<main id="contenedor_principal">
	<section id="" class="container">
		<h1>Beneficios</h1>
        <div class="row">
        <div class="col-md-6">
        <img class="img-fluid" src="<?php bloginfo('template_directory');?>/images/amlodipino5 - 3+1.jpg" alt="">
        </div>
        <div class="col-md-6">
        <img class="img-fluid" src="<?php bloginfo('template_directory');?>/images/amlodipino10 - 2+1.jpg" alt="">
        </div>
        </div>
        
        <div class="row">
        <div class="col-md-6">
        <img class="img-fluid" src="<?php bloginfo('template_directory');?>/images/atorvastatina20 - 2+1.jpg" alt="">
        </div>
        <div class="col-md-6">
        <img class="img-fluid" src="<?php bloginfo('template_directory');?>/images/ciprofibrato100 - 2+1.jpg" alt="">
        </div>
        </div>
        
        <div class="row">
        <div class="col-md-6">
        <img class="img-fluid" src="<?php bloginfo('template_directory');?>/images/rosuvastatina10 - 3+1.png" alt="">
        </div>
        <div class="col-md-6">
        <img class="img-fluid" src="<?php bloginfo('template_directory');?>/images/rosuvastatina20 - 3+1.png" alt="">
        </div>
        </div>
        
        <div class="row">
        <div class="col-md-6">
        <img class="img-fluid" src="<?php bloginfo('template_directory');?>/images/losartan50 - 2+1.jpg" alt="">
        </div>
        <div class="col-md-6">
        <img class="img-fluid" src="<?php bloginfo('template_directory');?>/images/losartan100 - 2+1.png" alt="">
        </div>
        </div>
        
        <div class="row">
        <div class="col-md-6">
        <img class="img-fluid" src="<?php bloginfo('template_directory');?>/images/pantoprazol40 - 2+1.png" alt="">
        </div>
        </div>
	</section>
</main>

<script type="text/javascript" src="<?php bloginfo('template_directory');?>/plugin/slick/slick.min.js"></script>
<?php get_footer(); ?>