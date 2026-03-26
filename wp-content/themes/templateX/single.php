<?php
get_header();

$idB = get_the_ID();
?>
<div class="espacio_blanco"></div>
<div id="banner_principal">
	<?php the_post_thumbnail('post-thumbnail', ['class' => 'img-fluid responsive--full', 'title' => get_the_title()]);
						 ?>
</div>
<main id="main" class="site-main" role="main">
	<section id="blog">
		<div class="container">
			
			<div class="row">
				
				<div class="col-md-8">
					<h1><?php the_title()?></h1>
				<?php 
					if ( have_posts() ) : while ( have_posts() ) : the_post();	
											
						the_content();
					endwhile; 
					else: 
				?>
				<p>Sorry, no posts matched your criteria.</p>
				<?php endif; ?>
				</div>
				<div class="col-md-4 blog_post">
					<div class="row">
						<span class="linea"></span>
						<h2 class="subtitulo_verde">POST</h2>
						<span class="linea"></span>
					</div>	
					<div class="row">
						<?php 
							$args = array(
							'post_type'=> 'post',
							'orderby'    => 'ID',
							'post_status' => 'publish',
							'order'    => 'DESC',
							'posts_per_page' => -1 // this will retrive all the post that is published 
							);
							$result = new WP_Query( $args );
							if ( $result-> have_posts() ) : 
							$i=0;
							while ( $result->have_posts() and $i<2 ) : $result->the_post();
								
								$id_post=get_the_ID();
								
								if($idB!=$id_post){
							?>
							<div class="img_blog">
								<a href="<?php echo get_permalink($post->ID); ?>" class="">
								<?php the_post_thumbnail('post-thumbnail', ['class' => 'img-fluid responsive--full', 'title' => get_the_title()]);
								 ?>
								</a>
							</div>
							<?php
									$i++;
								}
							endwhile;
							endif; 
							wp_reset_postdata(); 
						?>
						
					</div>
				</div>
			</div>
		</div>
	</section>
</main>
<?php
get_footer();