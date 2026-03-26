<?php

/**
 * The template for displaying all single posts
 * Template Name: Pacientes
 */
get_header();


switch ($_SESSION['pais']) {
	case "HN":
		$tipoDocumento = 'Cédula';
		break;
	case "PA":
		$tipoDocumento = 'CIP';
		break;
	case "NI":
		$tipoDocumento = 'Cédula';
		break;
	case "CR":
		$tipoDocumento = 'Cédula (ID 9 dígitos)';
		break;
	default: 
	$tipoDocumento = 'DPI';
}



if ($_POST) {
	$paciente = sanitize_text_field($_POST['usuario']);
	$datosPaciente = verificarDPI($paciente);

	global $wpdb;
	$tablaCanje = $wpdb->prefix . 'atulado_canjes_admin';
	$tablaPaciente = $wpdb->prefix . 'atulado_pacientes';
	$tablaProductos = $wpdb->prefix . 'atulado_productos';
	$tablasUsuariosMeta = $wpdb->prefix . 'usermeta';
	$tablaUsuario = $wpdb->prefix . 'users';

	$productosPrograma = $wpdb->get_results("SELECT * FROM " . $tablaProductos . " ORDER BY nombre ASC");

	//Info de compras registradas
	$productos = $wpdb->get_results(
		"SELECT 
        $tablaCanje.id AS idVale, $tablaProductos.nombre AS nombreProducto, 
        $tablaCanje.no_facturas, $tablaCanje.cantidad_canjes,$tablaCanje.fecha, display_name 
        FROM 
        $tablaCanje ,$tablaProductos, $tablaUsuario
        WHERE 
        $tablaCanje.id_paciente=$datosPaciente->id AND $tablaCanje.id_farmacia=$tablaUsuario.ID AND $tablaCanje.id_producto=$tablaProductos.id ORDER BY $tablaCanje.id DESC"
	);
?>
	<style>
		.infoInternaTitulo p {
			font-size: 18px;
			width: 100%;
		}
	</style>
	<link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.10.19/css/jquery.dataTables.min.css" />
	<link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/buttons/1.5.6/css/buttons.dataTables.min.css" />
	<main id="contenedor_principal">
		<section id="" class="container">
			<?php
			if (!$datosPaciente) {
			?>
				<div class="row">
					<h1 class="grande w-100">Paciente no encontrado</h1>
					<h2>Número de documento: <?php echo $paciente ?> </h2>
				</div>
			<?php
			} else {
			?>

				<div class="row">
					<div class="col-md-4 infoHome1">
						<h1 class="grande w-100">Bienvenido</h1>
						<div class="lineaVertical"></div>
					</div>
					<div class="col-md-8 infoInternaTitulo">
						<p><strong><?php echo $datosPaciente->nombre . ' ' . $datosPaciente->apellido; ?> </strong> <br> <strong><?php echo $datosPaciente->numero_documento; ?> </strong></p>
					</div>
				</div>
				<div class="row">
					<div class="col-md-12">
						<h1>CANJES REALIZADOS</h1>
					</div>
					<div class="col-md-12">
						<table id="example" class="display" style="width:100%">
							<thead>
								<tr>
									<td>Autorización</td>
									<td>Producto</td>
									<td>Factura</td>
									<td>Cantidad Canjes</td>
									<td>Farmacia</td>
									<td>Fecha</td>
								</tr>
							</thead>
							<tbody>
								<?php
								if ($productos) {
									foreach ($productos as $producto) {

								?>
										<tr>
											<td>0<?php echo $producto->idVale; ?></td>
											<td><?php echo $producto->nombreProducto; ?></td>
											<td>
												<?php
												$facturas = json_decode($producto->no_facturas);
												$i = 1;
												foreach ($facturas as $factura) {
													if ($i == 1) {
														echo $factura;
													} else {
														echo ' / ' . $factura;
													}
													$i++;
												}

												?>
											</td>
											<td><?php echo $producto->cantidad_canjes; ?></td>
											<td><?php echo $producto->display_name; ?></td>
											<?php
											$fecha = $producto->fecha;
											$fecha = new DateTime($fecha);
											$newDate = $fecha->format("d-m-Y");
											?>
											<td><?php echo $newDate; ?></td>
										</tr>
								<?php

									}
								}
								?>
							</tbody>
						</table>
					</div>
				</div>
			<?php
			}
			?>
		</section>
	</main>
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
		});
	</script>
<?php
} else {
?>

	<style>
		#login-form {
			width: 400px;
			text-align: center;
		}

		.btn-block {
			width: 150px;
			margin: auto;
		}
	</style>
	<main id="contenedor_principal">
		<section id="" class="container">
			<div class="row" style="justify-content: center;">
				<form id="login-form" class="form-signin" method="post">
					<img class="mb-4" src="<?php bloginfo('template_directory'); ?>/images/logo_mas_salud.png" alt="" width="250">
					<h1 class="h3 mb-3 font-weight-normal">Ingreso tu <?echo $tipoDocumento?> para verificar tus canjes y facturas</h1>
					<input type="text" id="inputEmail" class="form-control" placeholder="Digite su número de identificación personal o pasaporte" required="" autofocus="" name="usuario">
					<div class="checkbox mb-3">
					</div>
					<button class="btn btn-lg btn-primary btn-block" type="submit">Ingresa</button>
					<p class="mt-5 mb-3 text-muted">©2021</p>
				</form>
			</div>
		</section>
	</main>
<?php
}
?>
<?php get_footer(); ?>