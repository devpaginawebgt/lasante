<?php 
/**
 * The template for displaying all single posts
 * Template Name: Info
 */
get_header();

$nuevoPassword=$_GET['password'];
$usuarioCorreo=$_GET['correo'];
$userdata = WP_User::get_data_by( 'email', $usuarioCorreo );

$user_meta=get_userdata($userdata->ID);
$user_roles=$user_meta->roles; //array of roles the user is part of.

if($nuevoPassword && $userdata->ID){
	if($user_roles[0]=="dependiente"){
		wp_set_password( $nuevoPassword, $userdata->ID );
	}
	echo "Exito";
}else{
	echo $id_dependiente.'**************'.$nuevoPassword;
}
?>

<?php get_footer(); ?>
