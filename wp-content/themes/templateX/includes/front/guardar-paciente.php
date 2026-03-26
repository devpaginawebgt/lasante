<?php
function a_guardar_paciente()
{
	global $wpdb;
	//Verificar Nonce
	$id_post = absint($_POST['id_post']);
	if (!isset($_POST['_wpnonce']) || !wp_verify_nonce($_POST['_wpnonce'], get_permalink($id_post))) {
        $_SESSION['error'] = 'No es posible registrar al paciente.';
        wp_redirect( get_permalink(52));
   exit;
}
	
	$userId = get_current_user_id();
	if (!$userId) {
        $numero1 = intval($_POST['numero1']);
        $numero2 = intval($_POST['numero2']);
        $suma = intval($_POST['suma']);

        if ($suma !== ($numero1 + $numero2)) {
        	wp_redirect(add_query_arg(array('info' => 'La suma ingresada es incorrecta.'), get_permalink(14)));
        	exit();
        }
    }

	$idDependientePuntos = absint($_POST['idDependientePuntos']);
    
	//Unir medicos
	if (!empty($_POST['nombre'])) {
		$user = new WP_User(get_current_user_id());
		$userId = $user->ID;
		//Tabla
		$nombre_tabla = $wpdb->prefix . 'atulado_pacientes';


		$doctores = [];

		if (!empty($_POST['medicamento'])) {
			$doctores['medicos'][] = "0";
			$doctores['medicamento'][] = sanitize_text_field($_POST['medicamento']);
		}


		//Unir doctores y medicamentos
		// if(!empty($_POST['medico'])){
		// 	if(!empty($_POST['medicamento']) and $_POST['medicamento']!='Seleccione el medicamento'){
		// 		$doctores['medicos'][]=sanitize_text_field($_POST['medico']);
		// 		$doctores['medicamento'][]=sanitize_text_field($_POST['medicamento']);
		// 	}
		// }
		// if(!empty($_POST['medicos']) and isset($_POST['medicos']) 
		// 		and !empty($_POST['medicamentos']) and isset($_POST['medicamentos']) 
		// 		and count($_POST['medicamentos'])==count($_POST['medicos']) ){
		// 	foreach ($_POST['medicos'] as $medico) {
		// 		$doctores['medicos'][]=sanitize_text_field($medico);
		// 	}
		// 	foreach ($_POST['medicamentos'] as $medicamento) {
		// 		$doctores['medicamento'][]=sanitize_text_field($medicamento);
		// 	}
		// }

		$celular = absint($_POST['celular']);
		//Limpiar datos
		$numeroDocumento = sanitize_text_field($_POST['dpiPasaporte']);
		$numeroDocumento = limpiarString($numeroDocumento);
		$paciente = ([
			'nombre' =>				sanitize_text_field($_POST['nombre']),
			'apellido' =>			sanitize_text_field($_POST['apellido']),
			'id_pais' =>				absint($_POST['pais']),
			'id_departamento' =>		absint($_POST['departamento']),
			'direccion' =>			sanitize_text_field($_POST['direccion']),
			'correo' =>				sanitize_email($_POST['mail']),
			'celular' =>				$celular,
			'tipo_documento' =>		sanitize_text_field($_POST['tipoIdentificacion']),
			'numero_documento' =>	$numeroDocumento,
			'fecha_nacimiento' =>	sanitize_text_field($_POST['dia']) . '/' . sanitize_text_field($_POST['mes']) . '/' . sanitize_text_field($_POST['ano']),
			'informacion_paciente' => json_encode($doctores),
			'consumo_medicamentos' => sanitize_text_field($_POST['consumoPrograma']),
			'envio_correo' =>		1,
			'envio_whatsapp' =>		1,
			'fecha_inscripcion' =>	current_time("Y-m-d"),
			'id_dependiente' =>		$userId,
			'id_sucursal' =>		$idDependientePuntos
		]);
		$formato = array('%s', '%s', '%d', '%d', '%s', '%s', '%d', '%s', '%s', '%s', '%s', '%d', '%d', '%d', '%s', '%d', '%d');
		//Insertar al paciente
		$insertar = $wpdb->insert($nombre_tabla, $paciente, $formato);
		$idGuardar = $wpdb->insert_id;
		if ($idDependientePuntos > 0) {
			$nombre_tabla = 'atulado_dependiente_puntos';
			$registro_compra = ([
				'id_dependiente' =>				$idDependientePuntos,
				'id_sucursal' =>					$userId,
				'id_tipo' =>       				3,
				'id_registro' =>          		$idGuardar,
				'puntos' =>					  	0,
				'fecha' =>						current_time("Y-m-d"),
			]);
			//Formato
			$formato = array('%d', '%d', '%d', '%d', '%d', '%s');
			$guardarBD2 = guardarBD($nombre_tabla, $registro_compra, $formato);
		}


		if ($insertar) {

			$correo = sanitize_email($_POST['mail']);
			$nombre = sanitize_text_field($_POST['nombre']);
			$apellido = sanitize_text_field($_POST['apellido']);
			$pais = 1;
			// $esproductoPromocion = false;
			$fecha_actual = date('Y-m-d');

			$paises = [
				1 => 'Guatemala',
				2 => 'Honduras',
				3 => 'Panamá',
				4 => 'Nicaragua',
				5 => 'Costa Rica',
				6 => 'República Dominicana'
			];


			if ($userId) {
				$idPais = get_user_meta($userId, 'id_pais', true);

				switch ($idPais) {
					case 2:
						$pais = 2; // Honduras
						break;
					case 3:
						$pais = 3; // Panamá
						break;
					case 4:
						$pais = 4; // Nicaragua
						break;
					case 5:
						$pais = 5; // Costa Rica
						break;
				}
			} elseif (isset($_SESSION['pais'])) {
				switch ($_SESSION['pais']) {
					case 'HN':
						$pais = 2; // Honduras
						break;
					case 'PA':
						$pais = 3; // Panamá
						break;
					case 'NI':
						$pais = 4; // Nicaragua
						break;
					case 'CR':
						$pais = 5; // Costa Rica
						break;
				}
			}

			// $productosEspeciales = [];

			// if ($pais == 4) {
			// 	$productosEspeciales = [9, 10, 28, 31, 17, 30];
			// }

			// if (!empty($_POST['medicamento']) && !empty($productosEspeciales)) {
			// 	$id_medicamento = absint($_POST['medicamento']);

			// 	if (in_array($id_medicamento, $productosEspeciales)) {
			// 		$esproductoPromocion = true;
			// 	}
			// }

			if (!empty($correo) && filter_var($correo, FILTER_VALIDATE_EMAIL)) {

				$nombre_pais = $paises[$pais];
				$nombre_laboratorio = 'La Sante';

				$subject = "Bienvenido/a al Programa + Salud {$nombre_laboratorio}";
				$headers = array('Content-Type: text/html; charset=UTF-8');

				$link_farmacias_afilidas = 'https://massalud.lasanteca.com/red-farmacias/';


				// if ($esproductoPromocion && $pais == 4) {

				// 	$link_pagina_promocion = 'https://massalud.lasanteca.com/promociones/';
				// 	$link_imagen_promocion = 'https://massalud.lasanteca.com/wp-content/uploads/2024/10/promocion_lasante_recuerdo_compra.png';


				// 	$body = "
				// 	<div style='background-color: #f7f7f7; padding: 20px; font-family: Arial, sans-serif; color: #000;'>
				// 	<div style='background-color: #ffffff; max-width: 600px; margin: 0 auto; padding: 20px; border-radius: 8px; border: 1px solid #dddddd;'>
				// 		<h1 style='color: #01459c; font-size: 22px; text-align: center;'>¡Bienvenido/a, {$nombre} {$apellido}!</h1>
				// 		<p style='font-size: 16px; text-align: center; color: #000;'>Al programa de apoyo al paciente de <strong>+ Salud {$nombre_laboratorio}</strong></p>

				// 		<p style='font-size: 14px; color: #555555; line-height: 1.6;'>Esperamos que te encuentres bien. Agradecemos que confíes en nosotros para acompañarte en tu tratamiento.</p>
				// 		<p style='font-size: 14px; color: #555555; line-height: 1.6;'>Es esencial seguir las indicaciones de tu médico y mantener una buena adherencia a tu terapia para mejorar tu bienestar y alcanzar los resultados esperados. ¡Recuerda que cada paso cuenta para tu salud!</p>

				// 		<h2 style='font-size: 18px; color: #01459c;'>Nuestro objetivo</h2>
				// 		<p style='font-size: 14px; color: #555555; line-height: 1.6;'>Es brindarte productos crónicos de calidad con un precio asequible para que puedas seguir tu tratamiento. ¡Nos interesa que te sientas bien siempre!</p>

				// 		<h2 style='font-size: 18px; color: #01459c;'>Cobertura del Programa</h2>
				// 		<p style='font-size: 14px; color: #555555; line-height: 1.6;'>El programa tiene cobertura nacional($nombre_pais) en farmacias autorizadas. Consulta la sección de farmacias y promociones en los siguientes links:
				// 	   </p>


				// 		<div style='text-align: center; margin: 20px 0;'>
				// 			<a href='{$link_pagina_promocion}' 
				// 			style='background-color: #fcb536; color: #ffffff; padding: 10px 20px; border-radius: 8px; 
				// 					text-decoration: none; font-size: 16px; display: inline-block; margin: 15px 0;'>
				// 				Ver Promociones
				// 			</a>

				// 			<a href='{$link_farmacias_afilidas}' 
				// 			style='background-color: #fcb536; color: #ffffff; padding: 10px 20px; border-radius: 8px; 
				// 					text-decoration: none; font-size: 16px; display: inline-block; margin: 15px 0;'>
				// 				Ver Farmacias Afiliadas
				// 			</a>
				// 		</div>



				// 		<div style='text-align: center; margin: 20px 0;'>
				// 		<a href='{$link_pagina_promocion}' target='_blank'>
				// 			<img src='{$link_imagen_promocion}' alt='Imagen de promoción {$nombre_laboratorio}' style='max-width: 100%; height: auto; border-radius: 8px;'>
				// 		</a>
				// 		</div>

				// 		<h2 style='font-size: 18px; color: #01459c;'>Para acceder a los beneficios</h2>
				// 		<ul style='font-size: 14px; color: #555555; line-height: 1.6; margin-left: 20px;'>
				// 		<li>Tienes 3 meses desde la última compra para obtener el canje del producto. Las facturas emitidas después de este período se anulan automáticamente.</li>
				// 		<li>Las farmacias tienen hasta 3 días para registrar tu factura.</li>
				// 		<li>Aceptar ser contactado voluntariamente por representantes del programa.</li>
				// 		<li>Adquirir el producto en farmacias afiliadas al programa + Salud {$nombre_laboratorio}.</li>
				// 		<li>Cumplir con la cantidad de compras requerida por Laboratorio {$nombre_laboratorio}.</li>
				// 		<li>Respetar la tabla de canjes por marca, que incluye beneficios y cantidad de canjes por año.</li>
				// 		<li>Presentar dos originales de las facturas de compra en las farmacias autorizadas.</li>
				// 		<li>Los productos ofrecidos como canje no son divisibles, transferibles ni intercambiables.</li>
				// 		<li>Laboratorio {$nombre_laboratorio} establecerá una tabla de canjes máximos permitidos por año calendario, según prescripciones habituales.</li>
				// 		</ul>

				// 		<p style='font-size: 14px; color: #555555; text-align: center; margin-top: 20px;'>
				// 		Gracias por confiar en <strong>+ Salud {$nombre_laboratorio}</strong>. Estamos aquí para acompañarte en tu tratamiento.
				// 		</p>
				// 	</div>
				// 	</div>
				//     ";
				// } 

				$body = "
					<div style='background-color: #f7f7f7; padding: 20px; font-family: Arial, sans-serif; color: #000;'>
					<div style='background-color: #ffffff; max-width: 600px; margin: 0 auto; padding: 20px; border-radius: 8px; border: 1px solid #dddddd;'>
						<h1 style='color: #01459c; font-size: 22px; text-align: center;'>¡Bienvenido/a, {$nombre} {$apellido}!</h1>
						<p style='font-size: 16px; text-align: center; color: #000;'>Al programa de apoyo al paciente de <strong>+ Salud {$nombre_laboratorio}</strong></p>
						
						<p style='font-size: 14px; color: #555555; line-height: 1.6;'>Esperamos que te encuentres bien. Agradecemos que confíes en nosotros para acompañarte en tu tratamiento.</p>
						<p style='font-size: 14px; color: #555555; line-height: 1.6;'>Es esencial seguir las indicaciones de tu médico y mantener una buena adherencia a tu terapia para mejorar tu bienestar y alcanzar los resultados esperados. ¡Recuerda que cada paso cuenta para tu salud!</p>
						
						<h2 style='font-size: 18px; color: #01459c;'>Nuestro objetivo</h2>
						<p style='font-size: 14px; color: #555555; line-height: 1.6;'>Es brindarte productos crónicos de calidad con un precio asequible para que puedas seguir tu tratamiento. ¡Nos interesa que te sientas bien siempre!</p>
						
				        <h2 style='font-size: 18px; color: #01459c;'>Cobertura del Programa</h2>
						<p style='font-size: 14px; color: #555555; line-height: 1.6;'>El programa tiene cobertura nacional($nombre_pais) en farmacias autorizadas. Consulta la sección de farmacias en el siguiente link: 
					   </p>
	
						<div style='text-align: center; margin: 20px 0;'>
						<a href='{$link_farmacias_afilidas}' style='background-color: #fcb536; color: #ffffff; padding: 10px 20px; border-radius: 8px; text-decoration: none; font-size: 16px; display: inline-block;'>Ver Farmacias Afiliadas</a>
						</div>
						
						<h2 style='font-size: 18px; color: #01459c;'>Para acceder a los beneficios</h2>
						<ul style='font-size: 14px; color: #555555; line-height: 1.6; margin-left: 20px;'>
						<li>Tienes 3 meses desde la última compra para obtener el canje del producto. Las facturas emitidas después de este período se anulan automáticamente.</li>
						<li>Las farmacias tienen hasta 3 días para registrar tu factura.</li>
						<li>Aceptar ser contactado voluntariamente por representantes del programa.</li>
						<li>Adquirir el producto en farmacias afiliadas al programa + Salud {$nombre_laboratorio}.</li>
						<li>Cumplir con la cantidad de compras requerida por Laboratorio {$nombre_laboratorio}.</li>
						<li>Respetar la tabla de canjes por marca, que incluye beneficios y cantidad de canjes por año.</li>
						<li>Presentar dos originales de las facturas de compra en las farmacias autorizadas.</li>
						<li>Los productos ofrecidos como canje no son divisibles, transferibles ni intercambiables.</li>
						<li>Laboratorio {$nombre_laboratorio} establecerá una tabla de canjes máximos permitidos por año calendario, según prescripciones habituales.</li>
						</ul>

						<p style='font-size: 14px; color: #555555; text-align: center; margin-top: 20px;'>
						Gracias por confiar en <strong>+ Salud {$nombre_laboratorio}</strong>. Estamos aquí para acompañarte en tu tratamiento.
						</p>
					</div>
					</div>
		            ";


				$envio_correcto =  wp_mail($correo, $subject, $body, $headers);


				if ($envio_correcto) {
					$wpdb->update(
						"{$wpdb->prefix}atulado_pacientes",
						[
							'envio_correo_promocion' => 1,
							'fecha_envios_promocion' => $fecha_actual
						],
						['id' => $idGuardar],
						['%d', '%s'],
						['%d']
					);
				}
			}

			// if ($pais == 4 && !empty($celular) && preg_match('/^\d{8}$/', $celular)) {

			// 	$extension = '505';

			// 	$celularConExtension = $extension . $celular;

			// 	if ($esproductoPromocion) {

			// 		$jwtToken = obtener_token();

			// 		if ($jwtToken) {

			// 			$envioExitoSMS = enviar_sms_lasante($celularConExtension, $jwtToken);

			// 			if ($envioExitoSMS) {
			// 				$wpdb->update(
			// 					"{$wpdb->prefix}atulado_pacientes",
			// 					[
			// 						'envio_sms_promocion' => 1,
			// 						'fecha_envios_promocion' => $fecha_actual
			// 					],
			// 					['id' => $idGuardar],
			// 					['%d', '%s'],
			// 					['%d']
			// 				);
			// 			}
			// 		}
			// 	}
			// }

			if (wp_get_current_user()->ID) {
				wp_redirect(get_permalink(86));
			} else {
				wp_redirect(get_permalink(37));
			}
		} else {
			wp_redirect(get_permalink(14));
		}

		exit();
	} else {
		wp_redirect(get_permalink(14));
	}
	//Redirecciona
	wp_redirect(add_query_arg(array('info' => 'Error en guardar la información'), get_permalink(14)));
	exit();
}
