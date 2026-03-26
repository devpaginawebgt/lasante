<?php 
//Cargar los paises
global $wpdb;
$tablaPaises=$wpdb->prefix.'atulado_paises';
$paises=$wpdb->get_results("SELECT * FROM ".$tablaPaises." ORDER BY id ASC");



$buscar_departamentos=1;
$departamentos=$wpdb->get_results($wpdb->prepare("
	SELECT * FROM ".$wpdb->prefix."atulado_departamentos 
				where id_pais=%d ORDER BY nombre ASC",
				$buscar_departamentos
	));
?>
<div id="contenido_dashboard">
    <h1>Países</h1>
    <form id="buscarPais" class="">
    <div class="row">
    	
    	<?php wp_nonce_field(get_permalink()); ?>
    	<div class="col-md">
    		<p>Seleccione el país a editar</p>
    	</div>
    	<div class="col-md">
    		
    		<select id="seleccionaPais" class="custom-select mr-sm-2" id="inlineFormCustomSelect">
		        <?php  
			        //Obtener paises
					foreach ($paises as $pais) {
				?>
					<option value="<?php echo $pais->id ?>"><?php echo $pais->nombre ?></option>
				<?php
					}
		        ?>
		    </select>
    	</div>
    	<div class="col-md">
    		<button id="editarPais" type="submit" class="btn btn-primary"><span id="spinnerEditarPais" class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span> Buscar</button>
    	</div> 
    	 
    </div>
    </form>
    <div id="infoDepartamentos" class="row">
    	<div class="col-md-12">
    		<button id="agregarDepartamento" type="button" class="btn btn-primary"><span id="spinnerAgregarPais" class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>Agregar Departamento</button>
    	</div>
    	<div class="col-md-12">
	    	<div id="alertaPaises" class="alert alert-primary" role="alert">
			  
			</div>
	    	<table id="contenedorDepartamentos" class="table table-striped">
			  <thead>
			    <tr>
			      <th scope="col">#</th>
			      <th scope="col">Departamento</th>
			      <th scope="col">Herramientas</th>
			    </tr>
			  </thead>
			  <tbody id="contenedorInfoDep">
			   <?php 
			   	$i=1;
			   	foreach ($departamentos as $departamento) {
			   ?>	
					<tr id="f">
					<th scope='row'><?php echo $i; ?></th>
					<td><input id='d<?php echo $departamento->id ?>' type='text' value='<?php echo $departamento->nombre ?>'></td>
					<td class='iconosHerramientas'>
						<a href='#' class='editarDepartamento' data-id='<?php echo $departamento->id ?>'><i class='far fa-save'></i></a>
					<a href='#' class='eliminarDepartamento' data-id='<?php echo $departamento->id ?>'><i class='far fa-trash-alt'></i></a>
					</td></tr>
			    <?php 
			    $i++;
			   	}
			   ?>
			  </tbody>
			</table>
		</div>
    </div>
    
</div>