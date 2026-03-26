<?php 
/**
 * The template for displaying all single posts
 * Template Name: Panel Admin Auditoria
 */
get_header('login');
//Busca el ID pagina
$paginaID = get_the_ID();
//Busca el role del usuario
$user = new WP_User(get_current_user_id());
if(!is_user_logged_in() || ($user->roles[0]!='finanzas')){
  echo 'Error de usuario. Panel Canje';
  exit();
}

?>

<nav class="navbar navbar-dark fixed-top bg-dark flex-md-nowrap p-0 shadow">
  <a class="navbar-brand col-sm-3 col-md-2 mr-0" href="#"><img src="<?php bloginfo('template_directory');?>/images/atulado.png" alt=""></a>
  
  <ul class="navbar-nav px-3">
    <li class="nav-item text-nowrap">
      <a class="nav-link" href="<?php echo wp_logout_url( get_permalink(6) ); ?>">Sign out</a>
    </li>
  </ul>
</nav>

<div id="contenedor" class="container-fluid" style="margin-top: 25px;">
  <div class="row">

    <nav class="col-md-2 d-none d-md-block bg-light sidebar">
      <div class="sidebar-sticky">
        <?php get_template_part( 'paneles/auditoria/menu' ); ?>
      </div>
    </nav>

    <main role="main" class="col-md-9 ml-sm-auto col-lg-10 px-4">
      <div id="contenedorPrincipal" class="">
        <?php 
          switch ($paginaID) {
            case 123:
              //Panel dashboard
              get_template_part( 'paneles/auditoria/contenido','dashboard' );
              break;
            case 127:
              //Panel regristos
              get_template_part( 'paneles/auditoria/contenido','reportes-facturas' );
              break;
            case 125:
              //Panel canjes
              get_template_part( 'paneles/auditoria/contenido','reportes-canjes' );
              break;
            default:
              //Dashboard
              get_template_part( 'paneles/auditoria/contenido','dashboard' );
              break;
          }
        ?>

      </div>

    </main>
  </div>
</div>
<?php get_footer('login'); ?>
