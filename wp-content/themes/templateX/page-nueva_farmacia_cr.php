<?php

/**
 * The template for displaying all single posts
 * Template Name: Nueva Farmacia CR
 */
get_header();

global $wpdb;

$pais_id = 5;

$query = $wpdb->prepare(
    "SELECT id, nombre FROM wp_atulado_departamentos WHERE id_pais = %d",
    $pais_id
);

$departamentos = $wpdb->get_results($query);

$numero1 = rand(1, 10);
$numero2 = rand(1, 10);


echo '
<div class="d-flex justify-content-center align-items-center vh-100">
    <div class="alert alert-info text-center" role="alert">
        <h1>El formulario no está disponible actualmente</h1>
    </div>
</div>
';
exit;
?>


<div class="container py-5">
    <div class="row justify-content-center py-5">
        <div class="col-12 col-md-10 col-lg-8 py-5">
            <div class="card shadow-lg border-0">
                <div class="card-body p-4">

                    <h1 class="text-center mb-4 text-warning font-weight-bold text-uppercase">
                        Crear Nueva Farmacia
                    </h1>

                    <div class="alert alert-info text-center" role="alert">
                        El usuario y contraseña serán enviados al correo proporcionado junto con un enlace para acceder a la plataforma y el tutorial de uso.
                    </div>

                    <form>
                        <?php wp_nonce_field('mi_nonce_accion', '_wpnonce'); ?>

                        <input type="text" name="honeypot_field" id="honeypot_field" style="display:none;" tabindex="-1">

                        <div class="form-group">
                            <label for="nombre_farmacia" class="form-label">
                                Nombre de la Farmacia
                            </label>
                            <input type="text" class="form-control" id="nombre_farmacia" name="nombre_farmacia"
                                placeholder="Ingrese el nombre de la farmacia" required>
                        </div>

                        <div class="form-group">
                            <label for="correo_farmacia" class="form-label">
                                Correo de la Farmacia
                            </label>
                            <input type="email" class="form-control" id="correo_farmacia" name="correo_farmacia"
                                placeholder="El correo debe ser único" required>
                        </div>

                        <div class="form-group">
                            <label for="usuario_farmacia" class="form-label">
                                Usuario
                            </label>
                            <input type="text" class="form-control" id="usuario_farmacia" name="usuario_farmacia"
                                placeholder="Ingrese Usuario" required>
                        </div>

                        <div class="form-group">
                            <label for="contrasena_farmacia" class="form-label">
                                Contraseña
                            </label>
                            <input type="text" class="form-control" id="contrasena_farmacia" name="contrasena_farmacia"
                                placeholder="Ingrese una contraseña segura" required>
                        </div>

                        <div class="alert alert-info text-center" role="alert">
                            La contraseña debe tener al menos 6 caracteres.
                        </div>

                        <div class="form-group">
                            <label for="departamento_farmacia" class="form-label">
                                Provincias
                            </label>
                            <select class="form-control" id="departamento_farmacia" name="departamento_farmacia" required>
                                <option value="">Seleccione una provincia</option>
                                <?php if (!empty($departamentos)): ?>
                                    <?php foreach ($departamentos as $departamento): ?>
                                        <option value="<?php echo esc_attr($departamento->id); ?>">
                                            <?php echo esc_html($departamento->nombre); ?>
                                        </option>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                            </select>
                        </div>

                        <div class="form-group">
                            <label for="captcha_suma" class="form-label">
                                ¿Cuánto es <?php echo $numero1; ?> + <?php echo $numero2; ?>?
                            </label>
                            <input type="number" class="form-control" id="captcha_suma" name="captcha_suma" placeholder="Ingrese el resultado" required>
                            <input type="hidden" name="numero1" value="<?php echo $numero1; ?>">
                            <input type="hidden" name="numero2" value="<?php echo $numero2; ?>">
                        </div>

                        <button id="btn_crear_sucursal" class="btn btn-warning text-white font-weight-bold w-100 py-3">
                            Crear Farmacia
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>



<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
    jQuery(document).ready(function($) {
        $('#btn_crear_sucursal').on('click', function(e) {
            e.preventDefault();

            const nombre_farmacia = $('#nombre_farmacia').val().trim();
            const correo_farmacia = $('#correo_farmacia').val().trim();
            const usuario_farmacia = $('#usuario_farmacia').val().trim();
            const password_farmacia = $('#contrasena_farmacia').val().trim();
            const departamento_farmacia = $('#departamento_farmacia').val();
            const nonce = $('#_wpnonce').val();

            const nombre_farmacia_regex = /^[a-zA-ZÀ-ÿ0-9\s.,'#-]+$/;
            const correo_farmacia_regex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
            const usuario_farmacia_regex = /^[a-zA-Z0-9._\-@]+$/;
            const password_farmacia_regex = /^.{6,}$/;

            const numero1 = parseInt($('input[name="numero1"]').val(), 10);
            const numero2 = parseInt($('input[name="numero2"]').val(), 10);
            const captcha_suma = parseInt($('#captcha_suma').val(), 10);

            const honeypot_field = $('#honeypot_field').val();

            if (!nombre_farmacia || !nombre_farmacia_regex.test(nombre_farmacia)) {
                Swal.fire(
                    'Error',
                    'El nombre solo puede incluir letras, números, espacios, y algunos símbolos como guiones, puntos, o "#".',
                    'error'
                );
                return;
            }

            if (!correo_farmacia || !correo_farmacia_regex.test(correo_farmacia)) {
                Swal.fire('Error', 'Ingrese un correo válido.', 'error');
                return;
            }

            if (!usuario_farmacia || !usuario_farmacia_regex.test(usuario_farmacia)) {
                Swal.fire('Error', 'El usuario solo puede contener letras, números, guiones o guiones bajos.', 'error');
                return;
            }

            if (!password_farmacia || !password_farmacia_regex.test(password_farmacia)) {
                Swal.fire('Error', 'La contraseña debe tener al menos 6 caracteres', 'error');
                return;
            }

            if (!departamento_farmacia) {
                Swal.fire('Error', 'Seleccione una provincia válida.', 'error');
                return;
            }

            if (captcha_suma !== numero1 + numero2) {
                Swal.fire('Error', 'La respuesta de la suma es incorrecta. Por favor, inténtalo de nuevo.', 'error');
                return;
            }


            Swal.fire({
                title: '¿Está seguro?',
                text: "¿Desea crear esta farmacia?",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
                confirmButtonText: 'Sí, crear!',
                cancelButtonText: 'Cancelar'
            }).then((result) => {
                if (result.isConfirmed) {
                    const $btn_farmacia = $('#btn_crear_sucursal');

                    $btn_farmacia.prop('disabled', true).html(`
                        Creando farmacia...
                       <div class="spinner-border" role="status">
                        <span class="sr-only">Loading...</span>
                        </div>
                    `);

                    // Enviar solicitud AJAX
                    $.ajax({
                        url: '<?php echo admin_url('admin-ajax.php'); ?>',
                        type: 'POST',
                        data: {
                            action: 'a_nueva_sucursal_cr',
                            nonce: nonce,
                            nombre_farmacia,
                            correo_farmacia,
                            usuario_farmacia,
                            password_farmacia,
                            departamento_farmacia,
                            honeypot_field
                        },
                        success: function(response) {
                            if (response.success) {
                                Swal.fire({
                                    title: 'Éxito',
                                    text: response.data,
                                    icon: 'success',
                                    confirmButtonText: 'OK'
                                }).then(() => {
                                    window.location.href = '<?php echo esc_url(site_url('/login')); ?>';
                                });
                            } else {
                                Swal.fire('Error', response.data || 'Ocurrió un error.', 'error');
                            }
                        },
                        error: function() {
                            Swal.fire('Error', 'Ocurrió un error inesperado.', 'error');
                        }
                    }).always(function() {
                        $btn_farmacia.prop('disabled', false).html('Crear Farmacia');
                    });
                }
            });
        });
    });
</script>