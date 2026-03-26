<?php 
/**
 * The template for displaying all single posts
 * Template Name: Blog
 */
get_header();

?>
<div class="espacio_blanco"></div>
<div id="banner_principal">
	<img src="<?php bloginfo('template_directory');?>/images/banner-acerca-movisil.jpg" alt="Banner Movisil">
</div>
<main id="main" class="site-main" role="main">
	<section id="blog">

		<?php
		if ( have_posts() ) :

			if ( is_home() && ! is_front_page() ) : ?>
				<header>
					<h1 class="page-title screen-reader-text"><?php single_post_title(); ?></h1>
				</header>

			<?php
			endif;

			/* Start the Loop */
			while ( have_posts() ) : the_post();

				/*
				 * Include the Post-Format-specific template for the content.
				 * If you want to override this in a child theme, then include a file
				 * called content-___.php (where ___ is the Post Format name) and that will be used instead.
				 */
				get_template_part( 'template-parts/content', get_post_format() );

			endwhile;

			the_posts_navigation();

		else :

			get_template_part( 'template-parts/content', 'none' );

		endif; ?>
	</section>
</main><!-- #main -->
<?php get_footer(); ?>
