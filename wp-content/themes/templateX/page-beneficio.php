<?php 
/**
 * The template for displaying all single posts
 * Template Name: Beneficios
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
if($_SESSION['pais']=='CR'){
	$tipoProducto='5';
	$whereProducto="costarica=5";
}
if($_SESSION['pais']=='NI'){
	$tipoProducto='4';
	$whereProducto="nicaragua=4";
}
$tablaProductos=$wpdb->prefix.'atulado_productos';

$productos=$wpdb->get_results("SELECT * FROM ".$tablaProductos." WHERE $whereProducto AND id NOT IN (53,54,55,56) ORDER BY nombre ASC");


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
          			<p class="especialParrafo">Los pacientes miembros del programa <img class="logoImg" src="<?php bloginfo('template_directory');?>/images/logo_mas_salud.png" alt="Mas salud">, gozarán del beneficio de un original gratuito, por la compra de dos originales de la misma marca. La compra de los dos originales, se puede efectuar bajo dos modalidades: compra única o compra acumulable.</p>
				</div>
			</div>
		</div>
		<div id="buscarProducto">
			<h3>PRODUCTOS PARTICIPANTES</h3>
			<p>Encuentra más detalle sobre cada producto:</p>
			<form id="formularioBuscarFarmacia">
				<?php wp_nonce_field(get_permalink()); ?>
				<div class="form-row">
			    	<div class="form-group col-md-4">
      					<label for="seleccionaProducto"></label>
      					<select id="seleccionaProducto" class="form-control custom-select-lg">
        					<option selected>Seleccione tu producto</option>
        					<?php  
						        //Obtener cadenas
								foreach ($productos as $producto) {
							?>
								<option value="<?php echo $producto->id ?>"><?php echo $producto->nombre ?></option>
							<?php
								}
					        ?>
      					</select>
    				</div>
    				<div class="col-md-2 botonBuscarFarmacias">
    					<button id="btnMasInformacionProducto"  type="submit" class="btn btn-primary btn-lg"><span id="spinnerBuscarProducto" class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span> Más información</button>
    				</div>
			  	</div>
			</form>
		</div>
		<div id="alertaProducto" class="alert alert-primary" role="alert">
			  
		</div>
		<div id="cargandoProducto" class="justify-content-center">
			  	<div class="spinner-grow text-primary" role="status">
			  		<span class="sr-only">Loading...</span>
				</div>
				<div class="spinner-grow text-primary" role="status">
			  		<span class="sr-only">Loading...</span>
				</div>
				<div class="spinner-grow text-primary" role="status">
			  		<span class="sr-only">Loading...</span>
				</div>
		</div>
		<div id="infoProducto" class="row">			
			<div class="col-md-5">
				<div class="imagenProducto">
					<img class="img-fluid" src="<?php bloginfo('template_directory');?>/images/maximum-d3-cb-1.jpg" alt="">
				</div>
			</div>
			<div id="infoProductoEs" class="col-md-7">
				<h2 class="tituloProducto">Dutaflox</h2>
				<p class="infoProducto">En la compra de <span class="colorAzul">2 cajas de <span class="nombreProducto">Dutaflox</span> </span>(<span class="descripcionProducto">Dutasteride 0.5 mg x caja de 30 Tabletas Recubiertas</span>) <span class="colorAzul">recibe <span class="nombreBeneficio">30 tabletas recubiertas</span></span>. Un <span class="colorRojo">máximo <span class="maximoProducto">4</span> canjes anuales.</span></p>
				<h3>Informacion de <span class="nombreProducto2">Dutaflox</span></h3>
				<p class="info">Lorem ipsum dolor sit amet, consectetur adipisicing elit. Voluptatem a quaerat sequi fugit? Ex ipsam, dolorum vel, illo optio numquam laboriosam! Fugit eum fuga quis sed, deserunt incidunt a magnam!</p>
			</div>
			
		</div>
		<div id="productosImg" class="row autoplay">
			<?php 
			foreach ($productos as $producto) {
				if($producto->imagen){
			?>
			<div class="contenedorImgProducto">
				<img 
					class="w-100"
					style="aspect-ratio: 1/1; object-fit: contain;"
					src="<?php bloginfo('template_directory');?>/<?php echo $producto->imagen; ?>" 
					alt="<?php echo $producto->nombre; ?>">
			</div>
			<?php 	
			}
			} 
			?>			
		</div>
	</section>
</main>

<script type="text/javascript" src="<?php bloginfo('template_directory');?>/plugin/slick/slick.min.js"></script>
<?php get_footer(); ?>