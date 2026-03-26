<?php 
global $wpdb;
global $seconddb;

$tablaAutoriazaciones=$wpdb->prefix.'atulado_admin_liquidacion';
$tablaCanje=$wpdb->prefix.'atulado_canjes_admin';
$tablaPaciente=$wpdb->prefix.'atulado_pacientes';
$tablaProductos=$wpdb->prefix.'atulado_productos';
$tablasUsuariosMeta=$wpdb->prefix.'usermeta';
$tablaUsuario=$wpdb->prefix.'users';
$nombre_tabla_info_liquidacion2=$wpdb->prefix.'atulado_info_liquidacion';

$tablaAutoriazaciones2='crm_atulado_admin_liquidacion';
$tablaUsuario2='crm_users';
$tablasUsuariosMeta2='crm_usermeta';
$id_pais=4; 
if($_GET['lote']){
    $idLote=$_GET['lote'];
    if($idLote[0]=='N'){
        $idLote=str_replace('N','',$_GET['lote']);
        $tablaAutoriazaciones='crm_atulado_admin_liquidacion';
        $tablaCanje='crm_atulado_canjes_admin';
        $tablaPaciente='crm_atulado_pacientes';
        $tablaProductos='crm_atulado_productos';
        $tablasUsuariosMeta='crm_usermeta';
        $tablaUsuario='crm_users';
        $nombre_tabla_info_liquidacion='crm_atulado_info_liquidacion';

        $autorizaciones=$seconddb->get_results(
            "SELECT 
            $tablaCanje.id AS idVale, $tablaPaciente.nombre AS nombrePaciente, $tablaProductos.nombre AS nombreProducto, 
            $tablaCanje.no_facturas, $tablaCanje.cantidad_canjes,$tablaCanje.fecha, $tablaPaciente.informacion_paciente AS doctores,
            $tablaUsuario.ID AS idDependiente ,user_login,display_name, $tablaCanje.id_paciente,$tablaPaciente.apellido,numero_documento, $tablaCanje.liquidado
            FROM 
            $tablaCanje,$tablaPaciente,$tablaProductos,$tablaUsuario
            WHERE 
            $tablaCanje.id_lote=$idLote and $tablaCanje.id_paciente=$tablaPaciente.id and 
            $tablaCanje.id_farmacia=$tablaUsuario.ID and $tablaCanje.id_producto=$tablaProductos.id  
            ORDER BY $tablaCanje.id DESC");
    }else{
        $autorizaciones=$wpdb->get_results(
            "SELECT 
            $tablaCanje.id AS idVale, $tablaPaciente.nombre AS nombrePaciente, $tablaProductos.nombre AS nombreProducto, 
            $tablaCanje.no_facturas, $tablaCanje.cantidad_canjes,$tablaCanje.fecha, $tablaPaciente.informacion_paciente AS doctores,
            $tablaUsuario.ID AS idDependiente ,user_login,display_name, $tablaCanje.id_paciente,$tablaPaciente.apellido,numero_documento, $tablaCanje.liquidado
            FROM 
            $tablaCanje,$tablaPaciente,$tablaProductos,$tablaUsuario 
            WHERE 
            $tablaCanje.id_lote=$idLote and $tablaCanje.id_paciente=$tablaPaciente.id and 
            $tablaCanje.id_farmacia=$tablaUsuario.ID and $tablaCanje.id_producto=$tablaProductos.id 
            ORDER BY $tablaCanje.id DESC");
    }
    

    
}else{
    $autorizaciones=$wpdb->get_results("
                                SELECT * 
                                FROM $tablaAutoriazaciones,$tablaUsuario, $tablasUsuariosMeta  
                                WHERE  
                                    $tablaAutoriazaciones.id_dependiente=$tablaUsuario.ID and $tablasUsuariosMeta.user_id=$tablaUsuario.ID and $tablasUsuariosMeta.meta_key='id_pais' 
                                    and $tablasUsuariosMeta.meta_value=$id_pais 
                                ORDER BY $tablaAutoriazaciones.id DESC");
    $autorizaciones2=$seconddb->get_results("
            SELECT * 
            FROM $tablaAutoriazaciones2,$tablaUsuario2, $tablasUsuariosMeta2  
            WHERE  
                $tablaAutoriazaciones2.id_dependiente=$tablaUsuario2.ID and $tablasUsuariosMeta2.user_id=$tablaUsuario2.ID and $tablasUsuariosMeta2.meta_key='id_pais' and $tablasUsuariosMeta2.meta_value=4 
            ORDER BY $tablaAutoriazaciones2.id DESC");
}

?>
<link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.10.19/css/jquery.dataTables.min.css"/>
<link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/buttons/1.5.6/css/buttons.dataTables.min.css"/>
<?php
if(!$_GET['lote']){
?>
<div id="contenido_dashboard">
    <h1>AUTORIZACIONES REALIZADAS::</h1>

    <div class="col-md-12">  
    <table id="example" class="display" style="width:100%">
        <thead>
            <tr>
                <td>#</td>
                <td>Lote</td>
                <td>Usuario</td>
                <td>Correo</td>
                <td>Fecha</td>
                <td>Referencias</td>
                <td>Comentario</td>
                <td>Acciones</td>
            </tr>
        </thead>
        <tbody>
        <?php 
            $i=1;
            foreach ($autorizaciones as $autorizacion) {
        ?>
            <tr>
                <td><?php echo $i; ?></td>
                <td><?php echo $autorizacion->id; ?></td>
                <td><?php echo $autorizacion->display_name; ?></td>
                <td><?php echo $autorizacion->user_email; ?></td>
                <?php 
                    $fecha = $autorizacion->fecha;
                    $fecha = new DateTime($fecha);        
                    $newDate = $fecha->format("d-m-Y");  
                ?>
                <td><?php echo $newDate; ?></td>
                <td>
                    <?php 
                        $archivos=$wpdb->get_results("
                            SELECT * 
                            FROM $nombre_tabla_info_liquidacion2 
                            WHERE  $nombre_tabla_info_liquidacion2.id_liquidacion=$autorizacion->id
                            ");
                        $comentario='';
                        foreach($archivos as $x){
                            $comentario=$x->observacion;
                    ?>
                        <a href="<?php echo wp_get_attachment_url( $x->id_imagen );?>" target="_blank"><i class="fas fa-file-pdf"></i></a>
                    <?php
                        }
                            
                    ?>
                </td>
                <td>
                    <?php echo $comentario;?>  
                </td>
                <td>
                    <a href="<?php echo get_permalink(183).'?lote='.$autorizacion->id ?>" title="Ver más"><i class="fas fa-list"></i></a>
                    <a href="<?php echo get_permalink(262).'?lote='.$autorizacion->id ?>" title="Ver más"><i class="fas fa-upload"></i></a>
                </td>
            </tr>
            <?php 
                $i++;
            }
            ?> 
            <?php 
            $i=1;
            foreach ($autorizaciones2 as $autorizacion) {
        ?>
            <tr>
                <td><?php echo $i; ?></td>
                <td><?php echo $autorizacion->id; ?></td>
                <td><?php echo $autorizacion->display_name; ?></td>
                <td><?php echo $autorizacion->user_email; ?></td>
                <?php 
                    $fecha = $autorizacion->fecha;
                    $fecha = new DateTime($fecha);        
                    $newDate = $fecha->format("d-m-Y");  
                ?>
                <td><?php echo $newDate; ?></td>
                <td>
                    <?php 
                        $archivos=$wpdb->get_results("
                            SELECT * 
                            FROM $nombre_tabla_info_liquidacion2 
                            WHERE  $nombre_tabla_info_liquidacion2.id_liquidacion=$autorizacion->id
                            ");
                        $comentario='';
                        foreach($archivos as $x){
                            $comentario=$x->observacion;
                    ?>
                        <a href="<?php echo wp_get_attachment_url( $x->id_imagen );?>" target="_blank"><i class="fas fa-file-pdf"></i></a>
                    <?php
                        }
                            
                    ?>
                </td>
                <td>
                    <?php echo $comentario;?>  
                </td>
                <td>
                    <a href="<?php echo get_permalink(183).'?lote=N'.$autorizacion->id ?>" title="Ver más"><i class="fas fa-list"></i></a>
                    <a href="<?php echo get_permalink(262).'?lote='.$autorizacion->id ?>" title="Ver más"><i class="fas fa-upload"></i></a>
                </td>
            </tr>
            <?php 
                $i++;
            }
            ?> 
        </tbody>
        <tfoot>
            <tr>
                <td>Lote</td>
                <td>Cadena</td>
                <td>Correo</td>
                <td>Fecha</td>
                <td>Acciones</td>
            </tr>
        </tfoot>
    </table>
    </div>
</div>
<?php
}else{

?>  
<div id="contenido_dashboard">
    <h1>CANJES REGRISTADOS</h1>
    <div class="col-md-12">  
    <table id="example" class="display" style="width:100%">
        <thead>
            <tr>
                <td>Autorización</td>
                <td>Paciente</td>
                <td>DPI</td>
                <td>Producto</td>
                <td>Factura</td>
                <td>Cantidad Canjes</td>
                <td>Farmacia</td>
                <td>Cadena</td>
                <td>Estatus</td>
                <td>Año</td>
                <td>Fecha</td>
            </tr>
        </thead>
        <tbody>
        <?php 
            foreach ($autorizaciones as $producto) {

        ?>
            <tr>
                <td>0<?php echo $producto->idVale; ?></td>
                <td><?php echo $producto->nombrePaciente.' '.$producto->apellido.'('.$producto->id_paciente.')'; ?></td>
                <td><?php echo $producto->numero_documento; ?></td>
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
                    }elseif ($id_farmacia==7) {
                        echo 'FarmaciaTodo'; 
                    }elseif ($id_farmacia==8) {
                        echo 'FarmaciaTodo'; 
                    }elseif ($id_farmacia==9) {
                        echo 'La moderna'; 
                    }else{
                        echo $id_farmacia; 
                    }
                    

                    ?>        
                </td>
                <td><?php echo $producto->liquidado; ?></td>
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
            ?> 
        </tbody>
    </table>
    </div>
</div>
<?php 
}
?>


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
        $('#example').DataTable({
            dom: 'Bfrtip',
            buttons: [
                'excel', 'pdf', 'print'
            ]
        });
    } );
</script>