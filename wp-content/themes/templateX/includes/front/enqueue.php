<?php 
function pwg_enqueue() {
	//Registra el contenido
	wp_register_style( 'pwg_normalize', get_template_directory_uri().'/css/normalize.css');
	wp_register_style( 'pwg_bootstrap', get_template_directory_uri().'/css/bootstrap.min.css');
	wp_register_style( 'pwg_style', get_template_directory_uri().'/style.css');
	

	wp_register_style( 'pwg_style_paneles', get_template_directory_uri().'/css/stylePaneles.css');  
	wp_register_style( 'pwg_font_icons', get_template_directory_uri().'/fonts/fontawesome/css/all.css');
	wp_register_style( 'jquery-ui', 'https://code.jquery.com/ui/1.11.2/themes/smoothness/jquery-ui.css' );
	//Carga el contenido
	wp_enqueue_style( 'pwg_normalize' );
	wp_enqueue_style( 'pwg_bootstrap' );
	wp_enqueue_style( 'jquery-ui' ); 
	wp_enqueue_style( 'pwg_style' );
	//Solo carga en los paneles
	@$parents = get_post_ancestors( $post->ID );
	if(@$parents[0]==46 || @$parents[0]==62 || @$parents[0]==99 || @$parents[0]==121){
		wp_enqueue_style( 'pwg_style_paneles' );
	}
	
	wp_enqueue_style( 'pwg_font_icons' );

	//Script
	if(is_page( 14 ) || is_page( 279 ) || is_page( 293 ) || is_page( 12 ) || is_page( 28 ) || is_page( 52 ) || @$parents[0]==121){
		wp_register_script( 'pwg_ajax', get_template_directory_uri().'/js/ajax2.js',['jquery','jquery-ui-autocomplete'], '1.0.0', true );
	}
	//Login
	if(is_page( 39 ) || is_page( 62 )){
		wp_register_script( 'pwg_ajax', get_template_directory_uri().'/js/ajax-login.js',['jquery'], '1.0.0', true );
	}
	
	//

	//AJAX y JS para el panel farmacia
	if(@$parents[0]==46){
		wp_register_script( 'pwg_ajax', get_template_directory_uri().'/js/ajax-panel-farmaceutico7.js',['jquery','jquery-ui-datepicker'], '1.0.0', true );
	}
	//AJAX y JS para el panel Admin
	if(@$parents[0]==62 || @$parents[0]==99){
		wp_register_script( 'pwg_ajax', get_template_directory_uri().'/js/ajax-panel-admin.js',['jquery','jquery-ui-datepicker'], '1.0.0', true );
	}
	wp_register_script( 'pwg_popper_bootstrap', 'https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.14.3/umd/popper.min.js',array('jquery'), false, true );
	wp_register_script( 'pwg_bootstrapJS', get_template_directory_uri().'/js/bootstrap.min.js',array('jquery'), false, true );
	wp_register_script( 'pwg_rellax', get_template_directory_uri().'/js/rellax.min.js');
	wp_register_script( 'pwg_script', get_template_directory_uri().'/js/script.js',array('jquery'), false, true );

	// ******* Script Liquidación *********
	wp_register_script('pwg_liquidacion', get_template_directory_uri() . '/js/liquidacion.v2.js', ['jquery'], false, true);

	// ******* Luxon *********
	wp_register_script('luxon', 'https://cdn.jsdelivr.net/npm/luxon@3/build/global/luxon.min.js', [], null, true);

	//AJAX
	if(is_page( 14 ) || is_page( 279 ) || is_page( 293 ) || is_page( 12 ) || is_page( 28 ) || is_page( 52 )){
		wp_localize_script('pwg_ajax','atulado_obj',[
			'ajax_url'		=> admin_url('admin-ajax.php'),
			'info_post'		=> get_the_ID(),
			'url_template'	=> get_template_directory_uri(),

		]);
	}
	//Login
	if(is_page( 39 )){
		wp_localize_script('pwg_ajax','atulado_obj',[
			'ajax_url'		=> admin_url('admin-ajax.php'),
			'info_post'		=> get_the_ID(),
			'page_redirect'	=> get_permalink(86)
		]);
	}
	if(is_page( 62 ) || @$parents[0]==99){
		$user = new WP_User(get_current_user_id());
		if(@$user->roles[0]=='admin'){
	      $redireccionarID=64;
	    }elseif (@$user->roles[0]=='admin_dependientes') {
	      $redireccionarID=101;
	    }else{
	    	$redireccionarID=101;
	    }
		wp_localize_script('pwg_ajax','atulado_obj',[
			'ajax_url'		=> admin_url('admin-ajax.php'),
			'info_post'		=> get_the_ID(),
			'page_redirect'	=> get_permalink($redireccionarID)
		]);
	}
	//Carga el archivo JS y configura AJAX Panel Farmacia
	if(@$parents[0]==46){
		wp_localize_script('pwg_ajax','atulado_obj',[
			'ajax_url'		=>	admin_url('admin-ajax.php'),
			'info_post'		=> get_the_ID(),
			'url_template'	=> get_template_directory_uri(),
			'page_redirect'	=> get_permalink(get_the_ID())
		]);
	}
	if(@is_page( 218 )){
		wp_localize_script('pwg_script','atulado_obj',[
			'ajax_url'		=>	admin_url('admin-ajax.php'),
			'info_post'		=> get_the_ID(),
			'url_template'	=> get_template_directory_uri(),
			'page_redirect'	=> get_permalink(get_the_ID())
		]);
	}
	//Carga el archivo JS y configura AJAX Panel Admin
	if(@$parents[0]==62 || @$parents[0]==99) {
		wp_localize_script('pwg_ajax','atulado_obj',[
			'ajax_url'		=>	admin_url('admin-ajax.php'),
			'info_post'		=> get_the_ID(),
			'page_redirect'	=> get_permalink(get_the_ID())
		]);
	}
	//Carga
	wp_enqueue_script('jquery');
	if(is_page( 14 ) || is_page( 279 ) || is_page( 293 ) || is_page( 12 ) || is_page( 28 ) || is_page( 52 ) || is_page( 86 ) ){
		wp_enqueue_script('jquery-ui-autocomplete');
		wp_enqueue_script('pwg_ajax'); 
	}
	if(is_page( 39 ) || is_page( 62 ) || @$parents[0]==99){
		wp_enqueue_script('pwg_ajax'); 
	}
	//Carga de los archivos Paneles
	if(@$parents[0]==46){
		wp_enqueue_script('pwg_ajax'); 
	}
	if(@$parents[0]==62 || @$parents[0]==99){
		wp_enqueue_script('pwg_ajax'); 
	}

	// ******* Script Liquidación *********
	if (is_page(136) || is_page(204)) {
		wp_enqueue_script('pwg_liquidacion');
	}

	//Fin
	wp_enqueue_script( 'jquery-ui-datepicker' );
	wp_enqueue_script('pwg_popper_bootstrap');
	wp_enqueue_script('pwg_bootstrapJS');
	wp_enqueue_script('pwg_rellax');
	wp_enqueue_script('pwg_script');

	// ******* Luxon *********
	wp_enqueue_script('luxon'); 
}