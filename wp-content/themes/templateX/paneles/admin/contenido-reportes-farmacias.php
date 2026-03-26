<?php 
//Cargar los paises
global $wpdb;

$tablaCanjes=$wpdb->prefix.'atulado_canje';
$tablaPacientes=$wpdb->prefix.'atulado_pacientes';
$tablaProductos=$wpdb->prefix.'atulado_productos';
$tablaUsuarios=$wpdb->prefix.'users';

$farmacias2=$wpdb->get_results(
	"SELECT *  
	FROM $tablaCanjes  
	INNER JOIN $tablaUsuarios
	ON $tablaCanjes.id_dependiente=$tablaUsuarios.ID
	GROUP BY id_dependiente
	");

?>
<link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.10.19/css/jquery.dataTables.min.css"/>
<link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/buttons/1.5.6/css/buttons.dataTables.min.css"/>
<div id="contenido_dashboard">
	<h1>FARMACIAS</h1>
    <div id="infoFarmacias" class="row">
    	<div class="col-md-12">
	    	<table id="contenedorFarmacias" class="table table-striped">
			  <thead>
			    <tr>
			      <th scope="col">#</th>
				  <th scope="col">Farmacia</th>
				  <th scope="col">Cadena</th>
			    </tr>
			  </thead>
			  <tbody id="contenedorInfoFarmacias">

			   	<?php 
			   	$i=1;
			   	foreach ($farmacias2 as $farmacia) {
					$id_farmacia=get_user_meta($farmacia->ID, 'id_farmacia',true);	
			  ?>
				<tr>
			      <th scope="row"><?php echo $i; ?></th>
				  <td><?php echo $farmacia->display_name;?></td>
				  <td>
				  <?php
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

			    </tr>
			  <?php
			  		$i++;
			   	} ?>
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
        $('#contenedorFarmacias').DataTable({
            dom: 'Bfrtip',
            buttons: [
                'excel', 'pdf', 'print'
            ]
        });
    } );
    </script>