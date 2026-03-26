<?php 
/**
 * The template for displaying all single posts
 * Template Name: Asignar Paises
 */
get_header();
global $wpdb;
/*
//Buscar usuarios
$args = array(
	//'role'    => 'dependiente',
	'role'    => 'admin_dependientes',
    'orderby' => 'user_nicename',
    'order'   => 'ASC'
);
$users = get_users( $args );
echo '<ul>';
foreach ( $users as $user ) {
	echo '<li>'. esc_html( $user->display_name ) . '[' . esc_html( $user->ID ) . ']</li>';
	add_user_meta( $user->ID, 'id_pais', 1);
}
echo '</ul>';
*/

//Agregar Doctores

/*

$doctores[]='SOTO  CALVO ALAN ';
$doctores[]='SUAREZ MORA ANA LORENA';
$doctores[]='TELICA GONZALEZ LARRY MARTIN';
$doctores[]='VALDELAMAR TAMARA CARLOS ARTURO';
$doctores[]='VALERIN LOAIZA KATHERINE';
$doctores[]='VALLEJOS TORRES JERONIMO SEBASTIAN';
$doctores[]='VALVERDE HERRERA JUAN DIEGO';
$doctores[]='VALVERDE MORALES MIGUEL BENITO';
$doctores[]='VALVERDE MURILLO GERMAN MAURICIO';
$doctores[]='VARGAS ARLEY JOSE GUILLERMO';
$doctores[]='VARGAS GOMEZ KATTIA ';
$doctores[]='VARGAS LEON WALTER RONALD';
$doctores[]='VARGAS SIMPUY SUGEN';
$doctores[]='VARGAS SOLORZANO JEANNETH';
$doctores[]='VARGAS SOLORZANO MANRIQUE ';




foreach($doctores as $doctor){
	$nombre_tabla='atulado_doctores_cr';
    $registro_compra=([
        'nombre'=>      $doctor,
    ]);
    //Formato
    $formato=array('%s');
    //Guardar
    $guardarBD=guardarBD($nombre_tabla, $registro_compra,$formato);
}

//Agregar a Panama
*/


$farmacia1[]=array('farmavalue_CR34','CR34@gmail.com','CR34','farmavalue21');
$farmacia1[]=array('farmavalue_CR35','CR35@gmail.com','CR35','farmavalue21');
$farmacia1[]=array('farmavalue_CR36','CR36@gmail.com','CR36','farmavalue21');
$farmacia1[]=array('farmavalue_CR37','CR37@gmail.com','CR37','farmavalue21');
$farmacia1[]=array('farmavalue_CR38','CR38@gmail.com','CR38','farmavalue21');
$farmacia1[]=array('farmavalue_CR39','CR39@gmail.com','CR39','farmavalue21');

/*

$contador=567;
foreach($farmacia1 as $farmacia){
	$user_id=wp_create_user($farmacia[0], $farmacia[3], $farmacia[1] );
	if($user_id){
		add_user_meta( $user_id, 'id_farmacia', $contador);
		add_user_meta( $user_id, 'id_pais', 5);
		update_user_meta($user_id, 'show_admin_bar_front', 'false');
		$u = new WP_User( $user_id );
		global $wpdb;
		$u->remove_role( 'subscriber' );
		// Add role
		//$u->add_role( 'admin_dependientes' );
		$u->add_role( 'dependiente' );
		//Actualizar
		$usuario=([
			'display_name'=>					$farmacia[2]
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
		$contador++;	

	}else{
		var_dump($farmacia);
	}
	
	
}
/*
$users = get_users(array(
    'meta_key'     => 'id_pais',
    'meta_value'   => '2',
    'meta_compare' => '=',
));
$i=1;
foreach($users as $usuario){
	echo $i.'-'.$usuario->data->ID.'<br>';
	//update_user_meta($usuario->data->ID,'id_farmacia', 201);
	$i++;
}*/

?>

<h1>Entro</h1>
<?php get_footer(); ?>