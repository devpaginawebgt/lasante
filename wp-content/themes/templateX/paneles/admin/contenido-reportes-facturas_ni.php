<?php 

global $wpdb;



$tablasCanje=$wpdb->prefix.'atulado_canje';

$tablasUsuarios=$wpdb->prefix.'users';

$tablasProductos=$wpdb->prefix.'atulado_productos';

$tablasPaciente=$wpdb->prefix.'atulado_pacientes';

$tablasMeta=$wpdb->prefix.'usermeta';

$Year = current_time("Y");

$month = current_time("m");

?>

<link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.10.19/css/jquery.dataTables.min.css"/>

<link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/buttons/1.5.6/css/buttons.dataTables.min.css"/>

<div id="contenido_dashboard">

    <h1>Facturas registradas <?php echo $Year;?></h1>

    <div class="col-md-12">  

<table id="example" class="display" style="width:100%">

        <thead>

            <tr>

                <td>ID</td>

                <td>Paciente</td>

                <td>Cédula</td>

                <td>Farmacia</td>

                <td>No. Factura</td>

                <td>Fecha Factura</td>

                <td>Cantidad</td>

                <td>Producto</td>

                <td>Status</td>

            </tr>

        </thead>

        <tbody>

        <?php              



             $productos = $wpdb->get_results(

    "SELECT 

        c.id,

        p.nombre AS paciente_nombre,

        p.apellido AS paciente_apellido,

        p.numero_documento,

        u.display_name AS farmacia,

        c.no_factura,

        c.serie_factura,

        c.fecha,

        c.cantidad,

        pr.nombre AS nombre_producto,

        c.activo,

        c.id_paciente

    FROM {$tablasCanje} AS c

    LEFT JOIN {$tablasUsuarios} AS u ON c.id_dependiente = u.ID

    LEFT JOIN {$tablasMeta} AS um ON u.ID = um.user_id AND um.meta_key = 'id_pais' AND um.meta_value = 4

    INNER JOIN {$tablasProductos} AS pr ON c.id_producto = pr.id

    INNER JOIN {$tablasPaciente} AS p ON c.id_paciente = p.id

    WHERE YEAR(c.fecha) = {$Year} AND MONTH(c.fecha) = {$month}

    AND (u.ID IS NULL OR u.ID != 2)

    ORDER BY u.ID ASC"

);

            foreach ($productos as $producto) {

        ?>

            <tr>

                <td><?php echo $producto->id; ?></td>

                <td><?php echo $producto->paciente_nombre . ' ' . $producto->paciente_apellido . ' (' . $producto->id_paciente . ')'; ?></td>

                <td><?php echo $producto->numero_documento; ?></td>

                <td><?php echo $producto->farmacia; ?></td>

                <td><?php echo $producto->serie_factura . $producto->no_factura; ?></td>

                <?php 

                    $fecha = new DateTime($producto->fecha);        

                    $newDate = $fecha->format("d-m-Y");  

                ?>

                <td><?php echo $newDate; ?></td>

                <td><?php echo $producto->cantidad; ?></td>

                <td><?php echo $producto->nombre_producto; ?></td>

                <td><?php echo $producto->activo; ?> <span></span></td>

            </tr>

            <?php 

                }

            ?> 

        </tbody>

        <tfoot>

            <tr>

                <td>ID</td>

                <td>Paciente</td>

                <td>DPI</td>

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