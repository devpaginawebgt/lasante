<?php
global $wpdb;
//Resultados default
$idUsuario = get_current_user_id();
$idPais = get_user_meta($idUsuario, 'id_pais', true);
$id_farmacia = get_user_meta($idUsuario, 'id_farmacia', true);

if ($idPais) {
	$pais = $wpdb->get_row("SELECT * FROM " . $wpdb->prefix . "atulado_paises WHERE id=$idPais ORDER BY id ASC");
} else {
	$pais = $wpdb->get_results("SELECT * FROM " . $wpdb->prefix . "atulado_paises ORDER BY id ASC");
}
$departamentoT = 'Departamento';
if ($idPais == 3) {
	$departamentoT = 'Provincia';
	$whereProductos = "panama=3";
	$tipoDocumento = "CÉDULA";
} elseif ($idPais == 2) {
	$whereProductos = "honduras=2";
	$tipoDocumento = "CÉDULA";
} elseif ($idPais == 4) {
	$whereProductos = "nicaragua=4";
	$tipoDocumento = "CÉDULA";
} elseif ($idPais == 5) {
	$departamentoT = 'Provincia';
	$whereProductos = "costarica=5";
	$tipoDocumento = "CÉDULA";
} elseif ($idPais == 1) {
	$whereProductos = "guatemala=1";
	$tipoDocumento = "DPI";
}
$departamentos = $wpdb->get_results("SELECT * FROM " . $wpdb->prefix . "atulado_departamentos where id_pais=$idPais ORDER BY nombre ASC");
// $productos = $wpdb->get_results("SELECT * FROM " . $wpdb->prefix . "atulado_productos WHERE $whereProductos ORDER BY nombre ASC");



if ($id_farmacia == 344 || $id_farmacia == 302) {
	$productos = $wpdb->get_results("
              SELECT * FROM " . $wpdb->prefix . "atulado_productos WHERE $whereProductos AND id NOT IN (37,38,39,40,43,44,33,34) ORDER BY nombre ASC");
} elseif ($id_farmacia == 328 || $id_farmacia == 329) {
	$productos = $wpdb->get_results("
              SELECT * FROM " . $wpdb->prefix . "atulado_productos WHERE $whereProductos AND id NOT IN (43,44,33,34,39,40) ORDER BY nombre ASC");
} elseif ($id_farmacia == 314 || $id_farmacia == 312 || $id_farmacia == 311 || $id_farmacia == 327 || $id_farmacia == 317) {
	$productos = $wpdb->get_results("
              SELECT * FROM " . $wpdb->prefix . "atulado_productos WHERE $whereProductos AND id NOT IN (43,44,33,34,55,56) ORDER BY nombre ASC");
} else {
	$productos = $wpdb->get_results("
              SELECT * FROM " . $wpdb->prefix . "atulado_productos WHERE $whereProductos AND id NOT IN (53,54,55,56) ORDER BY nombre ASC");
}


?>
<div id="contenido_dashboard">
	<h1>Registro de Paciente</h1>


	<div class="col-md-12">

		<form id="formularioSuscribete" method="POST" action="<?php echo esc_url(admin_url('admin-post.php')) ?>">
			<?php
			//Configuraciones 
			wp_nonce_field(get_permalink());
			?>
			<input type="hidden" name="action" value="a_guardar_paciente">
			<input type="hidden" name="post" value="a_guardar_paciente">
			<input type="hidden" name="id_post" value="<?php echo get_the_ID(); ?>">
			<div class="form-group row">
				<h3>Datos del afiliado</h3>
			</div>
			<div class="form-group row">
				<label for="inputPais" class="col-sm-2 col-form-label">País de residencia</label>
				<div class="col-sm-10">
					<select id="inputPais" class="form-control custom-select custom-select-lg" name="pais" required>

						<?php
						if (!$idPais) {
							foreach ($pais as $paises) {
						?>
								<option value="<?php echo $paises->id; ?>"><?php echo $paises->nombre; ?></option>
							<?php
							}
						} else {
							?>
							<option value="<?php echo $pais->id; ?>"><?php echo $pais->nombre; ?></option>
						<?php
						}

						?>
					</select>
				</div>
			</div>
			<div class="form-group row">
				<label for="inputDepartamento" class="col-sm-2 col-form-label"><?php echo $departamentoT; ?></label>
				<div class="col-sm-10">
					<span id="departamentoSpinner" class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>
					<select id="inputDepartamento" class="form-control custom-select custom-select-lg" name="departamento" required>
						<option value="">Seleccione su <?php echo $departamentoT; ?></option>
						<?php
						$codigoArea = '';
						foreach ($departamentos as $departamento) {
							$claseSelectPais = "";
							if ($departamento->capital) {
								$claseSelectPais = "selected";
							}
						?>
							<option value="<?php echo $departamento->id; ?>" <?php echo $claseSelectPais; ?>><?php echo $departamento->nombre; ?></option>
						<?php
						}
						?>
					</select>
				</div>
			</div>
			<div class="form-group row">
				<label for="inputNombre" class="col-sm-2 col-form-label">Código / <?php echo $tipoDocumento; ?> del dependiente</label>
				<div class="col-sm-10">
					<input type="text" minlength="4" id="dpi_dependiente" class="form-control" placeholder="Participa en promociones" name="dpi_dependiente">
					<small><strong id='nombreAfiliado2'></strong></small>
					<small>Particiapa en promociones solo ingresando tu código o <?php echo $tipoDocumento; ?>(Inscripcion de lado izquierdo o click <a class='linkR' href="<?php echo get_permalink(212) ?>">aquí</a>).</small>
					<small id="alertaFormulario"></small>
				</div>
			</div>
			<div class="form-group row">
				<label for="inputNombre" class="col-sm-2 col-form-label">Nombre</label>
				<div class="col-sm-10">
					<input type="text" class="form-control" id="inputNombre" placeholder="Ingrese su nombre" name="nombre" required>
				</div>
			</div>
			<div class="form-group row">
				<label for="inputApellido" class="col-sm-2 col-form-label">Apellido</label>
				<div class="col-sm-10">
					<input type="text" class="form-control" id="inputApellido" placeholder="Ingrese su apellido" name="apellido" required>
				</div>
			</div>

			<div class="form-group row">
				<label for="inputDireccion" class="col-sm-2 col-form-label">Dirección</label>
				<div class="col-sm-10">
					<input type="text" class="form-control" id="inputDireccion" placeholder="Ingrese su dirección" name="direccion" required>
				</div>
			</div>
			<div class="form-group row">
				<label for="inputEmai3" class="col-sm-2 col-form-label">Correo electrónico</label>
				<div class="col-sm-10">
					<input type="email" class="form-control" id="inputEmail" placeholder="Ingrese su correo electrónico" name="mail">
				</div>
			</div>
			<div class="form-group row">
				<label for="inputCelular" class="col-sm-2 col-form-label">Número de celular</label>
				<div class="col-sm-10">
					<div class="input-group mb-2">
						<div class="input-group-prepend">
							<div class="input-group-text">(<span id="codigo_area"><?php echo $pais->codigo_area; ?></span>)</div>
						</div>
						<input type="number" class="form-control" id="inputCelular" onkeypress="return check(event)" minlength="8" placeholder="Ingrese su celular" name="celular" required>
						<div class="valid-feedback" style="font-size: 1.4rem;">
							!Importante¡ recibirá notificaciones cuando se realice el canje del producto.
						</div>
						<div class="invalid-feedback" style="font-size: 1.4rem;">
							!Importante¡ recibirá notificaciones cuando se realice el canje del producto.
						</div>
					</div>
				</div>
			</div>
			<div class="form-group row">
				<label for="inputDias" class="col-sm-2 col-form-label">Fecha de nacimiento</label>
				<div class="col">
					<select id="inputDias" class="form-control custom-select custom-select-lg" name="dia" required>
						<option selected value="">día</option>
						<?php
						for ($dia = 1; $dia <= 31; $dia++) {
						?>
							<option value="<?php echo $dia; ?>"><?php echo $dia; ?></option>
						<?php
						}
						?>
					</select>
				</div>
				<div class="col">
					<select id="inputMeses" class="form-control custom-select custom-select-lg" name="mes" required>
						<option selected value="">mes</option>
						<?php
						for ($dia = 1; $dia <= 12; $dia++) {
						?>
							<option value="<?php echo $dia; ?>"><?php echo $dia; ?></option>
						<?php
						}
						?>
					</select>
				</div>
				<div class="col">
					<select id="inputAnos" class="form-control custom-select custom-select-lg" name="ano" required>
						<option selected value="">año</option>
						<?php
						$currentYear = (int)date("Y");
						$maxYear = $currentYear - 18; // Edad mínima de 18 años
						$minYear = $currentYear - 110; // Edad máxima de 110 años

						for ($year = $maxYear; $year >= $minYear; $year--) {
						?>
							<option value="<?php echo $year; ?>"><?php echo $year; ?></option>
						<?php
						}
						?>
					</select>

				</div>
			</div>
			<fieldset class="form-group">
				<?php

				if ($idPais == 1) {
				?>
					<div class="row">
						<legend class="col-form-label col-sm-2 pt-0">Tipo de identificación</legend>
						<div class="col-sm-10">
							<div class="custom-control custom-radio custom-control-inline">
								<input type="radio" id="customRadioInline1" name="tipoIdentificacion" class="custom-control-input" value="dpi" checked required>
								<label class="custom-control-label" for="customRadioInline1">DPI</label>
							</div>
							<div class="custom-control custom-radio custom-control-inline">
								<input type="radio" id="customRadioInline2" name="tipoIdentificacion" class="custom-control-input" value="pasaporte" required>
								<label class="custom-control-label" for="customRadioInline2">Pasaporte</label>
							</div>
						</div>
					</div
						</fieldset>
					<div class="form-group row">
						<label for="inputDPI" class="col-sm-2 col-form-label">Número de <span class="tipoIdentificacion">DPI</span></label>
						<div class="col-sm-10">
							<input type="text" minlength="4" class="form-control" id="inputDPI" placeholder="Ingrese su DPI" onkeypress="return check(event)" name="dpiPasaporte" required>
							<div class="invalid-feedback">
								Ya esta registrado el DPI o Pasaporte.
							</div>
						</div>
					</div>
				<?php
				} elseif ($idPais == 2) {
				?>
					<div class="row">
						<legend class="col-form-label col-sm-2 pt-0">Tipo de identificación</legend>
						<div class="col-sm-10">
							<div class="custom-control custom-radio custom-control-inline">
								<input type="radio" id="customRadioInline1" name="tipoIdentificacion" class="custom-control-input" value="dpi" checked required>
								<label class="custom-control-label" for="customRadioInline1">CÉDULA</label>
							</div>
							<div class="custom-control custom-radio custom-control-inline">
								<input type="radio" id="customRadioInline2" name="tipoIdentificacion" class="custom-control-input" value="pasaporte" required>
								<label class="custom-control-label" for="customRadioInline2">Pasaporte</label>
							</div>
						</div>
					</div
						</fieldset>
					<div class="form-group row">
						<label for="inputDPI" class="col-sm-2 col-form-label">Número de <span class="tipoIdentificacion">CÉDULA</span></label>
						<div class="col-sm-10">
							<input type="text" class="form-control" id="inputDPI" placeholder="Ingrese su CÉDULA" onkeypress="return check(event)" name="dpiPasaporte" required>
							<div class="invalid-feedback">
								Ya esta registrado LA CÉDULA o Pasaporte.
							</div>
						</div>
					</div>
				<?php
				} elseif ($idPais == 3) {
				?>
					<div class="row">
						<legend class="col-form-label col-sm-2 pt-0">Tipo de identificación</legend>
						<div class="col-sm-10">
							<div class="custom-control custom-radio custom-control-inline">
								<input type="radio" id="customRadioInline1" name="tipoIdentificacion" class="custom-control-input" value="dpi" checked required>
								<label class="custom-control-label" for="customRadioInline1">Cédula </label>
							</div>
							<div class="custom-control custom-radio custom-control-inline">
								<input type="radio" id="customRadioInline2" name="tipoIdentificacion" class="custom-control-input" value="pasaporte" required>
								<label class="custom-control-label" for="customRadioInline2">Pasaporte</label>
							</div>
						</div>
					</div
						</fieldset>
					<div class="form-group row">
						<label for="inputDPI" class="col-sm-2 col-form-label">Número de <span class="tipoIdentificacion">CÉDULA</span></label>
						<div class="col-sm-10">
							<input type="text" class="form-control" id="inputDPI" placeholder="Ingrese su CÉDULA" onkeypress="return check(event)" name="dpiPasaporte" required>
							<div class="invalid-feedback">
								Ya esta registrado LA CÉDULA o Pasaporte.
							</div>
						</div>
					</div>
				<?php
				} elseif ($idPais == 4) {
				?>
					<div class="row">
						<legend class="col-form-label col-sm-2 pt-0">Tipo de identificación</legend>
						<div class="col-sm-10">
							<div class="custom-control custom-radio custom-control-inline">
								<input type="radio" id="customRadioInline1" name="tipoIdentificacion" class="custom-control-input" value="dpi" checked required>
								<label class="custom-control-label" for="customRadioInline1">CÉDULA</label>
							</div>
							<div class="custom-control custom-radio custom-control-inline">
								<input type="radio" id="customRadioInline2" name="tipoIdentificacion" class="custom-control-input" value="pasaporte" required>
								<label class="custom-control-label" for="customRadioInline2">Pasaporte</label>
							</div>
						</div>
					</div
						</fieldset>
					<div class="form-group row">
						<label for="inputDPI" class="col-sm-2 col-form-label">Número de <span class="tipoIdentificacion">CÉDULA</span></label>
						<div class="col-sm-10">
							<input type="text" class="form-control" id="inputDPI" placeholder="Ingrese su CÉDULA" onkeypress="return check(event)" name="dpiPasaporte" required>
							<div class="invalid-feedback">
								Ya esta registrado LA CÉDULA o Pasaporte.
							</div>
						</div>
					</div>
				<?php
				} elseif ($idPais == 5) {
				?>
					<div class="row">
						<legend class="col-form-label col-sm-2 pt-0">Tipo de identificación</legend>
						<div class="col-sm-10">
							<div class="custom-control custom-radio custom-control-inline">
								<input type="radio" id="customRadioInline1" name="tipoIdentificacion" class="custom-control-input" value="dpi" checked required>
								<label class="custom-control-label" for="customRadioInline1">CÉDULA</label>
							</div>
							<div class="custom-control custom-radio custom-control-inline">
								<input type="radio" id="customRadioInline2" name="tipoIdentificacion" class="custom-control-input" value="pasaporte" required>
								<label class="custom-control-label" for="customRadioInline2">Pasaporte</label>
							</div>
						</div>
					</div
						</fieldset>
					<div class="form-group row">
						<label for="inputDPI" class="col-sm-2 col-form-label">Número de <span class="tipoIdentificacion">CÉDULA (ID 9 dígitos)</span></label>
						<div class="col-sm-10">
							<input type="text" class="form-control" id="inputDPI" placeholder="Ingrese su CÉDULA" onkeypress="return check(event)" name="dpiPasaporte" required>
							<div class="invalid-feedback">
								Ya esta registrado LA CÉDULA o Pasaporte.
							</div>
						</div>
					</div>
				<?php
				}
				?>


				<hr>

				<div class="form-group row">
					<h2 class="text-center font-weight-bold">Información para el programa</h3>
				</div>

				<div class="form-group row">


					<label for="inputDireccion" class="col-sm-3 col-form-label">Medicamento</label>
					<div class="col-sm-9">

						<div class="input-group mb-2">
							<div class="input-group-prepend">
								<div class="input-group-text"><i class="fas fa-briefcase-medical"></i></div>
							</div>
							<select id="inputProducto" class="form-control custom-select custom-select-lg" name="medicamento" required>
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

					</div>
				</div>

				<hr>





				<fieldset class="form-group">
					<div class="row">
						<legend class="col-form-label col-sm-3 pt-0">¿Ha consumido medicamentos del programa?</legend>
						<div class="col-sm-9">
							<div class="custom-control custom-radio custom-control-inline">
								<input type="radio" id="customRadioInline3" name="consumoPrograma" class="custom-control-input" value="1">
								<label class="custom-control-label" for="customRadioInline3">SI</label>
							</div>
							<div class="custom-control custom-radio custom-control-inline">
								<input type="radio" id="customRadioInline4" name="consumoPrograma" class="custom-control-input" value="0">
								<label class="custom-control-label" for="customRadioInline4">NO</label>
							</div>
						</div>
					</div>
				</fieldset>
				<div class="form-group row">
					<legend class="col-form-label col-sm-3 pt-0">He leído los Términos y Condiciones del programa</legend>
					<div class="col-sm-3">
						<div class="form-check">
							<input class="form-check-input" type="checkbox" id="checkTerminosCondiciones" name="terminosCondiciones" required>
							<label class="form-check-label" for="checkTerminosCondiciones">
								Acepto los terminos y condiciones
							</label>
						</div>
					</div>
				</div>
				<div class="form-group row">
					<div class="col-sm-10">
						<div class="row">
							<button id="btnSuscribete" type="submit" class="btn btn-primary btn-lg">Suscríbete</button>
						</div>
					</div>
				</div>
		</form>

	</div>

</div>
<script>
	function check(e) {
		tecla = (document.all) ? e.keyCode : e.which;

		//Tecla de retroceso para borrar, siempre la permite
		if (tecla == 8) {
			return true;
		}

		// Patron de entrada, en este caso solo acepta numeros y letras
		patron = /[A-Za-z0-9]/;
		tecla_final = String.fromCharCode(tecla);
		return patron.test(tecla_final);
	}
</script>