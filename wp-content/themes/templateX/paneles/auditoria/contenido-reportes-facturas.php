<?php 
global $wpdb;

$tablaProductos=$wpdb->prefix.'atulado_productos';
$productos=$wpdb->get_results("SELECT * FROM ".$tablaProductos." ORDER BY nombre ASC");
?>
<link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.10.19/css/jquery.dataTables.min.css"/>
<link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/buttons/1.5.6/css/buttons.dataTables.min.css"/>
<div id="contenido_dashboard">
    <h1>Compras registradas.</h1>
    <div class="col-md-12">  
    <table id="example" class="display" style="width:100%">
        <thead>
            <tr>
                <td>DPI</td>
                <td>Usuario</td>
                <td>Farmacia</td>
                <td>No. Factura</td>
                
                <td>Cantidad</td>
                <td>Producto</td>
                <td>Status</td>
                <td>Fecha Factura</td>s
            </tr>
        </thead>
        <tbody>
        <?php 
             global $wpdb;
             $tablasCanje=$wpdb->prefix.'atulado_canje';
             $tablasUsuarios=$wpdb->prefix.'users';
             $tablasProductos=$wpdb->prefix.'atulado_productos';
             $tablasPaciente=$wpdb->prefix.'atulado_pacientes';
             $productos=$wpdb->get_results("
              SELECT 
              $tablasCanje.id,$tablasUsuarios.display_name,$tablasCanje.no_factura,$tablasCanje.serie_factura,$tablasCanje.cantidad,
              $tablasCanje.fecha,$tablasCanje.cantidades_utilizadas,$tablasPaciente.nombre AS nombrePaciente,$tablasPaciente.apellido AS apellidoPaciente,
              $tablasProductos.nombre AS nombreProducto, $tablasPaciente.numero_documento AS dpi
              FROM 
              $tablasUsuarios,$tablasProductos,$tablasPaciente,$tablasCanje 
              where 
              $tablasCanje.id_dependiente=$tablasUsuarios.id and $tablasCanje.id_producto=$tablasProductos.id and $tablasCanje.id_paciente=$tablasPaciente.id
              ORDER BY $tablasUsuarios.id ASC");
            foreach ($productos as $producto) {
        ?>
            <tr>
                <td><?php echo $producto->dpi; ?></td>
                <td><?php echo $producto->nombrePaciente.' '.$producto->apellidoPaciente; ?></td>
                <td><?php echo $producto->display_name; ?></td>
                <td><?php echo $producto->serie_factura.$producto->no_factura; ?></td>
                
                <td><?php echo $producto->cantidad; ?></td>
                <td><?php echo $producto->nombreProducto; ?></td>
                <td><?php echo $producto->cantidades_utilizadas; ?></td>
                <?php 
                    $fecha = $producto->fecha;
                    $fecha = new DateTime($fecha);        
                    $newDate = $fecha->format("d-m-Y");  
                ?>
                <td><?php echo $newDate; ?></td>
            </tr>
            <?php 
                }
            ?> 
        </tbody>
        <tfoot>
            <tr>
                <td>id</td>
                <td>Usuario</td>
                <td>Farmacia</td>
                <td>No. Factura</td>
                <td>Fecha Factura</td>
                <td>Cantidad</td>
                <td>Producto</td>
                <td>Status</td>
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
            dom: 'Bfrtip',
            buttons: [
                'excel', 'pdf', 'print'
            ]
        });
    } );
    </script>