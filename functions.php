<?php

//Theme CSS
function hmt_themeCSS() {
    wp_enqueue_style( "normalize", get_template_directory_uri() . "/css/normalize.css" );
    wp_enqueue_style( "bootstrap.min", get_template_directory_uri() . "/css/bootstrap.min.css" );
    wp_enqueue_style( "owl.carousel", get_template_directory_uri() . "/css/owl.carousel.css" );
    wp_enqueue_style( "owl.theme", get_template_directory_uri() . "/css/owl.theme.css" );
    wp_enqueue_style( "nerveSlider.min", get_template_directory_uri() . "/css/nerveSlider.min.css" );
    wp_enqueue_style( "font-awesome.min", get_template_directory_uri() . "/css/font-awesome.min.css" );
    wp_enqueue_style( "animate", get_template_directory_uri() . "/css/animate.css" );
    wp_enqueue_style( "fancybox", get_template_directory_uri() . "/css/jquery.fancybox.css" );
    wp_enqueue_style( "google-font", "https://fonts.googleapis.com/css?family=Questrial" );
    wp_enqueue_style( "style", get_template_directory_uri() . "/style.css" );
}
add_action( "wp_enqueue_scripts", "hmt_themeCSS" );



//Theme JS
function hmt_themeJS() {
    wp_enqueue_script( "modernizr", get_template_directory_uri() . "/js/vendor/modernizr-2.8.3.min.js", "", "2.8.3", false );
    wp_enqueue_script( "hmt-plugins", get_template_directory_uri() . "/js/plugins.js", array( 'jquery' ), "0.1", true );
    wp_enqueue_script( "bootstrap.min", get_template_directory_uri() . "/js/bootstrap.min.js", "", "3.3.7", true );
    wp_enqueue_script( "owl.carousel.min", get_template_directory_uri() . "/js/owl.carousel.min.js", "", "0.1", true );
    wp_enqueue_script( "jquery-ui-1.10.2.min", get_template_directory_uri() . "/js/jquery-ui-1.10.2.min.js", "", "1.10.2", true );
    wp_enqueue_script( "jquery.nerveSlider.min", get_template_directory_uri() . "/js/jquery.nerveSlider.min.js", "", "9.5", true );
    wp_enqueue_script( "wow.min", get_template_directory_uri() . "/js/wow.min.js", "", "1.1.3", true );
    wp_enqueue_script( "jquery.smooth-scroll", get_template_directory_uri() . "/js/jquery.smooth-scroll.js", "", "2.0.1", true );
    wp_enqueue_script( "fancybox.pack", get_template_directory_uri() . "/js/jquery.fancybox.pack.js", "", "2.1.5", true );
    wp_enqueue_script( "imagesloaded", get_template_directory_uri() . "/js/imagesloaded.pkgd.min.js", "", "4.1.1", true );
    wp_enqueue_script( "isotope.pkgd", get_template_directory_uri() . "/js/isotope.pkgd.min.js", "", "3.0.1", true );
    wp_enqueue_script( "google-map", "https://maps.googleapis.com/maps/api/js?key=AIzaSyDOc-OYSvSV5GgeYHAu0xAjbA5QwExqjrU", "", "", true );
    wp_enqueue_script( "hmt-main", get_template_directory_uri() . "/js/main.js", "", "0.1", true );
    
    //Data to be passed
    wp_localize_script( 'hmt-main', 'php_vars', array(
        'latitude'  => get_theme_mod( 'latitude-setting' ),
        'longitude' => get_theme_mod( 'longitude-setting' ),
        'header'    => get_theme_mod( 'pointer-heading-setting' ),
        'info'      => get_theme_mod( 'pointer-info-setting' )
    ) );
    
    //HTML5 Shim + Respond.js 
    wp_enqueue_script( 'HTML5-shim', 'https://oss.maxcdn.com/html5shiv/3.7.3/html5shiv.min.js', '', '', false );
    wp_script_add_data( 'HTML5-shim', 'conditional', 'lt IE 9' );
    
    wp_enqueue_script( 'Respond.js', 'https://oss.maxcdn.com/respond/1.4.2/respond.min.js', '', '', false );
    wp_script_add_data( 'Respond.js', 'conditional', 'lt IE 9' );
}
add_action( "wp_enqueue_scripts", "hmt_themeJS" );



// Hide Top Adminbar
add_filter( 'show_admin_bar', '__return_false' ); 



//Theme Supports
add_theme_support( 'menus' );
add_theme_support( 'post-thumbnails' );

// Logo
function theme_prefix_setup() {
	
	add_theme_support( 'custom-logo', array(
		'height'      => 98,
		'width'       => 237,
		'flex-width' => true,
	) );

}
add_action( 'after_setup_theme', 'theme_prefix_setup' );



// Register Menus
function register_my_menus() {   
    register_nav_menus( 
    array( 
      'primary' => __( 'Primary Menu' ),
      'footer' => __( 'Footer Menu' )
    ) 
  ); 
} 
add_action( 'init', 'register_my_menus' );

// Register Sidebar (Widgets)
function hmt_theme_widgets() {
    register_sidebar( array(
        'name' => __( 'Sidebar' ),
        'id' => 'single-sidebar',
        'description' => __( 'This is the Single Post Sidebar area' ),
        'before_widget' => '<div class="sidebar_widget">',
        'after_widget'  => '</div>',
        'before_title'  => '<h5 class="single_sidebar_title">',
        'after_title'   => '</h5>',
    ) );
    
    register_sidebar( array(
        'name' => __( 'Footer Left' ),
        'id' => 'footer-1',
        'description' => __( 'This is the footer left area' ),
        'before_widget' => '<div class="widget">',
        'after_widget'  => '</div>',
        'before_title'  => '<p class="home_consultation_contact">',
        'after_title'   => '</p>',
    ) );
    
    register_sidebar( array(
        'name' => __( 'Footer Center' ),
        'id' => 'footer-2',
        'description' => __( 'This is the footer left area' ),
        'before_widget' => '<div class="widget">',
        'after_widget'  => '</div>',
        'before_title'  => '<p class="hmt_Resources">',
        'after_title'   => '</p>',
    ) );
    
    register_sidebar( array(
        'name' => __( 'Footer Right' ),
        'id' => 'footer-3',
        'description' => __( 'This is the footer left area' ),
        'before_widget' => '<div class="widget">',
        'after_widget'  => '</div>',
        'before_title'  => '<p class="hmt_social">',
        'after_title'   => '</p>',
    ) );
}
add_action( 'widgets_init', 'hmt_theme_widgets' );

// excerpt length
function my_excerpt_length( $length ) { 
  return 35; 
} 
add_filter( 'excerpt_length', 'my_excerpt_length', 999 ); 


// Enqueue comment-reply.js
function xtreme_enqueue_comments_reply() {
	if( get_option( 'thread_comments' ) )  {
		wp_enqueue_script( 'comment-reply' );
	}
}
add_action( 'comment_form_before', 'xtreme_enqueue_comments_reply' );



// Register Custom Navigation Walker
require_once get_template_directory() . '/inc/wp_bootstrap_navwalker.php';

// Theme Options Using Customizer API
require_once get_template_directory() . '/inc/hmt-customize.php';

// Metabox
require_once get_template_directory() . '/inc/metabox/functions.php';
require_once get_template_directory() . '/inc/metabox/init.php';

// Disable content editor for Specific page template
require_once get_template_directory() . '/inc/remove_post_type_support.php';

// Shortcodes
require_once get_template_directory() . '/inc/shortcodes.php';

// Enable shortcodes in text widgets
add_filter('widget_text','do_shortcode');

// Hide VC on Custom Page Template
require_once get_template_directory() . '/inc/VC-hide.php';