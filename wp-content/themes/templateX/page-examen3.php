<?php 
/**
 * The template for displaying all single posts
 * Template Name: Examen3
 */
get_header();
global $wpdb; 
$id_dependiente=absint($_GET['id']);
$nombre_tabla='atulado_respuestas_dependientes';
$dependiente=$wpdb->get_row($wpdb->prepare("
      SELECT * FROM ".$wpdb->prefix."$nombre_tabla  
      where id_dependiente LIKE %s and id_curso=3",
      $id_dependiente
    ));


$estatus=!$dependiente->estatus?7:$dependiente->estatus;   
?>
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
      <form action="<?php echo get_permalink(312) ?>" method="post">
      
        <!-- Repeated block for each question -->
        <input type="hidden" name="estatus" value="<?php echo $estatus; ?>">
        <input type="hidden" name="id_dependiente" value="<?php echo $id_dependiente; ?>">
        <?php
        if($dependiente->p1==0 || $estatus==7){
        ?>    
        <div class="mb-3">
        <label for="question1" class="form-label">1. ¿Qué es la farmacocinética?</label>
        <div class="form-check">
            <input class="form-check-input" type="radio" name="question1" id="question1-option1" value="1" required>
            <label class="form-check-label" for="question1-option1">Es la rama de la farmacología que estudia los procesos a los que un paciente es sometido a través de su enfermedad.</label>
        </div>
        
        <div class="form-check">
            <input class="form-check-input" type="radio" name="question1" id="question1-option2" value="2" required>
            <label class="form-check-label" for="question1-option2">Es la rama de la farmacología que estudia los procesos a los que un fármaco es sometido a través de su paso por el organismo.</label>
        </div>
        <div class="form-check">
            <input class="form-check-input" type="radio" name="question1" id="question1-option3" value="3" required>
            <label class="form-check-label" for="question1-option3">Es la rama de la farmacología que estudia los procesos a los que un fármaco es sometido durante su proceso de fabricación.</label>
        </div>
        </div>
        <?php
        }
        if($dependiente->p2==0 || $estatus==7){
        ?>     
        <div class="mb-3">
        <label for="question2" class="form-label">2. La unión a proteínas es importante porque determina: </label>
        <div class="form-check">
            <input class="form-check-input" type="radio" name="question2" id="question2-option1" value="1" required>
            <label class="form-check-label" for="question2-option1">La eficacia de un medicamento</label>
        </div>
        <div class="form-check">
            <input class="form-check-input" type="radio" name="question2" id="question2-option2" value="2" required>
            <label class="form-check-label" for="question2-option2">La vida media de un medicamento</label>
        </div>
        <div class="form-check">
            <input class="form-check-input" type="radio" name="question2" id="question2-option3" value="3" required>
            <label class="form-check-label" for="question2-option3">La bioequivalencia de un medicamento</label>
        </div>
        </div>
        <?php
        }
        if($dependiente->p3==0 || $estatus==7){
        ?> 
        <div class="mb-3">
        <label for="question3" class="form-label">3. ¿El T max, es el tiempo máximo en el que el fármaco alcanza su concentración plasmática máxima?</label>
        <div class="form-check">
            <input class="form-check-input" type="radio" name="question3" id="question3-option1" value="1" required>
            <label class="form-check-label" for="question3-option1">Verdadero</label>
        </div>
        <div class="form-check">
            <input class="form-check-input" type="radio" name="question3" id="question3-option2" value="2" required>
            <label class="form-check-label" for="question3-option2">Falso</label>
        </div>
        </div>
        <?php
        }
        if($dependiente->p4==0 || $estatus==7){
        ?> 
        <div class="mb-3">
        <label for="question4" class="form-label">4. El mecanismo de acción de los IBP´S consiste en inhibir el sistema enzimático que libera los protones de hidrógeno y potasio, impidiendo así:</label>
        <div class="form-check">
            <input class="form-check-input" type="radio" name="question4" id="question4-option1" value="1" required>
            <label class="form-check-label" for="question4-option1">El dolor de estómago.</label>
        </div>
        <div class="form-check">
            <input class="form-check-input" type="radio" name="question4" id="question4-option2" value="2" required>
            <label class="form-check-label" for="question4-option2">La formación de ácido clorhídrico o jugos gástricos.</label>
        </div>
        <div class="form-check">
            <input class="form-check-input" type="radio" name="question4" id="question4-option3" value="3" required>
            <label class="form-check-label" for="question4-option3">La aceleración del ritmo cardíaco.</label>
        </div>
        </div>
        <?php
        }
        if($dependiente->p5==0 || $estatus==7){
        ?> 
        <div class="mb-3">
        <label for="question5" class="form-label">5.	El consumo de IBP´S pueden presentar interferencias con otros medicamentos al inhibir su acción o potencializarla, por lo cual recomendable:</label>
        <div class="form-check">
            <input class="form-check-input" type="radio" name="question5" id="question5-option1" value="1" required>
            <label class="form-check-label" for="question5-option1">Comer antes de ingerir algún IBP</label>
        </div>
        <div class="form-check">
            <input class="form-check-input" type="radio" name="question5" id="question5-option2" value="2" required>
            <label class="form-check-label" for="question5-option2">Consumir menos de 2 litros de agua al día</label>
        </div>
        <div class="form-check">
            <input class="form-check-input" type="radio" name="question5" id="question5-option3" value="3" required>
            <label class="form-check-label" for="question5-option3">Indicarle al médico qué otros medicamentos están consumiendo.</label>
        </div>
        </div>
        <?php
        }
        if($dependiente->p6==0 || $estatus==7){
        ?> 
        <div class="mb-3">
        <label for="question6" class="form-label">6.	Algunos efectos secundarios de los IBP´S son: Dolor de cabeza, náuseas, gases, estreñimiento, sequedad en la boca, entre otros.</label>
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
        <label for="question7" class="form-label">7.	Todos los efectos secundarios siempre se presentan al consumir IBP´S.</label>
        <div class="form-check">
            <input class="form-check-input" type="radio" name="question7" id="question7-option1" value="1" required>
            <label class="form-check-label" for="question7-option1">Verdadero</label>
        </div>
        <div class="form-check">
            <input class="form-check-input" type="radio" name="question7" id="question7-option2" value="2" required>
            <label class="form-check-label" for="question7-option2">Falso</label>
        </div>
        </div>
        <?php
        }
        if($dependiente->p8==0 || $estatus==7){
        ?> 
        <div class="mb-3">
        <label for="question8" class="form-label">8.	Los IBP´S producen malformaciones y toxicidad durante el embarazo.</label>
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
        <label for="question9" class="form-label">9.	Es necesario ajustar la dosis de IBP´S en pacientes de edad avanzada:</label>
        <div class="form-check">
            <input class="form-check-input" type="radio" name="question9" id="question9-option1" value="1" required>
            <label class="form-check-label" for="question9-option1">Verdadero</label>
        </div>
        <div class="form-check">
            <input class="form-check-input" type="radio" name="question9" id="question9-option2" value="2" required>
            <label class="form-check-label" for="question9-option2">Falso</label>
        </div>
        </div>
        <?php
        }
        if($dependiente->p10==0 || $estatus==7){
        ?> 
        <div class="mb-3">
        <label for="question10" class="form-label">10.	No es necesario ajustar la dosis de IBP´S en pacientes con insuficiencia renal leve a moderada.</label>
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
