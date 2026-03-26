<?php 

function a_panel_farmaceutico(){
	$id_post=absint($_POST['id_post']);
	if(wp_verify_nonce($_POST['nonce'], get_permalink($id_post)) || $_POST['nonce']){
		$procedimiento=sanitize_text_field($_POST['procedimiento']);
		
		if ($procedimiento == 'guardar_departamento') {
			global $wpdb;
		
			$departamento = $_POST['id_departamento'];
			$estado = $_POST['info_estado'];
			$id = $_POST['id_user'];
		
			$usuarios = $wpdb->prefix . 'users';
			$uservalidar = $wpdb->get_row($wpdb->prepare("SELECT * FROM " . $usuarios . " WHERE  id = %d", $id));
			if ($uservalidar->info_estado == 0) {
				$wpdb->update($usuarios, array(
					'departamento' => $departamento,
					'info_estado' => $estado,
				), array('id' => $id));
			}
		}

		if ($procedimiento == 'pacienteTieneDoctor') {
			global $wpdb;

			$doctoresPacientes = $wpdb->prefix . 'atulado_doctores_pacientes';

			// Obtener los datos enviados desde el formulario
			$id_paciente = intval($_POST['id_paciente']);
			$id_producto = intval($_POST['id_producto']);


			// Consulta SQL para verificar si el paciente tiene un doctor asignado para el producto enviado
			$query = $wpdb->prepare("
			SELECT id_doctor 
			FROM $doctoresPacientes
			WHERE id_paciente = %d 
			AND id_producto = %d
			", $id_paciente, $id_producto);

			$doctor = $wpdb->get_row($query);


			if ($doctor) {
				// Si se encuentra un registro, $doctor contendrá la información del médico asignado
				wp_send_json_success([
					'mensaje' => 'El paciente ya tiene un médico asignado para este producto.',
					'necesita_medico' => false,
					'doctor_id' => $doctor->id_doctor // Puedes devolver esta información si es útil
				]);
			} else {
				// Si no se encuentra un registro, $doctor será null
				wp_send_json_success([
					'mensaje' => 'El paciente no tiene médicos asignados para este producto.',
					'necesita_medico' => true
				]);
			}
		}

		if ($procedimiento == 'guardarAsignacionDoctor') {
			global $wpdb;

			$id_paciente = intval($_POST['id_paciente']);
			$id_doctor = intval($_POST['id_doctor']);
			$nombre_medico = isset($_POST['nombre_medico']) ? sanitize_text_field($_POST['nombre_medico']) : '';
			$colegiado = sanitize_text_field($_POST['colegiado']);
			$id_producto = intval($_POST['id_producto']);
			$doctoresPacientes = $wpdb->prefix . 'atulado_doctores_pacientes';

			$user = new WP_User(get_current_user_id());
			$userId = $user->ID;
			$idPais = get_user_meta($userId, 'id_pais', true);

			switch ($idPais) {
				case 2:
					$table_name = $wpdb->prefix . "atulado_doctores_hn";
					break;
				case 3:
					$table_name = $wpdb->prefix . "atulado_doctores_pa";
					break;
				case 4:
					$table_name = $wpdb->prefix . "atulado_doctores_ni";
					break;
				case 5:
					$table_name = $wpdb->prefix . "atulado_doctores_cr";
					break;
				case 6:
					$table_name = $wpdb->prefix . "atulado_doctores_do";
					break;
				default:
					$table_name = $wpdb->prefix . "atulado_doctores";
					break;
			}

			// Si $id_doctor es 0, verificar si el nombre del médico y el colegiado ya existen
			if ($id_doctor == 0 && !empty($nombre_medico)) {
				$doctor_existente = $wpdb->get_row($wpdb->prepare(
					"SELECT id FROM $table_name WHERE nombre = %s OR colegiado = %s",
					$nombre_medico,
					$colegiado
				));

				if ($doctor_existente) {
					wp_send_json_error(['mensaje' => 'El nombre del médico o el número de colegiado ya existen en el sistema.']);
					exit;
				}

				// Crear un nuevo doctor
				$wpdb->insert(
					$table_name,
					array(
						'nombre' => strtoupper($nombre_medico),
						'colegiado' => $colegiado,
					),
					array('%s', '%s')
				);

				$id_doctor = $wpdb->insert_id;

				if (!$id_doctor) {
					wp_send_json_error(['mensaje' => 'Error al crear el nuevo doctor.']);
					exit;
				}
			} else {
				// Verificar si el doctor ya existe y validar el colegiado
				$doctor = $wpdb->get_row($wpdb->prepare("SELECT colegiado FROM $table_name WHERE id = %d", $id_doctor));

				if (!$doctor) {
					wp_send_json_error(['mensaje' => 'El doctor especificado no existe.']);
					exit;
				}

				// Verificar si el doctor con ese id_producto ya está asignado al paciente
				$doctor_paciente_existente = $wpdb->get_var($wpdb->prepare(
					"SELECT id FROM $doctoresPacientes WHERE id_doctor = %d AND id_paciente = %d AND id_producto = %d",
					$id_doctor,
					$id_paciente,
					$id_producto
				));

				if ($doctor_paciente_existente) {
					wp_send_json_error(['mensaje' => 'El médico ya está asignado al paciente para este producto.']);
					exit;
				}

				// Verificar si el número de colegiado ya está asignado a otro doctor
				$colegiado_existente = $wpdb->get_var($wpdb->prepare(
					"SELECT id FROM $table_name WHERE colegiado = %s AND id != %d",
					$colegiado,
					$id_doctor
				));

				if ($colegiado_existente) {
					wp_send_json_error(['mensaje' => 'El número de colegiado ya está asignado a otro médico.']);
					exit;
				}

				// Si el colegiado esta vacio
				if (empty($doctor->colegiado)) {
					$updated = $wpdb->update(
						$table_name,
						array('colegiado' => $colegiado),
						array('id' => $id_doctor),
						array('%s'),
						array('%d')
					);

					if ($updated === false) {
						wp_send_json_error(['mensaje' => 'Error al actualizar el número de colegiado.']);
						exit;
					}
				}
			}

			// Proceder con la inserción en la tabla doctores_pacientes
			$inserted = $wpdb->insert(
				$doctoresPacientes,
				array(
					'id_paciente' => $id_paciente,
					'id_doctor' => $id_doctor,
					'id_producto' => $id_producto,
					'id_pais' => $idPais,
					'id_sucursal' => $userId,
					'fecha' => date('Y-m-d')
				),
				array('%d', '%d', '%d', '%d', '%d', '%s')
			);

			if ($inserted) {
				wp_send_json_success(['mensaje' => 'Doctor asignado correctamente al paciente.']);
				exit;
			} else {
				wp_send_json_error(['mensaje' => 'Error al asignar el doctor al paciente.']);
				exit;
			}
		}
		

		if($procedimiento=='verificar_dpi'){
			$dpi=sanitize_text_field($_POST['dpi']);
			$dpiVerificar=verificarDPI($dpi);
			if($dpiVerificar){
				wp_send_json($dpiVerificar);
			}else{
				$mensaje=['mensaje'=>'No existe el DPI o Passaporte en nuestro sistema, favor registrarlo.'];
				wp_send_json($mensaje);
			}
			
		}

		if($procedimiento=='verificar_dpi2'){
			$dpi=strtoupper(sanitize_text_field($_POST['dpi']));
			$limpiar = str_replace('MS', "", $dpi,$estatus);
			if($estatus==1){
				$dpiVerificar=verificarID($limpiar);
			}else{
				$dpiVerificar=verificarDPID($dpi);
			}
			
			if($dpiVerificar){
				wp_send_json($dpiVerificar);
			}else{
				$mensaje=['mensaje'=>'Debes inscribirte como dependiente en la parte izquierda para realizar registros.'];
				wp_send_json($mensaje);
			}
			
		}

		if ($procedimiento == 'verificar_dpi_dependiente') {
			global $wpdb;
			$numeroDocumento = sanitize_text_field($_POST['dpi']);
			$numeroDocumento = limpiarString($numeroDocumento);

			$existe_documento = $wpdb->get_var(
				$wpdb->prepare("					
					SELECT COUNT(*) 
					FROM   {$wpdb->prefix}atulado_dependientes
					WHERE  numero_documento = %s
				", $numeroDocumento)
			);

			if ($existe_documento > 0) {
				wp_send_json_error(['error' => 'Ya existe un dependiente registrado con este número de documento.']);
			}
			
			wp_send_json_success(['mensaje' => 'El número de documento del dependiente está disponible']);
		}

		if($procedimiento=='verificar_canje'){
			global $wpdb; 

			$user = new WP_User(get_current_user_id());

			if (empty($user)) {

  				wp_send_json([ 'mensaje' => 'Ocurrió un error al identificar el usuario de farmacia. Intenta de nuevo.' ]);

			}

			$userId = $user->ID;

			$id_pais = get_user_meta($userId, 'id_pais', true);
			
			$id_farmacia = get_user_meta($userId, 'id_farmacia', true);

			$canje=absint($_POST['cantidadCanje']);

			$idProducto = isset($_POST['idProducto']) ? absint($_POST['idProducto']) : 0;

			if (empty($idProducto)) {

				wp_send_json(['mensaje' => 'No se encontró la información del medicamento a canjear.']);

			}

			$verificacion_producto = verificar_producto_activo($idProducto, $id_pais, $id_farmacia);

			if ($verificacion_producto['error'] === true) {

				wp_send_json(['mensaje' => $verificacion_producto['mensaje']]);

			}

			$prouctoInfo = $verificacion_producto['producto'];

			$id_usuario = isset($_POST['id_usuario']) ? absint($_POST['id_usuario']) : 0;

			if (empty($id_usuario)) {

				wp_send_json(['mensaje' => 'No se encontró un paciente con esta información, verifica el número de documento.']);

			}

			$usuario=usuarioInfo($id_usuario);

			if (empty($usuario)) {

				wp_send_json(['mensaje' => 'No se encontró la información del paciente, por favor verifica el número de documento.']);

			}

  			$fechaPrograma=$usuario->fecha_inicio_programa;

  			if(verificarFecha($fechaPrograma,'-',true)){
  				
				// Obtenemos fecha actual, fecha de programa y fecha de renovacion en formato Datetime

				$fecha_actual = current_time('Y-m-d');
				$fecha_actual_dt = new DateTime($fecha_actual);
				$fecha_programa_dt = new DateTime($fechaPrograma);
				$fecha_renovacion_dt = (clone $fecha_programa_dt)->modify('+1 year');

				// Obtenemos los días faltantes para la renovación de canjes

				$dias_para_renovacion = ($fecha_renovacion_dt->diff($fecha_actual_dt))->days;

				// 06/02/2026 
            	// La plataforma renovará canjes si está a menos de 15 días de la fecha de renovación

            	$fecha_renovacion_dt->modify('-15 day');

				// Renovamos la fecha de programa si ya pasó la fecha de renovación 

				$renovar_canjes = $fecha_renovacion_dt <= $fecha_actual_dt;

  				// $dias=diasALaFecha($fechaPrograma);
				
			    if ($renovar_canjes === true) {

			      $nombre_tabla='atulado_pacientes';
			      $actualizarFecha=([
			        'fecha_inicio_programa'=> $fecha_actual
			      ]);

			      $formato=array('%s');
			      $whereFecha=([
			        'id'=>                      $id_usuario
			      ]);
			      $formatoWhere=array('%d');
			      $okActualizar=actualizarBaseDatos($nombre_tabla,$actualizarFecha,$formato,$whereFecha,$formatoWhere);
			      if(!$okActualizar){
			        //No se puedo actulizar fecha
			        echo 'Error en las fechas';
			        exit();
			      }
			      //Desactivar canjes
			      $nombre_tabla='atulado_canjes_admin';
			      $actualizarFecha=([
			          'inactivo'=>1
			      ]);
			      $formato=array('%d');
			      $whereFecha=([
			          'id_paciente'=>                      $id_usuario
			      ]);
			      $formatoWhere=array('%d');
			      $okActualizar=actualizarBaseDatos($nombre_tabla,$actualizarFecha,$formato,$whereFecha,$formatoWhere); 

			      $fechaPrograma = $fecha_actual;
				  $usuario->fecha_inicio_programa = $fecha_actual;
			    }
			    $canjesUtilizados=(int)numeroCanjesUtilizados($id_usuario,$idProducto);
			    $canjesUtilizadoActual=$canjesUtilizados+$canje;

			    $nombreTabla=$wpdb->prefix.'atulado_canje';

				$dias_vencimiento = obtener_dias_vencimiento_factura($idProducto, $id_farmacia);

				// Obtener fecha de facturas activas

				$fecha_actual = current_time("Y-m-d");
				
				$fecha_factura_activa = date("Y-m-d", strtotime("$fecha_actual - $dias_vencimiento days"));
				
				$productosCanjes=$wpdb->get_row($wpdb->prepare("
					SELECT SUM(cantidad-cantidades_utilizadas) AS cantidadT FROM ".$nombreTabla." 
					where id_paciente=%d and id_producto=%d and fecha>=%s and activo=0 ORDER BY id ASC",
					$id_usuario,$idProducto,$fecha_factura_activa
			  	));
				
			    //Cuantos se necesita para hacer un canje
			    $cantidadProducto=$canje*$prouctoInfo->condicion;
			    $productoDisponibles=(int)$productosCanjes->cantidadT;

			    if($cantidadProducto<=$productoDisponibles && $canjesUtilizadoActual<=$prouctoInfo->maximo_canjes){

					$canje_en_cadena = verificar_canje_en_cadena($id_usuario, $idProducto, $id_farmacia);

					if ($canje_en_cadena['error'] === true) {

						wp_send_json(['mensaje' => $canje_en_cadena['mensaje']]);

					}

			    	$mensaje=['mensaje'=>'Si posees canjes disponibles.'];

  					wp_send_json($mensaje);
					
			    }else{
					if($cantidadProducto>$productoDisponibles){
						$mensaje=['mensaje'=>'Falta registrar '.($cantidadProducto-$productoDisponibles).' producto para obtener el canje.'];
						wp_send_json($mensaje);
					}else{
						$mensaje=['mensaje'=>'El paciente ya alcanzo sus '.$prouctoInfo->maximo_canjes.' canjes anuales. Faltan '.$dias_para_renovacion.' días para su renovación'];
  						wp_send_json($mensaje);
					}
					
				}
  			}
  			$mensaje=['mensaje'=>'Error de fecha del programa'];
  			wp_send_json($mensaje);
		}
		//actualizar dependiente
		if($procedimiento=='actualizar_dependiente'){
			global $wpdb; 
			$tablaDep=$wpdb->prefix."atulado_dependientes";
									
			$actualizar_dependiente=([
				'nombre'=>				sanitize_text_field($_POST['nombre']),
				'apellido'=>			sanitize_text_field($_POST['apellido']),
				'direccion'=>			sanitize_text_field($_POST['direccion']),
				'sexo'=>				sanitize_text_field($_POST['sexo']),
				'correo_electronico'=>	sanitize_email($_POST['mail']),
				'celular'=>				'502'.absint($_POST['celular']),
				'numero_documento'=>	sanitize_text_field($_POST['dpiPasaporte']),
				'estatus'=>				1,
				'fecha_actulizacion'=>	current_time("Y-m-d"),
			]);
			$formato=array('%s','%s','%s','%d','%s','%s','%s','%d','%s');
			$whereCanje=([
				'id'=>                      absint($_POST['id_dependiente'])
			]);
			$formatoWhere=array('%d');
			$actualizar=$wpdb->update($tablaDep,$actualizar_dependiente,$whereCanje,$formato,$formatoWhere);
			$mensaje=['mensaje'=>'Datos actualizados correctamente'];
			wp_send_json($mensaje);

		}
		//Actualizar paciente
		if($procedimiento=='actualizar_paciente'){
			global $wpdb; 
			$tablaDep=$wpdb->prefix."atulado_pacientes";
									
			$actualizar_paciente=([
				'nombre'=>				sanitize_text_field($_POST['nombre']),
				'apellido'=>			sanitize_text_field($_POST['apellido']),
				'direccion'=>			sanitize_text_field($_POST['direccion']),
				'sexo'=>				sanitize_text_field($_POST['sexo']),
				'correo'=>				sanitize_email($_POST['mail']),
				'celular'=>				absint($_POST['celular']),
				'numero_documento'=>	sanitize_text_field($_POST['dpiPasaporte']),
				'estatus'=>				1,
				'id_dependiente'=>		absint($_POST['id_dependiente']),
				'fecha_actualizacion'=>		current_time("Y-m-d"),
			]);
			$formato=array('%s','%s','%s','%d','%s','%s','%s','%d','%d','%s');
			$whereCanje=([
				'id'=>                      absint($_POST['id_paciente'])
			]);
			$formatoWhere=array('%d');
			$actualizar=$wpdb->update($tablaDep,$actualizar_paciente,$whereCanje,$formato,$formatoWhere);
			$mensaje=['mensaje'=>'Datos actualizados correctamente'];
			wp_send_json($mensaje);

		}
		if($procedimiento=='anularFactura'){
			global $wpdb; 
			
			$idUsuario=get_current_user_id();
			$tablaCanjes=$wpdb->prefix."atulado_canje";
			//Verificar si esta utilizada
			
			$id_anular=absint($_POST['id_anular']);
			$mensaje_anular=sanitize_text_field($_POST['mensaje_anular']);
			$facturas=$wpdb->get_row($wpdb->prepare("
				SELECT * FROM ".$tablaCanjes." 
				where id=%d and activo=0 and cantidades_utilizadas=0 ORDER BY id ASC",
				$id_anular
			));
			if(empty($facturas)){
				$mensaje=['mensaje'=>'Ya se utilizo la factura, no se puede anular'];
  				wp_send_json($mensaje);
			}
		    //Datos actualizar
		    $actualizarCanje=([
		        'anulacion'=>                    $mensaje_anular,
				'id_usuario_anulacion'=>     $idUsuario,
				'activo'=>					1,
				'cantidades_utilizadas'=>	$facturas->cantidad
		    ]);
		    //Formato
		    $formato=array('%s','%d','%d','%d');
		    //Where
		    $whereCanje=([
		        'id'=>                      $id_anular
		    ]);
		    $formatoWhere=array('%d');
		    //Guardar
		    $actualizarCanje=$wpdb->update($tablaCanjes,$actualizarCanje,$whereCanje,$formato,$formatoWhere);
		    if(!$actualizarCanje){
		        $mensaje=['mensaje'=>'Error no se puedo actualizar los datos'];
				wp_send_json($mensaje);
			}
			$mensaje=['mensaje'=>'Factura anulada correctamente'];
			wp_send_json($mensaje);
		}
		$mensaje=['mensaje'=>'Error en en el procedimiento'];
		wp_send_json($mensaje);
		
	}

	/*
	if($_POST and wp_verify_nonce($_POST['nonce'], get_permalink($id_post))){
		$id_post=absint($_POST['id_post']);
		$procedimiento=absint($_POST['procedimiento']);
		//Busca paciente

		if(wp_verify_nonce($_POST['nonce'], get_permalink($id_post)) and $procedimiento==1){
			global $wpdb;

			$buscar_paciente=sanitize_text_field($_POST['codigo_paciente']);
			$paciente=$wpdb->get_row($wpdb->prepare("
					SELECT * FROM ".$wpdb->prefix."atulado_pacientes 
					where numero_documento LIKE %s",
					$buscar_paciente
				));
			wp_send_json($paciente);
		}
		//Guarda canje
		if(wp_verify_nonce($_POST['nonce'], get_permalink($id_post)) and $procedimiento==2){
			global $wpdb;
			$mensaje=['mensaje'=>'Se guardo correctamente.'];
			//Tabla
			$nombre_tabla=$wpdb->prefix.'atulado_canje';
			//Datos
			$j=0;
			foreach ($_POST['no_factura'] as $facturas) {
				$medicamentos['no_factura'][]=sanitize_text_field($facturas);
				$j++;
			}
			foreach ($_POST['cantidad'] as $medicamento) {
				$medicamentos['cantidadP'][]=absint($medicamento);
				$j++;
			}
			foreach ($_POST['id_medicamento'] as $medicamento) {
				$medicamentos['id_medicamento'][]=absint($medicamento);
			}
			$guardar=true;

			for ($i=0; $i < $j; $i++) { 
				if($medicamentos['no_factura'][$i] and $medicamentos['cantidadP'][$i] and $medicamentos['id_medicamento'][$i]){
					$facturas=$wpdb->get_row($wpdb->prepare("
							SELECT * FROM ".$wpdb->prefix."atulado_canje 
							where no_factura=%d and id_producto=%d ORDER BY id ASC",
							$medicamentos['no_factura'][$i],$medicamentos['id_medicamento'][$i]
						));

					if($facturas->id){
						$mensaje=['mensaje'=>'La factura ya esta ingresada en el sistema.'];
					}else{
						$canje=([
							'id_dependiente'=>				1,
							'id_paciente'=>					absint($_POST['id_paciente']),
							'no_factura'=>					$medicamentos['no_factura'][$i],
							'cantidad'=>					$medicamentos['cantidadP'][$i],
							'id_producto'=>					$medicamentos['id_medicamento'][$i],
							'fecha'=>						current_time("Y-m-d")
						]);
						//Formato
						$formato=array('%d','%d','%s','%d','%d','%s');
						//Guardar
						$guardarCanje=$wpdb->insert($nombre_tabla,$canje,$formato);
						if(!$guardarCanje){
							$guardar=false;
							$str   = htmlspecialchars( $wpdb->last_result, ENT_QUOTES );
					        $query = htmlspecialchars( $wpdb->last_query, ENT_QUOTES );
					        $mensaje=['mensaje'=>$str.'---'.$query];
						}
					}
					
				}
				
			}
			
			if($guardar){
				$mensaje=['mensaje'=>'Se guardo correctamente.'];
				wp_send_json($mensaje);
			}else{
				wp_send_json($mensaje);
			}
	    	
		}
		//Verificar canje productos
		if(wp_verify_nonce($_POST['nonce'], get_permalink($id_post)) and $procedimiento==3){
			global $wpdb;

			$id_paciente=absint($_POST['id_paciente']);
			$id_medicamento=absint($_POST['id_medicamento']);
			$id_factura=absint($_POST['id_factura']);

			$facturas=$wpdb->get_row($wpdb->prepare("
					SELECT * FROM ".$wpdb->prefix."atulado_canje 
					where no_factura=%d and id_producto=%d ORDER BY id ASC",
					$id_factura,$id_medicamento
				));

			if($facturas->id){
				$mensaje=['mensaje'=>'La factura ya esta ingresada en el sistema.'];
				wp_send_json($mensaje);
			}
			
		}
		/*
		if(wp_verify_nonce($_POST['nonce'], get_permalink($id_post)) and $procedimiento==3){
			global $wpdb;

			$id_paciente=absint($_POST['id_paciente']);
			$id_medicamento=absint($_POST['id_medicamento']);

			$productosCanjes=$wpdb->get_results($wpdb->prepare("
					SELECT * FROM ".$wpdb->prefix."atulado_canje 
					where id_paciente=%d and id_producto=%d ORDER BY id ASC",
					$id_paciente,$id_medicamento
				));
			$producto=$wpdb->get_row($wpdb->prepare("
					SELECT * FROM ".$wpdb->prefix."atulado_productos 
					where id=%d",
					$id_medicamento
				));
			$fechaInicial="";
			$fechaFinal="";
			$nombre=$producto->nombre;
			$recibe=$producto->recibe;
			$maximo_canjes=$producto->maximo_canjes;
			$descripcion=$producto->descripcion;
			$condicion=$producto->condicion;

			$numero_canjes=0;
			foreach ($productosCanjes as $productoCanje) {

				//Sumar canjes
				if(!$fechaInicial){
					$fechaInicial=$productoCanje->fecha;
				}
				$fechaFinal=$productoCanje->fecha;
				$numero_canjes=$numero_canjes+$productoCanje->numero_canjes;
			}

			if($numero_canjes<$maximo_canjes){
				$informacion_canje=[
					'nombre'		=>$nombre,
					'recibe'		=>$recibe,
					'canjes_disponibles'=>$maximo_canjes-$numero_canjes,
					'maximo_canjes'	=>$maximo_canjes,
					'descripcion'	=>$descripcion,
					'condicion'		=>$condicion,
					'numero_canjes'	=>$numero_canjes,
					'fechaInicial'	=>$fechaInicial,
					'fechaFinal'	=>$fechaFinal
				];
				wp_send_json($informacion_canje);
			}else{
				$mensaje=['mensaje'=>'Maximo de cajes permitido'];
				wp_send_json($mensaje);
			}
			
		}

		if(wp_verify_nonce($_POST['nonce'], get_permalink($id_post)) and $procedimiento==4){
			global $wpdb;
			
			$tablaProductos=$wpdb->prefix.'atulado_productos';
			$id_producto=absint($_POST['id_producto']);
			$productos=$wpdb->get_row($wpdb->prepare(
				"SELECT * FROM ".$tablaProductos." WHERE id=%d ORDER BY nombre ASC",$id_producto));
			wp_send_json($productos);
			
		}
		//Cargar canjes disponibles
		if(wp_verify_nonce($_POST['nonce'], get_permalink($id_post)) and $procedimiento==5){
			global $wpdb;

			$dpi_paciente=sanitize_text_field($_POST['codigo_paciente']);
			$paciente=$wpdb->get_row($wpdb->prepare("
					SELECT * FROM ".$wpdb->prefix."atulado_pacientes 
					where numero_documento LIKE %s",
					$dpi_paciente
				));
			$id_paciente=$paciente->id;

			$tablaCanjes=$wpdb->prefix."atulado_canje";
			$tablaProductos=$wpdb->prefix."atulado_productos";

			$productosCanjes=$wpdb->get_results($wpdb->prepare("
              SELECT producto.nombre,producto.condicion,producto.maximo_canjes,canje.id_producto, sum(canje.cantidad) AS cantidad_producto , sum(canje.cantidades_utilizadas) AS cantidad_producto_utilizada
              FROM $tablaProductos AS producto, $tablaCanjes AS canje  
              where canje.id_paciente=%s and producto.id=canje.id_producto
              GROUP BY canje.id_producto 
              ORDER BY canje.id_producto ASC",
              $id_paciente
          )); 

			$informacionCanje['infoCliente']=$paciente;
			$informacionCanje['infoCanje']=$productosCanjes;
			if($productosCanjes){
				wp_send_json($informacionCanje);
			}else{
				$mensaje=['mensaje'=>'No posee canjes disponibles'];
				wp_send_json($mensaje);
			}
			
		}
		//Aplicar canje
		if(wp_verify_nonce($_POST['nonce'], get_permalink($id_post)) and $procedimiento==6){
			global $wpdb;

			$id_paciente=absint($_POST['id_paciente']);
			$id_medicamento=absint($_POST['id_medicamento']);
			$cantidad_canje=absint($_POST['cantidad_canje']);


			$tablaCanjes=$wpdb->prefix."atulado_canje";

			$paciente=$wpdb->get_row($wpdb->prepare("
		          SELECT * FROM ".$wpdb->prefix."atulado_pacientes 
		          where id=%d",
		          $id_paciente
		        ));

		  $producto=$wpdb->get_row($wpdb->prepare("
		          SELECT * FROM ".$wpdb->prefix."atulado_productos 
		          where id=%d",
		          $id_medicamento
		        ));

		  $totalCanjes=$wpdb->get_row($wpdb->prepare("
		          SELECT sum(cantidades_utilizadas) AS totalCanjes FROM $tablaCanjes  
		          where id_paciente=%s and id_producto=%s 
		          ORDER BY id ASC",
		          $id_paciente,$id_medicamento
		        )); 


		  $productosCanjes=$wpdb->get_results($wpdb->prepare("
		          SELECT * FROM $tablaCanjes  
		          where id_paciente=%s and id_producto=%s 
		          ORDER BY id ASC",
		          $id_paciente,$id_medicamento
		        )); 
		  $canjesMaximos=$producto->maximo_canjes;
		  $cantidad_producto=$producto->condicion*$cantidad_canje;
		  $maximoCantidad=$canjesMaximos*$producto->condicion;
		  if($cantidad_canje<=$canjesMaximos and $totalCanjes->totalCanjes<=$maximoCantidad ){
		    foreach ($productosCanjes as $canjes) {
		      if($canjes->activo==0){
		        $canjesActivos=$canjes->cantidad-$canjes->cantidades_utilizadas;
		        if($cantidad_producto>=$canjesActivos and $canjesActivos>0){
		          $cantidad_producto=$cantidad_producto-$canjesActivos;
		          //Actualizar tabla
		          $tablaCanjes=$wpdb->prefix."atulado_canje";
		          //Datos actualizar
		          $actualizarCanje=([
		              'activo'=>                    1,
		              'cantidades_utilizadas'=>     $canjes->cantidad
		          ]);
		          //Formato
		          $formato=array('%d','%d');
		          //Where
		          $whereCanje=([
		              'id'=>                      $canjes->id
		          ]);
		          $formatoWhere=array('%d');
		          //Guardar
		          $facturas[]=$canjes->no_factura;
		          $actualizarCanje=$wpdb->update($tablaCanjes,$actualizarCanje,$whereCanje,$formato,$formatoWhere);
		          if(!$actualizarCanje){
		            $mensaje=['mensaje'=>'Error'];
					wp_send_json($mensaje);
		          }
		        }else{
		          if($cantidad_producto>0 and $canjesActivos>0){
		            $cantidad_utilizados=$canjesActivos-$cantidad_producto;

		            //Actualizar tabla
		            $tablaCanjes=$wpdb->prefix."atulado_canje";
		            //Datos actualizar
		            $actualizarCanje=([
		                'activo'=>                    0,
		                'cantidades_utilizadas'=>     $cantidad_producto
		            ]);
		            //Formato
		            $formato=array('%d','%d');
		            //Where
		            $whereCanje=([
		                'id'=>                      $canjes->id
		            ]);
		            $formatoWhere=array('%d');
		            //Guardar
		            $facturas[]=$canjes->no_factura;
		            $cantidad_producto=0;
		            $actualizarCanje=$wpdb->update($tablaCanjes,$actualizarCanje,$whereCanje,$formato,$formatoWhere);
		            if(!$actualizarCanje){
		              $mensaje=['mensaje'=>'Error '];
					wp_send_json($mensaje);
		            }
		          }
		        }
		      }
		    }
		  }
		$nombre_tablaG=$wpdb->prefix."atulado_canjes_admin";
		$canje=([
			'id_paciente'=>				$id_paciente,
			'id_producto'=>				$id_medicamento,
			'no_facturas'=>				json_encode($facturas),
			'cantidad_canjes'=>			$cantidad_canje,
			'fecha'=>					current_time("Y-m-d")
		]);
		//Formato
		$formato=array('%d','%d','%s','%d','%s');
		//Guardar

		$guardarCanje=$wpdb->insert($nombre_tablaG,$canje,$formato);
		if(!$guardarCanje){
			$guardar=false;
			$str   = htmlspecialchars( $wpdb->last_result, ENT_QUOTES );
			$query = htmlspecialchars( $wpdb->last_query, ENT_QUOTES );
			$mensaje=['mensaje'=>$str.'---'.$query];
			wp_send_json($mensaje);
		}
		$idGuardar = $wpdb->insert_id; 	
		$infoCaneje['idCanje']=$idGuardar;
		$body = '
			<div id="canjeHtml" class="row">
		        <div class="col-md-6 imagenProducto">
		          <img class="img-fluid" src="'.get_template_directory_uri().'/'.$producto->imagen.'" alt="">
		        </div>
		        <div id="infoProductoEs" class="col-md-6">
		          <p class="canjeId">CANJE No. 00'.$idGuardar.'</p>
		          <h2 class="tituloProducto">'.$producto->nombre.'</h2>
		          <p class="infoProducto2">Recibe <span class="nombreBeneficio">'.$producto->recibe.'</span> (<span class="descripcionProducto">'.$producto->descripcion.'</span>). Un <span class="colorRojo">maximo <span class="maximoProducto">'.$producto->maximo_canjes.'</span> canjes anuales.</span></p>
		          <img class="img-fluid logoCanje" src="'.get_template_directory_uri().'/images/atulado.png" alt="">
		        </div>
		    </div>
    	';
		$headers = array('Content-Type: text/html; charset=UTF-8');
		$to=$paciente->correo;
		$subject='Canje de -'.$producto->nombre.'-';
		$enviarCorreo=wp_mail( $to, $subject, $body, $headers );
		$infoCaneje['producto']=$producto;
		  wp_send_json($infoCaneje);
		  /*
			//Fin del IF	
		  	$tablaCanjes=$wpdb->prefix."atulado_canje";
			$tablaProductos=$wpdb->prefix."atulado_productos";

			$productosCanjes=$wpdb->get_results($wpdb->prepare("
              SELECT producto.nombre,producto.condicion,producto.maximo_canjes,canje.id_producto, sum(canje.cantidad) AS cantidad_producto , sum(canje.cantidades_utilizadas) AS cantidad_producto_utilizada
              FROM $tablaProductos AS producto, $tablaCanjes AS canje  
              where canje.id_paciente=%s and producto.id=canje.id_producto
              GROUP BY canje.id_producto 
              ORDER BY canje.id_producto ASC",
              $id_paciente
          	)); 

			if($productosCanjes){
				wp_send_json($productosCanjes);
			}else{
				$mensaje=['mensaje'=>'No posee canjes disponibles'];
				wp_send_json($mensaje);
			}
		}
		//Fin del proceso 6
	}*/
	$mensaje=['mensaje'=>'Error verificación de credenciales'];
	wp_send_json($mensaje);
}