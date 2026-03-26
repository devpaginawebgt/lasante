<?php
//Obtener a que farmacia pertenece
$idUsuario = get_current_user_id();
$id_farmacia = get_user_meta($idUsuario, 'id_farmacia', true);
// Buscar dependientes de la cadena de farmacias 1=>Cruz Verde 2=Batres 6=Fayco 7=Herdez 8=FarmaciaTodo 9=La moderna
//add_user_meta( $idUsuario, 'id_farmacia', 409);
//add_user_meta( $idUsuario, 'id_pais', 4);
$args = array(
  'role' => 'Dependiente',
  'order' => 'ASC',
  'orderby' => 'ID',
  'meta_query' => array(
    'relation' => 'OR',
    array(
      'key'     => 'id_farmacia',
      'value'   => $id_farmacia,
      'compare' => '='
    )
  )
);

// Create the WP_User_Query object
$busquedaDependientes = new WP_User_Query($args);

// Get the results
$dependientes = $busquedaDependientes->get_results();

$cred = isset($_GET['cred']) ? absint($_GET['cred']) : 0;

$botones_credenciales = $cred === 1;

?>
<div id="contenido_dashboard">
  <?php if ($id_farmacia == 1) { ?>
    <h1>Bienvenida Heidy</h1>
  <?php } else { ?>
    <h1>Bienvenid@ Admin</h1>
  <?php } ?>
  <?php
  global $wpdb;
  $tablasCanje = $wpdb->prefix . 'atulado_canjes_admin';
  $tablasUsuariosMeta = $wpdb->prefix . 'usermeta';


  $tablasCanje = $wpdb->prefix . 'atulado_canje';
  $tablasUsuariosMeta = $wpdb->prefix . 'usermeta';


  $cantidadDependientes = $busquedaDependientes->get_total();
  ?>
  <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.10.19/css/jquery.dataTables.min.css" />
  <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/buttons/1.5.6/css/buttons.dataTables.min.css" />

  <div class="infoPanelesAdmin">
    <div class="panelInfo">
      <p class="tituloAdmin">Sucursales</p>
      <p class="infoNumeroAdmin"><?php echo $cantidadDependientes; ?></p>
    </div>
  </div>


</div>
<div id="dependientes">
  <?php wp_nonce_field(get_permalink()); ?>
  <h1>Dependientes registrados</h1>

  <?php if ($botones_credenciales === true) : ?>

    <button
        type="button"
        class="btn btn-primary agragarUsuario"
        data-toggle="modal"
        data-target="#exampleModal"
    >
      Agregar usuario
    </button>

  <?php endif; ?>

  <table id="contenedorDependiente" class="table table-striped">
    <thead>
      <tr>
        <th scope="col">#</th>
        <th scope="col">Nombre</th>
        <th scope="col">Correo</th>
        <th scope="col">Usuario</th>
        <th scope="col">Acción</th>
      </tr>
    </thead>
    <tbody>

      <?php
      $i = 1;
      foreach ($dependientes as $dependiente) {
      ?>
        <tr>
          <th scope="row"><?php echo $i; ?></th>
          <td id="dN<?php echo $dependiente->ID; ?>"><?php echo $dependiente->display_name; ?></td>
          <td><?php echo $dependiente->user_email; ?></td>
          <td><?php echo $dependiente->user_login ?></td>
          <td>

            <?php if ($botones_credenciales === true) : ?>

              <i id-user="<?php echo $dependiente->ID; ?>" class="fas fa-pencil-alt editarDependiente" data-toggle="modal" data-target="#exampleModal"></i>
              <!--<i id-user="<?php echo $dependiente->ID; ?>" class="fas fa-trash-alt eliminarDependiente"></i>-->
              <i id-user="<?php echo $dependiente->ID; ?>" class="fas fa-envelope enviarPassword" data-toggle="modal" data-target="#exampleModal2"></i>

            <?php else: ?>
                
              Sin acciones

            <?php endif; ?>

          </td>
        </tr>
      <?php
        $i++;
      }
      ?>
    </tbody>
  </table>
</div>
<div class="modal fade" id="exampleModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="exampleModalLabel">Editar usuario</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body">
        <div class="cargandoFurmulario">
          <div class="spinner-grow text-primary" role="status">
            <span class="sr-only">Loading...</span>
          </div>
          <div class="spinner-grow text-primary" role="status">
            <span class="sr-only">Loading...</span>
          </div>
          <div class="spinner-grow text-primary" role="status">
            <span class="sr-only">Loading...</span>
          </div>
        </div>
        <form class="formularioEditarDependiente">
          <div class="form-group">
            <label for="recipient-name" class="col-form-label">Nombre:</label>
            <input type="text" class="form-control" id="nombre">
          </div>
          <div class="form-group">
            <label for="recipient-name" class="col-form-label">Usuario: (Incluir _CV_)</label>
            <input type="text" class="form-control" id="usuario">
          </div>
          <div class="form-group">
            <label for="recipient-name" class="col-form-label">Password(Dejar en blanco para mantener la contraseña):</label>
            <input type="text" class="form-control" id="password">
          </div>
          <div class="form-group">
            <label for="recipient-name" class="col-form-label">Correo:</label>
            <input type="text" class="form-control" id="correo">
          </div>
        </form>
        <div class="mensajeGuardar">
          Datos Guardados
        </div>
      </div>
      <div class="modal-footer">
        <button id="guardarDependiente" type="button" class="btn btn-primary">Guardar cambios</button>
      </div>
    </div>
  </div>
</div>

<div class="modal fade" id="exampleModal2" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="exampleModalLabel">Editar usuario</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body">
        <div class="cargandoFurmulario2">
          <div class="spinner-grow text-primary" role="status">
            <span class="sr-only">Loading...</span>
          </div>
          <div class="spinner-grow text-primary" role="status">
            <span class="sr-only">Loading...</span>
          </div>
          <div class="spinner-grow text-primary" role="status">
            <span class="sr-only">Loading...</span>
          </div>
        </div>
        <form class="formularioEditarDependiente2">
          <div class="form-group">
            <label for="recipient-name" class="col-form-label">Usuario:</label>
            <input type="text" class="form-control" id="usuario2">
          </div>
          <div class="form-group">
            <label for="recipient-name" class="col-form-label">Password:</label>
            <input type="text" class="form-control" id="password2">
          </div>
          <div class="form-group">
            <label for="recipient-name" class="col-form-label">Correo:</label>
            <input type="text" class="form-control" id="correo2">
          </div>
        </form>
        <div class="mensajeGuardar2">
          Datos Guardados
        </div>
      </div>
      <div class="modal-footer">
        <button id="guardarDependiente2" type="button" class="btn btn-primary">Enviar credenciales</button>
      </div>
    </div>
  </div>
</div>
<script src="https://code.jquery.com/jquery-3.3.1.js"></script>
<script src="https://cdn.datatables.net/1.10.19/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/buttons/1.5.6/js/dataTables.buttons.min.js"></script>
<script src="https://cdn.datatables.net/buttons/1.5.6/js/buttons.flash.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.1.3/jszip.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/pdfmake.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/vfs_fonts.js"></script>
<script src="https://cdn.datatables.net/buttons/1.5.6/js/buttons.html5.min.js"></script>
<script src="https://cdn.datatables.net/buttons/1.5.6/js/buttons.print.min.js"></script>

<script>
  $(document).ready(function() {
    $('#contenedorDependiente').DataTable({
      dom: 'Bfrtip',
      buttons: [
        'excel', 'pdf', 'print'
      ]
    });
  });
</script>