<?php 
function a_login_panel() {
	$status = ['status' => 1];
	$nonce = isset($_POST['_wpnoncekey']) ? $_POST['_wpnoncekey'] : '';
	$id_post = absint($_POST['id_post']);

	if (!isset($_POST['user'], $_POST['pass'])) {
		$status = ['mensaje' => 'Necesita ingresar su usuario y contraseña'];
		wp_send_json($status);
	}

	$username = sanitize_text_field($_POST['user']);
	$password = sanitize_text_field($_POST['pass']);

	$user = wp_authenticate($username, $password);

	if (is_wp_error($user)) {
		$status = ['mensaje' => 'Error en usuario o contraseña'];
		wp_send_json($status);
	}

	$user_id = $user->ID;
	$id_pais = get_user_meta($user_id, 'id_pais', true);

	if (!in_array((int)$id_pais, [0, 3, 4, 5])) {
		$status = ['mensaje' => 'No tienes acceso al sistema desde tu país.'];
		wp_send_json($status);
	}

	// Ahora sí, iniciar sesión manualmente
	wp_set_current_user($user_id);
	wp_set_auth_cookie($user_id, true); // true = recordar sesión

	$role = $user->roles[0] ?? 'noRole';

	if ($role == 'admin') {
		$status = [
			'status' => 3,
			'url_redirect' => get_permalink(64)
		];
	} elseif ($role == 'finanzas') {
		$status = [
			'status' => 3,
			'url_redirect' => get_permalink(123)
		];
	} else {
		$status = ['status' => 2];
	}

	wp_send_json($status);
}
