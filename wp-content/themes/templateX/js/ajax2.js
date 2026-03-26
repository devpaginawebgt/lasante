(function($) {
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

		$("#inputDPI").removeClass('is-valid is-invalid');

		if(dpi.length>0){
			$('button[type="submit"]').find('span').removeClass('ocultarCargando');
			$('button[type="submit"]').attr('disabled','disabled');

			$("#inputDPI").attr('disabled', 'disabled');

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

					$('button[type="submit"]').removeAttr('disabled');
				}
				$('button[type="submit"]').find('span').addClass('ocultarCargando');
				$("#inputDPI").removeAttr('disabled');
				
			});
		}
	})
	$(document).on('submit','#formularioSuscribete', function(e){	
		e.preventDefault();
		$('button[type="submit"]').attr('disabled','disabled');
		e.currentTarget.submit();
	})
	$("#dpi_dependiente").focusout(function(e){
		console.log('*****************');
		e.preventDefault();
		var dpi=$(this).val();
		
		$("#dpi_dependiente").removeClass('is-valid is-invalid');
		$("#nombreAfiliado2").empty();
		
		if(dpi.length>6){
			$('button[type="submit"]').find('span').removeClass('ocultarCargando');
			$('button[type="submit"]').attr('disabled','disabled');

			$("#dpi_dependiente").attr('disabled', 'disabled');

			var form={
				action: 			'a_panel_farmaceutico',
				procedimiento: 		'verificar_dpi2',//Buscar paciente
				nonce: 				$('#_wpnonce').val(),
				id_post: 			atulado_obj.info_post,
				dpi: 				dpi
			};
			$.post(atulado_obj.ajax_url,form).always(function(data){
				if(data.mensaje){
					okDPI=false;
					verificarOkDPI('#dpi_dependiente',okDPI);
					alert(data.mensaje);
					$('#idDependientePuntos').each(function(){
						$(this).remove();
					})
					$('#puntos').addClass('alertaRoja');
				}else{
					okDPI=true;
					verificarOkDPI('#dpi_dependiente',okDPI);
					$('#nombreAfiliado2').text('Bienvenido: '+data.nombre+' '+data.apellido);
					$('#idDependientePuntos').each(function(){
						$(this).remove();
					})
					var html='<input type="hidden" name="idDependientePuntos" id="idDependientePuntos" class="form-control" type="text" value="'+data.id+'" >';	
					$('form').append(html);			

					$('button[type="submit"]').removeAttr('disabled');
				}
				$('button[type="submit"]').find('span').addClass('ocultarCargando');
				$("#dpi_dependiente").removeAttr('disabled');
				
			});
		}else{
			alert("El numero de documento es muy corto");
		}
	})
	$("#codigo_dependiente").focusout(function(e){
		console.log('Entro');
		e.preventDefault();
		var dpi=$(this).val();
		console.log(dpi);
		if(dpi.length>0){
			$('button[type="submit"]').find('span').removeClass('ocultarCargando');
			$('button[type="submit"]').attr('disabled','disabled');
			var form={
				action: 			'a_panel_farmaceutico',
				procedimiento: 		'verificar_dpi2',//Buscar paciente
				nonce: 				$('#_wpnonce').val(),
				id_post: 			atulado_obj.info_post,
				dpi: 				dpi
			};
			$.post(atulado_obj.ajax_url,form).always(function(data){
				if(data.mensaje){
					okDPI=false;
					verificarOkDPI('#dpi_dependiente',okDPI);
					alertaMensaje(data.mensaje);
					$('#idDependientePuntos').each(function(){
						$(this).remove();
					})
					$('#puntos').addClass('alertaRoja');
				}else{
					okDPI=true;
					verificarOkDPI('#dpi_dependiente',okDPI);
					$('#nombreDependiente').text('Dependiente: '+data.nombre+' '+data.apellido);
					$('#idDependientePuntos').each(function(){
						$(this).remove();
					})
					var html='<input type="hidden" name="idDependientePuntos" id="idDependientePuntos" class="form-control" type="text" value="'+data.id+'" >';	
					$('form').append(html);			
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
	        $('#inputDPI').attr('placeholder','Ingrese su número de identificación');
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
		$.post(atulado_obj.ajax_url, form, function(data){
			//Remueve los departamentos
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
	//Busca farmacias
	$(document).on('submit','#formularioBuscarFarmacia', function(e){
		e.preventDefault();
		$('#cargandoTabla2').css('display','flex');
		$('#btnBuscarFarmacias').attr('disabled','disabled');
		
		$('#spinnerEditarFarmacia2').show(1);	
		var form={
			action: 			'a_optener_farmacias',
			nonce: 				$('#_wpnonce').val(),
			id_post: 			12,
			id_cadena: 			$( "#seleccionaCadena2" ).val(),
			id_departamento:	$( "#seleccionaDepartamento2" ).val()
		};
		console.log(form);
		$.post(atulado_obj.ajax_url,form).always(function(data){
			$('#btnBuscarFarmacias').removeAttr('disabled');
			$('#spinnerEditarFarmacia2').hide(1);

			$('#cargandoTabla2').css('display','none');
			if(!data.mensaje){
				$('#contenedorFarmacias2').show(400);	
				$('#contenedorInfoFarmacias2').empty();
				jQuery.each( data, function( i, farmacia ) {
					//Buscar la capital del pais
					var farmacias_telefono=farmacia.telefono!='0' ? farmacia.telefono : "";
					var farmacias_municipio=farmacia.municipio!='0' ? farmacia.municipio : "";
					var $nuevaFila="<tr id='f"+farmacia.id+"'>";
					$nuevaFila+="<th scope='row'>"+(i+1)+"</th>";
					$nuevaFila+="<td><p id='d"+farmacia.id+"'>"+farmacia.sucursal+"</p></td>";
					$nuevaFila+="<td><p>"+farmacia.direccion+"</p></td>";
					$nuevaFila+="<td><p>"+farmacias_telefono+"</p></td>";
					$nuevaFila+="</tr>";
					$('#contenedorInfoFarmacias2').append($nuevaFila);		    
				});

			}else{
				$('#alertaFarmacias2').empty().show().append('Error al buscar las farmacias.');
					setTimeout(function(){
						$('#alertaFarmacias2').empty().hide(300);
					}, 3000);
			}
			
		});
	})
	//Buscar producto
	$(document).on('click','#btnMasInformacionProducto', function(e){
		e.preventDefault();
		$('#cargandoProducto').css('display','flex');
		$('#btnBuscarFarmacias').attr('disabled','disabled');
		
		$('#spinnerBuscarProducto').show(1);	
		var form={
			action: 			'a_optener_productos',
			nonce: 				$('#_wpnonce').val(),
			id_post: 			28,
			id_producto: 		$( "#seleccionaProducto" ).val()
		};
		$.post(atulado_obj.ajax_url,form).always(function(data){
			$('#btnBuscarFarmacias').removeAttr('disabled');
			$('#spinnerBuscarProducto').hide(1);

			
			if(!data.mensaje){
				$('#contenedorFarmacias2').show(400);	
				$('#contenedorInfoFarmacias2').empty();
				console.log(atulado_obj.url_template);
				console.log(data.nombre);
				//carga de informacion 
				$('.tituloProducto').empty().append(data.nombre);
				$('.nombreProducto').empty().append(data.nombre);
				$('.nombreProducto2').empty().append(data.nombre);
				$('.descripcionProducto').empty().append(data.descripcion);
				$('.nombreBeneficio').empty().append(data.recibe);
				$('.maximoProducto').empty().append(data.maximo_canjes);
				$('.imagenProducto').empty().html('<img class="img-fluid" src="'+atulado_obj.url_template+'/'+data.imagen+'" alt="">');
				$('.info').empty().append(data.descripcion_larga);

				$('#infoProducto').css('display','flex');
				$('#cargandoProducto').css('display','none');

			}else{
				$('#alertaProducto').empty().show().append('Error al buscar el producto.');
					setTimeout(function(){
						$('#alertaProducto').empty().hide(300);
					}, 3000);
			}
			
		});
	})


	
})(jQuery);
