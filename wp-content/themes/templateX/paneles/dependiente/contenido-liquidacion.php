<?php
$usuario = new WP_User(get_current_user_id());
$correo_usuario = $usuario->user_email ?? 'N/A';

$liquidacion_automatica = (int) get_user_meta(get_current_user_id(), 'liquidacion_automatica', true);
$liquidacion_intervalo = get_user_meta(get_current_user_id(), 'liquidacion_intervalo', true) ?? '';
$liquidacion_correos =  get_user_meta(get_current_user_id(), 'liquidacion_correos', true);
$dia_liquidacion_mensual = (int) get_user_meta(get_current_user_id(), 'dia_liquidacion_mensual', true);
$dia_liquidacion_primera_quincena = (int) get_user_meta(get_current_user_id(), 'dia_liquidacion_primera_quincena', true);
$dia_liquidacion_segunda_quincena = (int) get_user_meta(get_current_user_id(), 'dia_liquidacion_segunda_quincena', true);

$correos_adicionales = !empty($liquidacion_correos) && is_array($liquidacion_correos)
    ? implode(', ', (array) $liquidacion_correos)
    : 'Ningún correo adicional configurado';

?>

<link href="https://cdn.datatables.net/v/bs4/dt-2.3.5/r-3.0.7/sl-3.1.3/datatables.min.css" rel="stylesheet" integrity="sha384-2puQXsaAL2q8/cXxKlxj3xURbK0HK5rtDJZbqclVmuBJvnJ/TFKjJ0EXbo7NWtq7" crossorigin="anonymous">

<div class="p-0 p-md-3">

    <?php wp_nonce_field('liquidaciones_autorizaciones_nonce', '_wpnonce'); ?>

    <!-- Filtros y Configuración -->
    <div class="card shadow-sm">
        <div class="card-header bg-dark text-white py-2">
            <h2 class="mb-0 font-weight-bold text-center">
                Sistema de Liquidación
            </h2>
        </div>

        <div class="card-body">

            <!-- Encabezado de Filtros -->
            <div class="d-flex align-items-center mb-4">
                <div class="bg-primary rounded-circle p-3 mr-3 d-flex align-items-center justify-content-center">
                    <i class="fas fa-filter text-white"></i>
                </div>
                <h3 class="mb-0 font-weight-bold">Filtros de Búsqueda</h3>
            </div>

            <!-- Formulario de filtros -->
            <form id="form-filtros-liquidacion">

                <div class="row">
                    <!-- Filtro de Fecha Inicio -->
                    <div class="col-12 col-md-4 mb-3">
                        <label for="fecha-inicio" class="font-weight-bold"> <i class="far fa-calendar-alt mr-1"></i> Fecha Inicio</label>
                        <input
                            type="text"
                            id="fecha-inicio"
                            name="fecha-inicio"
                            class="form-control">
                    </div>

                    <!-- Filtro de Fecha Fin -->
                    <div class="col-12 col-md-4 mb-3">
                        <label for="fecha-fin" class="font-weight-bold"> <i class="far fa-calendar-alt mr-1"></i> Fecha Fin</label>
                        <input
                            type="text"
                            id="fecha-fin"
                            name="fecha-fin"
                            class="form-control">
                    </div>

                    <!-- Filtro de Estado -->
                    <div class="col-12 col-md-4 mb-3">
                        <label for="estado" class="font-weight-bold"> <i class="fas fa-info-circle mr-1"></i> Estado</label>
                        <select
                            id="estado"
                            name="estado"
                            class="form-control custom-select custom-select-lg">
                            <option value="">Todos</option>
                            <option value="1">Liquidado</option>
                            <option value="0">Pendiente</option>
                        </select>
                    </div>
                </div>

                <!-- Botón de Filtro -->
                <div class="mt-4 d-block d-sm-inline-block">
                    <button type="submit" id="buscar-autorizaciones" class="btn btn-primary px-3 py-2 w-100">
                        <i class="fas fa-search"></i> Buscar Autorizaciones
                    </button>
                </div>
            </form>

            <hr class="my-5">

            <!-- Encabezado de Configuración -->
            <div class="d-flex flex-column flex-md-row align-items-md-center justify-content-md-between mb-4">
                <div class="d-flex align-items-center mb-3 mb-md-0">
                    <div class="bg-success rounded-circle p-3 mr-3 d-flex align-items-center justify-content-center">
                        <i class="fas fa-cog text-white"></i>
                    </div>
                    <h3 class="mb-0 font-weight-bold text-success">Configuración Actual</h3>
                </div>
                <button class="btn btn-success" id="btn-ver-configuracion">
                    <i class="fas fa-sliders-h mr-2"></i> Modificar Configuración
                </button>
            </div>

            <!-- Grid de Configuración -->
            <div class="row mt-5">
                <!-- Liquidación automática -->
                <div class="col-12 col-md-4 mb-4">
                    <div class="border rounded p-4 h-100 bg-white d-flex flex-column flex-lg-row align-items-center justify-content-between">
                        <div class="d-flex align-items-center">
                            <i class="fas fa-calculator mr-3"></i>
                            <h4 class="mb-0 font-weight-bold">Liquidación Automática</h4>
                        </div>

                        <span
                            id="badge-liquidacion-automatica"
                            class="badge badge-<?php echo $liquidacion_automatica === 1 ? 'success' : 'secondary' ?> badge-pill px-3 py-2">
                            <?php
                            echo $liquidacion_automatica === 1
                                ? 'Habilitada'
                                : 'No configurada'
                            ?>
                        </span>
                    </div>
                </div>

                <!-- Periodo de liquidación -->
                <div class="col-12 col-md-4 mb-4">
                    <div class="border rounded p-4 h-100 bg-white d-flex flex-column flex-lg-row align-items-center justify-content-between">
                        <div class="d-flex align-items-center">
                            <i class="fas fa-calendar-check text-info mr-3"></i>
                            <h4 class="mb-0 font-weight-bold">Período de Liquidación</h4>
                        </div>

                        <span id="badge-periodo-liquidacion" class="badge badge-info badge-pill px-3 py-2 text-capitalize">
                            <?php echo empty($liquidacion_intervalo) ? 'No configurado' : $liquidacion_intervalo ?>
                        </span>
                    </div>
                </div>

                <!-- Ejecución programada de la liquidación -->
                <div class="col-12 col-md-4 mb-4">
                    <div class="border rounded shadow-sm p-4 h-100 bg-white d-flex flex-column justify-content-between">

                        <div class="d-flex align-items-center mb-3">
                            <i class="fas fa-clock text-primary mr-3"></i>
                            <h4 class="mb-0 font-weight-bold">Ejecución Programada de la Liquidación</h4>
                        </div>

                        <div class="mt-auto" id="contenedor-ejecucion-programada">
                            <?php if ($liquidacion_intervalo === 'mensual'): ?>

                                <span class="badge badge-info badge-pill px-3 py-2 w-100 text-center text-wrap" id="badge-dia-liquidacion-mensual">
                                    <?php
                                    echo !empty($dia_liquidacion_mensual)
                                        ? "Cada mes el día $dia_liquidacion_mensual por la madrugada"
                                        : "Sin configurar";
                                    ?>
                                </span>

                            <?php elseif ($liquidacion_intervalo === 'quincenal'): ?>

                                <div class="d-flex flex-column align-items-start" id="contenedor-ejecucion-quincenal">
                                    <span class="badge badge-info badge-pill px-3 py-2 mb-2 w-100 text-wrap" id="badge-liquidacion-primera-quincena">
                                        1ª quincena:
                                        <?php echo !empty($dia_liquidacion_primera_quincena)
                                            ? "Cada día $dia_liquidacion_primera_quincena por la madrugada"
                                            : "Sin configurar"; ?>
                                    </span>

                                    <span class="badge badge-info badge-pill px-3 py-2 w-100 text-wrap" id="badge-liquidacion-segunda-quincena">
                                        2ª quincena:
                                        <?php echo !empty($dia_liquidacion_segunda_quincena)
                                            ? "Cada día $dia_liquidacion_segunda_quincena por la madrugada"
                                            : "Sin configurar"; ?>
                                    </span>
                                </div>

                            <?php else: ?>

                                <span id="badge-liquidacion-no-configurada" class="badge badge-secondary badge-pill px-3 py-2 w-100 text-center text-wrap">
                                    Configura la liquidación automática y el período.
                                </span>

                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>

    <!-- Titulo de la liquidación -->
    <h1 id="titulo-liquidacion" class="text-center my-5 font-weight-bold">
        Autorizaciones Registradas del <?php echo wp_date('01/m/Y'); ?> al <?php echo wp_date('d/m/Y'); ?>
    </h1>

    <!-- Alerta de información -->
    <div class="alert alert-info" role="alert">
        <p class="mb-2">
            <i class="fas fa-info-circle"></i>
            Puedes <span class="font-weight-bold">excluir cualquier autorización</span> de la liquidación haciendo clic en el botón
            <span class="font-weight-bold">“Excluir”</span> de la fila correspondiente.
        </p>

        <hr class="my-4">

        <p class="mb-0">
            Un resumen de las autorizaciones liquidadas será enviado a
            <span class="font-weight-bold"><?php echo $correo_usuario; ?></span> y al
            <span class="font-weight-bold">Laboratorio La Santé</span>.
        </p>

        <p class="mb-0"> También se enviará copia a:
            <span class="font-weight-bold" id="texto-correos-adicionales">
                <?php echo $correos_adicionales; ?>
            </span>
        </p>
    </div>

    <div class="alert alert-info" role="alert">
        <p class="my-2">
            <i class="fas fa-info-circle"></i>
            Revisa que el correo administrativo de tu usuario <span class="font-weight-bold">(<?php echo $correo_usuario; ?>)</span> sea correcto para que recibas el resumen de canjes. 
        </p>
        <p>
            <span>Si necesitas actualizar tu correo eletrónico contacta a Soporte Técnico de plataforma al &nbsp;</span>
            <a
                href="https://wa.me/50246552987"
                target="_blank"
                class="font-weight-bold text-primary"
                style="text-decoration: none;"
            >
                Whatsapp +502 4655-2987
            </a>

        </p>
    </div>

    

    <!-- Botón de liquidación -->
    <div class="my-5 d-block d-sm-inline-block ">
        <button id="btn-liquidacion" class="btn btn-success w-100">
            <i class="fas fa-cash-register mr-2"></i> Liquidar autorizaciones
        </button>
    </div>

    <!-- Tabla de autorizaciones -->
    <table id="tabla-liquidacion-autorizaciones" class="table table-striped table-bordered mt-5 pt-5" style="width: 100%">
        <!-- Título de la tabla -->
        <thead>
            <tr class="text-center">
                <th>Autorización</th>
                <th>Paciente</th>
                <th>Farmacia</th>
                <th>Cantidad</th>
                <th>Producto</th>
                <th>No. Factura</th>
                <th>Fecha Canje</th>
                <th>Estado</th>
                <th>Acción</th>
            </tr>
        </thead>
        <tbody>
            <!-- Contenido dinámico insertado aquí -->
        </tbody>
    </table>
</div>

<!-- Modal de resumen de liquidación -->
<div class="modal fade" id="modal-resumen-liquidacion" tabindex="-1" role="dialog" aria-labelledby="modal-resumen-liquidacion" aria-hidden="true">
    <div class="modal-dialog modal-xl modal-dialog-scrollable" role="document">
        <div class="modal-content">
            <div class="modal-header bg-dark text-white">
                <h5 class="modal-title" id="modalResumenLabel">Resumen de Liquidación</h5>
                <button type="button" class="btn btn-danger" data-dismiss="modal" aria-label="Cerrar">
                    Cerrar
                </button>
            </div>
            <div class="modal-body" id="resumen-liquidacion-body">
                <!-- Contenido dinámico insertado aquí -->
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Cerrar</button>
            </div>
        </div>
    </div>
</div>

<!-- Modal Configuración -->
<div class="modal fade" id="modal-configuracion-liquidacion" tabindex="-1" role="dialog" data-focus="false" aria-labelledby="modal-configuracion-liquidacion" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">

            <div class="modal-header bg-dark text-white">
                <h5 class="modal-title">
                    <i class="fas fa-cog mr-2"></i> Configuración de Liquidación
                </h5>
                <button type="button" class="btn btn-danger" data-dismiss="modal" aria-label="Cerrar">
                    Cerrar
                </button>
            </div>

            <div class="modal-body">
                <form id="form-configuracion-liquidacion">

                    <div class="form-group">
                        <label class="font-weight-bold">¿Liquidación automática? <span class="text-danger">*</span></label>
                        <select
                            id="liquidacion-automatica"
                            name="liquidacion-automatica"
                            class="form-control custom-select custom-select-lg"
                        >
                            <option value="">Seleccione una opción</option>
                            <option value="1">Sí</option>
                            <option value="0">No</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label class="font-weight-bold">Período de liquidación <span class="text-danger">*</span></label>
                        <select
                            id="liquidacion-periodo"
                            name="liquidacion-periodo"
                            class="form-control custom-select custom-select-lg"
                        >
                            <option value="">Seleccione una opción</option>
                            <option value="mensual">Mensual</option>
                            <option value="quincenal">Quincenal</option>
                        </select>
                    </div>

                    <!-- Selección de día para liquidación mensual -->
                    <div id="contenedor-dia-liquidacion-mensual" class="form-group d-none">
                        <label class="font-weight-bold">Día del mes para ejecutar la liquidación automática <span class="text-danger">*</span></label>
                        <select
                            id="dia-liquidacion-mensual"
                            name="dia-liquidacion-mensual"
                            class="form-control custom-select custom-select-lg"
                        >
                            <option value="">Seleccione un día</option>
                            <option value="1">Día 1</option>
                            <option value="2">Día 2</option>
                            <option value="3">Día 3</option>
                            <option value="4">Día 4</option>
                            <option value="5">Día 5</option>
                        </select>
                        <small class="form-text text-muted mt-2">
                            <i class="fas fa-info-circle text-dark"></i>
                            <span class="font-weight-bold text-dark">Ejemplo:</span> Si seleccionas "Día 1", cada 1° de mes se liquidará automáticamente el mes anterior completo.
                        </small>
                    </div>

                    <!-- Selección de días para liquidación quincenal -->
                    <div id="contenedor-dia-liquidacion-quincenal" class="d-none">
                        <div class="form-group">
                            <label class="font-weight-bold">Día de ejecución para la primera quincena (días 1-15) <span class="text-danger">*</span></label>
                            <select
                                id="dia-liquidacion-primera-quincena"
                                name="dia-liquidacion-primera-quincena"
                                class="form-control custom-select custom-select-lg"
                            >
                                <option value="">Seleccione un día</option>
                                <option value="16">Día 16</option>
                                <option value="17">Día 17</option>
                                <option value="18">Día 18</option>
                            </select>
                            <small class="form-text text-muted mt-2">
                                <i class="fas fa-info-circle text-dark"></i>
                                <span class="font-weight-bold text-dark">Ejemplo:</span> Si seleccionas "Día 16", cada día 16 se liquidará del 1 al 15 del mes actual.
                            </small>
                        </div>

                        <div class="form-group">
                            <label class="font-weight-bold">Día de ejecución para la segunda quincena (días 16-fin de mes) <span class="text-danger">*</span></label>
                            <select
                                id="dia-liquidacion-segunda-quincena"
                                name="dia-liquidacion-segunda-quincena"
                                class="form-control custom-select custom-select-lg"
                            >
                                <option value="">Seleccione un día</option>
                                <option value="1">Día 1</option>
                                <option value="2">Día 2</option>
                                <option value="3">Día 3</option>
                            </select>
                            <small class="form-text text-muted mt-2">
                                <i class="fas fa-info-circle text-dark"></i>
                                <span class="font-weight-bold text-dark">Ejemplo:</span> Si seleccionas "Día 1", cada 1° de mes se liquidará la segunda quincena del mes anterior.
                            </small>
                        </div>
                    </div>

                    <h3 class="font-weight-bold text-center mt-5 mb-3">
                        Configuración de correos adicionales
                    </h3>

                    <div class="form-group d-flex justify-content-between align-items-center">
                        <label class="font-weight-bold mb-0">Correos adicionales (CC)</label>
                        <button type="button" id="btn-agregar-correo" class="btn btn-info btn-sm">
                            <i class="fas fa-plus"></i> Añadir
                        </button>
                    </div>

                    <ul id="lista-correos" class="list-group list-group-flush mb-3">
                        <!-- Se cargarán los correos de la configuración del usuario. -->
                    </ul>

                    <div class="text-right mt-5">
                        <button type="submit" class="btn btn-primary" id="btn-guardar-configuracion-liquidacion">
                            <i class="fas fa-save mr-1"></i> Guardar Configuración
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- sweetalert2 -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@10"></script>

<!-- DataTables -->
<script src="https://cdn.datatables.net/v/bs4/dt-2.3.5/r-3.0.7/sl-3.1.3/datatables.min.js" integrity="sha384-RT+WOekc0k+vKPjAx+FhpqBNl6D2LzOjrqnN4euiHTS6JwAsY9SzK3ONgw4gnM6D" crossorigin="anonymous"></script> 