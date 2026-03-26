<?php 
/**
 * The template for displaying all single posts
 * Template Name: Home
 */
get_header();
	//Variables de los paises

	$tipoDocumento='DPI';
	if($_SESSION['pais']=='HN'){
		$tipoDocumento='Cédula';
	}

	if($_SESSION['pais']=='NI'){
		$tipoDocumento='Cédula';
	}

	if($_SESSION['pais']=='PA'){
		$tipoDocumento='Cédula';
	}

	if($_SESSION['pais']=='CR'){
		$tipoDocumento='Cédula';
	}

?>
<main id="contenedor_principal">
	<section id="" class="container">
		<div class="row">
			<div class="col-md-6 infoHome1">
				<div class="row">
					<h1 class="grande">Programa apoyo al paciente</h1>
					<p class="especialParrafo"><img class="logoImg" src="<?php bloginfo('template_directory');?>/images/logo_mas_salud.png" alt="Mas Salud">, es un programa de integral de beneficios para el paciente crónico, diseñado para mejorar la calidad de vida; ayudando a un mejor cumplimiento del tratamiento prescrito por el médico, ya que compartimos el costo del mismo, con un original de cortesía por la compra de dos unidades en la principales farmacias.</p>
				</div>
			</div>
			<div class="col-md-6 infoImgHome1">
				<div class="row">
					<img class="img-fluid" src="<?php bloginfo('template_directory');?>/images/doctor-atulado-apoyo-paciente.jpg" alt="Doctor atulado apoyo al paciente">
				</div>
			</div>
		</div>
	</section>
	<section id="ventajasHome" class="container">
		<div class="row">
			<div class="col-md-6 infoImgHome2">
				<div class="row">
					<img class="img-fluid" src="<?php bloginfo('template_directory');?>/images/vitamina_naranja.jpg" alt="">
				</div>
			</div>
			<div class="col-md-6 infoHome2">
				<div class="row">
					<h2 class="grande">3 pasos para obtener tus benefecios</h2>
					<div id="paso1" class="pasos">
						<div class="iconoPasos">
							<i class="far fa-edit"></i>
						</div>
						<div class="infoPasos">
							<h3>1-Formulario de inscripción</h3>
							<p>Llena el formulario para ser parte del programa de <img class="logoImg" src="<?php bloginfo('template_directory');?>/images/logo_mas_salud.png" alt="Mas Salud"> y obtén:</p>
							<ul class="homeLista">
								<li>Beneficios</li>
								<li>Promociones</li>
							</ul>
							<a href="<?php echo get_permalink(14) ?>" class="botonRojoA">Formulario de inscripción</a>
						</div>
					</div>
					<div id="paso2" class="pasos">
						<div class="iconoPasos">
							<i class="far fa-copy"></i>
						</div>
						<div class="infoPasos">
							<h3>2-Registra tus facturas</h3>
							<p>Cada vez que compres un producto participante recuerda registrar tu factura:</p>
							<ul class="homeLista">
								<li>Siempre presenta tu <?php echo $tipoDocumento;?></li>
								<li>Recuerda por 2 compras registradas obtienes 1 gratis</li>
							</ul>
							<a href="<?php echo get_permalink(14) ?>" class="botonRojoA">¡Inscríbete ahora!</a>
						</div>
					</div>
					<div id="paso3" class="pasos">
						<div class="iconoPasos">
							<i class="far fa-copy"></i>
						</div>
						<div class="infoPasos">
							<h3>3-Obten tu beneficio</h3>
							<p>Podrás obtener el canje en cualquier farmacia afiliada, solo con:</p>
							<ul class="homeLista">
								<li>Tener tu <?php echo $tipoDocumento;?> o Passaporte</li>
								<li>Cumplir con los registros de facturas</li>
							</ul>
							<a href="http://atulado-ca.com/beta/red-farmacias/" class="botonRojoA">Farmacias afiliadas</a>
						</div>
					</div>
				</div>
			</div>
		</div>
	</section>
</main>
<?php get_footer(); ?>
