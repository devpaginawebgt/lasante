<?php 
global $wpdb;
$buscar_doctor='A%';
$doctores=$wpdb->get_results($wpdb->prepare("
					SELECT * FROM ".$wpdb->prefix."atulado_doctores 
					where nombre LIKE %s ORDER BY nombre ASC",
					$buscar_doctor
				));

?>
<div id="contenido_dashboard">
    <h1>Doctores</h1>

		<div class="row">
			<div class="col-md-12 directorio">
				<p>Seleccione el apellido del doctor para editarlo.</p>
				<?php wp_nonce_field(get_permalink()); ?>
				<a class="abecedario activo" href="#" title="A">a</a>- 
				<a class="abecedario" href="#" title="B">b</a>- 
				<a class="abecedario" href="#" title="C">c</a>- 
				<a class="abecedario" href="#" title="D">d</a>- 
				<a class="abecedario" href="#" title="E">e</a>- 
				<a class="abecedario" href="#" title="F">f</a>- 
				<a class="abecedario" href="#" title="G">g</a>- 
				<a class="abecedario" href="#" title="H">h</a>- 
				<a class="abecedario" href="#" title="I">i</a>- 
				<a class="abecedario" href="#" title="J">j</a>- 
				<a class="abecedario" href="#" title="K">k</a>- 
				<a class="abecedario" href="#" title="L">l</a>- 
				<a class="abecedario" href="#" title="M">m</a>- 
				<a class="abecedario" href="#" title="N">n</a>- 
				<a class="abecedario" href="#" title="Ñ">ñ</a>- 
				<a class="abecedario" href="#" title="O">o</a>- 
				<a class="abecedario" href="#" title="P">p</a>- 
				<a class="abecedario" href="#" title="Q">q</a>- 
				<a class="abecedario" href="#" title="R">r</a>- 
				<a class="abecedario" href="#" title="S">s</a>- 
				<a class="abecedario" href="#" title="T">t</a>- 
				<a class="abecedario" href="#" title="U">u</a>- 
				<a class="abecedario" href="#" title="V">v</a>- 
				<a class="abecedario" href="#" title="W">w</a>- 
				<a class="abecedario" href="#" title="X">x</a>- 
				<a class="abecedario" href="#" title="Y">y</a>- 
				<a class="abecedario" href="#" title="Z">z</a>
			</div>
		</div>
	

    <div id="infoDoctores" class="row">
    	<div class="col-md-12">
    		<button id="agregarDoctor" type="button" class="btn btn-primary"><span id="spinnerAgregarDoctor" class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>Agregar Doctor</button>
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
			  	$nuevaFila="<tr id=f".$doctor->id.">";
				$nuevaFila.="<th scope='row'>".($i)."</th>";
				$nuevaFila.="<td><input id='d".$doctor->id."' type='text' value='".$doctor->nombre."' /></td>";
				$nuevaFila.="<td class='iconosHerramientas'><a href='#' class='editarDoc' data-id='".$doctor->id."'><i class='far fa-save'></i></a>";
				$nuevaFila.="<a href='#' class='eliminarDoc' data-id='".$doctor->id."'><i class='far fa-trash-alt'></i>";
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