jQuery(document).ready(function ($) {
  let autorizacionesExcluidas = new Set();

  // Obtener fecha actual con zona horaria de Guatemala
  const fechaActual = luxon.DateTime.now().setZone("America/Guatemala");

  // Obtener el inicio y fin del mes actual
  const inicioMesActual = fechaActual.startOf("month");
  const finMesActual = fechaActual.endOf("month");

  // Obtener lista de correos
  const listaCorreos = $("#lista-correos");

  // Activar estado de carga inicial en los botones
  activarCargaBotones(true);

  // Filtros de fechas
  $("#form-filtros-liquidacion").on("submit", function (e) {
    e.preventDefault();

    const fechaInicio = $("#fecha-inicio").val();
    const fechaFin = $("#fecha-fin").val();

    const resultado = validarRangoFechas(fechaInicio, fechaFin);

    if (!resultado.valido) {
      Swal.fire({
        icon: "error",
        title: "Por favor verifica las fechas",
        text: resultado.mensaje,
      });
      return;
    }

    $("#titulo-liquidacion").text(
      `Autorizaciones Registradas del ${fechaInicio} al ${fechaFin}`
    );

    activarCargaBotones(true);

    tabla.ajax.reload();
  });

  // Configurar el datepicker para fecha de inicio y fecha de fin
  $("#fecha-inicio")
    .datepicker({
      dateFormat: "dd/mm/yy",
      maxDate: 0,
    })
    .datepicker("setDate", inicioMesActual.toJSDate());

  $("#fecha-fin")
    .datepicker({
      dateFormat: "dd/mm/yy",
      maxDate: 0,
    })
    .datepicker("setDate", finMesActual.toJSDate());

  // Configurar tabla
  const tabla = $("#tabla-liquidacion-autorizaciones").DataTable({
    serverSide: true,
    processing: true,
    ordering: false,
    responsive: true,
    search: {
      return: true,
    },
    ajax: {
      url: atulado_obj.ajax_url,
      type: "POST",
      data: function (d) {
        d.action = "a_administrar_liquidaciones_autorizaciones";
        d.procedimiento = "obtener_datos_liquidacion_cadena";
        d.fecha_inicio = $("#fecha-inicio").val();
        d.fecha_fin = $("#fecha-fin").val();
        d.estado = $("#estado").val();
        d._wpnonce = $("#_wpnonce").val();
      },
      error: function () {
        activarCargaBotones(false);
        Swal.fire("Error", "Error de conexión con el servidor.", "error");
      },
    },
    columns: [
      {
        data: "id",
      },

      {
        data: "paciente",
      },
      {
        data: "farmacia",
      },

      {
        data: "cantidad",
      },
      {
        data: "producto",
      },

      {
        data: "facturas",
      },

      {
        data: "fecha",
      },
      {
        data: "estado",
      },
      {
        data: "id",
        render: function (data, type, row) {
          const disabled = row.estado === "Liquidado" ? "disabled" : "";
          return `
                            <button ${disabled} class="btn btn-sm btn-danger toggle-excluir" data-id="${data}">
                                Excluir
                            </button>
                        `;
        },
      },
    ],
    language: {
      url: "https://cdn.datatables.net/plug-ins/2.3.2/i18n/es-ES.json",
    },
    initComplete: function () {
      $('input[type="search"]').attr("placeholder", "Escribe y presiona Enter");
    },
    rowCallback: function (row, data, index) {
      $(row).removeClass("table-success table-danger");

      if (data.estado === "Liquidado") {
        $(row).addClass("table-success");
      }
    },
    drawCallback: function (settings) {
      $("#tabla-liquidacion-autorizaciones .toggle-excluir").each(function () {
        const id = $(this).data("id");
        const btn = $(this);
        const row = btn.closest("tr");

        if (autorizacionesExcluidas.has(id)) {
          btn
            .removeClass("btn-danger")
            .addClass("btn-secondary")
            .text("Excluido");
          row.addClass("table-danger");
        } else {
          btn
            .removeClass("btn-secondary")
            .addClass("btn-danger")
            .text("Excluir");
          row.removeClass("table-danger");
        }
      });

      activarCargaBotones(false);
    },
  });

  // Botón de toggle para excluir autorización
  $("#tabla-liquidacion-autorizaciones").on(
    "click",
    ".toggle-excluir",
    function () {
      const id = $(this).data("id");
      const btn = $(this);
      const row = btn.closest("tr");

      if (autorizacionesExcluidas.has(id)) {
        autorizacionesExcluidas.delete(id);
        btn.removeClass("btn-secondary").addClass("btn-danger").text("Excluir");
        row.removeClass("table-danger");
      } else {
        autorizacionesExcluidas.add(id);
        btn
          .removeClass("btn-danger")
          .addClass("btn-secondary")
          .text("Excluido");
        row.addClass("table-danger");
      }
    }
  );

  // Botón de liquidación
  $("#btn-liquidacion").on("click", function () {
    const fechaInicio = $("#fecha-inicio").val();
    const fechaFin = $("#fecha-fin").val();

    const resultadoRangoFechas = validarRangoFechas(fechaInicio, fechaFin);

    if (!resultadoRangoFechas.valido) {
      Swal.fire({
        icon: "error",
        title: "Por favor verifica las fechas",
        text: resultadoRangoFechas.mensaje,
      });
      return;
    }

    const listaAutorizacionesExcluidas = Array.from(autorizacionesExcluidas);

    Swal.fire({
      title: "¿Liquidar autorizaciones?",
      text: `Las autorizaciones comprendidas entre el ${fechaInicio} y el ${fechaFin} serán liquidadas, excepto aquellas que estén excluidas.`,
      icon: "warning",
      showCancelButton: true,
      confirmButtonText: "Sí, liquidar",
      cancelButtonText: "Cancelar",
    }).then((result) => {
      if (result.isConfirmed) {
        activarCargaBotones(true, "Por favor espera", "Procesando...");

        Swal.fire({
          title: "Procesando Liquidación...",
          text: "Por favor, espera un momento mientras completamos el proceso.",
          allowOutsideClick: false,
          didOpen: () => {
            Swal.showLoading();
          },
        });

        $.ajax({
          url: atulado_obj.ajax_url,
          type: "POST",
          data: {
            action: "a_administrar_liquidaciones_autorizaciones",
            procedimiento: "generar_liquidacion_cadena",
            fecha_inicio: fechaInicio,
            fecha_fin: fechaFin,
            lista_autorizaciones_excluidas: listaAutorizacionesExcluidas,
            _wpnonce: $("#_wpnonce").val(),
          },
          success: function (response) {
            Swal.close();

            if (response.success) {
              mostrarResumenLiquidacion(response.data.resumen);

              $("#tabla-liquidacion-autorizaciones")
                .DataTable()
                .ajax.reload(null, false);
            } else {
              Swal.fire({
                icon: "warning",
                title: "Atención",
                text:
                  response?.data?.mensaje ||
                  "Ocurrió un error, intenta nuevamente.",
              });
            }
          },
          error: function (xhr) {
            Swal.fire({
              icon: "error",
              title: "Ocurrió un error",
              text:
                xhr.responseJSON?.data?.mensaje ||
                "Error de conexión con el servidor.",
            });
          },
          complete: function () {
            activarCargaBotones(false);
          },
        });
      }
    });
  });

  // ======================== CONFIGURACION LIQUIDACIÓN ==========================
  // Cargar configuración
  $("#btn-ver-configuracion").on("click", function () {
    const btn = $(this);

    btn
      .html(`<i class="fas fa-spinner fa-spin mr-2"></i> Buscando configuración...`)
      .prop("disabled", true);

    Swal.fire({
      title: "Buscando configuración...",
      text: "Por favor, espera un momento mientras cargamos la configuración.",
      allowOutsideClick: false,
      didOpen: () => {
        Swal.showLoading();
      },
    });

    $.ajax({
      url: atulado_obj.ajax_url,
      type: "POST",
      data: {
        action: "a_administrar_liquidaciones_autorizaciones",
        procedimiento: "obtener_configuracion_liquidacion_cadena",
        _wpnonce: $("#_wpnonce").val(),
      },
      success: function (response) {
        Swal.close();

        if (response.success) {
          const config = response.data;

          $("#liquidacion-automatica").val(config.liquidacion_automatica ?? "");
          $("#liquidacion-automatica").trigger("change");
          $("#liquidacion-periodo").val(config.liquidacion_intervalo ?? "");

          if (config.dia_liquidacion_mensual) {
            $("#dia-liquidacion-mensual").val(
              config.dia_liquidacion_mensual ?? ""
            );
          }

          if (config.dia_liquidacion_primera_quincena) {
            $("#dia-liquidacion-primera-quincena").val(
              config.dia_liquidacion_primera_quincena ?? ""
            );
          }

          if (config.dia_liquidacion_segunda_quincena) {
            $("#dia-liquidacion-segunda-quincena").val(
              config.dia_liquidacion_segunda_quincena ?? ""
            );
          }

          $("#liquidacion-periodo").trigger("change");

          $("#lista-correos").empty();

          if (
            config.liquidacion_correos &&
            config.liquidacion_correos.length > 0
          ) {
            config.liquidacion_correos.forEach(function (correo) {
              const nuevoCorreoHtml = generarHtmlCorreo(correo);
              $("#lista-correos").append(nuevoCorreoHtml);
            });
          }

          $("#modal-configuracion-liquidacion").modal("show");
        } else {
          Swal.fire({
            icon: "warning",
            title: "Atención",
            text:
              response?.data?.mensaje || "No se pudo cargar la configuración",
          });
        }
      },
      error: function (xhr) {
        Swal.fire({
          icon: "error",
          title: "Ocurrió un error",
          text:
            xhr.responseJSON?.data?.mensaje ||
            "Error de conexión con el servidor.",
        });
      },
      complete: function () {
        btn.html(`<i class="fas fa-sliders-h mr-2"></i> Modificar Configuración`);
        btn.prop("disabled", false);
      },
    });
  });

  // Agregar correo
  $("#btn-agregar-correo").on("click", function () {
    Swal.fire({
      title: "Agregar nuevo correo",
      input: "email",
      inputPlaceholder: "ejemplo@correo.com",
      showCancelButton: true,
      confirmButtonText: "Agregar",
      cancelButtonText: "Cancelar",
      allowOutsideClick: false,
      allowEnterKey: true,
      inputValidator: (value) => {
        const regex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;

        if (!value) return "Por favor ingresa un correo electrónico";

        correo = value.trim().toLowerCase();

        if (!regex.test(correo)) return "Correo electrónico no válido";

        const existe = listaCorreos
          .find("li[data-correo]")
          .toArray()
          .some((item) => $(item).data("correo").toLowerCase() === correo);

        if (existe) return "Este correo ya fue agregado";
      },
    }).then((res) => {
      if (!res.isConfirmed) return;
      const correo = res.value.trim();
      const nuevoCorreoHtml = generarHtmlCorreo(correo);
      listaCorreos.append(nuevoCorreoHtml);
    });
  });

  // Eliminar correo
  listaCorreos.on("click", ".btn-eliminar-correo", function () {
    $(this).closest(".list-group-item").remove();
  });

  // Guardar configuración
  $("#form-configuracion-liquidacion").on("submit", function (e) {
    e.preventDefault();

    let correos = [];

    const liquidacionAutomatica = $("#liquidacion-automatica").val();

    if (!liquidacionAutomatica) {
      Swal.fire({
        icon: "warning",
        title: "Falta seleccionar una opción",
        text: "Por favor indica si la liquidación será automática.",
      });
      return;
    }

    listaCorreos.find(".list-group-item").each(function () {
      correos.push($(this).data("correo"));
    });

    const data = {
      action: "a_administrar_liquidaciones_autorizaciones",
      procedimiento: "guardar_configuracion_liquidacion_cadena",
      liquidacion_automatica: liquidacionAutomatica,
      correos: correos,
      _wpnonce: $("#_wpnonce").val(),
    };

    if (liquidacionAutomatica === "1") {
      const liquidacionPeriodo = $("#liquidacion-periodo").val();

      if (!liquidacionPeriodo) {
        Swal.fire({
          icon: "warning",
          title: "Falta seleccionar una opción",
          text: "Por favor elige un periodo de liquidación.",
        });
        return;
      }

      data.liquidacion_periodo = liquidacionPeriodo;

      if (liquidacionPeriodo === "mensual") {
        const diaMensual = $("#dia-liquidacion-mensual").val();

        if (!diaMensual) {
          Swal.fire({
            icon: "warning",
            title: "Falta seleccionar el día",
            text: "Por favor selecciona el día de liquidación mensual.",
          });
          return;
        }

        data.dia_liquidacion_mensual = diaMensual;
      } else if (liquidacionPeriodo === "quincenal") {
        const diaPrimeraQuincena = $("#dia-liquidacion-primera-quincena").val();
        const diaSegundaQuincena = $("#dia-liquidacion-segunda-quincena").val();

        if (!diaPrimeraQuincena || !diaSegundaQuincena) {
          Swal.fire({
            icon: "warning",
            title: "Faltan días de liquidación",
            text: "Por favor selecciona ambos días para la liquidación quincenal.",
          });
          return;
        }

        data.dia_liquidacion_primera_quincena = diaPrimeraQuincena;
        data.dia_liquidacion_segunda_quincena = diaSegundaQuincena;
      }
    }

    Swal.fire({
      title: "¿Guardar configuración?",
      text: "Esta configuración se aplicará en las próximas liquidaciones.",
      icon: "warning",
      showCancelButton: true,
      confirmButtonText: "Sí, Confirmar",
      cancelButtonText: "Cancelar",
    }).then((result) => {
      if (result.isConfirmed) {
        $("#btn-guardar-configuracion-liquidacion")
          .html(
            `<i class="fas fa-spinner fa-spin mr-2"></i> Guardando configuración...`
          )
          .prop("disabled", true);

        Swal.fire({
          title: "Guardando configuración...",
          text: "Por favor, espera un momento mientras completamos el proceso.",
          allowOutsideClick: false,
          didOpen: () => {
            Swal.showLoading();
          },
        });

        $.ajax({
          url: atulado_obj.ajax_url,
          type: "POST",
          data: data,
          success: function (response) {
            Swal.close();

            if (response.success) {
              const config = response.data;

              actualizarVistaConfiguracion(config);

              $("#modal-configuracion-liquidacion").modal("hide");

              Swal.fire({
                icon: "success",
                title: "Configuración actualizada",
                text: response.data.mensaje,
                timer: 2000,
                showConfirmButton: false,
              });
            } else {
              Swal.fire({
                icon: "warning",
                title: "Atención",
                text:
                  response?.data?.mensaje ||
                  "Ocurrió un error, intenta nuevamente.",
              });
            }
          },
          error: function (xhr) {
            Swal.fire({
              icon: "error",
              title: "Ocurrió un error",
              text:
                xhr.responseJSON?.data?.mensaje ||
                "Error de conexión con el servidor.",
            });
          },
          complete: function () {
            $("#btn-guardar-configuracion-liquidacion")
              .html(`<i class="fas fa-save mr-1"></i> Guardar Configuración`)
              .prop("disabled", false);
          },
        });
      }
    });
  });

  // Cambiar liquidación automática
  $("#liquidacion-automatica").on("change", function () {
    const esAutomatica = $(this).val();

    if (esAutomatica === "1") {
      $("#liquidacion-periodo").closest(".form-group").removeClass("d-none");
    } else {
      $("#liquidacion-periodo").closest(".form-group").addClass("d-none");
      $("#contenedor-dia-liquidacion-mensual").addClass("d-none");
      $("#contenedor-dia-liquidacion-quincenal").addClass("d-none");

      $("#liquidacion-periodo").val("");
      $("#dia-liquidacion-mensual").val("");
      $("#dia-liquidacion-primera-quincena").val("");
      $("#dia-liquidacion-segunda-quincena").val("");
    }
  });

  // Cambiar periodo de liquidación
  $("#liquidacion-periodo").on("change", function () {
    const periodo = $(this).val();

    $("#contenedor-dia-liquidacion-mensual").addClass("d-none");
    $("#contenedor-dia-liquidacion-quincenal").addClass("d-none");

    if (periodo === "mensual") {
      $("#contenedor-dia-liquidacion-mensual").removeClass("d-none");

      $("#dia-liquidacion-primera-quincena").val("");
      $("#dia-liquidacion-segunda-quincena").val("");
    } else if (periodo === "quincenal") {
      $("#contenedor-dia-liquidacion-quincenal").removeClass("d-none");

      $("#dia-liquidacion-mensual").val("");
    }
  });

  // ======================== FUNCIONES ==========================
  function mostrarResumenLiquidacion(resumen) {
    const productos = resumen.productos || [];

    let totalGeneral = resumen.total_general || 0;

    let html = `
                <div class="row text-center mb-4">

                    <div class="col-md-3 mb-3">
                        <div class="card shadow-sm border-primary">
                            <div class="card-body py-3">
                                <h3 class="text-primary font-weight-bold mb-1">
                                    <i class="fas fa-calendar-alt"></i> Fecha
                                </h3>
                                <p class="mb-0">${resumen.fecha}</p>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-3 mb-3">
                        <div class="card shadow-sm border-info">
                            <div class="card-body py-3">
                                <h3 class="text-info font-weight-bold mb-1">
                                    <i class="fas fa-folder-open"></i> Lote generado
                                </h3>
                                <p class="mb-0">#${resumen.lote}</p>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-3 mb-3">
                        <div class="card shadow-sm border-success">
                            <div class="card-body py-3">
                                <h3 class="text-success font-weight-bold mb-1">
                                    <i class="fas fa-check-circle"></i> Total Liquidado
                                </h3>
                                <p class="mb-0">${resumen.total_general}</p>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-3 mb-3">
                        <div class="card shadow-sm border-danger">
                            <div class="card-body py-3">
                                <h3 class="text-danger font-weight-bold mb-1">
                                    <i class="fas fa-exclamation-triangle"></i> Fallidos
                                </h3>
                                <p class="mb-0">${resumen.total_fallidos}</p>
                            </div>
                        </div>
                    </div>
                </div>

                <hr class="my-4">

                <!-- TÍTULO DE PRODUCTOS -->
                <h3 class="text-center font-weight-bold my-4">
                    <i class="fas fa-box"></i> Productos Liquidados
                </h3>

                <!-- TABLA DE PRODUCTOS -->
                <div class="table-responsive">
                    <table class="table table-striped table-bordered table-hover table-sm">
                        <thead class="bg-dark text-white">
                            <tr class="text-center">
                                <th>Producto</th>
                                <th>Cantidad</th>
                            </tr>
                        </thead>
                        <tbody>
            `;

    productos.forEach((p) => {
      html += `
                <tr>
                    <td>${p.producto}</td>
                    <td class="text-center font-weight-bold">${p.cantidad}</td>
                </tr>
            `;
    });

    html += `
                </tbody>
                    <tfoot class="bg-dark text-white">
                        <tr>
                            <th class="text-center font-weight-bold">Total:</th>
                            <th class="text-center font-weight-bold">${totalGeneral}</th>
                        </tr>
                    </tfoot>
                </table>
            </div>
            `;

    $("#resumen-liquidacion-body").html(html);
    $("#modal-resumen-liquidacion").modal("show");
  }

  // Activar o desactivar botones de carga
  function activarCargaBotones(
    loading = true,
    mensajeBuscarCargando = "Filtrando autorizaciones...",
    mensajeLiquidarCargando = "Filtrando autorizaciones..."
  ) {
    if (loading) {
      $("#buscar-autorizaciones")
        .html(
          `<i class="fas fa-spinner fa-spin mr-2"></i> ${mensajeBuscarCargando}`
        )
        .prop("disabled", true);

      $("#btn-liquidacion")
        .html(
          `<i class="fas fa-spinner fa-spin mr-2"></i> ${mensajeLiquidarCargando}`
        )
        .prop("disabled", true);

      $("#btn-ver-configuracion")
        .html(`<i class="fas fa-sliders-h mr-2"></i> ${mensajeBuscarCargando}`)
        .prop("disabled", true);
    } else {
      $("#buscar-autorizaciones")
        .html('<i class="fas fa-search mr-2"></i> Buscar Autorizaciones')
        .prop("disabled", false);

      $("#btn-liquidacion")
        .html(
          '<i class="fas fa-file-invoice-dollar mr-2"></i> Liquidar autorizaciones'
        )
        .prop("disabled", false);

      $("#btn-ver-configuracion")
        .html('<i class="fas fa-sliders-h mr-2"></i> Modificar Configuración')
        .prop("disabled", false);
    }
  }

  // Validar rango de fechas
  function validarRangoFechas(fechaInicio, fechaFin) {
    if (!fechaInicio || !fechaFin) {
      return {
        valido: false,
        mensaje: "Por favor ingresa ambas fechas para continuar.",
      };
    }

    const formato = /^\d{2}\/\d{2}\/\d{4}$/;

    if (!formato.test(fechaInicio) || !formato.test(fechaFin)) {
      return {
        valido: false,
        mensaje: "Las fechas deben tener el formato DD/MM/YYYY.",
      };
    }

    const inicio = luxon.DateTime.fromFormat(fechaInicio, "dd/MM/yyyy");
    const fin = luxon.DateTime.fromFormat(fechaFin, "dd/MM/yyyy");

    if (!inicio.isValid || !fin.isValid) {
      return {
        valido: false,
        mensaje:
          "Alguna de las fechas no es válida. Verifica que el día, mes y año sean correctos.",
      };
    }

    if (inicio > fin) {
      return {
        valido: false,
        mensaje: "La fecha inicial no puede ser mayor que la fecha final.",
      };
    }

    if (inicio.year !== fin.year || inicio.month !== fin.month) {
      return {
        valido: false,
        mensaje: "Las fechas deben estar dentro del mismo mes.",
      };
    }

    return {
      valido: true,
    };
  }

  // Generar HTML para agregar correo
  function generarHtmlCorreo(correo) {
    return `
    <li class="list-group-item d-flex justify-content-between align-items-center"
        data-correo="${correo}">
      <div class="d-flex align-items-center">
        <i class="fas fa-at text-primary mr-2"></i>
        <span class="font-weight-bold">${correo}</span>
      </div>
      <button type="button" class="btn btn-sm btn-outline-danger btn-eliminar-correo">
        <i class="fas fa-trash"></i>
      </button>
    </li>
  `;
  }

  // Actualizar vista de configuración
  function actualizarVistaConfiguracion(config) {
    const contenedor = $("#contenedor-ejecucion-programada");
    const badgeLiquidacion = $("#badge-liquidacion-automatica");

    if (config.liquidacion_automatica === 1) {
      badgeLiquidacion
        .removeClass("badge-secondary")
        .addClass("badge-success")
        .text("Habilitada");
    } else {
      badgeLiquidacion
        .removeClass("badge-success")
        .addClass("badge-secondary")
        .text("No configurada");
    }

    $("#badge-periodo-liquidacion").text(
      config.liquidacion_periodo || "No configurado"
    );

    const correosAdicionales = config.liquidacion_correos || [];

    const correos =
      correosAdicionales && correosAdicionales.length > 0
        ? correosAdicionales.join(", ")
        : "Ningún correo adicional configurado";

    $("#texto-correos-adicionales").text(correos);

    if (config.liquidacion_automatica == 1) {
      if (config.liquidacion_periodo === "mensual") {
        const diaMensual = config.dia_liquidacion_mensual || "";
        const textoMensual = diaMensual
          ? `Cada mes el día ${diaMensual} a las 10:00 PM`
          : "Sin configurar";

        contenedor.html(`
        <span id="badge-liquidacion-mensual" class="badge badge-info badge-pill px-3 py-2 w-100 text-center text-wrap">
          ${textoMensual}
        </span>
      `);
      } else if (config.liquidacion_periodo === "quincenal") {
        const diaPrimera = config.dia_liquidacion_primera_quincena || "";
        const diaSegunda = config.dia_liquidacion_segunda_quincena || "";

        const textoPrimera = diaPrimera
          ? `Cada día ${diaPrimera} a las 09:00 PM`
          : "Sin configurar";

        const textoSegunda = diaSegunda
          ? `Cada día ${diaSegunda} a las 09:00 PM`
          : "Sin configurar";

        contenedor.html(`
        <div id="contenedor-liquidacion-quincenal" class="d-flex flex-column align-items-start">
          <span id="badge-liquidacion-primera-quincena" class="badge badge-info badge-pill px-3 py-2 mb-2 w-100 text-wrap">
            1ª quincena: ${textoPrimera}
          </span>
          <span id="badge-liquidacion-segunda-quincena" class="badge badge-info badge-pill px-3 py-2 w-100 text-wrap">
            2ª quincena: ${textoSegunda}
          </span>
        </div>
      `);
      }
    } else {
      contenedor.html(`
      <span id="badge-liquidacion-no-configurada" class="badge badge-secondary badge-pill px-3 py-2 w-100 text-center text-wrap">
          Configura la liquidación automática y el período.
      </span>
    `);
    }
  }
});
