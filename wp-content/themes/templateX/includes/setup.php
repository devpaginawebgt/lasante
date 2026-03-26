<?php  

function pwg_setup_theme(){

	add_theme_support('post-thumbnails');
	add_theme_support('title-tag');
	add_theme_support( 'html5', array( 'comment-list', 'comment-form', 'search-form', 'gallery', 'caption' ) );
	add_theme_support('post-formats', array('aside','gallery','image','quote','status','video','audio','chat'));

	register_nav_menu( 'primary', __( 'Menu Principal', 'PWG' ) );
	register_nav_menu( 'secundario', __( 'Menu Secundario', 'PWG' ) );

}