<?php
global $wpdb;

// Configuración
$id_pais = 5;
$id_pagina = 117;
$fecha_inicio_filtro = '';
$fecha_fin_filtro = '';
$cadena_filtro = '';

$cadenas = $wpdb->get_results("SELECT * FROM cadena_paises WHERE id_pais=$id_pais");

$args = array(
    'role'    => 'dependiente',
    'meta_key' => 'id_pais',
    'meta_value' => $id_pais,
    'meta_compare' => '='
);

if ($_POST) {
    $fecha_inicio_filtro = $_POST['fecha_inicio'];
    $fecha_fin_filtro = $_POST['fecha_fin'];
    $cadena_filtro = $_POST['cadena'];

    if ($fecha_inicio_filtro && $fecha_fin_filtro) {
        $args['date_query'] = array(
            array(
                'column' => 'user_registered',
                'after'  => $fecha_inicio_filtro . ' 00:00:00',
                'before' => $fecha_fin_filtro . ' 23:59:59',
                'inclusive' => true
            )
        );

        if ($cadena_filtro) {
            $args['meta_query'] = array(
                array(
                    'key' => 'id_farmacia',
                    'value' => $cadena_filtro,
                    'compare' => '='
                )
            );
        }
    }
} else {
    // Obtén las fechas de inicio y fin del mes actual
    $fecha_inicio_filtro = date('Y-m-01');
    $fecha_fin_filtro = date('Y-m-t');

    $args['date_query'] = array(
        array(
            'column' => 'user_registered',
            'after'  => $fecha_inicio_filtro . ' 00:00:00',
            'before' => $fecha_fin_filtro . ' 23:59:59',
            'inclusive' => true
        )
    );
}

$user_query = new WP_User_Query($args);
$users = $user_query->get_results();

?>
<link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.10.19/css/jquery.dataTables.min.css" />
<link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/buttons/1.5.6/css/buttons.dataTables.min.css" />
<div id="contenido_dashboard">
    <h1>Sucursales</h1>

    <form method="POST" action="<?php echo get_permalink($id_pagina) ?>" class="mb-4">
        <div class="form-row align-items-end">
            <div class="col-auto">
                <label for="fecha_inicio">Fecha Inicio:</label>
                <input type="date" id="fecha_inicio" name="fecha_inicio" class="form-control" required>
            </div>
            <div class="col-auto">
                <label for="fecha_fin">Fecha Fin:</label>
                <input type="date" id="fecha_fin" name="fecha_fin" class="form-control" required>
            </div>

            <div class="col-auto">
                <label for="cadena">Cadena:</label>
                <select id="cadena" name="cadena" class="form-control">
                    <option value="">Todas</option>
                    <?php foreach ($cadenas as $cadena) : ?>
                        <option value="<?php echo $cadena->id_cadena; ?>">
                            <?php echo strtoupper($cadena->display_name); ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="col-auto">
                <button type="submit" class="btn btn-primary">Filtrar</button>
            </div>
        </div>
    </form>

    <div id="infoFarmacias" class="row">
        <div class="col-md-12">
            <table id="example" class="table table-striped">
                <thead>
                    <tr>
                        <th scope="col">#</th>
                        <th scope="col">Sucursal</th>
                        <th scope="col">Cadena</th>
                        <th scope="col">Fecha de Inscripción</th>
                    </tr>
                </thead>
                <tbody id="contenedorInfoFarmacias">
                    <?php foreach ($users as $user) : ?>
                        <tr id="">
                            <td>
                                <?php echo $user->ID; ?>
                            </td>
                            <td>
                                <?php echo strtoupper($user->display_name); ?>
                            </td>

                            <td>
                                <?php
                                $id_farmacia = get_user_meta($user->ID, 'id_farmacia', true);
                                foreach ($cadenas as $cadena) {
                                    $id_cadena = $cadena->id_cadena;
                                    $nombre_cadena = $cadena->display_name;

                                    if ($id_farmacia == $id_cadena) {
                                        echo strtoupper($nombre_cadena);
                                        break;
                                    }
                                }
                                ?>
                            </td>

                            <td>
                                <?php echo date('d-m-Y', strtotime($user->user_registered)); ?>
                            </td>


                        </tr>
                    <?php endforeach ?>
                </tbody>
            </table>
        </div>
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