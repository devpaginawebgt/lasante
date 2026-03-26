<?php

/**
 * The template for displaying all single posts
 * Template Name: Panel Cupones Pacientes
 */

get_header();

global $wpdb;

// Configuración por defecto

$paisSelect    = 1;
$tipoDocumento = '';
$codigoArea    = '';
$departamentoT = '';

$paisSesion = isset($_SESSION['pais']) ? $_SESSION['pais'] : '';

$where_clauses = [];
$query_params  = [];

$filtro_pais = "id = 1";

switch ($paisSesion) {
    case 'HN':
        $paisSelect    = 2;
        $tipoDocumento = 'Cédula';
        $codigoArea    = '504';
        $departamentoT = 'Departamento';
        // $filtro_pais   = "honduras = 2";
        $filtro_pais   = "id = 1";
        break;

    case 'PA':
        $paisSelect    = 3;
        $tipoDocumento = 'CIP';
        $codigoArea    = '507';
        $departamentoT = 'Provincia';
        // $filtro_pais   = "panama = 3";
        $filtro_pais   = "id = 1";
        break;

    case 'NI':
        $paisSelect    = 4;
        $tipoDocumento = 'Cédula';
        $codigoArea    = '505';
        $departamentoT = 'Departamento';
        // $filtro_pais   = "nicaragua = 4";
        $filtro_pais   = "id = 1";
        break;

    case 'CR':
        $paisSelect    = 5;
        $tipoDocumento = 'Cédula (ID 9 dígitos)';
        $codigoArea    = '506';
        $departamentoT = 'Provincias';
        // $filtro_pais   = "costarica = 5";
        $filtro_pais   = "id = 1";
        break;

    default:
        $paisSelect    = 1;
        $tipoDocumento = 'Número de identificación personal';
        $codigoArea    = '502';
        $departamentoT = 'Departamento';
        $filtro_pais   = "id = 1";
        break;
}

$where_clauses[] = $filtro_pais;

// Obtener productos

$clauses = join(' AND ', $where_clauses);

$query_productos = $wpdb->prepare(
    "SELECT
        *
     FROM
        {$wpdb->prefix}atulado_productos
     WHERE
        $clauses
     ORDER BY
        nombre ASC",
    ...$query_params
);

$productos = $wpdb->get_results($query_productos);

// Obtener el país activo

$pais = $wpdb->get_row(
    "SELECT   *
     FROM     {$wpdb->prefix}atulado_paises
     WHERE    id = $paisSelect
     ORDER BY id ASC"
);

// Obtener el departamento activo

$departamentos = $wpdb->get_results(
    "SELECT   *
     FROM     {$wpdb->prefix}atulado_departamentos
     WHERE    id_pais = $paisSelect
     ORDER BY nombre ASC"
);


?>

<style>
    body {
        min-height: 100vh;
        display: flex;
        flex-direction: column;
    }

    main {
        font-size: 1.6rem;
    }

    @media (min-width: 576px) {
        .w-sm-auto {
            width: auto !important;
        }
    }
</style>

<main
    id="contenedor_principal"
    class="py-5"
    style="flex-grow: 1;"
>
    <section id="" class="container d-flex flex-column">
        <h1 class="text-center text-uppercase" style="font-size: 20; font-weight: 600">
            Registro de compras de Paciente
        </h1>

        <p class="text-center mt-4" style="font-size: 16px; color: gray;">
            Bienvenido, registra tus facturas y recibe cupones disponibles para canjear en farmacia.
        </p>

        <form
            class="alert alert-warning mt-4 row align-items-sm-end mx-auto w-100"
            role="alert"
            style="max-width: 64rem;"
            id="formBuscarPacienteCupon"
        >
            <div class="col-12 col-sm">
                <label for="">
                    Ingresa tu <b><?php echo $tipoDocumento; ?></b> para ingresar al sistema
                </label>
                <input
                    id="dpi_dependiente"
                    type="text"
                    minlength="4"
                    class="form-control"
                    name="dpi_dependiente"
                    placeholder="Ingresar <?php echo $tipoDocumento; ?>"
                    required
                >
            
                <p class="alertaR"></p>
            </div>

            <div class="col-12 col-sm-auto pl-sm-0">
                <button type="submit" class="btn btn-primary mb-3 w-100 w-sm-auto" style="font-size: 14px;">
                    <span class="spinner-border spinner-border-sm ocultarCargando d-none" role="status" aria-hidden="true"></span>
                    Ingresar
                </button>
            </div>
        </form>
    </section>

    <section>
        <?php
            switch ($paginaID) {

                // Inscripcion Paciente
                case 708:
                    get_template_part('paneles/cupones-pacientes/contenido', 'pacientes');
                    break;
                
                // Registro de facturas
                default:
                    get_template_part('paneles/cupones-pacientes/contenido', 'factura');
                    break;
            }
        ?>
    </section>
</main>

<?php get_footer(); ?>
