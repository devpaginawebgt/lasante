<?php 
/**
 * The template for displaying all single posts
 * Template Name: Gracias
 */
get_header();
?>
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
					
          <p class="especialParrafo">Revisa tu bandeja de entrada, acabas de recibir un correo con el kit de beneficios del
programa. Cualquier duda o información, comunícate con nosotros al <strong>(502) 2300-0000 | (502) 4218-0844</strong></p>

	<?php 
		@$user = new WP_User(get_current_user_id());
		if(is_user_logged_in() || ($user->roles[0]=='dependiente')){
		  wp_redirect( get_permalink(86));
		  
		}
	?>
				</div>
			</div>
		</div>
	</section>
</main>
<?php get_footer(); ?>
