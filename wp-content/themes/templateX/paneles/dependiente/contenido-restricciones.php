<?php 
global $wpdb;

$tablaProductos=$wpdb->prefix.'atulado_productos';
$productos=$wpdb->get_results("SELECT * FROM ".$tablaProductos." ORDER BY nombre ASC");

$usuaroDependiente=get_current_user_id();

?>
<link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.10.19/css/jquery.dataTables.min.css"/>
<link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/buttons/1.5.6/css/buttons.dataTables.min.css"/>
<div id="contenido_dashboard">
    <h1>Compras registradas</h1>
    <div class="col-md-12">  
<table id="example" class="display" style="width:100%">
    <?php wp_nonce_field(get_permalink()); ?>
        <thead>
            <tr>

                <td>No. Transacción</td>
                <td>Farmacia</td>
                <td>Serie</td>
                <td>No. Factura</td>
                <td>Fecha Factura</td>
                <td>Cantidad</td>
                <td>Producto</td>
                <td>Acciones</td>
            </tr>
        </thead>
        <tbody>
        <?php 
             global $wpdb;
             $tablasCanje=$wpdb->prefix.'atulado_canje';
             $tablasUsuarios=$wpdb->prefix.'users';
             $tablasProductos=$wpdb->prefix.'atulado_productos';
             $productos=$wpdb->get_results("
              SELECT * FROM $tablasUsuarios,$tablasProductos,$tablasCanje 
              where $tablasCanje.id_dependiente=$usuaroDependiente and $tablasCanje.id_dependiente=$tablasUsuarios.id and $tablasCanje.id_producto=$tablasProductos.id AND $tablasCanje.fecha >= DATE_SUB(CURDATE(), INTERVAL 6 MONTH) ORDER BY $tablasCanje.id ASC");
             $i=1;
            foreach ($productos as $producto) {
                $classOtroColor='';
                if($producto->id_usuario_anulacion){
                    $classOtroColor='table-warning';
                }
        ?>
            <tr id="A<?php echo $producto->id; ?>" class="<?php echo $classOtroColor;?>">

                <td class="idTransaccion"><?php echo $producto->id; ?></td>
                <td class="farmacia"><?php echo $producto->display_name; ?></td>
                <td class="serie"><?php echo $producto->serie_factura; ?></td>
                <td class="factura"><?php echo $producto->no_factura; ?></td>
                <?php 
                    $fechaI = $producto->fecha;
                    $fechaI = new DateTime($fechaI);       
                    $newDate = $fechaI->format("d-m-Y"); 
                ?>
                <td class="fecha"><?php echo $newDate ?></td>
                <td class="cantidad"><?php echo $producto->cantidad; ?></td>
                <td class="producto"><?php echo $producto->nombre; ?></td>
                 <?php
                    if($producto->id_usuario_anulacion){
                ?>
                <td>Anulada(<?php echo $producto->anulacion; ?>)</td>
            <?php
                    }else{
                ?>
                <td><i data-toggle="tooltip" data-placement="top" title="Anular factura" class="fas fa-user-slash anularFactura" id-anular="<?php echo $producto->id; ?>"></i> <i onclick="javascript:imprSelec('A<?php echo $producto->id; ?>')" class="imprimirAutorizaciones fas fa-print" alt="Imprimir" title="Imprimir"></i></td>
                <?php
                    }
                ?>
            </tr>
            <?php 
                $i++;
                }
            ?> 
        </tbody>
        <tfoot>
            <tr>

                <td>ID</td>
                <td>Farmacia</td>
                <td>Serie</td>
                <td>No. Factura</td>
                <td>Fecha Factura</td>
                <td>Cantidad</td>
                <td>Producto</td>
                <td>Acciones</td>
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
        function imprSelec(nombre) {
            console.log('nombre',nombre);
            $( document ).ready(function() {
                var id=$('#'+nombre).find('.idTransaccion').text();
                var sucursal=$('#'+nombre).find('.farmacia').text();
                var serie=$('#'+nombre).find('.serie').text();
                var factura=$('#'+nombre).find('.factura').text();
                var fecha=$('#'+nombre).find('.fecha').text();
                var cantidad=$('#'+nombre).find('.cantidad').text();
                var producto=$('#'+nombre).find('.producto').text();

                var htmlImpresion='FECHA GENERADA: '+fecha+'<br>';
                htmlImpresion+='TRANSACCIÓN: '+id+'<br>';
                htmlImpresion+='SUCURSAL: '+sucursal+'<br>';
                htmlImpresion+='FACTURA: '+serie+' '+factura+'<br>';
                htmlImpresion+='CANTIDAD: '+cantidad+'<br>';
                htmlImpresion+='PRODUCTO: '+producto;


                var ventimp = window.open(' ', 'popimpr');
                ventimp.document.write( htmlImpresion );
                ventimp.document.close();
                ventimp.print( );
                ventimp.close();
            });   
        }
    $(document).ready(function() {
        $('#example').DataTable({
            dom: 'Bfrtip',
            buttons: [
                'excel', 'pdf', 'print'
            ]
        });
        $('.anularFactura').tooltip({ boundary: 'window' });
    } );
    </script>