
<?php

if (php_sapi_name() !== 'cli') {
    http_response_code(403);
    die('Acceso prohibido');
}

require_once(__DIR__ . '/../../../wp-load.php');

global $wpdb;

// ------ Obtenemos las farmacias independientes ------- //

$args_independientes = [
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
            'value'   => [ 3, 4, 5 ]

        ],
		[
            'key'     => 'farmacia_liquidacion',
            'compare' => '=',
            'value'   => '1'
        ],
        [
            'key'     => 'liquidacion_automatica',
            'compare' => 'NOT EXISTS'
        ],
    ],
    'date_query' => [
        [
            'after' => date('Y-m-d 00:00:00', strtotime('-7 days'))
        ]
    ]
];

$query_independientes = new WP_User_Query($args_independientes);

$farmacias_independientes = $query_independientes->get_results();

// ----- Filtro farmacias independientes para cadena ----- //

$farmacias_independientes_excluir = obtener_farmacias_independientes();

$cadena_ids_independientes = [];

if ( !empty($farmacias_independientes_excluir) ) {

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
        'value'   => [ 3, 4, 5 ]
    ],
    [
        'key'     => 'liquidacion_automatica',
        'compare' => 'NOT EXISTS'
    ],
];

// Si existen farmacias independientes, se excluyen esos id_farmacia

if ( is_array($cadena_ids_independientes) && !empty($cadena_ids_independientes) ) {

    $meta_queries[] = [
        'key'     => 'id_farmacia',
        'compare' => 'NOT IN',
        'value'   => $cadena_ids_independientes,
    ];

}

$args = [
    'role' => 'admin_dependientes',
    'fields' => ['ID', 'display_name'],
    'meta_query' => $meta_queries,
    'date_query' => [
        [
            'after' => date('Y-m-d 00:00:00', strtotime('-7 days'))
        ]
    ]
];

$query = new WP_User_Query($args);

$cadenas =  $query->get_results();

$usuarios = array_merge($farmacias_independientes, $cadenas);

if (count($usuarios) == 0) {
    echo "No se encontraron usuarios con los criterios de búsqueda.";
    exit;
}

foreach ($usuarios as $usuario) {
    $usuario_id = $usuario->ID;
    update_user_meta($usuario_id, 'liquidacion_automatica', 1);
    update_user_meta($usuario_id, 'dia_liquidacion_mensual', 3);
    update_user_meta($usuario_id, 'liquidacion_intervalo', 'mensual');
}
