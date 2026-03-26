<?php 
  
  global $wpdb;
  $tabla_productos=$wpdb->prefix.'atulado_productos';
  
  //var_dump($_SESSION['codigo']);
  if($_SESSION['productos_ingresados'] || $_SESSION['mensaje_error']){
    $productos_registrados=$_SESSION['productos_ingresados'];
    $mensaje_error=$_SESSION['mensaje_error'];

    if($mensaje_error){
?>
      <h1>Registro de compra <strong>Incorrecta</strong></h1>
      <p><?php echo $mensaje_error;?></p>
<?php
    }else{
?>
  <div id="contenido_dashboard">
      <h1>Registro de compra correcta</h1>
      <p class="font-weight-bold">Se registraron correctamente los productos</p>
      <ul id='listaProductos' class="listaProductos">
        <?php
        foreach ($productos_registrados as $producto) {

          $id_factura = $producto['autorizacion'];
          $registro_exitoso= $producto['code'] == 200;
          $status = $producto['status'];

          $buscarProducto = $wpdb->get_row($wpdb->prepare(
            "
          SELECT p.nombre, c.id_paciente, c.id_producto
          FROM {$wpdb->prefix}atulado_canje AS c
          INNER JOIN {$wpdb->prefix}atulado_productos AS p ON c.id_producto = p.id
          WHERE c.id = %d
          ",
            $id_factura
          ));

          $icono = $registro_exitoso
            ? '<i class="fas fa-check-circle"></i>'
            : '<i class="fas fa-exclamation-triangle"></i>';

          if ($buscarProducto) {

            echo "<li class='font-weight-bold'> {$icono} No. Transacción: {$id_factura} ({$buscarProducto->nombre})</li>";

            $id_paciente = $buscarProducto->id_paciente;
            $id_producto = $buscarProducto->id_producto;

            if (function_exists('verificar_tiene_canje_paciente')) {
              $verificacion_canje = verificar_tiene_canje_paciente($id_paciente, $id_producto);

              if ($verificacion_canje['canjes_disponibles'] > 0) {
                echo "<div class='alert alert-success' role='alert'>{$verificacion_canje['mensaje']}</div>";
              } else {
                echo "<div class='alert alert-danger' role='alert'>{$verificacion_canje['mensaje']}</div>";
              }
            }
          }else{
            echo "<li class='font-weight-bold'>{$icono} {$status}</li>";
          }
        }
        ?>
      </ul>
    <?php 
      }//Final Else
    ?>
    <a href="<?php echo get_permalink(86) ?>" class="btn btn-primary">Registrar otra compra</a> 
    <button onclick="javascript:imprSelec('listaProductos')" type="button" class="btn btn-warning"><i class="fas fa-print"></i> Imprimir</button>
  </div>
<?php
  }elseif ($_SESSION['mensaje_error_canje'] || $_SESSION['autorizacion']) { 
    if($_SESSION['mensaje_error_canje']){
?>
    <div id="contenido_dashboard">
      <h1><strong>Autorización denegada</strong></h1>
      <p>No se puede realizar el canje del vale debido a: </p>
      <div class="alert alert-danger" role="alert">
        <p class="mensajeErrorAutorizacion"><?php echo $_SESSION['mensaje_error_canje']; ?></p>
      </div>
      <a href="<?php echo get_permalink(86) ?>" class="btn btn-primary">Registrar otra compra</a> 
    </div>
<?php
    }elseif($_SESSION['autorizacion']){
      global $wpdb;
      $idCanje=absint($_SESSION['autorizacion']);
      $producto=$wpdb->get_row($wpdb->prepare("
            SELECT * FROM ".$wpdb->prefix."atulado_canjes_admin 
            where id=%d",
            $idCanje
          ));
      $idProducto=$producto->id_producto;
      $cantidad=$producto->cantidad_canjes;
      $producto=prodcutoInfo($idProducto);
  ?>
    <div id="contenido_dashboard">
      <h1>Autorización de canje</h1>
        <div id="canjeHtml" class="row">
              <div class="col-md-6 imagenProducto">
                <img class="img-fluid" src="<?php echo get_template_directory_uri().'/'.$producto->imagen; ?>" alt="">
              </div>
              <div id="infoProductoEs" class="col-md-6">
                <div id="informacionImpresion">
                <p class="canjeId">AUTORIZACIÓN No.: <span class="idCanje"><?php echo $idCanje; ?></span> </p>
                <h2 class="tituloProducto"><?php echo $producto->nombre; ?></h2>
                <p class="infoProducto2">Recibe <span class="colorRojo"><?php echo $cantidad; ?> caja de <?php echo $producto->nombre; ?></span>(<span class="descripcionProducto"><?php echo $producto->descripcion; ?></span>). Un <span class="colorRojo">máximo <span class="maximoProducto"><?php echo $producto->maximo_canjes; ?></span> canjes anuales.</span></p>
                </div>
                <img class="img-fluid logoCanje" src="<?php bloginfo('template_directory');?>/images/atulado.png" alt="">
                <br>
                <br>
                <button onclick="javascript:imprSelec('informacionImpresion')" type="button" class="btn btn-warning"><i class="fas fa-print"></i> Imprimir</button>
              </div>
          </div>

    </div>
  <?php
    }
  ?>

<?php
  }else{
    echo 'Error, no se guardo ningun registro o verifique en el menú izquierdo sección compras registradas';
  }
  session_destroy();
?>
<script language="Javascript">
  function imprSelec(nombre) {
    var ficha = document.getElementById(nombre);
    var ventimp = window.open(' ', 'popimpr');
    ventimp.document.write( ficha.innerHTML );
    ventimp.document.close();
    ventimp.print( );
    ventimp.close();
  }
</script>