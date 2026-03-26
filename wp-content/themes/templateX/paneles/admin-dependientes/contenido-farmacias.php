<?php 
//Cargar los paises
global $wpdb;
$tablaCadenas=$wpdb->prefix.'atulado_cadena';
$cadenas=$wpdb->get_results("SELECT * FROM ".$tablaCadenas." ORDER BY cadena ASC");
$tablaDepartamentos=$wpdb->prefix.'atulado_departamentos';
$departamentos=$wpdb->get_results("SELECT * FROM ".$tablaDepartamentos." Where id_pais=1 ORDER BY nombre ASC");
//Todo para encotrar farmacia
$id_departamento=1;
$id_cadena=1;

$tablasFarmacias=$wpdb->prefix.'atulado_farmacias_guatemala';
$tablaDepartamentos=$wpdb->prefix.'atulado_departamentos';
$farmacias=$wpdb->get_results("SELECT * FROM ".$tablasFarmacias." 
	WHERE (id_departamento=$id_departamento and id_cadena=$id_cadena) ORDER BY municipio ASC, sucursal ASC");

?>
<div id="contenido_dashboard">
    <h1>Farmacias</h1>
    <form id="buscarFarmacias" class="">
    <div class="row">
    	
    	<?php wp_nonce_field(get_permalink()); ?>
    	<div class="col-md-2">
    		<p>Seleccione la cadena</p>
    	</div>
    	<div class="col-md-7">
    		<div class="row">
    		<select id="seleccionaCadena" class="custom-select col-md-6">
		        <?php  
			        //Obtener paises
					foreach ($cadenas as $cadena) {
				?>
					<option value="<?php echo $cadena->id ?>"><?php echo $cadena->cadena ?></option>
				<?php
					}
		        ?>
		    </select>
		    <select id="seleccionaDepartamento" class="custom-select col-md-6">
		        <?php  
			        //Obtener paises
					foreach ($departamentos as $departamento) {
						$seleccionar=$departamento->capital==1 ? 'selected' : '';
				?>
					<option value="<?php echo $departamento->id ?>" <?php echo $seleccionar; ?>><?php echo $departamento->nombre ?></option>
				<?php
					
					}
		        ?>
		    </select>
		    </div>
    	</div>
    	<div class="col-md-2">
    		<button id="editarFarmacias" type="submit" class="btn btn-primary" ><span id="spinnerEditarFarmacia" class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span> Buscar</button>
    	</div> 
    	 
    </div>
    </form>
    <div id="infoFarmacias" class="row">
    	<div class="col-md-12">
    		<button id="agregarFarmacias" type="button" class="btn btn-primary" data-toggle="modal" data-target="#farmacia"><span id="spinnerAgregarFarmacias" class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>Agregar Farmacias</button>
    	</div>

    	<div class="col-md-12">
	    	<div id="alertaFarmacias" class="alert alert-primary" role="alert">
			  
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
	    	<table id="contenedorFarmacias" class="table table-striped">
			  <thead>
			    <tr>
			      <th scope="col">#</th>
			      <th scope="col">Sucursal</th>
			      <th scope="col">Dirección</th>
			      <th scope="col">Teléfono</th>
			      <th scope="col">Municipio</th>
			      <th scope="col">Opciones</th>
			    </tr>
			  </thead>
			  <tbody id="contenedorInfoFarmacias">

			   	<?php 
			   	$i=1;
			   	foreach ($farmacias as $farmacia) {
			  ?>
				<tr id="f<?php echo $farmacia->id?>">
			      <th scope="row"><?php echo $i; ?></th>
			      <td><p id="d<?php echo $farmacia->id?>"><?php echo $farmacia->sucursal ?></p></td>
			      <td><p><?php echo $farmacia->direccion ?></p></td>
			      <td><p><?php if($farmacia->telefono){echo $farmacia->telefono;} ?></p></td>
			      <td><p><?php if($farmacia->municipio){echo $farmacia->municipio;} ?></p></td>
			      <td><a href='#' class='eliminarFarmacia' data-id='<?php echo $farmacia->id ?>'><i class='far fa-trash-alt'></i></a></td>
			    </tr>
			  <?php
			  		$i++;
			   	} ?>
			  </tbody>
			</table>
		</div>
    </div>
    <div id="farmacia" class="modal fade"  tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
	  <div class="modal-dialog" role="document">
	    <div class="modal-content">
	      <div class="modal-header">
	        <h5 class="modal-title" id="exampleModalLabel">Nueva farmacia</h5>
	        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
	          <span aria-hidden="true">&times;</span>
	        </button>
	      </div>
	      <div class="modal-body">
	        <form id="nuevaFarmacia" class="needs-validation">
	          <div class="form-group">
	            <label for="recipient-name" class="col-form-label">Seleccione la cadena:</label>
	            <select id="seleccionaCadenaNueva" class="form-control form-control-lg">
			        <?php  
				        //Obtener paises
						foreach ($cadenas as $cadena) {
					?>
						<option value="<?php echo $cadena->id ?>"><?php echo $cadena->cadena ?></option>
					<?php
						}
			        ?>
			    </select>
	          </div>
	          <div class="form-group">
	            <label for="message-text" class="col-form-label">Seleccione la departamento:</label>
	            <select id="seleccionaDepartamentoNuevo" class="form-control form-control-lg">
			        <?php  
				        //Obtener paises
						foreach ($departamentos as $departamento) {
							$seleccionar=$departamento->capital==1 ? 'selected' : '';
					?>
						<option value="<?php echo $departamento->id ?>" <?php echo $seleccionar; ?>><?php echo $departamento->nombre ?></option>
					<?php
						
						}
			        ?>
			    </select>
	          </div>
	          <div class="form-group">
	            <label for="sucursalNueva" class="col-form-label" >Sucursal:</label>
	            <input type="text" class="form-control" id="sucursalNueva" placeholder="Nombre de la sucursal" required>
	    
	          </div>
	          <div class="telefonoNueva">
	            <label for="recipient-name" class="col-form-label">Teléfono:</label>
	            <input type="text" class="form-control" id="telefonoNueva" placeholder="Teléfono de la sucursal">
	          </div>
	          <div class="direccionNueva">
	            <label for="recipient-name" class="col-form-label">Dirección:</label>
	            <input type="text" class="form-control" id="direccionNueva" placeholder="Dirección de la sucursal">
	          </div>
	          <div class="municipioNueva">
	            <label for="recipient-name" class="col-form-label">Municipio:</label>
	            <input type="text" class="form-control" id="municipioNueva" placeholder="Municipio de la sucursal">
	          </div>
			<button id="nuevaFarmaciaEnviar" type="submit" class="btn btn-primary"><span id="spinnerNuevaFarmacia" class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>Guardar</button>
	         </form>
	      </div>
	     
	     
	    </div>
	  </div>
	</div>
    
</div>
