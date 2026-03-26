<?php 
/**
 * The template for displaying all single posts
 * Template Name: Examen1
 */
get_header();
global $wpdb; 
$id_pagina=539;
$id_curso=5;
$nombre_curso='Antibióticos - Amoxicilina y Ciprofloxacina';

$id_dependiente=absint($_GET['id']);
$nombre_tabla='atulado_respuestas_dependientes';
$dependiente=$wpdb->get_row($wpdb->prepare("
      SELECT * FROM ".$wpdb->prefix."$nombre_tabla  
      where id_dependiente LIKE %s and id_curso=$id_curso",
      $id_dependiente
    ));


$estatus=!$dependiente->estatus?7:$dependiente->estatus;   
?>
<!-- Hero Section -->
<section class="custom-jumbotron text-center position-relative d-flex align-items-center justify-content-center">
  <img src="<?php echo get_template_directory_uri(); ?>/images/exam1.png" alt="Background" style="position: absolute; width: 100%; height: 100%; object-fit: cover; object-position: center;">
  <div class="container position-relative">
    <h2 class="custom-jumbotron-heading"><?php echo $nombre_curso?></h2>
  </div>
</section>
<style>
    label.form-label{
        font-weight: 700;
    font-size: 18px;
    }
</style>
<section class="course-content-section">

<div class="row justify-content-center">
    <div class="col-md-6">
        <h2 class="text-center">¿Sabías qué?</h2>
        <p class="alert alert-info text-center">
            El Esomeprazol ayuda a reducir la producción de ácido, lo que facilita la curación de las úlceras y previene su reaparición, mantiene el Ph intragástrico 16.8 horas.
            Si bien, el uso abusivo del esomeprazol de tiempos prolongados mayor a 1 año se ha relacionado con reacciones adversas.
        </p>
    </div>
</div>

    <!-- Quiz Section -->
    <div class="quiz-section">
      <h2 class="quiz-title mb-4">Examen del Curso</h2>

      <!-- Quiz Form -->
      <form action="<?php echo get_permalink($id_pagina) ?>" method="post">
      
        <!-- Repeated block for each question -->
        <input type="hidden" name="estatus" value="<?php echo $estatus; ?>">
        <input type="hidden" name="id_dependiente" value="<?php echo $id_dependiente; ?>">
        <?php
        if($dependiente->p1==0 || $estatus==7){
        ?>    
        <div class="mb-3">
        <label for="question1" class="form-label">1.	Seleccione una indicación principal de ciprofloxacina:</label>
        <div class="form-check">
            <input class="form-check-input" type="radio" name="question1" id="question1-option1" value="1" required>
            <label class="form-check-label" for="question1-option1">Infecciones de la piel</label>
        </div>
        
        <div class="form-check">
            <input class="form-check-input" type="radio" name="question1" id="question1-option2" value="2" required>
            <label class="form-check-label" for="question1-option2">Infecciones respiratorias.</label>
        </div>
        <div class="form-check">
            <input class="form-check-input" type="radio" name="question1" id="question1-option3" value="3" required>
            <label class="form-check-label" for="question1-option3">Infecciones virales.</label>
        </div>
        <!--  
        <div class="form-check">
            <input class="form-check-input" type="radio" name="question1" id="question1-option4" value="4" required>
            <label class="form-check-label" for="question1-option4">Ninguna de las acteriores</label>
        </div>
        -->
        </div>
        <?php
        }
        if($dependiente->p2==0 || $estatus==7){
        ?>     
        <div class="mb-3">
        <label for="question2" class="form-label">2.	La ciprofloxacina se puede utilizar durante el embarazo y lactancia:</label>
        <div class="form-check">
            <input class="form-check-input" type="radio" name="question2" id="question2-option1" value="1" required>
            <label class="form-check-label" for="question2-option1">Verdadero</label>
        </div>
        <div class="form-check">
            <input class="form-check-input" type="radio" name="question2" id="question2-option2" value="2" required>
            <label class="form-check-label" for="question2-option2">Falso</label>
        </div>
        </div>
        <?php
        }
        if($dependiente->p3==0 || $estatus==7){
        ?> 
        <div class="mb-3">
        <label for="question3" class="form-label">3.	La ciprofloxacina no debe tomarse en combinación con lácteos o jugos fortificados con calcio:</label>
        <div class="form-check">
            <input class="form-check-input" type="radio" name="question3" id="question3-option1" value="1" required>
            <label class="form-check-label" for="question3-option1">Verdadero</label>
        </div>
        <div class="form-check">
            <input class="form-check-input" type="radio" name="question3" id="question3-option2" value="2" required>
            <label class="form-check-label" for="question3-option2">Falso</label>
        </div>
        <!--  
        <div class="form-check">
            <input class="form-check-input" type="radio" name="question3" id="question3-option3" value="3" required>
            <label class="form-check-label" for="question3-option3">Errores de medicación </label>
        </div>
        <div class="form-check">
            <input class="form-check-input" type="radio" name="question3" id="question3-option4" value="4" required>
            <label class="form-check-label" for="question3-option4">Todas las anteriores</label>
        </div>
        -->
        </div>
        <?php
        }
        if($dependiente->p4==0 || $estatus==7){
        ?> 
        <div class="mb-3">
        <label for="question4" class="form-label">4.	¿Cuál es la dosis recomendada de ciprofloxacina en adultos?</label>
        <div class="form-check">
            <input class="form-check-input" type="radio" name="question4" id="question4-option1" value="1" required>
            <label class="form-check-label" for="question4-option1">Una tableta de 500mg cada 12 horas vía oral por 5 días.</label>
        </div>
        <div class="form-check">
            <input class="form-check-input" type="radio" name="question4" id="question4-option2" value="2" required>
            <label class="form-check-label" for="question4-option2">Una tableta de 400mg cada 24 horas vía oral por 7 a 4 días.</label>
        </div>
        <div class="form-check">
            <input class="form-check-input" type="radio" name="question4" id="question4-option3" value="3" required>
            <label class="form-check-label" for="question4-option3">Una tableta de 500mg cada 12 horas vía oral por 7 a 14 días.</label>
        </div>
        <!--  
        <div class="form-check">
            <input class="form-check-input" type="radio" name="question4" id="question4-option4" value="4" required>
            <label class="form-check-label" for="question4-option4">Ninguna de las anteriores</label>
        </div>
        -->
        </div>
        <?php
        }
        if($dependiente->p5==0 || $estatus==7){
        ?> 
        <div class="mb-3">
        <label for="question5" class="form-label">5.	La excreción de una dosis administrada de ciprofloxacina es:</label>
        <div class="form-check">
            <input class="form-check-input" type="radio" name="question5" id="question5-option1" value="1" required>
            <label class="form-check-label" for="question5-option1">De 50 a 70% en la orina.</label>
        </div>
        <div class="form-check">
            <input class="form-check-input" type="radio" name="question5" id="question5-option2" value="2" required>
            <label class="form-check-label" for="question5-option2">De 80 a 90% por las heces.</label>
        </div>
        <div class="form-check">
            <input class="form-check-input" type="radio" name="question5" id="question5-option3" value="3" required>
            <label class="form-check-label" for="question5-option3">De 20 a 50% en la orina.</label>
        </div>
        <!--  
        <div class="form-check">
            <input class="form-check-input" type="radio" name="question5" id="question5-option4" value="4" required>
            <label class="form-check-label" for="question5-option4">Todos los anteriores</label>
        </div>
        -->
        </div>
        <?php
        }
        if($dependiente->p6==0 || $estatus==7){
        ?> 
        <div class="mb-3">
        <label for="question6" class="form-label">6.	La amoxicilina es un antibiótico penisilínico que actúa en un amplio espectro en el tratamiento de infecciones respiratorias de origen bacteriano.</label>
        <div class="form-check">
            <input class="form-check-input" type="radio" name="question6" id="question6-option1" value="1" required>
            <label class="form-check-label" for="question6-option1">Verdadero</label>
        </div>
        <div class="form-check">
            <input class="form-check-input" type="radio" name="question6" id="question6-option2" value="2" required>
            <label class="form-check-label" for="question6-option2">Falso</label>
        </div>
        </div>
        <?php
        }
        if($dependiente->p7==0 || $estatus==7){
        ?> 
        <div class="mb-3">
        <label for="question7" class="form-label">7.	En combinación con otros medicamentos, la amoxicilina se utiliza en el tracto gastrointestinal para eliminar:</label>
        <div class="form-check">
            <input class="form-check-input" type="radio" name="question7" id="question7-option1" value="1" required>
            <label class="form-check-label" for="question7-option1">Gastritis</label>
        </div>
        <div class="form-check">
            <input class="form-check-input" type="radio" name="question7" id="question7-option2" value="2" required>
            <label class="form-check-label" for="question7-option2">La Helicobacter Pylori</label>
        </div>
        <div class="form-check">
            <input class="form-check-input" type="radio" name="question7" id="question7-option3" value="3" required>
            <label class="form-check-label" for="question7-option3">Asma</label>
        </div>
        <!--  
        <div class="form-check">
            <input class="form-check-input" type="radio" name="question7" id="question7-option4" value="4" required>
            <label class="form-check-label" for="question7-option4">Ninguno de los anteriores</label>
        </div>
        -->
        </div>
        <?php
        }
        if($dependiente->p8==0 || $estatus==7){
        ?> 
        <div class="mb-3">
        <label for="question8" class="form-label">8.	Es seguro utilizar la amoxicilina durante el embarazo:</label>
        <div class="form-check">
            <input class="form-check-input" type="radio" name="question8" id="question8-option1" value="1" required>
            <label class="form-check-label" for="question8-option1">Verdadero</label>
        </div>
        <div class="form-check">
            <input class="form-check-input" type="radio" name="question8" id="question8-option2" value="2" required>
            <label class="form-check-label" for="question8-option2">Falso</label>
        </div>
        </div>
        <?php
        }
        if($dependiente->p9==0 || $estatus==7){
        ?> 
        <div class="mb-3">
        <label for="question9" class="form-label">9.	La mayor parte de la dosis de amoxicilina se excreta sin cambio:</label>
        <div class="form-check">
            <input class="form-check-input" type="radio" name="question9" id="question9-option1" value="1" required>
            <label class="form-check-label" for="question9-option1">Por las heces</label>
        </div>
        <div class="form-check">
            <input class="form-check-input" type="radio" name="question9" id="question9-option2" value="2" required>
            <label class="form-check-label" for="question9-option2">Por el sudor</label>
        </div>
        <div class="form-check">
            <input class="form-check-input" type="radio" name="question9" id="question9-option3" value="3" required>
            <label class="form-check-label" for="question9-option3">Por la orina</label>
        </div>
        </div>
        <?php
        }
        if($dependiente->p10==0 || $estatus==7){
        ?> 
        <div class="mb-3">
        <label for="question10" class="form-label">10.	¿Cuál es la dosis recomendada de amoxicilina en adultos?</label>
        <div class="form-check">
            <input class="form-check-input" type="radio" name="question10" id="question10-option1" value="1" required>
            <label class="form-check-label" for="question10-option1">Una cápsula de 500mg cada 8 horas.</label>
        </div>
        <div class="form-check">
            <input class="form-check-input" type="radio" name="question10" id="question10-option2" value="2" required>
            <label class="form-check-label" for="question10-option2">Una cápsula de 400mg cada 12 horas.</label>
        </div>
        <div class="form-check">
            <input class="form-check-input" type="radio" name="question10" id="question10-option3" value="3" required>
            <label class="form-check-label" for="question10-option3">Una cápsula de 500mg cada 12 horas.</label>
        </div>
        <!--  
        <div class="form-check">
            <input class="form-check-input" type="radio" name="question10" id="question10-option4" value="4" required>
            <label class="form-check-label" for="question10-option4">Salud y medicamentos para mas pacientes</label>
        </div>
        -->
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
