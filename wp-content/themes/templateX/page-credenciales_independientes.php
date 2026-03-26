<?php
/**
 * Template Name: Generar Credenciales Independientes
 */
get_header();
?>

<div class="wrap" style="max-width:1100px;margin:auto">
    
    <h2>Generar credenciales</h2>

    <table style="width:100%;border-collapse:collapse">
        <tr>
            <td colspan="2"><h3 style="margin:0 0 10px">👤 Dependiente</h3></td>
        </tr>
        <tr>
            <td><label>ID Farmacia</label><br>
                <input type="number" id="id_farmacia" class="regular-text"></td>
            <td><label>Nombre sucursal</label><br>
                <input type="text" id="nombre" class="regular-text"></td>
        </tr>
        <tr><td colspan="2"><br></td></tr>
        <tr>
            <td><label>Usuario</label><br>
                <input type="text" id="usuario" class="regular-text"></td>
            <td><label>Correo</label><br>
                <input type="email" id="correo" class="regular-text"></td>
        </tr>
        <tr><td colspan="2"><br></td></tr>
        <tr>
            <td colspan="2">
                <label>Contraseña</label><br>
                <input type="text" id="password" class="regular-text" readonly>
                <button type="button" onclick="generarPassword()">Generar</button>
            </td>
        </tr>

        <tr><td colspan="2"><hr></td></tr>

        <tr>
            <td colspan="2"><h3 style="margin:0 0 10px">👑 Admin</h3></td>
        </tr>
        <tr>
            <td><label>Usuario Admin</label><br>
                <input type="text" id="admin_usuario" class="regular-text" placeholder="Dejar vacío = admin+usuario"></td>
            <td></td>
            <td><label>Correo Admin</label><br>
                <input type="email" id="admin_correo" class="regular-text" placeholder="Dejar vacío = admin+correo"></td>
            <td><label>Password Admin</label><br>
                <input type="text" id="admin_password" class="regular-text" placeholder="Dejar vacío = admin+pass">
                <button type="button" onclick="generarPasswordAdmin()">Generar</button>
            </td>
        </tr>
    </table>

    <br>
    <button type="button" onclick="agregar()">➕ Agregar</button>
    <button type="button" onclick="crear()">✅ Crear todos</button>

    <hr>
    <h3>Usuarios a crear</h3>
    <div id="lista"></div>
</div>

<script>
let farmacias = [];

function generarPassword() {
    let random = Math.floor(10000 + Math.random() * 90000);
    document.getElementById('password').value = 'farmacia' + random;
}

function generarPasswordAdmin() {
    let random = Math.floor(10000 + Math.random() * 90000);
    document.getElementById('admin_password').value = 'admin' + random;
}

function agregar() {
    let id_farmacia    = document.getElementById('id_farmacia').value;
    let nombre         = document.getElementById('nombre').value;
    let usuario        = document.getElementById('usuario').value;
    let correo         = document.getElementById('correo').value;
    let password       = document.getElementById('password').value;

    // Admin: si está vacío usa el prefijo admin automático
    let admin_correo   = document.getElementById('admin_correo').value   || ('admin' + correo);
    let admin_usuario = document.getElementById('admin_usuario').value || ('admin' + usuario);
    let admin_password = document.getElementById('admin_password').value || ('admin' + password);

    if (!id_farmacia || !nombre || !usuario || !correo || !password) {
        alert('Completa los campos obligatorios del Dependiente');
        return;
    }

    farmacias.push({ id_farmacia, nombre, usuario, correo, password, admin_usuario, admin_correo, admin_password });

    renderLista();
    limpiar();
}

function renderLista() {
    let html = '<table border="1" cellpadding="8" style="width:100%;border-collapse:collapse;font-size:14px;table-layout:fixed;word-break:break-all">';
    html += `<thead style="background:#f1f1f1">
        <tr>
            <th>ID</th>
            <th>Sucursal</th>
            <th>👤 Usuario</th>
            <th>📧 Correo</th>
            <th>🔑 Pass</th>
            <th>👑 Admin user</th>
            <th>📧 Correo Admin</th>
            <th>🔑 Pass Admin</th>
            <th></th>
        </tr>
    </thead><tbody>`;

    farmacias.forEach((f, i) => {
        html += `<tr>
            <td>${f.id_farmacia}</td>
            <td>${f.nombre}</td>
            <td>${f.usuario}</td>
            <td>${f.correo}</td>
            <td>${f.password}</td>
            <td>${f.admin_usuario}</td>
            <td>${f.admin_correo}</td>
            <td>${f.admin_password}</td>
            <td><button onclick="eliminar(${i})">🗑️</button></td>
        </tr>`;
    });

    html += '</tbody></table>';
    document.getElementById('lista').innerHTML = html;
}

function eliminar(i) {
    farmacias.splice(i, 1);
    renderLista();
}

function limpiar() {
    ['id_farmacia','nombre','usuario','correo','password','admin_correo','admin_password']
        .forEach(id => document.getElementById(id).value = '');
}

function crear() {
    if (farmacias.length === 0) {
        alert('No hay usuarios para crear');
        return;
    }

    let form = document.createElement('form');
    form.method = 'POST';

    let input = document.createElement('input');
    input.type  = 'hidden';
    input.name  = 'farmacias';
    input.value = JSON.stringify(farmacias);

    form.appendChild(input);
    document.body.appendChild(form);
    form.submit();
}
</script>

<?php
global $wpdb;

if (!empty($_POST['farmacias'])) {

    $farmacias = json_decode(stripslashes($_POST['farmacias']), true);
    $errores = [];
    $creados = 0;

    foreach ($farmacias as $farmacia) {

        $id_farmacia     = intval($farmacia['id_farmacia']);
        $id_pais         = 6;

        $username        = sanitize_user($farmacia['usuario']);
        $email           = sanitize_email($farmacia['correo']);
        $nombre_sucursal = sanitize_text_field($farmacia['nombre']);
        $password        = $farmacia['password'];

        // Admin con correo y pass manuales (o auto-generados)
        $admin_username = sanitize_user($farmacia['admin_usuario']);
        $admin_email     = sanitize_email($farmacia['admin_correo']);
        $admin_password  = $farmacia['admin_password'];

        // ── ADMIN DEPENDIENTE ──────────────────────────
        $admin_id = wp_create_user($admin_username, $admin_password, $admin_email);

        if (!is_wp_error($admin_id)) {
            add_user_meta($admin_id, 'farmacia_independiente', $id_farmacia);
            add_user_meta($admin_id, 'id_pais',               $id_pais);
            add_user_meta($admin_id, 'id_farmacia',           $id_farmacia); // 👈 aquí está id_farmacia
            update_user_meta($admin_id, 'show_admin_bar_front', 'false');

            $u = new WP_User($admin_id);
            $u->remove_role('subscriber');
            $u->add_role('admin_dependiente');
            wp_update_user(['ID' => $admin_id, 'display_name' => $nombre_sucursal]);

            $creados++;
        } else {
            $errores[] = '❌ Admin <strong>admin' . $username . '</strong>: ' . $admin_id->get_error_message();
        }

        // ── DEPENDIENTE ────────────────────────────────
        $user_id = wp_create_user($username, $password, $email);

        if (!is_wp_error($user_id)) {
            add_user_meta($user_id, 'farmacia_independiente', $id_farmacia);
            add_user_meta($user_id, 'id_pais',               $id_pais);
            add_user_meta($user_id, 'id_farmacia',           $id_farmacia); // 👈 aquí también
            update_user_meta($user_id, 'show_admin_bar_front', 'false');

            $u = new WP_User($user_id);
            $u->remove_role('subscriber');
            $u->add_role('dependiente');
            wp_update_user(['ID' => $user_id, 'display_name' => $nombre_sucursal]);

            $creados++;
        } else {
            $errores[] = '❌ Usuario <strong>' . $username . '</strong>: ' . $user_id->get_error_message();
        }
    }

    if ($creados > 0)
        echo '<div class="updated notice" style="padding:10px">✅ ' . $creados . ' usuario(s) creados correctamente</div>';

    foreach ($errores as $e)
        echo '<div class="error notice" style="padding:10px">' . $e . '</div>';
}
?>

<?php get_footer(); ?>