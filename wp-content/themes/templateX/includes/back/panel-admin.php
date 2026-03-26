<?php 

function a_panel_administrativo(){
	$mensaje=['mensaje'=>'Error al guardar no entro Post'];

	if($_POST){

		$id_post=absint($_POST['id_post']);
		$procedimiento=absint($_POST['procedimiento']);
		$procedimiento2=sanitize_text_field($_POST['procedimiento2']);


		$mensaje=['mensaje'=>'Error al guardar, entro Post'];
		//-----Busca departamentos -------
		if($procedimiento==1){
			global $wpdb;

			$buscar_departamentos=absint($_POST['id_pais']);
			$departamentos=$wpdb->get_results($wpdb->prepare("
					SELECT * FROM ".$wpdb->prefix."atulado_departamentos 
					where id_pais=%d ORDER BY nombre ASC",
					$buscar_departamentos
				));
			wp_send_json($departamentos);
		}
		//Eliminar departamento
		if($procedimiento==2){
			global $wpdb;

			$id_departamento=absint($_POST['id_departamento']);
			$tabla=$wpdb->prefix."atulado_departamentos";

			$eliminar=$wpdb->delete($tabla,array( 'id' => $id_departamento ), array( '%d' ));
			if($eliminar){
				$mensaje=['mensaje'=>$id_departamento];
				wp_send_json($mensaje);
			}else{
				$mensaje=['mensaje'=>'Error al eliminar'];
				wp_send_json($mensaje);
			}
			
		}
		//Agregar Departamento
		if($procedimiento==3){
			global $wpdb;
			$mensaje=['mensaje'=>'Datos Guardados'];
			//Tabla
			$nombre_tabla=$wpdb->prefix.'atulado_departamentos';
			//Datos
			$departamento=([
				'id_pais'=>					absint($_POST['id_pais']),
				'nombre'=>					sanitize_text_field($_POST['nombre_departamento'])
			]);
			//Formato
			$formato=array('%d','%s');
			//Guardar
			$guardar=$wpdb->insert($nombre_tabla,$departamento,$formato);
			if($guardar){
				$buscar_departamentos=absint($_POST['id_pais']);
				$departamentos=$wpdb->get_results($wpdb->prepare("
					SELECT * FROM ".$wpdb->prefix."atulado_departamentos 
					where id_pais=%d ORDER BY nombre ASC",
					$buscar_departamentos
				));
				wp_send_json($departamentos);
			}else{
				$mensaje=null;
				wp_send_json($mensaje);
			}
		}
		//Actualizar Departamento
		if($procedimiento==4){
			global $wpdb;
			$mensaje=['mensaje'=>'Datos actualizados'];
			//Tabla
			$nombre_tabla=$wpdb->prefix.'atulado_departamentos';
			//Actualizar
			$departamento=([
				'nombre'=>					sanitize_text_field($_POST['nombre_departamento'])
			]);
			//Where
			$condicion=([
				'id'=>						absint($_POST['id_departamento'])
			]);

			//Actualizar
			$actualizar=$wpdb->update( 
				$nombre_tabla, 
				$departamento, 
				$condicion, 
				array( 
					'%s'
				), 
				array( '%d' ) 
			);
			if($actualizar){
				$buscar_departamentos=absint($_POST['id_pais']);
				$departamentos=$wpdb->get_results($wpdb->prepare("
					SELECT * FROM ".$wpdb->prefix."atulado_departamentos 
					where id_pais=%d ORDER BY nombre ASC",
					$buscar_departamentos
				));
				wp_send_json($departamentos);
			}else{
				$mensaje=null;
				wp_send_json($mensaje);
			}
		}

		//Buscar doctores alfebeticamente
		if($procedimiento==5){
			global $wpdb;
			$buscar_doctor=sanitize_text_field($_POST['letra_doc']).'%';
			$doctores=$wpdb->get_results($wpdb->prepare("
					SELECT * FROM ".$wpdb->prefix."atulado_doctores 
					where nombre LIKE %s ORDER BY nombre ASC",
					$buscar_doctor
				));
			wp_send_json($doctores);
		}
		//Eliminar doctor
		if($procedimiento==6){
			global $wpdb;

			$id_doctor=absint($_POST['id_doctor']);
			$tabla=$wpdb->prefix."atulado_doctores";

			$eliminar=$wpdb->delete($tabla,array( 'id' => $id_doctor ), array( '%d' ));
			if($eliminar){
				$mensaje=['mensaje'=>$id_doctor];
				wp_send_json($mensaje);
			}else{
				$mensaje=['mensaje'=>'Error al eliminar'];
				wp_send_json($mensaje);
			}
			
		}
		//Agregar Doctores
		if($procedimiento==7){
			global $wpdb;
			$mensaje=['mensaje'=>'Datos Guardados'];
			//Tabla
			$nombre_tabla=$wpdb->prefix.'atulado_doctores';
			//Datos
			$doctor=([
				'nombre'=>					sanitize_text_field($_POST['nombre_doctor'])
			]);
			//Formato
			$formato=array('%s');
			//Guardar
			$guardar=$wpdb->insert($nombre_tabla,$doctor,$formato);
			if($guardar){
				$buscar_doctor='A%';
				$doctores=$wpdb->get_results($wpdb->prepare("
					SELECT * FROM ".$wpdb->prefix."atulado_doctores 
					where nombre LIKE %s ORDER BY nombre ASC",
					$buscar_doctor
				));
				wp_send_json($doctores);
			}else{
				$mensaje=null;
				wp_send_json($mensaje);
			}
		}
		//Actualizar Doctor
		if($procedimiento==8){
			global $wpdb;
			//Tabla
			$nombre_tabla=$wpdb->prefix.'atulado_doctores';
			//Actualizar
			$doctor=([
				'nombre'=>					sanitize_text_field($_POST['nombre_doctor'])
			]);
			//Where
			$condicion=([
				'id'=>						absint($_POST['id_doctor'])
			]);

			//Actualizar
			$actualizar=$wpdb->update( 
				$nombre_tabla, 
				$doctor, 
				$condicion, 
				array( 
					'%s'
				), 
				array( '%d' ) 
			);
			if($actualizar){
				$mensaje=['mensaje'=>'Doctor actualizado'];
				wp_send_json($mensaje);
			}else{
				$mensaje=['mensaje'=>'Error en el ingreso del doctor'];
				wp_send_json($mensaje);
			}
		}
		//-----Busca Farmacias -------
		if($procedimiento==9){
			global $wpdb;

			$buscar_departamentos=absint($_POST['id_departamento']);
			$buscar_cadena=absint($_POST['id_cadena']);
			$farmacias=$wpdb->get_results($wpdb->prepare("
					SELECT * FROM ".$wpdb->prefix."atulado_farmacias_guatemala 
					where id_departamento=%d and id_cadena=%d ORDER BY municipio ASC, sucursal ASC",
					$buscar_departamentos, $buscar_cadena
				));
			wp_send_json($farmacias);
		}
		//Agregar Farmacia
		if($procedimiento==10){
			global $wpdb;
			$mensaje=['mensaje'=>'Datos Guardados'];
			//Tabla
			$nombre_tabla=$wpdb->prefix.'atulado_farmacias_guatemala';
			//Datos
			$farmacias=([
				'id_cadena'=>				absint($_POST['id_cadena']),
				'id_departamento'=>			absint($_POST['id_departamento']),
				'sucursal'=>				sanitize_text_field($_POST['sucursa']),
				'telefono'=>				sanitize_text_field($_POST['telefono']),
				'direccion'=>				sanitize_text_field($_POST['direccion']),
				'municipio'=>				sanitize_text_field($_POST['municipio'])
			]);
			//Formato
			$formato=array('%d','%d','%s','%s','%s','%s');
			//Guardar
			$guardar=$wpdb->insert($nombre_tabla,$farmacias,$formato);
			if($guardar){
				$id_cadena=absint($_POST['id_cadena']);
				$id_departamento=absint($_POST['id_departamento']);

				$farmacias=$wpdb->get_results($wpdb->prepare("
					SELECT * FROM ".$nombre_tabla." 
					where id_cadena=%d and id_departamento=%d ORDER BY municipio ASC, sucursal ASC",
					$id_cadena,$id_departamento
				));
				wp_send_json($farmacias);
			}else{
				$mensaje=null;
				wp_send_json($mensaje);
			}
		}
		//Eliminar Farmacia
		if($procedimiento==11){
			global $wpdb;

			$id_farmacia=absint($_POST['id_farmacia']);
			$tabla=$wpdb->prefix."atulado_farmacias_guatemala";

			$eliminar=$wpdb->delete($tabla,array( 'id' => $id_farmacia ), array( '%d' ));
			if($eliminar){
				$mensaje=['mensaje'=>$id_farmacia];
				wp_send_json($mensaje);
			}else{
				$mensaje=['mensaje'=>'Error al eliminar'];
				wp_send_json($mensaje);
			}
			
		}

		if($procedimiento2=='guardar_dependiente'){
			
			$usuario=sanitize_text_field($_POST['usuario']);
			$email=sanitize_text_field($_POST['correo']);
			$nombre=sanitize_text_field($_POST['nombre']);
			$password=sanitize_text_field($_POST['password']);
			$idUsuario=get_current_user_id();
 			$id_farmacia=get_user_meta($idUsuario, 'id_farmacia',true);
			$id_pais=get_user_meta($idUsuario, 'id_pais',true);
			

			$user_id=wp_create_user( $usuario, $password, $email );

			$u = new WP_User( $user_id );
			if($user_id){
				$u = new WP_User( $user_id );
				// Remove role
				$u->remove_role( 'subscriber' );
				// Add role
				$u->add_role( 'dependiente' );
				add_user_meta( $user_id, 'id_farmacia', $id_farmacia);
				add_user_meta( $user_id, 'id_pais', $id_pais);
				$to = $email;
				$subject = 'Farmandina - Nuevo Usuario';
				$body= '<h1>Nuevo Usuario</h1><p>Usuario: '.$usuario.'</p><p>Password: '.$password.'</p><p>URL: <a href="'.get_permalink(39).'"/>Ir panel</a></p>';
				$headers = array('Content-Type: text/html; charset=UTF-8');
				$enviarCorreo=wp_mail( $to, $subject, $body, $headers );

				//Actualizar
				$usuario=([
					'display_name'=>					sanitize_text_field($_POST['nombre'])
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

				$mensaje=['mensaje'=>'Usuario creado'];
				wp_send_json($mensaje);

			}else{
				$mensaje=['mensaje'=>'Error al crear al usuario'];
				wp_send_json($mensaje);
			}
			
		}
		if($procedimiento2=='eliminar_dependiente'){
			$id_dependiente=absint($_POST['id_depediente']);
			wp_delete_user( $id_dependiente);		
			$mensaje=['mensaje'=>'Farmacia eliminada.'];
			wp_send_json($mensaje);
		}
		if($procedimiento2=='buscar_dependiente'){
			$id_dependiente=sanitize_text_field($_POST['id_dependiente']);
			$infoDependiente=usuarioInfoDependiente($id_dependiente);
			if($infoDependiente){
				wp_send_json($infoDependiente);
			}else{
				$mensaje=['mensaje'=>'No existe el DPI o Passaporte en nuestro sistema, favor registrarlo.'];
				wp_send_json($mensaje);
			}
			
		}
		if($procedimiento2=='enviar_credenciales'){
			global $wpdb;
			$id_dependiente=sanitize_text_field($_POST['id_dependiente']);
			$password=sanitize_text_field($_POST['password']);
			if(!$password){
				$password='farmacia1';
			}

			wp_set_password( $password, $id_dependiente );
			$current_user = wp_get_current_user();
			$correoAdmin=$current_user->user_email;

			$to = array(sanitize_email($_POST['correo']),$correoAdmin);
			$subject = 'Farmandina - Password';
			$body= '<h1>Actualización de password</h1><p>Url: https://massalud.farmandina.gt/login/</p><p>Usuario: '.sanitize_text_field($_POST['usuario']).'</p><p>Password: '.$password.'</p>';
			$headers = array('Content-Type: text/html; charset=UTF-8');
			$enviarCorreo=wp_mail( $to, $subject, $body, $headers ); 

			$mensaje=['mensaje'=>'Datos enviados'];
			/*
			$cliente = curl_init();
			$urlGet='https://gutis-gt.com/cambiar-password/?password='.$password.'&correo='.$id_dependiente;
			curl_setopt($cliente, CURLOPT_URL, $urlGet);
			curl_setopt($cliente, CURLOPT_HEADER, 0);
			curl_setopt($curl, CURLOPT_RETURNTRANSFER, true); 
			$contenido = curl_exec($cliente);
			curl_close($cliente);	*/	
			wp_send_json($mensaje);			
			
		}
		//Fin de enviar credenciales
		if($procedimiento2=='actualizar_dependiente'){
			global $wpdb;
			$id_dependiente=sanitize_text_field($_POST['id_dependiente']);
			//Tabla
			$nombre_tabla=$wpdb->prefix.'users';
			//Actualizar
			$doctor=([
				'user_login'=>				sanitize_text_field($_POST['usuario']),
				'user_email'=>				sanitize_text_field($_POST['correo']),
				'display_name'=>			sanitize_text_field($_POST['nombre'])
			]);
			//Where
			$condicion=([
				'ID'=>						$id_dependiente
			]);

			//Actualizar
			$actualizar=$wpdb->update( 
				$nombre_tabla, 
				$doctor, 
				$condicion, 
				array( 
					'%s','%s','%s'
				), 
				array( '%d' ) 
			);
			if($actualizar){
				$password=sanitize_text_field($_POST['password']);
				if($password){
					wp_set_password( $password, $id_dependiente );

					$to = sanitize_email($_POST['correo']);
					$subject = 'Farmandina - Password';
					$body= '<h1>Actualización de password</h1><p>Url: https://massalud.farmandina.gt/login/</p><p>Usuario: '.sanitize_text_field($_POST['usuario']).'</p><p>Password: '.sanitize_text_field($_POST['password']).'</p>';
					$headers = array('Content-Type: text/html; charset=UTF-8');
					$enviarCorreo=wp_mail( $to, $subject, $body, $headers );

					$mensaje=['mensaje'=>'Datos Guardados'];
					
					wp_send_json($mensaje);
				}else{
					$mensaje=['mensaje'=>'Datos Guardados'];
					wp_send_json($mensaje);
				}
			}else{
				$mensaje=['mensaje'=>'Error al guardar los datos'];
				wp_send_json($mensaje);
			}
			
		}
		wp_send_json($mensaje);
	}
	wp_send_json($mensaje);
}