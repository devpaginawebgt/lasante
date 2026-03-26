<?php

/**
 * The template for displaying all single posts
 * Template Name: Panel Canje
 */
get_header('login');
//Busca el ID pagina
$paginaID = get_the_ID();
//Busca el role del usuario

$user = new WP_User(get_current_user_id());

$id_farmacia = get_user_meta($user->ID, 'id_farmacia', true);

if (!is_user_logged_in() || ($user->roles[0] != 'dependiente')) {
  echo 'Error de usuario. Panel Canje';
  echo 'Verifique bien la url <br/><a href="https://massalud.lasanteca.com/admin"><strong>/admin(Click para administradores)</strong></a> <br/><a href="https://massalud.lasanteca.com/login"><strong>/login(Click para dependientes)</strong></a>';
  exit();
}
$userName = $user->display_name;

$userId = $user->ID;
$idPais = get_user_meta($userId, 'id_pais', true);
if ($idPais == 1) {
  $pais = "Guatemala";
  $tipoDocumento = "DPI";
  $whereProductos = "guatemala=1";
} elseif ($idPais == 2) {
  $pais = "Honduras";
  $tipoDocumento = "CÉDULA";
  $whereProductos = "honduras=2";
} elseif ($idPais == 3) {
  $pais = "Panama";
  $tipoDocumento = "CIP";
  $whereProductos = "panama=3";
} elseif ($idPais == 4) {
  $pais = "Nicaragua";
  $tipoDocumento = "CÉDULA";
  $whereProductos = "nicaragua=4";
} elseif ($idPais == 5) {
  $pais = "Costa Rica";
  $tipoDocumento = "CÉDULA";
  $whereProductos = "costarica=5";
}
?>
<style>
  #wpadminbar {
    display: none;
  }
</style>

<nav class="navbar navbar-dark fixed-top bg-dark flex-md-nowrap p-0 shadow">
  <a class="navbar-brand col-sm-3 col-md-2 mr-0" href="#"><img src="<?php bloginfo('template_directory'); ?>/images/logo_mas_salud.png" alt=""></a>
  <p class="textBienvenido">Bienvenido: <i class="fas fa-user"></i> <?php echo $userName; ?></p>
  <ul class="navbar-nav px-3">
    <li class="nav-item text-nowrap">
      <a class="nav-link salirSesion" href="<?php echo wp_logout_url(get_permalink(6)); ?>"><i class="fas fa-sign-out-alt"> Salir</i></a>
    </li>
  </ul>
</nav>

<div class="container-fluid" style="margin-top: 25px;">
  <div class="row">

    <nav class="col-md-2 d-none d-md-block bg-light sidebar">
      <div class="sidebar-sticky">
        <?php get_template_part('paneles/dependiente/menu'); ?>
      </div>
    </nav>
    <?php
    $columnas = 'col-md-9';
    if ($paginaID == 267 || $paginaID == 269 || $paginaID == 271 || $paginaID == 273) {
      $columnas = 'col-md-12';
    }
    ?>
    <main role="main" class="col-md-9 ml-sm-auto col-lg-10 px-4" style="display: flex;">
      <div id="contenedorPrincipal" class="<?php echo $columnas ?>">
        <?php
        switch ($paginaID) {
          case 42:
            //Panel nuevo Canje
            get_template_part('paneles/dependiente/contenido', 'dashboard');
            break;
          case 60:
            //Panel nuevo Canje
            get_template_part('paneles/dependiente/contenido', 'canje');
            break;
          case 50:
            //Panel restricciones
            get_template_part('paneles/dependiente/contenido', 'restricciones');
            break;
          case 52:
            //Panel pacientes
            get_template_part('paneles/dependiente/contenido', 'pacientes');
            break;
          case 86:
            //Panel anular
            get_template_part('paneles/dependiente/contenido', 'factura');
            break;
          case 152:
            //Panel anular
            get_template_part('paneles/dependiente/contenido', 'ayuda');
            break;
          case 134:
            //Panel anular
            get_template_part('paneles/dependiente/contenido', 'regristrocanjes');
            break;
          case 204:
            //Panel anular
            get_template_part('paneles/dependiente/contenido', 'liquidacion');
            break;
          case 206:
            //Panel anular
            get_template_part('paneles/dependiente/contenido', 'historial_liquidacion');
            break;
          case 212:
            //Panel anular
            get_template_part('paneles/dependiente/contenido', 'dependiente');
            break;
          case 267:
            //Panel anular
            get_template_part('paneles/dependiente/contenido', 'bienvenida');
            break;
          case 269:
            //Panel anular
            get_template_part('paneles/dependiente/contenido', 'curso_uno');
            break;
          case 271:
            //Panel anular
            get_template_part('paneles/dependiente/contenido', 'examen1');
            break;
          case 273:
            //Panel anular
            get_template_part('paneles/dependiente/contenido', 'gracias1');
            break;
          case 287:
            //Panel anular
            get_template_part('paneles/dependiente/contenido', 'curso_dos');
            break;
          case 289:
            //Panel anular
            get_template_part('paneles/dependiente/contenido', 'examen2');
            break;
          case 291:
            //Panel anular
            get_template_part('paneles/dependiente/contenido', 'gracias2');
            break;
          case 302:
            //Panel anular
            get_template_part('paneles/dependiente/contenido', 'curso_tres');
            break;
          case 304:
            //Panel anular
            get_template_part('paneles/dependiente/contenido', 'examen3');
            break;
          case 306:
            //Panel anular
            get_template_part('paneles/dependiente/contenido', 'gracias3');
            break;
          case 330:
            //Panel anular
            get_template_part('paneles/dependiente/contenido', 'curso_4');
            break;
          case 332:
            //Panel anular
            get_template_part('paneles/dependiente/contenido', 'examen4');
            break;
          case 334:
            //Panel anular
            get_template_part('paneles/dependiente/contenido', 'gracias4');
            break;
          case 386:
            //Panel anular
            get_template_part('paneles/dependiente/contenido', 'buscar-paciente');
            break;
          default:
            //Dashboard
            get_template_part('paneles/dependiente/contenido');
            break;
        }

        ?>

      </div>
      <?php
      if ($paginaID != 204 and $paginaID != 212 and $paginaID != 267 and $paginaID != 386 and $paginaID != 269 and $paginaID != 271 and $paginaID != 273) {
      ?>
        <div class="col-md-3">
          <div id="" class="row">
            <h2>Productos del Programa</h2>
            <?php

            global $wpdb;

            if ($id_farmacia == 344 || $id_farmacia == 302) {
              $productos = $wpdb->get_results("
              SELECT * FROM " . $wpdb->prefix . "atulado_productos WHERE $whereProductos AND id NOT IN (37,38,39,40,43,44,33,34) ORDER BY nombre ASC");
            } elseif ($id_farmacia == 328 || $id_farmacia == 329) {
              $productos = $wpdb->get_results("
              SELECT * FROM " . $wpdb->prefix . "atulado_productos WHERE $whereProductos AND id NOT IN (43,44,33,34,39,40) ORDER BY nombre ASC");
            } elseif ($id_farmacia == 314 || $id_farmacia == 312 || $id_farmacia == 311 || $id_farmacia == 327 || $id_farmacia == 317) {
              $productos = $wpdb->get_results("
              SELECT * FROM " . $wpdb->prefix . "atulado_productos WHERE $whereProductos AND id NOT IN (43,44,33,34,55,56) ORDER BY nombre ASC");
            } else {
              $productos = $wpdb->get_results("
              SELECT * FROM " . $wpdb->prefix . "atulado_productos WHERE $whereProductos AND id NOT IN (53,54,55,56) ORDER BY nombre ASC");
            }

            // $productos = $wpdb->get_results("
            //   SELECT * FROM " . $wpdb->prefix . "atulado_productos WHERE $whereProductos ORDER BY nombre ASC");

            foreach ($productos as $producto) {
            ?>
              <div class="infoProductoP2">
                <p class="tituloPP2"><?php echo $producto->condicion ?>+1 <?php echo $producto->nombre ?></p>

              </div>
            <?php

            }
            ?>
          </div>
        </div>
      <?php

      } else {
      ?>
        <!-- 
        <div class="col-md-3">
          <div id="" class="row">
              <h2>Puntos del Programa</h2>
          </div>
          <div class="infoProductoP2">
            <p class="tituloPP2">10pts = Lapicero</p> 
            <p class="tituloPP2">100pts = Gorra</p> 
            <p class="tituloPP2">1,000pts = Q150.00</p> 
            <p class="tituloPP2">10,000pts = TV 40 pulgadas</p> 
          </div>
        </div>
         -->
      <?php
      }
      ?>

    </main>

  </div>

</div>



<!-------- Chat de soporte --------->
<?php
//Busca el ID pagina
$paginaID = get_the_ID();
//Busca la url de la platafroma
$host = $_SERVER["HTTP_HOST"];
?>

<style>
  @import url("https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.2/font/bootstrap-icons.min.css");

  .boton-chat {
    width: 300px;
    font-size: 20px;
    position: fixed;
    bottom: 0;
    right: 20px;
    margin: 20px;
    margin-bottom: 70px;
    background-color: #242e5d !important;
  }

  .boton-whatsapp {
    width: 300px;
    font-size: 20px;
    position: fixed;
    bottom: 0;
    right: 20px;
    margin: 20px;
    background-color: #25D366 !important;
    color: white;
  }


  .ventana-chat {
    font-size: 20px;
    display: none;
    position: fixed;
    bottom: 100px;
    right: 30px;
    width: min(400px, 100%);
    background-color: #f5f5f5;
    border: 1px solid #ccc;
    border-radius: 20px;
    box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
  }

  .barra-superior {
    font-size: 20px;
    display: flex;
    justify-content: space-between;
    align-items: center;
    background-color: #242e5d;
    color: white;
    padding: 8px;
    text-align: center;
    border-radius: 10px 10px 0px 0px;
  }

  #submit-btn {
    font-size: 20px;
    background-color: #242e5d !important;
  }

  .badge {
    background-color: #242e5d !important;
  }
</style>

<div class="contenedor-chat shadow">
  <div class="ventana-chat" id="ventanaChat">
    <div class="barra-superior">
      <span class="text-center">Chat de Soporte</span>
      <button class="btn btn-danger border border-light" onclick="cerrarChat()">
        X
      </button>
    </div>

    <div class="p-2">
      <form id="form-chat">
        <div class="mb-3">
          <input placeholder="Ingrese su nombre" type="text" class="form-control" id="nombre" name="nombre" required />
        </div>
        <div class="mb-3">
          <textarea placeholder="Describa detalladamente el problema" class="form-control" id="problema" rows="3" name="problema" required></textarea>
        </div>

        <span class="badge badge-primary my-2">Ingrese su número de Whatsapp o teléfono móvil.</span>

        <div class="mb-3">
          <input placeholder="Ingrese el número" type="tel" class="form-control" id="telefono" name="telefono" required />
        </div>

        <div class="d-flex justify-content-end">
          <button id="submit-btn" type="submit" class="m-2 btn btn-primary ">Enviar <i class="bi bi-send"></i></button>
          <!-- <input id="submit-btn" type="submit" class="m-2 btn btn-success" value="Enviar mensaje "> -->
        </div>
      </form>
    </div>
  </div>
</div>
<div style="position: fixed; bottom: 0; right: 0; display: flex;">
  <div style="margin-right: 2px;">
    <button class="btn btn-primary boton-chat shadow-sm" onclick="toggleChat()">
      Chat de Soporte
      <i class="bi bi-chat-dots-fill"></i>
    </button>
  </div>
  <div>
    <a href="https://wa.me/+50242180844" target="_blank" class="btn boton-whatsapp">
      <i class="fab fa-whatsapp"></i> WhatsApp
      <span class="whatsapp-number">+502 42180844</span>
    </a>
  </div>
</div>


<Script>
  const url =
    "https://script.google.com/macros/s/AKfycbxqw7I5qTSAbfjtLtTS7MLS9gUAdEbStx-AS0WW61aYCy9KVgh0DtkP2mef4UTRHB33/exec";

  jQuery(document).ready(function($) {

    $("#form-chat").submit(function(e) {
      e.preventDefault();

      var Nombre = $("#nombre").val();
      var Problema = $("#problema").val();
      var Telefono = $("#telefono").val();
      var Sucursal = "<?php echo $userName; ?>";
      var Pais = "<?php echo $pais; ?>";
      var Plataforma = "<?php echo "http://" . $host; ?>";

      $('#submit-btn').text('Enviando......');
      $("#submit-btn").prop("disabled", true);

      $.ajax({
        url: url,
        type: "POST",
        data: {
          Nombre: Nombre,
          Problema: Problema,
          Telefono: Telefono,
          Sucursal: Sucursal,
          Fecha: new Date().toLocaleString(),
          Pais: Pais,
          Plataforma: Plataforma,
        },
        success: function() {
          $("#form-chat")[0].reset();
        },
        error: function() {
          alert("Error al enviar el mensaje intente de nuevo");
        },
        complete: function() {
          alert("¡Gracias! Nos pondremos en contacto contigo tan pronto como sea posible.");
          $("#submit-btn").prop("disabled", false);
          $("#submit-btn").html('Enviar <i class="bi bi-send">');
        }
      });
    });
  });



  function toggleChat() {
    var ventanaChat = document.getElementById("ventanaChat");
    ventanaChat.style.display =
      ventanaChat.style.display === "block" ? "none" : "block";
  }

  function cerrarChat() {
    var ventanaChat = document.getElementById("ventanaChat");
    ventanaChat.style.display = "none";
  }
</Script>

<!-------- Chat de soporte --------->

<?php get_footer('login'); ?>