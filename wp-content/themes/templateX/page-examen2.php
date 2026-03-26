<?php 
/**
 * The template for displaying all single posts
 * Template Name: Examen2
 */
get_header();
global $wpdb; 
$id_dependiente=absint($_GET['id']);
$nombre_tabla='atulado_respuestas_dependientes';
$dependiente=$wpdb->get_row($wpdb->prepare("
      SELECT * FROM ".$wpdb->prefix."$nombre_tabla  
      where id_dependiente LIKE %s and id_curso=2",
      $id_dependiente
    ));


$estatus=!$dependiente->estatus?7:$dependiente->estatus;   
?>
<!-- Hero Section -->
<section class="custom-jumbotron text-center position-relative d-flex align-items-center justify-content-center">
  <img src="<?php echo get_template_directory_uri(); ?>/images/exam1.png" alt="Background" style="position: absolute; width: 100%; height: 100%; object-fit: cover; object-position: center;">
  <div class="container position-relative">
    <h2 class="custom-jumbotron-heading">Línea gástrica</h2>
  </div>
</section>
<style>
    label.form-label{
        font-weight: 700;
    font-size: 18px;
    }
</style>
<section class="course-content-section">

    <!-- Quiz Section -->
    <div class="quiz-section">
      <h2 class="quiz-title mb-4">Examen del Curso</h2>

      <!-- Quiz Form -->
      <form action="<?php echo get_permalink(297) ?>" method="post">
      
        <!-- Repeated block for each question -->
        <input type="hidden" name="estatus" value="<?php echo $estatus; ?>">
        <input type="hidden" name="id_dependiente" value="<?php echo $id_dependiente; ?>">
        <?php
        if($dependiente->p1==0 || $estatus==7){
        ?>    
        <div class="mb-3">
        <label for="question1" class="form-label">1. ¿Los siguientes productos son IBP´S que comercializa La Santé? Esomeprazol, Pantoprazol, Lansoprazol.</label>
        <div class="form-check">
            <input class="form-check-input" type="radio" name="question1" id="question1-option1" value="1" required>
            <label class="form-check-label" for="question1-option1">VERDADERO </label>
        </div>
        
        <div class="form-check">
            <input class="form-check-input" type="radio" name="question1" id="question1-option2" value="2" required>
            <label class="form-check-label" for="question1-option2">FALSO</label>
        </div>
        </div>
        <?php
        }
        if($dependiente->p2==0 || $estatus==7){
        ?>     
        <div class="mb-3">
        <label for="question2" class="form-label">2. Los IBP´S son inhibidores selectivos de la bomba de protones que aumentan la producción de jugos en el esófago y se utiliza en múltiples enfermedades gastrointestinales.</label>
        <div class="form-check">
            <input class="form-check-input" type="radio" name="question2" id="question2-option1" value="1" required>
            <label class="form-check-label" for="question2-option1">VERDADERO</label>
        </div>
        <div class="form-check">
            <input class="form-check-input" type="radio" name="question2" id="question2-option2" value="2" required>
            <label class="form-check-label" for="question2-option2">FALSO</label>
        </div>
        </div>
        <?php
        }
        if($dependiente->p3==0 || $estatus==7){
        ?> 
        <div class="mb-3">
        <label for="question3" class="form-label">3. La presentación de Pantoprazol La Santé es por:</label>
        <div class="form-check">
            <input class="form-check-input" type="radio" name="question3" id="question3-option1" value="1" required>
            <label class="form-check-label" for="question3-option1">2 tabletas</label>
        </div>
        <div class="form-check">
            <input class="form-check-input" type="radio" name="question3" id="question3-option2" value="2" required>
            <label class="form-check-label" for="question3-option2">10 tabletas</label>
        </div>
        <div class="form-check">
            <input class="form-check-input" type="radio" name="question3" id="question3-option3" value="3" required>
            <label class="form-check-label" for="question3-option3">30 tabletas</label>
        </div>
        </div>
        <?php
        }
        if($dependiente->p4==0 || $estatus==7){
        ?> 
        <div class="mb-3">
        <label for="question4" class="form-label">4. ¿Esofagitis, reflujo, úlcera gástrica, tratamiento para el síndrome de Zollinger – Ellison, como protector gástrico son algunas indicaciones de los IBP´S?</label>
        <div class="form-check">
            <input class="form-check-input" type="radio" name="question4" id="question4-option1" value="1" required>
            <label class="form-check-label" for="question4-option1">VERDADERO</label>
        </div>
        <div class="form-check">
            <input class="form-check-input" type="radio" name="question4" id="question4-option2" value="2" required>
            <label class="form-check-label" for="question4-option2">FALSO</label>
        </div>
        </div>
        <?php
        }
        if($dependiente->p5==0 || $estatus==7){
        ?> 
        <div class="mb-3">
        <label for="question5" class="form-label">5. La presentación de Esomeprazol 40mg La Santé es por:</label>
        <div class="form-check">
            <input class="form-check-input" type="radio" name="question5" id="question5-option1" value="1" required>
            <label class="form-check-label" for="question5-option1">10 tabletas</label>
        </div>
        <div class="form-check">
            <input class="form-check-input" type="radio" name="question5" id="question5-option2" value="2" required>
            <label class="form-check-label" for="question5-option2">14 tabletas</label>
        </div>
        <div class="form-check">
            <input class="form-check-input" type="radio" name="question5" id="question5-option3" value="3" required>
            <label class="form-check-label" for="question5-option3">30 tabletas</label>
        </div>
        </div>
        <?php
        }
        if($dependiente->p6==0 || $estatus==7){
        ?> 
        <div class="mb-3">
        <label for="question6" class="form-label">6. ¿Los IBP´S se recomiendan consumir una tableta cada 24 horas, preferiblemente una hora antes de una comida?</label>
        <div class="form-check">
            <input class="form-check-input" type="radio" name="question6" id="question6-option1" value="1" required>
            <label class="form-check-label" for="question6-option1">VERDADERO</label>
        </div>
        <div class="form-check">
            <input class="form-check-input" type="radio" name="question6" id="question6-option2" value="2" required>
            <label class="form-check-label" for="question6-option2">FALSO</label>
        </div>
        </div>
        <?php
        }
        if($dependiente->p7==0 || $estatus==7){
        ?> 
        <div class="mb-3">
        <label for="question7" class="form-label">7. Esomeprazol La Santé debe tomarse:</label>
        <div class="form-check">
            <input class="form-check-input" type="radio" name="question7" id="question7-option1" value="1" required>
            <label class="form-check-label" for="question7-option1">La tableta entera</label>
        </div>
        <div class="form-check">
            <input class="form-check-input" type="radio" name="question7" id="question7-option2" value="2" required>
            <label class="form-check-label" for="question7-option2">No debe masticarse</label>
        </div>
        <div class="form-check">
            <input class="form-check-input" type="radio" name="question7" id="question7-option3" value="3" required>
            <label class="form-check-label" for="question7-option3">No debe disolverse en agua</label>
        </div>
        <div class="form-check">
            <input class="form-check-input" type="radio" name="question7" id="question7-option4" value="4" required>
            <label class="form-check-label" for="question7-option4">Todas las anteriores</label>
        </div>
        </div>
        <?php
        }
        if($dependiente->p8==0 || $estatus==7){
        ?> 
        <div class="mb-3">
        <label for="question8" class="form-label">8. La presentación de Lansoprazol La Santé es por:</label>
        <div class="form-check">
            <input class="form-check-input" type="radio" name="question8" id="question8-option1" value="1" required>
            <label class="form-check-label" for="question8-option1">10 tabletas</label>
        </div>
        <div class="form-check">
            <input class="form-check-input" type="radio" name="question8" id="question8-option2" value="2" required>
            <label class="form-check-label" for="question8-option2">28 tabletas</label>
        </div>
        <div class="form-check">
            <input class="form-check-input" type="radio" name="question8" id="question8-option3" value="3" required>
            <label class="form-check-label" for="question8-option3">30 tabletas</label>
        </div>
        </div>
        <?php
        }
        if($dependiente->p9==0 || $estatus==7){
        ?> 
        <div class="mb-3">
        <label for="question9" class="form-label">9. La presentación de Esomeprazol 20mg La Santé es por:</label>
        <div class="form-check">
            <input class="form-check-input" type="radio" name="question9" id="question9-option1" value="1" required>
            <label class="form-check-label" for="question9-option1">10 tabletas</label>
        </div>
        <div class="form-check">
            <input class="form-check-input" type="radio" name="question9" id="question9-option2" value="2" required>
            <label class="form-check-label" for="question9-option2">14 tabletas</label>
        </div>
        <div class="form-check">
            <input class="form-check-input" type="radio" name="question9" id="question9-option3" value="3" required>
            <label class="form-check-label" for="question9-option3">30 tabletas</label>
        </div>
        </div>
        <?php
        }
        if($dependiente->p10==0 || $estatus==7){
        ?> 
        <div class="mb-3">
        <label for="question10" class="form-label">10. ¿Se recomienda tomar su medicamento a la misma hora todos los días?</label>
        <div class="form-check">
            <input class="form-check-input" type="radio" name="question10" id="question10-option1" value="1" required>
            <label class="form-check-label" for="question10-option1">VERDADERO</label>
        </div>
        <div class="form-check">
            <input class="form-check-input" type="radio" name="question10" id="question10-option2" value="2" required>
            <label class="form-check-label" for="question10-option2">FALSO</label>
        </div>
        </div>
        <?php
        }
        ?> 
        <!-- End of repeated block -->

        <!-- Submit Button -->
        <button type="submit" class="btn btn-primary">Enviar respuestas</button>
      </form>
    </div>
</section>

<?php get_footer(); ?>
