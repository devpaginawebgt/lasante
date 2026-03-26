<?php 
function a_optener_farmacias(){
	//-----Busca Farmacias -------
	$mensaje=['mensaje'=>'Error verificar'];
	$id_post=absint($_POST['id_post']);
	//if(wp_verify_nonce($_POST['nonce'], get_permalink($id_post))){
		global $wpdb;

		$buscar_departamentos=absint($_POST['id_departamento']);
		$buscar_cadena=absint($_POST['id_cadena']);
		if($buscar_cadena==999){
			$farmacias=$wpdb->get_results($wpdb->prepare("
					SELECT * FROM ".$wpdb->prefix."atulado_farmacias_guatemala 
					where id_departamento=%d ORDER BY municipio ASC, sucursal ASC",
					$buscar_departamentos
				));
			wp_send_json($farmacias);
		}else{
			$farmacias=$wpdb->get_results($wpdb->prepare("
					SELECT * FROM ".$wpdb->prefix."atulado_farmacias_guatemala 
					where id_departamento=%d and id_cadena=%d ORDER BY municipio ASC, sucursal ASC",
					$buscar_departamentos, $buscar_cadena
				));
			wp_send_json($farmacias);
		}
	//}
	wp_send_json($mensaje);
}
