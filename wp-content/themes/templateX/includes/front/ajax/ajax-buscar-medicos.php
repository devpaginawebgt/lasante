<?php
function a_optener_medicos()
{
	if ($_POST) {
		$id_post = absint($_POST['id_post']);
		if ($id_post == 279) {
			$dpi = strtoupper(sanitize_text_field($_POST['dpi']));
			$limpiar = str_replace('MS', "", $dpi, $estatus);
			if ($estatus == 1) {
				$dpiVerificar = verificarID($limpiar);
			} else {
				$dpiVerificar = verificarDPID($dpi);
			}

			if ($dpiVerificar) {
				wp_send_json($dpiVerificar);
			} else {
				$mensaje = ['mensaje' => 'Debes inscribirte como dependiente en la parte izquierda para registrar factura.'];
				wp_send_json($mensaje);
			}
			exit();
		}
		//if(wp_verify_nonce($_POST['nonce'], get_permalink($id_post))){
		global $wpdb;
		$procedimiento = sanitize_text_field($_POST['procedimiento']);

		if ($procedimiento == 'verificar_dpi') {
			$dpi = sanitize_text_field($_POST['dpi']);
			$dpiVerificar = verificarDPI($dpi);
			if ($dpiVerificar) {
				$mensaje = ['mensaje' => 'Ya esta registrado el DPI o Pasaporte.'];
				wp_send_json($mensaje);
			} else {
				$mensaje = ['mensaje' => ''];
				wp_send_json($mensaje);
			}
		}


		if ($procedimiento == "obtenerDoctor") {
			$user = new WP_User(get_current_user_id());
			$userId = $user->ID;
			if ($userId) {
				$idPais = get_user_meta($userId, 'id_pais', true);
				if ($idPais == 2) {
					$search_sql = "SELECT id, nombre,colegiado FROM " . $wpdb->prefix . "atulado_doctores_hn WHERE";
				} elseif ($idPais == 3) {
					$search_sql = "SELECT id, nombre,colegiado FROM " . $wpdb->prefix . "atulado_doctores_pa WHERE";
				} elseif ($idPais == 4) {
					$search_sql = "SELECT id, nombre,colegiado FROM " . $wpdb->prefix . "atulado_doctores_ni WHERE";
				} elseif ($idPais == 5) {
					$search_sql = "SELECT id, nombre,colegiado FROM " . $wpdb->prefix . "atulado_doctores_cr WHERE";
				} elseif ($idPais == 6) {
					$search_sql = "SELECT id, nombre,colegiado FROM " . $wpdb->prefix . "atulado_doctores_do WHERE";
				} else {
					$search_sql = "SELECT id, nombre, colegiado FROM " . $wpdb->prefix . "atulado_doctores WHERE";
				}
			} else {
				if ($_SESSION['pais'] == 'HN') {
					$search_sql = "SELECT id, nombre,colegiado FROM " . $wpdb->prefix . "atulado_doctores_hn WHERE";
				} elseif ($_SESSION['pais'] == 'PA') {
					$search_sql = "SELECT id, nombre,colegiado FROM " . $wpdb->prefix . "atulado_doctores_pa WHERE";
				} elseif ($_SESSION['pais'] == 'NI') {
					$search_sql = "SELECT id, nombre,colegiado FROM " . $wpdb->prefix . "atulado_doctores_ni WHERE";
				} elseif ($_SESSION['pais'] == 'CR') {
					$search_sql = "SELECT id, nombre,colegiadoFROM " . $wpdb->prefix . "atulado_doctores_cr WHERE";
				} elseif ($_SESSION['pais'] == 'DO') {
					$search_sql = "SELECT id, nombre,colegiado FROM " . $wpdb->prefix . "atulado_doctores_do WHERE";
				} else {
					//Cualquiera
					$search_sql = "SELECT id, nombre,colegiado FROM " . $wpdb->prefix . "atulado_doctores WHERE";
				}
			}

			$buscar_medico = sanitize_text_field($_POST['medico']);

			$keywords = explode(" ", $buscar_medico);
			$keyCount = 0;
			foreach ($keywords as $keys) {
				if ($keyCount > 0) {
					$search_sql .= " AND";
				}
				$search_sql .= " nombre LIKE '%$keys%'";
				++$keyCount;
			}
			$search_sql .= " ORDER BY nombre ASC";

			$medicos_data = $wpdb->get_results($search_sql, ARRAY_A);

			wp_send_json($medicos_data);
		}
	} else {
		wp_die();
	}
}
