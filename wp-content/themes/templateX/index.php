<?php 
//get_header('v2'); 
get_header();

/*
$farmacia1[]=array('farmavalue_ni_1','jcamacho@fvalue.biz','Farma Value #1 Camino de Oriente','FarmaValue2021');
$farmacia1[]=array('farmavalue_ni_2','msanchez@fvalue.biz ','Farma Value #2 Plaza España','FarmaValue2021');
$farmacia1[]=array('farmavalue_ni_3','apineda@fvalue.biz','Farma Value #3 Bello Horizonte','FarmaValue2021');
$farmacia1[]=array('farmavalue_ni_4','jgaray@fvalue.biz','Fama Value # 4 Leon','FarmaValue2021');
$farmacia1[]=array('farmavalue_ni_5','jnarvaez@fvalue.biz ','Farma Value #5 Altamira','FarmaValue2021');
$farmacia1[]=array('farmavalue_ni_6','csilva@fvalue.biz ','Farma Value #6 Linda Vista','FarmaValue2021');
$farmacia1[]=array('farmavalue_ni_7','jgaitan@fvalue.biz ','Farma Value #7 Ciudad Sandino','FarmaValue2021');
$farmacia1[]=array('farmavalue_ni_8','mmorazan@fvalue.biz','Farma Value #8 Esteli','FarmaValue2021');
$farmacia1[]=array('farmavalue_ni_9','gortiz@fvalue.biz','Farma Value #9 Masaya','FarmaValue2021');
$farmacia1[]=array('farmavalue_ni_10','fortiz@fvalue.biz','Farma Value # 10 Chinandega','FarmaValue2021');
$farmacia1[]=array('farmavalue_ni_11','mmoncada@fvalue.biz','Farma Value #11 Granada','FarmaValue2021');
$farmacia1[]=array('farmavalue_ni_12','kcedeno@fvalue.biz ','Farma Value # 12 Metrocentro','FarmaValue2021');
$farmacia1[]=array('farmavalue_ni_13','eflores@fvalue.biz ','Farma Value #13 Las Brisas','FarmaValue2021');
$farmacia1[]=array('farmavalue_ni_14','alopez@fvalue.biz ','Farma Value # 14 Matagalpa','FarmaValue2021');
$farmacia1[]=array('farmavalue_ni_15','jsaborio@fvalue.biz ','Farma Value# 15 Chinandega 3','FarmaValue2021');
$farmacia1[]=array('farmavalue_ni_16','rcuadra@fvalue.biz ','Farma Value# 16 Rubenia','FarmaValue2021');
$farmacia1[]=array('farmavalue_ni_17','ybaez@fvalue.biz','Farma Value# 17 Logix Plaza carretera norte','FarmaValue2021');
$farmacia1[]=array('farmavalue_ni_18','balfaro@fvalue.biz','Farma Value# 18 Chontales','FarmaValue2021');
$farmacia1[]=array('farmavalue_ni_19','gespinoza@fvalue.biz ','Farma Value# 19 Esteli 2','FarmaValue2021');
$farmacia1[]=array('farmavalue_ni_20','jcano@fvalue.biz ','Farma Value# 20 Leon 2','FarmaValue2021');
$farmacia1[]=array('farmavalue_ni_21','jlopez@fvalue.biz ','Farma Value# 21 Chinandega 2','FarmaValue2021');
$farmacia1[]=array('farmavalue_ni_22','laviles@fvalue.biz','Farma Value# 22 Rivas','FarmaValue2021');
$farmacia1[]=array('farmavalue_ni_23','wmartinez@fvalue.biz ','Farma Value# 23 Boaco','FarmaValue2021');



foreach($farmacia1 as $farmacia){
	$user_id=wp_create_user($farmacia[0], $farmacia[3], $farmacia[1] );
	if($user_id){
		add_user_meta( $user_id, 'id_farmacia', 408);
		add_user_meta( $user_id, 'id_pais', 4);
		update_user_meta($user_id, 'show_admin_bar_front', 'false');
		$u = new WP_User( $user_id );
		global $wpdb;
		$u->remove_role( 'subscriber' );
		// Add role
		$u->add_role( 'dependiente' );

		//Actualizar
		$usuario=([
			'display_name'=>					$farmacia[2]
		]);
		//Where
		$condicion=([
			'ID'=>						$user_id
		]);
		$formato=array( 
				'%s'
			);
		$formatoWhere=array( '%d' );
		actualizarBaseDatos('users',$usuario,$formato,$condicion,$formatoWhere);		

	}else{
		var_dump($farmacia);
	}
}
*/

/******************************************************************************************/
global $wpdb;

// $registros[] = array(1007794,'3020206964','2022-07-10',2,10201,'2022-07-10',1,28,16095);

// $registros[]=array(1007803,'2647222','2022-07-01',1,10205,'2022-07-01',1,2,11064);
// $compras[]=array(1008179,'2648402','2022-07-03',1,17,15516);



$tablaCompras = $wpdb->prefix.'atulado_canje';
$tablaCanjes = $wpdb->prefix.'atulado_canjes_admin';

$modoIngreso = 1;

foreach ($registros as $canje) {

		$autCompra=$wpdb->get_row("SELECT * FROM $tablaCompras WHERE id = $canje[0]");
	
		if($autCompra->id){
			echo "Autorizacion Ya esta registrada: $canje[0]" . "<br>";
		}else{
	
		if($modoIngreso==1){

			// $autorizacion=$canje[0];
			$no_factura=$canje[1];
			$fecha_autorizacion=$canje[2];
			$cantidad_compra=$canje[3];
			$autorizacion_canje=$canje[4];
			$fecha_canje=$canje[5];
			$cantidad_canje=$canje[6];
			$producto=$canje[7];
			$id_paciente=$canje[8];

			$ingresoCompra=([
			  'id'=>       			$autorizacion,
			  'id_dependiente'=>       2504,
			  'id_paciente'=>       $id_paciente,
			  'serie_factura'=>       '',
			  'no_factura'=>	$no_factura,
			  'cantidad'=>         	$cantidad_compra,
			  'id_producto'=>    	$producto,
			  'fecha'=>   		$fecha_autorizacion,
			  'activo'=>   		1,
			  'cantidades_utilizadas'=>   		$cantidad_compra,
			  'anulacion'=>   		'',
			  'id_usuario_anulacion'=>   		0,
			  'farmacia_atulado'=>   		0
			]);
			//Formato
			$formato1=array('%d','%d','%d','%s','%s','%d','%d','%s','%d','%d','%s','%d','%d');
			//Guardar
			$guardarCompra=$wpdb->insert($tablaCompras,$ingresoCompra,$formato1);


			$autCanje=$wpdb->get_row("SELECT * FROM ".$wpdb->prefix."atulado_canjes_admin WHERE id = $autorizacion_canje");
	
			if($autCanje->id){
				echo "Autorizacion de canje ya esta registrada: $autorizacion_canje" . "<br>";
			}else{
				$ingresoCanje=([
					'id'=>       			$autorizacion_canje,
					'id_paciente'=>       $id_paciente,
					'id_producto'=>       $producto,
					'no_facturas'=>       $no_factura,
					'cantidad_canjes'=>	$cantidad_canje,
					'fecha'=>         	$fecha_canje,
					'inactivo'=>         	0,
					'id_farmacia'=>    	2504,
					'liquidado'=>   		0,
					'id_lote'=>   		0
				  ]);
				  //Formato
				  $formato=array('%d','%d','%d','%s','%d','%s','%d','%d','%d','%d');
				  //Guardar
									  
				  $guardarCanje=$wpdb->insert($tablaCanjes,$ingresoCanje,$formato);
			}
		}else{
				$autorizacion=$canje[0];
				$no_factura=$canje[1];
				$fecha_autorizacion=$canje[2];
				$cantidad_compra=$canje[3];
				$producto=$canje[4];
				$id_paciente=$canje[5];
	
				$ingresoCompra=([
				  'id'=>       			$autorizacion,
				  'id_dependiente'=>       2473,
				  'id_paciente'=>       $id_paciente,
				  'serie_factura'=>       '',
				  'no_factura'=>	$no_factura,
				  'cantidad'=>         	$cantidad_compra,
				  'id_producto'=>    	$producto,
				  'fecha'=>   		$fecha_autorizacion,
				  'activo'=>   		0,
				  'cantidades_utilizadas'=>   		0,
				  'anulacion'=>   		'',
				  'id_usuario_anulacion'=>   		0,
				  'farmacia_atulado'=>   		0
				]);
				//Formato
				$formato1=array('%d','%d','%d','%s','%s','%d','%d','%s','%d','%d','%s','%d','%d');
				//Guardar
									
				$guardarCompra=$wpdb->insert($tablaCompras,$ingresoCompra,$formato1);
			}			
				
		}
}

?>
<main id="contenedor_principal">
	<section id="" class="container">
		<div class="row">
			<div class="col-md-4 infoHome1">
				<div class="row">
					<h1 class="grande w-100"><?php the_title() ?></h1>
          <div class="lineaVertical"></div>					
				</div>
			</div>
			<div class="col-md-8 infoInternaTitulo">
				<div class="row">
          			<p class="especialParrafo">..Atulado es un programa de apoyo al paciente, que le ayuda económicamente compartiendo el costo de su tratamiento.  Nuestro objetivo es que usted mejore su salud y aumente significativamente su calidad de vida.</p>
				</div>
			</div>
		</div>
	</section>
</main>

<?php get_footer(); ?>
