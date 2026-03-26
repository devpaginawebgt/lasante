<?php

function a_administrar_liquidaciones_autorizaciones()
{

    global $wpdb;

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {

        $procedimiento = isset($_POST['procedimiento']) ? $_POST['procedimiento'] : '';

        if (! isset($_POST['_wpnonce']) || ! wp_verify_nonce($_POST['_wpnonce'], 'liquidaciones_autorizaciones_nonce')) {
            if (isset($_POST['draw'])) {
                respuesta_error_datatable(
                    'La acción fue rechazada, se ha detectado un intento no válido.'
                );
            }


            wp_send_json_error([
                'mensaje' => 'La acción fue rechazada, se ha detectado un intento no válido.'
            ]);
        }

        if (empty($procedimiento)) {

            if (isset($_POST['draw'])) {
                respuesta_error_datatable(
                    'Hubo un problema al procesar la solicitud. Inténtalo nuevamente más tarde.'
                );
            }

            wp_send_json_error(
                ['mensaje' => 'Hubo un problema al procesar la solicitud. Inténtalo nuevamente más tarde.'],
            );
        }

        if ($procedimiento == 'obtener_datos_liquidacion_cadena') {
            $usuario_id = get_current_user_id();
            $cadena_id = get_user_meta($usuario_id, 'id_farmacia', true);
            $farmacia_liquidacion = get_user_meta($usuario_id, 'farmacia_liquidacion', true);

            $es_independiente = empty($farmacia_liquidacion) ? false : ( (int)$farmacia_liquidacion === 1 );

            if (empty($cadena_id) || empty($usuario_id)) {
                respuesta_error_datatable('No se encontró información del usuario.');
            }

            $start = isset($_POST['start']) ? intval($_POST['start']) : 0;
            $length = isset($_POST['length']) ? intval($_POST['length']) : 10;
            $search_value = isset($_POST['search']['value']) ? sanitize_text_field($_POST['search']['value']) : '';

            $fecha_inicio_original  = !empty($_POST['fecha_inicio'])
                ? sanitize_text_field($_POST['fecha_inicio'])
                : '';

            $fecha_fin_original  = !empty($_POST['fecha_fin'])
                ? sanitize_text_field($_POST['fecha_fin'])
                : '';

            $fecha_inicio = formatear_fecha($fecha_inicio_original);
            $fecha_fin = formatear_fecha($fecha_fin_original);

            $resultado_rango_fechas  = validar_rango_fechas($fecha_inicio, $fecha_fin);

            if (!$resultado_rango_fechas['valido']) {
                respuesta_error_datatable($resultado_rango_fechas['mensaje']);
            }

            $estado = isset($_POST['estado']) && $_POST['estado'] !== '' ? intval($_POST['estado']) : null;

            if ($estado !== null && !in_array($estado, [0, 1], true)) {
                respuesta_error_datatable('Estado inválido. Seleccione una opción válida.');
            }


            $join_usermeta = "INNER JOIN {$wpdb->prefix}usermeta um  ON um.user_id = u.ID AND um.meta_key = 'id_farmacia'";

            $condicion_farmacia = 'um.meta_value = %d';

            $id_condicion = $cadena_id;

            if ($es_independiente === true) {

                $join_usermeta = '';

                $condicion_farmacia = 'u.ID = %d';

                $id_condicion = $usuario_id;

            }

            $where = "WHERE {$condicion_farmacia} AND ca.fecha BETWEEN %s AND %s";

            $query_params = [$id_condicion, $fecha_inicio, $fecha_fin];

            if ($estado === null) {
                $where .= " AND ca.liquidado IN (0,1)";
            } else {
                $where .= " AND ca.liquidado = %d";
                $query_params[] = $estado;
            }

            if (!empty($search_value)) {

                $search_like = '%' . $wpdb->esc_like($search_value) . '%';

                $where .= " AND ( 
                prod.nombre LIKE %s 
                OR u.display_name LIKE %s
                OR CONCAT_WS(' ', pac.nombre, pac.apellido) LIKE %s
                OR ca.no_facturas LIKE %s
                ";

                $query_params[] = $search_like;
                $query_params[] = $search_like;
                $query_params[] = $search_like;
                $query_params[] = $search_like;

                if (is_numeric($search_value)) {
                    $where .= " OR ca.id = %d";
                    $query_params[] = absint($search_value);
                }

                $where .= " )";
            }

            $query_total = $wpdb->prepare("
                SELECT COUNT(*) 
                    FROM {$wpdb->prefix}atulado_canjes_admin ca 
                    INNER JOIN {$wpdb->prefix}users u ON u.ID = ca.id_farmacia 
                    {$join_usermeta}
                    INNER JOIN {$wpdb->prefix}atulado_productos prod ON prod.id = ca.id_producto
                    INNER JOIN {$wpdb->prefix}atulado_pacientes pac ON pac.id = ca.id_paciente
                $where
            ", $query_params);

            $total_registros = absint($wpdb->get_var($query_total));

            $query = "
                   SELECT 
                    ca.id AS autorizacion, 
                    CONCAT_WS(' ', pac.nombre, pac.apellido) AS nombre_completo,
                    u.display_name AS farmacia, 
                    ca.cantidad_canjes AS cantidad, 
                    prod.nombre AS producto, 
                    ca.no_facturas AS facturas, 
                    ca.fecha,
                    CASE 
                        WHEN ca.liquidado != 0 AND ca.id_lote != 0 THEN 'Liquidado'
                        ELSE 'Pendiente'
                    END AS estado 
                    FROM  {$wpdb->prefix}atulado_canjes_admin ca 
                    INNER JOIN {$wpdb->prefix}users u ON u.ID = ca.id_farmacia 
                    {$join_usermeta}
                    INNER JOIN {$wpdb->prefix}atulado_productos prod ON prod.id = ca.id_producto
                    INNER JOIN {$wpdb->prefix}atulado_pacientes pac ON pac.id = ca.id_paciente
                $where
                ORDER BY ca.fecha ASC
                LIMIT %d, %d
            ";

            $query_params[] = $start;
            $query_params[] = $length;

            $query = $wpdb->prepare($query, $query_params);

            $resultados = $wpdb->get_results($query);

            $query_filtered_total = $wpdb->prepare("
                SELECT COUNT(*) 
                    FROM {$wpdb->prefix}atulado_canjes_admin ca 
                    INNER JOIN {$wpdb->prefix}users u ON u.ID = ca.id_farmacia 
                    {$join_usermeta}
                    INNER JOIN {$wpdb->prefix}atulado_productos prod ON prod.id = ca.id_producto
                    INNER JOIN {$wpdb->prefix}atulado_pacientes pac ON pac.id = ca.id_paciente
                $where
            ", array_slice($query_params, 0, -2));

            $total_filtrados = absint($wpdb->get_var($query_filtered_total));

            $data = array_map(function ($resultado) {

                $facturas_array = json_decode($resultado->facturas, true);

                $facturas = (
                    !empty($resultado->facturas) &&
                    json_last_error() === JSON_ERROR_NONE &&
                    is_array($facturas_array)
                )
                    ? esc_html(implode(' / ', $facturas_array))
                    : 'N/A';

                return [
                    'id' => esc_html($resultado->autorizacion),
                    'paciente' => empty($resultado->nombre_completo) ? 'N/A' : esc_html($resultado->nombre_completo),
                    'farmacia' => empty($resultado->farmacia) ? 'N/A' : esc_html($resultado->farmacia),
                    'cantidad' => empty($resultado->cantidad) ? 'N/A' : esc_html($resultado->cantidad),
                    'producto' => empty($resultado->producto) ? 'N/A' : esc_html($resultado->producto),
                    'facturas' => $facturas,
                    'fecha' => empty($resultado->fecha) ? 'N/A' : date('d-m-Y', strtotime($resultado->fecha)),
                    'estado' => empty($resultado->estado) ? 'N/A' : esc_html($resultado->estado),
                ];
            }, $resultados);

            wp_send_json([
                'draw' => isset($_POST['draw']) ? absint($_POST['draw']) : 0,
                'recordsTotal' => $total_registros,
                'recordsFiltered' => $total_filtrados,
                'data' => $data
            ]);
        }

        if ($procedimiento == 'generar_liquidacion_cadena') {

            $usuario = new WP_User(get_current_user_id());

            $usuario_id = $usuario->ID;

            $tamano_lote = 500;
            $pausa_microsegundos = 50000;

            if (empty($usuario_id)) {
                wp_send_json_error(
                    ['mensaje' => 'No fue posible identificar tu usuario. Por favor, vuelve a intentarlo.']
                );
            }

            $cadena_id = get_user_meta($usuario_id, 'id_farmacia', true);

            if (empty($cadena_id)) {
                wp_send_json_error(
                    ['mensaje' => 'No pudimos validar la cadena asociada a tu usuario. Intenta nuevamente.']
                );
            }

            $liquidacion_automatica = (int) get_user_meta($usuario_id, 'liquidacion_automatica', true);

            if ($liquidacion_automatica === 1) {
                wp_send_json_error([
                    'mensaje' => 'Tienes activada la liquidación automática. Para generar una liquidación manual primero debes desactivar la opción de liquidación automática en la configuración.'
                ]);
            }

            $farmacia_liquidacion = get_user_meta($usuario_id, 'farmacia_liquidacion', true);

            $es_independiente = empty($farmacia_liquidacion) ? false : ( (int)$farmacia_liquidacion === 1 );
            

            $fecha_inicio = formatear_fecha($_POST['fecha_inicio']);

            $fecha_fin = formatear_fecha($_POST['fecha_fin']);

            $resultado_rango_fechas = validar_rango_fechas($fecha_inicio, $fecha_fin);

            if (!$resultado_rango_fechas['valido']) {
                wp_send_json_error(
                    ['mensaje' => $resultado_rango_fechas['mensaje']]
                );
                return;
            }

            $autorizaciones_excluidas = isset($_POST['lista_autorizaciones_excluidas']) && is_array($_POST['lista_autorizaciones_excluidas'])
                ? array_map('intval', $_POST['lista_autorizaciones_excluidas'])
                : [];

            if (!is_array($autorizaciones_excluidas)) {
                wp_send_json_error(
                    ['mensaje' => 'Las autorizaciones excluidas son inválidas.']
                );
            }

            $condicion_autorizaciones_excluidas = '';
            if (!empty($autorizaciones_excluidas)) {
                $ids_autorizaciones_excluidas = implode(",", $autorizaciones_excluidas);
                $condicion_autorizaciones_excluidas = "AND ca.id NOT IN ($ids_autorizaciones_excluidas)";
            }

            $autorizaciones = obtener_autorizaciones_pendientes_liquidar(
                $usuario_id,
                $cadena_id,
                $fecha_inicio,
                $fecha_fin,
                $condicion_autorizaciones_excluidas,
                $es_independiente
            );

            if (empty($autorizaciones)) {
                wp_send_json_error([
                    'mensaje' => 'No se encontraron autorizaciones pendientes de liquidación en este rango.',
                ]);
            }

            $id_liquidacion = crear_lote_liquidacion($usuario_id);

            if ($id_liquidacion === false) {
                wp_send_json_error(
                    ['mensaje' => 'No fue posible iniciar el proceso de liquidación. Intenta nuevamente.'],
                    500
                );
            }

            $ids_autorizaciones  = wp_list_pluck($autorizaciones, 'id');

            if (empty($ids_autorizaciones)) {
                wp_send_json_error([
                    'mensaje' => 'No encontramos autorizaciones disponibles para continuar con el proceso.'
                ]);
            }

            $resultado_actualizacion = liquidar_autorizaciones_pendientes(
                $ids_autorizaciones,
                $id_liquidacion,
                $tamano_lote,
                $pausa_microsegundos
            );

            if ($resultado_actualizacion === 0) {
                wp_send_json_error([
                    'mensaje' => 'No fue posible liquidar las autorizaciones. Intenta nuevamente.'
                ]);
            }

            $autorizaciones_fallidas = autorizaciones_no_liquidadas($ids_autorizaciones);

            $total_fallidos = count($autorizaciones_fallidas);

            $productos = resumen_autorizaciones_liquidadas($id_liquidacion);

            if (empty($productos)) {
                wp_send_json_error([
                    'mensaje' => 'No se encontraron productos asociados a esta liquidación. Por favor, contacta con soporte técnico.',
                ]);
            }

            $total_general = autorizaciones_liquidadas($id_liquidacion);

            if (empty($total_general)) {
                wp_send_json_error([
                    'mensaje' => 'No fue posible calcular el total de la liquidación. Por favor, contacta con soporte técnico.',
                ]);
            }

            $correo_enviado = enviar_correo_resumen_liquidacion(
                $id_liquidacion,
                $total_general,
                $productos,
                $usuario
            );

            $mensaje_liquidacion  = !empty($autorizaciones_fallidas)
                ? 'La liquidación se completó, aunque algunas autorizaciones no pudieron ser liquidadas.'
                : 'La liquidación se realizó correctamente.';

            $mensaje_liquidacion .= $correo_enviado
                ? ' El resumen fue enviado a tu correo electrónico.'
                : ' No fue posible enviar el resumen por correo electrónico.';

            wp_send_json_success([
                'mensaje' => $mensaje_liquidacion,
                'resumen' => [
                    'fecha' => wp_date('d-m-Y'),
                    'lote' => $id_liquidacion,
                    'total_general' => $total_general,
                    'productos' => $productos,
                    'total_fallidos' => $total_fallidos,
                ]
            ]);
        }

        if ($procedimiento == 'guardar_configuracion_liquidacion_cadena') {

            $usuario = new WP_User(get_current_user_id());
            $usuario_id = $usuario->ID;

            $liquidacion_automatica = intval($_POST['liquidacion_automatica']);
            $valores_validos_liquidacion_automatica = [0, 1];

            if (empty($usuario_id)) {
                wp_send_json_error(
                    ['mensaje' => 'No fue posible identificar tu usuario. Por favor, vuelve a intentarlo.']
                );
            }

            $cadena_id = get_user_meta($usuario_id, 'id_farmacia', true);

            if (empty($cadena_id)) {
                wp_send_json_error(
                    ['mensaje' => 'No pudimos validar la cadena asociada a tu usuario. Intenta nuevamente.']
                );
            }

            if (!in_array($liquidacion_automatica, $valores_validos_liquidacion_automatica, true)) {
                wp_send_json_error([
                    'mensaje' => 'Por favor, indica si deseas habilitar la liquidación automática.'
                ]);
            }

            if ($liquidacion_automatica === 1) {
                $liquidacion_periodo = sanitize_text_field(strtolower(trim($_POST['liquidacion_periodo'] ?? '')));
                $periodos_validos_liquidacion = ['mensual', 'quincenal'];

                if (empty($liquidacion_periodo)) {
                    wp_send_json_error([
                        'mensaje' => 'Por favor, selecciona un período para la liquidación.'
                    ]);
                }

                if (!in_array($liquidacion_periodo, $periodos_validos_liquidacion, true)) {
                    wp_send_json_error([
                        'mensaje' => 'El periodo seleccionado no es válido.'
                    ]);
                }

                if ($liquidacion_periodo === 'mensual') {
                    $dia_liquidacion_mensual = intval($_POST['dia_liquidacion_mensual'] ?? 0);

                    if (empty($dia_liquidacion_mensual) || !verificar_dia_permitido_liquidacion($dia_liquidacion_mensual, 1, 5)) {
                        wp_send_json_error([
                            'mensaje' => 'Por favor, seleccione un día válido para la liquidación mensual.'
                        ]);
                    }
                } elseif ($liquidacion_periodo === 'quincenal') {
                    $dia_liquidacion_primera_quincena = intval($_POST['dia_liquidacion_primera_quincena'] ?? 0);
                    $dia_liquidacion_segunda_quincena = intval($_POST['dia_liquidacion_segunda_quincena'] ?? 0);

                    if (empty($dia_liquidacion_primera_quincena) || !verificar_dia_permitido_liquidacion($dia_liquidacion_primera_quincena, 16, 18)) {
                        wp_send_json_error([
                            'mensaje' => 'Por favor, seleccione un día válido para la primera quincena.'
                        ]);
                    }

                    if (empty($dia_liquidacion_segunda_quincena) || !verificar_dia_permitido_liquidacion($dia_liquidacion_segunda_quincena, 1, 3)) {
                        wp_send_json_error([
                            'mensaje' => 'Por favor, seleccione un día válido para la segunda quincena.'
                        ]);
                    }
                }
            }

            $correos_enviados = $_POST['correos'] ?? [];
            $correo_usuario = strtolower(trim($usuario->user_email ?? ''));
            $correos_laboratorio = obtener_correos_laboratorio();

            $correos = [];

            if (!empty($correos_enviados)) {

                if (!is_array($correos_enviados)) {
                    wp_send_json_error([
                        'mensaje' => 'No se pudieron procesar los correos. Inténtalo nuevamente.'
                    ]);
                }

                foreach ($correos_enviados as $correo) {
                    $correo = sanitize_email(strtolower(trim($correo)));

                    if (empty($correo)) {
                        continue;
                    }

                    if (!is_email($correo)) {
                        wp_send_json_error([
                            'mensaje' => "El correo '$correo' no es válido."
                        ]);
                    }

                    if ($correo === $correo_usuario) {
                        wp_send_json_error([
                            'mensaje' => "El correo '$correo' corresponde al usuario y no puede agregarse como correo adicional."
                        ]);
                    }

                    if (in_array($correo, $correos_laboratorio, true)) {
                        wp_send_json_error([
                            'mensaje' => "El correo '$correo' ya está configurado por defecto. No es necesario agregarlo."
                        ]);
                    }

                    if (in_array($correo, $correos, true)) {
                        wp_send_json_error([
                            'mensaje' => "El correo '$correo' ya fue añadido. No puedes repetir correos."
                        ]);
                    }

                    $correos[] = $correo;
                }
            }

            update_user_meta($usuario_id, 'liquidacion_automatica', $liquidacion_automatica);
            update_user_meta($usuario_id, 'liquidacion_correos', $correos);

            if ($liquidacion_automatica === 1) {
                update_user_meta($usuario_id, 'liquidacion_intervalo', $liquidacion_periodo);

                if ($liquidacion_periodo === 'mensual') {
                    update_user_meta($usuario_id, 'dia_liquidacion_mensual', $dia_liquidacion_mensual);

                    delete_user_meta($usuario_id, 'dia_liquidacion_primera_quincena');
                    delete_user_meta($usuario_id, 'dia_liquidacion_segunda_quincena');
                } elseif ($liquidacion_periodo === 'quincenal') {

                    update_user_meta($usuario_id, 'dia_liquidacion_primera_quincena', $dia_liquidacion_primera_quincena);
                    update_user_meta($usuario_id, 'dia_liquidacion_segunda_quincena', $dia_liquidacion_segunda_quincena);

                    delete_user_meta($usuario_id, 'dia_liquidacion_mensual');
                }
            } else {
                delete_user_meta($usuario_id, 'liquidacion_intervalo');
                delete_user_meta($usuario_id, 'dia_liquidacion_mensual');
                delete_user_meta($usuario_id, 'dia_liquidacion_primera_quincena');
                delete_user_meta($usuario_id, 'dia_liquidacion_segunda_quincena');
            }

            wp_send_json_success([
                'mensaje' => 'La configuración se guardó exitosamente.',
                'liquidacion_automatica' => $liquidacion_automatica,
                'liquidacion_periodo' => $liquidacion_periodo,
                'liquidacion_correos' => $correos,
                'dia_liquidacion_mensual' => $dia_liquidacion_mensual,
                'dia_liquidacion_primera_quincena' => $dia_liquidacion_primera_quincena,
                'dia_liquidacion_segunda_quincena' => $dia_liquidacion_segunda_quincena,
            ]);
        }

        if ($procedimiento == 'obtener_configuracion_liquidacion_cadena') {
            $usuario = new WP_User(get_current_user_id());

            $usuario_id = $usuario->ID;

            if (empty($usuario_id)) {
                wp_send_json_error(
                    ['mensaje' => 'No fue posible identificar tu usuario. Por favor, vuelve a intentarlo.'],
                );
            }

            $cadena_id = get_user_meta($usuario_id, 'id_farmacia', true);

            if (empty($cadena_id)) {
                wp_send_json_error(
                    ['mensaje' => 'No pudimos validar la cadena asociada a tu usuario. Intenta nuevamente.'],
                );
            }

            $liquidacion_automatica = get_user_meta(get_current_user_id(), 'liquidacion_automatica', true);
            $liquidacion_intervalo = get_user_meta(get_current_user_id(), 'liquidacion_intervalo', true) ?? '';
            $liquidacion_correos = get_user_meta(get_current_user_id(), 'liquidacion_correos', true);
            $dia_liquidacion_mensual = (int) get_user_meta($usuario_id, 'dia_liquidacion_mensual', true);
            $dia_liquidacion_primera_quincena = (int) get_user_meta($usuario_id, 'dia_liquidacion_primera_quincena', true);
            $dia_liquidacion_segunda_quincena = (int) get_user_meta($usuario_id, 'dia_liquidacion_segunda_quincena', true);

            wp_send_json_success([
                'mensaje' => 'La configuración se cargó exitosamente.',
                'liquidacion_automatica' => ($liquidacion_automatica === '' || $liquidacion_automatica === null)
                    ? ''
                    : (int) $liquidacion_automatica,
                'liquidacion_intervalo' => !empty($liquidacion_intervalo) ? $liquidacion_intervalo : '',
                'liquidacion_correos' => !empty($liquidacion_correos) && is_array($liquidacion_correos) ? $liquidacion_correos : [],
                'dia_liquidacion_mensual' => !empty($dia_liquidacion_mensual) ? $dia_liquidacion_mensual : '',
                'dia_liquidacion_primera_quincena' => !empty($dia_liquidacion_primera_quincena) ? $dia_liquidacion_primera_quincena : '',
                'dia_liquidacion_segunda_quincena' => !empty($dia_liquidacion_segunda_quincena) ? $dia_liquidacion_segunda_quincena : '',
            ]);
        }
    }
}
 