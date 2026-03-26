<?php 
function a_optener_productos(){
	//-----Busca Farmacias -------
	$mensaje=['mensaje'=>'Error verificar'];
	$id_post=absint($_POST['id_post']);
	
		global $wpdb;
		
		$tablaProductos=$wpdb->prefix.'atulado_productos';
		$id_producto=absint($_POST['id_producto']);
		$productos=$wpdb->get_row($wpdb->prepare(
			"SELECT * FROM ".$tablaProductos." WHERE id=%d ORDER BY nombre ASC",$id_producto));
		wp_send_json($productos);
		
	
	wp_send_json($mensaje);
}
