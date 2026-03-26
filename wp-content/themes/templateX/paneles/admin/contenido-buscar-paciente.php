<?php 
global $wpdb;
if($_GET['id_paciente']){
    $idPaciente=$_GET['id_paciente'];
    //Actualizar tabla
    $tablaCanjes=$wpdb->prefix."atulado_pacientes";
    //Datos actualizar
    $actualizarCanje=([
        'verificado'=>                    0,
        'cantidad_canjes'=>     999
    ]);
      //Formato
    $formato=array('%d','%d');
      //Where
    $whereCanje=([
          'id'=>                      $idPaciente
    ]);
    $formatoWhere=array('%d');
      
    $actualizarCanje=$wpdb->update($tablaCanjes,$actualizarCanje,$whereCanje,$formato,$formatoWhere);
?>
<div class="alert alert-success" role="alert">
  Paciente activo
</div>
<?php 
}elseif($_GET['id_paciente_b']){
    $idPaciente=$_GET['id_paciente_b'];
    //Actualizar tabla
    $tablaCanjes=$wpdb->prefix."atulado_pacientes";
    //Datos actualizar
    $actualizarCanje=([
        'verificado'=>                    1,
        'cantidad_canjes'=>     0
    ]);
      //Formato
    $formato=array('%d','%d');
      //Where
    $whereCanje=([
          'id'=>                      $idPaciente
    ]);
    $formatoWhere=array('%d');
      
    $actualizarCanje=$wpdb->update($tablaCanjes,$actualizarCanje,$whereCanje,$formato,$formatoWhere);
    ?>
<div class="alert alert-danger" role="alert">
  Paciente bloqueado
</div>
<?php 
}elseif($_POST['dpi']){
    $dpi=sanitize_text_field($_POST['dpi']);
?>
<link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.10.19/css/jquery.dataTables.min.css"/>
<link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/buttons/1.5.6/css/buttons.dataTables.min.css"/>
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
                <td>DPI</td>
                <td>Dirección</td>
                <td>Correo</td>
                <td>Celular</td>
                <td>Estatus</td>
                <td>Accion</td>
            </tr>
        </thead>
        <tbody>
        <?php 
             $tablasPaciente=$wpdb->prefix.'atulado_pacientes';
             //$pacientes=$wpdb->get_results("SELECT * FROM $tablasPaciente WHERE YEAR( fecha_inscripcion ) = YEAR( CURDATE() ) ORDER BY id");
             $paciente=$wpdb->get_row("SELECT * FROM $tablasPaciente WHERE numero_documento LIKE '$dpi' ORDER BY id");
             $tablaProductos=$wpdb->prefix.'atulado_productos';
             $productosAtulado=$wpdb->get_results("SELECT * FROM $tablaProductos");
            foreach ($productosAtulado as $productoAtulado){
                $idProducto=$productoAtulado->id;
                $nombreProducto=$productoAtulado->nombre;
                $listadoProducto[$idProducto]=$nombreProducto;
            }
            

                
        ?>
            <tr>
                <td><?php echo $paciente->id; ?></td>
                <td><?php echo $paciente->nombre.' '.$paciente->apellido; ?></td>
                <?php
                    $informacionPaciente=json_decode($paciente->informacion_paciente);
                    $medicos=$informacionPaciente->medicos;
                    $medicamentos=$informacionPaciente->medicamento;
                    
                    echo '<td>';
                    if($medicos){
                        foreach($medicos as $index=>$medico){
                            if($index==0){
                                echo $medico;
                                            
                            }else{
                                echo ' / '.$medico;                                     
                            }
                        }
                    }
                    echo '</td>';
                    echo '<td>';
                    if($medicamentos){

                        foreach($medicamentos as $index=>$medicamento){
                            if($index==0){
                                echo $listadoProducto[$medicamento];
                                            
                            }else{
                                echo ' / '.$listadoProducto[$medicamento];                                     
                            }
                        }
                    }
                    echo '</td>';
                    
                ?>
                <td><?php echo $paciente->numero_documento; ?></td>
                <td><?php echo $paciente->direccion; ?></td>
                <td><?php echo $paciente->correo; ?></td>
                <td><?php echo $paciente->celular; ?></td>
                <td>
                    <?php 
                    if($paciente->verificado==0){
                        echo 'Activo';
                    }else{
                        echo 'Inactivo';
                    }
                    ?>
                </td>
                <td>
                    <a href="<?php echo get_permalink(345).'?operaciones='.$paciente->id; ?>"><i class="fas fa-folder-open"></i></a>

                    <?php
                     
                    if($paciente->verificado==0){
                    ?>
                        <a href="<?php echo get_permalink(345).'?id_paciente_b='.$paciente->id; ?>"><i class="fas fa-user-alt-slash"></i>
                    <?php 
                    }else{
                        ?>
                            <a href="<?php echo get_permalink(345).'?id_paciente='.$paciente->id; ?>"><i class="fas fa-user-check"></i>
                        <?php 
                    }
                    ?>
                    
                </td>
            </tr>
            <?php
            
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
        $('#example').DataTable({
            dom: 'Bfrtip',
            buttons: [
                'excel', 'pdf', 'print'
            ]
        });
    } );
    </script>
<?php 
}elseif($_GET['operaciones']){
?>

<?php
    $id_paciente=$_GET['operaciones'];
    if($id_paciente>0){
        $productosPrograma=$wpdb->get_results("SELECT * FROM ".$tablaProductos." ORDER BY nombre ASC");
        $p= array();
        foreach($productosPrograma as $x){
            $id_p=intval($x->id);
            $p[$id_p]=[
                'nombre'=>  $x->nombre,
                'tipo'=>    $x->condicion,
            ];
        }
        $tablaCanje=$wpdb->prefix.'atulado_canjes_admin';
        $tablaPaciente=$wpdb->prefix.'atulado_pacientes';
        $tablaProductos=$wpdb->prefix.'atulado_productos';
        $tablasUsuariosMeta=$wpdb->prefix.'usermeta';
        $tablaUsuario=$wpdb->prefix.'users';

        $tablasDepartamenteS=$wpdb->prefix.'atulado_sucursales_departamento';
        $tablasDepartamente=$wpdb->prefix.'atulado_departamentos';
        $tablasMuni=$wpdb->prefix.'atulado_municipio';
        $canjes=$wpdb->get_results(
            "SELECT 
            $tablaCanje.id AS idVale, $tablaPaciente.nombre AS nombrePaciente, $tablaProductos.nombre AS nombreProducto, 
            $tablaCanje.no_facturas, $tablaCanje.cantidad_canjes, $tablaCanje.id_producto,$tablaCanje.fecha, $tablaPaciente.informacion_paciente AS doctores,
            $tablaUsuario.ID AS idDependiente ,user_login,display_name, id_paciente,apellido,numero_documento, user_email  
            FROM 
            $tablaCanje,$tablaPaciente,$tablaProductos,$tablaUsuario 
            WHERE 
            $tablaCanje.id_paciente=$id_paciente AND $tablaCanje.id_paciente=$tablaPaciente.id and $tablaCanje.id_farmacia=$tablaUsuario.ID and 
            $tablaCanje.id_producto=$tablaProductos.id  
            ORDER BY $tablaCanje.id DESC");

        
        $tablaCanje=$wpdb->prefix.'atulado_canje';
        $tablasUsuarios=$wpdb->prefix.'users';
        $tablasProductos=$wpdb->prefix.'atulado_productos';
        $tablasPaciente=$wpdb->prefix.'atulado_pacientes';
        $tablasMeta=$wpdb->prefix.'usermeta';

        $tablasDepartamenteS=$wpdb->prefix.'atulado_sucursales_departamento';
        $tablasDepartamente=$wpdb->prefix.'atulado_departamentos';
        $tablasMuni=$wpdb->prefix.'atulado_municipio';
        $facturas=$wpdb->get_results(
            "SELECT 
            $tablaCanje.id, $tablasPaciente.nombre,apellido,direccion,correo,celular,fecha_inscripcion,fecha_nacimiento,numero_documento,display_name,no_factura,$tablaCanje.fecha,cantidad,
            $tablasProductos.nombre AS nombreProducto,activo,id_paciente,serie_factura, informacion_paciente, user_email  
            FROM 
            $tablaCanje,$tablasProductos,$tablasPaciente,$tablasUsuarios 
            WHERE  
            $tablaCanje.id_paciente=$id_paciente AND $tablasPaciente.id=$id_paciente AND $tablaCanje.id_producto=$tablasProductos.id
            AND $tablasUsuarios.id=$tablaCanje.id_dependiente  
            ORDER BY $tablaCanje.id ASC");

        $dep_mu=$wpdb->get_results(
            "SELECT 
             correo, $tablasDepartamente.nombre as nombreDepartamento, $tablasMuni.nombre as nombreMunicipio
            FROM 
            $tablasDepartamenteS,$tablasDepartamente,$tablasMuni
            WHERE  
            $tablasDepartamenteS.id_departamento=$tablasDepartamente.id and $tablasDepartamenteS.id_municipio=$tablasMuni.id
            ");
        
        foreach($dep_mu as $m){
            $correo_s=$m->correo;
            $infoS[$correo_s][0]=$m->nombreDepartamento;
            $infoS[$correo_s][1]=$m->nombreMunicipio;
        }
    }
?>
<link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.10.19/css/jquery.dataTables.min.css"/>
<link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/buttons/1.5.6/css/buttons.dataTables.min.css"/>
<div class="col-md-12">  
    
    <h1>Registro de facturas</h1>
    <table id="example2" class="display" style="width:100%">
        <thead>
            <tr>
                <td>ID</td>
                <td>Paciente</td>
                <td>DPI</td>
                <td>País</td>
                <td>Correo</td>
                <td>Celular</td>
                <td>Fecha_nacimiento</td>
                <td>Fecha_inscripcion</td>
                <td>Doctor</td>
                <td>Sucursal</td>
                <td>Departamento</td>
                <td>Municipio</td>
                <td>No. Factura</td>
                <td>Fecha Factura</td>
                <td>Cantidad</td>
                <td>Producto</td>
                <td>Status</td>
            </tr>
        </thead>
        <tbody>
        <?php              
            foreach ($facturas as $producto) {
        ?>
            <tr>
                <td><?php echo $producto->id; ?></td>
                <td><?php echo $producto->nombre.' '.$producto->apellido.'('.$producto->id_paciente.')'; ?></td>
                <td><?php echo $producto->numero_documento; ?></td>
                <td>Guatemala</td>
                <td><?php echo $producto->correo; ?></td>
                <td><?php echo $producto->celular; ?></td>
                <td><?php echo $producto->fecha_nacimiento; ?></td>
                <?php 
                    $fecha2 = $producto->fecha_inscripcion;
                    $fecha2 = new DateTime($fecha2);        
                    $newDate2 = $fecha2->format("d/m/Y");  
                ?>
                <td><?php echo $newDate2; ?></td>
                <?php
                    $informacionPaciente=json_decode($producto->informacion_paciente);
                    $medicos=$informacionPaciente->medicos;
                    $medicamentos=$informacionPaciente->medicamento;
                    
                    echo '<td>';
                    if($medicos){
                        foreach($medicos as $index=>$medico){
                            if($index==0){
                                echo $medico;
                                            
                            }else{
                                echo ' / '.$medico;                                     
                            }
                        }
                    }
                    echo '</td>';                    
                ?>

                <td><?php echo $producto->display_name; ?></td>
                <?php
                    if($infoS[$producto->user_email ]){
                ?>
                <td><?php echo $infoS[$producto->user_email ][0]?></td>
                <td><?php echo $infoS[$producto->user_email ][1]?></td>
                <?php
                    }else{
                ?>
                <td></td>
                <td></td>
                <?php

                    }
                ?>
                <td><?php echo $producto->serie_factura.$producto->no_factura; ?></td>
                <?php 
                    $fecha = $producto->fecha;
                    $fecha = new DateTime($fecha);        
                    $newDate = $fecha->format("d-m-Y");  
                ?>
                <td><?php echo $newDate; ?></td>
                <td><?php echo $producto->cantidad; ?></td>
                <td><?php echo $producto->nombreProducto; ?></td>
                <td><?php echo $producto->activo; ?> <span></span></td>
            </tr>
            <?php 
                }
            ?> 
        </tbody>
    </table>
    </div>
</div>
<div class="col-md-12">  
    <h1>Canjes</h1>
    <table id="example" class="display" style="width:100%">
        <thead>
            <tr>
                <td>Autorización</td>
                <td>Paciente</td>
                <td><?php echo $tipo_doc?></td>
                <td>Doctor</td>
                <td>Cantidad Canjes</td>
                <td>Producto</td>
                <td>Factura</td>
                
                <td>Sucursal</td>
                <td>Cadena</td>
                <td>Departamento</td>
                <td>Municipio</td>
                <td>Promoción</td>
                <td>Año</td>
                <td>Fecha</td>
            </tr>
        </thead>
        <tbody>
        <?php 
        if($canjes){
            foreach ($canjes as $producto) {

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
                    }elseif ($id_farmacia==25) {
                        echo 'BlueMedica'; 
                    }elseif ($id_farmacia==3) {
                        echo 'Galeno'; 
                    }elseif ($id_farmacia==6) {
                        echo 'FAYCO'; 
                    }elseif ($id_farmacia==8) {
                        echo 'FARMATODO'; 
                    }elseif ($id_farmacia==9) {
                        echo 'La Moderna'; 
                    }elseif ($id_farmacia==10) {
                        echo 'HERDEZ'; 
                    }elseif ($id_farmacia==11) {
                        echo 'FarmaCosto'; 
                    }elseif ($id_farmacia==13) {
                        echo 'Farmacia Profesional'; 
                    }elseif ($id_farmacia==14) {
                        echo 'Farmacia Acevedo'; 
                    }elseif ($id_farmacia==15) {
                        echo 'Farmacia San Jose'; 
                    }elseif ($id_farmacia==16) {
                        echo 'Farmacia Medina'; 
                    }elseif ($id_farmacia==17) {
                        echo 'Farmacia Super'; 
                    }elseif ($id_farmacia==21) {
                        echo 'FarmaDescuento'; 
                    }elseif ($id_farmacia==22) {
                        echo 'EMFAMA'; 
                    }elseif ($id_farmacia==23) {
                        echo 'ASCAVI'; 
                    }elseif ($id_farmacia==24) {
                        echo 'Kairos'; 
                    }elseif ($id_farmacia==1000) {
                        echo 'ASCAVI'; 
                    }else{
                        echo $id_farmacia; 
                    }
                    

                    ?>  
                </td>
                <?php
                    if($infoS[$producto->user_email ]){
                ?>
                <td><?php echo $infoS[$producto->user_email ][0]?></td>
                <td><?php echo $infoS[$producto->user_email ][1]?></td>
                <?php
                    }else{
                ?>
                <td></td>
                <td></td>
                <?php

                    }
                ?>
                
                <td>
                    
                    <?php 
                    if($p[$producto->id_producto]['tipo']==1){
                        echo '1+1';
                    }else{
                        echo $p[$producto->id_producto]['tipo'].'+1';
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
            }else{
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
        $('#example').DataTable({
            dom: 'Bfrtip',
            buttons: [
                {
                    enabled: false
                }
                
            ],
            "searching": false,
            "bPaginate": false
        });
        $('#example2').DataTable({
            dom: 'Bfrtip',
            buttons: [
                {
                    enabled: false
                }
                
            ],
            "searching": false,
            "bPaginate": false
        });
    } );
</script>


<?php 
}else{
?>
<div id="contenido_dashboard">
    <h1>Buscar paciente</h1>
    <div class="col-md-12">
        <form method='POST'>
            <div class="form-group row">
                <label for="inputPassword" class="col-sm-2 col-form-label">DPI</label>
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
