<?php 
global $wpdb;

$tablaProductos=$wpdb->prefix.'atulado_productos';
$productos=$wpdb->get_results("SELECT * FROM ".$tablaProductos." ORDER BY nombre ASC");

$usuaroDependiente=get_current_user_id();


?>
<link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.10.19/css/jquery.dataTables.min.css"/>
<link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/buttons/1.5.6/css/buttons.dataTables.min.css"/>
<div id="contenido_dashboard">
    <h1>Autorizaciones realizadas:</h1>
    <div class="col-md-12">  
<table id="example" class="display" style="width:100%">
    <?php wp_nonce_field(get_permalink()); ?>
        <thead>
            <tr>
                <td>Autorización</td>
                <td>Paciente</td>
                <td>Sucursal</td>
                <td>Factura</td>
                <td>Fecha Autorización</td>
                <td>Cantidad</td>
                <td>Producto</td>
                <td>Acción</td>
            </tr>
        </thead>
        <tbody>
        <?php 
             global $wpdb;
             $tablasCanjeAdmin=$wpdb->prefix.'atulado_canjes_admin';
             $tablasPacientes=$wpdb->prefix.'atulado_pacientes';
             $tablasUsuarios=$wpdb->prefix.'users';
             $tablasProductos=$wpdb->prefix.'atulado_productos';
             $productos=$wpdb->get_results("
              SELECT 
              $tablasCanjeAdmin.id AS autorizacion,display_name,no_facturas,$tablasCanjeAdmin.fecha AS fechaAutorizacion,$tablasCanjeAdmin.cantidad_canjes,$tablasProductos.nombre AS nombreProducto,$tablasPacientes.nombre AS nombrepaciente,$tablasPacientes.apellido AS apellidopaciente 
              FROM 
              $tablasCanjeAdmin,$tablasUsuarios,$tablasProductos,$tablasPacientes 
              WHERE 
              $tablasCanjeAdmin.id_farmacia=$usuaroDependiente and $tablasCanjeAdmin.id_farmacia=$tablasUsuarios.id and $tablasCanjeAdmin.id_producto=$tablasProductos.id and $tablasCanjeAdmin.id_paciente=$tablasPacientes.id AND $tablasCanjeAdmin.fecha >= DATE_SUB(CURDATE(), INTERVAL 6 MONTH) 
              ORDER BY autorizacion DESC");

            foreach ($productos as $producto) {
                $classOtroColor='';
        ?>
            <tr id="A<?php echo $producto->autorizacion; ?>" class="<?php echo $classOtroColor;?>">
                <td class="autorizacion"><?php echo $producto->autorizacion; ?></td>
                <td class="paciente"><?php echo $producto->nombrepaciente.' '.$producto->apellidopaciente; ?></td>
                <td class="farmacia"><?php echo $producto->display_name; ?></td>
                <td class="facturas">
                <?php 
                    $facturas=json_decode($producto->no_facturas);
                    $i=1;
                    foreach ($facturas as $factura) {
                        if($i==1){
                            echo $factura;
                        }else{
                            echo ' / '.$factura;
                        }
                        $i++;
                    }
                    
                ?>
                </td>
                <?php 
                    $fechaI = $producto->fechaAutorizacion;
                    $fechaI = new DateTime($fechaI);       
                    $newDate = $fechaI->format("d-m-Y"); 
                ?>
                <td class="fecha"><?php echo $newDate ?></td>
                <td class="cantidad"><?php echo $producto->cantidad_canjes; ?></td>
                <td class="producto"><?php echo $producto->nombreProducto; ?></td>
                <td><i onclick="javascript:imprSelec('A<?php echo $producto->autorizacion; ?>')" class="imprimirAutorizaciones fas fa-print" alt="Imprimir" title="Imprimir"></i></td>
            </tr>
            <?php 
                }
            ?> 
        </tbody>
        <tfoot>
            <tr>
                <td>Autorización</td>
                <td>Paciente</td>
                <td>Sucursal</td>
                <td>Factura</td>
                <td>Fecha Autorización</td>
                <td>Cantidad</td>
                <td>Producto</td>
                <td>Acción</td>
            </tr>
        </tfoot>
    </table>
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
        $('#example').DataTable({
            "order":[[ 0, "desc" ]],
            dom: 'Bfrtip',
            buttons: [
                'excel', 'pdf', 'print'
            ],
            
        });
    } );
    </script>
<script language="Javascript">
  function imprSelec(nombre) {
    $( document ).ready(function() {
        var idProducto=$('#'+nombre).find('.autorizacion').text();
        var paciente=$('#'+nombre).find('.paciente').text();
        var sucursal=$('#'+nombre).find('.farmacia').text();
        var fecha=$('#'+nombre).find('.fecha').text();
        var cantidad=$('#'+nombre).find('.cantidad').text();
        var producto=$('#'+nombre).find('.producto').text();

        var htmlImpresion='FECHA GENERADA: '+fecha+'<br>';
        htmlImpresion+='AUTORIZACIÓN: '+idProducto+'<br>';
        htmlImpresion+='PACIENTE: '+paciente+'<br>';
        htmlImpresion+='SUCURSAL: '+sucursal+'<br>';
        htmlImpresion+='CANTIDAD: '+cantidad+'<br>';
        htmlImpresion+='PRODUCTO: '+producto;


        var ventimp = window.open(' ', 'popimpr');
        ventimp.document.write( htmlImpresion );
        ventimp.document.close();
        ventimp.print( );
        ventimp.close();
    });   
  }
</script>