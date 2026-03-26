<?php 
  global $wpdb; 
    $user = new WP_User(get_current_user_id());
  $userId=$user->ID;
   $idPais=get_user_meta($userId, 'id_pais',true);
  if($idPais==1){
    $tipoDocumento="DPI";
    $whereProductos="guatemala=1";
  }elseif ($idPais==2) {
    $tipoDocumento="CÉDULA";
    $whereProductos="honduras=2";
  }
  $productos=$wpdb->get_results("SELECT * FROM ".$wpdb->prefix."atulado_productos WHERE $whereProductos ORDER BY nombre ASC");


  $userRole=$user->roles[0];
  if($userRole!='dependiente'){
    die('Falta de permisos');
  }
  $userName=$user->display_name;

  $manuales = [
    3 => get_template_directory_uri().'/images/Instructivo Dependiente PA - La Santé.pdf',
    4 => get_template_directory_uri().'/images/Instructivo Dependiente NI - La Santé.pdf',
    5 => get_template_directory_uri().'/images/Instructivo Dependiente CR - La Santé.pdf',
  ];

  $urlManual = $manuales[$idPais] ?? null;
?>    

<h1 class="primero">Ayuda</h1>
<?php 
  if($idPais == 4) {
?>
<p>Puedes llamarnos o escribirnos(WhatsApp) al:</p>
<p><b>Contacto NI</b></p>
<p>Nicaragua: +505 8690-7526 </p>
<p>**Disponible de Lunes a Viernes de 8 a.m. a 6 p.m. (No disponible de 1 p.m. a 2 p.m.)</p>
<br>
<?php } ?>
<p><b>Contacto GT</b></p>
<p>Guatemala: +502 4218-0844 </p>
<p>**Disponible de Lunes a Viernes de 8 a.m. a 6 p.m. (No disponible de 2 p.m. a 3 p.m.)</p>
<p><b>Nota:</b> Contacto GT solo por WhatsApp</p> <br>

<?php if (!empty($urlManual)) : ?>
  <a
      href="<?php echo $urlManual ?>"
      class="btn btn-primary my-4"
      target="_blank"
  >
    Manual de uso de plataforma Más Salud
  </a>
<?php endif; ?>