<?php 
global $wpdb;

$tablaCanje=$wpdb->prefix.'atulado_canjes_admin';
$tablaPaciente=$wpdb->prefix.'atulado_pacientes';
$tablaProductos=$wpdb->prefix.'atulado_productos';


$productos=$wpdb->get_results("SELECT $tablaCanje.id AS idVale, $tablaPaciente.nombre AS nombrePaciente, $tablaProductos.nombre AS nombreProducto, $tablaCanje.no_facturas, $tablaCanje.cantidad_canjes,$tablaCanje.fecha 
    FROM $tablaCanje,$tablaPaciente,$tablaProductos 
        where $tablaCanje.id_paciente=$tablaPaciente.id and $tablaCanje.id_producto=$tablaProductos.id ORDER BY $tablaCanje.id DESC");

?>
<link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.10.19/css/jquery.dataTables.min.css"/>
<link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/buttons/1.5.6/css/buttons.dataTables.min.css"/>
<div id="contenido_dashboard">
    <h1>Compras registradas</h1>
    <div class="col-md-12">  
<table id="example" class="display" style="width:100%">
        <thead>
            <tr>
                <td>Numero Vale</td>
                <td>Paciente</td>
                <td>Producto</td>
                <td>Factura</td>
                <td>Cantidad Canjes</td>
                <td>Fecha</td>
            </tr>
        </thead>
        <tbody>
        <?php 
            foreach ($productos as $producto) {

        ?>
            <tr>
                <td>00<?php echo $producto->idVale; ?></td>
                <td><?php echo $producto->nombrePaciente; ?></td>
                <td><?php echo $producto->nombreProducto; ?></td>
                <td><?php echo $producto->no_facturas; ?></td>
                <td><?php echo $producto->cantidad_canjes; ?></td>
                <td><?php echo $producto->fecha; ?></td>
            </tr>
            <?php 
                
                }
            ?> 
        </tbody>
        <tfoot>
            <tr>
                <td>Numero Vale</td>
                <td>Paciente</td>
                <td>Producto</td>
                <td>Factura</td>
                <td>Cantidad</td>
                <td>Fecha</td>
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