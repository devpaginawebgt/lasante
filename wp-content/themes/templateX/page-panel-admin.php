<?php 
/**
 * The template for displaying all single posts
 * Template Name: Panel Admin
 */
get_header('login');
//Busca el ID pagina
$paginaID = get_the_ID();
//Busca el role del usuario
$user = new WP_User(get_current_user_id());
if(!is_user_logged_in() || ($user->roles[0]!='admin')){
  echo 'Error de usuario. Panel Canje';
  exit();
}

?>

<nav class="navbar navbar-dark fixed-top bg-dark flex-md-nowrap p-0 shadow">
  <a class="navbar-brand col-sm-3 col-md-2 mr-0" href="#"><img src="<?php bloginfo('template_directory');?>/images/logo_mas_salud.png" alt=""></a>
  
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
        <?php get_template_part( 'paneles/admin/menu' ); ?>
      </div>
    </nav>

    <main role="main" class="col-md-9 ml-sm-auto col-lg-10 px-4">
      <div id="contenedorPrincipal" class="">
        <?php 
          switch ($paginaID) {
            case 64:
              //Panel dashboard
              get_template_part( 'paneles/admin/contenido','dashboard' );
              break;
            case 66:
              //Panel nuevo Canje
              get_template_part( 'paneles/admin/contenido','paises' );
              break;
            case 69:
              //Panel restricciones
              get_template_part( 'paneles/admin/contenido','doctores' );
              break;
            case 71:
              //Panel pacientes
              get_template_part( 'paneles/admin/contenido','farmacias' );
              break;
            case 77:
              //Panel anular
              get_template_part( 'paneles/admin/contenido','reportes-doctores' );
              break;
            case 93:
              //Panel anular
              get_template_part( 'paneles/admin/contenido','dependientes' );
              break;
            case 95:
              //Panel anular
              get_template_part( 'paneles/admin/contenido','reportes-facturas' );
              break;
            case 97:
              //Panel anular
              get_template_part( 'paneles/admin/contenido','reportes-canjes' );
              break;
             case 117:
                //Panel anular
                get_template_part( 'paneles/admin/contenido','reportes-pacientes' );
                break;
            case 129:
                //Panel anular
                get_template_part( 'paneles/admin/contenido','reportes-farmacias' );
                break;
            case 163:
                //Panel anular
                get_template_part( 'paneles/admin/contenido','reportes-facturas_hn' );
                break;
            case 165:
                //Panel anular
                get_template_part( 'paneles/admin/contenido','reportes-canjes_hn' );
                break;
            case 179:
                //Panel anular
                get_template_part( 'paneles/admin/contenido','reportes-canjes_ni' );
                break;
            case 177:
                //Panel anular
                get_template_part( 'paneles/admin/contenido','reportes-canjes_cr' );
                break;
            case 317:
                //Panel anular
                get_template_part( 'paneles/admin/contenido','reportes-facturas_cr' );
                break;
            case 198:
                //Panel panamam
                get_template_part( 'paneles/admin/contenido','reportes-canjes_pa' );
                break;
            case 315:
                //Panel facturas panama
                get_template_part( 'paneles/admin/contenido','reportes-facturas_pa' );
                break;
            case 183:
                //Panel anular
                get_template_part( 'paneles/admin/contenido','liquidacion' );
                break;
            case 319:
                //liquidacion panama
                get_template_part( 'paneles/admin/contenido','liquidacion-pa' );
                break;
            case 232:
                //Panel anular
                get_template_part( 'paneles/admin/contenido','reportes-facturas_ni' );
                break;
            case 262:
                //Panel anular
                get_template_part( 'paneles/admin/contenido','info-liquidacion' );
                break;
            case 345:
                //Panel anular
                get_template_part( 'paneles/admin/contenido','buscar-paciente' );
                break;
            case 622:
                //Panel anular
                get_template_part( 'paneles/admin/contenido','reportes-productos' );
                break;
            case 624:
                //Panel anular
                get_template_part( 'paneles/admin/contenido','reportes-productos-pa' );
                break;
            case 626:
                //Panel anular
                get_template_part( 'paneles/admin/contenido','reportes-productos-cr' );
                break;
            default:
              //Dashboard
              get_template_part( 'paneles/admin/contenido' );
              break;
          }
        ?>

      </div>

    </main>
  </div>
</div>
<?php get_footer('login'); ?>
