<?php 
function a_optener_departamentos(){
	if($_POST){
		$id_post=absint($_POST['id_post']);
		//if(($id_post==14 || $id_post==52 ) && wp_verify_nonce($_POST['nonce'], get_permalink($id_post))){
			global $wpdb;
			$id_pais=absint($_POST['id_pais']);
			$pais=$wpdb->get_results($wpdb->prepare("
					SELECT * FROM ".$wpdb->prefix."atulado_paises where id=%d ORDER BY id ASC
				",$id_pais));
			$departamentos=$wpdb->get_results($wpdb->prepare("
					SELECT * FROM ".$wpdb->prefix."atulado_departamentos where id_pais=%d ORDER BY id ASC
				",$id_pais));
			$datos=([
				'pais'=>$pais,
				'departamentos'=>$departamentos
			]);
			wp_send_json($datos);
		/*}else{
			wp_die();
		}*/
	}else{
		wp_die();
	}
}
