<?php
//Cargar los paises
global $wpdb;

$tablaProductos = $wpdb->prefix . 'atulado_productos';
$id_pais = 5;
$pais_producto = "costarica";
$nombre_pais  = "Costa Rica";

// Preparar la consulta
$sql = $wpdb->prepare("
    SELECT id,nombre, condicion, maximo_canjes 
    FROM $tablaProductos 
    WHERE $pais_producto = %d
    ORDER BY nombre ASC
", $id_pais);

// Ejecutar la consulta y obtener los resultados
$productos = $wpdb->get_results($sql);

?>

<link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.10.19/css/jquery.dataTables.min.css" />
<link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/buttons/1.5.6/css/buttons.dataTables.min.css" />
<div id="contenido_dashboard">
    <h1>PRODUCTOS Activos <?php echo $nombre_pais ?></h1>
    <div id="infoFarmacias" class="row">
        <div class="col-md-12">
            <table id="contenedorFarmacias" class="table table-striped">
                <thead>
                    <tr>
                        <th scope="col">#</th>
                        <th scope="col">Nombre</th>
                        <th scope="col">Tipo Promoción</th>
                        <th scope="col">Máximo de Canjes Anuales</th>
                    </tr>
                </thead>
                <tbody id="contenedorInfoFarmacias">


                    <?php
                    if ($productos) {
                        $i = 1;

                        foreach ($productos as $producto) {
                    ?>
                            <tr>
                                <th scope="row"><?php echo $i++ ?></th>
                                <td><?php echo strtoupper($producto->nombre); ?></td>
                                <td><?php echo $producto->condicion . "+1"; ?></td>
                                <td><?php echo $producto->maximo_canjes; ?></td>
                            </tr>
                    <?php
                        }
                    }
                    ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
<script src="https://cdn.datatables.net/1.10.19/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/buttons/1.5.6/js/dataTables.buttons.min.js"></script>
<script src="https://cdn.datatables.net/buttons/1.5.6/js/buttons.flash.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.1.3/jszip.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/pdfmake.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/vfs_fonts.js"></script>
<script src="https://cdn.datatables.net/buttons/1.5.6/js/buttons.html5.min.js"></script>
<script src="https://cdn.datatables.net/buttons/1.5.6/js/buttons.print.min.js"></script>

<script>
    jQuery(document).ready(function($) {
        $('#contenedorFarmacias').DataTable({
            dom: 'Bfrtip',
            buttons: [
                'excel', 'pdf', 'print'
            ]
        });
    });
</script>