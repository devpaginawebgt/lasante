<?php

if (php_sapi_name() !== 'cli') {
    http_response_code(403);
    die('Acceso prohibido');
}

require_once(__DIR__ . '/../../../wp-load.php');

global $wpdb;

/* ------------------------------------------
   CONFIGURACIÓN DE FECHAS Y PARÁMETROS
-------------------------------------------*/
$fecha_actual = time();
$dia_actual = (int) wp_date('j', $fecha_actual);

$fecha_inicio = wp_date('Y-m-01', strtotime('first day of last month', $fecha_actual));
$fecha_fin    = wp_date('Y-m-t', strtotime('last day of last month', $fecha_actual));


if (empty($fecha_inicio) || empty($fecha_fin)) {
    exit;
}


if (!verificar_dia_permitido_liquidacion($dia_actual, 1, 5)) {
    exit;
}

$tamano_lote = 200;
$pausa_microsegundos = 200000;
$condicion_autorizaciones_excluidas = '';

/* ------------------------------------------
   OBTENER CADENAS CONFIGURADAS
-------------------------------------------*/
$usuarios = obtener_cadenas_liquidacion_automatica('mensual');

if (empty($usuarios)) {
    exit;
}


/* ------------------------------------------
   PROCESO PRINCIPAL DE LIQUIDACIÓN
-------------------------------------------*/
foreach ($usuarios as $usuario) {

    $dia_configurado = (int) get_user_meta($usuario->ID, 'dia_liquidacion_mensual', true) ?: 3;

    if (!verificar_dia_permitido_liquidacion($dia_configurado, 1, 5)) {
        continue;
    }

    if ($dia_configurado !== $dia_actual) {
        continue;
    }

    $tiempo_inicio_proceso = microtime(true);

    $resultado = procesar_liquidacion_automatica(
        $usuario,
        $fecha_inicio,
        $fecha_fin,
        $tamano_lote,
        $pausa_microsegundos,
        $condicion_autorizaciones_excluidas
    );

    $duracion_proceso = microtime(true) - $tiempo_inicio_proceso;

    log_liquidacion_automatica(
        $resultado['usuario_id'],
        $resultado['cadena_id'],
        $resultado['id_liquidacion'],
        $resultado['autorizaciones_encontradas'],
        $resultado['autorizaciones_liquidadas'],
        $resultado['autorizaciones_pendientes'],
        $resultado['mensaje'],
        $fecha_inicio,
        $fecha_fin,
        $duracion_proceso,
        $resultado['estado']
    );
}
