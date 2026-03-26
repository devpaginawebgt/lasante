<?php 
/**
 * The template for displaying all single posts
 * Template Name: Examen4
 */
get_header();
global $wpdb; 
$id_dependiente=absint($_GET['id']);
$nombre_tabla='atulado_respuestas_dependientes';
$dependiente=$wpdb->get_row($wpdb->prepare("
      SELECT * FROM ".$wpdb->prefix."$nombre_tabla  
      where id_dependiente LIKE %s and id_curso=4",
      $id_dependiente
    ));


$estatus=!$dependiente->estatus?7:$dependiente->estatus;   
?>
<section class="custom-jumbotron text-center position-relative d-flex align-items-center justify-content-center">
  <img src="<?php echo get_template_directory_uri(); ?>/images/exam1.png" alt="Background" style="position: absolute; width: 100%; height: 100%; object-fit: cover; object-position: center;">
  <div class="container position-relative">
    <h2 class="custom-jumbotron-heading">Introducción Antibióticos</h2>
  </div>
</section>
<style>
    label.form-label{
        font-weight: 700;
    font-size: 18px;
    }
    .quiz-section{
        padding: 25px;
    }
</style>
<section class="course-content-section">

    <!-- Quiz Section -->
    <div class="quiz-section">
      <h2 class="quiz-title mb-4">Examen del Curso</h2>

      <!-- Quiz Form -->
      <form action="<?php echo get_permalink(328) ?>" method="post">
      
        <!-- Repeated block for each question -->
        <input type="hidden" name="estatus" value="<?php echo $estatus; ?>">
        <input type="hidden" name="id_dependiente" value="<?php echo $id_dependiente; ?>">
        <?php
        if($dependiente->p1==0 || $estatus==7){
        ?>    
        <div class="mb-3">
        <label for="question1" class="form-label">1. Un antibiótico es una sustancia química producida por:</label>
        <div class="form-check">
            <input class="form-check-input" type="radio" name="question1" id="question1-option1" value="1" required>
            <label class="form-check-label" for="question1-option1">a.	Microorganismos. </label>
        </div>
        
        <div class="form-check">
            <input class="form-check-input" type="radio" name="question1" id="question1-option2" value="2" required>
            <label class="form-check-label" for="question1-option2">b.	Un ser vivo o derivado sintético</label>
        </div>
        <div class="form-check">
            <input class="form-check-input" type="radio" name="question1" id="question1-option3" value="3" required>
            <label class="form-check-label" for="question1-option3">c.	Minerales.</label>
        </div>
        </div>
        <?php
        }
        if($dependiente->p2==0 || $estatus==7){
        ?>     
        <div class="mb-3">
        <label for="question2" class="form-label">2. ¿Un antibiótico mata o impide el crecimiento de ciertas clases de microorganismos sensibles? </label>
        <div class="form-check">
            <input class="form-check-input" type="radio" name="question2" id="question2-option1" value="1" required>
            <label class="form-check-label" for="question2-option1">a.	Verdadero</label>
        </div>
        <div class="form-check">
            <input class="form-check-input" type="radio" name="question2" id="question2-option2" value="2" required>
            <label class="form-check-label" for="question2-option2">b.	Falso</label>
        </div>
        </div>
        <?php
        }
        if($dependiente->p3==0 || $estatus==7){
        ?> 
        <div class="mb-3">
        <label for="question3" class="form-label">3. ¿La Amoxicilina pertenece a la familia de los antibióticos penicilínicos?</label>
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
        <label for="question4" class="form-label">4.	Dentro de la familia de los antibióticos macrólidos se encuentran:</label>
        <div class="form-check">
            <input class="form-check-input" type="radio" name="question4" id="question4-option1" value="1" required>
            <label class="form-check-label" for="question4-option1">a.	Cefadroxilo y Ciprofloxacina</label>
        </div>
        <div class="form-check">
            <input class="form-check-input" type="radio" name="question4" id="question4-option2" value="2" required>
            <label class="form-check-label" for="question4-option2">b.	Amoxicilina y Sultamicilina</label>
        </div>
        <div class="form-check">
            <input class="form-check-input" type="radio" name="question4" id="question4-option3" value="3" required>
            <label class="form-check-label" for="question4-option3">c.	Azitromicina y Claritromicina</label>
        </div>
        </div>
        <?php
        }
        if($dependiente->p5==0 || $estatus==7){
        ?> 
        <div class="mb-3">
        <label for="question5" class="form-label">5.	Los antibióticos pueden presentar interferencias con otros medicamentos al inhibir su acción o potencializarla, por lo que se recomienda:</label>
        <div class="form-check">
            <input class="form-check-input" type="radio" name="question5" id="question5-option1" value="1" required>
            <label class="form-check-label" for="question5-option1">a.	Hacer ejercicio con regularidad</label>
        </div>
        <div class="form-check">
            <input class="form-check-input" type="radio" name="question5" id="question5-option2" value="2" required>
            <label class="form-check-label" for="question5-option2">b.	Indicar al médico qué otros medicamentos se están consumiendo</label>
        </div>
        <div class="form-check">
            <input class="form-check-input" type="radio" name="question5" id="question5-option3" value="3" required>
            <label class="form-check-label" for="question5-option3">c.	Consumir al menos 8 vasos de agua al día</label>
        </div>
        </div>
        <?php
        }
        if($dependiente->p6==0 || $estatus==7){
        ?> 
        <div class="mb-3">
        <label for="question6" class="form-label">6.	¿Los alimentos pueden afectar la biodisponibilidad de los antibióticos?</label>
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
        <label for="question7" class="form-label">7.	¿Los antibióticos NO pueden causar efectos secundarios?</label>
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
        <label for="question8" class="form-label">8.	Un paciente puede desarrollar:</label>
        <div class="form-check">
            <input class="form-check-input" type="radio" name="question8" id="question8-option1" value="1" required>
            <label class="form-check-label" for="question8-option1">a.	Ningún efecto secundario</label>
        </div>
        <div class="form-check">
            <input class="form-check-input" type="radio" name="question8" id="question8-option2" value="2" required>
            <label class="form-check-label" for="question8-option2">b.	Todos los efectos secundarios</label>
        </div>
        <div class="form-check">
            <input class="form-check-input" type="radio" name="question8" id="question8-option3" value="3" required>
            <label class="form-check-label" for="question8-option3">c.	Uno o más efectos secundarios, o ninguno de ellos</label>
        </div>
        </div>
        <?php
        }
        if($dependiente->p9==0 || $estatus==7){
        ?> 
        <div class="mb-3">
        <label for="question9" class="form-label">9.	¿Los antibióticos pueden ser clasificados por su estructura química y agrupados en grandes familias?</label>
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
        <label for="question10" class="form-label">10.	¿La Clindamicina pertenece al grupo de antibióticos Quinolonas?</label>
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
