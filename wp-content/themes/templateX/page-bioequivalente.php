<?php 
/**
 * The template for displaying all single posts
 * Template Name: Equivalentes
 */
get_header();
	//Variables de los paises

	$tipoDocumento='DPI';
	if($_SESSION['pais']=='HN'){
		$tipoDocumento='Cédula';
	}
?>
<main id="contenedor_principal">
	<section id="" class="container">
		<div class="row">
			<div class="col-md-6 infoHome1">
				<div class="row">
					<h1 class="grande">Medicamento Bioequivalente</h1>
					<p class="especialParrafo">Es un medicamento genérico o genérico de marca que ha demostrado científicamente (estudio de bioequivalencia) que contienen el mismo principio activo y se comporta de manera similar en el cuerpo que el medicamento original.</p>
				</div>
			</div>
			<div class="col-md-6 infoImgHome5">
				<div class="row">
					<img class="img-fluid" src="<?php bloginfo('template_directory');?>/images/equivalentes.jpg" alt="Doctor atulado apoyo al paciente">
				</div>
			</div>
		</div>
	</section>
	<section id="ventajasHome" class="container">
		<div class="row">
			<div class="col-md-6 infoImgHome4">
				<div class="row">
				<iframe width="100%" height="515" src="https://www.youtube.com/embed/27DJDU9s8Xo" title="YouTube video player" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen></iframe>
				</div>
			</div>
			<div class="col-md-6 infoHome2">
				<div class="row">
					<h2 class="grande">Estudio de Bioequivalencia</h2>
					<p>Los estudios de bioequivalencia se utilizan como herramienta para demostrar que un 
								medicamento genérico tiene la misma eficacia terapéutica que el medicamento de 
								original o de referencia, existiendo entonces la posibilidad de la intercambiabilidad 
								de uno por otro. De esta forma, se evita la realización de nuevos ensayos clínicos, que 
								resultan muy complejos y costosos de llevar a cabo. Estos estudios se basan en el principio 
								de que en una misma persona, si un mismo principio activo contenido en dos medicamentos 
								similares –el equivalente genérico y el original o de referencia– se absorbe en la misma 
								cantidad y velocidad en sangre, se hallará en el lugar donde ejerce la acción en una 
								concentración similar ejerciendo entonces un efecto terapéutico también similar.</p>
					<p>
					Los estudios de bioequivalencia no son usados exclusivamente para los genéricos, sino también por las compañías innovadoras cuando quieren comercializar una nueva forma farmacéutica de sus medicamentos ya aprobados. La bioequivalencia es una metodología con sólidos fundamentos científicos basada en el principio de que los efectos sistémicos que ocasionan la entrada del medicamento en el organismo. Si se garantiza que el medicamento genérico no sólo tiene la misma cantidad de principio activo, sino que genera una curva de niveles plasmáticos en función del tiempo idéntica a la del innovador, sus efectos sistémicos son los mismos.
					</p>
				</div>
			</div>
		</div>
	</section>
</main>
<?php get_footer(); ?>
