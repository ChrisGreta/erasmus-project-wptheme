<?php
/**
 * Theme setup and presentation-only helpers.
 *
 * @package ErasmusProjectUniversal
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function epu_setup() {
	load_theme_textdomain( 'erasmus-project-universal', get_template_directory() . '/languages' );
	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'wp-block-styles' );
	add_theme_support( 'responsive-embeds' );
	add_theme_support( 'editor-styles' );
	add_editor_style( 'assets/css/theme.css' );
	register_nav_menus(
		array(
			'primary' => __( 'Primary navigation', 'erasmus-project-universal' ),
			'footer'  => __( 'Footer navigation', 'erasmus-project-universal' ),
		)
	);
}
add_action( 'after_setup_theme', 'epu_setup' );

function epu_enqueue_styles() {
	$theme = wp_get_theme();
	wp_enqueue_style(
		'erasmus-project-universal-style',
		get_theme_file_uri( 'assets/css/theme.css' ),
		array(),
		$theme->get( 'Version' )
	);
}
add_action( 'wp_enqueue_scripts', 'epu_enqueue_styles' );

function epu_skip_link() {
	echo '<a class="epu-skip-link" href="#main-content">' . esc_html__( 'Skip to content', 'erasmus-project-universal' ) . '</a>';
}
add_action( 'wp_body_open', 'epu_skip_link' );

function epu_empty_companion_shortcode() {
	return '';
}
if ( ! shortcode_exists( 'epc_project_footer' ) ) {
	add_shortcode( 'epc_project_footer', 'epu_empty_companion_shortcode' );
}
if ( ! shortcode_exists( 'epc_language_switcher' ) ) {
	add_shortcode( 'epc_language_switcher', 'epu_empty_companion_shortcode' );
}

function epu_no_results_shortcode() {
	return '<p>' . esc_html__( 'No items were found.', 'erasmus-project-universal' ) . '</p>';
}
add_shortcode( 'epu_no_results', 'epu_no_results_shortcode' );

function epu_search_form_shortcode() {
	return get_search_form( array( 'echo' => false ) );
}
add_shortcode( 'epu_search_form', 'epu_search_form_shortcode' );

function epu_not_found_shortcode() {
	return '<h1>' . esc_html__( 'Page not found', 'erasmus-project-universal' ) . '</h1><p>' . esc_html__( 'The page you requested could not be found. Try searching the website.', 'erasmus-project-universal' ) . '</p>' . epu_search_form_shortcode();
}
add_shortcode( 'epu_not_found', 'epu_not_found_shortcode' );

require get_template_directory() . '/inc/cri-sync.php';
