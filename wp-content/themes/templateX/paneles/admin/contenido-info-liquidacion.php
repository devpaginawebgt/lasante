<?php 
global $wpdb;
if($_POST){
    require_once( ABSPATH . 'wp-admin/includes/image.php' );
    require_once( ABSPATH . 'wp-admin/includes/file.php' );
    require_once( ABSPATH . 'wp-admin/includes/media.php' );
    if($_GET['lote']){
        $idPage = get_the_ID();
        $lote='imagen'.'_'.$_GET['lote'];
        //$target = get_template_directory_uri().'/liquidaciones/'.basename($_FILES['myfile']['name']);
        
        $numero_imagenes=count($_FILES['archivo']['name']);
        $files = $_FILES["archivo"]; 
        foreach ($files['name'] as $key => $value) {
            if($value){
                $file = array(
                    'name' => $files['name'][$key],
                    'type' => $files['type'][$key],
                    'tmp_name' => $files['tmp_name'][$key],
                    'size' => $files['size'][$key],
                    'error' => $files['error'][$key],
                );
                $_FILES = array ("my_file_upload" => $file); 
                
                $attachment_id = media_handle_upload('my_file_upload', 0);
                $nombre_tabla=$wpdb->prefix.'atulado_info_liquidacion';
                $paciente=([
                    'id_liquidacion'=>				absint($_GET['lote']),
                    'id_imagen'=>			        $attachment_id,
                    'observacion'=>				    sanitize_text_field($_POST['observaciones']),
                ]);
                $formato=array('%d','%d','%s');
                //Insertar al paciente
                $insertar2=$wpdb->insert($nombre_tabla,$paciente,$formato);
            }
            
        }
        $tablaCanjes=$wpdb->prefix."atulado_admin_liquidacion";
        //Datos actualizar
        $actualizarCanje=([
            'estatus'=>     1
        ]);
        //Formato
        $formato=array('%d');
        //Where
        $whereCanje=([
            'id'=>                      $_GET['lote']
        ]);
        $formatoWhere=array('%d');
        
        $actualizarCanje=$wpdb->update($tablaCanjes,$actualizarCanje,$whereCanje,$formato,$formatoWhere);
    }elseif($_GET['lote2']){
        
    }
?>
<div class="alert alert-success" role="alert">
  Información ingresada correctamente!
</div>
<?php
        exit();
    
}
?>
<link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.10.19/css/jquery.dataTables.min.css"/>
<link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/buttons/1.5.6/css/buttons.dataTables.min.css"/>

<div id="contenido_dashboard">
    <h1>INFORMACIÓN DE LIQUIDACIÓN</h1>
    <form action="#" method="post" enctype="multipart/form-data">


    <form action="" method="post" enctype="multipart/form-data">
        <div class="form-group">
            <label>Buscar archivo</label>
            <br>
            <input type="file" class="form-control" name="archivo[]" accept="image/png, image/gif, image/jpeg, application/pdf" multiple="multiple"/>
        </div>
        <div class="form-group">
            <label for="exampleInputPassword1">Observaciones</label>
            <textarea name="observaciones" id="observaciones" cols="10" rows="3"></textarea>
        </div>    
        <button type="submit" class="btn btn-primary">Liquidar</button>
    </form>



    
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
        $('#example').DataTable({
            dom: 'Bfrtip',
            buttons: [
                'excel', 'pdf', 'print'
            ]
        });
    } );
</script>