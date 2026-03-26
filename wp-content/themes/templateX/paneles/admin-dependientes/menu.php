<?php 
  $paginaID = get_the_ID();
  switch ($paginaID) {
    case 101:
      //Panel dashboard
      $activar1='active';
      break;
    case 103:
      //Panel nuevo Canje
      $activar2='active';
      break;
    case 110:
      //Panel nuevo Canje
      $activar3='active';
      break;
    case 136:
      //Panel nuevo Canje
      $activar4='active';
      break;
    case 192:
      //Panel nuevo Canje
      $activar5='active';
      break;
      case 372:
        //Panel nuevo Canje
        $activar6='active';
        break;
    default:
      //Dashboard
      $activar1='active';
      break;
  }
?>    
        <ul class="nav flex-column">
          <li class="nav-item">
            <a class="nav-link botonMenuPrincipal <?php echo $activar1 ?>" href="<?php echo get_permalink(101) ?>">
              <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-home"><path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"></path><polyline points="9 22 9 12 15 12 15 22"></polyline></svg> 
              Dashboard <span class="sr-only">(current)</span>
            </a>
          </li>
          <li class="nav-item">
            <a class="nav-link botonMenuPrincipal <?php echo $activar6 ?>" href="<?php echo get_permalink(372) ?>">
              <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-bar-chart-2"><line x1="18" y1="20" x2="18" y2="10"></line><line x1="12" y1="20" x2="12" y2="4"></line><line x1="6" y1="20" x2="6" y2="14"></line></svg>
              Buscar Paciente
            </a>
          </li>
          <li class="nav-item">
            <a class="nav-link botonMenuPrincipal <?php echo $activar3 ?>" href="<?php echo get_permalink(110) ?>">
              <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-bar-chart-2"><line x1="18" y1="20" x2="18" y2="10"></line><line x1="12" y1="20" x2="12" y2="4"></line><line x1="6" y1="20" x2="6" y2="14"></line></svg>
              Registro de facturas
            </a>
          </li>
          <li class="nav-item">
            <a class="nav-link botonMenuPrincipal <?php echo $activar2 ?>" href="<?php echo get_permalink(103) ?>">
              <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-bar-chart-2"><line x1="18" y1="20" x2="18" y2="10"></line><line x1="12" y1="20" x2="12" y2="4"></line><line x1="6" y1="20" x2="6" y2="14"></line></svg>
              Registro de Canjes
            </a>
          </li>
          <li class="nav-item">
            <a class="nav-link botonMenuPrincipal <?php echo $activar4 ?>" href="<?php echo get_permalink(136) ?>">
              <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-bar-chart-2"><line x1="18" y1="20" x2="18" y2="10"></line><line x1="12" y1="20" x2="12" y2="4"></line><line x1="6" y1="20" x2="6" y2="14"></line></svg>
              Liquidar
            </a>
          </li>
          <li class="nav-item">
            <a class="nav-link botonMenuPrincipal <?php echo $activar5 ?>" href="<?php echo get_permalink(192) ?>">
              <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-bar-chart-2"><line x1="18" y1="20" x2="18" y2="10"></line><line x1="12" y1="20" x2="12" y2="4"></line><line x1="6" y1="20" x2="6" y2="14"></line></svg>
              Historial Liquidaciones
            </a>
          </li>
        </ul>
 