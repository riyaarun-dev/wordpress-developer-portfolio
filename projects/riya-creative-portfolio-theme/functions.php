<?php
/**
 * Theme bootstrap.
 *
 * @package RiyaCreative
 */
if ( ! defined( 'ABSPATH' ) ) { exit; }
define( 'RIYA_CREATIVE_VERSION', '1.0.0' );
define( 'RIYA_CREATIVE_DIR', get_template_directory() );
define( 'RIYA_CREATIVE_URI', get_template_directory_uri() );
foreach ( array( 'theme-setup', 'projects', 'customizer', 'contact', 'demo-import', 'block-editor' ) as $file ) {
	require_once RIYA_CREATIVE_DIR . '/inc/' . $file . '.php';
}
add_action( 'wp_enqueue_scripts', function () {
	$css = RIYA_CREATIVE_DIR . '/assets/css/main.css';
	$js  = RIYA_CREATIVE_DIR . '/assets/js/main.js';
	wp_enqueue_style( 'riya-creative-main', RIYA_CREATIVE_URI . '/assets/css/main.css', array(), file_exists( $css ) ? (string) filemtime( $css ) : RIYA_CREATIVE_VERSION );
	wp_enqueue_script( 'riya-creative-main', RIYA_CREATIVE_URI . '/assets/js/main.js', array(), file_exists( $js ) ? (string) filemtime( $js ) : RIYA_CREATIVE_VERSION, true );
} );
