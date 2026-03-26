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
$dia_actual   = (int) wp_date('j', $fecha_actual);

$es_primera_quincena = verificar_dia_permitido_liquidacion($dia_actual, 16, 18);
$es_segunda_quincena = verificar_dia_permitido_liquidacion($dia_actual, 1, 3);

if (!$es_primera_quincena && !$es_segunda_quincena) {
    exit;
}

$tamano_lote = 200;
$pausa_microsegundos = 200000;
$condicion_autorizaciones_excluidas = '';

/* ------------------------------------------
   OBTENER CADENAS CONFIGURADAS
-------------------------------------------*/
$usuarios = obtener_cadenas_liquidacion_automatica('quincenal');

if (empty($usuarios)) {
    exit;
}

/* ------------------------------------------
   PROCESO PRINCIPAL DE LIQUIDACIÓN
-------------------------------------------*/
foreach ($usuarios as $usuario) {
    $debe_procesar = false;
    $tipo_quincena = '';

    $dia_configurado_primera_quincena = (int) get_user_meta($usuario->ID, 'dia_liquidacion_primera_quincena', true) ?: 16;
    $dia_configurado_segunda_quincena = (int) get_user_meta($usuario->ID, 'dia_liquidacion_segunda_quincena', true) ?: 3;

    if ($es_primera_quincena && $dia_actual === $dia_configurado_primera_quincena) {
        $debe_procesar = true;
        $tipo_quincena = 'primera';
    }

    if ($es_segunda_quincena && $dia_actual === $dia_configurado_segunda_quincena) {
        $debe_procesar = true;
        $tipo_quincena = 'segunda';
    }

    if (!$debe_procesar) {
        continue;
    }

    if ($tipo_quincena === 'primera') {
        $fecha_inicio = wp_date('Y-m-01', $fecha_actual);
        $fecha_fin = wp_date('Y-m-15', $fecha_actual);
    } else {
        $mes_anterior = strtotime('first day of last month', $fecha_actual);
        $fecha_inicio = wp_date('Y-m-16', $mes_anterior);
        $fecha_fin = wp_date('Y-m-t', $mes_anterior);
    }

    if (empty($fecha_inicio) || empty($fecha_fin)) {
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
