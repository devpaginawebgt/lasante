<?php 

global $wpdb;

$tablaCanje=$wpdb->prefix.'atulado_canjes_admin';

$tablaPaciente=$wpdb->prefix.'atulado_pacientes';

$tablaProductos=$wpdb->prefix.'atulado_productos';

$tablasUsuariosMeta=$wpdb->prefix.'usermeta';

$tablaUsuario=$wpdb->prefix.'users';



$productosPrograma=$wpdb->get_results("SELECT * FROM ".$tablaProductos." ORDER BY nombre ASC");

$year = current_time("Y");

$month = current_time("m");



if($_POST){

    if($_POST['filtro']){

        $where = [];

        $joins = [];

        $joins[] = "INNER JOIN {$tablaPaciente} AS p ON c.id_paciente = p.id";

        $joins[] = "INNER JOIN {$tablaProductos} AS pr ON c.id_producto = pr.id";

        $joins[] = "INNER JOIN {$tablaUsuario} AS u ON c.id_farmacia = u.ID";

        $joins[] = "LEFT JOIN {$tablasUsuariosMeta} AS um_farmacia ON u.ID = um_farmacia.user_id AND um_farmacia.meta_key = 'id_farmacia'";

        $joins[] = "LEFT JOIN {$tablasUsuariosMeta} AS um_pais ON u.ID = um_pais.user_id AND um_pais.meta_key = 'id_pais'";



        if($_POST['anos']!=100){

            $anoFiltro=absint($_POST['anos']);

            $where[] = 'YEAR(c.fecha)='.$anoFiltro;

            if($_POST['meses']!=100){

                $mesFiltro=absint($_POST['meses']);

                $where[] = 'MONTH(c.fecha)='.$mesFiltro;

            }

        }else{

            if($_POST['meses']!=100){

                $mesFiltro=absint($_POST['meses']);

                $where[] = 'MONTH(c.fecha)='.$mesFiltro;

            }

        }

        if($_POST['producto']!=100){

            $productoFiltro=absint($_POST['producto']);

            $where[] = 'c.id_producto='.$productoFiltro;

        }

        if($_POST['filtro']!=999){

            $id_farmacia=absint($_POST['filtro']);

            $where[] = "um_farmacia.meta_value = $id_farmacia";

        }

        // Solo mostrar farmacias con id_pais=4 si no es filtro especial

        if($_POST['filtro']==999){

            $where[] = "um_pais.meta_value = 4";

        }

        $where_sql = $where ? ('WHERE '.implode(' AND ', $where)) : '';

        $join_sql = implode(' ', $joins);

        $productos = $wpdb->get_results(

            "SELECT 

                c.id AS idVale,

                p.nombre AS nombrePaciente,

                p.apellido,

                p.numero_documento,

                p.informacion_paciente AS doctores,

                pr.nombre AS nombreProducto,

                c.no_facturas,

                c.cantidad_canjes,

                c.fecha,

                u.ID AS idDependiente,

                u.user_login,

                u.display_name,

                c.id_paciente

            FROM {$tablaCanje} AS c

            $join_sql

            $where_sql AND (u.ID IS NULL OR u.ID != 2)

            ORDER BY c.id DESC"

        );

    }else{

        // Sin filtro general, solo joins básicos

        $productos = $wpdb->get_results(

            "SELECT 

                c.id AS idVale,

                p.nombre AS nombrePaciente,

                p.apellido,

                p.numero_documento,

                p.informacion_paciente AS doctores,

                pr.nombre AS nombreProducto,

                c.no_facturas,

                c.cantidad_canjes,

                c.fecha,

                u.ID AS idDependiente,

                u.user_login,

                u.display_name,

                c.id_paciente

            FROM {$tablaCanje} AS c

            INNER JOIN {$tablaPaciente} AS p ON c.id_paciente = p.id

            INNER JOIN {$tablaProductos} AS pr ON c.id_producto = pr.id

            INNER JOIN {$tablaUsuario} AS u ON c.id_farmacia = u.ID

            WHERE (u.ID IS NULL OR u.ID != 2)

            ORDER BY c.id DESC"

        );

    }

}else{

    $productos = $wpdb->get_results(

        "SELECT 

            c.id AS idVale,

            p.nombre AS nombrePaciente,

            p.apellido,

            p.numero_documento,

            p.informacion_paciente AS doctores,

            pr.nombre AS nombreProducto,

            c.no_facturas,

            c.cantidad_canjes,

            c.fecha,

            u.ID AS idDependiente,

            u.user_login,

            u.display_name,

            c.id_paciente

        FROM {$tablaCanje} AS c

        INNER JOIN {$tablaPaciente} AS p ON c.id_paciente = p.id

        INNER JOIN {$tablaProductos} AS pr ON c.id_producto = pr.id

        INNER JOIN {$tablaUsuario} AS u ON c.id_farmacia = u.ID

        INNER JOIN {$tablasUsuariosMeta} AS um_pais ON u.ID = um_pais.user_id AND um_pais.meta_key = 'id_pais' AND um_pais.meta_value = 4

        WHERE YEAR(c.fecha) = {$year} AND MONTH(c.fecha) = {$month}

        AND (u.ID IS NULL OR u.ID != 2)

        ORDER BY c.id DESC"

    );

}





?>

<link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.10.19/css/jquery.dataTables.min.css"/>

<link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/buttons/1.5.6/css/buttons.dataTables.min.css"/>

<div id="contenido_dashboard">

    <h1>CANJES REGRISTADOS</h1>

    <form action="<?php echo get_permalink(179) ?>" class="filtroCanjes" method="POST">

        <div class="form-row">

            <div class="form-group col-md-3">

                <label for="inputMeses">Mes</label>

                <select id="inputMeses" class="form-control" name="meses" required>

                    <option value="" selected>seleccione</option>

                    <option value="1">Enero</option>

                    <option value="2">Febrero</option>

                    <option value="3">Marzo</option>

                    <option value="4">Abril</option>

                    <option value="5">Mayo</option>

                    <option value="6">Junio</option>

                    <option value="7">Julio</option>

                    <option value="8">Agosto</option>

                    <option value="9">Septiembre</option>

                    <option value="10">Octubre</option>

                    <option value="11">Noviembre</option>

                    <option value="12">Diciembre</option>

                </select>

            </div>

            <div class="form-group col-md-3">

              <label for="inputAnos">Año</label>

              <select id="inputAnos" class="form-control" name="anos" required>

                    <option value="" selected>seleccione</option>

                    <?php 
                        $anio_actual = current_time('Y');
                        $opciones_anios = range(2019, $anio_actual);

                        foreach($opciones_anios as $opcion_anio):
                    ?>

                        <option value="<?php echo $opcion_anio; ?>">
                            <?php echo $opcion_anio; ?>
                        </option>

                    <?php endforeach; ?>

                </select>

            </div>



            <div class="form-group col-md-3">

                <label for="inputFiltro">Cadena</label>

                <select id="inputFiltro" class="form-control" name="filtro">

                    <option value="999" selected>Todas</option>

                    <option value="407">Farmacia Saba</option>

                    <option value="405">PRAGA</option>

                    <option value="402">Farmadescuento</option>

                    <option value="473">Walmart</option>

                    <option value="408">Farma Value</option>

                    <option value="414">KIELSA</option>

                    <option value="411">Farmacity</option>

                    <option value="427">Farmacia San Sebastian</option>

                    <option value="403">Farmacia Meridional</option>

                    <option value="404">Farmacia Estrella Roja</option>

                    <option value="412">Farmacia Maria Inmaculada</option>

                    <option value="413">FARMACIAS FARMA ECO</option>

                    <option value="416">Farmacia Huembes</option>

                    <option value="417">Farmacia BGA</option>

                    <option value="418">Farmacia Santa Isabel Boaco</option>

                    <option value="419">FARMACIA OZIRIS</option>

                    <option value="420">Farmacia Lunsa</option>

                    <option value="426">Farmacia San Sebastian</option>

                    <option value="428">FARMACIA MERIDIONAL</option>

                    <option value="430">FARMACIA LA ECONOMICA</option>

                    <option value="431">MI FARMACIA</option>

                    <option value="433">Farmacia Viera</option>

                    <option value="436">FARMACIA CENTROAMERCIANA</option>

                    <option value="415">FARMACIA LA GUADALUPANA</option>

                    <option value="421">FARMACIA VIEJANA</option>

                    <option value="422">Farmacias Oziris 2</option>

                    <option value="432">FARMACIA SANTA MARIA</option>

                </select>

            </div>

            <div class="form-group col-md-3">

              <label for="inputProductos">Tipo producto</label>

              <select id="inputProductos" class="form-control" name="producto">

                    <option value="100" selected>Todos los productos</option>

                    <?php 

                      //Seleccionar departamentos por el primer pais

                      foreach ($productosPrograma as $producto) {                  

                    ?>

                        <option value="<?php echo $producto->id; ?>"><?php echo $producto->nombre; ?></option>

                    <?php  

                      } 

                    ?>

                </select>

            </div>

            <button type="submit"  class="btn btn-primary">Buscar</button>

        </div>

    </form>

    <div class="col-md-12">  

<table id="example" class="display" style="width:100%">

        <thead>

            <tr>

                <td>Autorización</td>

                <td>Paciente</td>

                <td>DPI</td>

                <td>Doctor</td>

                <td>Producto</td>

                <td>Factura</td>

                <td>Cantidad Canjes</td>

                <td>Farmacia</td>

                <td>Cadena</td>

                <td>Año</td>

                <td>Fecha</td>

            </tr>

        </thead>

        <tbody>

        <?php 

            if($productos){

            foreach ($productos as $producto) {



        ?>

            <tr>

                <td>0<?php echo $producto->idVale; ?></td>

                <td><?php echo $producto->nombrePaciente.' '.$producto->apellido.'('.$producto->id_paciente.')'; ?></td>

                <td><?php echo $producto->numero_documento; ?></td>

                <td>

                <?php 

                    $doctores=json_decode($producto->doctores);

                   if($doctores){

                        foreach ($doctores->medicos as $doctor) {

                            echo $doctor;

                        }

                   } 

                ?>

                </td>

                <td><?php echo $producto->nombreProducto; ?></td>

                <td>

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

                

                <td><?php echo $producto->cantidad_canjes; ?></td>

                <td><?php echo $producto->display_name; ?></td>

                <td>

                    <?php 

                    $idUsuario=$producto->idDependiente;

                    $id_farmacia=get_user_meta($idUsuario, 'id_farmacia',true);

                    if($id_farmacia==407){

                        echo 'Farmacia Saba'; 

                    }elseif ($id_farmacia==405) {

                        echo 'PRAGA'; 

                    }elseif ($id_farmacia==402) {

                        echo 'Farmadescuento'; 

                    }elseif ($id_farmacia==473) {

                        echo 'Walmart'; 

                    }elseif ($id_farmacia==408) {

                        echo 'Farma Value'; 

                    }elseif ($id_farmacia==414) {

                        echo 'KIELSA'; 

                    }elseif ($id_farmacia==411) {

                        echo 'Farmacity'; 

                    }elseif ($id_farmacia==427) {

                        echo 'Farmacia San Sebastian'; 

                    }elseif ($id_farmacia==403) {

                        echo 'Farmacia Meridional'; 

                    }elseif ($id_farmacia==404) {

                        echo 'Farmacia Estrella Roja'; 

                    }elseif ($id_farmacia==412) {

                        echo 'Farmacia Maria Inmaculada'; 

                    }elseif ($id_farmacia==413) {

                        echo 'FARMACIAS FARMA ECO'; 

                    }elseif ($id_farmacia==416) {

                        echo 'Farmacia Huembes'; 

                    }elseif ($id_farmacia==417) {

                        echo 'Farmacia BGA'; 

                    }elseif ($id_farmacia==418) {

                        echo 'Farmacia Santa Isabel Boaco'; 

                    }elseif ($id_farmacia==419) {

                        echo 'FARMACIA OZIRIS'; 

                    }elseif ($id_farmacia==420) {

                        echo 'Farmacia Lunsa'; 

                    }elseif ($id_farmacia==426) {

                        echo 'Farmacia San Sebastian'; 

                    }elseif ($id_farmacia==428) {

                        echo 'FARMACIA MERIDIONAL'; 

                    }elseif ($id_farmacia==430) {

                        echo 'FARMACIA LA ECONOMICA'; 

                    }elseif ($id_farmacia==431) {

                        echo 'MI FARMACIA'; 

                    }elseif ($id_farmacia==433) {

                        echo 'Farmacia Viera'; 

                    }elseif ($id_farmacia==436) {

                        echo 'FARMACIA CENTROAMERCIANA'; 

                    }elseif ($id_farmacia==415) {

                        echo 'FARMACIA LA GUADALUPANA'; 

                    }elseif ($id_farmacia==421) {

                        echo 'FARMACIA VIEJANA'; 

                    }elseif ($id_farmacia==422) {

                        echo 'Farmacias Oziris 2'; 

                    }elseif ($id_farmacia==432) {

                        echo 'FARMACIA SANTA MARIA'; 

                    }elseif ($id_farmacia==410) {

                        echo 'MEDCO'; 

                    }elseif ($id_farmacia==450) {

                        echo 'Samaria'; 

                    }elseif ($id_farmacia==437) {

                        echo 'FarmaCentroamericana'; 

                    }else{

                        echo $id_farmacia; 

                    }

                    

                    ?>        

                </td>

                <td>

                    <?php 

                    $month = date("Y",strtotime($producto->fecha));

                    echo $month; 

                    ?>

                        

                </td>

                <?php 

                    $fecha = $producto->fecha;

                    $fecha = new DateTime($fecha);        

                    $newDate = $fecha->format("d-m-Y");  

                ?>

                <td><?php echo $newDate; ?></td>

            </tr>

            <?php 

                

                }

            }

            ?> 

        </tbody>

        <tfoot>

            <tr>

                <td>Autorización</td>

                <td>Paciente</td>

                <td>DPI</td>

                <td>Doctor</td>

                <td>Producto</td>

                <td>Factura</td>

                <td>Cantidad</td>

                <td>Farmacia</td>

                <td>Cadena</td>

                <td>Año</td>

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

    <?php

        if($_POST){

            $mesFiltro=absint($_POST['meses']);

            $anoFiltro=absint($_POST['anos']);

            $filtroFiltro=absint($_POST['filtro']);

            $productoFiltro=absint($_POST['producto']);

    ?>

        var $mes='<?php echo $mesFiltro;?>';

        var $ano='<?php echo $anoFiltro;?>';

        var $filtro='<?php echo $filtroFiltro;?>';

        var $producto='<?php echo $productoFiltro;?>';



        if($mes>0){

            $('#inputMeses option[value='+$mes+']').attr('selected','selected');

        }

        if($ano>0){

            $('#inputAnos option[value='+$ano+']').attr('selected','selected');

        }

        if($filtro>0){

            $('#inputFiltro option[value='+$filtro+']').attr('selected','selected');

        }

        if($producto>0){

            $('#inputProductos option[value='+$producto+']').attr('selected','selected');

        }

    <?php

        }

    ?>



    } );

</script>