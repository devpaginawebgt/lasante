<?php 
global $wpdb;
$doctores=$wpdb->get_results("
					SELECT * FROM ".$wpdb->prefix."users 
					where id>=11 ORDER BY display_name ASC"
					);

?>
<div id="contenido_dashboard">
    <h1>Dependientes</h1>	

    <div id="infoDoctores" class="row">
    	<div class="col-md-12">
    		<button id="agregarDoctor" type="button" class="btn btn-primary"><span id="spinnerAgregarDoctor" class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>Agregar Dependientes</button>
    	</div>
    	<div class="col-md-12">
	    	<div id="alertaDoctores" class="alert alert-primary" role="alert">
			  
			</div>
			<div id="cargandoTabla" class="justify-content-center">
			  	<div class="spinner-grow text-primary" role="status">
			  		<span class="sr-only">Loading...</span>
				</div>
				<div class="spinner-grow text-primary" role="status">
			  		<span class="sr-only">Loading...</span>
				</div>
				<div class="spinner-grow text-primary" role="status">
			  		<span class="sr-only">Loading...</span>
				</div>
			</div>
	    	<table id="contenedorDoctores" class="table table-striped">
			  <thead>
			    <tr>
			      <th scope="col">#</th>
			      <th scope="col">Nombre</th>
			      <th scope="col">Opciones</th>
			    </tr>
			  </thead>
			  <tbody id="contenedorInfoDoc">
			  <?php 
			  $i=1;
			  //var_dump($doctores);
			  foreach ($doctores as $doctor) {
			  	$nuevaFila="<tr id=f".$doctor->ID.">";
				$nuevaFila.="<th scope='row'>".($i)."</th>";
				$nuevaFila.="<td><input id='d".$doctor->ID."' type='text' value='".$doctor->display_name."' /></td>";
				$nuevaFila.="<td class='iconosHerramientas'><a href='#' class='editarDoc' data-id='".$doctor->ID."'><i class='far fa-save'></i></a>";
				$nuevaFila.="<a href='#' class='eliminarDoc' data-id='".$doctor->ID."'><i class='far fa-trash-alt'></i>";
				$nuevaFila.="</a>";
				$nuevaFila.="</td></tr>";
				echo $nuevaFila;
				$i++;	
			  }
			  ?>
			  </tbody>
			</table>
		</div>
    </div>
    
</div>

