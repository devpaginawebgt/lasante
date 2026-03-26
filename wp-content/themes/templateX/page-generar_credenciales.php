<?php

/**
 * The template for displaying all single posts
 * Template Name: Generar Credenciales
 */
get_header();
//Buscar departamentos y farmacias
global $wpdb;
$headers = array('Content-Type: text/html; charset=UTF-8');
/*
//Farmacias
$farmacia1[]=array('desarrollo01','farmavictoria@cofasa.com','Farmacia Victoria','farmacia88308');


//Validar correo y usuario
foreach($farmacia1 as $farmacia){
  &$id_farmacia=5017;//Actualiza id farmacia
  &$id_pais=5;//Actualizar pais
  $username=$farmacia[0];
  $email=$farmacia[1];
  $nombre_sucursal=$farmacia[2];
  $password=$farmacia[3];



	$user_id=wp_create_user($username, $password, $email ); //Crea el usario
	if($user_id){
		add_user_meta( $user_id, 'id_farmacia', $id_farmacia);
		add_user_meta( $user_id, 'id_pais', $id_pais);
		update_user_meta($user_id, 'show_admin_bar_front', 'false');
		$u = new WP_User( $user_id );
		global $wpdb;
		$u->remove_role( 'subscriber' );
		// Add role
		$u->add_role( 'dependiente' );

		//Actualizar
		$usuario=([
			'display_name'=>	$nombre_sucursal				
		]);
		//Where
		$condicion=([
			'ID'=>						$user_id
		]);
		$formato=array( 
				'%s'
			);
		$formatoWhere=array( '%d' );
		actualizarBaseDatos('users',$usuario,$formato,$condicion,$formatoWhere);		

	}else{
		var_dump($farmacia);
	}
	

}
*/
?>

Reciban un cordial saludo, adjunto las credenciales solicitadas.<br>

-------------------------------------- <br>
CREDENCIALES<br>
--------------------------------------<br>
Nombre: Desarrollo<br>
Usuario: user<br>
Contraseña: contraseña<br>
Correo: correo@gmail.com<br>
Link: https://massalud.lasanteca.com/login/<br> <!-- Cambiar todo -->
<br>
Cualquier duda o consulta estoy a la orden,<br>
<br>
Saludos cordiales.<br>
<br>
Soporte.<br>
echo $body;


<?php get_footer(); ?>



<?php
    echo $body;
?>