(function($) {
	//Numero 1=Buscar Departamentos, 2=Eliminar Departamentos, 3=Agregar departamento, 4=Editar departamento, 5=Buscar Doctor, 6=Eliminar, 7=Agregar, 8=Editar doctor
	//Carga la fecha

    //Boton activar o desactivar editar pais
    //$('#farmacia').modal('show');
    
    //FUNCIONES DE PAISES
    //Eliminar

    jQuery(document).ready(function($) {
    	$("#datepicker").datepicker({dateFormat: 'MM yy',changeMonth: true,changeYear: true}).datepicker("setDate", new Date());
    });
    //Seleccionar todos
	$(document).on('click','#seleccionarTodos', function(e){
		e.preventDefault();
		$('.okAutorizacion').each(function(){
			console.log($(this).hasClass('seleccionado'));
			if($(this).hasClass('seleccionado')){
				$(this).attr('checked','checked');
				$(this).removeClass('seleccionado');
			}else{
				$(this).removeAttr('checked');
				$(this).addClass('seleccionado');
			}
		})
	});
    $(document).on('click','.eliminarDepartamento', function(e){
		e.preventDefault();
		var idDepartamento=$(this).attr('data-id');
		var nombreDepartamento=$('#d'+idDepartamento).val();
		var r = confirm("Desea eliminar "+nombreDepartamento);
		if (r == true) {
		  	var form={
				action: 			'a_panel_administrativo',
				procedimiento: 		2,//Buscar paciente
				nonce: 				$('#_wpnonce').val(),
				id_post: 			66,
				id_departamento:	$(this).attr('data-id')
			};
			$.post(atulado_obj.ajax_url,form).always(function(data){
				var $activarBoton=Number.isInteger(parseInt(data.mensaje));
				if($activarBoton){
					$('#f'+data.mensaje).hide(400);
					$('#alertaPaises').empty().show().append('Departamento Eliminado');
					setTimeout(function(){
						$('#alertaPaises').empty().hide(300);
					}, 3000);
		  			$('#editarPais').removeAttr('disabled');
		  		}else{
		  			$('#alertaPaises').empty().show().append('Error al eliminar departamento');
					setTimeout(function(){
						$('#alertaPaises').empty().hide(300);
					}, 3000);
			  	}
			})
		} 
    })

    //Agregar Departamento
    $(document).on('click','#agregarDepartamento', function(e){
    	var departamento = prompt("Ingrese el departamento", "Departamento");
		if (departamento != null) {
			
			$('#agregarDepartamento').attr('disabled','disabled');
			$('#spinnerAgregarPais').show(1);
		    var form={
				action: 				'a_panel_administrativo',
				procedimiento: 			3,//Agregar departamento
				nonce: 					$('#_wpnonce').val(),
				id_post: 				66,
				id_pais: 				$( "#seleccionaPais" ).val(),
				nombre_departamento: 	departamento
			};
			$.post(atulado_obj.ajax_url,form).always(function(data){
				$('#agregarDepartamento').removeAttr('disabled');
				$('#spinnerAgregarPais').hide(1);
				
				//Actualizar tabla
				if(data){
					$('#alertaPaises').empty().show().append('Departamento guardado');
					setTimeout(function(){
						$('#alertaPaises').empty().hide(300);
					}, 3000);
					$('#contenedorInfoDep').empty();
					jQuery.each( data, function( i, departamento ) {
						//Buscar la capital del pais
						
						var $nuevaFila="<tr id='f"+departamento.id+"'>";
						$nuevaFila+="<th scope='row'>"+(i+1)+"</th>";
						$nuevaFila+="<td><input id='d"+departamento.id+"' type='text' value='"+departamento.nombre+"'></td>";
						$nuevaFila+="<td class='iconosHerramientas'><a href='#' class='editarDepartamento' data-id='"+departamento.id+"'><i class='far fa-save'></i></a>";
						$nuevaFila+="<a href='#' class='eliminarDepartamento' data-id='"+departamento.id+"'><i class='far fa-trash-alt'></i>";
						$nuevaFila+="</a>";
						$nuevaFila+="</td></tr>";
						$('#contenedorInfoDep').append($nuevaFila);		    
					});
				}else{
					$('#alertaPaises').empty().show().append('Error en el ingreso del Departamento');
					setTimeout(function(){
						$('#alertaPaises').empty().hide(300);
					}, 3000);
				}
			})
		}
    })
    //Editar departamento
    $(document).on('click','.editarDepartamento', function(e){
		e.preventDefault();
		var idDepartamento=$(this).attr('data-id');
		var nombreDepartamento=$('#d'+idDepartamento).val();
		var form={
				action: 				'a_panel_administrativo',
				procedimiento: 			4,//Editar departamento
				nonce: 					$('#_wpnonce').val(),
				id_post: 				66,
				id_pais: 				$( "#seleccionaPais" ).val(),
				id_departamento:		$(this).attr('data-id'),
				nombre_departamento: 	nombreDepartamento

			};
		$.post(atulado_obj.ajax_url,form).always(function(data){
				if(data){
					$('#alertaPaises').empty().show().append('Departamento actualizado');
					setTimeout(function(){
						$('#alertaPaises').hide(300).empty();
					}, 3000);
					$('#contenedorInfoDep').empty();
					jQuery.each( data, function( i, departamento ) {
						//Buscar la capital del pais
						
						var $nuevaFila="<tr id='f"+departamento.id+"'>";
						$nuevaFila+="<th scope='row'>"+(i+1)+"</th>";
						$nuevaFila+="<td><input id='d"+departamento.id+"' type='text' value='"+departamento.nombre+"'></td>";
						$nuevaFila+="<td class='iconosHerramientas'><a href='#' class='editarDepartamento' data-id='"+departamento.id+"'><i class='far fa-save'></i></a>";
						$nuevaFila+="<a href='#' class='eliminarDepartamento' data-id='"+departamento.id+"'><i class='far fa-trash-alt'></i>";
						$nuevaFila+="</a>";
						$nuevaFila+="</td></tr>";
						$('#contenedorInfoDep').append($nuevaFila);		    
					});
				}else{
					$('#alertaPaises').empty().show().append('Error en el ingreso del Departamento');
					setTimeout(function(){
						$('#alertaPaises').hide(300).empty();
					}, 3000);
				}
			
		})
		
    })
    //Editar dependiente

    $(document).on('click','.editarDependiente', function(e){

    	var idDependiente=$(this).attr('id-user');
    	var form={
			action: 			'a_panel_administrativo',
			procedimiento2: 	'buscar_dependiente',//Buscar paciente
			nonce: 				$('#_wpnonce').val(),
			id_post: 			101,
			id_dependiente: 	idDependiente
		};
		$('#guardarDependiente').removeClass('guardarPaciente');
		$('.cargandoFurmulario').show(1);
		$('.formularioEditarDependiente').hide(1);

		$('#nombre').val('');
		$('#usuario').val('');
		$('#correo').val('');
		$('#guardarDependiente').attr('id_dependiete_editar','');

		$.post(atulado_obj.ajax_url,form).always(function(data){
			$('.cargandoFurmulario').hide(1);
			$('.formularioEditarDependiente').show(1);


			$('#nombre').val(data.display_name);
			$('#usuario').val(data.user_login);
			$('#correo').val(data.user_email);
			$('#guardarDependiente').attr('id_dependiete_editar',data.ID);
		})

    })
    $(document).on('click','.enviarPassword', function(e){

    	var idDependiente=$(this).attr('id-user');
    	var form={
			action: 			'a_panel_administrativo',
			procedimiento2: 	'buscar_dependiente',//Buscar paciente
			nonce: 				$('#_wpnonce').val(),
			id_post: 			101,
			id_dependiente: 	idDependiente
		};
		$('#guardarDependiente2').removeClass('guardarPaciente');
		$('.cargandoFurmulario2').show(1);
		$('.formularioEditarDependiente2').hide(1);


		$('#usuario2').val('');
		$('#correo2').val('');
		$('#guardarDependiente2').attr('id_dependiete_editar','');

		$.post(atulado_obj.ajax_url,form).always(function(data){
			$('.cargandoFurmulario2').hide(1);
			$('.formularioEditarDependiente2').show(1);


			$('#usuario2').val(data.user_login);
			$('#correo2').val(data.user_email);
			$('#guardarDependiente2').attr('id_dependiete_editar',data.ID);
		})

    })
    //Guarda dependiente
    $(document).on('click','#guardarDependiente', function(e){

    	if(!$(this).hasClass('guardarPaciente')){
	    	$('#guardarDependiente').attr('disabled','disabled');
	    	var idDependiente=$(this).attr('id_dependiete_editar');
	    	var nombre=$('#nombre').val();
	    	var usuario=$('#usuario').val();
	    	var password=$('#password').val();
	    	var correo=$('#correo').val();

	    	var form={
				action: 			'a_panel_administrativo',
				procedimiento2: 	'actualizar_dependiente',//Buscar paciente
				nonce: 				$('#_wpnonce').val(),
				id_post: 			101,
				id_dependiente: 	idDependiente,
				nombre: 			nombre,
				usuario: 			usuario,
				password: 			password,
				correo: 			correo,
			};
			
			$('.cargandoFurmulario').show(1);
			$('.formularioEditarDependiente').hide(1);

			$('#nombre').val('');
			$('#usuario').val('');
			$('#correo').val('');
			$('#guardarDependiente').attr('id_dependiete_editar','');

			$.post(atulado_obj.ajax_url,form).always(function(data){
				$('.cargandoFurmulario').hide(1);

				$('#guardarDependiente').removeAttr('disabled');
				$('.mensajeGuardar').show(1);
				$('.mensajeGuardar').empty().show().append(data.mensaje);
						setTimeout(function(){
							location.href=atulado_obj.page_redirect;
							$('.mensajeGuardar').empty().hide(300);
							
						}, 1200);
			})
		}
    })
    $(document).on('click','#guardarDependiente2', function(e){

    	if(!$(this).hasClass('guardarPaciente')){
	    	$('#guardarDependiente2').attr('disabled','disabled');
	    	var idDependiente=$(this).attr('id_dependiete_editar');

	    	var usuario=$('#usuario2').val();
	    	var password=$('#password2').val();
	    	var correo=$('#correo2').val();

	    	var form={
				action: 			'a_panel_administrativo',
				procedimiento2: 	'enviar_credenciales',//Buscar paciente
				nonce: 				$('#_wpnonce').val(),
				id_post: 			101,
				id_dependiente: 	idDependiente,
				usuario: 			usuario,
				correo: 			correo,
				password: 			password
			};
			
			$('.cargandoFurmulario2').show(1);
			$('.formularioEditarDependiente2').hide(1);


			$('#usuario2').val('');
			$('#password2').val('');
			$('#correo2').val('');
			$('#guardarDependiente2').attr('id_dependiete_editar','');

			$.post(atulado_obj.ajax_url,form).always(function(data){
				$('.cargandoFurmulario2').hide(1);

				$('#guardarDependiente2').removeAttr('disabled');
				$('.mensajeGuardar2').show(1);
				$('.mensajeGuardar2').empty().show().append(data.mensaje);
						setTimeout(function(){
							location.href=atulado_obj.page_redirect;
							$('.mensajeGuardar').empty().hide(300);
							
						}, 1200);
			})
		}
    })
    //Buscar
	$(document).on('submit','#buscarPais', function(e){
		e.preventDefault();

		$('#cargandoTabla').show(1);
		$('#editarPais').attr('disabled','disabled');
		$('#spinnerEditarPais').show(1);		
		var form={
			action: 			'a_panel_administrativo',
			procedimiento: 		1,//Buscar paciente
			nonce: 				$('#_wpnonce').val(),
			id_post: 			66,
			id_pais: 			$( "#seleccionaPais" ).val()
		};
		$.post(atulado_obj.ajax_url,form).always(function(data){
			$('#editarPais').removeAttr('disabled');
			$('#spinnerEditarPais').hide(1);
			if(data!=null){
				$('#contenedorInfoDep').empty();
				jQuery.each( data, function( i, departamento ) {
					//Buscar la capital del pais
					
					var $nuevaFila="<tr id='f"+departamento.id+"'>";
					$nuevaFila+="<th scope='row'>"+(i+1)+"</th>";
					$nuevaFila+="<td><input id='d"+departamento.id+"' type='text' value='"+departamento.nombre+"'></td>";
					$nuevaFila+="<td class='iconosHerramientas'><a href='#' class='editarDepartamento' data-id='"+departamento.id+"'><i class='far fa-save'></i></a>";
					$nuevaFila+="<a href='#' class='eliminarDepartamento' data-id='"+departamento.id+"'><i class='far fa-trash-alt'></i>";
					$nuevaFila+="</a>";
					$nuevaFila+="</td></tr>";
					$('#contenedorInfoDep').append($nuevaFila);		    
				});

			}else{
				alert('No se encontro el departamentos.');
			}
			
		});
	})
	//*****************************  DOCTORES  ********************************************************
	//Buscar
	$(document).on('click','.abecedario', function(e){
		e.preventDefault();
		$('.directorio').find('.activo').removeClass('activo');
		$(this).addClass('activo');
		$('#cargandoTabla').css('display','flex');
		var form={
			action: 			'a_panel_administrativo',
			procedimiento: 		5,//Buscar paciente
			nonce: 				$('#_wpnonce').val(),
			id_post: 			69,
			letra_doc: 			$(this).attr('title')
		};
		$.post(atulado_obj.ajax_url,form).always(function(data){
			//$('#infoDepartamentos').show(1);
			if(data!=null){
				$('#contenedorInfoDoc').empty();

				jQuery.each( data, function( i, doctor ) {
					//Buscar la capital del pais
					$('#cargandoTabla').css('display','none');
					var $nuevaFila="<tr id='f"+doctor.id+"'>";
					$nuevaFila+="<th scope='row'>"+(i+1)+"</th>";
					$nuevaFila+="<td><input id='d"+doctor.id+"' type='text' value='"+doctor.nombre+"'></td>";
					$nuevaFila+="<td class='iconosHerramientas'><a href='#' class='editarDoc' data-id='"+doctor.id+"'><i class='far fa-save'></i></a>";
					$nuevaFila+="<a href='#' class='eliminarDoc' data-id='"+doctor.id+"'><i class='far fa-trash-alt'></i>";
					$nuevaFila+="</a>";
					$nuevaFila+="</td></tr>";
					$('#contenedorInfoDoc').append($nuevaFila);		    
				});

			}else{
				alert('No se encontro el departamentos.');
			}
			
		});
	})
	//Eliminar Doctor
    $(document).on('click','.eliminarDoc', function(e){
		e.preventDefault();
		$('#cargandoTabla').css('display','flex');
		var idDoc=$(this).attr('data-id');
		var nombreDoc=$('#d'+idDoc).val();
		var r = confirm("Desea eliminar "+nombreDoc);
		if (r == true) {
		  	var form={
				action: 			'a_panel_administrativo',
				procedimiento: 		6,//Buscar paciente
				nonce: 				$('#_wpnonce').val(),
				id_post: 			69,
				id_doctor:			$(this).attr('data-id')
			};
			$.post(atulado_obj.ajax_url,form).always(function(data){
				var $activarBoton=Number.isInteger(parseInt(data.mensaje));
				$('#cargandoTabla').css('display','none');
				if($activarBoton){
					$('#f'+data.mensaje).hide(400);
					$('#alertaDoctores').empty().show().append('Doctor fue eliminado');
					setTimeout(function(){
						$('#alertaDoctores').empty().hide(300);
					}, 3000);
		  			$('#editarPais').removeAttr('disabled');
		  		}else{
		  			$('#alertaDoctores').empty().show().append('Error al eliminar Doctor');
					setTimeout(function(){
						$('#alertaDoctores').empty().hide(300);
					}, 3000);
			  	}
			})
		} 
    })
    //Agregar Doctor
    $(document).on('click','#agregarDoctor', function(e){
    	var doctor = prompt("Ingrese el nombre del doctor", "Nombre");
		if (doctor != null) {
			
			$('#agregarDoctor').attr('disabled','disabled');
			$('#spinnerAgregarDoctor').show(1);
			$('#cargandoTabla').css('display','flex');
		    var form={
				action: 				'a_panel_administrativo',
				procedimiento: 			7,//Agregar departamento
				nonce: 					$('#_wpnonce').val(),
				id_post: 				69,
				nombre_doctor: 			doctor
			};
			$.post(atulado_obj.ajax_url,form).always(function(data){
				$('#agregarDoctor').removeAttr('disabled');
				$('#spinnerAgregarDoctor').hide(1);
				
				//Actualizar tabla
				if(data){
					$('#cargandoTabla').css('display','none');
					$('#alertaDoctores').empty().show().append('Doctor guardado');
					setTimeout(function(){
						$('#alertaDoctores').empty().hide(300);
					}, 3000);
					$('#contenedorInfoDoc').empty();
					jQuery.each( data, function( i, doctor) {
						//Buscar la capital del pais
						
						var $nuevaFila="<tr id='f"+doctor.id+"'>";
						$nuevaFila+="<th scope='row'>"+(i+1)+"</th>";
						$nuevaFila+="<td><input id='d"+doctor.id+"' type='text' value='"+doctor.nombre+"'></td>";
						$nuevaFila+="<td class='iconosHerramientas'><a href='#' class='editarDoc' data-id='"+doctor.id+"'><i class='far fa-save'></i></a>";
						$nuevaFila+="<a href='#' class='eliminarDoc' data-id='"+doctor.id+"'><i class='far fa-trash-alt'></i>";
						$nuevaFila+="</a>";
						$nuevaFila+="</td></tr>";
						$('#contenedorInfoDoc').append($nuevaFila);		    
					});
				}else{
					$('#alertaDoctores').empty().show().append('Error en el ingreso del Departamento');
					setTimeout(function(){
						$('#alertaDoctores').empty().hide(300);
					}, 3000);
				}
			})
		}
    })
    //Editar Doctor
    $(document).on('click','.editarDoc', function(e){
		e.preventDefault();
		$('#cargandoTabla').css('display','flex');
		var idDoctor=$(this).attr('data-id');
		var nombreDoctor=$('#d'+idDoctor).val();
		var form={
				action: 				'a_panel_administrativo',
				procedimiento: 			8,//Editar departamento
				nonce: 					$('#_wpnonce').val(),
				id_post: 				69,
				id_doctor:				idDoctor,
				nombre_doctor: 			nombreDoctor

			};
		$.post(atulado_obj.ajax_url,form).always(function(data){
			$('#cargandoTabla').css('display','none');
			$('#alertaDoctores').empty().show().append(data.mensaje);
			setTimeout(function(){
				$('#alertaDoctores').hide(300).empty();
			}, 3000);
			
		})
		
    })
    //******************************************  FARMACIAS  ********************************************************
    //Buscar
	$(document).on('submit','#buscarFarmacias', function(e){
		e.preventDefault();

		$('#editarFarmacias').attr('disabled','disabled');
		$('#spinnerEditarFarmacia').show(1);		
		var form={
			action: 			'a_panel_administrativo',
			procedimiento: 		9,//Buscar paciente
			nonce: 				$('#_wpnonce').val(),
			id_post: 			71,
			id_cadena: 			$( "#seleccionaCadena" ).val(),
			id_departamento:	$( "#seleccionaDepartamento" ).val()
		};
		$.post(atulado_obj.ajax_url,form).always(function(data){
			$('#editarFarmacias').removeAttr('disabled');
			$('#spinnerEditarFarmacia').hide(1);
			if(data!=null){
				$('#contenedorInfoFarmacias').empty();
				jQuery.each( data, function( i, farmacia ) {
					//Buscar la capital del pais
					var farmacias_telefono=farmacia.telefono!='0' ? farmacia.telefono : "";
					var farmacias_municipio=farmacia.municipio!='0' ? farmacia.municipio : "";
					var $nuevaFila="<tr id='f"+farmacia.id+"'>";
					$nuevaFila+="<th scope='row'>"+(i+1)+"</th>";
					$nuevaFila+="<td><p id='d"+farmacia.id+"'>"+farmacia.sucursal+"</p></td>";
					$nuevaFila+="<td><p>"+farmacia.direccion+"</p></td>";
					$nuevaFila+="<td><p>"+farmacias_telefono+"</p></td>";
					$nuevaFila+="<td><p>"+farmacias_municipio+"</p></td>";
					$nuevaFila+="<td class='iconosHerramientas'>";
					$nuevaFila+="<a href='#' class='eliminarFarmacia' data-id='"+farmacia.id+"'><i class='far fa-trash-alt'></i>";
					$nuevaFila+="</a>";
					$nuevaFila+="</td></tr>";
					$('#contenedorInfoFarmacias').append($nuevaFila);		    
				});

			}else{
				alert('No se encontro el departamentos.');
			}
			
		});
	})
	//Agregar Farmacia
	$(document).on('click','#nuevaFarmaciaEnviar', function(e){
		$('#nuevaFarmacia').addClass('was-validated');
	})
    $(document).on('submit','#nuevaFarmacia', function(e){
    	e.preventDefault();
    	$(this).removeClass('was-validated');
		$('#nuevaFarmaciaEnviar').attr('disabled','disabled');
		$('#spinnerNuevaFarmacia').show(1);	
		
		var form={
			action: 				'a_panel_administrativo',
			procedimiento: 			10,//Agregar departamento
			nonce: 					$('#_wpnonce').val(),
			id_post: 				71,
			id_departamento: 		$( "#seleccionaDepartamentoNuevo" ).val(),
			id_cadena: 				$( "#seleccionaCadenaNueva" ).val(),
			sucursa: 				$( "#sucursalNueva" ).val(),
			telefono:				$( "#telefonoNueva" ).val(),
			direccion:				$( "#direccionNueva" ).val(),
			municipio: 				$( "#MunicipioNueva" ).val()
		};
		$.post(atulado_obj.ajax_url,form).always(function(data){
			$('#nuevaFarmaciaEnviar').removeAttr('disabled');
			$('#spinnerNuevaFarmacia').hide(1);
				
			//Actualizar tabla
			if(data){
				$('#farmacia').modal('hide');
				$('#alertaFarmacias').empty().show().append('Departamento guardado');
					setTimeout(function(){
						$('#alertaFarmacias').empty().hide(300);
				}, 3000);
				$('#contenedorInfoFarmacias').empty();
				jQuery.each( data, function( i, farmacia ) {
					//Buscar la capital del pais
					var farmacias_telefono=farmacia.telefono!='0' ? farmacia.telefono : "";
					var farmacias_municipio=farmacia.municipio!='0' ? farmacia.municipio : "";
					var $nuevaFila="<tr id='f"+farmacia.id+"'>";
					$nuevaFila+="<th scope='row'>"+(i+1)+"</th>";
					$nuevaFila+="<td><p id='d"+farmacia.id+"'>"+farmacia.sucursal+"</p></td>";
					$nuevaFila+="<td><p>"+farmacia.direccion+"</p></td>";
					$nuevaFila+="<td><p>"+farmacias_telefono+"</p></td>";
					$nuevaFila+="<td><p>"+farmacias_municipio+"</p></td>";
					$nuevaFila+="<td class='iconosHerramientas'>";
					$nuevaFila+="<a href='#' class='eliminarFarmacia' data-id='"+farmacia.id+"'><i class='far fa-trash-alt'></i>";
					$nuevaFila+="</a>";
					$nuevaFila+="</td></tr>";
					$('#contenedorInfoFarmacias').append($nuevaFila);		    
				});
			}else{
					$('#alertaFarmacias').empty().show().append('Error en el ingreso del Departamento');
					setTimeout(function(){
						$('#alertaFarmacias').empty().hide(300);
					}, 3000);
			}
		})
    })
    //Eliminar Farmacia
    $(document).on('click','.eliminarFarmacia', function(e){
		e.preventDefault();
		$('#cargandoTabla').css('display','flex');
		var idFarmacia=$(this).attr('data-id');
		var nombreFarmacia=$('#d'+idFarmacia).text();
		var r = confirm("Desea eliminar "+nombreFarmacia); 
		if (r == true) {
		  	var form={
				action: 			'a_panel_administrativo',
				procedimiento: 		11,//Buscar paciente
				nonce: 				$('#_wpnonce').val(),
				id_post: 			71,
				id_farmacia:		$(this).attr('data-id')
			};
			$.post(atulado_obj.ajax_url,form).always(function(data){
				var $activarBoton=Number.isInteger(parseInt(data.mensaje));
				$('#cargandoTabla').css('display','none');
				if($activarBoton){
					$('#f'+data.mensaje).hide(400);
					$('#alertaFarmacias').empty().show().append('Farmacia fue eliminado');
					setTimeout(function(){
						$('#alertaFarmacias').empty().hide(300);
					}, 3000);

		  		}else{
		  			$('#alertaFarmacias').empty().show().append('Error al eliminar la farmacia');
					setTimeout(function(){
						$('#alertaFarmacias').empty().hide(300);
					}, 3000);
			  	}
			})
		} 
    })
    $(document).on('click','.eliminarDependiente', function(e){
    	e.preventDefault();
    	var idDependiente=$(this).attr('id-user');

    	var nombreDependiente=$('#dN'+idDependiente).text();
    	var r = confirm("Desea eliminar "+nombreDependiente); 
		if (r == true) {
		  	var form={
				action: 			'a_panel_administrativo',
				procedimiento2: 	'eliminar_dependiente',//Buscar paciente
				nonce: 				$('#_wpnonce').val(),
				id_post: 			101,
				id_depediente:		idDependiente
			};
			$.post(atulado_obj.ajax_url,form).always(function(data){
				alert(data.mensaje);
				location.href=atulado_obj.page_redirect;
			})
		} 
    })
    $(document).on('click','.agragarUsuario', function(e){
    	e.preventDefault();
    	$('.formularioEditarDependiente').show(1);
    	$('#guardarDependiente').addClass('guardarPaciente');
    })
    $(document).on('click','.guardarPaciente', function(e){
    	$('#guardarDependiente').attr('disabled','disabled');

    	var nombre=$('#nombre').val();
    	var usuario=$('#usuario').val();
    	var password=$('#password').val();
    	var correo=$('#correo').val();

    	var form={
			action: 			'a_panel_administrativo',
			procedimiento2: 	'guardar_dependiente',//Buscar paciente
			nonce: 				$('#_wpnonce').val(),
			id_post: 			101,
			nombre: 			nombre,
			usuario: 			usuario,
			password: 			password,
			correo: 			correo,
		};
		
		$('.cargandoFurmulario').show(1);
		$('.formularioEditarDependiente').hide(1);

		$('#nombre').val('');
		$('#usuario').val('');
		$('#correo').val('');
		$('#guardarDependiente').attr('id_dependiete_editar','');
		$('#guardarDependiente').removeClass('guardarPaciente');
		$.post(atulado_obj.ajax_url,form).always(function(data){
			$('.cargandoFurmulario').hide(1);

			$('#guardarDependiente').removeAttr('disabled');
			$('.mensajeGuardar').show(1);
			$('.mensajeGuardar').empty().show().append(data.mensaje);
					setTimeout(function(){
						location.href=atulado_obj.page_redirect;
						$('.mensajeGuardar').empty().hide(300);
						
					}, 1200);
		})
    })
})(jQuery);
