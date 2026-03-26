<?php
/**
 * The template for displaying the footer
 *
 */
    $year = current_time("Y");
 
	//Variables de los paises
	$codigoArea='502';
	$telefono='2323-0000';
	$telefonoCodigo=$codigoArea.'23230000';
	$celular='4218-0844';
	$celularCodigo=$codigoArea.'42180844';
	$tipoDocumento='DPI';
	$direccion='<p class="tituloInfoF">Dirección</p>
				<p class="infoItemF">2 Calle 23-80 Z 15 Edificio Avante, Oficina 802 Vista Hermosa, Guatemala</p>
				';
	
?>
<footer id="footer">
	<div class="contenidoFooter container">
		<div class="logoFooter">
			<img class="img-fluid" src="<?php bloginfo('template_directory');?>/images/logo_mas_salud.png" alt="Mas Salud - Programa de beneficio para el paciente">
		</div>
		<div class="infoFooter">
			<div class="itemsFooterInfo">
				<p><strong>Programa de beneficio para el paciente</strong></p>
			</div>
			<div class="itemsFooterInfo">
				<p class="tituloInfoF">Email</p>
				<p class="infoItemF">soporte@paginawebguatemala.com</p>
			</div>
			<div class="itemsFooterInfo">
				<p class="tituloInfoF">Teléfono</p>
				<p class="infoItemF"><a class="numeroTel" href="tel:<?php echo $celularCodigo;?>">(<?php echo $codigoArea;?>) <?php echo $celular;?></a></p>
				<p class="infoItemF"><a class="numeroTel" href="tel:<?php echo $telefonoCodigo;?>">(<?php echo $codigoArea;?>) <?php echo $telefono;?></a></p>
				
			</div>
			<div class="itemsFooterInfo">
				<?php echo $direccion;?>
			</div>
		</div>
	</div>
	<div class="derechosReservados">
		<div class="container">
			<div class="row">
				<div class="col-md-6 col-xs-12">
                    &#169; <?php echo $year?> | Desarrollado por <a href="https://paginawebguatemala.com" target="_blank" style="color: white !important;text-decoration: underline !important;">PWG</a>
                </div>
				<div class="col-md-6 col-xs-12 terminosCondiciones">
				<p><a style="color:#ccc" href="https://massalud.farmandina.gt/PROGRAMA_SALUD.pdf" target="_blank">Terminos y condiciones</a></p>
				</div>
			</div>
		</div>
	</div>	
</footer>

<?php 

wp_footer(); ?>
</body>
</html>
