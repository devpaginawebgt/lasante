<?php 
/**
 * The template for displaying all single posts
 * Template Name: Farmacias
 */
get_header();
//Buscar departamentos y farmacias
global $wpdb;

$paisSelect = 'Guatemala';
$paisId = 1;
if ($_SESSION['pais'] == 'HN') {
    $paisSelect = 'Honduras';
    $paisId = 2;
} elseif ($_SESSION['pais'] == 'PA') {
    $paisSelect = 'Panamá';
    $paisId = 3;
} elseif ($_SESSION['pais'] == 'NI') {
    $paisSelect = 'Nicaragua';
    $paisId = 4;
} elseif ($_SESSION['pais'] == 'CR') {
    $paisSelect = 'Costa Rica';
    $paisId = 5;
} elseif ($_SESSION['pais'] == 'DO') {
    $paisSelect = 'Dominicana';
    $paisId = 6;
}

$tablaCadenas=$wpdb->prefix.'atulado_cadena';
$cadenas=$wpdb->get_results("SELECT * FROM ".$tablaCadenas." where id!=3 ORDER BY cadena ASC");

$tablaDepartamentos=$wpdb->prefix.'atulado_departamentos';
$departamentos=$wpdb->get_results("SELECT * FROM ".$tablaDepartamentos." Where id_pais=1 ORDER BY nombre ASC");

$tablaFarmacias = $wpdb->prefix . 'farmacias_afiliadas';
$farmacias = $wpdb->get_results(
    $wpdb->prepare("SELECT * FROM $tablaFarmacias WHERE id_pais = %d", $paisId)
);
?>

<style>
    #logoFarmacias img {
    width: 150px;
    height: 150px;
    object-fit: contain;
    transition: transform 0.3s ease, box-shadow 0.3s ease;
    margin: 10px auto;
    display: block;
}

#logoFarmacias a:hover img {
    transform: scale(1.1);
    box-shadow: 0 4px 10px rgba(0, 0, 0, 0.2);
}
</style>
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
          			<p class="especialParrafo">El programa <img class="logoImg" src="<?php bloginfo('template_directory');?>/images/logo_mas_salud.png" alt="Mas Salud">, tendrá vigencia y cobertura a nivel nacional (<?php echo $paisSelect; ?>), en todas aquellas Farmacias y sus respectivas sucursales, previamente autorizadas por escrito. Será responsabilidad del paciente, verificar y respetar las farmacias incluidas dentro del programa, como las únicas autorizadas a poder gozar de los beneficios del programa.</p>
				</div>
			</div>
		</div>
		<?php if ($paisId == 1): ?>
        <div id="buscardoFarmacias">
            <form id="formularioBuscarFarmacia">
                <?php wp_nonce_field(get_permalink()); ?>
                <div class="form-row">
                    <div class="form-group col-md-4">
                        <label for="seleccionaCadena2">Seleccione la cadena farmacias</label>
                        <select id="seleccionaCadena2" class="form-control custom-select-lg">
                            <option value="999" selected>Todas las farmacias</option>
                            <?php foreach ($cadenas as $cadena): ?>
                                <option value="<?php echo $cadena->id ?>"><?php echo esc_html($cadena->cadena) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="form-group col-md-4">
                        <label for="seleccionaDepartamento2">Seleccione el departamento</label>
                        <select id="seleccionaDepartamento2" class="form-control custom-select-lg">
                            <?php foreach ($departamentos as $departamento): 
                                $seleccionar = $departamento->capital == 1 ? 'selected' : ''; ?>
                                <option value="<?php echo $departamento->id ?>" <?php echo $seleccionar; ?>>
                                    <?php echo esc_html($departamento->nombre) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-md-2 botonBuscarFarmacias">
                        <button id="btnBuscarFarmacias" type="submit" class="btn btn-primary btn-lg">
                            <span id="spinnerEditarFarmacia2" class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>
                            Buscar
                        </button>
                    </div>
                </div>
            </form>
        </div>
        <?php endif; ?>

        <div id="infoFarmacias" class="row">
            <div class="col-md-12">
                <div id="alertaFarmacias2" class="alert alert-primary" role="alert"></div>
				<div id="cargandoTabla2" class="justify-content-center">
				  	<div class="spinner-grow text-primary" role="status">
				  		<span class="sr-only">Loading...</span>
					</div>
					<div class="spinner-grow text-primary" role="status">
				  		<span class="sr-only">Loading...</span>
					</div>
					<div class="spinner-grow text-primary" role="status">
				  		<span class="sr-only">Loading...</span>
					</div>
				</div>
                <table id="contenedorFarmacias2" class="table table-striped">
                    <thead>
                        <tr>
                            <th scope="col">#</th>
                            <th scope="col">Sucursal</th>
                            <th scope="col">Dirección</th>
                            <th scope="col">Teléfono</th>
                        </tr>
                    </thead>
                    <tbody id="contenedorInfoFarmacias2">
                    </tbody>
                </table>
            </div>
        </div>
        
        <!-- Logos de farmacias desde la base de datos -->
        <?php if (!empty($farmacias)) : ?>
            <div id="logoFarmacias" class="row mt-4">
                <?php foreach ($farmacias as $farmacia): ?>
                    <div class="col-md-2 mb-3 text-center">
                        <a href="<?php echo esc_url($farmacia->url_web); ?>" target="_blank">
                            <img class="img-fluid" src="<?php echo esc_url(get_template_directory_uri() . '/' . $farmacia->url_logo); ?>" alt="<?php echo esc_attr($farmacia->nombre); ?>">
                        </a>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
	</section>
</main>
<?php get_footer(); ?>