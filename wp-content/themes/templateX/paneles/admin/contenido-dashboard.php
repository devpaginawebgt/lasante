<?php 
//Cargar los paises
global $wpdb;


?>
<script src="https://cdn.jsdelivr.net/npm/chart.js@2.8.0"></script>
<div id="contenido_dashboard">
    <h1>Bienvenido</h1>
    <?php 
		$anoHoy=current_time("Y");
		//Facturas Registradas
		$registroFacturaMes=$wpdb->get_results("
					SELECT MONTH(wp_atulado_canje.fecha) AS mes, sum(wp_atulado_canje.cantidad) AS numFilas 
					FROM wp_atulado_canje,wp_users,wp_usermeta 
					WHERE 
					YEAR(wp_atulado_canje.fecha)=$anoHoy AND wp_atulado_canje.id_dependiente=wp_users.ID AND wp_users.ID=wp_usermeta.user_id AND wp_usermeta.meta_key='id_pais' AND wp_usermeta.meta_value=4 
					GROUP BY mes
				");
				$total1=0;
		$registroBD[1]='[';
		for ($i=1; $i <= 12 ; $i++) { 
			$mesActivo=false;
			foreach($registroFacturaMes as $registro){
				if($registro->mes==$i){
					$mesActivo=true;
					$registroBD[1].=$registro->numFilas;
					$total1+=$registro->numFilas;
				}
			}
			if(!$mesActivo){
				$registroBD[1].=0;
			}	
			if($i!=12){
					$registroBD[1].=',';
			}else{
					$registroBD[1].=']';
			}
		}
		
		//Canjes
		$registroCanjeMes=$wpdb->get_results("
					SELECT MONTH(fecha) AS mes, count(*) AS numFilas 
					FROM wp_atulado_canjes_admin,wp_users,wp_usermeta  
					WHERE YEAR(fecha)=$anoHoy AND wp_atulado_canjes_admin.id_farmacia=wp_users.ID AND wp_users.ID=wp_usermeta.user_id AND wp_usermeta.meta_key='id_pais' AND wp_usermeta.meta_value=4 
					GROUP BY mes
				");
				$total2=0;
		$registroBD[2]='[';
		for ($i=1; $i <= 12 ; $i++) { 
			$mesActivo=false;
			foreach($registroCanjeMes as $registro){
				if($registro->mes==$i){
					$mesActivo=true;
					$registroBD[2].=$registro->numFilas;
					$total2+=$registro->numFilas;
				}
			}
			if(!$mesActivo){
				$registroBD[2].=0;
			}	
			if($i!=12){
					$registroBD[2].=',';
			}else{
					$registroBD[2].=']';
			}
		}

		//Pacientes
		$registroPacientesMes=$wpdb->get_results("
					SELECT MONTH(fecha_inscripcion) AS mes, count(*) AS numFilas FROM wp_atulado_pacientes WHERE YEAR(fecha_inscripcion)=$anoHoy AND id_pais=4 GROUP BY mes
				");
		$total3=0;
		$registroBD[3]='[';
		for ($i=1; $i <= 12 ; $i++) { 
			$mesActivo=false;
			foreach($registroPacientesMes as $registro){
				if($registro->mes==$i){
					$mesActivo=true;
					$registroBD[3].=$registro->numFilas;
					$total3+=$registro->numFilas;
				}
			}
			if(!$mesActivo){
				$registroBD[3].=0;
			}	
			if($i!=12){
					$registroBD[3].=',';
			}else{
					$registroBD[3].=']';
			}
		}

		//Producto vendido
		$registroPacientesMes=$wpdb->get_results("
					SELECT MONTH(fecha_inscripcion) AS mes, COUNT(*) AS numFilas FROM wp_atulado_dependientes WHERE YEAR(fecha_inscripcion)=$anoHoy AND pais=4 GROUP BY mes
				");
				$total4=0;
		$registroBD[4]='[';
		for ($i=1; $i <= 12 ; $i++) { 
			$mesActivo=false;
			foreach($registroPacientesMes as $registro){
				if($registro->mes==$i){
					$mesActivo=true;
					$registroBD[4].=$registro->numFilas;
					$total4+=$registro->numFilas;
				}
			}
			if(!$mesActivo){
				$registroBD[4].=0;
			}	
			if($i!=12){
					$registroBD[4].=',';
			}else{
					$registroBD[4].=']';
			}
		}

		
    ?>
	<div class="row">
		<div class="col-md-6">
		<canvas id="myChart1" style="width: 50%;"></canvas>
		</div>
		<div class="col-md-6">
		<canvas id="myChart2" style="width: 50%;"></canvas>
		</div>
		<div class="col-md-6">
		<canvas id="myChart3" style="width: 50%;"></canvas>
		</div>
		<div class="col-md-6">
		<canvas id="myChart4" style="width: 50%;"></canvas>
		</div>
	</div>
	
	
</div>
<link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.10.19/css/jquery.dataTables.min.css"/>
<link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/buttons/1.5.6/css/buttons.dataTables.min.css"/>
<div id="contenido_dashboard">
	<h1>DEPENDIENTES REGISTRADOS</h1>
    <div id="infoFarmacias" class="row">
    	<div class="col-md-12">
	    	<table id="contenedorFarmacias" class="table table-striped">
			  <thead>
			    <tr>
			      <th scope="col">#</th>
				  <th scope="col">Nombre</th>
				  <th scope="col">Correo</th>
				  <th scope="col">Celular</th>
				  <th scope="col">DPI</th>
				  <th scope="col">Sucursal</th>
				  <th scope="col">Registros</th>
			    </tr>
			  </thead>
			  <tbody id="contenedorInfoFarmacias">

			   	<?php 
			   	
				$dependientes=$wpdb->get_results(
					"SELECT COUNT(id_dependiente) as registros, id_dependiente, nombre, apellido, correo_electronico, celular, numero_documento, display_name as sucursal       
					FROM wp_atulado_dependiente_puntos, wp_atulado_dependientes, wp_users   
					WHERE id_dependiente=wp_atulado_dependientes.id and wp_atulado_dependiente_puntos.id_sucursal=wp_users.id and wp_atulado_dependientes.pais=4 
					GROUP BY id_dependiente
					");
			   	foreach ($dependientes as $dependiente) {	
			  ?>
				<tr>
			      <th scope="row"><?php echo $dependiente->id_dependiente; ?></th>
				  <td><?php echo $dependiente->nombre.' '.$dependiente->apellido;?></td>
				  <td><?php echo $dependiente->correo_electronico;?></td>
				  <td><?php echo $dependiente->celular;?></td>
				  <td><?php echo $dependiente->numero_documento;?></td>
				  <td><?php echo $dependiente->sucursal;?></td>
				  <td><?php echo $dependiente->registros;?></td>
			    </tr>
			  <?php
			  		$i++;
			   	} ?>
			  </tbody>
			</table>
		</div>
    </div>    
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
        $('#contenedorFarmacias').DataTable({
            dom: 'Bfrtip',
            buttons: [
                'excel', 'pdf', 'print'
            ]
        });
    } );
    </script>
<script>
	var ctx = document.getElementById('myChart1').getContext('2d');
	var mesesLabel=['Enero', 'Febrero', 'Marzo', 'Abril', 'Mayo', 'Junio', 'Julio','Agosto','Septiembre','Octubre','Noviembre','Diciembre'];
	var chart = new Chart(ctx, {
		// The type of chart we want to create
		type: 'bar',

		// The data for our dataset
		data: {
			labels: mesesLabel,
			datasets: [{
				label: 'Registro de Facturas <?php echo $anoHoy.': '.$total1;?>',
				backgroundColor: 'rgba(54, 162, 235, 0.2)',
				borderWidth:1,
				borderColor: 'rgb(54, 162, 235)',
				data: <?php echo $registroBD[1];?>
			}]
		},

		// Configuration options go here
		options: {}
	});
	var ctx = document.getElementById('myChart2').getContext('2d');
	var chart = new Chart(ctx, {
		// The type of chart we want to create
		type: 'bar',

		// The data for our dataset
		data: {
			labels: mesesLabel,
			datasets: [{
				label: 'Canjes Realizados <?php echo $anoHoy.': '.$total2;?>',
				backgroundColor: 'rgba(54, 162, 235, 0.4)',
				borderWidth:1,
				borderColor: 'rgb(54, 162, 235)',
				data: <?php echo $registroBD[2];?>
			}]
		},

		// Configuration options go here
		options: {}
	});
	var ctx = document.getElementById('myChart3').getContext('2d');
	var chart = new Chart(ctx, {
		// The type of chart we want to create
		type: 'bar',

		// The data for our dataset
		data: {
			labels: mesesLabel,
			datasets: [{
				label: 'Pacientes Registrados <?php echo $anoHoy.': '.$total3;?>',
				backgroundColor: 'rgba(75, 192, 192, 0.5)',
				borderWidth:1,
				borderColor: 'rgb(54, 162, 235)',
				data: <?php echo $registroBD[3];?>
			}]
		},

		// Configuration options go here
		options: {}
	});
	var ctx = document.getElementById('myChart4').getContext('2d');
	var chart = new Chart(ctx, {
		// The type of chart we want to create
		type: 'bar', 

		// The data for our dataset
		data: {
			labels: mesesLabel,
			datasets: [{
				label: 'Dependientes Registrados <?php echo $anoHoy.': '.$total4;?>',
				backgroundColor: 'rgba(75, 192, 192, 0.7)',
				borderWidth:1,
				borderColor: 'rgb(54, 162, 235)',
				data: <?php echo $registroBD[4];?>
			}]
		},

		// Configuration options go here
		options: {}
	});
</script>