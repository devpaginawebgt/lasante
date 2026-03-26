<?php

function a_ingresar_compra()
{
  $user = new WP_User(get_current_user_id());

  if (empty($user)) {

		$_SESSION['mensaje_error'] = 'Ocurrió un error al identificar el usuario de farmacia. Intenta de nuevo.';
		wp_redirect(get_permalink(42));
		exit();

	}

  $userId = $user->ID;

  $idPais=get_user_meta($userId, 'id_pais',true);

  $id_cadena = (int) get_user_meta($userId, 'id_farmacia', true);

  $mensajeGET = "";
  $mensajeError = "";

  //buscar 

  global $wpdb;

  $operador = $_POST['nombreDependiente'];

  $idDependientePuntos = absint($_POST['idDependientePuntos']);
  
  $dpi = isset($_POST['dpi']) ? sanitize_text_field($_POST['dpi']) : '';

  if (empty($dpi)) {

		$_SESSION['mensaje_error'] = 'No se encontró paciente con esta información, verifica el número de documento.';
		wp_redirect(get_permalink(42));
		exit();

	}
  
  $farmacia_lafage = sanitize_text_field($_POST['farmacia_lafage']);
  
  $idUsuario = isset($_POST['idUsuario']) ? absint($_POST['idUsuario']) : 0;

  if (empty($idUsuario)) {

		$_SESSION['mensaje_error'] = 'No se encontró un paciente con esta información, verifica el número de documento.';
		wp_redirect(get_permalink(42));
		exit();

	}

  $idDependiente2 = absint($_POST['idDependiente']);

  $infoUsuario = verificarDPI($dpi);

  if (empty($infoUsuario)) {

		$_SESSION['mensaje_error'] = 'No se encontró la información del paciente, por favor verifica el número de documento.';
		wp_redirect(get_permalink(42));
		exit();

	}

  // Doctor
  $doctor = sanitize_text_field($_POST['medico']);
  $id_doctor = absint($_POST['id_medico']);
  $colegiado = sanitize_text_field($_POST['colegiado']);


  if ($infoUsuario->id == $idUsuario) {
    //Tamaño del array
    $cantidadArray = $_POST['cantidad'];
    $idProductoArray = $_POST['productos'];
    $countCantidad = count($cantidadArray);
    $countProducto = count($idProductoArray);

    if ($countCantidad == $countProducto) {
      $numeroSerie = sanitize_text_field($_POST['serieFactura']);
      $numeroSerie = trim(strtoupper($numeroSerie));
      $numeroSerie = limpiarString($numeroSerie);

      $numeroFac2 = sanitize_text_field($_POST['numeroFactura']);
      $numeroFac2 = trim(strtoupper($numeroFac2));
      $numeroFac2 = limpiarString($numeroFac2);

      $numeroFactura = $numeroSerie . $numeroFac2;

      // $fecha = fechaBaseDatos(sanitize_text_field($_POST['datepicker']));
      $fecha = current_time("Y-m-d");

      $j = 1;
      $datosOK = 0;
      $celular = $infoUsuario->celular;

      $fecha_actual = current_time('Y-m-d');
      $fecha_programa_modificada = false;

      for ($i = 0; $i < $countCantidad; $i++) {

        $cantidad = absint($cantidadArray[$i]);

        $idProducto = absint($idProductoArray[$i]);

        if (empty($idProducto)) {

          $productosIngresados[] = [
            'producto' => $idProducto,
            'status' => 'No se encontró el medicamento a registrar en la factura, por favor intenta de nuevo.',
            'code' => 300
          ];

          continue;

        }

        $verificacion_producto = verificar_producto_activo($idProducto, $idPais, $id_cadena);

        if ($verificacion_producto['error'] === true) {

          $productosIngresados[] = [
              'producto' => $idProducto,
              'status' => $verificacion_producto['mensaje'],
              'code' => 300
          ];

          continue;

        }

        $producto = $verificacion_producto['producto'];

        //Verificar factura
        $facturaOk = verificarFactura($numeroFactura, $idProducto);
        if ($facturaOk) {
          //Verificar fecha       
          $fechaActiva = verificarFecha($infoUsuario->fecha_inicio_programa, '-', true);
          //Inscribe al usuario
          if (!$fechaActiva) {
            $nombre_tabla = 'atulado_pacientes';
            $actualizarFecha = ([
              'fecha_inicio_programa' => $fecha_actual
            ]);
            $formato = array('%s');
            $whereFecha = ([
              'id' =>                      $idUsuario
            ]);
            $formatoWhere = array('%d');

            $okActualizar = actualizarBaseDatos($nombre_tabla, $actualizarFecha, $formato, $whereFecha, $formatoWhere);
            if (!$okActualizar) {
              $mensajeError = "ERROR EN LA FECHA";
            }

            $infoUsuario->fecha_inicio_programa = $fecha_actual;
            $fecha_programa_modificada = true;

          } else {

            // Obtenemos la fecha actual y la fecha de programa en formato Datetime

            $fecha_actual_dt = new DateTime($fecha_actual);
            $fecha_programa_dt = new DateTime($infoUsuario->fecha_inicio_programa);
            $fecha_renovacion_dt = (clone $fecha_programa_dt)->modify('+1 year');

            // 06/02/2026 
            // La plataforma renovará canjes si está a menos de 15 días de la fecha de renovación

            $fecha_renovacion_dt->modify('-15 day');

            // Renovamos la fecha de programa si ya pasó la fecha de renovación 
            // y si no ha sido actualizada en este registro

            $renovar_canjes = $fecha_renovacion_dt <= $fecha_actual_dt && $fecha_programa_modificada === false;

            //Actualizar programa
            
            if ($renovar_canjes === true) {

              $nombre_tabla = 'atulado_pacientes';
              $actualizarFecha = ([
                'fecha_inicio_programa' => $fecha_actual
              ]);
              $formato = array('%s');
              $whereFecha = ([
                'id' =>                      $idUsuario
              ]);
              $formatoWhere = array('%d');
              $okActualizar = actualizarBaseDatos($nombre_tabla, $actualizarFecha, $formato, $whereFecha, $formatoWhere);
              if (!$okActualizar) {
                //No se puedo actulizar fecha
                $mensajeError = "ERROR EN LA FECHA";
              }
              //Desactivar canjes
              $nombre_tabla = 'atulado_canjes_admin';
              $actualizarFecha = ([
                'inactivo' => 1
              ]);
              $formato = array('%d');
              $whereFecha = ([
                'id_paciente' =>                      $idUsuario
              ]);
              $formatoWhere = array('%d');
              $okActualizar = actualizarBaseDatos($nombre_tabla, $actualizarFecha, $formato, $whereFecha, $formatoWhere);

              $infoUsuario->fecha_inicio_programa = $fecha_actual;
              $fecha_programa_modificada = true;
            }
          }
          //Guardar
          $nombre_tabla = 'atulado_canje';
          $registro_compra = ([
            'id_dependiente' =>      $userId,
            'id_paciente' =>         $idUsuario,
            'serie_factura' =>       $numeroSerie,
            'no_factura' =>          $numeroFac2,
            'cantidad' =>            $cantidad,
            'id_producto' =>         $idProducto,
            'fecha' =>               $fecha,
            'farmacia_atulado' =>    $farmacia_lafage,
            'operador' =>            $operador,
            'id_operador' =>         $idDependientePuntos
          ]);
          //Formato
          $formato = array('%d', '%d', '%s', '%s', '%d', '%d', '%s', '%s', '%s', '%d');
          //Guardar
          $guardarBD = guardarBD($nombre_tabla, $registro_compra, $formato);
          if (!$guardarBD) {
            $productosIngresados[] = [
              'producto' => $idProducto,
              'status' => 'No se registró el producto error en la conección base de datos.',
              'code' => 300
            ];
          } else {
            $productosIngresados[] = [
              'autorizacion' => $guardarBD,
              'producto' => $idProducto,
              'status' => 'Registro correcto.',
              'code' => 200
            ];
          }
          //Guardar Puntos



          if ($idDependientePuntos > 0) {

            $tablaDependientes = $wpdb->prefix . 'atulado_dependientes';

            $updated = $wpdb->update(
              $tablaDependientes,
              array('id_sucursal' => $userId), // Datos a actualizar.
              array('id' => $idDependientePuntos), // Condición WHERE.
              array('%d'), // Formato de los datos a actualizar.
              array('%d')  // Formato de la condición.
            );

            $nombre_tabla = 'atulado_dependiente_puntos';
            $registro_compra = ([
              'id_dependiente' =>        $idDependientePuntos,
              'id_sucursal' =>          $userId,
              'id_tipo' =>               1,
              'id_registro' =>              $guardarBD,
              'puntos' =>              0,
              'fecha' =>            $fecha,
            ]);
            //Formato
            $formato = array('%d', '%d', '%d', '%d', '%d', '%s');
            $guardarBD2 = guardarBD($nombre_tabla, $registro_compra, $formato);
          }



          // ===================DOCTOR==============

          if (!empty($doctor) && isset($id_doctor) && !empty($colegiado) && isset($idUsuario) && !empty($idProductoArray) && isset($idPais) && isset($userId)) {
            // Llamar a la función si los datos están presentes
            gestionarDoctorYPacientes($doctor, $id_doctor, $colegiado, $idUsuario, $idProductoArray, $idPais, $userId);
          }
          
        } else {
          //Error en la factura
          $productosIngresados[] = [
            'producto' => $idProducto,
            'status' => 'El producto ya esta registrado.',
            'code' => 300
          ];
        }
      } //Fin del For
      if (strlen($celular) >= 11 && $datosOK >= 1) {
        enviarMensajes($celular, 'Se a registrado tu compra al programa. Número de registro: ' . $guardarBD);
      }
    } else {
      $mensajeError = "ERROR, CANTIDAD O PRODUCTO NO SON IGUALES";
    }
  } else {
    $mensajeError = "ERROR, EL NUMERO DE IDENTIFICACIÓN NO EXISTE EN NUESTRO SISTEMA";
  }

  session_start();
  $_SESSION['productos_ingresados'] = $productosIngresados;
  $_SESSION['mensaje_error'] = $mensajeError;

  if ($idDependiente2 == 99779) {
    wp_redirect(get_permalink(218));
  } else {
    wp_redirect(get_permalink(42));
  }

  exit;
}
