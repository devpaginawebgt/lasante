<?php 
  $paginaID = get_the_ID();
  switch ($paginaID) {
    case 123:
      //Panel anular
      $activar1='active';
      break;
    case 127:
      //Panel anular
      $activar2='active';
      break;
    case 125:
        //Panel anular
        $activar3='active';
        break;
  }
?>    
        <ul class="nav flex-column">
          <li class="nav-item">
            <a class="nav-link botonMenuPrincipal <?php echo $activar1 ?>" href="<?php echo get_permalink(123) ?>">
              <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-home"><path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"></path><polyline points="9 22 9 12 15 12 15 22"></polyline></svg> 
              Dashboard <span class="sr-only">(current)</span>
            </a>
          </li>
          <li class="nav-item">
            <a class="nav-link botonMenuPrincipal <?php echo $activar2 ?>" href="<?php echo get_permalink(127) ?>">
              <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-bar-chart-2"><line x1="18" y1="20" x2="18" y2="10"></line><line x1="12" y1="20" x2="12" y2="4"></line><line x1="6" y1="20" x2="6" y2="14"></line></svg>
              Registro de Facturas
            </a>
          </li>
          <li class="nav-item">
            <a class="nav-link botonMenuPrincipal <?php echo $activar3 ?>" href="<?php echo get_permalink(125) ?>">
              <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-bar-chart-2"><line x1="18" y1="20" x2="18" y2="10"></line><line x1="12" y1="20" x2="12" y2="4"></line><line x1="6" y1="20" x2="6" y2="14"></line></svg>
              Regristro de Canjes
            </a>
          </li>
        </ul>
