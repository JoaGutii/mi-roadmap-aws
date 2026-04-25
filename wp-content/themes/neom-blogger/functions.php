<?php
// Exit if accessed directly.
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

// BEGIN ENQUEUE PARENT ACTION.
// AUTO GENERATED - Do not modify or remove comment markers above or below:

if ( ! function_exists( 'neom_blogger_locale_css' ) ) :
	function neom_blogger_locale_css( $uri ) {
		if ( empty( $uri ) && is_rtl() && file_exists( get_template_directory() . '/rtl.css' ) ) {
			$uri = get_template_directory_uri() . '/rtl.css';
		}
		return $uri;
	}
endif;
add_filter( 'locale_stylesheet_uri', 'neom_blogger_locale_css' );

// Step 1: Update neom_blogger_theme_setup function.
function neom_blogger_theme_setup() {
    // Check if this is a fresh theme setup by looking for the custom flag.
    if ( ! get_option( 'neom_theme_setup_done' ) ) {
        // Set the default settings for the blogy theme.
       // set_theme_mod( 'neom_archive_blog_design', 'design2' );
        set_theme_mod( 'neom_primary_color_1', '#8b0000' );
        set_theme_mod( 'neom_primary_bg_color_1', '#7a0000' );

        // Mark the theme setup as done by setting the custom flag in the database.
        update_option( 'neom_theme_setup_done', true );
    }
}

// Hook the setup function to the theme activation hook.
add_action( 'after_switch_theme', 'neom_blogger_theme_setup' );


// Hook the setup function.
add_action( 'after_setup_theme', 'neom_blogger_theme_setup' );

// Step 2: Enqueue Styles and Add Inline CSS.
function neom_blogger_theme_enqueue_styles() {
	// Enqueue parent theme style.
	wp_enqueue_style(
		'neom_blogger_parent',
		trailingslashit( get_template_directory_uri() ) . 'style.css',
		array(
			'owl-carousel-min',
			'font-awesome-6',
			'font-awesome-brand',
			'font-awesome-solid',
			'font-awesome-shims',
			'neom-editor-style',
			'neom-skin-default',
			'neom-theme-css',
			'neom-meanmenu',
			'neom-widgets',
			'neom-main',
			'neom-media-query',
			'neom-woocommerce',
			'animate',
			'magnific-popup-min',
			//'neom-dark-color',
			'neom-loading-icon',
		)
	);

	// Enqueue child theme style.
	wp_enqueue_style( 'neom_blogger', trailingslashit( get_stylesheet_directory_uri() ) . 'style.css', array( 'neom_blogger_parent' ), '1.0.0' );

	// Add inline style for custom colors.


	$neom_blogger_primary_color_1          = get_theme_mod( 'neom_primary_color_1', '#8b0000' );
	$neom_blogger_primary_bg_color_1       = get_theme_mod( 'neom_primary_bg_color_1', '#7a0000' );
	$custom_color_css = '
	:root {
		--sp-primary: ' . esc_attr( $neom_blogger_primary_color_1 ) . ';
		--sp-primary2: ' . esc_attr( $neom_blogger_primary_bg_color_1 ) . ';
		--sp-gradient1: linear-gradient( -137deg , ' . esc_attr( $neom_blogger_primary_color_1 ) . ' 0%, #ff0000 100%) !important;
		--sp-gradient2: linear-gradient( -137deg , ' . esc_attr( $neom_blogger_primary_bg_color_1 ) . ' 0%, #400e0e 100%) !important;
	}';
	wp_add_inline_style( 'neom_blogger', $custom_color_css );
}

// Hook the enqueue styles function with a higher priority.
add_action( 'wp_enqueue_scripts', 'neom_blogger_theme_enqueue_styles', 20 );
