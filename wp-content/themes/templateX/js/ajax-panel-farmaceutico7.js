(function ($) {
  var contadoId = 1;
  var okDPI = false;
  var idCadena = $("#idCadena").val();

  function verificarOkDPI($id, $status) {
    if ($status) {
      $($id).removeClass("is-invalid");
      $($id).addClass("is-valid");
    } else {
      $($id).removeClass("is-valid");
      $($id).addClass("is-invalid");
    }
  }
  function alertaMensaje($mensaje) {
    $("#alertaFormulario").empty();

    $("#alertaFormulario").show(100).append($mensaje);
    setTimeout(function () {
      $("#alertaFormulario").hide(300);
    }, 5000);
    return true;
  }
  function eliminarProducto(idEliminar) {
    $("#t" + idEliminar).remove();
  }
  function agregarTablaProductos($html) {
    $("#tablaRegistroProductos").append($html);
  }
  function resetSelect() {
    $("#inputProductoInfo option:eq(0)").prop("selected", true);
    $("#inputProducto option:eq(0)").prop("selected", true);
  }

  function actualizarTabla() {
    var i = 1;
    $(".contenedorI").each(function () {
      $(this).attr("id", "t" + i);
      $(this).find(".contadorI").html(i);
      $(this).find("button").attr("id-eliminar", i);

      i++;
    });
  }
  //Fecha
  jQuery(document).ready(function ($) {
    $("#datepicker").datepicker().datepicker("setDate", new Date());
  });
  //Verificacion de formulario
  $(".enviarFormulario").on("click", function () {
    $("form").addClass("was-validated");
    verificarOkDPI("#dpi", okDPI);
  });
  //Verificacion DPI o Pasaporte
  $("#dpi").focusout(function (e) {
    e.preventDefault();
    var dpi = $(this).val();

    $('#dpi').removeClass("is-invalid is-valid");
		$('#nombreAfiliado').val('Nombre del Afiliado');

    if (dpi.length > 0) {
      $('button[type="submit"]').find("span").removeClass("ocultarCargando");
      $('button[type="submit"]').attr("disabled", "disabled");

      $('#dpi').attr('disabled', 'disabled');
			$('#nombreAfiliado').val('Buscando...');

      var form = {
        action: "a_panel_farmaceutico",
        procedimiento: "verificar_dpi", //Buscar paciente
        nonce: $("#_wpnonce").val(),
        id_post: atulado_obj.info_post,
        dpi: dpi,
      };
      $.post(atulado_obj.ajax_url, form).always(function (data) {
        if (data.mensaje) {
          okDPI = false;
          verificarOkDPI("#dpi", okDPI);
          alertaMensaje(data.mensaje);
          $("#idUsuario").each(function () {
            $(this).remove();
          });

          $('#nombreAfiliado').val('Nombre del Afiliado');
        } else {
          okDPI = true;
          verificarOkDPI("#dpi", okDPI);
          $("#nombreAfiliado").val(data.nombre + " " + data.apellido);
          $("#idUsuario").each(function () {
            $(this).remove();
          });
          var html =
            '<input type="hidden" name="idUsuario" id="idUsuario" class="form-control" type="text" value="' +
            data.id +
            '" >';
          $("form").append(html);

          $('button[type="submit"]').removeAttr('disabled');

          $("#id_paciente2").val(data.id);
          $("#inputNombre2").val(data.nombre);
          $("#inputApellido2").val(data.apellido);
          $('#sexo2 option[value="' + data.sexo + '"]').attr(
            "selected",
            "selected"
          );
          $("#inputDireccion2").val(data.direccion);
          $("#inputEmail2").val(data.correo);
          $("#inputCelular2").val(data.celular);
          $("#inputDPI2").val(data.numero_documento);
          var activar_modal = $("#activar_paciente").val();
          if (activar_modal == 0) {
            if (data.estatus != 1) {
              $("#info_paciente").modal("show");
            }
          }
          $("#activar_paciente").val(1);
        }
        $('button[type="submit"]').find("span").addClass("ocultarCargando");
        $('#dpi').removeAttr('disabled');
      });
    }
  });
  //Dependiente
  $("#inputDPI3").focusout(function (e) {
    e.preventDefault();
    var dpi = $(this).val();

    $("#inputDPI3").removeClass('is-valid is-invalid');
		$(".bienvenido2").empty();
		$(".alerta2").empty();

    if (dpi.length > 0) {
      $("#btn_acutalizar_paciente").find("span").removeClass("ocultarCargando");
      $("#btn_acutalizar_paciente").attr("disabled", "disabled");
      $("#inputDPI3").attr('disabled', 'disabled');
      var form = {
        action: "a_panel_farmaceutico",
        procedimiento: "verificar_dpi2", //Buscar paciente
        nonce: $("#_wpnonce").val(),
        id_post: atulado_obj.info_post,
        dpi: dpi,
      };
      $.post(atulado_obj.ajax_url, form).always(function (data) {
        if (data.mensaje) {
          $(".alerta2").text(
            "**Debes inscribirte como dependiente en la parte izquierda para actualizar datos"
          );
          $("#id_dependiente2").val(0);
        } else {
          $(".bienvenido2").text(
            "Bienvenido: " + data.nombre + " " + data.apellido
          );
          $("#id_dependiente2").val(data.id);
        }
        $("#btn_acutalizar_paciente").removeAttr("disabled");
        $("#inputDPI3").removeAttr("disabled");
      });
    }
  });
  //Dependiente
  $("#dpi_dependiente").focusout(function (e) {
    e.preventDefault();
    var dpi = $(this).val();
    
    $("#dpi_dependiente").removeClass('is-valid is-invalid');
		$("#nombreAfiliado2").empty();
		$(".alertaR").empty();

    if (dpi.length > 0) {
      $('button[type="submit"]').find("span").removeClass("ocultarCargando");
      $('button[type="submit"]').attr("disabled", "disabled");

      $("#dpi_dependiente").attr('disabled', 'disabled');

      var form = {
        action: "a_panel_farmaceutico",
        procedimiento: "verificar_dpi2", //Buscar paciente
        nonce: $("#_wpnonce").val(),
        id_post: atulado_obj.info_post,
        dpi: dpi,
      };
      $.post(atulado_obj.ajax_url, form).always(function (data) {
        if (data.mensaje) {
          okDPI = false;
          verificarOkDPI("#dpi_dependiente", okDPI);
          alertaMensaje(data.mensaje);
          $("#idDependientePuntos").each(function () {
            $(this).remove();
          });
          $("#puntos").addClass("alertaRoja");
          $(".alertaR").empty();
          $("#puntos i").addClass("animacionF");
          $(".alertaR").text(
            "**Debes inscribirte como dependiente en la parte izquierda para registrar factura"
          );
        } else {
          okDPI = true;
          verificarOkDPI("#dpi_dependiente", okDPI);
          $("#nombreAfiliado2").text(
            "Bienvenido: " + data.nombre + " " + data.apellido
          );
          $("#nombreDependiente").val(data.nombre + " " + data.apellido);
          $("#idDependientePuntos").each(function () {
            $(this).remove();
          });
          var html =
            '<input type="hidden" name="idDependientePuntos" id="idDependientePuntos" class="form-control" type="text" value="' +
            data.id +
            '" >';
          $("form").append(html);

          $('button[type="submit"]').removeAttr('disabled');

          $("#inputNombre").val(data.nombre);
          $("#inputApellido").val(data.apellido);
          $('#sexo option[value="' + data.sexo + '"]').attr(
            "selected",
            "selected"
          );
          $("#inputDireccion").val(data.direccion);
          $("#inputEmail").val(data.correo_electronico);
          $("#inputCelular").val(data.celular.slice(3));
          $("#inputDPI").val(data.numero_documento);
          if (data.estatus != 1) {
            $("#info_dependiente").modal("show");
          }
        }
        $('button[type="submit"]').find("span").addClass("ocultarCargando");
        $("#dpi_dependiente").removeAttr('disabled');
      });
    }
  });
  //Actualizar paciente
  $(document).on("click", "#btn_acutalizar_paciente", function (e) {
    var nombre = $("#inputNombre2").val();
    var apellido = $("#inputApellido2").val();
    var direccion = $("#inputDireccion2").val();
    var mail = $("#inputEmail2").val();
    var celular = $("#inputCelular2").val();
    var sexo = $("#sexo2").val();
    var dpiPasaporte = $("#inputDPI2").val();
    var id_dependiente = $("#id_dependiente2").val();
    var id_paciente = $("#id_paciente2").val();
    if (celular.length != 8) {
      alert("El numero de celular debe tener 8 dígitos");
      $("#inputCelular2").focus();
      return false;
    }
    if (dpiPasaporte.length > 0) {
      $("#btn_acutalizar_paciente").attr("disabled", "disabled");

      var form = {
        action: "a_panel_farmaceutico",
        procedimiento: "actualizar_paciente", //Buscar paciente
        nonce: $("#_wpnonce").val(),
        id_post: atulado_obj.info_post,
        nombre: nombre,
        apellido: apellido,
        direccion: direccion,
        mail: mail,
        celular: celular,
        sexo: sexo,
        dpiPasaporte: dpiPasaporte,
        id_dependiente: id_dependiente,
        id_paciente: id_paciente,
      };

      $.post(atulado_obj.ajax_url, form).always(function (data) {
        if (data.mensaje) {
          alert(data.mensaje);
          $("#info_paciente").modal("hide");
        } else {
        }
        $("#btn_acutalizar_paciente").removeAttr("disabled");
      });
    }
  });
  //Actualizar dependiente
  $(document).on("click", "#btn_acutalizar", function (e) {
    console.log("Entrosss");
    var nombre = $("#inputNombre").val();
    var apellido = $("#inputApellido").val();
    var direccion = $("#inputDireccion").val();
    var mail = $("#inputEmail").val();
    var celular = $("#inputCelular").val();
    var sexo = $("#sexo").val();
    var dpiPasaporte = $("#inputDPI").val();
    var id_dependiente = $("#idDependientePuntos").val();
    if (celular.length != 8) {
      alert("El numero de celular debe tener 8 dígitos");
      $("#inputCelular").focus();
      return false;
    }
    if (dpiPasaporte.length > 0) {
      $("#btn_acutalizar").attr("disabled", "disabled");

      var form = {
        action: "a_panel_farmaceutico",
        procedimiento: "actualizar_dependiente", //Buscar paciente
        nonce: $("#_wpnonce").val(),
        id_post: atulado_obj.info_post,
        nombre: nombre,
        apellido: apellido,
        direccion: direccion,
        mail: mail,
        celular: celular,
        sexo: sexo,
        dpiPasaporte: dpiPasaporte,
        id_dependiente: id_dependiente,
      };

      $.post(atulado_obj.ajax_url, form).always(function (data) {
        if (data.mensaje) {
          alert(data.mensaje);
          $("#info_dependiente").modal("hide");
        } else {
        }
        $("#btn_acutalizar").removeAttr("disabled");
      });
    }
  });
  //Anular factura producto
  $(document).on("click", ".anularFactura", function (e) {
    var anulacion = prompt("Ingrese el motivo de cancelación de la factura");

    if (anulacion != null && anulacion.length > 0) {
      var id_factura = $(this).attr("id-anular");
      console.log(id_factura);
      var form = {
        action: "a_panel_farmaceutico",
        procedimiento: "anularFactura", //Buscar paciente
        nonce: $("#_wpnonce").val(),
        id_post: atulado_obj.info_post,
        id_anular: id_factura,
        mensaje_anular: anulacion,
      };

      $.post(atulado_obj.ajax_url, form).always(function (data) {
        if (data.mensaje) {
          alert(data.mensaje);
          location.href = atulado_obj.page_redirect;
        } else {
          alert("Error en la anulación de la factura.");
        }
      });
    } else {
      alert("Debe ingresar el motivo de la cancelación");
    }
  });
  //Eliminar producto
  $(document).on("click", ".botonEliminar", function (e) {
    var idEliminar = $(this).attr("id-eliminar");
    eliminarProducto(idEliminar);
    contadoId--;
    if (contadoId == 1) {
      $("#tablaRegistroProductos").empty();
      var html = "<tr>";
      html +=
        '<th scope="row" colspan="4" class="tablaIngresoMinimo">Debe registrar mínimo una compra.</th>';
      html += "</tr>";
      agregarTablaProductos(html);
    } else {
      actualizarTabla();
    }
  });

  $("#botonAgregarProducto").on("click", function (e) {
    e.preventDefault();
    var $cantidad = $("#inputProducto").val();
    var $producto = $("#inputProductoInfo").val();
    var $productoText = $("#inputProductoInfo option:selected").text();
    var idUsuario = $("#idUsuario").val();
    var $botonAgregar = $(this);

    if (!okDPI || !idUsuario) {
      alertaMensaje("Error en el DPI o Pasaporte.");
      return;
    }

    if ($cantidad && $producto) {
      // Deshabilitar el botón y mostrar el spinner
      $botonAgregar.prop("disabled", true);
      $botonAgregar.html(
        '<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span> Agregando...'
      );
      agregarProductoATabla($cantidad, $producto, $productoText);
      $botonAgregar.prop("disabled", false);
      $botonAgregar.html("Agregar");
    } else {
      alertaMensaje("Debe ingresar la cantidad y el producto.");
      $("#inputProducto").addClass("errorInput");
      $("#inputProductoInfo").addClass("errorInput");
    }
  });

  function agregarProductoATabla(cantidad, producto, productoText) {
    if (contadoId == 1) {
      $("#tablaRegistroProductos").empty();
    }
    var html = '<tr id="t' + contadoId + '" class="contenedorI">';
    html += '<td class="contadorI">' + contadoId + "</td>";
    html +=
      '<td><input name="cantidad[]" class="form-control" type="text" value="' +
      cantidad +
      '" readonly></td>';
    html +=
      '<td><input name="" class="form-control" type="text" value="' +
      productoText +
      '" readonly></td>';
    html +=
      '<input name="productos[]" class="form-control" type="hidden" value="' +
      producto +
      '" >';
    html +=
      "<td><button id-eliminar=" +
      contadoId +
      ' type="button" class="btn btn-danger btn-lg botonEliminar"><i class="far fa-trash-alt"></i></button></td>';
    html += "</tr>";

    resetSelect();
    agregarTablaProductos(html);

    contadoId++;
  }

  //Guardar formulario

  $(document).on("submit", "#formularioRegistroCompra", function (e) {
    e.preventDefault();

    var $submitButton = $('button[type="submit"]');
    var idUsuario = $("#idUsuario").val();

    $submitButton.find("span").removeClass("ocultarCargando");
    $submitButton.attr("disabled", true);

    if (contadoId == 1) {
      alert("Debe ingresar mínimo un producto");
      resetSubmitButton($submitButton);
      return;
    }

    if (!okDPI || !idUsuario) {
      alertaMensaje("Error en el DPI o Pasaporte.");
      resetSubmitButton($submitButton);
      return;
    }

    e.currentTarget.submit();
  });

  function resetSubmitButton($submitButton) {
    $submitButton.find("span").addClass("ocultarCargando");
    $submitButton.attr("disabled", false);
  }

  function resetSubmitButton($button) {
    $button.find("span").addClass("ocultarCargando");
    $button.removeAttr("disabled");
  }

  //Verificar producto
  $("#verificarProducto").on("click", function (e) {
    e.preventDefault();
    verificarOkDPI("#dpi", okDPI);
    var idUsuario = $("#idUsuario").val();
    if (idUsuario.length > 0 && okDPI) {
      var $cantidad = $("#inputProducto").val();
      var $producto = $("#inputProductoInfo").val();
      if ($cantidad && $producto) {
        $('button[type="submit"]').find("span").removeClass("ocultarCargando");
        $('button[type="submit"]').attr("disabled", "disabled");
        var form = {
          action: "a_panel_farmaceutico",
          procedimiento: "verificar_canje", //Buscar paciente
          nonce: $("#_wpnonce").val(),
          id_post: atulado_obj.info_post,
          id_usuario: idUsuario,
          cantidadCanje: $cantidad,
          idProducto: $producto,
        };

        $.post(atulado_obj.ajax_url, form).always(function (data) {
          if (data.mensaje) {
            $("#infoCanjes").empty().show(1).html(data.mensaje);
          } else {
            $("#infoCanjes")
              .empty()
              .show(1)
              .html("Error vuelva a intentar más tarde.");
          }
          $('button[type="submit"]').find("span").addClass("ocultarCargando");
          $('button[type="submit"]').removeAttr("disabled");
        });
      } else {
        alertaMensaje("Debe ingresar la cantidad y el producto.");
        $("#inputProducto").addClass("errorInput");
        $("#inputProductoInfo").addClass("errorInput");
      }
    }
  });
  $(document).on("submit", "#formularioVerificarCanje", function (e) {
    e.preventDefault();

    $('button[type="submit"]').find("span").removeClass("ocultarCargando");
    $('button[type="submit"]').attr("disabled", "disabled");

    var idUsuario = $("#idUsuario").val();

    if (!okDPI || !idUsuario) {
      alertaMensaje("Error en el DPI o Passaporte.");
      $('button[type="submit"]').find("span").removeClass("ocultarCargando");
      $('button[type="submit"]').removeAttr("disabled");
    } else {
      e.currentTarget.submit();
    }
  });

  $(document).on("click", "#btnSuscribete", function (e) {
    $("#formularioSuscribete").addClass("was-validated");
  });
  $(document).on("submit", "#formularioSuscribete", function (e) {
    e.preventDefault();
    $('button[type="submit"]').attr("disabled", "disabled");
    e.currentTarget.submit();
  });
  function verificarOkDPI($id, $status) {
    if ($status) {
      $($id).removeClass("is-invalid");
      $($id).addClass("is-valid");
    } else {
      $($id).removeClass("is-valid");
      $($id).addClass("is-invalid");
    }
  }

  $("#inputDPI").focusout(function () {
    var dpi = $(this).val();

    $("#inputDPI").removeClass('is-valid is-invalid');

    if (dpi.length > 0) {
      $('button[type="submit"]').find("span").removeClass("ocultarCargando");
      $('button[type="submit"]').attr("disabled", "disabled");

      $("#inputDPI").attr('disabled', 'disabled');

      var form = {
        action: "a_optener_medicos",
        procedimiento: "verificar_dpi", //Buscar paciente
        nonce: $("#_wpnonce").val(),
        id_post: atulado_obj.info_post,
        dpi: dpi,
      };
      $.post(atulado_obj.ajax_url, form).always(function (data) {
        if (data.mensaje) {
          okDPI = false;
          verificarOkDPI("#inputDPI", okDPI);
        } else {
          okDPI = true;
          verificarOkDPI("#inputDPI", okDPI);
          $('button[type="submit"]').removeAttr('disabled');
        }
        $('button[type="submit"]').find("span").addClass("ocultarCargando");
        $("#inputDPI").removeAttr('disabled');
      });
    }
  });

  // Verificar cédula de dependiente existe al registrarse
  $("#inputDPIDependiente").focusout(function () {
    const dpi = $(this).val();
    $('#inputDPIDependiente').removeClass("is-invalid");
    $('#inputDPIDependiente').removeClass("is-valid");

    if (dpi.length > 4) {
      $('button[type="submit"]').find("span").removeClass("ocultarCargando");
      $('button[type="submit"]').attr("disabled", "disabled");

      var form = {
        action: "a_panel_farmaceutico",
        procedimiento: "verificar_dpi_dependiente",
        nonce: $("#_wpnonce").val(),
        id_post: atulado_obj.info_post,
        dpi: dpi,
      };

      $.post(atulado_obj.ajax_url, form)
        .done(function (response) {
          if (response.data.error) {
            okDPI = false;
            verificarOkDPI("#inputDPIDependiente", okDPI);
            return;
          }

          okDPI = true;
          verificarOkDPI("#inputDPIDependiente", okDPI);          
        })
        .fail(function(error) {
          alert(
            'Ocurrió un error al buscar el número de documento de ' +
            'dependiente, intente de nuevo más tarde.'
          );
        })
        .always(function() {
          $('button[type="submit"]').find("span").addClass("ocultarCargando");
          $('button[type="submit"]').removeAttr("disabled");
        });
    }
  });

  $("#inputCelular").focusout(function () {
    if ($(this).val().length == 8) {
      $(this).removeClass("is-invalid");
      $(this).addClass("is-valid");
    } else {
      $(this).removeClass("is-valid");
      $(this).addClass("is-invalid");
    }
  });
  $("input[type=radio][name=tipoIdentificacion]").change(function () {
    if (this.value == "dpi") {
      $(".tipoIdentificacion").html(this.value);
      $("#inputDPI").attr("placeholder", "Ingrese su DPI");
    } else if (this.value == "pasaporte") {
      $(".tipoIdentificacion").html(this.value);
      $("#inputDPI").attr("placeholder", "Ingrese su PASAPORTE");
    }
  });
  //Busca los departamentos y el codigo de area en la base de datos
  $("#inputPais").on("change", function (info) {
    $("#departamentoSpinner").show(1);
    //Optiene las variables id del post | id del pais para buscar los departamentos
    var form = {
      action: "a_optener_departamentos",
      nonce: $("#_wpnonce").val(),
      id_post: atulado_obj.info_post,
      id_pais: $(this).val(),
    };
    console.log(form);
    $.post(atulado_obj.ajax_url, form, function (data) {
      //Remueve los departamentos
      console.log(data);
      $("#inputDepartamento option").remove();
      //Remueve los departamentos y actualiza el codigo de area
      var html =
        '<input type="hidden" name="codigoArea" class="form-control" type="text" value="' +
        data.pais[0].codigo_area +
        '" >';
      $("#formularioSuscribete").append(html);
      $("#codigo_area").empty().append(data.pais[0].codigo_area);
      //Busca todos los departamentos
      jQuery.each(data.departamentos, function (i, departamento) {
        //Buscar la capital del pais
        var seleccionarDepartamento =
          parseInt(departamento.capital) == 1 ? "selected" : "";
        //Agraga el nuevo departamento
        $("#inputDepartamento").append(
          '<option value="' +
            parseInt(departamento.id) +
            '" ' +
            seleccionarDepartamento +
            ">" +
            departamento.nombre +
            "</option>"
        );
      });
      //Quita el spiner
      $("#departamentoSpinner").hide(1);
    });
  });

  //Busca al medico en la base de datos
  $("#medico").autocomplete({
    source: function (request, response) {
      // Obtener el valor del campo de búsqueda
      var searchTerm = request.term.trim(); // Eliminar espacios en blanco al principio y al final

      // Verificar si la longitud del término de búsqueda es mayor o igual a la longitud mínima definida
      if (searchTerm.length >= 7) {
        $("#doctorSpinner").show(1);
        var buscar_medico = {
          action: "a_optener_medicos",
          procedimiento: "obtenerDoctor",
          nonce: $("#_wpnonce").val(),
          id_post: atulado_obj.info_post,
          medico: searchTerm,
        };

        $.post(atulado_obj.ajax_url, buscar_medico, function (data) {
          var formattedData = data.map(function (item) {
            return {
              label: item.nombre,
              value: item.nombre,
              id: item.id,
              colegiado: item.colegiado,
            };
          });

          response(formattedData);

          if (data.length === 0) {
            $("#id_medico").val("0");
            // $("#nombre_medico").val("");
            $("#doctorSpinner").hide(1);
            $("#alerta-doctor").html(
              "No hay ningún doctor con ese nombre. Por favor, escribalo."
            );
            $("#alerta-doctor").show();
            // $("#medico").val("");
          } else {
            $("#alerta-doctor").hide();
          }

          $("#doctorSpinner").hide(1);
        });
      } else {
        // Si el término de búsqueda no alcanza la longitud mínima, no realizar ninguna acción
        response([]); // Devolver una lista vacía
        $("#id_medico").val("0");
        $("#alerta-doctor").hide();
      }
    },
    minLength: 7,
    select: function (event, ui) {
      // Acciones adicionales cuando se selecciona un elemento de la lista
      $("#id_medico").val(ui.item.id);
      $("#colegiado").val(ui.item.colegiado);
      $("#alerta-doctor").hide();
    },
  });

  //Agrega nuevos doctores y medicamentos al formulario
  $("#agregarProducto").on("click", function () {
    //Valores de los input
    var medicoText = $("#medico").val();
    var medico = $("#medico").val();
    var productoVal = $("#inputProducto").val();
    var productoText = $("#inputProducto option:selected").text();
    var numeroIdRandom = Math.floor(Math.random() * 10000 + 1);
    //Crear input y boton
    $("#doctorAgregar").append(
      '<input id="m' +
        numeroIdRandom +
        '" name="medicos[]" class="form-control" type="text" value="' +
        medico +
        '" readonly>'
    );
    $("#productosAgregar").append(
      '<input id="p' +
        numeroIdRandom +
        '" type="text" class="form-control" type="text" value="' +
        productoText +
        '" readonly>'
    );
    $("#productosAgregar").append(
      '<input id="h' +
        numeroIdRandom +
        '" type="hidden" name="medicamentos[]" class="form-control" type="text" value="' +
        productoVal +
        '" readonly>'
    );
    $("#botonEliminarP").append(
      '<button id="b' +
        numeroIdRandom +
        '" type="button" data-id="' +
        numeroIdRandom +
        '" class="btn btn-danger btn-lg botonEliminar"><i class="far fa-trash-alt"></i></button>'
    );
    //Limpiar input
    $("#medico").val("");
    $("#inputProducto option:eq(0)").prop("selected", true);
    //Eliminar doctores y medicamento
    $(".botonEliminar").on("click", function () {
      var idEliminar = $(this).attr("data-id");
      $("#m" + idEliminar).remove();
      $("#p" + idEliminar).remove();
      $("#h" + idEliminar).remove();
      $(this).remove();
    });
  });
})(jQuery);
