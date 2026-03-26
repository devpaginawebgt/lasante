<?php

/**
 * The template for displaying all single posts
 * Template Name: Examen1
 */
get_header();
global $wpdb;
$id_pagina = 282;
$id_curso = 18;
$nombre_curso = 'Irbesartán';

$id_dependiente = absint($_GET['id']);
$nombre_tabla = 'atulado_respuestas_dependientes';
$dependiente = $wpdb->get_row($wpdb->prepare(
    "
      SELECT * FROM " . $wpdb->prefix . "$nombre_tabla  
      where id_dependiente LIKE %s and id_curso=$id_curso",
    $id_dependiente
));


$estatus = !$dependiente->estatus ? 7 : $dependiente->estatus;


$questions = [
    [
        'question' => 'Irbesartán está indicado para el tratamiento de hipertensión arterial, como coadyuvante en la protección renal en pacientes con diabetes tipo 2.',
        'options' => [
            ['value' => 1, 'text' => 'Verdadero'],
            ['value' => 2, 'text' => 'Falso']
        ]
    ],
    [
        'question' => 'Cada tableta de Irbesartán contiene:',
        'options' => [
            ['value' => 1, 'text' => '150 mg o 300 mg'],
            ['value' => 2, 'text' => '145mg o 300mg'],
            ['value' => 3, 'text' => '200mg o 300mg']
        ]
    ],
    [
        'question' => 'La Santé cuenta con las siguientes presentaciones:',
        'options' => [
            ['value' => 1, 'text' => 'Irbesartán 150mg/300mg caja por 20'],
            ['value' => 2, 'text' => 'Irbesartán 150mg/300mg caja por 30'],
            ['value' => 3, 'text' => 'Irbesartán 120mg/300mg caja por 30']
        ]
    ],
    [
        'question' => 'La dosis recomendada de Irbesartán en adultos para administración vía oral con Hipertensión arterial es de 150mg/300mg una vez al día:',
        'options' => [
            ['value' => 1, 'text' => 'Verdadero'],
            ['value' => 2, 'text' => 'Falso']
        ]
    ],
    [
        'question' => 'La dosis recomendada de Irbesartán en adulto con hipertensión arterial con diabetes mellitus II es de una dosis inicial de 150mg una vez al día y mantenimiento 300mg al día.',
        'options' => [
            ['value' => 1, 'text' => 'Verdadero'],
            ['value' => 2, 'text' => 'Falso']
        ]
    ],
    [
        'question' => 'Dentro de las advertencias se han reportado algunos síntomas:',
        'options' => [
            ['value' => 1, 'text' => 'Fatiga, diarrea, dolor abdominal, ansiedad, dolor torácico, mareo, edema, dolor de cabeza, dolor muscular, faringitis, náuseas, rinitis, taquicardia, entre otros.'],
            ['value' => 2, 'text' => 'Falta de equilibrio, visión borrosa'],
            ['value' => 3, 'text' => 'Falta de apetito']
        ]
    ],
    [
        'question' => 'En contraindicaciones, se han reportado hipertensión ortostática con baja frecuencia, proteinuría, urticaria, angioedema e incremento en pruebas de función hepática.',
        'options' => [
            ['value' => 1, 'text' => 'Verdadero'],
            ['value' => 2, 'text' => 'Falso']
        ]
    ],
    [
        'question' => 'En raras oportunidades se ha presentado hipercalemia y rabdomiólisis.',
        'options' => [
            ['value' => 1, 'text' => 'Verdadero'],
            ['value' => 2, 'text' => 'Falso']
        ]
    ],
    [
        'question' => 'Está contraindicado en pacientes con hipersensibilidad al Irbesartán o a cualquier componente de su formulación.',
        'options' => [
            ['value' => 1, 'text' => 'Verdadero'],
            ['value' => 2, 'text' => 'Falso']
        ]
    ],
    [
        'question' => 'También está contraindicado en embarazos y lactancia.',
        'options' => [
            ['value' => 1, 'text' => 'Verdadero'],
            ['value' => 2, 'text' => 'Falso']
        ]
    ]
];


?>
<!-- Hero Section -->
<section class="custom-jumbotron text-center position-relative d-flex align-items-center justify-content-center">
    <img src="<?php echo get_template_directory_uri(); ?>/images/exam1.png" alt="Background" style="position: absolute; width: 100%; height: 100%; object-fit: cover; object-position: center;">
    <div class="container position-relative">
        <h2 class="custom-jumbotron-heading"><?php echo $nombre_curso ?></h2>
    </div>
</section>
<style>
    label.form-label {
        font-weight: 700;
        font-size: 18px;
    }
</style>
<section class="course-content-section">


<!-- <div class="row justify-content-center">
    <div class="col-md-6">
        <h2 class="text-center">¿Sabías qué?</h2>
        <p class="alert alert-info text-center">
            El Esomeprazol ayuda a reducir la producción de ácido, lo que facilita la curación de las úlceras y previene su reaparición, mantiene el Ph intragástrico 16.8 horas.
            Si bien, el uso abusivo del esomeprazol de tiempos prolongados mayor a 1 año se ha relacionado con reacciones adversas.
        </p>
    </div>
</div> -->

    <!-- Quiz Section -->
    <div class="quiz-section">
        <h2 class="quiz-title mb-4">Examen del Curso</h2>

        <!-- Quiz Form -->
        <form action="<?php echo get_permalink($id_pagina) ?>" method="post">
            <input type="hidden" name="estatus" value="<?php echo $estatus; ?>">
            <input type="hidden" name="id_dependiente" value="<?php echo $id_dependiente; ?>">

            <?php foreach ($questions as $index => $question) {
                $question_number = $index + 1;
                $dependiente_property = "p" . $question_number;
                if ($dependiente->$dependiente_property == 0 || $estatus == 7) { ?>
                    <div class="mb-4">
                        <label for="question<?php echo $question_number; ?>" class="form-label"><?php echo $question_number . '. ' . $question['question']; ?></label>
                        <?php foreach ($question['options'] as $option) { ?>
                            <div class="form-check">
                                <input class="form-check-input" type="radio" name="question<?php echo $question_number; ?>" id="question<?php echo $question_number; ?>-option<?php echo $option['value']; ?>" value="<?php echo $option['value']; ?>" required>
                                <label class="form-check-label" for="question<?php echo $question_number; ?>-option<?php echo $option['value']; ?>">
                                    <?php echo $option['text']; ?>
                                </label>
                            </div>
                        <?php } ?>
                    </div>
                <?php } ?>
            <?php } ?>

            <!-- Submit Button -->
            <div class="text-center">
                <button type="submit" class="btn btn-primary">Enviar respuestas</button>
            </div>
        </form>

    </div>
</section>


<?php get_footer(); ?>