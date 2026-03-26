<?php
function a_nueva_sucursal_cr()
{

	global $wpdb;

	if (!check_ajax_referer('mi_nonce_accion', 'nonce', false)) {
        wp_send_json_error('Tu sesión ha expirado o la solicitud no es válida. Por favor, recarga la página e inténtalo de nuevo.');
    }
	
	$numero1 = absint($_POST['numero1']);
	$numero2 = absint($_POST['numero2']);
	$captcha_suma = absint($_POST['captcha_suma']);

	$nombre_farmacia = sanitize_text_field($_POST['nombre_farmacia']);
	$correo_farmacia = sanitize_email($_POST['correo_farmacia']);
	$usuario_farmacia = sanitize_user($_POST['usuario_farmacia']);
	$password_farmacia = sanitize_text_field($_POST['password_farmacia']);
	$departamento_farmacia = absint($_POST['departamento_farmacia']);
	$id_pais = 5;
	$info_estado = 1;

	if (!empty($_POST['honeypot_field'])) {
		wp_send_json_error('La solicitud parece ser de un bot.');
	}
	// Validar que la suma es correcta
	if ($captcha_suma !== ($numero1 + $numero2)) {
		wp_send_json_error('La respuesta de la suma es incorrecta.');
	}


	if (empty($nombre_farmacia) || empty($correo_farmacia) || empty($usuario_farmacia) || empty($password_farmacia) || empty($departamento_farmacia)) {
		wp_send_json_error('Todos los campos son obligatorios.');
	}

	if (!is_email($correo_farmacia)) {
		wp_send_json_error('El correo electrónico ingresado no es válido. Verifica e inténtalo nuevamente.');
	}

	if (username_exists($usuario_farmacia)) {
		wp_send_json_error('El usuario ya está registrado.');
	}

	if (email_exists($correo_farmacia)) {
		wp_send_json_error('El correo electrónico ya está registrado.');
	}

	// Crear el usuario con wp_create_user
	$user_id = wp_create_user($usuario_farmacia, $password_farmacia, $correo_farmacia);

	if (is_wp_error($user_id)) {
		wp_send_json_error('Hubo un problema al crear tu usuario. Por favor, inténtalo de nuevo más tarde.');
	}

	// Asignar rol y metadatos al usuario
	$u = new WP_User($user_id);
	$u->remove_role('subscriber');
	$u->add_role('dependiente');

	$wpdb->update(
		$wpdb->users,
		[
			'display_name' => $nombre_farmacia,
			'departamento' => $departamento_farmacia,
			'info_estado' => $info_estado
		],
		['ID' => $user_id],
		['%s', '%d', '%d'],
		['%d']
	);

	// Agregar metadatos al usuario
	update_user_meta($user_id, 'id_pais', $id_pais);
	update_user_meta($user_id, 'show_admin_bar_front', 'false');

	// Enviar correo al usuario
	$subject = 'Bienvenido/a a la plataforma';


	$message = "
	<div style='background-color: #f7f7f7; padding: 20px; font-family: Arial, sans-serif; color: #000;'>
		<div style='background-color: #ffffff; max-width: 600px; margin: 0 auto; padding: 20px; border-radius: 8px; border: 1px solid #dddddd;'>
			<h1 style='color: #01459c; font-size: 22px; text-align: center;'>¡Bienvenido/a, {$nombre_farmacia}!</h1>
			<p style='font-size: 16px; text-align: center; color: #000;'>Gracias por unirte a nuestra plataforma.</p>
			<p style='font-size: 14px; color: #555555; line-height: 1.6; text-align: center;'>Aquí tienes tus credenciales para acceder a la plataforma:</p>
			<div style='margin: 20px 0; text-align: center;'>
				<table style='width: 100%; max-width: 400px; margin: 0 auto; font-size: 14px; color: #555555; text-align: left; border-collapse: collapse;'>
					<tr>
						<td style='padding: 8px; border: 1px solid #dddddd;'><strong>Usuario:</strong></td>
						<td style='padding: 8px; border: 1px solid #dddddd;'>{$usuario_farmacia}</td>
					</tr>
					<tr>
						<td style='padding: 8px; border: 1px solid #dddddd;'><strong>Contraseña:</strong></td>
						<td style='padding: 8px; border: 1px solid #dddddd;'>{$password_farmacia}</td>
					</tr>
				</table>
			</div>
			<p style='font-size: 14px; color: #555555; line-height: 1.6; text-align: center;'>Para iniciar sesión en la plataforma, haz clic en el siguiente botón:</p>
			<div style='text-align: center; margin: 20px 0;'>
				<a href='" . site_url('/login') . "' 
				   style='background-color: #01459c; color: #ffffff; padding: 10px 20px; border-radius: 8px; text-decoration: none; font-size: 16px; display: inline-block;'>
					Iniciar Sesión
				</a>
			</div>
			<p style='font-size: 14px; color: #555555; line-height: 1.6; text-align: center;'>Para aprender a usar la plataforma, haz clic en el siguiente botón:</p>
			<div style='text-align: center; margin: 20px 0;'>
				<a href='https://drive.google.com/drive/folders/1OK6T0v95nntdQUf8r4gXwE-TyOmDUIeR?usp=sharing' 
				   style='background-color: #fcb536; color: #ffffff; padding: 10px 20px; border-radius: 8px; text-decoration: none; font-size: 16px; display: inline-block;'>
					Ver Tutoriales
				</a>
			</div>
			<p style='font-size: 14px; color: #555555; text-align: center; margin-top: 20px;'>
				Gracias por confiar en nuestra plataforma. Estamos aquí para ayudarte en todo lo que necesites.
			</p>
		</div>
	</div>
	";


	$headers = [
		'Content-Type: text/html; charset=UTF-8',
	];

	wp_mail($correo_farmacia, $subject, $message, $headers);

	// Respuesta de éxito
	wp_send_json_success('Farmacia creada exitosamente! Hemos enviado un correo con tus credenciales de acceso.');
}
