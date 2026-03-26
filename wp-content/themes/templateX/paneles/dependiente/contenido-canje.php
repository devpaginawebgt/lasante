<?php
global $wpdb;
$user = new WP_User(get_current_user_id());
$userId = $user->ID;
$idPais = get_user_meta($userId, 'id_pais', true);
$id_farmacia = get_user_meta($userId, 'id_farmacia', true);

if ($idPais == 1) {
  $tipoDocumento = "DPI";
  $whereProductos = "guatemala=1";
} elseif ($idPais == 2) {
  $tipoDocumento = "CÉDULA";
  $whereProductos = "honduras=2";
} elseif ($idPais == 3) {
  $tipoDocumento = "CÉDULA";
  $whereProductos = "panama=3";
} elseif ($idPais == 4) {
  $tipoDocumento = "CÉDULA";
  $whereProductos = "nicaragua=4";
} elseif ($idPais == 5) {
  $tipoDocumento = "CÉDULA (ID 9 dígitos)";
  $whereProductos = "costarica=5";
} else {
  $tipoDocumento = "DPI";
  $whereProductos = "guatemala=1";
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
?>

<h1 class="primero">Realizar canje de producto</h1>
<p>Ingresa <?php echo $tipoDocumento; ?> o Pasaporte del afiliado.</p>
<!-- Alerta -->
<div id="alertaFormulario" class="alert alert-warning" role="alert">
</div>
<!-- fin alerta -->
<form id="formularioVerificarCanje" method="POST" action="<?php echo esc_url(admin_url('admin-post.php')) ?>" autocomplete="off">
  <?php wp_nonce_field(get_permalink()); ?>
  <input type="hidden" name="action" value="a_realizar_canje">
  <input type="hidden" name="post" value="a_realizar_canje">

  <div class="form-row">
    <div class="form-group col-xs-1">
      <label for="codigoFarmacia">Código de farmacia</label>
      <input type="number" class="form-control" id="codigoFarmacia" name="idDependiente" value="<?php echo $userId; ?>" readonly>
    </div>
    <div class="form-group col">
      <label for="dpi"><?php echo $tipoDocumento; ?> o Pasaporte</label>
      <input type="text" class="form-control" minlength="4" id="dpi" name="dpi" placeholder="Ingrese <?php echo $tipoDocumento; ?> o Pasaporte" required>
      <div class="invalid-feedback">
        'Error en el <?php echo $tipoDocumento; ?> o Passaporte..'
      </div>
    </div>
    <div class="form-group col">
      <label for="nombreAfiliado">Nombre del afiliado</label>
      <input type="text" class="form-control" id="nombreAfiliado" placeholder="Nombre del afiliado" readonly>
    </div>

    <input type="hidden" class="form-control" name="datepicker" id="datepicker">
  </div>

  <h1>Verificacion del canje</h1>
  <div class="form-row">
    <div class="form-group col-xs-1">
      <label for="codigoFarmacia">Cantidad</label>
      <select id="inputProducto" class="form-control custom-select custom-select-lg" name="cantidad" required>
        <?php
        //Seleccionar departamentos por el primer pais
        for ($i = 1; $i < 9; $i++) {
        ?>
          <option value="<?php echo $i; ?>"><?php echo $i; ?></option>
        <?php
        }
        ?>
      </select>
    </div>
    <div class="form-group col">
      <label for="dpi">Producto</label>
      <select id="inputProductoInfo" class="form-control custom-select custom-select-lg" name="idProducto" required>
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
      <button id="verificarProducto" class="btn btn-primary form-control" style="width: 100px;">Verificar</button>
    </div>
    <div id="infoCanjes" class="alert alert-secondary col-md-12" role="alert">
      A simple secondary alert—check it out!
    </div>
  </div>
  <div class="alert alert-warning" role="alert">
    Debes ingresar tu <?php echo $tipoDocumento; ?> para utilizar la plataforma. <strong id='nombreAfiliado2'></strong>
    <input type="hidden" id="nombreDependiente" name="nombreDependiente"></input>
    <input id="dpi_dependiente" type="text" minlength="4" class="form-control" name="dpi_dependiente" placeholder="Ingresa <?php echo $tipoDocumento; ?> (Debes estar inscrito para utilizar la plataforma)" required>
    <p class="alertaR"></p>
  </div>
  <button type="submit" class="btn btn-primary enviarFormulario">
    <span class="spinner-border spinner-border-sm ocultarCargando" role="status" aria-hidden="true"></span> Realizar Canje
  </button>
</form>