<?php 
//Cargar los paises
global $wpdb;
//Cadenas
$tablaCadenas=$wpdb->prefix.'atulado_cadena';
$cadenas=$wpdb->get_results("SELECT * FROM ".$tablaCadenas." ORDER BY cadena ASC");
//Productos
$tablaProductos=$wpdb->prefix.'atulado_productos';
$productos=$wpdb->get_results("SELECT * FROM ".$tablaProductos." ORDER BY nombre ASC");
//Canjes
$mesActual = date('n');
$anoActual = date('Y');

$tablaCanjes=$wpdb->prefix.'atulado_canje';
$tablaPacientes=$wpdb->prefix.'atulado_pacientes';


$canjes=$wpdb->get_results("SELECT * FROM ".$tablaCanjes.", ".$tablaPacientes.", ".$tablaProductos."  
	WHERE 
	MONTH(".$tablaCanjes.".fecha)='$mesActual' AND YEAR(".$tablaCanjes.".fecha)='$anoActual' 
	AND ".$tablaPacientes.".id=".$tablaCanjes.".id_paciente 
	AND ".$tablaProductos.".id=".$tablaCanjes.".id_producto");

?>
<link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.10.19/css/jquery.dataTables.min.css"/>
<link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/buttons/1.5.6/css/buttons.dataTables.min.css"/>
<div id="contenido_dashboard">
    <h1>REPORTE</h1>
    <form id="filtro" class="">
    
    	<?php wp_nonce_field(get_permalink()); ?>
		<div class="form-row">
    		<div class="form-group col-md-3">
      			<label for="filtroProductos">Productos</label>
      			<select id="filtroProductos" class="form-control">
        			<option value="999" selected>Todos</option>
        			<?php  
						foreach ($productos as $producto) {
					?>
						<option value="<?php echo $producto->id ?>"><?php echo $producto->nombre ?></option>
					<?php
						}
			        ?>
      			</select>
    		</div>
    		<div class="form-group col-md-3">
      			<label for="filtroFarmacia">Farmacias</label>
      			<select id="filtroFarmacia" class="form-control">
        			<option value="999" selected>Todas</option>
        			<?php  
				        //Obtener paises
						foreach ($cadenas as $cadena) {
					?>
						<option value="<?php echo $cadena->id ?>"><?php echo $cadena->cadena ?></option>
					<?php
						}
			        ?>>
      			</select>
    		</div>
    		<div class="form-group col-sm-3">
    				<label for="datepicker">Fecha:</label>
                  <input type="text" class="form-control" id="datepicker">
                </div>
    		<div class="form-group col-md-2">
    			<button id="editarFarmacias" type="submit" class="btn btn-primary" ><span id="spinnerEditarFarmacia" class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span> Filtrar</button>
    		</div> 
  		</div>
    	
    	 
    
    </form>
    <div id="infoFarmacias" class="row">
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
			      <th scope="col">Cadena</th>
			      <th scope="col">Paciente</th>
			      <th scope="col">Factura</th>
			      <th scope="col">Producto</th>
			      <th scope="col">Canjes</th>
			      <th scope="col">Fecha</th>
			    </tr>
			  </thead>
			  <tbody id="contenedorInfoFarmacias">

			   	<?php 
			   	$i=1;
			   	foreach ($canjes as $canje) {
			  ?>
				<tr id="f<?php echo $canje->id?>">
			      <th scope="row"><?php echo $i; ?></th>
			      <td><p id="d<?php echo $canje->id?>">Cruz Verde</p></td>
			      <td><p><?php echo $canje->apellido ?></p></td>
			      <td><p><?php echo $canje->no_factura ?></p></td>
			      <td><p><?php echo $canje->nombre ?></p></td>
			      <td><p><?php echo $canje->cantidad ?></p></td>
			      <td><p><?php echo $canje->fecha ?></p></td>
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