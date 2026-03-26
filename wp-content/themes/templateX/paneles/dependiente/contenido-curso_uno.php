<?php
$id_pagina = 271;
$nombre_curso = 'Irbesartán';
?>
<section class="custom-jumbotron text-center position-relative d-flex align-items-center justify-content-center">
  <img src="<?php echo get_template_directory_uri(); ?>/images/cintillo5.jpg" alt="Background" style="position: absolute; width: 100%; height: 100%; object-fit: cover; object-position: center;">
  <div class="container position-relative">
  </div>
</section>
<style>
  #contenedorPrincipal,
  #registro {
    display: none;
  }
</style>

<?php wp_nonce_field('_wpnonce', '_wpnonce'); ?>
<!-- Course Content Section -->
<section class="course-content-section py-5">
  <div class="container">


    <!-- Course Video -->


    <div class="embed-responsive embed-responsive-16by9 mb-5">

    <iframe width="560" height="315" src="https://www.youtube.com/embed/QbSbQGn65-Q?si=9ra26C_L0Ad0eOKU" title="YouTube video player" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share" referrerpolicy="strict-origin-when-cross-origin" allowfullscreen></iframe>

    </div>




    <div class="container mt-5">
      <div class="course-description1">
        <h2><?php echo $nombre_curso ?></h2>

      </div>
    </div>

    <a href="<?php echo get_permalink($id_pagina) ?>" class="btn btn-primary link_curso">Ir al examen.</a>


  </div>
</section>
<script>
  var dpi = prompt('INGRESA TU NUMERO DE DPI');
  jQuery(function($) {
    console.log(dpi);
    var form = {
      action: 'a_panel_farmaceutico',
      procedimiento: 'verificar_dpi2', //Buscar paciente
      nonce: $('#_wpnonce').val(),
      id_post: 277,
      dpi: dpi
    };
    $.post(atulado_obj.ajax_url, form).always(function(data) {
      if (!data.mensaje) {
        $('.link_curso').each(function() {
          var link = $(this).attr('href');
          $(this).attr('href', link + '?id=' + data.id);
          $('#contenedorPrincipal').show();
        })
      } else {
        $('#contenedorPrincipal').html('Debes estar registrado para participar');
      }

    })

  })
</script>