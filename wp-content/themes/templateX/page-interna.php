<?php 
/**
 * The template for displaying all single posts
 * Template Name: Interna
 */
get_header();
?>
<div class="espacio_blanco"></div>
<div id="banner_principal">
	<?php masterslider(1); ?>
</div>
<main>
	<section id="acerca_movisil">
	<div class="container">
		<div class="row">
			<div class="col-md-8">
				<?php 
					if ( have_posts() ) : while ( have_posts() ) : the_post();
				?>
					<h1><?php the_title(); ?></h1>
				<?php
						the_content();
					endwhile; else: 
				?>
				<p>Sorry, no posts matched your criteria.</p>
				<?php endif; ?>
			</div>
			<div id="columna_izquierda" class="col-md-4">
				<div class="row">
					<span class="linea"></span>
					<h2 class="subtitulo_verde">Beneficios</h2>
					<span class="linea"></span>
				</div>	
				<div class="row contenedor_beneficio_izquierdo">
					<a class="link_izquiedo_b" href="<?php echo get_permalink(52) ?>">
						<div class="fondo_benefecios_2 beneficio_img-1">
								&nbsp;
						</div>
						<h4 class="titulo_card_2 ">
		                    <span class="titulo_card-span titulo_card-span-1">
		                        Salud de huesos<br>y articulaciones
		                    </span>
		               	</h4>
	               	</a>
				</div>
				<div class="row contenedor_beneficio_izquierdo">
					<a class="link_izquiedo_b" href="<?php echo get_permalink(54) ?>">
					<div class="fondo_benefecios_2 beneficio_img-2">
							&nbsp;
					</div>
					<h4 class="titulo_card_2">
	                    <span class="titulo_card-span titulo_card-span-2">
	                        Nutrición<br>deportiva
	                    </span>
	               	</h4>
	               </a>
				</div>
				<div class="row contenedor_beneficio_izquierdo">
					<a class="link_izquiedo_b" href="<?php echo get_permalink(56) ?>">
					<div class="fondo_benefecios_2 beneficio_img-3">
							&nbsp;
					</div>
					<h4 class="titulo_card_2">
	                    <span class="titulo_card-span titulo_card-span-3">
	                            Biodisponibilidad
	                    </span>
	               	</h4>
	               </a>
				</div>
			</div>
		</div>
	</div>
	</section>
</main>
<?php get_footer(); ?>
