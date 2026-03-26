<?php 
  /**
   * The template for displaying all single posts
   * Template Name: Registro Factura
   */
  get_header();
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
  }elseif ($idPais==3) {
    $tipoDocumento="CIP";
    $whereProductos="panama=3";
  }elseif ($idPais==4) {
    $tipoDocumento="CÉDULA";
    $whereProductos="nicaragua=4";
  }elseif ($idPais==5) {
    $tipoDocumento="CÉDULA (ID 9 dígitos)";
    $whereProductos="costarica=5";
  }else{
	$tipoDocumento="DPI";
  	$whereProductos="guatemala=1";
  }
  $productos=$wpdb->get_results("SELECT * FROM ".$wpdb->prefix."atulado_productos WHERE $whereProductos ORDER BY nombre ASC");


  $userRole=$user->roles[0];
  
  $userName=$user->display_name;

  if($_SESSION['productos_ingresados'] || $_SESSION['mensaje_error']){
    $productos_registrados=$_SESSION['productos_ingresados'];
    $mensaje_error=$_SESSION['mensaje_error'];
    if($mensaje_error){
?>
  <div style="text-align: center;" class="alert alert-danger" role="alert">
    <h1>Registro de compra <strong>Incorrecta</strong></h1>
    <p><?php echo $mensaje_error;?></p>
  </div>
<?php
    }else{
      ?>
      <div style="text-align: center;" class="alert alert-success" role="alert">
        <h1>Registro de compra correcta</h1>
        <p>Se registraron correctamente los productos al Programa MÁS SALUD</p>
        <ul id='listaProductos' class="listaProductos">
        <?php  
          foreach($productos_registrados as $producto){
            $status=$producto['status'];
            $idProducto=$producto['producto']-1;
            if($producto['code']==200){
              $icono='<i class="fas fa-check-circle"></i>';
            }else{
              $icono='<i class="fas fa-exclamation-triangle"></i>';
            }
        ?>
          <li><?php echo $icono.' No. Transcción: '.$producto['autorizacion'].' - '.$productos[$idProducto]->nombre.' ('.$producto['status'].')'; ?></li>
        <?php 
          }   
        ?>  
        </ul>

      </div>
      <?php
  }
}
?>    
<div class="container">
  <br><br>
<h1 class="primero">Datos del afiliado</h1>
<p>Ingresa los datos del afiliado su <?php echo $tipoDocumento;?> o Pasaporte, nombre, número de factura de la compra y la fecha de la factura.</p>
<!-- Alerta -->
<!-- fin alerta -->
<form id="formularioRegistroCompra" method="POST" action="<?php echo esc_url(admin_url('admin-post.php')) ?>" autocomplete="off">
  <?php wp_nonce_field(get_permalink()); ?>
  <input type="hidden" name="action" value="a_ingresar_compra">
  <input type="hidden" name="post" value="a_ingresar_compra">
  <div class="form-row">
      <div class="form-group col-xs-3">
        <label for="nombreAfiliado">Fecha</label>
        <input type="text" class="form-control" name="datepicker" id="datepicker">
      </div>
        <?php 
  if($userId==749){
  ?>
      <div class="form-group col-xs-3">
        <label for="nombreAfiliado">Farmacia</label>
        <input type="text" class="form-control" name="farmacia_lafage" id="farmacia_lafage">
      </div>
  <?php 
  }else{
    ?>
    <input type="hidden" name="farmacia_lafage" value="0">
    <?php 
  }
  ?>
  </div>

  <div class="form-row">
    <div class="form-group col-md-1">
      <label for="codigoFarmacia">Código</label>
      <input type="number" class="form-control" id="codigoFarmacia" name="idDependiente" value="99779" readonly>
    </div>
    <div class="form-group col-md-3">
      <label for="dpi"><?php echo $tipoDocumento;?> o Pasaporte</label>
      <input type="text" class="form-control" id="dpi" name="dpi" placeholder="Ingrese <?php echo $tipoDocumento;?> o Pasaporte" required>
      <div class="invalid-feedback">
        'Verifique que no posee espacios en blanco o guiones, de lo contrario hay que registrar al paciente.'
      </div>
    </div>
    <div class="form-group col-md-3">
      <label for="nombreAfiliado">Nombre del afiliado</label>
      <input type="text" class="form-control" id="nombreAfiliado" placeholder="Nombre del afiliado" readonly>
    </div>
    <div class="form-group col">
      <label for="nombreAfiliado">Número Factura</label>
      <div style="display: flex; flex-wrap: wrap;">
      <input style="flex: 0 0 20%;" type="text" class="form-control col-xs-2" id="serieFactura" name="serieFactura" placeholder="Serie">
      <input style="flex: 0 0 80%;" type="text" class="form-control col-xs-6" id="numeroFactura" name="numeroFactura" minlength="3" placeholder="Número de factura" required>
      </div>
    </div>
	<div class="custom-file">
	<label id="casillaFileName" class="custom-file-label" >Examinar...</label>
	<input type="file" class="custom-file-input" id="customFile">
	
	</div>
  </div>

  <h1>Ingreso de nueva compra</h1>
  <p>Debes ingresar mínimo un producto</p>
  <div class="form-row">
    <div class="form-group col-xs-1">
      <label for="codigoFarmacia">Cantidad</label>
      <select id="inputProducto" class="form-control custom-select custom-select-lg">
          <option class="opcionDefault" value="" selected>Cajas</option>
          <?php 
          //Seleccionar departamentos por el primer pais
            for ($i=1; $i < 17; $i++) { 
          ?>
            <option value="<?php echo $i; ?>"><?php echo $i; ?></option>
          <?php  
            } 
          ?>
      </select>
    </div>
    <div class="form-group col">
      <label for="dpi">Producto</label>
        <select id="inputProductoInfo" class="form-control custom-select custom-select-lg" >
          <option class="opcionDefault" selected value="">Seleccione el medicamento</option>
        <?php 
          //Seleccionar departamentos por el primer pais
          foreach ($productos as $producto) {                  
        ?>
            <option value="<?php echo $producto->id; ?>"><?php echo $producto->nombre; ?></option>
        <?php  
          } 
        ?>
        </select>
    </div>
    <div class="form-group col" style="display: flex; flex-direction: column;">
      <label for="" style="height: 22px">&#32;</label>
      <button id="botonAgregarProducto" class="btn btn-primary form-control" style="width: 100px;">Agregar</button>
    </div>
  </div>
  <h1>Registro de compra</h1>
  <table class="table">
    <thead class="table-primary">
      <tr>
        <th scope="col">#</th>
        <th scope="col">Cantidad</th>
        <th scope="col">Productos</th>
        <th scope="col">Acción</th>
      </tr>
    </thead>
    <tbody id="tablaRegistroProductos">
      <tr>
        <th scope="row" colspan="4" class="tablaIngresoMinimo">Debe registrar mínimo una compra.</th>
      </tr>
    </tbody>
  </table>

  <button type="submit" class="btn btn-primary enviarFormulario">
    Registrar la Compra
  </button>
  <br/>
  <br>
</form>
</div>
<script>
  (function($) {
	var contadoId=1;
	var okDPI=false;
	function verificarOkDPI($id,$status){
		if($status){
			$($id).removeClass('is-invalid');
			$($id).addClass('is-valid');			
		}else{
			$($id).removeClass('is-valid');
			$($id).addClass('is-invalid');
		}
		
	}
	function alertaMensaje($mensaje){
		$('#alertaFormulario').empty();

		$('#alertaFormulario').show(100).append($mensaje);
		setTimeout(function(){
			$('#alertaFormulario').hide(300);
		}, 5000);
		return true;
	}
	function eliminarProducto(idEliminar){
		$('#t'+idEliminar).remove();
	}
	function agregarTablaProductos($html){
		$('#tablaRegistroProductos').append($html);
	}
	function resetSelect(){
		$('#inputProductoInfo option:eq(0)').prop('selected', true);
		$('#inputProducto option:eq(0)').prop('selected', true);
	}

	function actualizarTabla(){ 
		var i=1;
		$('.contenedorI').each(function(){
			$(this).attr('id','t'+i);
			$(this).find('.contadorI').html(i);
			$(this).find('button').attr('id-eliminar',i);
			
			i++;
		})
	}
	//Fecha
	jQuery(document).ready(function($) {
        $("#datepicker").datepicker().datepicker("setDate", new Date());
    });
	//Verificacion de formulario
	$(".enviarFormulario").on("click", function() {
		$('form').addClass('was-validated');
		verificarOkDPI('#dpi',okDPI);
	});
	//Verificacion DPI o Pasaporte
	$("#dpi").focusout(function(e){
    console.log('Entro');
		e.preventDefault();
		var dpi=$(this).val();
		
		if(dpi.length>0){
			$('button[type="submit"]').find('span').removeClass('ocultarCargando');
			$('button[type="submit"]').attr('disabled','disabled');
			var form={
				action: 			'a_panel_farmaceutico',
				procedimiento: 		'verificar_dpi',//Buscar paciente
				nonce: 				$('#_wpnonce').val(),
				dpi: 				dpi
			};
			$.post(atulado_obj.ajax_url,form).always(function(data){
				if(data.mensaje){
					okDPI=false;
					verificarOkDPI('#dpi',okDPI);
					alertaMensaje(data.mensaje);
					$('#idUsuario').each(function(){
						$(this).remove();
					})
					
				}else{
					okDPI=true;
					verificarOkDPI('#dpi',okDPI);
					$('#nombreAfiliado').val(data.nombre+' '+data.apellido);
					$('#idUsuario').each(function(){
						$(this).remove();
					})
					var html='<input type="hidden" name="idUsuario" id="idUsuario" class="form-control" type="text" value="'+data.id+'" >';	
					$('form').append(html);			
				}
				$('button[type="submit"]').find('span').addClass('ocultarCargando');
				$('button[type="submit"]').removeAttr('disabled');
				
			});
		}
	})
	//Anular factura producto
	$(document).on('click','.anularFactura', function(e){
		var anulacion = prompt("Ingrese el motivo de cancelación de la factura");
		
		if (anulacion != null && anulacion.length>0) {
			var id_factura=$(this).attr('id-anular');
			console.log(id_factura);
			var form={
				action: 			'a_panel_farmaceutico',
				procedimiento: 		'anularFactura',//Buscar paciente
				nonce: 				$('#_wpnonce').val(),
				id_post: 			atulado_obj.info_post,
				id_anular: 			id_factura,
				mensaje_anular:		anulacion
			};
			
			$.post(atulado_obj.ajax_url,form).always(function(data){
				if(data.mensaje){
					alert(data.mensaje);
					location.href=atulado_obj.page_redirect;
				}else{
					alert('Error en la anulación de la factura.');
				}
				
			});
		}else{
			alert('Debe ingresar el motivo de la cancelación');
		}
	})
	//Eliminar producto
	$(document).on('click','.botonEliminar', function(e){
		var idEliminar=$(this).attr('id-eliminar');
		eliminarProducto(idEliminar);
		contadoId--;
		if(contadoId==1){
			$('#tablaRegistroProductos').empty();
			var html='<tr>';
			html+='<th scope="row" colspan="4" class="tablaIngresoMinimo">Debe registrar mínimo una compra.</th>';
			html+='</tr>';
			agregarTablaProductos(html);
		}else{
			actualizarTabla();
		}
	})
	//Agregar producto
	$('#botonAgregarProducto').on("click", function(e) {
		e.preventDefault();
		var $cantidad=$('#inputProducto').val();
		var $producto=$('#inputProductoInfo').val();
		var $productoText=$('#inputProductoInfo option:selected').text();
		if($cantidad && $producto){
			if(contadoId==1){
				$('#tablaRegistroProductos').empty();
			}
			var html='<tr id="t'+contadoId+'" class="contenedorI">';
			html+='<td class="contadorI">'+contadoId+'</td>';
			html+='<td><input name="cantidad[]" class="form-control" type="text" value="'+$cantidad+'" readonly></td>';
			html+='<td><input name="" class="form-control" type="text" value="'+$productoText+'" readonly></td>';
			html+='<input name="productos[]" class="form-control" type="hidden" value="'+$producto+'" >';
			html+='<td><button id-eliminar='+contadoId+' type="button" class="btn btn-danger btn-lg botonEliminar"><i class="far fa-trash-alt"></i></button></td>';
			html+='</tr>';

			resetSelect();
			agregarTablaProductos(html);

			contadoId++;
			
		}else{
			alertaMensaje('Debe ingresar la cantidad y el producto.');
			$('#inputProducto').addClass('errorInput');
			$('#inputProductoInfo').addClass('errorInput');
		}

	});
	//Guardar formulario
	
	$(document).on('submit','#formularioRegistroCompra', function(e){
		e.preventDefault();
		$('button[type="submit"]').find('span').removeClass('ocultarCargando');
		$('button[type="submit"]').attr('disabled','disabled');
		

		var idUsuario=$('#idUsuario').val();		
		if(contadoId==1){
			alert('Debe ingresar minimo un producto');
			$('button[type="submit"]').find('span').removeClass('ocultarCargando');
			$('button[type="submit"]').removeAttr('disabled');
		}else{
			if(!okDPI || !idUsuario){
				alertaMensaje('Error en el DPI o Passaporte.');
				$('button[type="submit"]').find('span').removeClass('ocultarCargando');
				$('button[type="submit"]').removeAttr('disabled');
			}else{
				e.currentTarget.submit();
			}	
		}	
	})
	//Verificar producto
	$("#verificarProducto").on("click", function(e){
		e.preventDefault();
		verificarOkDPI('#dpi',okDPI);
		var idUsuario=$('#idUsuario').val();
		if(idUsuario.length>0 && okDPI){
			var $cantidad=$('#inputProducto').val();
			var $producto=$('#inputProductoInfo').val();
			if($cantidad && $producto){
				$('button[type="submit"]').find('span').removeClass('ocultarCargando');
				$('button[type="submit"]').attr('disabled','disabled');
				var form={
					action: 			'a_panel_farmaceutico',
					procedimiento: 		'verificar_canje',//Buscar paciente
					nonce: 				$('#_wpnonce').val(),
					id_post: 			atulado_obj.info_post,
					id_usuario: 		idUsuario,
					cantidadCanje: 		$cantidad,
					idProducto: 		$producto
				};
				
				$.post(atulado_obj.ajax_url,form).always(function(data){
					if(data.mensaje){
						$('#infoCanjes').empty().show(1).html(data.mensaje);
					}else{
						$('#infoCanjes').empty().show(1).html('Error vuelva a intentar más tarde.');
					}
					$('button[type="submit"]').find('span').addClass('ocultarCargando');
					$('button[type="submit"]').removeAttr('disabled');
					
				});
			}else{
				alertaMensaje('Debe ingresar la cantidad y el producto.');
				$('#inputProducto').addClass('errorInput');
				$('#inputProductoInfo').addClass('errorInput');
			}
		}
	})
	$(document).on('submit','#formularioVerificarCanje', function(e){
		
		e.preventDefault();
		
		$('button[type="submit"]').find('span').removeClass('ocultarCargando');
		$('button[type="submit"]').attr('disabled','disabled');
		

		var idUsuario=$('#idUsuario').val();		
		
			if(!okDPI || !idUsuario){
				alertaMensaje('Error en el DPI o Passaporte.');
				$('button[type="submit"]').find('span').removeClass('ocultarCargando');
				$('button[type="submit"]').removeAttr('disabled');
			}else{
				e.currentTarget.submit();
			}	
		
	})
	
	$(document).on('click','#btnSuscribete', function(e){
		$('#formularioSuscribete').addClass('was-validated');
	});
	function verificarOkDPI($id,$status){
		if($status){
			$($id).removeClass('is-invalid');
			$($id).addClass('is-valid');			
		}else{
			$($id).removeClass('is-valid');
			$($id).addClass('is-invalid');
		}
		
	}

	$("#inputDPI").focusout(function(){
		var dpi=$(this).val();
		if(dpi.length>0){
			$('button[type="submit"]').find('span').removeClass('ocultarCargando');
			$('button[type="submit"]').attr('disabled','disabled');
			var form={
				action: 			'a_optener_medicos',
				procedimiento: 		'verificar_dpi',//Buscar paciente
				nonce: 				$('#_wpnonce').val(),
				id_post: 			atulado_obj.info_post,
				dpi: 				dpi
			};
			$.post(atulado_obj.ajax_url,form).always(function(data){
				if(data.mensaje){
					okDPI=false;
					verificarOkDPI('#inputDPI',okDPI);
					
				}else{
					okDPI=true;
					verificarOkDPI('#inputDPI',okDPI);		
				}
				$('button[type="submit"]').find('span').addClass('ocultarCargando');
				$('button[type="submit"]').removeAttr('disabled');
				
			});
		}
	})
	$("#inputCelular").focusout(function(){

		if($(this).val().length>=8){
			$(this).removeClass('is-invalid');
			$(this).addClass('is-valid');

		}else{
			$(this).removeClass('is-valid');
			$(this).addClass('is-invalid');
		}
		
	})
	$('input[type=radio][name=tipoIdentificacion]').change(function() {
	    if (this.value == 'dpi') {
	        $('.tipoIdentificacion').html(this.value);
	        $('#inputDPI').attr('placeholder','Ingrese su DPI');
	    }
	    else if (this.value == 'pasaporte') {
	        $('.tipoIdentificacion').html(this.value);
	        $('#inputDPI').attr('placeholder','Ingrese su PASAPORTE');
	    }
	});
	//Busca los departamentos y el codigo de area en la base de datos
	$('#inputPais').on('change',function(info){
		$('#departamentoSpinner').show(1);
		//Optiene las variables id del post | id del pais para buscar los departamentos
		var form={
			action: 	'a_optener_departamentos',
			nonce: 		$('#_wpnonce').val(),
			id_post: 	atulado_obj.info_post,
			id_pais: 	$(this).val()
		}
		console.log(form);
		$.post(atulado_obj.ajax_url, form, function(data){
			//Remueve los departamentos
			console.log(data);
			$('#inputDepartamento option').remove();
			//Remueve los departamentos y actualiza el codigo de area
			var html='<input type="hidden" name="codigoArea" class="form-control" type="text" value="'+data.pais[0].codigo_area+'" >';	
			$('#formularioSuscribete').append(html);
			$('#codigo_area').empty().append(data.pais[0].codigo_area);
			//Busca todos los departamentos
			jQuery.each( data.departamentos, function( i, departamento ) {
				//Buscar la capital del pais
				var seleccionarDepartamento=parseInt(departamento.capital)==1 ? 'selected' : '';
				//Agraga el nuevo departamento
				$('#inputDepartamento').append(
					'<option value="'+parseInt(departamento.id)+'" '+seleccionarDepartamento+'>'
						+departamento.nombre+
					'</option>'
				);
			});
			//Quita el spiner
			$('#departamentoSpinner').hide(1);
		});
	})
	//Busca al medico en la base de datos 
	$( '#medico').autocomplete({
	    source:  function(request, response){
	    	$('#doctorSpinner').show(1);
	    	var buscar_medico={
				action: 	'a_optener_medicos',
				nonce: 		$('#_wpnonce').val(),
				id_post: 	atulado_obj.info_post,
				medico: 	$('#medico').val()
			}
	    	$.post(atulado_obj.ajax_url, buscar_medico, function(data){
	    		response(data);
	    		$('#doctorSpinner').hide(1);
	    	})
	    },
	    minLength: 2
	});
	//Agrega nuevos doctores y medicamentos al formulario
	$('#agregarProducto').on('click',function(){
		//Valores de los input
		var medicoText=$('#medico').val();
		var medico=$('#medico').val();
		var productoVal=$("#inputProducto").val();
		var productoText=$("#inputProducto option:selected").text();
		var numeroIdRandom=Math.floor((Math.random() * 10000) + 1);
		//Crear input y boton
		$('#doctorAgregar').append('<input id="m'+numeroIdRandom+'" name="medicos[]" class="form-control" type="text" value="'+medico+'" readonly>');
		$('#productosAgregar').append('<input id="p'+numeroIdRandom+'" type="text" class="form-control" type="text" value="'+productoText+'" readonly>');
		$('#productosAgregar').append('<input id="h'+numeroIdRandom+'" type="hidden" name="medicamentos[]" class="form-control" type="text" value="'+productoVal+'" readonly>');
		$('#botonEliminarP').append('<button id="b'+numeroIdRandom+'" type="button" data-id="'+numeroIdRandom+'" class="btn btn-danger btn-lg botonEliminar"><i class="far fa-trash-alt"></i></button>');
		//Limpiar input
		$('#medico').val('');
		$("#inputProducto option:eq(0)").prop('selected', true);	
		//Eliminar doctores y medicamento
		$('.botonEliminar').on('click',function(){
			var idEliminar=$(this).attr('data-id');
			$('#m'+idEliminar).remove();
			$('#p'+idEliminar).remove();
			$('#h'+idEliminar).remove();
			$(this).remove();
		})
	});

})(jQuery);
</script>
<?php get_footer(); ?>