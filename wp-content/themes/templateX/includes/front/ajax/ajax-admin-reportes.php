<?php

// Función helper para manejar valores nulos o vacíos
function get_safe_value($value, $default = '') {
    if ($value === null || $value === false || $value === '') {
        return $default;
    }
    return $value;
}

// Función helper para obtener el nombre de la farmacia
function get_farmacia_name($id_farmacia) {
    switch($id_farmacia) {
        case 1:
            return 'Cruz Verde';
        case 2:
            return 'Batres';
        case 3:
            return 'Galeno';
        case 4:
            return 'Lafage';
        case 6:
            return 'FAYCO';
        case 7:
            return 'FarmaciaTodo';
        case 8:
            return 'FarmaciaTodo';
        case 9:
            return 'La moderna';
        case 201:
            return 'Kielsa Honduras';
        case 202:
            return 'Ahorro y Regis Honduras';
        case 203:
            return 'Farmacia Siman';
        case 407:
            return 'Farmacia Saba';
        case 405:
            return 'PRAGA';
        case 402:
            return 'Farmadescuento';
        case 473:
            return 'Walmart';
        case 408:
            return 'Farma Value';
        case 414:
            return 'KIELSA';
        case 411:
            return 'Farmacity';
        case 427:
            return 'Farmacia San Sebastian';
        case 403:
            return 'Farmacia Meridional';
        case 404:
            return 'Farmacia Estrella Roja';
        case 412:
            return 'Farmacia Maria Inmaculada';
        case 413:
            return 'FARMACIAS FARMA ECO';
        case 416:
            return 'Farmacia Huembes';
        case 417:
            return 'Farmacia BGA';
        case 418:
            return 'Farmacia Santa Isabel Boaco';
        case 419:
            return 'FARMACIA OZIRIS';
        case 420:
            return 'Farmacia Lunsa';
        case 426:
            return 'Farmacia San Sebastian';
        case 428:
            return 'FARMACIA MERIDIONAL';
        case 430:
            return 'FARMACIA LA ECONOMICA';
        case 431:
            return 'MI FARMACIA';
        case 433:
            return 'Farmacia Viera';
        case 436:
            return 'FARMACIA CENTROAMERCIANA';
        case 415:
            return 'FARMACIA LA GUADALUPANA';
        case 421:
            return 'FARMACIA VIEJANA';
        case 422:
            return 'Farmacias Oziris 2';
        case 432:
            return 'FARMACIA SANTA MARIA';
        case 410:
            return 'MEDCO';
        case 450:
            return 'Samaria';
        case 437:
            return 'FarmaCentroamericana';
        default:
            return $id_farmacia;
    }
}

function a_admin_reportes(){
    global $wpdb;
    
    // Verificar nonce para seguridad
    if (!wp_verify_nonce($_POST['nonce'], 'mi_nonce_accion')) {
        wp_die('Error de seguridad');
    }

    $procedimiento = isset($_POST['procedimiento']) ? $_POST['procedimiento'] : '';

//**************************************** Reportes Facturas  **********************************/

    if($procedimiento == 'reporte_facturas_serverside'){
        $anoActual = date("Y");
        $mesActual = date("m");
        $id_pais = isset($_POST['id_pais']) ? absint($_POST['id_pais']) : 1;
        $start = isset($_POST['start']) ? absint($_POST['start']) : 0;
        $length = isset($_POST['length']) ? absint($_POST['length']) : 10;
        $search = isset($_POST['search']['value']) ? sanitize_text_field($_POST['search']['value']) : '';
        
        // Definir tablas
        $tablasCanje=$wpdb->prefix.'atulado_canje';
        $tablasUsuarios=$wpdb->prefix.'users';
        $tablasProductos=$wpdb->prefix.'atulado_productos';
        $tablasPaciente=$wpdb->prefix.'atulado_pacientes';
        $tablasMeta=$wpdb->prefix.'usermeta';
        
        // Query base - siempre muestra el año actual
        $sql_base = "FROM {$tablasCanje} AS c
            LEFT JOIN {$tablasUsuarios} AS u ON c.id_dependiente = u.ID
            LEFT JOIN {$tablasMeta} AS um ON u.ID = um.user_id AND um.meta_key = 'id_pais' AND um.meta_value = $id_pais
            INNER JOIN {$tablasProductos} AS pr ON c.id_producto = pr.id
            INNER JOIN {$tablasPaciente} AS p ON c.id_paciente = p.id
            WHERE YEAR(c.fecha) = $anoActual
            AND u.id != 2";

            // Se especifica el mes actual
            if ($mesActual > 0) {
                $sql_base .= " AND MONTH(c.fecha) = $mesActual";
            }
        
        // Agregar búsqueda si existe
        if (!empty($search)) {
            $sql_base .= " AND (
                p.nombre LIKE '%$search%' OR 
                p.apellido LIKE '%$search%' OR 
                p.numero_documento LIKE '%$search%' OR 
                u.display_name LIKE '%$search%' OR 
                p.nombre LIKE '%$search%' OR 
                c.no_factura LIKE '%$search%'
            )";
        }
        
        // Query para contar total de registros
        $sql_count = "SELECT COUNT(*) as total " . $sql_base;
        $total_records = $wpdb->get_var($sql_count);
        
        // Query para obtener datos paginados
        $sql_data = "SELECT 
            c.id,
            p.nombre AS paciente_nombre,
            p.apellido AS paciente_apellido,
            p.numero_documento,
            u.display_name AS farmacia,
            c.no_factura,
            c.serie_factura,
            c.fecha,
            c.cantidad,
            pr.nombre AS nombre_producto,
            c.activo,
            c.id_paciente
            " . $sql_base . " ORDER BY c.id DESC LIMIT $start, $length";
        
        $productos = $wpdb->get_results($sql_data);
        
        $data = array();
        foreach ($productos as $producto) {
            // Formatear fechas
            $fecha_factura = new DateTime($producto->fecha);
            
            $data[] = array(
                'id' => $producto->id,
                'paciente' => $producto->paciente_nombre . ' ' . $producto->paciente_apellido . ' (' . $producto->id_paciente . ')',
                'cedula' => get_safe_value($producto->numero_documento),
                'farmacia' => get_safe_value($producto->farmacia),
                'no_factura' => $producto->serie_factura . $producto->no_factura,
                'fecha_factura' => $fecha_factura->format("d-m-Y"),
                'cantidad' => $producto->cantidad,
                'producto' => get_safe_value($producto->nombre_producto),
                'status' => $producto->activo
            );
        }
        
        wp_send_json(array(
            'draw' => isset($_POST['draw']) ? absint($_POST['draw']) : 1,
            'recordsTotal' => $total_records,
            'recordsFiltered' => $total_records,
            'data' => $data
        ));
    }

    if($procedimiento == 'generar_excel_reporte_facturas'){
        $anoActual = date("Y");
        $mesActual = date("m");
        $id_pais = isset($_POST['id_pais']) ? absint($_POST['id_pais']) : 1;
        
        // Definir tablas
        $tablasCanje=$wpdb->prefix.'atulado_canje';
        $tablasUsuarios=$wpdb->prefix.'users';
        $tablasProductos=$wpdb->prefix.'atulado_productos';
        $tablasPaciente=$wpdb->prefix.'atulado_pacientes';
        $tablasMeta=$wpdb->prefix.'usermeta';
        
        $sql = "SELECT 
            c.id,
            p.nombre AS paciente_nombre,
            p.apellido AS paciente_apellido,
            p.numero_documento,
            u.display_name AS farmacia,
            c.no_factura,
            c.serie_factura,
            c.fecha,
            c.cantidad,
            pr.nombre AS nombre_producto,
            c.activo,
            c.id_paciente
        FROM {$tablasCanje} AS c
        LEFT JOIN {$tablasUsuarios} AS u ON c.id_dependiente = u.ID
        LEFT JOIN {$tablasMeta} AS um ON u.ID = um.user_id AND um.meta_key = 'id_pais' AND um.meta_value = $id_pais
        INNER JOIN {$tablasProductos} AS pr ON c.id_producto = pr.id
        INNER JOIN {$tablasPaciente} AS p ON c.id_paciente = p.id
        WHERE YEAR(c.fecha) = $anoActual
        AND u.id != 2
        ORDER BY c.id DESC";

        // Se especifica el mes actual
        if ($mesActual > 0) {
            $sql .= " AND MONTH(c.fecha) = $mesActual";
        }

        $productos = $wpdb->get_results($sql);
        
        // Generar CSV
        $filename = 'reporte_facturas_' . $anoActual . '_' . date('Y-m-d_H-i-s') . '.csv';
        $filepath = wp_upload_dir()['basedir'] . '/' . $filename;
        
        $fp = fopen($filepath, 'w');
        
        // Headers del CSV
        fputcsv($fp, array(
            'ID', 'Paciente', 'Cédula', 'Farmacia', 'No. Factura', 'Fecha Factura',
            'Cantidad', 'Producto', 'Status'
        ));
        
        foreach ($productos as $producto) {
            $fecha_factura = new DateTime($producto->fecha);
            
            fputcsv($fp, array(
                $producto->id,
                $producto->paciente_nombre . ' ' . $producto->paciente_apellido . ' (' . $producto->id_paciente . ')',
                $producto->numero_documento,
                $producto->farmacia,
                $producto->serie_factura . $producto->no_factura,
                $fecha_factura->format("d-m-Y"),
                $producto->cantidad,
                $producto->nombre_producto,
                $producto->activo
            ));
        }
        
        fclose($fp);
        
        $file_url = wp_upload_dir()['baseurl'] . '/' . $filename;
        
        wp_send_json_success(array(
            'file_url' => $file_url,
            'filename' => $filename
        ));
    }

    //**************************************** Reportes Canjes  **********************************/

    if($procedimiento == 'reporte_canjes_serverside'){
        $anoFiltro = isset($_POST['ano_filtro']) ? absint($_POST['ano_filtro']) : date("Y");
        $mesFiltro = isset($_POST['mes_filtro']) ? absint($_POST['mes_filtro']) : date("m");
        $cadenaFiltro = isset($_POST['cadena_filtro']) ? absint($_POST['cadena_filtro']) : 0;
        $productoFiltro = isset($_POST['producto_filtro']) ? absint($_POST['producto_filtro']) : 0;
        $id_pais = isset($_POST['id_pais']) ? absint($_POST['id_pais']) : 1;
        $start = isset($_POST['start']) ? absint($_POST['start']) : 0;
        $length = isset($_POST['length']) ? absint($_POST['length']) : 10;
        $search = isset($_POST['search']['value']) ? sanitize_text_field($_POST['search']['value']) : '';
        
        // Definir tablas
        $tablaCanje=$wpdb->prefix.'atulado_canjes_admin';
        $tablaPaciente=$wpdb->prefix.'atulado_pacientes';
        $tablaProductos=$wpdb->prefix.'atulado_productos';
        $tablasUsuariosMeta=$wpdb->prefix.'usermeta';
        $tablaUsuario=$wpdb->prefix.'users';
        
        // Query base - por defecto muestra el mes actual
        $sql_base = "FROM {$tablaCanje} AS c
        INNER JOIN {$tablaPaciente} AS p ON c.id_paciente = p.id
        INNER JOIN {$tablaProductos} AS pr ON c.id_producto = pr.id
        INNER JOIN {$tablaUsuario} AS u ON c.id_farmacia = u.ID
        LEFT JOIN {$tablasUsuariosMeta} AS um ON u.ID = um.user_id AND um.meta_key = 'id_pais' AND um.meta_value = $id_pais
        LEFT JOIN {$tablasUsuariosMeta} AS um_farmacia ON u.ID = um_farmacia.user_id AND um_farmacia.meta_key = 'id_farmacia'
        WHERE YEAR(c.fecha)=$anoFiltro
        AND u.id != 2";
        
        // Si se especifica un mes, filtrar por mes, sino mostrar todo el año
        if ($mesFiltro > 0) {
            $sql_base .= " AND MONTH(c.fecha) = $mesFiltro";
        }
        
        // Filtro por cadena
        if ($cadenaFiltro > 0) {
            $sql_base .= " AND um_farmacia.meta_value = $cadenaFiltro";
        }
        
        // Filtro por producto
        if ($productoFiltro > 0) {
            $sql_base .= " AND c.id_producto = $productoFiltro";
        }
        
        // Agregar búsqueda si existe
        if (!empty($search)) {
            $sql_base .= " AND (
                p.nombre LIKE '%$search%' OR 
                p.apellido LIKE '%$search%' OR 
                p.numero_documento LIKE '%$search%' OR 
                u.display_name LIKE '%$search%' OR 
                pr.nombre LIKE '%$search%' OR 
                c.no_facturas LIKE '%$search%' OR
                c.id LIKE '%$search%'
            )";
        }
        
        // Query para contar total de registros
        $sql_count = "SELECT COUNT(*) as total " . $sql_base;
        $total_records = $wpdb->get_var($sql_count);
        
        // Query para obtener datos paginados
        $sql_data = "SELECT 
            c.id AS idVale,
            p.nombre AS nombrePaciente,
            p.apellido,
            p.numero_documento,
            p.informacion_paciente AS doctores,
            pr.nombre AS nombreProducto,
            c.no_facturas,
            c.cantidad_canjes,
            c.fecha,
            u.ID AS idDependiente,
            u.user_login,
            u.display_name,
            c.id_paciente,
            YEAR(c.fecha) AS ano_canje,
            um_farmacia.meta_value AS id_farmacia
            " . $sql_base . " ORDER BY c.id DESC LIMIT $start, $length";
        
        $canjes = $wpdb->get_results($sql_data);
        
        $data = array();
        foreach ($canjes as $canje) {
            // Procesar información del paciente
            $informacionPaciente = json_decode($canje->doctores);
            $medicos = '';
            if ($informacionPaciente && isset($informacionPaciente->medicos)) {
                $medicos = implode(' / ', $informacionPaciente->medicos);
            }

            // Obtener nombre de la farmacia
            $nombreFarmacia = get_farmacia_name($canje->id_farmacia);
            
            // Formatear fecha
            $fecha_canje = new DateTime($canje->fecha);
            
            $data[] = array(
                'Autorización' => $canje->idVale,
                'Paciente' => $canje->nombrePaciente . ' ' . $canje->apellido . ' (' . $canje->id_paciente . ')',
                'Cedula' => get_safe_value($canje->numero_documento),
                'Doctor' => $medicos,
                'Producto' => get_safe_value($canje->nombreProducto),
                'Factura' => $canje->no_facturas,
                'Cantidad Canjes' => get_safe_value($canje->cantidad_canjes),
                'Farmacia' => get_safe_value($canje->display_name),
                'Cadena' => $nombreFarmacia,
                'Año' => $canje->ano_canje,
                'Fecha' => $fecha_canje->format("d-m-Y")
            );
        }
        
        wp_send_json(array(
            'draw' => isset($_POST['draw']) ? absint($_POST['draw']) : 1,
            'recordsTotal' => $total_records,
            'recordsFiltered' => $total_records,
            'data' => $data
        ));
    }

    if($procedimiento == 'generar_excel_reporte_canjes'){
        $anoFiltro = isset($_POST['ano_filtro']) ? absint($_POST['ano_filtro']) : date("Y");
        $mesFiltro = isset($_POST['mes_filtro']) ? absint($_POST['mes_filtro']) : 0;
        $cadenaFiltro = isset($_POST['cadena_filtro']) ? absint($_POST['cadena_filtro']) : 0;
        $productoFiltro = isset($_POST['producto_filtro']) ? absint($_POST['producto_filtro']) : 0;
        $id_pais = isset($_POST['id_pais']) ? absint($_POST['id_pais']) : 1;
        
        // Definir tablas
        $tablaCanje=$wpdb->prefix.'atulado_canjes_admin';
        $tablaPaciente=$wpdb->prefix.'atulado_pacientes';
        $tablaProductos=$wpdb->prefix.'atulado_productos';
        $tablasUsuariosMeta=$wpdb->prefix.'usermeta';
        $tablaUsuario=$wpdb->prefix.'users';
        
        $sql = "SELECT 
            c.id AS idVale,
            p.nombre AS nombrePaciente,
            p.apellido,
            p.numero_documento,
            p.informacion_paciente AS doctores,
            pr.nombre AS nombreProducto,
            c.no_facturas,
            c.cantidad_canjes,
            c.fecha,
            u.ID AS idDependiente,
            u.user_login,
            u.display_name,
            c.id_paciente,
            YEAR(c.fecha) AS ano_canje,
            um_farmacia.meta_value AS id_farmacia
            FROM {$tablaCanje} AS c
            INNER JOIN {$tablaPaciente} AS p ON c.id_paciente = p.id
            INNER JOIN {$tablaProductos} AS pr ON c.id_producto = pr.id
            INNER JOIN {$tablaUsuario} AS u ON c.id_farmacia = u.ID
            LEFT JOIN {$tablasUsuariosMeta} AS um ON u.ID = um.user_id AND um.meta_key = 'id_pais' AND um.meta_value = $id_pais
            LEFT JOIN {$tablasUsuariosMeta} AS um_farmacia ON u.ID = um_farmacia.user_id AND um_farmacia.meta_key = 'id_farmacia'
            WHERE YEAR(c.fecha)=$anoFiltro
            AND u.id != 2";
        
        // Si se especifica un mes, filtrar por mes
        if ($mesFiltro > 0) {
            $sql .= " AND MONTH(c.fecha) = $mesFiltro";
        }
        
        // Filtro por cadena
        if ($cadenaFiltro > 0) {
            $sql .= " AND um_farmacia.meta_value = $cadenaFiltro";
        }
        
        // Filtro por producto
        if ($productoFiltro > 0) {
            $sql .= " AND c.id_producto = $productoFiltro";
        }
        
        $sql .= " ORDER BY c.id DESC";
        
        $canjes = $wpdb->get_results($sql);
        
        // Generar CSV
        $filtro_texto = ($mesFiltro > 0) ? '_mes_' . $mesFiltro : '_ano_completo';
        $filename = 'reporte_canjes_' . $anoFiltro . $filtro_texto . '_' . date('Y-m-d_H-i-s') . '.csv';
        $filepath = wp_upload_dir()['basedir'] . '/' . $filename;
        
        $fp = fopen($filepath, 'w');
        
        // Headers del CSV
        fputcsv($fp, array(
            'Autorización', 'Paciente', 'Cédula', 'Doctor', 'Producto', 
            'Factura', 'Cantidad Canjes', 'Farmacia', 'Cadena', 'Año', 'Fecha'
        ));
        
        foreach ($canjes as $canje) {
            $informacionPaciente = json_decode($canje->doctores);
            $medicos = '';
            if ($informacionPaciente && isset($informacionPaciente->medicos)) {
                $medicos = implode(' / ', $informacionPaciente->medicos);
            }
            
            // Obtener nombre de la farmacia
            $nombreFarmacia = get_farmacia_name($canje->id_farmacia);
            
            $fecha_canje = new DateTime($canje->fecha);
            
            fputcsv($fp, array(
                $canje->idVale,
                $canje->nombrePaciente . ' ' . $canje->apellido . ' (' . $canje->id_paciente . ')',
                $canje->numero_documento,
                $medicos,
                $canje->nombreProducto,
                $canje->no_facturas,
                $canje->cantidad_canjes,
                $canje->display_name,
                $nombreFarmacia,
                $canje->ano_canje,
                $fecha_canje->format("d-m-Y")
            ));
        }
        
        fclose($fp);
        
        $file_url = wp_upload_dir()['baseurl'] . '/' . $filename;
        
        wp_send_json_success(array(
            'file_url' => $file_url,
            'filename' => $filename
        ));
    }

    wp_send_json_error('Procedimiento no válido');
}