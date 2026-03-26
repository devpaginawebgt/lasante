<?php
function a_guardar_dependiente()
{
	global $wpdb;
	//Verificar Nonce
	$id_post = absint($_POST['id_post']);
	//Unir medicos
	// @$id_sucursal = get_current_user_id();

	$idUsuario = get_current_user_id();
	$idPais = get_user_meta($idUsuario, 'id_pais', true);

	if (!empty($_POST['nombre'])) {
		//Tabla
		$nombre_tabla = $wpdb->prefix . 'atulado_dependientes';

		switch ($idPais) {
			case 2:  // Honduras (HN)
				$extension_numero = '504'; 
				break;
			case 3:  // Panamá (PA)
				$extension_numero = '507'; 
				break;
			case 4:  // Nicaragua (NI)
				$extension_numero = '505'; 
				break;
			case 5:  // Costa Rica (CR)
				$extension_numero = '506'; 
				break;
			default: 
				$extension_numero = '502'; 
		}
		
		//Unir doctores y medicamentos
		$celularPaciente = $extension_numero . absint($_POST['celular']);
		$sexo = sanitize_text_field($_POST['sexo']);
		$numeroDocumento = sanitize_text_field($_POST['dpiPasaporte']);

		$numeroDocumento = limpiarString($numeroDocumento);


		$existeDPI = verificarDPID($numeroDocumento);

		if ($existeDPI) {
			wp_redirect(add_query_arg(array('info' => '600'), get_permalink(212)));
			exit();
		}

		$paciente = ([
			'nombre' =>				sanitize_text_field($_POST['nombre']),
			'apellido' =>			sanitize_text_field($_POST['apellido']),
			'sexo' =>				$sexo,
			'id_departamento' =>		absint($_POST['departamento']),
			'direccion' =>			sanitize_text_field($_POST['direccion']),
			'correo_electronico' =>	sanitize_email($_POST['mail']),
			'celular' =>				$celularPaciente,
			'numero_documento' =>	$numeroDocumento,
			'fecha_nacimiento' =>	sanitize_text_field($_POST['ano']) . '/' . sanitize_text_field($_POST['mes']) . '/' . sanitize_text_field($_POST['dia']),
			'fecha_inscripcion' =>	current_time("Y-m-d"),
			'pais' =>				sanitize_text_field($_POST['id_pais']),
			'id_sucursal' =>         $idUsuario
		]);
		$formato = array('%s', '%s', '%d', '%d', '%s', '%s', '%s', '%s', '%s', '%s', '%d', '%d');
		//Insertar al paciente
		$insertar2 = $wpdb->insert($nombre_tabla, $paciente, $formato);
		//Cualquier error
		if ($insertar2) {
			$mensaje = 'Gracias por suscribirte al programa. Cada vez que registre una factura o registre un canje podra participar en promociones.';

			$to = sanitize_email($_POST['mail']);
			$subject = 'PROMOCIONES';
			//Carga los productos
			//Carga los productos
			$tablaProductos = $wpdb->prefix . 'atulado_productos';
			$productos = $wpdb->get_results("SELECT * FROM " . $tablaProductos . " ORDER BY nombre ASC");
			$productosHTML = "";

			if ($sexo == 1) {
				$bienvenida = 'Bienvenido';
			} elseif ($sexo == 2) {
				$bienvenida = 'Bienvenida';
			} else {
				$bienvenida = 'Bienvenid@';
			}


			$body = '<div style="width: 800px;height: 100%;margin: auto;">

				
				<img src="" alt="" style="width: 100%;">
				<div style="width: 750;height: 100%;margin: 0 auto;">
				<h1 style="color: #003060;font-size: 22px;">¡' . $bienvenida . ' <strong style="text-transform: uppercase;">' . sanitize_text_field($_POST['nombre']) . '</strong>! Al programa.</h1>
				<p style="font-size: 16px;color: #000;"><strong>Objetivo del Programa:</strong></p>
				<p>
				Gracias por suscribirte al programa. Cada vez que registre una factura o registre un canje obtendras puntos.
				</p>
				
			</div>';
			$headers = array('Content-Type: text/html; charset=UTF-8');
			//$enviarCorreo=wp_mail( $to, $subject, $body, $headers );
			$enviarCorreo = 1;
			if ($enviarCorreo) {
				wp_redirect(add_query_arg(array('info' => '200', 'codigo' => 'MS' . $wpdb->insert_id), get_permalink(212)));
				exit();
			} else {
				wp_redirect(add_query_arg(array('info' => '500'), get_permalink(212)));
				exit();
			}
		} else {
			wp_redirect(add_query_arg(array('info' => '500'), get_permalink(212)));
			exit();
		}

		//exit();
	}
	//Redirecciona
	wp_redirect(add_query_arg(array('info' => '500'), get_permalink(212)));
	exit();
}
