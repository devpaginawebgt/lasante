<?php
global $wpdb;

$user = new WP_User(get_current_user_id());
$userId = $user->ID;
$idPais = get_user_meta($userId, 'id_pais', true);
if ($idPais == 1) {
    $pais = "Guatemala";
    $tipoDocumento = "DPI";
    $whereProductos = "guatemala=1";
} elseif ($idPais == 2) {
    $pais = "Honduras";
    $tipoDocumento = "CÉDULA";
    $whereProductos = "honduras=2";
} elseif ($idPais == 3) {
    $pais = "Panama";
    $tipoDocumento="CÉDULA";
    $whereProductos = "panama=3";
} elseif ($idPais == 4) {
    $pais = "Nicaragua";
    $tipoDocumento = "CÉDULA";
    $whereProductos = "nicaragua=4";
} elseif ($idPais == 5) {
    $pais = "Costa Rica";
    $tipoDocumento = "CÉDULA";
    $whereProductos = "costarica=5";
} elseif ($idPais == 6) {
    $pais = "Republica Dominicana";
    $tipoDocumento = "CÉDULA";
    $whereProductos = "dominicana=1";
}
?>


<?php

if ($_POST['dpi']) {
    $dpi = sanitize_text_field($_POST['dpi']);

?>
    <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.10.19/css/jquery.dataTables.min.css" />
    <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/buttons/1.5.6/css/buttons.dataTables.min.css" />

    <div class="col-md-12">
        <?php
        $tablasPaciente = $wpdb->prefix . 'atulado_pacientes';
        //$pacientes=$wpdb->get_results("SELECT * FROM $tablasPaciente WHERE YEAR( fecha_inscripcion ) = YEAR( CURDATE() ) ORDER BY id");
        $paciente = $wpdb->get_row("SELECT * FROM $tablasPaciente WHERE numero_documento LIKE '$dpi' ORDER BY id");
        ?>

        <h1>Paciente: <?php echo $paciente->nombre . ' ' . $paciente->apellido; ?></h1>

        <hr>
    </div>

    <?php
    $id_paciente = $paciente->id;
    if ($id_paciente > 0) {
        $productosPrograma = $wpdb->get_results("SELECT * FROM " . $tablaProductos . " ORDER BY nombre ASC");
        $p = array();
        foreach ($productosPrograma as $x) {
            $id_p = intval($x->id);
            $p[$id_p] = [
                'nombre' =>  $x->nombre,
                'tipo' =>    $x->condicion,
            ];
        }
        $tablaCanje = $wpdb->prefix . 'atulado_canjes_admin';
        $tablaPaciente = $wpdb->prefix . 'atulado_pacientes';
        $tablaProductos = $wpdb->prefix . 'atulado_productos';
        $tablasUsuariosMeta = $wpdb->prefix . 'usermeta';
        $tablaUsuario = $wpdb->prefix . 'users';

        $tablasDepartamenteS = $wpdb->prefix . 'atulado_sucursales_departamento';
        $tablasDepartamente = $wpdb->prefix . 'atulado_departamentos';
        $tablasMuni = $wpdb->prefix . 'atulado_municipio';
        $canjes = $wpdb->get_results(
            "SELECT 
            $tablaCanje.id AS idVale, $tablaPaciente.nombre AS nombrePaciente, $tablaProductos.nombre AS nombreProducto, 
            $tablaCanje.no_facturas, $tablaCanje.cantidad_canjes, $tablaCanje.id_producto, $tablaCanje.fecha, $tablaPaciente.informacion_paciente AS doctores,
            $tablaUsuario.ID AS idDependiente, user_login, display_name, id_paciente, apellido, numero_documento, user_email  
            FROM 
            $tablaCanje, $tablaPaciente, $tablaProductos, $tablaUsuario 
            WHERE 
            $tablaCanje.id_paciente=$id_paciente AND $tablaCanje.id_paciente=$tablaPaciente.id AND $tablaCanje.id_farmacia=$tablaUsuario.ID AND 
            $tablaCanje.id_producto=$tablaProductos.id  
            ORDER BY $tablaCanje.id DESC 
            LIMIT 2"
        );
        


        $tablaCanje = $wpdb->prefix . 'atulado_canje';
        $tablasUsuarios = $wpdb->prefix . 'users';
        $tablasProductos = $wpdb->prefix . 'atulado_productos';
        $tablasPaciente = $wpdb->prefix . 'atulado_pacientes';
        $tablasMeta = $wpdb->prefix . 'usermeta';

        $tablasDepartamenteS = $wpdb->prefix . 'atulado_sucursales_departamento';
        $tablasDepartamente = $wpdb->prefix . 'atulado_departamentos';
        $tablasMuni = $wpdb->prefix . 'atulado_municipio';
        $facturas = $wpdb->get_results(
            "SELECT 
            $tablaCanje.id, $tablasPaciente.nombre,apellido,direccion,correo,celular,fecha_inscripcion,fecha_nacimiento,numero_documento,display_name,no_factura,$tablaCanje.fecha,cantidad, cantidades_utilizadas,
            $tablasProductos.nombre AS nombreProducto,activo,id_paciente,serie_factura, informacion_paciente, user_email  
            FROM 
            $tablaCanje,$tablasProductos,$tablasPaciente,$tablasUsuarios 
            WHERE  
            $tablaCanje.id_paciente=$id_paciente AND $tablasPaciente.id=$id_paciente AND $tablaCanje.id_producto=$tablasProductos.id
            AND $tablasUsuarios.id=$tablaCanje.id_dependiente  AND $tablaCanje.activo = 0
            ORDER BY $tablaCanje.id ASC"
        );
    }
    ?>


    <div class="col-md-12">

        <h1>Facturas Disponibles</h1>
        <table id="example1" class="display" style="width:100%">
            <thead>
                <tr>
                    <td>No. Factura</td>
                    <td>Cantidad Disponible</td>
                    <td>Producto</td>
                    <td>Fecha Factura</td>
                    <td>Sucursal</td>
                </tr>
            </thead>
            <tbody>
                <?php
                foreach ($facturas as $producto) {
                ?>
                    <tr>
                        <?php 
                         $cantidades_utilizadas = $producto->cantidades_utilizadas;
                         $cantidad_factura =  $producto->cantidad;
                        ?>
                        <td><?php echo $producto->serie_factura . $producto->no_factura; ?></td>
                        <td><?php echo $cantidad_factura - $cantidades_utilizadas ?></td>
                        <!-- <td><?php echo $producto->cantidades_utilizadas; ?></td> -->
                        <td><?php echo $producto->nombreProducto; ?></td>
                        <?php
                        $fecha = $producto->fecha;
                        $fecha = new DateTime($fecha);
                        $newDate = $fecha->format("d-m-Y");
                        ?>
                        <td><?php echo $newDate; ?></td>
                        <td><?php echo $producto->display_name; ?></td>
                    </tr>
                <?php
                }
                ?>
            </tbody>
        </table>
    </div>
<br>
<br>
    <hr>

    <div class="col-md-12">
        <h1>Últimos Canjes Realizados </h1>
        <table id="example2" class="display" style="width:100%">
            <thead>
                <tr>
                    <td>Autorización</td>
                    <td>Cantidad Canjes</td>
                    <td>Producto</td>
                    <td>Factura</td>
                    <td>Fecha</td>
                    <td>Sucursal</td>
                </tr>
            </thead>
            <tbody>
                <?php
                if ($canjes) {
                    foreach ($canjes as $producto) {

                ?>
                        <tr>
                            <td><?php echo $producto->idVale; ?></td>
                            <td><?php echo $producto->cantidad_canjes; ?></td>
                            <td><?php echo $producto->nombreProducto; ?></td>
                            <td>
                                <?php
                                $facturas = json_decode($producto->no_facturas);
                                $i = 1;
                                foreach ($facturas as $factura) {
                                    if ($i == 1) {
                                        echo $factura;
                                    } else {
                                        echo ' / ' . $factura;
                                    }
                                    $i++;
                                }

                                ?>
                            </td>
                            <?php
                            $fecha = $producto->fecha;
                            $fecha = new DateTime($fecha);
                            $newDate = $fecha->format("d-m-Y");
                            ?>
                            <td><?php echo $newDate; ?></td>
                            <td><?php echo $producto->display_name; ?></td>
                        </tr>
                <?php

                    }
                } else {
                    echo '<p>No posee canjes</p>';
                }
                ?>
            </tbody>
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
            $('#example1').DataTable({
                dom: 'Bfrtip',
                buttons: [
                'excel', 'pdf', 'print'
            ],
                "searching": false,
                "bPaginate": false
            });
            $('#example2').DataTable({
                dom: 'Bfrtip',
                buttons: [
                'excel', 'pdf', 'print'
            ],
                "searching": false,
                "bPaginate": false
            });
        });
    </script>


<?php
} else {
?>
    <div id="contenido_dashboard">
        <h1>Buscar paciente</h1>
        <div class="col-md-12">
            <form method='POST'>
                <div class="form-group row">
                    <label for="inputPassword" class="col-sm-2 col-form-label"><?php echo $tipoDocumento ?></label>
                    <div class="col-sm-10">
                        <input type="text" class="form-control" id="inputPassword" name="dpi">
                    </div>
                    <button type="submit" style="margin-top: 15px;" class="btn btn-primary mb-2">Buscar</button>
                </div>
            </form>
        </div>
    </div>
<?php
}
?>