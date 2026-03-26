<?php 
/**
 * The template for displaying all single posts
 * Template Name: Gracias 2
 */
get_header();
	//Variables de los paises

  global $wpdb; 
    $id_dependiente=absint($_POST['id_dependiente']);
    $estatus_post=absint($_POST['estatus']);
    if($estatus_post==7){
      $estatus=1;
      $puntos=3;
    }elseif($estatus_post==1){
      $puntos=2;
      $estatus=2;
    }elseif($estatus_post==2){
      $puntos=1;
      $estatus=3;
    }else{
      $puntos=0;
      $estatus=4;
    }
    $total=0;
    if(absint($_POST['question1'])==1){
      $pre[1]=$puntos;
      $total=$total+$puntos;
    }else{
      $pre[1]=0;
    }
    if(absint($_POST['question2'])==2){
      $pre[2]=$puntos;
      $total=$total+$puntos;
    }else{
      $pre[2]=0;
    }
    if(absint($_POST['question3'])==3){
      $pre[3]=$puntos;
      $total=$total+$puntos;
    }else{
      $pre[3]=0;
    }
    if(absint($_POST['question4'])==1){
      $pre[4]=$puntos;
      $total=$total+$puntos;
    }else{
      $pre[4]=0;
    }
    if(absint($_POST['question5'])==2){
      $pre[5]=$puntos;
      $total=$total+$puntos;
    }else{
      $pre[5]=0;
    }
    if(absint($_POST['question6'])==1){
      $pre[6]=$puntos;
      $total=$total+$puntos;
    }else{
      $pre[6]=0;
    }
    if(absint($_POST['question7'])==4){
      $pre[7]=$puntos;
      $total=$total+$puntos;
    }else{
      $pre[7]=0;
    }
    if(absint($_POST['question8'])==2){
      $pre[8]=$puntos;
      $total=$total+$puntos;
    }else{
      $pre[8]=0;
    }
    if(absint($_POST['question9'])==2){
      $pre[9]=$puntos;
      $total=$total+$puntos;
    }else{
      $pre[9]=0;
    }
    if(absint($_POST['question10'])==1){
      $pre[10]=$puntos;
      $total=$total+$puntos;
    }else{
      $pre[10]=0;
    }
    if($estatus_post==7){
      $nombre_tabla='atulado_respuestas_dependientes';
      $dependiente=$wpdb->get_row($wpdb->prepare("
            SELECT * FROM ".$wpdb->prefix."$nombre_tabla  
            where id_dependiente LIKE %s AND id_curso=2 ",
            $id_dependiente
          ));
      if($dependiente){
        echo 'Tu registro ya fue guardado';
        exit();
      }
      $registro_compra=([
        'id_dependiente'=>			$id_dependiente,
        'id_curso'=>					  2,
        'p1'=>       				    $pre[1],
        'p2'=>       				    $pre[2],
        'p3'=>       				    $pre[3],
        'p4'=>       				    $pre[4],
        'p5'=>       				    $pre[5],
        'p6'=>       				    $pre[6],
        'p7'=>       				    $pre[7],
        'p8'=>       				    $pre[8],
        'p9'=>       				    $pre[9],
        'p10'=>       				  $pre[10],
        'estatus'=>          		$estatus,
        'fecha'=>						    current_time("Y-m-d h:i:s"),
      ]);
      //Formato
      $formato=array('%d','%d','%d','%d','%d','%d','%d','%d','%d','%d','%d','%d','%d','%s');
      $guardarBD=guardarBD($nombre_tabla, $registro_compra,$formato);
    }else{
      $nombre_tabla='atulado_respuestas_dependientes';
      $nombre_tabla=$wpdb->prefix."atulado_respuestas_dependientes";
      //Datos actualizar
      $actualizarCanje['estatus']=$estatus;
      foreach($pre as $key=>$p){
        if($p>0){
          $key='p'.$key;
          $actualizarCanje[$key]=$p;
          $formato[]='%d';
        }
        
      }
      $whereCanje=([
          'id_curso'=>                       2,
          'id_dependiente'=>                 $id_dependiente,
      ]);
      $formatoWhere=array('%d');
        
      $actualizarCanje=$wpdb->update($nombre_tabla,$actualizarCanje,$whereCanje,$formato,$formatoWhere);      
    }
    
    
?>
<div class="container thanks-container-all">
  <div class="row justify-content-center">
    <div class="col-lg-8 text-center">
      <img src="<?php echo get_template_directory_uri(); ?>/images/thanks.png" alt="Imagen de agradecimiento" class="thank-you-image">
      <h2 class="thank-you-heading">¡Gracias por completar el curso!</h2>
      <p class="thank-you-text">Esperamos que hayas disfrutado de este curso y hayas encontrado los contenidos útiles e informativos. No dudes en revisar cualquier parte del curso si lo necesitas o en inscribirte en nuestros otros cursos si deseas seguir aprendiendo.</p>
      <p>TOTAL DE PUNTOS ACUMULADOS: <?php echo $total?></php></p>
    </div>
  </div>
</div>

<?php get_footer(); ?>
