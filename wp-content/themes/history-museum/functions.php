<?php
/**
 * History Museum functions and definitions
 *
 * @package History Museum
 */

if ( ! function_exists( 'history_museum_setup' ) ) :
function history_museum_setup() {
	
	if ( ! isset( $content_width ) )
		$content_width = 640; /* pixels */

    load_theme_textdomain( 'history-museum', get_template_directory() . '/languages' );

	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'title-tag' );
	add_theme_support( 'custom-logo', array(
		'height'      => 240,
		'width'       => 240,
		'flex-height' => true,
	) );
	
	add_theme_support( 'custom-background', array(
		'default-color' => 'ffffff'
	) );
	
	// Add support for Block Styles.
	add_theme_support( 'wp-block-styles' );

	// Add support for full and wide align images.
	add_theme_support( 'align-wide' );
			
	// Add support for responsive embedded content.
	add_theme_support( 'responsive-embeds' );

    add_theme_support('woocommerce');
	
	// Enqueue editor styles.
	add_editor_style( array( 'assets/css/editor-style.css' ) );

	if (! defined('HISTORY_MUSEUM_VERSION')) {
		// Replace the version number of the theme on each release.
		define('HISTORY_MUSEUM_VERSION', wp_get_theme()->get('Version'));
	}

	require get_parent_theme_file_path( '/inc/dashboard/dashboard.php' );

    require get_parent_theme_file_path( '/inc/customizer/customizer.php' );

}
endif; // history_museum_setup
add_action( 'after_setup_theme', 'history_museum_setup' );

function history_museum_scripts() {
	wp_enqueue_style( 'history-museum-basic-style', get_stylesheet_uri() );

	$history_museum_enable_animations = get_option( 'history_museum_enable_animations', true );

    if ( $history_museum_enable_animations ) {
        //animation
		wp_enqueue_script( 'history-museum-wow-js', get_theme_file_uri( '/assets/js/wow.js' ), array( 'jquery' ), true );

		wp_enqueue_style( 'history-museum-animate-css', get_template_directory_uri().'/assets/css/animate.css' );
    }

	//font-awesome
	wp_enqueue_style( 'history-museum-fontawesome', get_template_directory_uri() . '/assets/font-awesome/css/all.css', array(), '5.15.3' );

    wp_style_add_data( 'history-museum-basic-style', 'rtl', 'replace' );

    //homepage slider
	wp_enqueue_style('history-museum-swiper-bundle-css', get_template_directory_uri() . '/assets/css/swiper-bundle.css', array(), HISTORY_MUSEUM_VERSION);

	wp_enqueue_script('history-museum-swiper-bundle-js', get_template_directory_uri() . '/assets/js/swiper-bundle.js', array('jquery'), HISTORY_MUSEUM_VERSION, true);

	// script.js
	wp_enqueue_script('history-museum-main-script', get_template_directory_uri() . '/assets/js/script.js', array('jquery'), HISTORY_MUSEUM_VERSION, true);
}
add_action( 'wp_enqueue_scripts', 'history_museum_scripts' );

function history_museum_enqueue_admin_script($hook) {
    // Enqueue admin JS for notices
    wp_enqueue_script('history-museum-welcome-notice', get_template_directory_uri() . '/inc/dashboard/history-museum-welcome-notice.js', array('jquery'), '', true);
    
    // Localize script to pass data to JavaScript
    wp_localize_script('history-museum-welcome-notice', 'history_museum_localize', array(
        'ajax_url' => admin_url('admin-ajax.php'),
        'nonce' => wp_create_nonce('history_museum_welcome_nonce'),
        'dismiss_nonce' => wp_create_nonce('history_museum_welcome_nonce'), // Nonce for dismissal
        'redirect_url' => admin_url('themes.php?page=history-museum-guide-page')
    ));
}
add_action('admin_enqueue_scripts', 'history_museum_enqueue_admin_script');

function history_museum_admin_theme_style() {
   wp_enqueue_style('history-museum-custom-admin-style', esc_url(get_template_directory_uri()) . '/inc/dashboard/dashboard.css');
}
add_action('admin_enqueue_scripts', 'history_museum_admin_theme_style');

// Block Patterns.
require get_template_directory() . '/block-patterns.php';
require get_template_directory() . '/custom-setting.php';
require get_template_directory() .'/inc/TGM/tgm.php';
require_once get_template_directory() . '/inc/dashboard/welcome-notice.php';