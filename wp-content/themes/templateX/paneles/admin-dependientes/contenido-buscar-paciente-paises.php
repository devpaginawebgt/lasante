<?php
global $wpdb;

$user = new WP_User(get_current_user_id());
$userId = $user->ID;
$idPais = get_user_meta($userId, 'id_pais', true);

$paisConfig = [
    1 => ["Guatemala", "DPI", "guatemala=1"],
    2 => ["Honduras", "CÉDULA", "honduras=2"],
    3 => ["Panama", "CIP", "panama=3"],
    4 => ["Nicaragua", "CÉDULA", "nicaragua=4"],
    5 => ["Costa Rica", "CÉDULA", "costarica=5"],
    6 => ["Republica Dominicana", "CÉDULA", "dominicana=1"]
];

if (isset($paisConfig[$idPais])) {
    list($pais, $tipoDocumento, $whereProductos) = $paisConfig[$idPais];
}

if ($_POST['dpi']) {
    $dpi = sanitize_text_field($_POST['dpi']);
    $tablasPaciente = $wpdb->prefix . 'atulado_pacientes';
    $paciente = $wpdb->get_row($wpdb->prepare("SELECT * FROM $tablasPaciente WHERE numero_documento LIKE %s ORDER BY id", $dpi));

    if ($paciente) {
        // Código para mostrar la tabla de pacientes
?>
        <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.10.19/css/jquery.dataTables.min.css" />
        <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/buttons/1.5.6/css/buttons.dataTables.min.css" />
        <div id="contenido_dashboard">
            <h1>Pacientes</h1>
            <div class="col-md-12">
                <table id="example" class="display" style="width:100%">
                    <thead>
                        <tr>
                            <td>ID</td>
                            <td>Nombre</td>
                            <td>Doctor</td>
                            <td>Medicamento</td>
                            <td>Accion</td>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $tablaProductos = $wpdb->prefix . 'atulado_productos';
                        $productosAtulado = $wpdb->get_results("SELECT * FROM $tablaProductos");
                        $listadoProducto = [];
                        foreach ($productosAtulado as $productoAtulado) {
                            $listadoProducto[$productoAtulado->id] = $productoAtulado->nombre;
                        }
                        ?>
                        <tr>
                            <td><?php echo esc_html($paciente->id); ?></td>
                            <td><?php echo esc_html($paciente->nombre . ' ' . $paciente->apellido); ?></td>
                            <?php
                            $informacionPaciente = json_decode($paciente->informacion_paciente);
                            $medicos = $informacionPaciente->medicos ?? [];
                            $medicamentos = $informacionPaciente->medicamento ?? [];

                            echo '<td>' . implode(' / ', array_map('esc_html', $medicos)) . '</td>';
                            echo '<td>' . implode(' / ', array_map(function ($medicamento) use ($listadoProducto) {
                                return esc_html($listadoProducto[$medicamento]);
                            }, $medicamentos)) . '</td>';
                            ?>
                            <td>
                                <a href="<?php echo esc_url(get_permalink(372) . '?operaciones=' . $paciente->id); ?>"><i class="fas fa-folder-open"></i></a>
                            </td>
                        </tr>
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
                $('#example').DataTable({
                    dom: 'Bfrtip',
                    buttons: [
                        'excel', 'pdf', 'print'
                    ]
                });
            });
        </script>
    <?php
    } else {
        echo '<p class="alert alert-danger">No se encontró el numero de documento ingresado.</p>';
    }
} elseif ($_GET['operaciones']) {
    $id_paciente = intval($_GET['operaciones']);
    if ($id_paciente > 0) {

        $tablaCanje = $wpdb->prefix . 'atulado_canjes_admin';
        $tablasFactura = $wpdb->prefix . 'atulado_canje';
        $tablaPaciente = $wpdb->prefix . 'atulado_pacientes';
        $tablaProductos = $wpdb->prefix . 'atulado_productos';
        $tablaUsuario = $wpdb->prefix . 'users';

        $canjes = $wpdb->get_results($wpdb->prepare(
            "SELECT 
            c.id AS idVale, p.nombre AS nombrePaciente, pr.nombre AS nombreProducto, 
            c.no_facturas, c.cantidad_canjes, c.id_producto, c.fecha, p.informacion_paciente AS doctores,
            u.ID AS idDependiente, u.user_login, u.display_name, p.id AS id_paciente, p.apellido, p.numero_documento, u.user_email  
            FROM 
            $tablaCanje AS c
            JOIN $tablaPaciente AS p ON c.id_paciente = p.id
            JOIN $tablaProductos AS pr ON c.id_producto = pr.id
            JOIN $tablaUsuario AS u ON c.id_farmacia = u.ID
            WHERE 
            c.id_paciente = %d
            ORDER BY c.id DESC",
            $id_paciente
        ));

        $facturas = $wpdb->get_results($wpdb->prepare(
            "SELECT 
            f.id, p.nombre, p.apellido, p.direccion, p.correo, p.celular, p.fecha_inscripcion, p.fecha_nacimiento, p.numero_documento, u.display_name, f.no_factura, f.fecha, f.cantidad,
            pr.nombre AS nombreProducto, f.activo, p.id AS id_paciente, f.serie_factura,p.informacion_paciente AS doctores, u.user_email  
            FROM 
            $tablasFactura AS f
            JOIN $tablaPaciente AS p ON f.id_paciente = p.id
            JOIN $tablaProductos AS pr ON f.id_producto = pr.id
            JOIN $tablaUsuario AS u ON f.id_dependiente = u.ID
            WHERE  
            f.id_paciente = %d
            ORDER BY f.id ASC",
            $id_paciente
        ));

    ?>
        <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.10.19/css/jquery.dataTables.min.css" />
        <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/buttons/1.5.6/css/buttons.dataTables.min.css" />
        <div class="col-md-12">
            <h1>Registro de facturas</h1>
            <?php if ($facturas) : ?>
                <table id="example2" class="display" style="width:100%">
                    <thead>
                        <tr>
                            <td>ID</td>
                            <td>Paciente</td>
                            <td>Doctor</td>
                            <td>Sucursal</td>
                            <td>No. Factura</td>
                            <td>Cantidad</td>
                            <td>Producto</td>
                            <td>Fecha Factura</td>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($facturas as $producto) : ?>
                            <tr>
                                <td><?php echo esc_html($producto->id); ?></td>
                                <td><?php echo esc_html($producto->nombre . ' ' . $producto->apellido . '(' . $producto->id_paciente . ')'); ?></td>
                                <td><?php echo esc_html(implode(' / ', json_decode($producto->doctores)->medicos ?? [])); ?></td>
                                <td><?php echo esc_html($producto->display_name); ?></td>
                                <td><?php echo esc_html($producto->serie_factura . $producto->no_factura); ?></td>
                                <td><?php echo esc_html($producto->cantidad); ?></td>
                                <td><?php echo esc_html($producto->nombreProducto); ?></td>
                                <td><?php echo esc_html((new DateTime($producto->fecha))->format("d-m-Y")); ?></td>

                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            <?php else : ?>
                <p class="alert alert-danger">No se encontraron facturas para el paciente.</p>
            <?php endif; ?>
        </div>

        <div class="col-md-12">
            <h1>Canjes</h1>
            <?php if ($canjes) : ?>
                <table id="example" class="display" style="width:100%">
                    <thead>
                        <tr>
                            <td>Autorización</td>
                            <td>Paciente</td>
                            <td>Doctor</td>
                            <td>Cantidad Canjes</td>
                            <td>Producto</td>
                            <td>Factura</td>
                            <td>Sucursal</td>
                            <td>Fecha</td>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($canjes as $producto) : ?>
                            <tr>
                                <td>0<?php echo esc_html($producto->idVale); ?></td>
                                <td><?php echo esc_html($producto->nombrePaciente . ' ' . $producto->apellido . '(' . $producto->id_paciente . ')'); ?></td>
                                <td><?php echo esc_html(implode(' / ', json_decode($producto->doctores)->medicos ?? [])); ?></td>
                                <td><?php echo esc_html($producto->cantidad_canjes); ?></td>
                                <td><?php echo esc_html($producto->nombreProducto); ?></td>
                                <td><?php echo esc_html(implode(' / ', json_decode($producto->no_facturas) ?? [])); ?></td>
                                <td><?php echo esc_html($producto->display_name); ?></td>
                                <td><?php echo esc_html((new DateTime($producto->fecha))->format("d-m-Y")); ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            <?php else : ?>
                <p class="alert alert-danger">No se encontraron canjes para el paciente.</p>
            <?php endif; ?>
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
                $('#example2').DataTable({
                    dom: 'Bfrtip',
                    buttons: [
                        'excel', 'pdf', 'print'
                    ]
                });
            });
        </script>
    <?php
    } else {
        echo '<p class="alert alert-danger">No se encontró el ID de paciente.</p>';
    }
} else {
    ?>
    <div id="contenido_dashboard">
        <h1>Buscar paciente</h1>
        <div class="col-md-12">
            <form method='POST'>
                <div class="form-group row">
                    <label for="inputPassword" class="col-sm-2 col-form-label"><?php echo esc_html($tipoDocumento); ?></label>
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