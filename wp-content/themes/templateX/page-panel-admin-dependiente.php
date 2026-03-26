<?php 
/**
 * The template for displaying all single posts
 * Template Name: Panel Admin Dependiente
 */
get_header('login');
//Busca el ID pagina
$paginaID = get_the_ID();
//Busca el role del usuario
$user = new WP_User(get_current_user_id());

if(!is_user_logged_in() || ($user->roles[0]!='admin_dependientes')){
  echo 'Error de usuario. Panel Canje';
  exit();
}

?>

<nav class="navbar navbar-dark fixed-top bg-dark flex-md-nowrap p-0 shadow">
  <a class="navbar-brand col-sm-3 col-md-2 mr-0" href="#"><img src="<?php bloginfo('template_directory');?>/images/logo_mas_salud.png" alt=""></a>
  
  <ul class="navbar-nav px-3">
    <li class="nav-item text-nowrap">
      <a class="nav-link salirSesion" href="<?php echo wp_logout_url( get_permalink(6) ); ?>"><i class="fas fa-sign-out-alt"> Salir</i></a>
    </li>
  </ul>
</nav>

<div id="contenedor" class="container-fluid" style="margin-top: 25px;">
  <div class="row">

    <nav class="col-md-2 d-none d-md-block bg-light sidebar">
      <div class="sidebar-sticky">
        <?php get_template_part( 'paneles/admin-dependientes/menu' ); ?>
      </div>
    </nav>

    <main role="main" class="col-md-9 ml-sm-auto col-lg-10 px-4">
      <div id="contenedorPrincipal" class="">
        <?php 
          switch ($paginaID) {
            case 101:
              //Panel dashboard
              get_template_part( 'paneles/admin-dependientes/contenido','dashboard' );
              break;
            case 103:
              //Panel nuevo Canje
              get_template_part( 'paneles/admin-dependientes/contenido','reportes-facturas' );
              break;
            case 110:
              //Panel nuevo Canje
              get_template_part( 'paneles/admin-dependientes/contenido','reportes-facturas-registradas' );
              break;
            case 136:
              //Panel nuevo Canje
              get_template_part( 'paneles/admin-dependientes/contenido','liquidacion' );
              break;
            case 192:
              //Panel nuevo Canje
              get_template_part( 'paneles/admin-dependientes/contenido','historial_liquidacion' );
              break;
              case 372:
                //Panel nuevo Canje
                get_template_part( 'paneles/admin-dependientes/contenido','buscar-paciente-paises' );
                break;
            default:
              //Dashboard
              get_template_part( 'paneles/admin-dependientes/contenido' );
              break;
          }
        ?>

      </div>
    <!-- **************************************************** -->

    <!-- **************************************************** -->
    <div id="contenedor_restricciones" class="contenedores">
      <h1>Restricciones</h1>
    </div>
    <!-- **************************************************** -->
    <div id="contenedor_pacientes" class="contenedores">
      <h1>Pacientes</h1>
    </div>
    <!-- **************************************************** -->
    <div id="contenedor_anular" class="contenedores">
      <h1>Anular Orden</h1>
    </div>
    <!-- **************************************************** -->
    <div id="contenedor_ayuda" class="contenedores">
      <h1>Ayuda</h1>
    </div>
    </main>
  </div>
</div>
<?php get_footer('login'); ?>
