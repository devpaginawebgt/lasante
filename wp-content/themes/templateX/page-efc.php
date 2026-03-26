<?php 
/**
 * The template for displaying all single posts
 * Template Name: EFC
 */
get_header();
	//Variables de los paises

	$id_pagina=279;
  
?>
<section class="jumbotron text-center position-relative d-flex align-items-center justify-content-center course-hero" style="    background-color: #fff;">
  <img src="<?php echo get_template_directory_uri(); ?>/images/class2.png" alt="Background" style="position: absolute; width: 100%; height: auto; object-position: center;">
  <div class="container position-relative">

  </div>
</section>


<!-- Courses Section -->
<div class="album py-5 bg-light courses-album">
  <div class="container">
   <div class="" style="margin-top: 30px;text-align: center;">
    <a href="<?php echo get_permalink($id_pagina) ?>" class="btn btn-primary link_curso" style="font-size:30px">EMPEZAR CURSO</a>
  </div>
  </div>
</div>


<!-- Why Choose Us Section -->
<section class="container py-5 why-us-container">
  <h2 class="title">¿Por qué elegirnos?</h2>
  <p class="sub-heading">Una decisión que marca la diferencia.</p>

  <div class="row mt-5">
    <!-- Box 1 -->
    <div class="col-lg-4">
      <div class="icon-box">
        <span class="icon"><i class="fas fa-briefcase"></i></span>
        <h3 class="heading__primary">Calidad</h3>
        <p>Contamos con un equipo altamente experimentado en la enseñanza online, garantizando la mejor calidad en todos nuestros cursos.</p>
      </div>
    </div>
    <!-- Box 2 -->
    <div class="col-lg-4">
      <div class="icon-box">
        <span class="icon"><i class="fas fa-graduation-cap"></i></span>
        <h3 class="heading__primary">Enseñanza</h3>
        <p>Ofrecemos una experiencia educativa completa con materiales didácticos y cursos de diversos temas. Todo en un solo lugar para facilitar tu aprendizaje.</p>
      </div>
    </div>
    <!-- Box 3 -->
    <div class="col-lg-4">
      <div class="icon-box">
        <span class="icon"><i class="fas fa-headset"></i></span>
        <h3 class="heading__primary">Soporte</h3>
        <p>Nos importa tu progreso. Por eso, ofrecemos un soporte dedicado para resolver tus dudas y asistirte en cualquier aspecto relacionado con los cursos.</p>
      </div>
    </div>
  </div>

</section>
<?php get_footer(); ?>
