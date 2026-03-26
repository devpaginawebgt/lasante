<?php 
$idUsuario=get_current_user_id();
$id_farmacia=get_user_meta($idUsuario, 'id_farmacia',true);

global $wpdb;

$tablaProductos=$wpdb->prefix.'atulado_productos';
$productos=$wpdb->get_results("SELECT * FROM ".$tablaProductos." ORDER BY nombre ASC");

if($_POST){
    
    if($_POST['filtro']){
        
        $tablaCanje=$wpdb->prefix.'atulado_canjes_admin';
        $tablaPaciente=$wpdb->prefix.'atulado_pacientes';
        $tablaProductos=$wpdb->prefix.'atulado_productos';
        $tablasUsuariosMeta=$wpdb->prefix.'usermeta';
        $tablaUsuario=$wpdb->prefix.'users';
        $filtroGeneral="";
        if($_POST['anos']!=100){
            $anoFiltro=absint($_POST['anos']);
            $filtroGeneral='YEAR ('.$tablaCanje.'.fecha)='.$anoFiltro;
            if($_POST['meses']!=100){
                $mesFiltro=absint($_POST['meses']);
                $filtroGeneral.=' and MONTH ('.$tablaCanje.'.fecha)='.$mesFiltro;
            }
        }else{
            if($_POST['meses']!=100){
                $mesFiltro=absint($_POST['meses']);
                $filtroGeneral.='MONTH ('.$tablaCanje.'.fecha)='.$mesFiltro;
            }
        }
        if($_POST['producto']!=100){
            $productoFiltro=absint($_POST['producto']);
            if($filtroGeneral){
                $filtroGeneral.=' and '.$tablaCanje.'.id_producto='.$productoFiltro;
            }else{
                $filtroGeneral.=$tablaCanje.'.id_producto='.$productoFiltro;
            }
        }
        if($_POST['filtro']!=999){
            $id_farmacia=absint($_POST['filtro']);
            if($filtroGeneral){
                $filtroGeneral.=" and $tablaUsuario.ID=$tablasUsuariosMeta.user_id and 
                $tablasUsuariosMeta.meta_key LIKE 'id_farmacia' and $tablasUsuariosMeta.meta_value=$id_farmacia";
            }else{
                $filtroGeneral="$tablaUsuario.ID=$tablasUsuariosMeta.user_id and 
                $tablasUsuariosMeta.meta_key LIKE 'id_farmacia' and $tablasUsuariosMeta.meta_value=$id_farmacia";
            }
        }
        if($filtroGeneral){
            if($_POST['filtro']!=999){
                $filtro=$wpdb->get_results("
                    SELECT $tablaCanje.id AS idVale, $tablaPaciente.nombre AS nombrePaciente,$tablaPaciente.apellido AS apellidoPaciente,$tablaPaciente.numero_documento AS dpiPaciente, $tablaProductos.nombre AS nombreProducto, 
                    $tablaCanje.no_facturas, $tablaCanje.cantidad_canjes,$tablaCanje.fecha, $tablaPaciente.informacion_paciente AS doctores,
                    $tablaUsuario.ID AS idDependiente ,user_login,display_name, id_paciente 
                    FROM $tablaCanje,$tablaPaciente,$tablaProductos,$tablaUsuario,$tablasUsuariosMeta  
                    where $filtroGeneral and $tablaCanje.id_paciente=$tablaPaciente.id and $tablaCanje.id_farmacia=$tablaUsuario.ID 
                    and $tablaCanje.id_producto=$tablaProductos.id 
                        ORDER BY $tablaCanje.id DESC");
            }else{
                $filtro=$wpdb->get_results("
                    SELECT $tablaCanje.id AS idVale, $tablaPaciente.nombre AS nombrePaciente,$tablaPaciente.apellido AS apellidoPaciente,$tablaPaciente.numero_documento AS dpiPaciente, $tablaProductos.nombre AS nombreProducto, 
                    $tablaCanje.no_facturas, $tablaCanje.cantidad_canjes,$tablaCanje.fecha, $tablaPaciente.informacion_paciente AS doctores,
                    $tablaUsuario.ID AS idDependiente ,user_login,display_name, id_paciente 
                    FROM $tablaCanje,$tablaPaciente,$tablaProductos,$tablaUsuario  
                    where $filtroGeneral and $tablaCanje.id_paciente=$tablaPaciente.id and $tablaCanje.id_farmacia=$tablaUsuario.ID 
                    and $tablaCanje.id_producto=$tablaProductos.id 
                        ORDER BY $tablaCanje.id DESC");
            }
            
        }else{
            $tablaCanje=$wpdb->prefix.'atulado_canjes_admin';
            $tablaPaciente=$wpdb->prefix.'atulado_pacientes';
            $tablaProductos=$wpdb->prefix.'atulado_productos';
            $tablaUsuario=$wpdb->prefix.'users';
            $filtro=$wpdb->get_results("
                SELECT $tablaCanje.id AS idVale, $tablaPaciente.nombre AS nombrePaciente,$tablaPaciente.apellido AS apellidoPaciente,$tablaPaciente.numero_documento AS dpiPaciente, $tablaProductos.nombre AS nombreProducto, 
                $tablaCanje.no_facturas, $tablaCanje.cantidad_canjes,$tablaCanje.fecha, $tablaPaciente.informacion_paciente AS doctores,
                $tablaUsuario.ID AS idDependiente ,user_login,display_name, id_paciente   
                FROM $tablaCanje,$tablaPaciente,$tablaProductos,$tablaUsuario 
                where $tablaCanje.id_paciente=$tablaPaciente.id and $tablaCanje.id_farmacia=$tablaUsuario.ID 
                and $tablaCanje.id_producto=$tablaProductos.id ORDER BY $tablaCanje.id DESC");
        }
    }
    
}else{
    $tablaCanje=$wpdb->prefix.'atulado_canjes_admin';
    $tablaPaciente=$wpdb->prefix.'atulado_pacientes';
    $tablaProductos=$wpdb->prefix.'atulado_productos';
    $tablaUsuario=$wpdb->prefix.'users';
    $filtro=$wpdb->get_results("
        SELECT $tablaCanje.id AS idVale, $tablaPaciente.nombre AS nombrePaciente,$tablaPaciente.apellido AS apellidoPaciente,$tablaPaciente.numero_documento AS dpiPaciente, $tablaProductos.nombre AS nombreProducto, 
        $tablaCanje.no_facturas, $tablaCanje.cantidad_canjes,$tablaCanje.fecha, $tablaPaciente.informacion_paciente AS doctores,
        $tablaUsuario.ID AS idDependiente ,user_login,display_name, id_paciente   
        FROM $tablaCanje,$tablaPaciente,$tablaProductos,$tablaUsuario 
        where $tablaCanje.id_paciente=$tablaPaciente.id and $tablaCanje.id_farmacia=$tablaUsuario.ID 
        and $tablaCanje.id_producto=$tablaProductos.id ORDER BY $tablaCanje.id DESC");
}
?>

<link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.10.19/css/jquery.dataTables.min.css"/>
<link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/buttons/1.5.6/css/buttons.dataTables.min.css"/>
<div id="contenido_dashboard">
    <h1>Filtro</h1>
    <form action="<?php echo get_permalink(125) ?>" method="POST">
        <div class="form-row">
            <div class="form-group col-md-3">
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
            <div class="form-group col-md-3">
              <label for="inputAnos">Año</label>
              <select id="inputAnos" class="form-control" name="anos">
                    <option value="100" selected>Todos los años</option>
                    <option value="2019">2019</option>
                    <option value="2020">2020</option>
                    <option value="2021">2021</option>
                    <option value="2022">2022</option>
                    <option value="2023">2023</option>
                    <option value="2024">2024</option>
                    <option value="2025">2025</option>
                </select>
            </div>
            <div class="form-group col-md-3">
                <label for="inputFiltro">Cadena</label>
                <select id="inputFiltro" class="form-control" name="filtro">
                    <option value="999" selected>Todas</option>
                    <option value="1">Cruz Verde | Ahorro | Meykos</option>
                    <option value="2">Batres</option>
                    <option value="3">Galeno</option>
                    <option value="6">Fayco</option>
                    <option value="4">Lafage</option>
                </select>
            </div>
            <div class="form-group col-md-3">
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
    <?php if(@$_POST['filtro']==2){ ?>
    <h1>Compras registradas</h1>
    <?php }else {?>
    <h1>Canjes registrados</h1>
    <?php } ?>
    <div class="col-md-12">  
    <table id="example" class="display" style="width:100%">
        <thead>
            <tr>
                <td>Numero Vale</td>
                <td>Paciente</td>
                <td>DPI</td>
                <td>Cantidad Canjes</td>
                <td>Producto</td>
                <td>Factura</td>
                <td>Farmacia</td>
                <td>Cadena</td>
                <td>Fecha</td>
            </tr>
        </thead>
        <tbody>
        <?php 
             
             $i=1;
            if($filtro){
            foreach ($filtro as $producto) {

        ?>
            <tr>
                <td>00<?php echo $producto->idVale; ?></td>
                <td><?php echo $producto->nombrePaciente.' '.$producto->apellidoPaciente; ?></td>
                <td><?php echo $producto->dpiPaciente; ?></td>
                <td><?php echo $producto->cantidad_canjes; ?></td>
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
                
                
                <td><?php echo $producto->display_name; ?></td>
                <td>
                    <?php 
                    $idUsuario=$producto->idDependiente;
                    $id_farmacia=get_user_meta($idUsuario, 'id_farmacia',true);
                    if($id_farmacia==1){
                        echo 'Cruz Verde'; 
                    }elseif ($id_farmacia==2) {
                        echo 'Batres'; 
                    }elseif ($id_farmacia==4) {
                        echo 'Lafage'; 
                    }elseif ($id_farmacia==3) {
                        echo 'Galeno'; 
                    }elseif ($id_farmacia==6) {
                        echo 'FAYCO'; 
                    }else{
                        echo $id_farmacia; 
                    }
                    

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
                $i++;
            }
        }
            ?> 
        </tbody>
        <tfoot>
            <tr>
                <td>Numero Vale</td>
                <td>Paciente</td>
                <td>DPI</td>
                <td>Cantidad Canjes</td>
                <td>Producto</td>
                <td>Factura</td>
                <td>Farmacia</td>
                <td>Cadena</td>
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