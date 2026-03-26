<div id="contenido_dashboard">
    <h1>Bienvenido</h1>
    <?php 
    	global $wpdb;
		$numeroCanjes=$wpdb->get_row("
					SELECT SUM(cantidad_canjes) AS cantidadTotalCanjes FROM ".$wpdb->prefix."atulado_canjes_admin 
					");
		$numeroCanjes= $numeroCanjes->cantidadTotalCanjes;

		$registros=$wpdb->get_row("
					SELECT COUNT(id) AS cantidadTotalCanjes FROM ".$wpdb->prefix."atulado_canje 
					");
		$registros= $registros->cantidadTotalCanjes;

		$cantidad=$wpdb->get_row("
					SELECT SUM(cantidad) AS cantidadTotalCanjes FROM ".$wpdb->prefix."atulado_canje 
					");
		$cantidad= $cantidad->cantidadTotalCanjes;
    ?>
    <div class="infoPanelesAdmin">
	    <div class="panelInfo">
	    	<p class="tituloAdmin">Canjes realizados</p>
	    	<p class="infoNumeroAdmin"><?php echo $numeroCanjes; ?></p>
	    </div>
	    <div class="panelInfo">
	    	<p class="tituloAdmin">Registros facturas</p>
	    	<p class="infoNumeroAdmin"><?php echo $registros; ?></p>
	    </div>
	    <div class="panelInfo">
	    	<p class="tituloAdmin">Producto vendido</p>
	    	<p class="infoNumeroAdmin"><?php echo $cantidad; ?></p>
	    </div>
    </div>
</div>