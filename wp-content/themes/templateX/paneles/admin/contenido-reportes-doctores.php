<?php 
//Cargar los paises
global $wpdb;

$tablaCanjes=$wpdb->prefix.'atulado_canje';
$tablaPacientes=$wpdb->prefix.'atulado_pacientes';
$tablaProductos=$wpdb->prefix.'atulado_productos';
$tablaDoctores=$wpdb->prefix.'atulado_doctores';

$pacientes=$wpdb->get_results(
	"SELECT * 
	FROM $tablaPacientes,$tablaCanjes 
	WHERE $tablaPacientes.id=$tablaCanjes.id_paciente and $tablaPacientes.informacion_paciente!='null' ");

$productosAtulado=$wpdb->get_results("SELECT * FROM $tablaProductos");
foreach ($productosAtulado as $productoAtulado){
	$idProducto=$productoAtulado->id;
	$nombreProducto=$productoAtulado->nombre;
	$listadoProducto[$idProducto]=$nombreProducto;
}

foreach ($pacientes as $paciente) {
	$informacionPaciente=json_decode($paciente->informacion_paciente);
	$medicos=$informacionPaciente->medicos;
	foreach($medicos as $medico){
		if($medico){
			$buscarDoctor=$pacientes=$wpdb->get_row("SELECT * FROM $tablaDoctores WHERE nombre LIKE '$medico'");
			
			$nombreDoctor=$buscarDoctor->nombre;
			if(!$nombreDoctor){
				$nombreDoctor=$medico;
			}
			$doctoresActivos[$buscarDoctor->id]=[
				'id'=>$buscarDoctor->id,
				'doctor'=>$nombreDoctor,
				'id'=>$paciente->id
			];
		}
	}
}

?>
<link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.10.19/css/jquery.dataTables.min.css"/>
<link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/buttons/1.5.6/css/buttons.dataTables.min.css"/>
<div id="contenido_dashboard">
	<h1>DOCTORES</h1>
    <div id="infoFarmacias" class="row">
    	<div class="col-md-12">
	    	<table id="contenedorFarmacias" class="table table-striped">
			  <thead>
			    <tr>
			      <th scope="col">#</th>
			      <th scope="col">Doctor</th>
			    </tr>
			  </thead>
			  <tbody id="contenedorInfoFarmacias">

			   	<?php 
			   	$i=1;
			   	foreach ($doctoresActivos as $doctor) {
					
			  ?>
				<tr>
			      <th scope="row"><?php echo $i; ?></th>
			      <td><?php echo $doctor['doctor'];?></td>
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