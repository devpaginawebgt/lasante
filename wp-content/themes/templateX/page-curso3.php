<?php 
/**
 * The template for displaying all single posts
 * Template Name: Curso3
 */
get_header();
	//Variables de los paises
?>
<style>
  #curso111{
    display: none;
  }
</style>
<div id="curso111">
<section class="custom-jumbotron text-center position-relative d-flex align-items-center justify-content-center">
  <img src="<?php echo get_template_directory_uri(); ?>/images/clase3.jpg" alt="Background" style="position: absolute; width: 100%; height: 100%; object-fit: cover; object-position: center;">
  <div class="container position-relative">
  </div>
</section>
<style>
  #contenedorPrincipal,#registro{
    display:none;
  }
</style>

<?php wp_nonce_field( '_wpnonce', '_wpnonce' ); ?>
<!-- Course Content Section -->
<section class="course-content-section py-5">
  <div class="container">
    <!-- Course Video -->
    <div class="embed-responsive embed-responsive-16by9 mb-5">
    <iframe  src="https://www.youtube.com/embed/kgPJWXRu5xg" title="YouTube video player" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share" allowfullscreen></iframe>
    </div>
    <div class="embed-responsive embed-responsive-16by9 mb-5">
    <iframe  src="https://www.youtube.com/embed/uaBbG2TbZpk" title="YouTube video player" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share" allowfullscreen></iframe>
    </div>

  <div class="container mt-5">
    <div class="course-description1">
      <h2>Línea gástrica</h2>
      <p>Inhibidores selectivos de la bomba de protones...</p>
    </div>
  </div>

  <a href="<?php echo get_permalink(310) ?>" class="btn btn-primary link_curso">Ir al examen.</a>


  </div>
</section>
</div>
<h1 id="info"></h1>
<script>
    var dpi = prompt('INGRESA TU NUMERO DE DPI');
    jQuery(function($) {
        var form={
            action: 			'a_optener_medicos',
            procedimiento: 		'verificar_dpi',//Buscar paciente
            nonce: 				$('#_wpnonce').val(),
            id_post: 			atulado_obj.info_post,
            dpi: 				dpi
        };
        $.post(atulado_obj.ajax_url,form).always(function(data){
            if(!data.mensaje){
              $('.link_curso').each(function(){
                var link=$(this).attr('href');
                $(this).attr('href',link+'?id='+data.id);
                $('#curso111').show();
              })
            }else{
              $('#info').html('Debes estar registrado para participar');
            }
            
        })

	})
</script>
<?php get_footer(); ?>
