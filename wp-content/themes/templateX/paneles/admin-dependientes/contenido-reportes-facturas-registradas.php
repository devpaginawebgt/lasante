<?php 
$idUsuario=get_current_user_id();
$id_farmacia=get_user_meta($idUsuario, 'id_farmacia',true);

global $wpdb;

$tablaProductos=$wpdb->prefix.'atulado_productos';
$productos=$wpdb->get_results("SELECT * FROM ".$tablaProductos." ORDER BY nombre ASC");
$year = current_time("Y");
$month = current_time("m");
$mesFiltro=(int)$month;
$anoFiltro=$year;
if($_POST){
    
    if($_POST['filtro']){
        
        $tablasCanje=$wpdb->prefix.'atulado_canje';
        $tablasUsuarios=$wpdb->prefix.'users';
        $tablasProductos=$wpdb->prefix.'atulado_productos';
        $tablasUsuariosMeta=$wpdb->prefix.'usermeta';
        $tablaPaciente=$wpdb->prefix.'atulado_pacientes';

        $filtroGeneral="";
        if($_POST['anos']!=100){
            $anoFiltro=absint($_POST['anos']);
            $filtroGeneral='YEAR ('.$tablasCanje.'.fecha)='.$anoFiltro;
            if($_POST['meses']!=100){
                $mesFiltro=absint($_POST['meses']);
                $filtroGeneral.=' and MONTH ('.$tablasCanje.'.fecha)='.$mesFiltro;
            }
        }else{
            if($_POST['meses']!=100){
                $mesFiltro=absint($_POST['meses']);
                $filtroGeneral.='MONTH ('.$tablasCanje.'.fecha)='.$mesFiltro;
            }else{
                if (isset($_POST['fechaInicio'],$_POST['fechaFinal'])) {
                    $fechaInicio = $_POST['fechaInicio'];
                    $fechaFinal = $_POST['fechaFinal'];
                    if ($fechaInicio !== NULL && $fechaFinal !== NULL) {
                        $filtroGeneral.="$tablasCanje.fecha between '$fechaInicio' and '$fechaFinal'";    
                    }else{
                        $filtroGeneral="";
                    }
                }
            }
        }
        if($_POST['producto']!=100){
            $productoFiltro=absint($_POST['producto']);
            if($filtroGeneral){
                $filtroGeneral.=' and '.$tablasCanje.'.id_producto='.$productoFiltro;
            }else{
                $filtroGeneral.=$tablasCanje.'.id_producto='.$productoFiltro;
            }
        }
        if($_POST['filtro']==2){
            $filtroFiltro=absint($_POST['filtro']);
            if($filtroGeneral){
                $filtroGeneral.=' and '.$tablasCanje.'.activo=0';
            }else{
                $filtroGeneral.=$tablasCanje.'.activo=0';
            }
        }
        if($_POST['filtro']==3){
            $filtroFiltro=absint($_POST['filtro']);
            if($filtroGeneral){
                $filtroGeneral.=' and '.$tablasCanje.'.activo=1';
            }else{
                $filtroGeneral.=$tablasCanje.'.activo=1';
            }
        }
        if($filtroGeneral){
            $filtro=$wpdb->get_results("
                SELECT $tablasCanje.*,$tablasUsuarios.*,$tablasProductos.nombre AS producto,$tablasUsuariosMeta.*, $tablaPaciente.nombre AS nombrePaciente, $tablaPaciente.apellido AS apellidoPaciente FROM $tablasUsuarios,$tablasProductos,$tablasCanje,$tablasUsuariosMeta, $tablaPaciente 
                where $filtroGeneral and $tablasCanje.id_dependiente=$tablasUsuarios.id 
                        and $tablasCanje.id_producto=$tablasProductos.id 
                        and $tablasUsuarios.ID=$tablasUsuariosMeta.user_id  
                        and $tablasUsuariosMeta.meta_key LIKE 'id_farmacia' 
                        and $tablasUsuariosMeta.meta_value=$id_farmacia 
                        and $tablaPaciente.id=$tablasCanje.id_paciente
                        ORDER BY $tablasUsuarios.id DESC");
        }else{
            $filtro=$wpdb->get_results("
                     SELECT $tablasCanje.*,$tablasUsuarios.*,$tablasProductos.nombre AS producto,$tablasUsuariosMeta.*, $tablaPaciente.nombre AS nombrePaciente, $tablaPaciente.apellido AS apellidoPaciente FROM $tablasUsuarios,$tablasProductos,$tablasCanje,$tablasUsuariosMeta, $tablaPaciente 
                      where $tablasCanje.id_dependiente=$tablasUsuarios.id 
                            and $tablasCanje.id_producto=$tablasProductos.id 
                            and $tablasUsuarios.ID=$tablasUsuariosMeta.user_id  
                            and $tablasUsuariosMeta.meta_key LIKE 'id_farmacia' 
                            and $tablasUsuariosMeta.meta_value=$id_farmacia
                            and $tablaPaciente.id=$tablasCanje.id_paciente 
                            ORDER BY $tablasUsuarios.id DESC");
        }
    }
    
}else{
    $tablasCanje=$wpdb->prefix.'atulado_canje';
    $tablasUsuarios=$wpdb->prefix.'users';
    $tablasProductos=$wpdb->prefix.'atulado_productos';
    $tablasUsuariosMeta=$wpdb->prefix.'usermeta';
    $tablaPaciente=$wpdb->prefix.'atulado_pacientes';

    $filtro=$wpdb->get_results("
                      SELECT $tablasCanje.*,$tablasUsuarios.*,$tablasProductos.nombre AS producto,$tablasUsuariosMeta.*, $tablaPaciente.nombre AS nombrePaciente, $tablaPaciente.apellido AS apellidoPaciente FROM $tablasUsuarios,$tablasProductos,$tablasCanje,$tablasUsuariosMeta, $tablaPaciente
                      where 
                            YEAR( $tablasCanje.fecha )=$year AND MONTH( $tablasCanje.fecha )=$month AND 
                            $tablasCanje.id_dependiente=$tablasUsuarios.id 
                            and $tablasCanje.id_producto=$tablasProductos.id 
                            and $tablasUsuarios.ID=$tablasUsuariosMeta.user_id  
                            and $tablasUsuariosMeta.meta_key LIKE 'id_farmacia' 
                            and $tablasUsuariosMeta.meta_value=$id_farmacia 
                            and $tablaPaciente.id=$tablasCanje.id_paciente
                            ORDER BY $tablasUsuarios.id DESC");
    
}
?>

<link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.10.19/css/jquery.dataTables.min.css"/>
<link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/buttons/1.5.6/css/buttons.dataTables.min.css"/>
<div id="contenido_dashboard">
    <h1>Filtro:</h1>
    <form action="<?php echo get_permalink(112) ?>" method="POST">
        <div class="form-row">
            <div class="form-group col">
                <label for="inputMeses">Mes</label>
                <select id="inputMeses" class="form-control" name="meses">
                    <option value="100" selected>Todos los meses</option>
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
            <div class="form-group col">
              <label for="inputAnos">Año</label>
              <select id="inputAnos" class="form-control" name="anos" required>
                    <option value="100" selected>Todos los años</option>
                    <?php
                    $current_year_filtro = current_time("Y");
                    for ($year_filtro = 2020; $year_filtro <= $current_year_filtro; $year_filtro++) {
                        echo '<option value="' . $year_filtro . '">' . $year_filtro . '</option>';
                    }
                    ?>
                </select>
            </div>
            <div class="form-group col">
                <label for="inputAnos">Fecha incio:</label>
                <input class="form-control" type="date" name="fechaInicio">
            </div>
            <div class="form-group col">
                <label for="inputAnos">Fecha final:</label>
                <input class="form-control" type="date" name="fechaFinal">
            </div>
            <div class="form-group col">
              <label for="inputFiltro">Tipo filtro</label>
              <select id="inputFiltro" class="form-control" name="filtro">
                    
                    <option value="1" selected>Facturas Registradas</option>
                    <option value="2" >Facturas Registradas Activas</option>
                    <option value="3" >Facturas Registradas Liquidadas</option>
                    <!-- 
                    <option value="2">Canjes liquidados</option>
                    <option value="100" >Todos los canjes</option> -->
                </select>
            </div>
            <div class="form-group col">
              <label for="inputProductos">Tipo producto</label>
              <select id="inputProductos" class="form-control" name="producto">
                    <option value="100" selected>Todos los productos</option>
                    <?php 
                      //Seleccionar departamentos por el primer pais
                      foreach ($productos as $producto) {                  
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
    <h1>Compras registradas</h1>                  
    <div class="col-md-12">  
    <table id="example" class="table table-striped" style="width:100%">
        <thead>
            <tr>
                <td>#</td>
                <td>Paciente</td>
                <td>Cantidad</td>
                <td>Producto</td>
                <td>Serie</td>
                <td>No. Factura</td>
                <td>Anulación</td>
                <td>Farmacia</td>
                <td>Fecha Factura</td>
                <td>Operador</td>
            </tr>
        </thead>
        <tbody>
        <?php 
             
             $i=1;
             
            foreach ($filtro as $producto) {
            
            if ($producto->id_usuario_anulacion > 0) {
                $class_color_rows = "table-warning";
            } else {
                $class_color_rows = "";
            }
        ?>
            <tr class="<?php echo $class_color_rows; ?>">
            
                <td><?php echo $i; ?></td>
                <td><?php echo $producto->nombrePaciente . ' ' . $producto->apellidoPaciente . '(' . $producto->id_paciente . ')'; ?></td>
                <td><?php echo $producto->cantidad; ?></td>
                <td><?php echo $producto->producto; ?></td>   
                <td><?php echo $producto->serie_factura; ?></td>             
                <td><?php echo $producto->no_factura; ?></td>
                <td><?php echo $producto->anulacion; ?></td>
                <td><?php echo $producto->display_name; ?></td>             
                
                <?php 
                    $fecha = $producto->fecha;
                    $fecha = new DateTime($fecha);        
                    $newDate = $fecha->format("d-m-Y");  
                ?>
                <td class="<?php echo $class_color_rows; ?>"><?php echo $newDate; ?></td>
                <td class="<?php echo $class_color_rows; ?>"><?php echo $producto->operador; ?></td>
                
            </tr>
            <?php 
                
                $i++;
            }
            ?> 
        </tbody>
        <tfoot>
            <tr>
                <td>#</td>
                <td>Paciente</td>
                <td>Cantidad</td>
                <td>Producto</td>
                <td>Serie</td>
                <td>No. Factura</td>
                <td>Anulación</td>
                <td>Farmacia</td>
                <td>Fecha Factura</td>
                <td>Operador</td>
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
    /*
        if($_POST){
            $mesFiltro=absint($_POST['meses']);
            $anoFiltro=absint($_POST['anos']);
            $filtroFiltro=absint($_POST['filtro']);
            $productoFiltro=absint($_POST['producto']);
    */
    ?>
    /*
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
    */
    <?php
    /*
        }else{
            ?>
            var $mes='<?php echo $mesFiltro;?>';
            var $ano='<?php echo $anoFiltro;?>';

            if($mes>0){
                $('#inputMeses option[value='+$mes+']').attr('selected','selected');
            }
            if($ano>0){
                $('#inputAnos option[value='+$ano+']').attr('selected','selected');
            }
   
        <?php
        }
     */
    ?>
   
    } );
    </script>