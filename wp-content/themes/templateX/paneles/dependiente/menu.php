<?php
$paginaID = get_the_ID();
$user = new WP_User(get_current_user_id());
$userId = $user->ID;
$idPais = get_user_meta($userId, 'id_pais', true);

switch ($paginaID) {
  case 60:
    //Panel nuevo Canje
    $activar2 = 'active';
    break;
  case 50:
    //Panel restricciones
    $activar3 = 'active';
    break;
  case 52:
    //Panel pacientes
    $activar4 = 'active';
    break;
  case 86:
    //Panel anular
    $activar5 = 'active';
    break;
  case 134:
    //Panel anular
    $activar6 = 'active';
    break;
  case 152:
    //Panel anular
    $activar7 = 'active';
    break;
  case 204:
    //Panel anular
    $activar8 = 'active';
    break;
  case 206:
    //Panel anular
    $activar9 = 'active';
    break;
  case 212:
    //Panel anular
    $activar10 = 'active';
    break;
  case 267:
    //Panel anular
    $activar18 = 'active';
    break;
  case 386:
    //Panel anular
    $activar19 = 'active';
    break;
  default:
    //Dashboard
    $activar1 = 'active';
    break;
}
?>
<ul class="nav flex-column">
  <li class="nav-item">
    <a class="nav-link botonMenuPrincipal <?php echo $activar5 ?>" href="<?php echo get_permalink(86) ?>">
      <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-bar-chart-2">
        <line x1="18" y1="20" x2="18" y2="10"></line>
        <line x1="12" y1="20" x2="12" y2="4"></line>
        <line x1="6" y1="20" x2="6" y2="14"></line>
      </svg>
      Registro de Facturas
    </a>
  </li>
  <li class="nav-item">
    <a class="nav-link botonMenuPrincipal <?php echo $activar2 ?>" href="<?php echo get_permalink(60) ?>">
      <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-file">
        <path d="M13 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V9z"></path>
        <polyline points="13 2 13 9 20 9"></polyline>
      </svg>
      Realizar Canje de Producto
    </a>
  </li>
  <li class="nav-item">
    <a class="nav-link botonMenuPrincipal <?php echo $activar4 ?>" href="<?php echo get_permalink(52) ?>">
      <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-users">
        <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path>
        <circle cx="9" cy="7" r="4"></circle>
        <path d="M23 21v-2a4 4 0 0 0-3-3.87"></path>
        <path d="M16 3.13a4 4 0 0 1 0 7.75"></path>
      </svg>
      Agregar Pacientes
    </a>
  </li>
  <li class="nav-item">
    <a class="nav-link botonMenuPrincipal <?php echo $activar3 ?>" href="<?php echo get_permalink(50) ?>">
      <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-shopping-cart">
        <circle cx="9" cy="21" r="1"></circle>
        <circle cx="20" cy="21" r="1"></circle>
        <path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"></path>
      </svg>
      Facturas registradas
    </a>
  </li>
  <li class="nav-item">
    <a class="nav-link botonMenuPrincipal <?php echo $activar6 ?>" href="<?php echo get_permalink(134) ?>">
      <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-shopping-cart">
        <circle cx="9" cy="21" r="1"></circle>
        <circle cx="20" cy="21" r="1"></circle>
        <path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"></path>
      </svg>
      Autorizaciones realizadas
    </a>
  </li>

  <li class="nav-item">
    <a class="nav-link botonMenuPrincipal <?php echo $activa19 ?>" href="<?php echo get_permalink(386) ?>">
      <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-search">
        <circle cx="11" cy="11" r="8"></circle>
        <line x1="21" y1="21" x2="16.65" y2="16.65"></line>
      </svg>

      Buscar Paciente
    </a>
  </li>

  <li class="nav-item">
    <a class="nav-link botonMenuPrincipal <?php echo $activar7 ?>" href="<?php echo get_permalink(152) ?>">
      <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-users">
        <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path>
        <circle cx="9" cy="7" r="4"></circle>
        <path d="M23 21v-2a4 4 0 0 0-3-3.87"></path>
        <path d="M16 3.13a4 4 0 0 1 0 7.75"></path>
      </svg>
      Ayuda
    </a>
  </li>
  <br>

  <li class="nav-item" style="text-align: center; border-bottom: solid 1px #8b8888;">
    DEPENDIENTE
  </li>
  <li class="nav-item">
    <a id="puntos" class="nav-link botonMenuPrincipal <?php echo $activar10 ?>" href="<?php echo get_permalink(212) ?>">
      <i class="fas fa-arrow-alt-circle-right"></i>
      INSCRIPCIÓN
    </a>
  </li>

  <?php
  
  if($idPais == 4){
    ?>
      <li class="nav-item">
    <a id="puntos" class="nav-link botonMenuPrincipal <?php echo $activar18 ?>" href="<?php echo get_permalink(267) ?>">
      <i class="fas fa-graduation-cap"></i>
      Escuela de formación comercial
    </a>
  </li>
    <?php
  }
  ?>
  <br>

<li class="nav-item" style="text-align: center; border-bottom: solid 1px #8b8888;">MÉTODOS DE CONTACTO</li>
<?php
if ($idPais == 4) {
?>
<!-- Número 1 -->
<li class="nav-item" style="display: flex; align-items: center; gap: 10px; padding: 5px;">
  <!-- Íconos -->
  <span style="display: flex; gap: 5px;">
    <!-- Teléfono -->
    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" 
         viewBox="0 0 24 24" fill="none" stroke="currentColor" 
         stroke-width="2" stroke-linecap="round" stroke-linejoin="round" 
         class="feather feather-phone">
      <path d="M22 16.92v3a2 2 0 0 1-2.18 2 
               19.79 19.79 0 0 1-8.63-3.07 
               19.5 19.5 0 0 1-6-6 
               A19.79 19.79 0 0 1 2.08 4.18 
               2 2 0 0 1 4.06 2h3 
               a2 2 0 0 1 2 1.72 
               c.2 1.52.72 2.98 1.57 4.28 
               a2 2 0 0 1-.45 2.6L9.91 11.09 
               a16 16 0 0 0 6 6l.49-.49 
               a2 2 0 0 1 2.6-.45 
               11.36 11.36 0 0 0 4.28 1.57 
               A2 2 0 0 1 22 16.92z"/>
    </svg>

    <!-- WhatsApp -->
    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" 
         viewBox="0 0 32 32" fill="currentColor">
      <path d="M16 0a16 16 0 0 0-13.8 24.2L0 32l8-2.1A16 16 0 1 0 16 0zm0 29a13 13 0 0 1-6.6-1.8l-.5-.3-4.7 1.2 1.2-4.6-.3-.6A13 13 0 1 1 16 29zm7.5-9.4c-.4-.2-2.3-1.1-2.6-1.2s-.6-.2-.9.2-1.1 1.2-1.4 1.5-.5.3-.9.1a10.5 10.5 0 0 1-3.1-2 11.7 11.7 0 0 1-2-3c-.2-.4 0-.6.2-.8l.6-.8c.2-.3.3-.5.5-.8s.1-.6 0-.8-.8-2-1.1-2.8c-.3-.8-.6-.7-.9-.7h-.8a1.5 1.5 0 0 0-1 .5 4 4 0 0 0-1.3 3c.1 1 .4 2 1 3a18.3 18.3 0 0 0 6.9 7c1 .5 1.9.8 2.6 1s1.6.1 2.2.1a4 4 0 0 0 2.5-1.7 3.2 3.2 0 0 0 .2-1.7c0-.2-.3-.3-.6-.4z"/>
    </svg>
  </span>
  <span style="display: flex; flex-direction: column;">
  <span>(505) 8690-7526</span>
  <small style= "font-size: 12px; color: #500">Disponible de  8 a.m.-6 p.m. (no disponible 1 p.m-2 p.m.)</small>
  <small style= "font-size: 12px; color: #FF0000">Atención de Lunes a Viernes</small>
</li>
<?php } ?>

<!-- Número 2 -->
<li class="nav-item" style="display: flex; align-items: center; gap: 10px; padding: 5px;">
  <span style="display: flex; gap: 5px;">
  <span style="width: 16px; height: 16px;"></span>
    <!-- WhatsApp -->
    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" 
         viewBox="0 0 32 32" fill="currentColor">
      <path d="M16 0a16 16 0 0 0-13.8 24.2L0 32l8-2.1A16 16 0 1 0 16 0zm0 29a13 13 0 0 1-6.6-1.8l-.5-.3-4.7 1.2 1.2-4.6-.3-.6A13 13 0 1 1 16 29zm7.5-9.4c-.4-.2-2.3-1.1-2.6-1.2s-.6-.2-.9.2-1.1 1.2-1.4 1.5-.5.3-.9.1a10.5 10.5 0 0 1-3.1-2 11.7 11.7 0 0 1-2-3c-.2-.4 0-.6.2-.8l.6-.8c.2-.3.3-.5.5-.8s.1-.6 0-.8-.8-2-1.1-2.8c-.3-.8-.6-.7-.9-.7h-.8a1.5 1.5 0 0 0-1 .5 4 4 0 0 0-1.3 3c.1 1 .4 2 1 3a18.3 18.3 0 0 0 6.9 7c1 .5 1.9.8 2.6 1s1.6.1 2.2.1a4 4 0 0 0 2.5-1.7 3.2 3.2 0 0 0 .2-1.7c0-.2-.3-.3-.6-.4z"/>
    </svg>
  </span>
  <span style="display: flex; flex-direction: column;">
  <span>(502) 4218-0844</span>
  <small style= "font-size: 12px; color: #500">Disponible de  8 a.m.-6 p.m. (no disponible 2 p.m-3 p.m.)</small>
  <small style= "font-size: 12px; color: #FF0000">Atención de Lunes a Viernes</small>
</li>




  <!--  
          <li class="nav-item">
            <a class="nav-link botonMenuPrincipal <?php echo $activar8 ?>" href="<?php echo get_permalink(245) ?>">
              <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-shopping-cart"><circle cx="9" cy="21" r="1"></circle><circle cx="20" cy="21" r="1"></circle><path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"></path></svg>
              LIQUIDACIÓN PUNTOS
            </a>
          </li> 
          -->
  <?php
  $idUsuario = get_current_user_id();
  $id_farmacia = get_user_meta($idUsuario, 'farmacia_liquidacion', true);
  if ($id_farmacia) {
  ?>
    <li style="    padding-top: 20px;    font-weight: 700;    border-bottom: solid 1px;    padding-bottom: 5px;">LIQUIDACIONES</li>
    <li class="nav-item">
      <a class="nav-link botonMenuPrincipal <?php echo $activar8 ?>" href="<?php echo get_permalink(204) ?>">
        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-shopping-cart">
          <circle cx="9" cy="21" r="1"></circle>
          <circle cx="20" cy="21" r="1"></circle>
          <path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"></path>
        </svg>
        Liquidación
      </a>
    </li>
    <li class="nav-item">
      <a class="nav-link botonMenuPrincipal <?php echo $activar9 ?>" href="<?php echo get_permalink(206) ?>">
        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-users">
          <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path>
          <circle cx="9" cy="7" r="4"></circle>
          <path d="M23 21v-2a4 4 0 0 0-3-3.87"></path>
          <path d="M16 3.13a4 4 0 0 1 0 7.75"></path>
        </svg>
        Historial liquidación
      </a>
    </li>
  <?php
  }
  ?>
</ul>
<div class="col-md-12">
  <!-- <img src="<?php bloginfo('template_directory'); ?>/images/image002.jpg" class="img-fluid" alt=""> -->
</div>