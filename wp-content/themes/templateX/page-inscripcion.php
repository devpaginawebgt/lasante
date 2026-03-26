<?php

/**
 * The template for displaying all single posts
 * Template Name: Inscripcion
 */
get_header();
global $wpdb;
//Resultados default
$paisSelect = 1;
$tipoDocumento = 'Número de identificación personal';
$codigoArea = '502';
$departamentoT = 'Departamento';
if ($_SESSION['pais'] == 'HN') {
  $paisSelect = 2;
  $tipoDocumento = 'Cédula';
  $codigoArea = '504';
  $productos = $wpdb->get_results("SELECT * FROM " . $wpdb->prefix . "atulado_productos WHERE honduras=$paisSelect AND id NOT IN (53,54) ORDER BY nombre ASC");
} elseif ($_SESSION['pais'] == 'PA') {
  $paisSelect = 3;
  $tipoDocumento = 'CIP';
  $codigoArea = '507';
  $departamentoT = 'Provincia';
  $productos = $wpdb->get_results("SELECT * FROM " . $wpdb->prefix . "atulado_productos WHERE panama=$paisSelect AND id NOT IN (53,54) ORDER BY nombre ASC");
} elseif ($_SESSION['pais'] == 'NI') {
  $paisSelect = 4;
  $tipoDocumento = 'Cédula';
  $codigoArea = '505';
  $departamentoT = 'Departamento';
  $productos = $wpdb->get_results("SELECT * FROM " . $wpdb->prefix . "atulado_productos WHERE nicaragua=$paisSelect AND id NOT IN (53,54) ORDER BY nombre ASC");
} elseif ($_SESSION['pais'] == 'CR') {
  $paisSelect = 5;
  $tipoDocumento = 'Cédula (ID 9 dígitos)';
  $codigoArea = '506';
  $departamentoT = 'Provincias';
  $productos = $wpdb->get_results("SELECT * FROM " . $wpdb->prefix . "atulado_productos WHERE costarica=$paisSelect AND id NOT IN (53,54) ORDER BY nombre ASC");
} else {
  $productos = $wpdb->get_results("SELECT * FROM " . $wpdb->prefix . "atulado_productos WHERE guatemala=$paisSelect AND id NOT IN (53,54) ORDER BY nombre ASC");
}
$pais = $wpdb->get_row("SELECT * FROM " . $wpdb->prefix . "atulado_paises where id=$paisSelect ORDER BY id ASC");
$departamentos = $wpdb->get_results("SELECT * FROM " . $wpdb->prefix . "atulado_departamentos where id_pais=$paisSelect ORDER BY nombre ASC");




?>
<main id="contenedor_principal">
  <section id="" class="container">
    <div class="row">
      <div class="col-md-4 infoHome1">
        <div class="row">
          <p class="subtitulo">Programa apoyo al paciente</p>
          <h1 class="grande w-100"><?php the_title() ?></h1>
          <div class="lineaVertical"></div>
        </div>
      </div>
      <div class="col-md-8 infoInternaTitulo">
        <div class="row">
          <p class="especialParrafo"><img class="logoImg" src="<?php bloginfo('template_directory'); ?>/images/logo_mas_salud.png" alt="Mas Salud">, favorece el éxito de tu tratamiento, mejorando tu experiencia y apoyándote durante el tiempo que este dure.</p>
        </div>
      </div>
    </div>
  </section>
  <section id="ventajasHome" class="container">
    <div class="row">
      <div class="col-md-8">
        <form id="formularioSuscribete" method="POST" action="<?php echo esc_url(admin_url('admin-post.php')) ?>">
          <?php
          //Configuraciones 
          wp_nonce_field(get_permalink());

          $numero1 = rand(1, 10);
          $numero2 = rand(1, 10);
          ?>
          <input type="hidden" name="action" value="a_guardar_paciente">
          <input type="hidden" name="post" value="a_guardar_paciente">
          <input type="hidden" name="id_post" value="<?php echo get_the_ID(); ?>">
          <input type="hidden" name="numero1" value="<?php echo $numero1; ?>">
          <input type="hidden" name="numero2" value="<?php echo $numero2; ?>">
          <div class="form-group row">
            <h3>Datos del afiliado</h3>
          </div>
          <div class="form-group row">
            <label for="inputPais" class="col-sm-3 col-form-label">País de residencia</label>
            <div class="col-sm-9">
              <select id="inputPais" class="form-control custom-select custom-select-lg" name="pais" required>
                <option value="<?php echo $pais->id; ?>"><?php echo $pais->nombre; ?></option>
              </select>
            </div>
          </div>
          <div class="form-group row">
            <label for="inputDepartamento" class="col-sm-3 col-form-label"><?php echo $departamentoT; ?></label>
            <div class="col-sm-9">
              <span id="departamentoSpinner" class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>
              <select id="inputDepartamento" class="form-control custom-select custom-select-lg" name="departamento" required>
                <option value="">Seleccione su <?php echo $departamentoT; ?></option>
                <?php
                foreach ($departamentos as $departamento) {
                ?>
                  <option value="<?php echo $departamento->id; ?>"><?php echo $departamento->nombre; ?></option>
                <?php
                }
                ?>
              </select>
            </div>
          </div>
          <div class="form-group row">
            <label for="inputNombre" class="col-sm-3 col-form-label">Nombre</label>
            <div class="col-sm-9">
              <input type="text" class="form-control" id="inputNombre" placeholder="Ingrese su nombre" name="nombre" required>
            </div>
          </div>
          <div class="form-group row">
            <label for="inputApellido" class="col-sm-3 col-form-label">Apellido</label>
            <div class="col-sm-9">
              <input type="text" class="form-control" id="inputApellido" placeholder="Ingrese su apellido" name="apellido" required>
            </div>
          </div>

          <!-- <div class="form-group row">
            <label for="inputDireccion" class="col-sm-3 col-form-label">Código del personal de farmacia</label>
            <div class="col-sm-9">
              <input type="text" class="form-control" id="inputDireccion" placeholder="Código del personal de farmacia" name="direccion">
            </div>
          </div> -->
          <div class="form-group row">
            <label for="inputDireccion" class="col-sm-3 col-form-label">Dirección</label>
            <div class="col-sm-9">
              <input type="text" class="form-control" id="inputDireccion" placeholder="Ingrese su dirección" name="direccion" required>
            </div>
          </div>
          <div class="form-group row">
            <label for="inputEmai3" class="col-sm-3 col-form-label">Correo electrónico</label>
            <div class="col-sm-9">
              <input type="email" class="form-control" id="inputEmail" placeholder="Ingrese su correo electrónico" name="mail">
            </div>
          </div>
          <div class="form-group row">
            <label for="inputCelular" class="col-sm-3 col-form-label">Número de celular</label>
            <div class="col-sm-9">
              <div class="input-group mb-2">
                <div class="input-group-prepend">
                  <div class="input-group-text">(<span id="codigo_area"><?php echo $codigoArea; ?></span>)</div>
                </div>
                <input type="number" class="form-control" id="inputCelular" onkeypress="return check(event)" minlength="8" placeholder="Ingrese su celular" name="celular" required>
                <div class="valid-feedback" style="font-size: 1.4rem;">
                  !Importante¡ recibirá notificaciones cuando se realice el canje del producto.
                </div>
                <div class="invalid-feedback" style="font-size: 1.4rem;">
                  !Importante¡ recibirá notificaciones cuando se realice el canje del producto.
                </div>
              </div>
            </div>
          </div>
          <div class="form-group row">
            <label for="inputDias" class="col-sm-3 col-form-label">Fecha de nacimiento</label>
            <div class="col">
              <select id="inputDias" class="form-control custom-select custom-select-lg" name="dia" required>
                <option selected value="">día</option>
                <?php
                for ($dia = 1; $dia <= 31; $dia++) {
                ?>
                  <option value="<?php echo $dia; ?>"><?php echo $dia; ?></option>
                <?php
                }
                ?>
              </select>
            </div>
            <div class="col">
              <select id="inputMeses" class="form-control custom-select custom-select-lg" name="mes" required>
                <option selected value="">mes</option>
                <?php
                for ($dia = 1; $dia <= 12; $dia++) {
                ?>
                  <option value="<?php echo $dia; ?>"><?php echo $dia; ?></option>
                <?php
                }
                ?>
              </select>
            </div>
            <div class="col">
              <select id="inputAnos" class="form-control custom-select custom-select-lg" name="ano" required>
                <option selected value="">año</option>
                <?php
                $currentYear = (int)date("Y");
                $maxYear = $currentYear - 18; // Edad mínima de 18 años
                $minYear = $currentYear - 110; // Edad máxima de 110 años

                for ($year = $maxYear; $year >= $minYear; $year--) {
                ?>
                  <option value="<?php echo $year; ?>"><?php echo $year; ?></option>
                <?php
                }
                ?>
              </select>
            </div>
          </div>
          <fieldset class="form-group">
            <div class="row">
              <legend class="col-form-label col-sm-3 pt-0">Tipo de identificación</legend>
              <div class="col-sm-9">
                <div class="custom-control custom-radio custom-control-inline">
                  <input type="radio" id="customRadioInline1" name="tipoIdentificacion" class="custom-control-input" value="dpi" checked required>
                  <label class="custom-control-label" for="customRadioInline1"><?php echo $tipoDocumento; ?></label>
                </div>
                <div class="custom-control custom-radio custom-control-inline">
                  <input type="radio" id="customRadioInline2" name="tipoIdentificacion" class="custom-control-input" value="pasaporte" required>
                  <label class="custom-control-label" for="customRadioInline2">Pasaporte</label>
                </div>
              </div>
            </div>
          </fieldset>
          <div class="form-group row">
            <label for="inputDPI" class="col-sm-3 col-form-label">Número de <span class="tipoIdentificacion"><?php echo $tipoDocumento; ?></span></label>
            <div class="col-sm-9">
              <input type="text" class="form-control" minlength="4" id="inputDPI" placeholder="Ingrese su <?php echo $tipoDocumento; ?>" onkeypress="return check(event)" name="dpiPasaporte" required>
              <div class="invalid-feedback">
                Ya esta registrado el <?php echo $tipoDocumento; ?> o Pasaporte.
              </div>
            </div>
          </div>
          <!-- ********************************SECCION 2************************ -->

          <hr>

          <div class="form-group row">
            <h2 class="text-center font-weight-bold">Información para el programa</h3>
          </div>

          <div class="form-group row">


            <label for="inputDireccion" class="col-sm-3 col-form-label">Medicamento</label>
            <div class="col-sm-9">

              <div class="input-group mb-2">
                <div class="input-group-prepend">
                  <div class="input-group-text"><i class="fas fa-briefcase-medical"></i></div>
                </div>
                <select id="inputProducto" class="form-control custom-select custom-select-lg" name="medicamento" required>
                  <option class="opcionDefault" selected value="">Seleccione el medicamento</option>
                  <?php
                  //Seleccionar departamentos por el primer pais
                  foreach ($productos as $producto) {
                  ?>
                    <option value="<?php echo $producto->id; ?>"><?php echo $producto->nombre; ?></option>
                  <?php
                  }
                  ?>
                </select>
              </div>

            </div>






          </div>

          <hr>



          <!-- <div class="form-group row doctorMedicamento">
            <label for="" class="col-sm-3 col-form-label">Datos del médico y medicamento</label>
            <div class="col">
              <div class="input-group mb-2">
                <div class="input-group-prepend">
                    <div class="input-group-text"><i class="fas fa-user-md"></i></div>
                </div>
                <input type="text" class="form-control" id="medico" placeholder="Nombre del médico" name="medico" >
                <span id="doctorSpinner" class="spinner-border spinner-border-sm spinnerAtulado" role="status" aria-hidden="true"></span>
              </div>
            </div>
            <div class="col">
              <div class="input-group mb-2">
                <div class="input-group-prepend">
                    <div class="input-group-text"><i class="fas fa-briefcase-medical"></i></div>
                </div>
                <select id="inputProducto" class="form-control custom-select custom-select-lg" name="medicamento">
                  <option class="opcionDefault" selected value="">Seleccione el medicamento</option>
                <?php
                //Seleccionar departamentos por el primer pais
                foreach ($productos as $producto) {
                ?>
                  <option value="<?php echo $producto->id; ?>"><?php echo $producto->nombre; ?></option>
                  <?php
                }
                  ?>
                </select>
              </div>
            </div>
            <div class="col-sm-1">
              <button id="agregarProducto" type="button" class="btn btn-info btn-lg">Agregar</button>
            </div>
            <div id="listadoProductos" class="col-md-12">
              <div class="row">
                <div class="espacio col-md-3"></div>
                <div id="doctorAgregar" class="col">
                
                </div>
                 <div id="productosAgregar" class="col">
          
                </div>
                <div id="botonEliminarP" class="col-sm-1">
           
                </div>
              </div>
            </div>
      </div> -->

          <div class="form-group row">
            <h3 class="text-center font-weight-bold">Responde para verificar que eres humano</h2>
          </div>

          <div class="form-group d-flex align-items-center my-5">
            <label for="suma" class="mr-2 font-weight-bold">¿Cuánto es la suma de <?php echo $numero1; ?> + <?php echo $numero2; ?>? <span class="text-danger fw-bold">*</span></label>
            <input type="text" class="form-control" id="suma" name="suma" required style="width: auto;">
            <?php if (isset($_GET['info'])): ?>
              <script>
                document.addEventListener("DOMContentLoaded", function() {
                  alert("<?php echo esc_js($_GET['info']); ?>");

                  // Limpiar la URL después de mostrar el alert
                  const newUrl = window.location.origin + window.location.pathname;
                  window.history.replaceState({}, document.title, newUrl);
                });
              </script>
            <?php endif; ?>
          </div>

          <hr>
          
          <div class="form-group row">
            <legend class="col-form-label col-sm-3 pt-0">He leído los Términos y Condiciones del programa</legend>
            <div class="col-sm-3">
              <div class="form-check">
                <input class="form-check-input" type="checkbox" id="checkTerminosCondiciones" name="terminosCondiciones" required>
                <label class="form-check-label" for="checkTerminosCondiciones">
                  Acepto los terminos y condiciones
                </label>
              </div>
            </div>
          </div>
          <div class="form-group row">
            <div class="col-sm-9">
              <div class="row">
                <button id="btnSuscribete" type="submit" class="btn btn-primary btn-lg">Suscríbete</button>
              </div>
            </div>
          </div>
        </form>
      </div>
      <div class="col-md-4 d-none d-md-block">
        <img class="rellax img-fluid" src="<?php bloginfo('template_directory'); ?>/images/doctor-atulado-apoyo-paciente-inscripcion.jpg" alt="Doctor atulado apoyo al paciente" data-rellax-speed="-1">
      </div>
    </div>
  </section>
</main>
<script>
  function check(e) {
    tecla = (document.all) ? e.keyCode : e.which;

    //Tecla de retroceso para borrar, siempre la permite
    if (tecla == 8) {
      return true;
    }

    // Patron de entrada, en este caso solo acepta numeros y letras
    patron = /[A-Za-z0-9]/;
    tecla_final = String.fromCharCode(tecla);
    return patron.test(tecla_final);
  }
</script>
<?php get_footer(); ?>