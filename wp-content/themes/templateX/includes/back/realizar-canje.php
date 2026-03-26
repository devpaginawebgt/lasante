<?php
function a_realizar_canje()
{
	global $wpdb;

	$user = new WP_User(get_current_user_id());

	if (empty($user)) {

		$_SESSION['mensaje_error_canje'] = 'Ocurrió un error al identificar el usuario de farmacia. Intenta de nuevo.';
		wp_redirect(get_permalink(42));
		exit();

	}

	$userId = $user->ID;

	$id_pais = get_user_meta($userId, 'id_pais', true);
	
	$id_farmacia = get_user_meta($userId, 'id_farmacia', true);

	$operador = $_POST['nombreDependiente'];

	$idDependientePuntos = absint($_POST['idDependientePuntos']);

	$canje = absint($_POST['cantidad']);

	$idProducto = isset($_POST['idProducto']) ? absint($_POST['idProducto']) : 0;

	if (empty($idProducto)) {

		$_SESSION['mensaje_error_canje'] = 'No se encontró la información del medicamento a canjear, inténtalo de nuevo.';
		wp_redirect(get_permalink(42));
		exit();

	}

	$id_usuario = isset($_POST['idUsuario']) ? absint($_POST['idUsuario']) : 0;

	if (empty($id_usuario)) {

		$_SESSION['mensaje_error_canje'] = 'No se encontró un paciente con esta información, verifica el número de documento.';
		wp_redirect(get_permalink(42));
		exit();

	}

	$usuario = usuarioInfo($id_usuario);

	if (empty($usuario)) {

		$_SESSION['mensaje_error_canje'] = 'No se encontró la información del paciente, por favor verifica el número de documento.';
		wp_redirect(get_permalink(42));
		exit();

	}

	$fechaPrograma = $usuario->fecha_inicio_programa;
	$estado_paciente = $usuario->verificado;

	if ($estado_paciente == 0) {
		//Verifica fecha
		//Actualizar programa
		session_start();
		if (verificarFecha($fechaPrograma, '-', true)) {
	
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

				$nombre_tabla = 'atulado_pacientes';
				$actualizarFecha = ([
					'fecha_inicio_programa' => $fecha_actual
				]);
	
				$formato = array('%s');
				$whereFecha = ([
					'id' =>                      $id_usuario
				]);
				$formatoWhere = array('%d');
				$okActualizar = actualizarBaseDatos($nombre_tabla, $actualizarFecha, $formato, $whereFecha, $formatoWhere);
				if (!$okActualizar) {
					//No se puedo actulizar fecha
					$_SESSION['mensaje_error_canje'] = 'Fecha incorrecta';
					wp_redirect(get_permalink(42));
					exit();
				}
				//Desactivar canjes
				$nombre_tabla = 'atulado_canjes_admin';
				$actualizarFecha = ([
					'inactivo' => 1
				]);
				$formato = array('%d');
				$whereFecha = ([
					'id_paciente' =>                      $id_usuario
				]);
				$formatoWhere = array('%d');
				$okActualizar = actualizarBaseDatos($nombre_tabla, $actualizarFecha, $formato, $whereFecha, $formatoWhere);
	
				$fechaPrograma = $fecha_actual;
				$usuario->fecha_inicio_programa = $fecha_actual;
				// $usuario = usuarioInfo($id_usuario);
				// $fechaPrograma = $usuario->fecha_inicio_programa;
			}
			//Numero canjes utilizados
			$canjesUtilizados = (int)numeroCanjesUtilizados($id_usuario, $idProducto);
			$canjesUtilizadoActual = $canjesUtilizados + $canje;
	
			$nombreTabla = $wpdb->prefix . 'atulado_canje';

			$verificacion_producto = verificar_producto_activo($idProducto, $id_pais, $id_farmacia);

			if ($verificacion_producto['error'] === true) {

				$_SESSION['mensaje_error_canje'] = $verificacion_producto['mensaje'];
				wp_redirect(get_permalink(42));
				exit();

			}

			$prouctoInfo = $verificacion_producto['producto'];

			// Obtener dias de vencimiento de factura

			$user_id = get_current_user_id();
			
			$id_farmacia = get_user_meta($user_id, 'id_farmacia', true);

			$dias_vencimiento = obtener_dias_vencimiento_factura($idProducto, $id_farmacia);

			// Obtener fecha de facturas activas

			$fecha_actual = current_time("Y-m-d");
			
			$fecha_factura_activa = date("Y-m-d", strtotime("$fecha_actual - $dias_vencimiento days"));
	
			$productosCanjes = $wpdb->get_row($wpdb->prepare(
				"
				  SELECT SUM(cantidad-cantidades_utilizadas) AS cantidadT 
				  
				  FROM " . $nombreTabla . " 

				  where id_paciente=%d 
				  
				  and id_producto=%d 
				  
				  and fecha>=%s 
				  
				  and activo=0 
				  
				  ORDER BY id ASC",
				$id_usuario,
				$idProducto,
				$fecha_factura_activa
			));
	
			//Cuantos se necesita para hacer un canje
			$cantidadProducto = $canje * $prouctoInfo->condicion;
			$productoDisponibles = (int)$productosCanjes->cantidadT;
	
			if ($cantidadProducto <= $productoDisponibles && $canjesUtilizadoActual <= $prouctoInfo->maximo_canjes) {

				$canje_en_cadena = verificar_canje_en_cadena($id_usuario, $idProducto, $id_farmacia);

				if ($canje_en_cadena['error'] === true) {

					$_SESSION['mensaje_error_canje'] = $canje_en_cadena['mensaje'];
					wp_redirect(get_permalink(42));
					exit();

				}

				//Descargar
				
				$descargaCanjes = $wpdb->get_results($wpdb->prepare(
					"
				  	SELECT * 
					
					FROM " . $nombreTabla . " 
				  	
					where id_paciente=%d 
					
					and id_producto=%d 

					and fecha>=%s 
					
					and activo=0 
					
					ORDER BY id DESC",
					$id_usuario,
					$idProducto,
					$fecha_factura_activa
				));
				foreach ($descargaCanjes as $registroFactura) {
					$disponible = (int)$registroFactura->cantidad - (int)$registroFactura->cantidades_utilizadas;
					if ($cantidadProducto > 0) {
						if ($disponible <= $cantidadProducto) {
							//Actualizar tabla
							$tablaCanjes = $wpdb->prefix . "atulado_canje";
							//Datos actualizar
							$actualizarCanje = ([
								'activo' =>                    1,
								'cantidades_utilizadas' =>     $registroFactura->cantidad
							]);
							//Formato
							$formato = array('%d', '%d');
							//Where
							$whereCanje = ([
								'id' =>                      $registroFactura->id
							]);
							$formatoWhere = array('%d');
	
							$actualizarCanje = $wpdb->update($tablaCanjes, $actualizarCanje, $whereCanje, $formato, $formatoWhere);
							if (!$actualizarCanje) {
								$_SESSION['mensaje_error_canje'] = 'No se pudo actualizar el canje error 1';
								wp_redirect(get_permalink(42));
								exit();
							} else {
								//Guardar registro de la factura
								$facturas[] = $registroFactura->serie_factura . $registroFactura->no_factura;
								$cantidadProducto = $cantidadProducto - $disponible;
							}
							//Actualizar producto
	
						} else {
							$cantidadUtilizarTotal = (int)$registroFactura->cantidades_utilizadas + $cantidadProducto;
							//Actualizar tabla
							$tablaCanjes = $wpdb->prefix . "atulado_canje";
							//Datos actualizar
							$actualizarCanje = ([
								'cantidades_utilizadas' =>     $cantidadUtilizarTotal
							]);
							//Formato
							$formato = array('%d', '%d');
							//Where
							$whereCanje = ([
								'id' =>                      $registroFactura->id
							]);
							$formatoWhere = array('%d');
	
							$actualizarCanje = $wpdb->update($tablaCanjes, $actualizarCanje, $whereCanje, $formato, $formatoWhere);
							if (!$actualizarCanje) {
								$_SESSION['mensaje_error_canje'] = 'No se pudo actualizar el canje error 2';
								wp_redirect(get_permalink(42));
								exit();
							} else {
								//Guardar registro de la factura
								$facturas[] = $registroFactura->serie_factura . $registroFactura->no_factura;
								$cantidadProducto = 0;
							}
							//Actualizar producto
	
						}
					}
				} //Fin del for
				$user = new WP_User(get_current_user_id());
				$userId = $user->ID;
				$nombre_tablaG = $wpdb->prefix . "atulado_canjes_admin";
				$ingresoCanje = ([
					'id_paciente' =>       $id_usuario,
					'id_producto' =>       $idProducto,
					'no_facturas' =>       json_encode($facturas),
					'cantidad_canjes' =>   $canje,
					'fecha' =>         current_time("Y-m-d"),
					'id_farmacia' =>        $userId,
					'operador' =>         	$operador,
					'id_operador' =>		$idDependientePuntos
				]);
				//Formato
				$formato = array('%d', '%d', '%s', '%d', '%s', '%d', '%s', '%d');
				//Guardar
	
				$guardarCanje = $wpdb->insert($nombre_tablaG, $ingresoCanje, $formato);
				if (!$guardarCanje) {
					$_SESSION['mensaje_error_canje'] = 'No se pudo actualizar el canje error 3';
					wp_redirect(get_permalink(42));
					exit();
				}
				$idGuardar = $wpdb->insert_id;
				//Guardar Puntos
				if ($idDependientePuntos > 0) {
					$nombre_tabla = 'atulado_dependiente_puntos';
					$registro_compra = ([
						'id_dependiente' =>				$idDependientePuntos,
						'id_sucursal' =>					$userId,
						'id_tipo' =>       				2,
						'id_registro' =>          		$idGuardar,
						'puntos' =>					  	0,
						'fecha' =>						current_time("Y-m-d"),
					]);
					//Formato
					$formato = array('%d', '%d', '%d', '%d', '%d', '%s');
					$guardarBD = guardarBD($nombre_tabla, $registro_compra, $formato);
	
					//Verficiar Quiniela
					$tablaCanje = $wpdb->prefix . 'atulado_canjes_admin';
					$tablaDependientes = $wpdb->prefix . 'atulado_dependientes';
					$tablaDependientesRegistro = $wpdb->prefix . 'atulado_dependiente_puntos';
					$tablaUsuario = $wpdb->prefix . 'users';
	
					$dependientes = $wpdb->get_row(
						"SELECT 
							SUM($tablaCanje.cantidad_canjes) as cantidad_beneficios, $tablaDependientes.quiniela, $tablaDependientes.correo_electronico, $tablaDependientes.nombre , $tablaDependientes.pais    
							FROM $tablaDependientesRegistro, $tablaDependientes, $tablaUsuario, $tablaCanje 
							WHERE 
							$tablaDependientes.id=$idDependientePuntos AND id_tipo=2 AND $tablaCanje.id=$tablaDependientesRegistro.id_registro AND 
							($tablaCanje.id_producto=28 || $tablaCanje.id_producto=31 || $tablaCanje.id_producto=21 || $tablaCanje.id_producto=33 || $tablaCanje.id_producto=34 || $tablaCanje.id_producto=9 || $tablaCanje.id_producto=10 ) AND 
							id_dependiente=$tablaDependientes.id and $tablaDependientesRegistro.id_sucursal=$tablaUsuario.id and 
							YEAR( $tablaDependientesRegistro.fecha )=2022 AND MONTH( $tablaDependientesRegistro.fecha )>=10  
							GROUP BY $tablaDependientesRegistro.id_dependiente 
							ORDER BY $tablaDependientesRegistro.fecha DESC
						"
					);
					//Fin de la verifica
					$quiniela = $dependientes->quiniela;
					$division = (int)($dependientes->cantidad_beneficios / 5);
					$quiniela_inicial = $quiniela;
					if ($division > $quiniela) {
						for ($i = $quiniela; $i < $division; $i++) {
							//Actualizar tabla
							$quiniela_inicial = $quiniela_inicial + 1;
							$tablaDep = $wpdb->prefix . "atulado_dependientes";
							//Datos actualizar
							$actualizarQuiniela = ([
								'quiniela' =>                    $quiniela_inicial,
							]);
							//Formato
							$formato = array('%d');
							//Where
							$whereCanje = ([
								'id' =>                      $idDependientePuntos
							]);
							$formatoWhere = array('%d');
							$actualizar = $wpdb->update($tablaDep, $actualizarQuiniela, $whereCanje, $formato, $formatoWhere);
							//Actualizar tabla QUiniela
							$pass = $idDependientePuntos . strtoupper(wp_generate_password(4, false));
							$nombre_tabla_q = 'codigos';
							$registro_compra = ([
								'codigo' =>					$pass,
								'estado' =>					0,
								'id_dependiente' =>       	$idDependientePuntos,
								'nombre_dependiente' =>      $dependientes->nombre,
								'id_pais' =>					4,
								'created_at' =>				current_time("Y-m-d"),
								'updated_at' =>				current_time("Y-m-d"),
							]);
							//Formato
							$formato = array('%s', '%d', '%d', '%s', '%d', '%s', '%s');
	
							$guardar = guardarBDQuiniela($nombre_tabla_q, $registro_compra, $formato);
							//Enviar codigo por correo
	
							$body = '<h2>Gracias por participar <strong>' . $dependientes->nombre . '</strong></h2>
							<p>Sigue participando para obtener más cupones digitales para la Quiniela Más Salud</p>
							<p>Código de acceso: ' . $pass . '</p>
							<p>Link de acceso: <a href="https://qatar22.paginawebguatemala.com/">https://qatar22.paginawebguatemala.com</a></p>
							<div class="cupon" style="    width: 800px;border: solid #212e5e;padding: 30px 10px; align-items: center;display: flex;">
								<div class="columna1" style="width: 400px;     flex: 1;">
								<img style="width: 100%;" src="https://massalud.farmandina.gt/wp-content/themes/templateX/images/logo_mas_salud.png" alt="">
								</div>
								<div class="columna2" style="width: 400px;     padding: 10px 25px;     flex: 1;">
								<p style="font-size: 20px;    color: #f62214;    font-weight: 800;    text-align: right;}">CÓDIGO: ' . $pass . '</p>
								<p>Sigue participando. <strong>Recuerda que por cada 5 canjes realizados de Irbesartan, Rosuvastatina o Valsartan recibiras otro código digital.</p>
								<a style="background-color: #f69f14;  padding: 7px 20px;  color: #fff;  text-decoration: none;  border-radius: 5px;" href="https://qatar22.paginawebguatemala.com">IR QUINIELA</a>
								</div>
								
							</div>';
							$to = $dependientes->correo_electronico;
							$subject = 'Más Salud - Quiniela';
							$headers = array('Content-Type: text/html; charset=UTF-8');
							// $enviarCorreo = wp_mail($to, $subject, $body, $headers);
						}
					}
				}
				//Enviar correo
	
				$fechaI = $usuario->fecha_inicio_programa;
				$fechaI = new DateTime($fechaI);
				date_add($fechaI, date_interval_create_from_date_string('365 days'));
				$newDate = $fechaI->format("d-m-Y");
				$body = '
				<div id="canjeHtml" class="row">
					  <div class="col-md-6 imagenProducto">
						<img class="img-fluid" src="' . get_template_directory_uri() . '/' . $prouctoInfo->imagen . '" alt="">
					  </div>
					  <div id="infoProductoEs" class="col-md-6">
						<p class="canjeId">CANJE No. 00' . $idGuardar . '</p>
						<h2 class="tituloProducto">' . $prouctoInfo->nombre . '</h2>
						<p class="infoProducto2">Recibe <span class="nombreBeneficio">' . $prouctoInfo->recibe . '</span> (<span class="descripcionProducto">' . $prouctoInfo->descripcion . '</span>). Haz utilizado <span class="colorRojo"> <span class="maximoProducto">' . $canjesUtilizadoActual . '/' . $prouctoInfo->maximo_canjes . '</span> canjes anuales. Ultima fecha para realizar tu canje: ' . $newDate . ' </span></p>
						<img class="img-fluid logoCanje" src="' . get_template_directory_uri() . '/images/atulado.png" alt="">
					  </div>
				  </div>
				';
				$headers = array('Content-Type: text/html; charset=UTF-8');
				$to = $usuario->correo;
				$subject = 'Canje de -' . $prouctoInfo->nombre . '-';
				// $enviarCorreo = wp_mail($to, $subject, $body, $headers);
				if ($canje == 1) {
					$mensaje = 'Se ha realizado un canje de ' . $prouctoInfo->nombre . ' del programa ATULADO autorizacion 00' . $idGuardar;
				} else {
					$mensaje = 'Se ha realizado ' . $canje . ' canjes de ' . $prouctoInfo->nombre . ' del programa ATULADO autorizacion 00' . $idGuardar;
				}
				$celular = $usuario->celular;
				if (strlen($celular) >= 11) {
					enviarMensajes($celular, $mensaje);
				}
				$_SESSION['autorizacion'] = $idGuardar;
				wp_redirect(get_permalink(42));
				exit();
			} else {
				//No hay suficientes canjes
				if ($canjesUtilizadoActual >= $prouctoInfo->maximo_canjes) {
					$_SESSION['mensaje_error_canje'] = 'Llego al maximo número de canjes anual por paciente';
				} else {
					$_SESSION['mensaje_error_canje'] = 'No posee suficientes registros de facturas para optener el canje';
				}
				wp_redirect(get_permalink(42));
				exit();
			}
		} else {
			//Fecha mala
			$_SESSION['mensaje_error_canje'] = 'Fecha incorrecta error 4';
			wp_redirect(get_permalink(42));
		}
	} else {
		//Fecha mala
		$_SESSION['mensaje_error_canje'] = 'Paciente bloqueado, comuniquese a soporte para mayor informacion.';
		wp_redirect(get_permalink(42));
	}
}
