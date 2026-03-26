<?php 
  $paginaID = get_the_ID();

  switch ($paginaID) {
    case 64:
      //Panel dashboard
      $activar1='active';
      break;
    case 66:
      //Panel nuevo Canje
      $activar2='active';
      break;
    case 69:
      //Panel restricciones
      $activar3='active';
      break;
    case 71:
      //Panel pacientes
      $activar4='active';
      break;
    case 77:
      //Panel anular
      $activar5='active';
      break;
    case 93:
      //Panel anular
      $activar6='active';
      break;
    case 95:
      //Panel anular
      $activar7='active';
      break;
    case 97:
      //Panel anular
      $activar8='active';
      break;
    case 117:
        //Panel anular
        $activar9='active';
        break;
    case 129:
        //Panel anular
        $activar10='active';
        break;
    case 163:
        //Panel anular
        $activar11='active';
        break;
    case 165:
        //Panel anular
        $activar12='active';
        break;
    case 179:
        //Panel anular
        $activar13='active';
        break;
    case 177:
        //Panel anular
        $activar14='active';
        break;
    case 183:
        //Panel anular
        $activar15='active';
        break;
    case 198:
        //Panel anular
        $activar16='active';
        break;
    case 232:
        //Panel anular
        $activar17='active';
        break;
    case 267:
        //Panel anular
        $activar18='active';
        break;
    case 315:
        //Panel anular
        $activar19='active';
        break;
    case 198:
        //Panel anular
        $activar20='active';
        break;
    case 319:
        //Panel anular
        $activar21='active';
        break;
    case 345:
        //Panel anular
        $activar22='active';
        break;
    case 622:
        //Panel anular
        $activar23='active';
        break;
    case 624:
        //Panel anular
        $activar24='active';
        break;
    case 626:
        //Panel anular
        $activar25='active';
        break;
    default:
      //Dashboard
      $activar1='active';
      break;
  }
?>    
        <ul class="nav flex-column">
          <li class="nav-item">
            <a class="nav-link botonMenuPrincipal <?php echo $activar1 ?>" href="<?php echo get_permalink(64) ?>">
              <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-home"><path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"></path><polyline points="9 22 9 12 15 12 15 22"></polyline></svg> 
              Dashboard <span class="sr-only">(current)</span>
            </a>
          </li>
          <li class="nav-item">
            <a class="nav-link botonMenuPrincipal <?php echo $activar9 ?>" href="<?php echo get_permalink(117) ?>">
              <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-bar-chart-2"><line x1="18" y1="20" x2="18" y2="10"></line><line x1="12" y1="20" x2="12" y2="4"></line><line x1="6" y1="20" x2="6" y2="14"></line></svg>
              Reportes de Farmacias
            </a>
          </li>
          <li class="nav-item">
            <a class="nav-link botonMenuPrincipal <?php echo $activar22 ?>" href="<?php echo get_permalink(345) ?>">
              <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-bar-chart-2"><line x1="18" y1="20" x2="18" y2="10"></line><line x1="12" y1="20" x2="12" y2="4"></line><line x1="6" y1="20" x2="6" y2="14"></line></svg>
              Buscar paciente
            </a>
          </li>

          <?php
            $user = new WP_User(get_current_user_id());
            $userId=$user->ID;
      
            switch (get_current_user_id()) {
            case '3': //nicaragua
                ?>
              
                <li class="nav-item">
                  <a class="nav-link botonMenuPrincipal <?php echo $activar17 ?>" href="<?php echo get_permalink(232) ?>">
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-bar-chart-2"><line x1="18" y1="20" x2="18" y2="10"></line><line x1="12" y1="20" x2="12" y2="4"></line><line x1="6" y1="20" x2="6" y2="14"></line></svg>
                    Registro de Facturas NI
                  </a>
                </li>
                <li class="nav-item tituloEspecial">PRODUCTOS</li> 
                <li class="nav-item">
                  <a class="nav-link botonMenuPrincipal <?php echo $activar23 ?>" href="<?php echo get_permalink(622) ?>">
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-bar-chart-2"><line x1="18" y1="20" x2="18" y2="10"></line><line x1="12" y1="20" x2="12" y2="4"></line><line x1="6" y1="20" x2="6" y2="14"></line></svg>
                    Productos Activos
                  </a>
                </li>
                <li class="nav-item tituloEspecial">CANJES</li>
                <li class="nav-item">
                  <a class="nav-link botonMenuPrincipal <?php echo $activar13 ?>" href="<?php echo get_permalink(179) ?>">
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-bar-chart-2"><line x1="18" y1="20" x2="18" y2="10"></line><line x1="12" y1="20" x2="12" y2="4"></line><line x1="6" y1="20" x2="6" y2="14"></line></svg>
                    Registro de Canjes NI
                  </a>
                </li>
                <?php 
                break;
              case '2482': //nicaguagua
                ?>
              
                <li class="nav-item">
                  <a class="nav-link botonMenuPrincipal <?php echo $activar17 ?>" href="<?php echo get_permalink(232) ?>">
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-bar-chart-2"><line x1="18" y1="20" x2="18" y2="10"></line><line x1="12" y1="20" x2="12" y2="4"></line><line x1="6" y1="20" x2="6" y2="14"></line></svg>
                    Registro de Facturas NI
                  </a>
                </li>
                <li class="nav-item tituloEspecial">CANJES</li> 
                <li class="nav-item">
                  <a class="nav-link botonMenuPrincipal <?php echo $activar13 ?>" href="<?php echo get_permalink(179) ?>">
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-bar-chart-2"><line x1="18" y1="20" x2="18" y2="10"></line><line x1="12" y1="20" x2="12" y2="4"></line><line x1="6" y1="20" x2="6" y2="14"></line></svg>
                    Registro de Canjes NI
                  </a>
                </li>
                <li class="nav-item tituloEspecial">PRODUCTOS</li> 
                <li class="nav-item">
                  <a class="nav-link botonMenuPrincipal <?php echo $activar23 ?>" href="<?php echo get_permalink(622) ?>">
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-bar-chart-2"><line x1="18" y1="20" x2="18" y2="10"></line><line x1="12" y1="20" x2="12" y2="4"></line><line x1="6" y1="20" x2="6" y2="14"></line></svg>
                    Productos Activos
                  </a>
                </li>
                <li class="nav-item tituloEspecial">LIQUIDACIONES</li>
                <li class="nav-item">
                  <a class="nav-link botonMenuPrincipal <?php echo $activar15 ?>" href="<?php echo get_permalink(183) ?>">
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-bar-chart-2"><line x1="18" y1="20" x2="18" y2="10"></line><line x1="12" y1="20" x2="12" y2="4"></line><line x1="6" y1="20" x2="6" y2="14"></line></svg>
                    Liquidaciones
                  </a>
                </li>
                <?php 
                break;
              case '2776': //panama
                ?>
                <li class="nav-item">
                  <a class="nav-link botonMenuPrincipal <?php echo $activar19 ?>" href="<?php echo get_permalink(315) ?>">
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-bar-chart-2"><line x1="18" y1="20" x2="18" y2="10"></line><line x1="12" y1="20" x2="12" y2="4"></line><line x1="6" y1="20" x2="6" y2="14"></line></svg>
                    Registro de Facturas PA
                  </a>
                </li>
                <li class="nav-item">
                  <a class="nav-link botonMenuPrincipal <?php echo $activar20 ?>" href="<?php echo get_permalink(198) ?>">
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-bar-chart-2"><line x1="18" y1="20" x2="18" y2="10"></line><line x1="12" y1="20" x2="12" y2="4"></line><line x1="6" y1="20" x2="6" y2="14"></line></svg>
                    Registro de Canjes PA
                  </a>
                </li>
                <li class="nav-item tituloEspecial">PRODUCTOS</li> 
                <li class="nav-item">
                  <a class="nav-link botonMenuPrincipal <?php echo $activar24 ?>" href="<?php echo get_permalink(624) ?>">
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-bar-chart-2"><line x1="18" y1="20" x2="18" y2="10"></line><line x1="12" y1="20" x2="12" y2="4"></line><line x1="6" y1="20" x2="6" y2="14"></line></svg>
                    Productos Activos
                  </a>
                </li>
                <li class="nav-item tituloEspecial">LIQUIDACIONES</li>
                <li class="nav-item">
                  <a class="nav-link botonMenuPrincipal <?php echo $activar21 ?>" href="<?php echo get_permalink(319) ?>">
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-bar-chart-2"><line x1="18" y1="20" x2="18" y2="10"></line><line x1="12" y1="20" x2="12" y2="4"></line><line x1="6" y1="20" x2="6" y2="14"></line></svg>
                    Liquidaciones PA
                  </a>
                </li>
                <?php
                break;
              case '2360': //costa rica
                ?>
                <li class="nav-item">
                  <a class="nav-link botonMenuPrincipal <?php echo $activar14 ?>" href="<?php echo get_permalink(317) ?>">
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-bar-chart-2"><line x1="18" y1="20" x2="18" y2="10"></line><line x1="12" y1="20" x2="12" y2="4"></line><line x1="6" y1="20" x2="6" y2="14"></line></svg>
                    Registro de Facturas CR
                  </a>
                </li>
                <li class="nav-item">
                  <a class="nav-link botonMenuPrincipal <?php echo $activar14 ?>" href="<?php echo get_permalink(177) ?>">
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-bar-chart-2"><line x1="18" y1="20" x2="18" y2="10"></line><line x1="12" y1="20" x2="12" y2="4"></line><line x1="6" y1="20" x2="6" y2="14"></line></svg>
                    Registro de Canjes CR
                  </a>
                </li>
                <li class="nav-item tituloEspecial">PRODUCTOS</li> 
                <li class="nav-item">
                  <a class="nav-link botonMenuPrincipal <?php echo $activar25 ?>" href="<?php echo get_permalink(626) ?>">
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-bar-chart-2"><line x1="18" y1="20" x2="18" y2="10"></line><line x1="12" y1="20" x2="12" y2="4"></line><line x1="6" y1="20" x2="6" y2="14"></line></svg>
                    Productos Activos
                  </a>
                </li>
                <?php
                break;
              
              default:
                echo '';
                break;
            }
          ?>

        </ul>
