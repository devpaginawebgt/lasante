<?php
global $wpdb;
$user = new WP_User(get_current_user_id());
$userId = $user->ID;
$idPais = get_user_meta($userId, 'id_pais', true);
$id_farmacia = get_user_meta($userId, 'id_farmacia', true);

if ($idPais == 1) {
  $tipoDocumento = "DPI";
  $whereProductos = "guatemala=1";
  $nombreProfesorado = "Colegiado";
} elseif ($idPais == 2) {
  $tipoDocumento = "CÉDULA";
  $whereProductos = "honduras=2";
  $nombreProfesorado = "Colegiado";
} elseif ($idPais == 3) {
  $tipoDocumento = "CÉDULA";
  $whereProductos = "panama=3";
  $nombreProfesorado = "No. de Idoneidad";
} elseif ($idPais == 4) {
  $tipoDocumento = "CÉDULA";
  $whereProductos = "nicaragua=4";
  $nombreProfesorado = "Colegiado";
} elseif ($idPais == 5) {
  $tipoDocumento = "CÉDULA (ID 9 dígitos)";
  $whereProductos = "costarica=5";
  $nombreProfesorado = "Colegiado";
} else {
  $whereProductos = "guatemala=1";
  $nombreProfesorado = "Colegiado";
}


// $productos = $wpdb->get_results("SELECT * FROM " . $wpdb->prefix . "atulado_productos WHERE $whereProductos ORDER BY nombre ASC");



if ($id_farmacia == 344 || $id_farmacia == 302) {
  $productos = $wpdb->get_results("
              SELECT * FROM " . $wpdb->prefix . "atulado_productos WHERE $whereProductos AND id NOT IN (37,38,39,40,43,44,33,34) ORDER BY nombre ASC");
} elseif ($id_farmacia == 328 || $id_farmacia == 329) {
  $productos = $wpdb->get_results("
              SELECT * FROM " . $wpdb->prefix . "atulado_productos WHERE $whereProductos AND id NOT IN (43,44,33,34,39,40) ORDER BY nombre ASC");
} elseif ($id_farmacia == 314 || $id_farmacia == 312 || $id_farmacia == 311 || $id_farmacia == 327 || $id_farmacia == 317) {
  $productos = $wpdb->get_results("
              SELECT * FROM " . $wpdb->prefix . "atulado_productos WHERE $whereProductos AND id NOT IN (43,44,33,34,55,56) ORDER BY nombre ASC");
} else {
  $productos = $wpdb->get_results("
              SELECT * FROM " . $wpdb->prefix . "atulado_productos WHERE $whereProductos AND id NOT IN (53,54,55,56) ORDER BY nombre ASC");
}


$userRole = $user->roles[0];
if ($userRole != 'dependiente') {
  die('Falta de permisos');
}
$userName = $user->display_name;
?>


<?
if ($idPais == 4) {
?>
  <div class="col-md-12">
    <img src="<?php bloginfo('template_directory'); ?>/images/EFC Escuela de Formación Comercial_LA SANTE_EFC_cintillo_3.png" class="img-fluid" alt="Banner de Producto">
  </div>
<?php
}
?>


<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>


<style>
  #alerta-doctor {
    display: none;
  }

  .ui-autocomplete {
    z-index: 1060;
  }
</style>


<h1 class="primero">Datos del afiliado</h1>

<p class="alert alert-info" style="border: 2px solid #007bff; background-color: #e7f1ff; padding: 15px; font-weight: bold; text-align: center;">
  ⚠️ Recuerda que el paciente tiene un plazo de 3 meses para realizar su última compra y obtener el canje del producto. Las facturas después de este período se anulan automáticamente.
</p>

<p>Ingresa los datos del afiliado su <?php echo $tipoDocumento; ?> o Pasaporte, nombre, número de factura de la compra y la fecha de la factura.</p>



<!-- Alerta -->
<div id="alertaFormulario" class="alert alert-warning" role="alert">
</div>
<!-- fin alerta -->
<form id="formularioRegistroCompra" method="POST" action="<?php echo esc_url(admin_url('admin-post.php')) ?>" autocomplete="off">
  <?php wp_nonce_field(get_permalink()); ?>
  <input type="hidden" name="action" value="a_ingresar_compra">
  <input type="hidden" name="post" value="a_ingresar_compra">
  <input type="hidden" id="idCadena" value="<?php echo $id_farmacia; ?>">

  <div class="form-row">
    <!-- <div class="form-group col-xs-3">
      <label for="nombreAfiliado">Fecha</label>
      <input type="text" class="form-control" name="datepicker" id="datepicker">
    </div> -->
    <?php
    if ($userId == 749) {
    ?>
      <div class="form-group col-xs-3">
        <label for="nombreAfiliado">Farmacia</label>
        <input type="text" class="form-control" name="farmacia_lafage" id="farmacia_lafage">
      </div>
    <?php
    } else {
    ?>
      <input type="hidden" name="farmacia_lafage" value="0">
    <?php
    }
    ?>
  </div>

  <div class="form-row">
    <div class="form-group col-md-1">
      <label for="codigoFarmacia">Código</label>
      <input type="number" class="form-control" id="codigoFarmacia" name="idDependiente" value="<?php echo $userId; ?>" readonly>
    </div>
    <div class="form-group col-md-3">
      <label for="dpi"><?php echo $tipoDocumento; ?> o Pasaporte</label>
      <input type="text" class="form-control" minlength="4" id="dpi" name="dpi" placeholder="Ingrese <?php echo $tipoDocumento; ?> o Pasaporte" required>
      <div class="invalid-feedback">
        'Verifique que no posee espacios en blanco o guiones, de lo contrario hay que registrar al paciente.'
      </div>
    </div>
    <div class="form-group col-md-3">
      <label for="nombreAfiliado">Nombre del afiliado</label>
      <input type="text" class="form-control" id="nombreAfiliado" placeholder="Nombre del afiliado" readonly>
    </div>
    <div class="form-group col">
      <label for="nombreAfiliado">Número Factura</label>
      <div style="display: flex; flex-wrap: wrap;">
        <input style="flex: 0 0 20%;" type="hidden" class="form-control col-xs-2" id="serieFactura" name="serieFactura" placeholder="Serie" value="">
        <input style="flex: 0 0 80%;" type="text" class="form-control col-xs-6" id="numeroFactura" name="numeroFactura" minlength="3" placeholder="Número de factura" required>
      </div>
    </div>

  </div>



  <!-- Pregunta sobre si tiene receta médica -->
  <hr>
  <div class="form-group row my-5">
    <label for="recetaMedica" class="col-sm-2 col-form-label">¿Tiene receta médica?</label>
    <div class="col-sm-10">
      <div class="form-check form-check-inline">
        <input class="form-check-input" type="radio" name="recetaMedica" id="recetaSi" value="1" required>
        <label class="form-check-label" for="recetaSi">Sí</label>
      </div>
      <div class="form-check form-check-inline">
        <input class="form-check-input" type="radio" name="recetaMedica" id="recetaNo" value="0" required>
        <label class="form-check-label" for="recetaNo">No</label>
      </div>
    </div>
  </div>
  <hr>
  <!-- Formulario de asignación de doctor (inicialmente oculto) -->
  <div id="asignarDoctorForm" style="display:none;">
    <h2 class="my-3"><strong>Información del médico que receta</strong></h2>

    <div class="form-row">
      <!-- Campo Nombre del Médico y Spinner -->
      <div class="form-group col-md-6">
        <label for="medico">Nombre del médico y apellidos</label>
        <div class="input-group mb-2">
          <div class="input-group-prepend">
            <div class="input-group-text"><i class="fas fa-user-md"></i></div>
          </div>
          <input type="text" class="form-control" id="medico" placeholder="Nombre del médico y apellidos" name="medico">
          <span id="doctorSpinner" class="spinner-border spinner-border-sm" role="status" aria-hidden="true" style="display:none;"></span>
        </div>
        <input type="hidden" id="id_medico" name="id_medico" value="0">
        <div class="alert alert-info mt-2" id="alerta-doctor" style="display: none;"></div>
      </div>

      <!-- Campo Colegiado con ícono -->
      <div class="form-group col-md-6">
        <label for="colegiado"><?php echo $nombreProfesorado ?></label>
        <div class="input-group mb-2">
          <div class="input-group-prepend">
            <div class="input-group-text"><i class="fas fa-id-card"></i></div>
          </div>
          <input type="text" id="colegiado" class="form-control" placeholder="<?php echo $nombreProfesorado ?>" name="colegiado">
        </div>
      </div>
    </div>

  </div>

  <h1>Ingreso de nueva compra</h1>
  <p>Debes ingresar mínimo un producto</p>
  <div class="form-row">
    <div class="form-group col-xs-1">
      <label for="codigoFarmacia">Cantidad</label>
      <select id="inputProducto" class="form-control custom-select custom-select-lg">
        <option class="opcionDefault" value="" selected>Cajas</option>
        <?php
        //Seleccionar departamentos por el primer pais
        for ($i = 1; $i < 17; $i++) {
        ?>
          <option value="<?php echo $i; ?>"><?php echo $i; ?></option>
        <?php
        }
        ?>
      </select>
    </div>
    <div class="form-group col">
      <label for="dpi">Producto</label>
      <select id="inputProductoInfo" class="form-control custom-select custom-select-lg">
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
    <div class="form-group col" style="display: flex; flex-direction: column;">
      <label for="" style="height: 22px">&#32;</label>
      <button id="botonAgregarProducto" class="btn btn-primary form-control" style="width: 100px;">Agregar</button>
    </div>
  </div>
  <h1>Registro de compra</h1>
  <table class="table">
    <thead class="table-primary">
      <tr>
        <th scope="col">#</th>
        <th scope="col">Cantidad</th>
        <th scope="col">Productos</th>
        <th scope="col">Acción</th>
      </tr>
    </thead>
    <tbody id="tablaRegistroProductos">
      <tr>
        <th scope="row" colspan="4" class="tablaIngresoMinimo">Debe registrar mínimo una compra.</th>
      </tr>
    </tbody>
  </table>
  <br />
  <div class="alert alert-warning" role="alert">
    Debes ingresar tu <?php echo $tipoDocumento; ?> para utilizar la plataforma. <strong id='nombreAfiliado2'></strong>
    <input type="hidden" id="nombreDependiente" name="nombreDependiente"></input>
    <input id="dpi_dependiente" minlength="4" type="text" class="form-control" name="dpi_dependiente" placeholder="Ingresa <?php echo $tipoDocumento; ?> (Debes estar inscrito para utilizar la plataforma)" required>
    <p class="alertaR"></p>
  </div>
  <button type="submit" class="btn btn-primary enviarFormulario">
    <span class="spinner-border spinner-border-sm ocultarCargando" role="status" aria-hidden="true"></span> Registrar la Compra
  </button>

</form>


<!-- Modal Paciente -->
<div class="modal" id="info_paciente" tabindex="-1" role="dialog" aria-labelledby="info_paciente2" aria-hidden="true">
  <div class="modal-dialog modal-lg" role="document">
    <div class="modal-content ">
      <div class="modal-header">
        <h5 class="modal-title" id="info_paciente2">ACTUALIZACIÓN DE DATOS MÁS SALUD</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <input type="hidden" id="activar_paciente" value="0">
      <div class="modal-body">
        <div class="" style="padding:20px">
          <form id="actulizar_paciente">
            <div class="form-group row">
              <label for="inputNombre" class="col-sm-2 col-form-label">Nombre</label>
              <div class="col-sm-10">
                <input type="text" class="form-control" id="inputNombre2" placeholder="Ingrese su nombre" name="nombre">
              </div>
            </div>
            <div class="form-group row">
              <label for="inputApellido" class="col-sm-2 col-form-label">Apellido</label>
              <div class="col-sm-10">
                <input type="text" class="form-control" id="inputApellido2" placeholder="Ingrese su apellido" name="apellido">
              </div>
            </div>
            <div class="form-group row">
              <label for="inputApellido" class="col-sm-2 col-form-label">Sexo</label>
              <div class="col-sm-10">
                <select id="sexo2" class="form-control custom-select custom-select-lg" name="sexo">
                  <option selected value="">Seleccione el sexo</option>
                  <option value="1">Hombre</option>
                  <option value="2">Mujer</option>
                </select>
              </div>
            </div>
            <div class="form-group row">
              <label for="inputDireccion" class="col-sm-2 col-form-label">Dirección</label>
              <div class="col-sm-10">
                <input type="text" class="form-control" id="inputDireccion2" placeholder="Ingrese su dirección" name="direccion">
              </div>
            </div>
            <div class="form-group row">
              <label for="inputEmai3" class="col-sm-2 col-form-label">Correo electrónico</label>
              <div class="col-sm-10">
                <input type="email" class="form-control" id="inputEmail2" placeholder="Ingrese su correo electrónico" name="mail">
              </div>
            </div>
            <div class="form-group row">
              <label for="inputCelular" class="col-sm-2 col-form-label">Número de celular</label>
              <div class="col-sm-10">
                <div class="input-group mb-2">

                  <input type="number" class="form-control" id="inputCelular2" onkeypress="return check(event)" minlength="8" placeholder="Ingrese su celular" name="celular">
                  <div class="valid-feedback" style="font-size: 1.4rem;">
                    !Importante¡ recibirá notificaciones cuando se realice el canje del producto.
                  </div>
                  <div class="invalid-feedback" style="font-size: 1.4rem;">
                    Debe tener 8 dígitos.
                  </div>
                </div>
              </div>
            </div>
            <div class="form-group row">
              <label for="inputDPI" class="col-sm-2 col-form-label">Número de <span class="tipoIdentificacion"><?php echo $tipoDocumento; ?> del paciente</span></label>
              <div class="col-sm-10">
                <input type="text" class="form-control" id="inputDPI2" placeholder="Ingrese su <?php echo $tipoDocumento; ?>" onkeypress="return check(event)" name="dpiPasaporte">
                <input type="hidden" name="id_paciente2" id="id_paciente2">
              </div>
            </div>
            <div class="form-group row">
              <label for="inputDPI" class="col-sm-2 col-form-label">Número de <span class="tipoIdentificacion"><?php echo $tipoDocumento; ?> dependiente</span></label>
              <div class="col-sm-10">
                <p class="bienvenido2"></p>
                <input type="text" class="form-control" id="inputDPI3" placeholder="Ingrese tu <?php echo $tipoDocumento; ?> como dependiente" onkeypress="return check(event)" name="dpi_dependiente">
                <input type="hidden" name="id_dependiente2" id="id_dependiente2">
                <p class="alerta2"></p>
              </div>
            </div>
            <button id="btn_acutalizar_paciente" class="btn btn-primary " form="actulizar_paciente">Actualizar datos</button>
          </form>
        </div>
      </div>
    </div>
  </div>
</div>
<!-- Modal Dependiente -->
<div class="modal" id="info_dependiente" tabindex="-1" role="dialog" aria-labelledby="info_dependiente2" aria-hidden="true">
  <div class="modal-dialog modal-lg" role="document">
    <div class="modal-content ">
      <div class="modal-header">
        <h5 class="modal-title" id="info_dependiente2">ACTUALIZACIÓN DE DATOS MÁS SALUD</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body">
        <div class="" style="padding:20px">
          <form id="actulizar_dependiente" method="POST" action="<?php echo esc_url(admin_url('admin-post.php')) ?>">
            <input type="hidden" name="action" value="a_actualizar_dependiente">
            <input type="hidden" name="post" value="a_actualizar_dependiente">
            <div class="form-group row">
              <label for="inputNombre" class="col-sm-2 col-form-label">Nombre</label>
              <div class="col-sm-10">
                <input type="text" class="form-control" id="inputNombre" placeholder="Ingrese su nombre" name="nombre">
              </div>
            </div>
            <div class="form-group row">
              <label for="inputApellido" class="col-sm-2 col-form-label">Apellido</label>
              <div class="col-sm-10">
                <input type="text" class="form-control" id="inputApellido" placeholder="Ingrese su apellido" name="apellido">
              </div>
            </div>
            <div class="form-group row">
              <label for="inputApellido" class="col-sm-2 col-form-label">Sexo</label>
              <div class="col-sm-10">
                <select id="sexo" class="form-control custom-select custom-select-lg" name="sexo2">
                  <option selected value="">Seleccione el sexo</option>
                  <option value="1">Hombre</option>
                  <option value="2">Mujer</option>
                </select>
              </div>
            </div>
            <div class="form-group row">
              <label for="inputDireccion" class="col-sm-2 col-form-label">Dirección</label>
              <div class="col-sm-10">
                <input type="text" class="form-control" id="inputDireccion" placeholder="Ingrese su dirección" name="direccion">
              </div>
            </div>
            <div class="form-group row">
              <label for="inputEmai3" class="col-sm-2 col-form-label">Correo electrónico</label>
              <div class="col-sm-10">
                <input type="email" class="form-control" id="inputEmail" placeholder="Ingrese su correo electrónico" name="mail">
              </div>
            </div>
            <div class="form-group row">
              <label for="inputCelular" class="col-sm-2 col-form-label">Número de celular</label>
              <div class="col-sm-10">
                <div class="input-group mb-2">

                  <input type="number" class="form-control" id="inputCelular" onkeypress="return check(event)" minlength="8" placeholder="Ingrese su celular" name="celular">
                  <div class="valid-feedback" style="font-size: 1.4rem;">
                    !Importante¡ recibirá notificaciones cuando se realice el canje del producto.
                  </div>
                  <div class="invalid-feedback" style="font-size: 1.4rem;">
                    Debe tener 8 dígitos.
                  </div>
                </div>
              </div>
            </div>
            <div class="form-group row">
              <label for="inputDPI" class="col-sm-2 col-form-label">Número de <span class="tipoIdentificacion"><?php echo $tipoDocumento; ?></span></label>
              <div class="col-sm-10">
                <input type="text" class="form-control" id="inputDPI" placeholder="Ingrese su <?php echo $tipoDocumento; ?>" onkeypress="return check(event)" name="dpiPasaporte">
                <div class="invalid-feedback">
                  Ya esta registrado la cédula.
                </div>
              </div>
            </div>
            <button id="btn_acutalizar" class="btn btn-primary " form="actulizar_dependiente">Actualizar datos</button>
          </form>
        </div>
      </div>
    </div>
  </div>
</div>



<?php

$usuarios = $wpdb->prefix . 'users';
$uservalidar = $wpdb->get_row($wpdb->prepare("SELECT * FROM " . $usuarios . " WHERE  id = %d", $userId));
echo '<h1>' . $uservalidar->id . '</h1>';

if ($uservalidar->info_estado == 0) {
?>

  <div class="modal fade" id="exampleModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="exampleModalLabel">Informacion de Sucursal </h5>
          <button type="button" class="close" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">&times;</span>
          </button>
        </div>
        <div class="modal-body">
          <div class="form-group">
            <label for="recipient-name" class="col-form-label">Seleccione el departamento de la sucursal:</label>
            <select id="departamento" class="form-control" style="font-size: 14px;" name="departamento">
              <option selected>Departamento</option>
              <?php
              //Seleccionar departamentos por el primer pais
              $departamentos = $wpdb->get_results("SELECT * FROM " . $wpdb->prefix . "atulado_departamentos WHERE id_pais=" . $idPais . " ORDER BY nombre ASC");
              foreach ($departamentos as $departamento) {
              ?>
                <option value="<?php echo $departamento->id; ?>"><?php echo $departamento->nombre; ?></option>
              <?php
              }
              ?>
            </select>
          </div>
          <div style="visibility: hidden;" class="form-group">
            <label for="recipient-name" class="col-form-label">Seleccione el municipio de la sucursal:</label>
            <select id="municipio" class="form-control" style="font-size: 14px;">
              <option selected>Municipio</option>

            </select>
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-dismiss="modal">Cerrar</button>
          <button id="guardar_municipio" type="button" class="btn btn-primary">Guardar</button>
        </div>
      </div>
    </div>
  </div>

<?php
} else {
}
?>


<script>
  var municipios =
    <?php
    $municipios = $wpdb->get_results("SELECT * FROM " . $wpdb->prefix . "atulado_municipio ORDER BY nombre ASC");
    echo json_encode($municipios);
    ?>;

  function buscarMunicipio(idDepartamento) {
    const seleccion = [];
    let obj = municipios.find((o, i) => {
      if (o.id_departamento == idDepartamento) {
        seleccion[o.id] = o;
      }
    });
    return seleccion;
  }

  jQuery(document).ready(function($) {


    $('input[name="recetaMedica"]').on('change', function() {
      var tieneReceta = $('input[name="recetaMedica"]:checked').val();

      if (tieneReceta == '1') {
        // Mostrar el formulario de doctor y establecer campos como requeridos, pattern y minlength
        $('#asignarDoctorForm').show();
        $('#medico').prop('required', true).attr({
          'pattern': '^[A-Za-zÁÉÍÓÚáéíóúÑñ]+(\\s[A-Za-zÁÉÍÓÚáéíóúÑñ]+)*$',
          'minlength': '6' // Mínimo de 6 caracteres
        });
        $('#colegiado').prop('required', true).attr({
          'pattern': '[0-9]+', // Solo números
          'minlength': '4' // Mínimo de 4 caracteres
        });
      } else {
        // Ocultar el formulario de doctor y eliminar la validación requerida, pattern y minlength
        $('#asignarDoctorForm').hide();
        $('#medico').prop('required', false).removeAttr('pattern minlength');
        $('#colegiado').prop('required', false).removeAttr('pattern minlength');
      }
    });



    $('#departamento').on('change', function() {
      var id_departamento = $(this).val();
      var municipios = buscarMunicipio(id_departamento);
      //$('#municipio').empty();
      //$('#municipio').append('<option>Seleccione el municipio de su sucursal</option>');
      //$.each(municipios,function(key, value){
      //  if(value){
      //      $('#municipio').append('<option value="'+value.id+'">'+value.nombre+'</option>');
      //  }
      //  
      //})
    })

    $('#exampleModal').modal();

    $('.verificar_receta').hide();
    $('.receta').on('change', function() {
      var estado = $(this).val();
      if (estado == 1) {
        $('.verificar_receta').show();
      } else {
        $('.verificar_receta').hide();
      }
    })

    $('#guardar_municipio').on('click', function() {
      var id_departamento = parseInt($('#departamento option:selected').val());
      //var id_municipio=parseInt($('#municipio option:selected').val());
      console.log(id_departamento);
      //console.log(id_municipio);
      if (id_departamento > 0 /*&& id_municipio>0*/ ) {
        var form = {
          action: 'a_panel_farmaceutico',
          procedimiento: 'guardar_departamento', //guardar departamento
          nonce: $('#_wpnonce').val(),
          id_departamento: id_departamento,
          //id_municipio: 	id_municipio,
          info_estado: 1,
          id_user: <?php echo $userId ?>
        }
        //$.post(atulado_obj.ajax_url,form).always(function(data)
        $.post('<?php echo admin_url('admin-ajax.php') ?>', form).always(function(data) {
          console.log(data);
          if (data > 0) {
            alert('Error al guardar.');
          } else {
            alert('Gracias, información guardada.');
            $('#exampleModal').modal('hide');
          }
        });
      } else {
        alert('Falta seleccionar municipio o departamento');
        return false;
      }

    })
  })
</script>