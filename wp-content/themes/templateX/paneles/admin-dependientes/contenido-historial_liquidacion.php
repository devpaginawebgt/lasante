<?php 
global $wpdb;
$tablaAutoriazaciones=$wpdb->prefix.'atulado_admin_liquidacion';
$tablaCanje=$wpdb->prefix.'atulado_canjes_admin';
$tablaPaciente=$wpdb->prefix.'atulado_pacientes';
$tablaProductos=$wpdb->prefix.'atulado_productos';
$tablasUsuariosMeta=$wpdb->prefix.'usermeta';
$tablaUsuario=$wpdb->prefix.'users';

$idUsuario=get_current_user_id();


if($_GET['lote']){
    $idLote=$_GET['lote'];
    //Verificar lote
    $autorizaciones=$wpdb->get_row("SELECT * FROM $tablaAutoriazaciones WHERE  id= $idLote");
    if($autorizaciones->id_dependiente!=$idUsuario){
        exit('Registro no permitido');
    }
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

    
}elseif($_GET['resumen']){
    $idLote=$_GET['resumen'];
    $autorizaciones=$wpdb->get_row("SELECT * FROM $tablaAutoriazaciones WHERE  id= $idLote");
    if($autorizaciones->id_dependiente!=$idUsuario){
        exit('Registro no permitido');
    }
    $idUsuario=get_current_user_id();
    $user_info = get_userdata($idUsuario);

    $htmlTabla='<h1>Liquidación '.$user_info->user_firstname.' #'.$idLote.'</h1>';
    $htmlTabla.='<table class="table table-bordered" style="width: 100%;margin-bottom: 1rem;">';
    $htmlTabla.='<thead><tr>';
    $htmlTabla.='<th style="border: 1px solid #dee2e6;" scope="col">#</th>';
    $htmlTabla.='<th style="border: 1px solid #dee2e6;" scope="col">Fecha</th>';
    $htmlTabla.='<th style="border: 1px solid #dee2e6;" scope="col">Lote</th>';
    $htmlTabla.='<th style="border: 1px solid #dee2e6;" scope="col">Producto</th>';
    $htmlTabla.='<th style="border: 1px solid #dee2e6;" scope="col">Cantidad</th>';
    $htmlTabla.='</tr></thead>';
    $total=0;
    $ii=1;
    $filtroCantidad=$wpdb->get_results("
            SELECT SUM($tablaCanje.cantidad_canjes) as cantidadProducto,$tablaCanje.id_producto, $tablaProductos.nombre
            FROM $tablaCanje, $tablaProductos
            WHERE $tablaCanje.id_lote=$idLote and $tablaCanje.id_producto=$tablaProductos.id 
            GROUP BY $tablaCanje.id_producto
        ");
    $total=0;
    $htmlTabla.='<tbody>';
    foreach($filtroCantidad as $titulo){
        $htmlTabla.='<tr><td style="border: 1px solid #dee2e6;">'.$ii.'</td>';
        $htmlTabla.='<td style="border: 1px solid #dee2e6;">'.date("d-m-Y").'</td>';
        $htmlTabla.='<td style="border: 1px solid #dee2e6;">'.$idLote.'</td>';
        $htmlTabla.='<td style="border: 1px solid #dee2e6;">'.$titulo->nombre.'</td>';
        $htmlTabla.='<td style="border: 1px solid #dee2e6;">'.$titulo->cantidadProducto.'</td></tr>';
        $total+=(int)$titulo->cantidadProducto;
        $ii++;
    }
    $htmlTabla.='<tr class="table-primary"><td style="border: 1px solid #dee2e6;" colspan="4">Total</td><td style="border: 1px solid #dee2e6;">'.$total.'</td></tr>';
    $htmlTabla.='</tbody>';   
}elseif($_GET['correo']){
    $idLote=$_GET['correo'];
    $autorizaciones=$wpdb->get_row("SELECT * FROM $tablaAutoriazaciones WHERE  id= $idLote");
    if($autorizaciones->id_dependiente!=$idUsuario){
        exit('Registro no permitido');
    }
    $idUsuario=get_current_user_id();
    $user_info = get_userdata($idUsuario);

    $htmlTabla='<h1>Liquidación '.$user_info->user_firstname.' #'.$idLote.'</h1>';
    $htmlTabla.='<table class="table table-bordered" style="width: 100%;margin-bottom: 1rem;">';
    $htmlTabla.='<thead><tr>';
    $htmlTabla.='<th style="border: 1px solid #dee2e6;" scope="col">#</th>';
    $htmlTabla.='<th style="border: 1px solid #dee2e6;" scope="col">Fecha</th>';
    $htmlTabla.='<th style="border: 1px solid #dee2e6;" scope="col">Lote</th>';
    $htmlTabla.='<th style="border: 1px solid #dee2e6;" scope="col">Producto</th>';
    $htmlTabla.='<th style="border: 1px solid #dee2e6;" scope="col">Cantidad</th>';
    $htmlTabla.='</tr></thead>';
    $total=0;
    $ii=1;
    $filtroCantidad=$wpdb->get_results("
            SELECT SUM($tablaCanje.cantidad_canjes) as cantidadProducto,$tablaCanje.id_producto, $tablaProductos.nombre
            FROM $tablaCanje, $tablaProductos
            WHERE $tablaCanje.id_lote=$idLote and $tablaCanje.id_producto=$tablaProductos.id 
            GROUP BY $tablaCanje.id_producto
        ");
    $total=0;
    $htmlTabla.='<tbody>';
    foreach($filtroCantidad as $titulo){
        $htmlTabla.='<tr><td style="border: 1px solid #dee2e6;">'.$ii.'</td>';
        $htmlTabla.='<td style="border: 1px solid #dee2e6;">'.date("d-m-Y").'</td>';
        $htmlTabla.='<td style="border: 1px solid #dee2e6;">'.$idLote.'</td>';
        $htmlTabla.='<td style="border: 1px solid #dee2e6;">'.$titulo->nombre.'</td>';
        $htmlTabla.='<td style="border: 1px solid #dee2e6;">'.$titulo->cantidadProducto.'</td></tr>';
        $total+=(int)$titulo->cantidadProducto;
        $ii++;
    }
    $htmlTabla.='<tr class="table-primary"><td style="border: 1px solid #dee2e6;" colspan="4">Total</td><td style="border: 1px solid #dee2e6;">'.$total.'</td></tr>';
    $htmlTabla.='</tbody>';  
    
    //$to[] = $user_info->user_email;
//
    //if($id_farmacia>=500 and $id_farmacia<600){
    //        $to[] = 'gustavo.sandoval@lasante.com.co';
    //        $to[] = 'claudia.Mencos@lasante.com.co';
    //        $to[] = 'fernanda.torres@lasante.com.co';
    //}
    //$to[] = 'vgonzalez@lab-lafage.com';
    //$to[] = 'gaguilar@lab-lafage.com';
    //
    //$subject = 'La Santé - Liquidación '.$user_info->user_firstname.' #'.$guardarBDLiquidacion;
    //$body= $htmlTabla.$enviarErrores;
    //$headers = array('Content-Type: text/html; charset=UTF-8');
    //$enviarCorreo=wp_mail( $to, $subject, $body, $headers );

    $to[] = $user_info->user_email;
            
    $to[] = 'gustavo.sandoval@lasante.com.co';
    $to[] = 'kimberly.hernandez@lasante.com.co';
    // $to[] = 'fernanda.torres@lasante.com.co';

    $subject = 'La Santé - Liquidación '.$user_info->user_firstname.' #'.$guardarBDLiquidacion;
    $body= $htmlTabla.$enviarErrores;
    $headers = array('Content-Type: text/html; charset=UTF-8');
    $enviarCorreo=wp_mail( $to, $subject, $body, $headers );
    

    if($enviarCorreo){
?>
        <div class="alert alert-success" role="alert">
        Correo enviado correctamente
        </div>
<?php
    }else{
?>
        <div class="alert alert-warning" role="alert">
        Error en el envío del correo
        </div>
<?php  
    }
    exit();
}else{
    $autorizaciones=$wpdb->get_results("
                                            SELECT * 
                                            FROM $tablaAutoriazaciones,$tablaUsuario 
                                            WHERE  $tablaAutoriazaciones.id_dependiente=$idUsuario and $tablaAutoriazaciones.id_dependiente=$tablaUsuario.ID 
                                            ORDER BY $tablaAutoriazaciones.id DESC");
}

?>
<style>
    .linkAccion{
        margin-left: 10px;
    }
</style>
<link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.10.19/css/jquery.dataTables.min.css"/>
<link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/buttons/1.5.6/css/buttons.dataTables.min.css"/>
<?php
if(!$_GET['lote'] && !$_GET['resumen']){
?>
<div id="contenido_dashboard">
    <h1>AUTORIZACIONES REALIZADAS</h1>

    <div class="col-md-12">  
    <table id="example" class="display" style="width:100%">
        <thead>
            <tr>
                <td>#</td>
                <td>Lote</td>
                <td>Usuario</td>
                <td>Correo</td>
                <td>Fecha</td>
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
                    <a class="linkAccion" href="<?php echo get_permalink(192).'?lote='.$autorizacion->id ?>" title="Ver más"><i class="fas fa-list"></i></a> 
                    <a class="linkAccion" href="<?php echo get_permalink(192).'?resumen='.$autorizacion->id ?>" title="Resumen"><i class="fas fa-clipboard-check"></i></a> 
                    <a class="linkAccion" href="<?php echo get_permalink(192).'?correo='.$autorizacion->id ?>" title="Enviar correo"><i class="far fa-envelope"></i></a>  
                </td>
            </tr>
            <?php 
                $i++;
            }
            ?> 
        </tbody>
    </table>
    </div>
</div>
<?php
}elseif($_GET['resumen']){
    echo $htmlTabla;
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