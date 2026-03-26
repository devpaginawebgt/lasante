<?php 
/**
 * The template for displaying all single posts
 * Template Name: Contacto
 */
get_header();
?>
<main id="contenedor_principal">
    <section id="" class="container">
        <div class="row">
            <div class="col-md-4 infoHome1">
                <div class="row">
                    <?php
                        if($_SESSION['pais']=='HN'){

                        }else{
                    ?>
                            <img class="img-fluid" src="<?php bloginfo('template_directory');?>/images/logo_mas_salud.png" alt="">     
                    <?php
                        }
                    ?>
                             
                </div>
            </div>
            <div class="col-md-8">
                <div class="row">
                    <div class="col-md-12">
                    <?php 
                        echo do_shortcode('[contact-form-7 id="82" title="Contact form 1"]');
                    ?>
                    </div>
                </div>
            </div>
        </div>
    </section>
</main>
<?php get_footer(); ?>
