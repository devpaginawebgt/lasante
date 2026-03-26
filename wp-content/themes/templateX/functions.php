<?php
//Includes
include(get_template_directory() . '/includes/front/enqueue.php');
include(get_template_directory() . '/includes/setup.php');
require_once get_template_directory() . '/includes/class-wp-bootstrap-navwalker.php';
require_once get_template_directory() . '/mensajes/vendor/autoload.php';
require_once(ABSPATH . 'wp-admin/includes/user.php');

use Twilio\Rest\Client;
//AJAX
include(get_template_directory() . '/includes/front/ajax/ajax-departamentos.php');
include(get_template_directory() . '/includes/front/ajax/ajax-buscar-medicos.php');
include(get_template_directory() . '/includes/front/ajax/ajax-farmacias.php');
include(get_template_directory() . '/includes/front/ajax/ajax-productos.php');

include(get_template_directory() . '/includes/front/ajax/ajax-nueva_sucursal_cr.php');

// ************* LIQUIDACION **************
include(get_template_directory() . '/includes/front/ajax/ajax-liquidacion.php');

//Guardar paciente
include(get_template_directory() . '/includes/front/guardar-paciente.php');
include(get_template_directory() . '/includes/front/guardar-dependiente.php');
//Ingresar Compra
include(get_template_directory() . '/includes/back/ingresar-compra.php');
//Realizar canje 
include(get_template_directory() . '/includes/back/realizar-canje.php');
//Login 
include(get_template_directory() . '/includes/back/login.php');
//Paneles AJAX
include(get_template_directory() . '/includes/back/panel-farmaceutico.php');
include(get_template_directory() . '/includes/back/panel-admin.php');
include(get_template_directory() . '/includes/front/ajax/ajax-admin-reportes.php');
//Hooks
add_action('wp_enqueue_scripts', 'pwg_enqueue');
add_action('after_setup_theme', 'pwg_setup_theme');
add_action('wp_ajax_nopriv_a_optener_departamentos', 'a_optener_departamentos');

add_action('wp_ajax_nopriv_a_optener_productos', 'a_optener_productos');
add_action('wp_ajax_nopriv_a_optener_medicos', 'a_optener_medicos');
//Admin
add_action('wp_ajax_a_optener_departamentos', 'a_optener_departamentos');
add_action('wp_ajax_a_admin_reportes', 'a_admin_reportes');

add_action('wp_ajax_a_optener_farmacias', 'a_optener_farmacias');
add_action('wp_ajax_nopriv_a_optener_farmacias', 'a_optener_farmacias');
add_action('wp_ajax_a_optener_productos', 'a_optener_productos');
add_action('wp_ajax_a_optener_medicos', 'a_optener_medicos');
//Guarda los datos
add_action('admin_post_a_guardar_paciente', 'a_guardar_paciente');
add_action('admin_post_a_guardar_dependiente', 'a_guardar_dependiente');
add_action('admin_post_nopriv_a_guardar_paciente', 'a_guardar_paciente');
//Registra la compra
add_action('admin_post_a_ingresar_compra', 'a_ingresar_compra');
add_action('admin_post_nopriv_a_ingresar_compra', 'a_ingresar_compra');
//Registrar canje
add_action('admin_post_a_realizar_canje', 'a_realizar_canje');
//Login 
add_action('wp_ajax_nopriv_a_login_panel', 'a_login_panel');
//Paneles 
//Farmaceutico
add_action('wp_ajax_a_panel_farmaceutico', 'a_panel_farmaceutico');
add_action('wp_ajax_nopriv_a_panel_farmaceutico', 'a_panel_farmaceutico');
//Admin
add_action('wp_ajax_a_panel_administrativo', 'a_panel_administrativo');

// Nueva Sucursal CR
add_action('wp_ajax_a_nueva_sucursal_cr', 'a_nueva_sucursal_cr');
add_action('wp_ajax_nopriv_a_nueva_sucursal_cr', 'a_nueva_sucursal_cr');

// ************* LIQUIDACION **************
add_action('wp_ajax_a_administrar_liquidaciones_autorizaciones', 'a_administrar_liquidaciones_autorizaciones');

function connect_quiniela()
{
    global $quinieladb;
    $quinieladb = new wpdb('cuatro5_soporte', 'aYAYxxnRjeUA', 'cuatro5_quiniela', 'localhost');
}
function connect_another_db()
{
    global $seconddb;
    $seconddb = new wpdb('cuatro5_farmandina', 'FScomunica2', 'cuatro5_farmandina', 'localhost');
}
add_action('init', 'connect_another_db');
add_action('init', 'connect_quiniela');

//Funcion de pais
function sesion_pais()
{
    session_start();
    $seleccionarPais = $_GET['pais'] ? $_GET['pais'] : false;
    if ($seleccionarPais) {
        $_SESSION['pais'] = $seleccionarPais;
    }
    if (! isset($_SESSION['pais'])) {
        $ip = $_SERVER['REMOTE_ADDR']; // This will contain the ip of the request

        $url = "http://api.ipinfo.io/lite/" . urlencode($ip) .
            "?token=" . GEOLOCATION_API_KEY;

        $dataArray = json_decode(file_get_contents($url));
        $paisCliente = $dataArray->country_code;
        $_SESSION['pais'] = $paisCliente;
    }
}
add_action('init', 'sesion_pais');

function validar_pais_disponible()
{
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }

    $pais_usuario = $_SESSION['pais'] ?? '';

    $pagina_no_disponible_id = 656;

    $pagina_no_disponible_url = get_permalink($pagina_no_disponible_id);

    if ($pais_usuario === 'SV' && !is_page($pagina_no_disponible_id)) {
        wp_redirect($pagina_no_disponible_url);
        exit;
    }
}
add_action('template_redirect', 'validar_pais_disponible');


//Funciones
//Devuelve toda la informacion del paciente de la tabla pacientes
function fechaBaseDatos($fecha)
{
    $fecha = DateTime::createFromFormat('d/m/Y', $fecha);
    $fecha = date_format($fecha, 'Y-m-d');
    return $fecha;
}
function verificarDPI($dpi)
{
    global $wpdb;
    $dpi = $wpdb->get_row($wpdb->prepare(
        "
					SELECT * FROM " . $wpdb->prefix . "atulado_pacientes 
					where numero_documento LIKE %s",
        $dpi
    ));
    return $dpi;
}
function verificarID($dpi)
{
    global $wpdb;
    $usuario = $wpdb->get_row($wpdb->prepare(
        "
					SELECT * FROM " . $wpdb->prefix . "atulado_dependientes 
					where id=%d",
        $dpi
    ));
    return $usuario;
}
function verificarDPID($dpi)
{
    global $wpdb;
    $dpi = $wpdb->get_row($wpdb->prepare(
        "
					SELECT * FROM " . $wpdb->prefix . "atulado_dependientes 
					where numero_documento LIKE %s",
        $dpi
    ));
    return $dpi;
}
function usuarioInfo($id)
{
    global $wpdb;
    $usuario = $wpdb->get_row($wpdb->prepare(
        "
					SELECT * FROM " . $wpdb->prefix . "atulado_pacientes 
					where id=%d",
        $id
    ));
    return $usuario;
}
function usuarioInfoDependiente($id)
{
    global $wpdb;
    $usuario = $wpdb->get_row($wpdb->prepare(
        "
					SELECT * FROM " . $wpdb->prefix . "users 
					where ID=%d",
        $id
    ));
    return $usuario;
}
function prodcutoInfo($id)
{
    global $wpdb;
    $producto = $wpdb->get_row($wpdb->prepare(
        "
					SELECT * FROM " . $wpdb->prefix . "atulado_productos 
					where id=%d",
        $id
    ));
    return $producto;
}
function guardarBDQuiniela($nombreTabla, $registros, $formato)
{
    global $quinieladb;
    $guardar = $quinieladb->insert($nombreTabla, $registros, $formato);
    return $quinieladb->insert_id;
}
function numeroCanjesUtilizados($id, $idProducto)
{
    global $wpdb;
    //obtener fecha de inscripcion
    $usuario = usuarioInfo($id);
    $fechaPrograma = $usuario->fecha_inicio_programa;
    $numeroCanjes = $wpdb->get_row($wpdb->prepare(
        "
					SELECT SUM(cantidad_canjes) AS cantidadTotalCanjes FROM " . $wpdb->prefix . "atulado_canjes_admin 
					where id_paciente=%d and id_producto=%d and fecha>=%s",
        $id,
        $idProducto,
        $fechaPrograma
    ));
    return $numeroCanjes->cantidadTotalCanjes;
}
//Verifica si ya esta registrada la factura y contiene el mismo producto devuelve true si no esta en el sistema
function verificarFactura($factura, $idPorducto)
{
    global $wpdb;
    $facturas = $wpdb->get_row($wpdb->prepare(
        "
							SELECT * FROM " . $wpdb->prefix . "atulado_canje 
							where concat_ws('', serie_factura, no_factura)=%s and id_producto=%d and id_usuario_anulacion=0 ORDER BY id ASC",
        $factura,
        $idPorducto
    ));
    return empty($facturas) ? true : false;
}
function guardarBD($nombreTabla, $registros, $formato)
{
    global $wpdb;
    $nombre_tabla = $wpdb->prefix . $nombreTabla;
    $guardar = $wpdb->insert($nombre_tabla, $registros, $formato);

    return $wpdb->insert_id;
}
function verificarFecha($fecha, $separador, $fechaIngles)
{
    $fecha = $fecha;
    $valores = explode($separador, $fecha);
    if ($fechaIngles && count($valores) == 3 && checkdate($valores[1], $valores[2], $valores[0])) {
        //formato Mes - Dia - Años recibe 0000-00-00
        return true;
    } elseif (count($valores) == 3 && checkdate($valores[1], $valores[0], $valores[2])) {
        //Formato 00-00-0000
        return true;
    } else {
        return false;
    }
}

function actualizarBaseDatos($nombreTabla, $datosActualizar, $formato, $where, $formatoWhere)
{
    global $wpdb;
    //Actualizar tabla
    $nombre_tabla = $wpdb->prefix . $nombreTabla;
    //Datos actualizar
    $actualizarCanje = $wpdb->update($nombre_tabla, $datosActualizar, $where, $formato, $formatoWhere);
    return $actualizarCanje;
}

function enviarMensajes($telefono, $mensaje)
{
}

function diasALaFecha($fechaVerificar)
{
    $fechaHoy = current_time("Y-m-d");

    $datetime1 = new DateTime($fechaVerificar);
    $datetime2 = new DateTime($fechaHoy);
    $interval = $datetime1->diff($datetime2);

    return $interval;
}

function limpiarString($texto)
{
    $textoLimpio = preg_replace('([^A-Za-z0-9])', '', $texto);
    return $textoLimpio;
}


function gestionarDoctorYPacientes($doctor, $id_doctor, $colegiado, $idUsuario, $idProductoArray, $idPais, $userId)
{
    global $wpdb;

    // Seleccionar la tabla correcta según el país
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

    // ===================DOCTOR==============
    if ($id_doctor == 0) {
        // Si $id_doctor es 0, verificar si el nombre del médico y el colegiado ya existen
        $doctor_existente = $wpdb->get_row($wpdb->prepare(
            "SELECT id FROM $table_name WHERE nombre = %s OR colegiado = %s",
            $doctor,
            $colegiado
        ));

        if ($doctor_existente) {
            // Si ya existe el doctor, asignar su ID
            $id_doctor = $doctor_existente->id;
        } else {
            // Crear un nuevo doctor si no existe
            $wpdb->insert(
                $table_name,
                array(
                    'nombre' => strtoupper($doctor),
                    'colegiado' => $colegiado,
                ),
                array('%s', '%s')
            );

            $id_doctor = $wpdb->insert_id;

            if (!$id_doctor) {
                // Error al crear el doctor, no hacer nada
                return;
            }
        }
    } else {
        // Verificar si el número de colegiado ya está asignado a otro doctor
        $colegiado_existente = $wpdb->get_var($wpdb->prepare(
            "SELECT id FROM $table_name WHERE colegiado = %s AND id != %d",
            $colegiado,
            $id_doctor
        ));

        // Verificar si el doctor actual ya tiene un número de colegiado asignado
        $colegiado_actual = $wpdb->get_var($wpdb->prepare(
            "SELECT colegiado FROM $table_name WHERE id = %d",
            $id_doctor
        ));

        // Verificar todas las condiciones antes de actualizar
        if (!$colegiado_existente && empty($colegiado_actual)) {
            // Si no existe el colegiado en otro doctor y el doctor actual no tiene colegiado, actualizar
            $wpdb->update(
                $table_name,
                array('colegiado' => $colegiado),
                array('id' => $id_doctor),
                array('%s'),
                array('%d')
            );
        }
    }


    // Proceder con la inserción en la tabla doctores_pacientes para cada producto
    foreach ($idProductoArray as $idProducto) {
        $idProducto = (int) $idProducto;

        // Verificar si ya existe una relación entre el doctor, paciente y el producto
        $doctor_paciente_existente = $wpdb->get_var($wpdb->prepare(
            "SELECT id FROM {$wpdb->prefix}atulado_doctores_pacientes WHERE id_doctor = %d AND id_paciente = %d AND id_producto = %d",
            $id_doctor,
            $idUsuario,
            $idProducto // Verificamos para cada producto en el array
        ));

        if (!$doctor_paciente_existente) {
            // Si no existe la relación, proceder con la inserción
            $wpdb->insert(
                "{$wpdb->prefix}atulado_doctores_pacientes",
                array(
                    'id_paciente' => $idUsuario,
                    'id_doctor' => $id_doctor,
                    'id_producto' => $idProducto,
                    'id_pais' => $idPais,
                    'id_sucursal' => $userId,
                    'fecha' => current_time('Y-m-d') // Fecha actual
                ),
                array('%d', '%d', '%d', '%d', '%d', '%s')
            );
        } else {
            // Si ya existe la relación, continuar con el siguiente producto
            continue;
        }
    }
}


// Mensajes
function obtener_token()
{
    $url = 'https://api.webhooksms.com/authorization-endpoint/v1/api/get/token';

    $data = [
        "apikey" => "LOaJ2v3xzk2w9hU6unZJ1ge/Fr5lWNrfL6Z3lCQpT9GGjHLYdbPf5ZBvYwf9es2IFdssp7gBwXVGuHfY9QL3sw==",
        "secret" => "pUWMmdrLmZKYQ1KRI76uaGO1vbsa3nSZmy7bRFxQMESc0VaXagsNxTz7nFaaFMtuwzHhVssgLSZyuexajNh3DQ=="
    ];

    $headers = ['Content-Type' => 'application/json'];

    $response = wp_remote_post($url, [
        'headers' => $headers,
        'body' => json_encode($data),
        'method' => 'POST',
        'data_format' => 'body'
    ]);


    if (is_wp_error($response)) {
        // error_log("Error al obtener el token: " . $response->get_error_message());
        return null;
    }

    $body = json_decode(wp_remote_retrieve_body($response), true);
    return $body['token'] ?? null;
}



function enviar_sms_lasante_recordatorio($celular, $token)
{
    $url = 'https://api.webhooksms.com/sms-template-endpoint/api/v1/sms/template/messaging';

    $data = [
        "apikey" => "LOaJ2v3xzk2w9hU6unZJ1ge/Fr5lWNrfL6Z3lCQpT9GGjHLYdbPf5ZBvYwf9es2IFdssp7gBwXVGuHfY9QL3sw==",
        "nameTemplate" => "PLSDIC",
        "msisdn" => $celular
    ];


    $headers = [
        'Authorization' => 'Bearer ' . $token,
        'Content-Type' => 'application/json'
    ];

    $response = wp_remote_post($url, [
        'headers' => $headers,
        'body' => json_encode($data),
        'method' => 'POST',
        'data_format' => 'body',
        'timeout' => 15
    ]);

    if (is_wp_error($response)) {
        // error_log("Error al enviar SMS a $celular: " . $response->get_error_message());
        return false;
    }

    $body = json_decode(wp_remote_retrieve_body($response), true);
    return isset($body['code']) && $body['code'] == 0;
}

function enviar_correo_lasante_recordatorio($nombre, $apellido, $correo)
{
    $subject = "¡Protege tu corazón! Tips Plan + Salud";
    $nombre_laboratorio = 'La Santé';
    $headers = array('Content-Type: text/html; charset=UTF-8');

    $link_pagina_promocion = 'https://massalud.lasanteca.com';
    $link_imagen_promocion = 'https://massalud.lasanteca.com/wp-content/uploads/2024/12/MAIL-MKT-SALUD-LA-SANTE_2.png';

    $body = "
		<div style='background-color: #f7f7f7; padding: 20px; font-family: Arial, sans-serif; color: #000;'>
            <div style='background-color: #ffffff; max-width: 600px; margin: 0 auto; padding: 20px; border-radius: 8px; border: 1px solid #dddddd;'>
                <h1 style='color: #01459c; font-size: 22px; text-align: center;'>¡Hola, {$nombre} {$apellido}!</h1>

		       <p style='font-size: 16px; text-align: center; color: #000;'>
                    En el programa <strong>+ Salud {$nombre_laboratorio}</strong>, te ofrecemos consejos para cuidar de tu corazón y mejorar tu bienestar. ¡Descubre los mejores tips con Plan + Salud!
                </p>

                <div style='text-align: center; margin: 20px 0;'>
                    <a href='{$link_pagina_promocion}' target='_blank'>
                        <img src='{$link_imagen_promocion}' alt='Imagen de recordatorio Farmandina' style='max-width: 100%; height: auto; border-radius: 8px;'>
                    </a>
                </div>

                <p style='text-align: center; font-size: 14px; color: #555;'>
                    Si no logras visualizar la imagen, haz clic 
                    <a href='{$link_imagen_promocion}' target='_blank' style='color: #01459c; text-decoration: underline;'>aquí</a>.
                </p>

				<p style='font-size: 14px; color: #555555; text-align: center; margin-top: 20px;'>
				Gracias por confiar en <strong>+ Salud {$nombre_laboratorio}</strong>. Estamos aquí para ayudarte a cumplir con tu tratamiento y mejorar tu bienestar.
				</p>
            </div>
        </div>
		";

    $envio_correcto = wp_mail($correo, $subject, $body, $headers);

    return $envio_correcto;
}


function verificar_tiene_canje_paciente($id_paciente, $id_producto)
{
    global $wpdb;

    $get_paciente = usuarioInfo($id_paciente);
    $get_producto = prodcutoInfo($id_producto);

    if (!$get_paciente || !$get_producto) {
        return [
            'mensaje' => 'No se encontró información del paciente o del producto.',
            'canjes_disponibles' => 0,
            'productos_faltantes' => 0
        ];
    }

    // Obtener dias de vencimiento de factura

    $user_id = get_current_user_id();

    $id_farmacia = get_user_meta($user_id, 'id_farmacia', true);

    $dias_vencimiento = obtener_dias_vencimiento_factura($id_producto, $id_farmacia);

    // Obtener fecha de facturas activas

    $fecha_actual = current_time("Y-m-d");

    $fecha_factura_activa = date("Y-m-d", strtotime("$fecha_actual - $dias_vencimiento days"));


    $cantidad_factura_disponible = $wpdb->get_row($wpdb->prepare(
        "
        SELECT SUM(cantidad - cantidades_utilizadas) AS cantidad_disponible
        FROM {$wpdb->prefix}atulado_canje
        WHERE id_paciente = %d AND id_producto = %d AND fecha >= %s AND activo = 0
        ",
        $id_paciente,
        $id_producto,
        $fecha_factura_activa
    ));

    $cantidad_producto_disponible = (int)$cantidad_factura_disponible->cantidad_disponible;
    $cantidad_requerida_canje = $get_producto->condicion;
    $maximo_canjes = $get_producto->maximo_canjes;

    $canjesUtilizados = (int)numeroCanjesUtilizados($id_paciente, $id_producto);



    // Si ya alcanzó el máximo de canjes permitidos
    if ($canjesUtilizados >= $maximo_canjes) {
        return [
            'mensaje' => "El paciente ya alcanzó el máximo de $maximo_canjes canjes permitidos.",
            'canjes_disponibles' => 0,
            'productos_faltantes' => 0
        ];
    }

    // Calcular canjes disponibles y productos faltantes
    $canjes_disponibles = $cantidad_requerida_canje != 0
        ? floor($cantidad_producto_disponible / $cantidad_requerida_canje)
        : 0;

    $productos_faltantes = max(0, $cantidad_requerida_canje - $cantidad_producto_disponible);

    $mensaje = $canjes_disponibles > 0
        ? "El paciente tiene $canjes_disponibles canje(s) disponible(s)."
        : "Falta registrar $productos_faltantes producto(s) para obtener el canje.";

    return [
        'mensaje' => $mensaje,
        'canjes_disponibles' => $canjes_disponibles,
        'productos_faltantes' => $productos_faltantes
    ];
}

function obtenerIdPais()
{
    $paises = [
        'PA' => 3, // Panama
        'NI' => 4, // Nicaragua
        'CR' => 5  // Costa Rica 
    ];

    if (is_user_logged_in()) {
        return get_user_meta(get_current_user_id(), 'id_pais', true) ?: $paises['GT'];
    }

    $pais_sesion = $_SESSION['pais'] ?? 'GT';

    return $paises[$pais_sesion] ?? $paises['GT'];
}


/**
 * Devuelve el período de validez de un registro de compra de producto, dependiendo de 
 * la condición de canje. Por defecto: 90 días.
 *
 * @param int $id_producto      ID del producto a obtener condición
 * @param int|null $id_cadena   ID de la cadena de farmacias.
 *
 * @return int         Devuelve un número entero de los días de vencimiento
 */
function obtener_dias_vencimiento_factura($id_producto, $id_cadena)
{

    // Para cruz verde, el período de validez por defecto es 366 días

    // if ((is_string($id_cadena) || is_integer($id_cadena)) && (int)$id_cadena === 1 ) {

    // 	return 366;

    // }

    // Valor por defecto

    $dias_por_defecto = 90;

    // Obtener los días de vencimiento de la factura en base a la condicion

    if (!is_string($id_producto) && !is_integer($id_producto)) {

        return $dias_por_defecto;
    }

    $id_producto = (int)$id_producto;

    if ($id_producto < 1) {

        return $dias_por_defecto;
    }

    global $wpdb;

    $query_dias = $wpdb->prepare(
        "SELECT
			con.dias_vencimiento
		 FROM 
		 	{$wpdb->prefix}atulado_productos pr
		 LEFT JOIN
		 	{$wpdb->prefix}atulado_condiciones con ON pr.condicion = con.condicion
		 WHERE
		 	pr.id = %d",
        $id_producto
    );

    $dias_db = $wpdb->get_var($query_dias);

    if (empty($dias_db)) {

        return $dias_por_defecto;
    }

    $dias_vencimiento = (int)$dias_db;

    if (empty($dias_vencimiento)) {

        return $dias_por_defecto;
    }

    return $dias_vencimiento;
}


// NUEVAS FUNCIONES LIQUIDACION

/* ------------------------------------------
   FUNCIONES PARA DATATABLES REPORTE DE LIQUIDACIÓN
-------------------------------------------*/
function respuesta_error_datatable($mensaje = 'Ocurrió un error inesperado.')
{

    $draw = isset($_POST['draw']) ? intval($_POST['draw']) : 0;

    wp_send_json([
        'draw' => $draw,
        'recordsTotal' => 0,
        'recordsFiltered' => 0,
        'data' => [],
        'error' => $mensaje
    ]);
}

/* ------------------------------------------
   FORMATEAR FECHA REPORTE DE LIQUIDACIÓN
-------------------------------------------*/
function formatear_fecha($fecha)
{
    $fecha = sanitize_text_field($fecha);

    if (empty($fecha)) {
        return null;
    }

    if (preg_match('/^\d{4}-\d{2}-\d{2}$/', $fecha)) {
        return $fecha;
    }

    $fecha_obj = DateTime::createFromFormat('d/m/Y', $fecha);

    return ($fecha_obj && $fecha_obj->format('d/m/Y') === $fecha)
        ? $fecha_obj->format('Y-m-d')
        : null;
}

/* ------------------------------------------
   VALIDAR RANGO DE FECHAS REPORTE DE LIQUIDACIÓN
-------------------------------------------*/
function validar_rango_fechas($fecha_inicio, $fecha_fin)
{

    if (empty($fecha_inicio) || empty($fecha_fin)) {
        return [
            'valido' => false,
            'mensaje' => 'Debe ingresar ambas fechas.'
        ];
    }

    if (
        !preg_match('/^\d{4}\-\d{2}\-\d{2}$/', $fecha_inicio) ||
        !preg_match('/^\d{4}\-\d{2}\-\d{2}$/', $fecha_fin)
    ) {

        return [
            'valido' => false,
            'mensaje' => 'Las fechas deben tener el formato YYYY-MM-DD.'
        ];
    }

    $inicio = DateTime::createFromFormat('Y-m-d', $fecha_inicio);
    $fin    = DateTime::createFromFormat('Y-m-d', $fecha_fin);

    if (!$inicio || !$fin) {
        return [
            'valido' => false,
            'mensaje' => 'Alguna de las fechas no es válida.'
        ];
    }

    if ($inicio > $fin) {
        return [
            'valido' => false,
            'mensaje' => 'La fecha inicial no puede ser mayor que la final.'
        ];
    }

    if ($inicio->format('Y-m') !== $fin->format('Y-m')) {
        return [
            'valido' => false,
            'mensaje' => 'El rango debe pertenecer al mismo mes y año.'
        ];
    }

    return ['valido' => true];
}

/* ------------------------------------------
   ENVIAR CORREO DE RESUMEN DE LIQUIDACIÓN
-------------------------------------------*/
function enviar_correo_resumen_liquidacion($id_liquidacion, $total_general, $productos, $usuario)
{
    $nombre_cadena = $usuario->display_name ?? 'N/A';
    $correo_cadena = $usuario->user_email ?? '';

    $correos_laboratorio = obtener_correos_laboratorio();
    $correos_adicionales_configurados = get_user_meta($usuario->ID, 'liquidacion_correos', true);
    $correos_adicionales = !empty($correos_adicionales_configurados) && is_array($correos_adicionales_configurados)
        ? $correos_adicionales_configurados
        : [];

    $correos = array_merge($correos_laboratorio, $correos_adicionales, [$correo_cadena]);

    ob_start();
?>

    <h1>Resumen de Liquidación - <?= esc_html($nombre_cadena); ?> (Lote #<?= intval($id_liquidacion); ?>)</h1>

    <table class="table table-bordered" style="width: 100%; margin-bottom: 1rem;">
        <thead>
            <tr>
                <th style="border:1px solid #dee2e6;">#</th>
                <th style="border:1px solid #dee2e6;">Fecha Liquidación</th>
                <th style="border:1px solid #dee2e6;">Lote</th>
                <th style="border:1px solid #dee2e6;">Producto</th>
                <th style="border:1px solid #dee2e6;">Cantidad</th>
            </tr>
        </thead>
        <tbody>
            <?php $i = 1;
            foreach ($productos as $item): ?>
                <tr>
                    <td style="border:1px solid #dee2e6;"><?= $i++; ?></td>
                    <td style="border:1px solid #dee2e6;"><?= wp_date('d-m-Y'); ?></td>
                    <td style="border:1px solid #dee2e6;"><?= esc_html($id_liquidacion); ?></td>
                    <td style="border:1px solid #dee2e6;"><?= esc_html($item->producto); ?></td>
                    <td style="border:1px solid #dee2e6;"><?= esc_html($item->cantidad); ?></td>
                </tr>
            <?php endforeach; ?>

            <tr style="background-color:#479fdc; color:white;">
                <td colspan="4" style="border:1px solid #dee2e6;"><strong>Total</strong></td>
                <td style="border:1px solid #dee2e6;"><strong><?= $total_general; ?></strong></td>
            </tr>
        </tbody>
    </table>
<?php
    $html = ob_get_clean();

    $subject = 'Resumen de Liquidación #' . $id_liquidacion . ' - ' . $nombre_cadena;
    $headers = ['Content-Type: text/html; charset=UTF-8'];

    return wp_mail($correos, $subject, $html, $headers);
}

/* ------------------------------------------
   OBTENER LISTA DE CORREOS LABORATORIO
-------------------------------------------*/
function obtener_correos_laboratorio()
{
    return [
        'gustavo.sandoval@lasante.com.co',
        'kimberly.hernandez@lasante.com.co',
    ];
}

/* ------------------------------------------
   OBTENER CADENAS CONFIGURADAS PARA LIQUIDACIÓN AUTOMATICA
-------------------------------------------*/
function obtener_cadenas_liquidacion_automatica($intervalo)
{

    global $wpdb;

    // ------ Obtenemos las farmacias independientes ------- //

    $args_independientes = [
        'role' => 'dependiente',
        'meta_query' => [
            'relation' => 'AND',
            [
                'key'     => 'id_farmacia',
                'compare' => 'EXISTS'
            ],
            [
                'key'     => 'id_pais',
                'compare' => 'IN',
                'value'   => [3, 4, 5]
            ],
            [
                'key'     => 'farmacia_liquidacion',
                'compare' => '=',
                'value'   => '1',
            ],
            [
                'key'     => 'liquidacion_automatica',
                'value'   => '1',
                'compare' => '='
            ],
            [
                'key'     => 'liquidacion_intervalo',
                'value'   => [$intervalo],
                'compare' => 'IN'
            ],
        ]
    ];

    $query_independientes = new WP_User_Query($args_independientes);

    $farmacias_independientes = $query_independientes->get_results();


    // ----- Filtro farmacias independientes para cadena ----- //

    $farmacias_independientes_excluir = obtener_farmacias_independientes();

    $cadena_ids_independientes = [];

    if (!empty($farmacias_independientes_excluir)) {

        // Obtener id_farmacia de farmacias independientes

        $ids_independientes = join(',', wp_list_pluck($farmacias_independientes_excluir, 'ID'));

        $cadena_ids = $wpdb->get_col(
            "SELECT
                meta_value
            FROM 
                {$wpdb->prefix}usermeta
            WHERE
                user_id IN ({$ids_independientes})
            AND
                meta_key = 'id_farmacia'"
        );

        $cadena_ids_independientes = array_map('intval', array_values(array_unique($cadena_ids)));
    }

    // ----- Obtenemos las cadenas ----- //

    $meta_queries = [
        'relation' => 'AND',
        [
            'key'     => 'id_farmacia',
            'compare' => 'EXISTS'
        ],
        [
            'key'     => 'id_pais',
            'compare' => 'IN',
            'value'   => [3, 4, 5]
        ],
        [
            'key'     => 'liquidacion_automatica',
            'value'   => '1',
            'compare' => '='
        ],
        [
            'key'     => 'liquidacion_intervalo',
            'value'   => [$intervalo],
            'compare' => 'IN'
        ],
    ];

    // Si existen farmacias independientes, se excluyen esos id_farmacia

    if (is_array($cadena_ids_independientes) && !empty($cadena_ids_independientes)) {

        $meta_queries[] = [
            'key'     => 'id_farmacia',
            'compare' => 'NOT IN',
            'value'   => $cadena_ids_independientes,
        ];
    }

    $args = [
        'role' => 'admin_dependientes',
        'meta_query' => $meta_queries,
    ];

    $query = new WP_User_Query($args);

    $cadenas = $query->get_results();

    return array_merge($farmacias_independientes, $cadenas);
}

/* ------------------------------------------
   OBTENER AUTORIZACIONES PENDIENTES DE LIQUIDAR
-------------------------------------------*/
function obtener_autorizaciones_pendientes_liquidar(
    $usuario_id,
    $cadena_id,
    $fecha_inicio,
    $fecha_fin,
    $condicion_autorizaciones_excluidas,
    $es_independiente

) {
    global $wpdb;

    $join_usermeta = "INNER JOIN {$wpdb->prefix}usermeta um  ON um.user_id = u.ID AND um.meta_key = 'id_farmacia'";

    $condicion_farmacia = 'um.meta_value = %d';

    $id_condicion = $cadena_id;

    if ($es_independiente === true) {

        $join_usermeta = '';

        $condicion_farmacia = 'u.ID = %d';

        $id_condicion = $usuario_id;
    }

    $query = $wpdb->prepare(
        "SELECT 
                    ca.id,
                    CONCAT_WS(' ', pac.nombre, pac.apellido) AS nombre_completo,
                    u.display_name AS farmacia, 
                    ca.cantidad_canjes AS cantidad, 
                    prod.nombre AS producto, 
                    ca.no_facturas AS facturas, 
                    ca.fecha
                FROM {$wpdb->prefix}atulado_canjes_admin ca
                INNER JOIN {$wpdb->prefix}users u ON u.ID = ca.id_farmacia
                {$join_usermeta}
                INNER JOIN {$wpdb->prefix}atulado_productos prod ON prod.id = ca.id_producto
                INNER JOIN {$wpdb->prefix}atulado_pacientes pac ON pac.id = ca.id_paciente
                WHERE {$condicion_farmacia}
                AND ca.fecha BETWEEN %s AND %s
                AND ca.liquidado = 0
                AND ca.id_lote = 0
                $condicion_autorizaciones_excluidas
                ORDER BY ca.fecha ASC",
        $id_condicion,
        $fecha_inicio,
        $fecha_fin
    );

    return $wpdb->get_results($query);
}

/* ------------------------------------------
   CREAR LOTE DE LIQUIDACIÓN
-------------------------------------------*/
function crear_lote_liquidacion($usuario_id)
{
    global $wpdb;

    $resultado = $wpdb->insert(
        "{$wpdb->prefix}atulado_admin_liquidacion",
        [
            'id_dependiente' => $usuario_id,
            'estatus'        => 0,
            'fecha'          => wp_date('Y-m-d'),
        ],
        ['%d', '%d', '%s']
    );


    if ($resultado === false) {
        return false;
    }

    return $wpdb->insert_id;
}

/* ------------------------------------------
   LIQUIDAR AUTORIZACIONES PENDIENTES
-------------------------------------------*/
function liquidar_autorizaciones_pendientes(
    $ids_autorizaciones,
    $id_liquidacion,
    $tamano_lote = 300,
    $pausa_microsegundos = 100000
) {
    global $wpdb;

    $lotes = array_chunk($ids_autorizaciones, $tamano_lote);

    $total_actualizados = 0;

    foreach ($lotes as $indice => $lote) {

        $ids_autorizaciones_sql = implode(',', array_map('intval', $lote));

        $resultado = $wpdb->query(
            $wpdb->prepare(
                "UPDATE {$wpdb->prefix}atulado_canjes_admin
                 SET liquidado = 1, id_lote = %d
                 WHERE id IN ($ids_autorizaciones_sql)
                 AND liquidado = 0
                 AND id_lote = 0",
                $id_liquidacion
            )
        );

        if ($resultado !== false) {
            $total_actualizados += $resultado;
        }

        if ($indice < count($lotes) - 1) {
            usleep($pausa_microsegundos);
        }
    }

    return $total_actualizados;
}

/* ------------------------------------------
   OBTENER AUTORIZACIONES NO LIQUIDADAS
-------------------------------------------*/
function autorizaciones_no_liquidadas($ids_autorizaciones)
{
    global $wpdb;

    if (empty($ids_autorizaciones)) {
        return [];
    }

    $ids_autorizaciones_sql = implode(',', array_map('intval', $ids_autorizaciones));

    $autorizaciones_fallidas = $wpdb->get_results(
        "SELECT 
        id 
        FROM {$wpdb->prefix}atulado_canjes_admin
        WHERE id IN ($ids_autorizaciones_sql)
        AND (liquidado = 0 OR id_lote = 0)"
    );

    return $autorizaciones_fallidas;
}

/* ------------------------------------------
   OBTENER RESUMEN DE AUTORIZACIONES LIQUIDADAS
-------------------------------------------*/
function resumen_autorizaciones_liquidadas($id_liquidacion)
{
    global $wpdb;

    $query = $wpdb->prepare(
        "SELECT 
            prod.nombre AS producto,
            SUM(ca.cantidad_canjes) AS cantidad
        FROM {$wpdb->prefix}atulado_canjes_admin ca
        INNER JOIN {$wpdb->prefix}atulado_productos prod ON prod.id = ca.id_producto
        WHERE ca.id_lote = %d 
        AND ca.liquidado = 1
        GROUP BY prod.nombre
        ORDER BY cantidad DESC",
        $id_liquidacion
    );

    return $wpdb->get_results($query);
}

/* ------------------------------------------
   OBTENER CANTIDAD DE AUTORIZACIONES LIQUIDADAS
-------------------------------------------*/
function autorizaciones_liquidadas($id_liquidacion)
{
    global $wpdb;

    $query = $wpdb->prepare(
        "SELECT 
                SUM(cantidad_canjes)
            FROM {$wpdb->prefix}atulado_canjes_admin
            WHERE id_lote = %d 
            AND liquidado = 1
            ",
        $id_liquidacion
    );

    return (int) $wpdb->get_var($query);
}

/* ------------------------------------------
   LOG DE LIQUIDACIÓN
-------------------------------------------*/
function log_liquidacion_automatica(
    $id_usuario,
    $id_cadena,
    $id_liquidacion,
    $autorizaciones_encontradas,
    $autorizaciones_liquidadas,
    $autorizaciones_pendientes,
    $detalle,
    $fecha_inicio,
    $fecha_fin,
    $duracion_segundos,
    $estado
) {
    global $wpdb;

    $resultado = $wpdb->insert(
        "{$wpdb->prefix}logs_liquidaciones_automaticas",
        [
            'id_usuario'                 => $id_usuario,
            'id_cadena'                  => $id_cadena,
            'id_liquidacion'             => $id_liquidacion,
            'autorizaciones_encontradas' => $autorizaciones_encontradas,
            'autorizaciones_liquidadas'  => $autorizaciones_liquidadas,
            'autorizaciones_pendientes'  => $autorizaciones_pendientes,
            'detalle'                    => $detalle,
            'fecha_inicio'               => $fecha_inicio,
            'fecha_fin'                  => $fecha_fin,
            'duracion_segundos'          => $duracion_segundos,
            'fecha_creacion'             => current_time('mysql'),
            'estado'                     => $estado
        ],
        [
            '%d', // id_usuario
            '%d', // id_cadena
            '%d', // id_liquidacion
            '%d', // autorizaciones_encontradas
            '%d', // autorizaciones_liquidadas
            '%d', // autorizaciones_pendientes
            '%s', // detalle
            '%s', // fecha_inicio
            '%s', // fecha_fin
            '%f', // duracion_segundos
            '%s', // fecha_creacion
            '%d', // estado
        ]
    );

    return $resultado !== false;
}

/* ------------------------------------------
   PROCESO DE LIQUIDACIÓN
-------------------------------------------*/
function procesar_liquidacion_automatica(
    $usuario,
    $fecha_inicio,
    $fecha_fin,
    $tamano_lote,
    $pausa_microsegundos,
    $condicion_autorizaciones_excluidas
) {

    $usuario_id = $usuario->ID;
    $cadena_id = get_user_meta($usuario_id, 'id_farmacia', true);
    $farmacia_liquidacion = get_user_meta($usuario_id, 'farmacia_liquidacion', true);

    $es_independiente = empty($farmacia_liquidacion) ? false : ((int)$farmacia_liquidacion === 1);

    $autorizaciones = obtener_autorizaciones_pendientes_liquidar(
        $usuario_id,
        $cadena_id,
        $fecha_inicio,
        $fecha_fin,
        $condicion_autorizaciones_excluidas,
        $es_independiente
    );

    if (empty($autorizaciones)) {
        return [
            'usuario_id' => $usuario_id,
            'cadena_id'  => $cadena_id,
            'id_liquidacion' => 0,
            'autorizaciones_encontradas' => 0,
            'autorizaciones_liquidadas' => 0,
            'autorizaciones_pendientes' => 0,
            'mensaje' => "No se encontraron autorizaciones pendientes de liquidación para esta cadena.",
            'estado' => 0
        ];
    }

    $autorizaciones_encontradas = count($autorizaciones);

    $id_liquidacion = crear_lote_liquidacion($usuario_id);

    if ($id_liquidacion === false) {
        return [
            'usuario_id' => $usuario_id,
            'cadena_id'  => $cadena_id,
            'id_liquidacion' => 0,
            'autorizaciones_encontradas' => $autorizaciones_encontradas,
            'autorizaciones_liquidadas' => 0,
            'autorizaciones_pendientes' => $autorizaciones_encontradas,
            'mensaje' => "No fue posible crear el lote de liquidación.",
            'estado' => 0
        ];
    }

    $ids_autorizaciones  = wp_list_pluck($autorizaciones, 'id');

    if (empty($ids_autorizaciones)) {
        return [
            'usuario_id' => $usuario_id,
            'cadena_id'  => $cadena_id,
            'id_liquidacion' => $id_liquidacion,
            'autorizaciones_encontradas' => $autorizaciones_encontradas,
            'autorizaciones_liquidadas' => 0,
            'autorizaciones_pendientes' => $autorizaciones_encontradas,
            'mensaje' => "No se encontraron autorizaciones válidas para continuar con el proceso.",
            'estado' => 0
        ];
    }

    $resultado_actualizacion = liquidar_autorizaciones_pendientes(
        $ids_autorizaciones,
        $id_liquidacion,
        $tamano_lote,
        $pausa_microsegundos
    );

    if ($resultado_actualizacion === 0) {
        return [
            'usuario_id' => $usuario_id,
            'cadena_id'  => $cadena_id,
            'id_liquidacion' => $id_liquidacion,
            'autorizaciones_encontradas' => $autorizaciones_encontradas,
            'autorizaciones_liquidadas' => 0,
            'autorizaciones_pendientes' => $autorizaciones_encontradas,
            'mensaje' => "No fue posible liquidar las autorizaciones pendientes.",
            'estado' => 0
        ];
    }

    $autorizaciones_fallidas = autorizaciones_no_liquidadas($ids_autorizaciones);
    $total_fallidos = count($autorizaciones_fallidas);

    $resumen_autorizaciones = resumen_autorizaciones_liquidadas($id_liquidacion);

    if (empty($resumen_autorizaciones)) {
        return [
            'usuario_id' => $usuario_id,
            'cadena_id'  => $cadena_id,
            'id_liquidacion' => $id_liquidacion,
            'autorizaciones_encontradas' => $autorizaciones_encontradas,
            'autorizaciones_liquidadas' => $resultado_actualizacion,
            'autorizaciones_pendientes' => $total_fallidos,
            'mensaje' => "No se encontraron autorizaciones liquidadas para generar el resumen.",
            'estado' => 0
        ];
    }

    $total_general = autorizaciones_liquidadas($id_liquidacion);

    if (empty($total_general)) {
        return [
            'usuario_id' => $usuario_id,
            'cadena_id'  => $cadena_id,
            'id_liquidacion' => $id_liquidacion,
            'autorizaciones_encontradas' => $autorizaciones_encontradas,
            'autorizaciones_liquidadas' => $resultado_actualizacion,
            'autorizaciones_pendientes' => $total_fallidos,
            'mensaje' => "No se pudo obtener la suma de las autorizaciones liquidadas.",
            'estado' => 0
        ];
    }

    $correo_enviado = enviar_correo_resumen_liquidacion(
        $id_liquidacion,
        $total_general,
        $resumen_autorizaciones,
        $usuario
    );

    if (!$correo_enviado) {
        return [
            'usuario_id' => $usuario_id,
            'cadena_id'  => $cadena_id,
            'id_liquidacion' => $id_liquidacion,
            'autorizaciones_encontradas' => $autorizaciones_encontradas,
            'autorizaciones_liquidadas' => $resultado_actualizacion,
            'autorizaciones_pendientes' => $total_fallidos,
            'mensaje' => "La liquidación se completó, pero no fue posible enviar el correo de resumen.",
            'estado' => 0
        ];
    }

    return [
        'usuario_id' => $usuario_id,
        'cadena_id'  => $cadena_id,
        'id_liquidacion' => $id_liquidacion,
        'autorizaciones_encontradas' => $autorizaciones_encontradas,
        'autorizaciones_liquidadas' => $resultado_actualizacion,
        'autorizaciones_pendientes' => $total_fallidos,
        'mensaje' => "La liquidación se completó correctamente y el resumen fue enviado por correo electrónico.",
        'estado' => 1
    ];
}

function verificar_dia_permitido_liquidacion($dia_actual, $min_dia, $max_dia)
{
    return (int)$dia_actual >= (int)$min_dia && (int)$dia_actual <= (int)$max_dia;
}

function obtener_farmacias_independientes()
{

    $args = [
        'role' => 'dependiente',
        'fields' => ['ID', 'display_name'],
        'meta_query' => [
            'relation' => 'AND',
            [
                'key'     => 'id_farmacia',
                'compare' => 'EXISTS'
            ],
            [
                'key'     => 'id_pais',
                'compare' => 'IN',
                'value'   => [3, 4, 5]
            ],
            [
                'key'     => 'farmacia_liquidacion',
                'compare' => '=',
                'value'   => '1',
            ],
        ]
    ];

    $query = new WP_User_Query($args);

    return $query->get_results();
}


/* ------------------------------------------
   TERMINA FUNCIONES DE LIQUIDACIONES AUTOMATICAS
-------------------------------------------*/


function verificar_canje_en_cadena($id_paciente, $id_producto, $id_cadena)
{

    $id_paciente = (int)$id_paciente;

    $id_producto = (int)$id_producto;

    // Antes de utilizar esta función, verifica que el id_paciente, id_producto y id_cadena sean válidos

    global $wpdb;

    $where_clauses = [];

    $params = [];

    // Validación de paciente

    $where_clauses[] = 'f.id_paciente = %d';

    $params[] = $id_paciente;

    // Validación de producto

    $where_clauses[] = 'f.id_producto = %d';

    $params[] = $id_producto;

    // Validación para factura no utilizadas o anuladas

    $where_clauses[] = 'f.activo = 0';

    // Prepararamos la query y obtenemos los valores

    $clauses = join(' AND ', $where_clauses);

    $query_cadena = $wpdb->prepare(
        "SELECT 
			um.meta_value
		FROM
			{$wpdb->prefix}atulado_canje f
		INNER JOIN
			{$wpdb->prefix}usermeta um ON f.id_dependiente = um.user_id AND um.meta_key = 'id_farmacia'
		WHERE
			{$clauses}
		ORDER BY
			f.fecha DESC, f.id DESC
		LIMIT 1",
        ...$params
    );

    // Verificamos que exista el valor de id_farmacia

    $cadena_ultima_factura = $wpdb->get_var($query_cadena);

    if (empty($cadena_ultima_factura)) {

        return ['error' => false];
    }

    // Verificamos que sea la misma cadena

    $misma_cadena = (int)$id_cadena === (int)$cadena_ultima_factura;

    if ($misma_cadena === false) {

        return [
            'error' => true,
            'mensaje' => 'No es posible realizar el canje. La compra más reciente del paciente fue realizada en otra cadena de farmacias.',
        ];
    }

    return ['error' => false];
}


function verificar_producto_activo($id_producto, $id_pais, $id_cadena)
{

    $id_producto = (int)$id_producto;
    $id_pais     = (int)$id_pais;
    $id_cadena   = (int)$id_cadena;

    $producto = prodcutoInfo($id_producto);

    if (empty($producto)) {

        return [
            'error' => true,
            'mensaje' => 'No se encontró el medicamento a registrar. Por favor, intenta de nuevo.'
        ];
    }

    if (empty((int)$producto->condicion) || empty((int)$producto->maximo_canjes)) {

        return [
            'error' => true,
            'mensaje' => 'Error en la promoción del medicamento, contacta a soporte.'
        ];
    }

    $activo_pais = false;

    switch ($id_pais) {

        case 0:
            $activo_pais = (int)$producto->guatemala === 1;
            break;

        case 1:
            $activo_pais = (int)$producto->guatemala === 1;
            break;

        case 2:
            $activo_pais = (int)$producto->honduras === 2;
            break;

        case 3:
            $activo_pais = (int)$producto->panama === 3;
            break;

        case 4:
            $activo_pais = (int)$producto->nicaragua === 4;
            break;

        case 5:
            $activo_pais = (int)$producto->costarica === 5;
            break;

        default:
            $activo_pais = false;
            break;
    }

    if ($activo_pais === false) {

        return [
            'error' => true,
            'mensaje' => 'Este medicamento no está activo en el país.'
        ];
    }

    $activo_cadena = false;

    switch ($id_cadena) {

        //*  GRUPO REY
        case 344:

            $productos_inactivos = [37, 38, 39, 40, 43, 44, 33, 34];
            $activo_cadena = ! in_array($id_producto, $productos_inactivos);
            break;

        //*  SUPER99
        case 302:

            $productos_inactivos = [37, 38, 39, 40, 43, 44, 33, 34];
            $activo_cadena = ! in_array($id_producto, $productos_inactivos);
            break;

        //*  JUMBO FARMACIA S,A
        case 328:

            $productos_inactivos = [43, 44, 33, 34, 39, 40];
            $activo_cadena = ! in_array($id_producto, $productos_inactivos);
            break;

        //*  FCIA LA PAZ MALL
        case 329:

            $productos_inactivos = [43, 44, 33, 34, 39, 40];
            $activo_cadena = ! in_array($id_producto, $productos_inactivos);
            break;

        //*  CITY MALL FRONTERA
        case 314:

            $productos_inactivos = [43, 44, 33, 34, 55, 56];
            $activo_cadena = ! in_array($id_producto, $productos_inactivos);
            break;

        //*  FARMACIA DON BOSCO
        case 312:

            $productos_inactivos = [43, 44, 33, 34, 55, 56];
            $activo_cadena = ! in_array($id_producto, $productos_inactivos);
            break;

        //*  FCIA SAN MIGUEL ARCANGEL
        case 311:

            $productos_inactivos = [43, 44, 33, 34, 55, 56];
            $activo_cadena = ! in_array($id_producto, $productos_inactivos);
            break;

        //*  FCIA. MAE LEWIS
        case 327:

            $productos_inactivos = [43, 44, 33, 34, 55, 56];
            $activo_cadena = ! in_array($id_producto, $productos_inactivos);
            break;

        //*  CITY MALL DAVID
        case 317:

            $productos_inactivos = [43, 44, 33, 34, 55, 56];
            $activo_cadena = ! in_array($id_producto, $productos_inactivos);
            break;

        //*  Resto de cadenas
        default:

            $productos_inactivos = [53, 54, 55, 56];
            $activo_cadena = ! in_array($id_producto, $productos_inactivos);
            break;
    }

    if ($activo_cadena === false) {

        return [
            'error' => true,
            'mensaje' => 'Este medicamento no tiene una promoción activa.'
        ];
    }

    return [
        'error' => false,
        'producto' => $producto
    ];
}
