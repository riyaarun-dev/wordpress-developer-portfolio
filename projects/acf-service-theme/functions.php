<?php
/**
 * Theme setup and asset registration.
 *
 * @package PortfolioACFServiceTheme
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Configure theme supports and navigation.
 *
 * @return void
 */
function past_theme_setup() {
	load_theme_textdomain( 'portfolio-acf-service-theme', get_template_directory() . '/languages' );

	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'custom-logo' );
	add_theme_support( 'align-wide' );
	add_theme_support( 'responsive-embeds' );
	add_theme_support(
		'html5',
		array( 'search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script' )
	);

	register_nav_menus(
		array(
			'primary' => __( 'Primary Menu', 'portfolio-acf-service-theme' ),
		)
	);
}
add_action( 'after_setup_theme', 'past_theme_setup' );

/**
 * Enqueue the theme stylesheet.
 *
 * @return void
 */
function past_enqueue_assets() {
	$relative_path = '/assets/css/theme.css';
	$file_path     = get_theme_file_path( $relative_path );
	$version       = file_exists( $file_path ) ? (string) filemtime( $file_path ) : '1.0.0';

	wp_enqueue_style(
		'past-theme-style',
		get_theme_file_uri( $relative_path ),
		array(),
		$version
	);
}
add_action( 'wp_enqueue_scripts', 'past_enqueue_assets' );

/**
 * Configure ACF JSON save and load locations.
 *
 * @param array $paths Existing ACF JSON save paths.
 * @return array
 */
function past_acf_json_save_point( $paths ) {
	$paths[] = get_stylesheet_directory() . '/acf-json';
	return $paths;
}
add_filter( 'acf/settings/save_json', 'past_acf_json_save_point' );

/**
 * Add the theme ACF JSON directory to load paths.
 *
 * @param array $paths Existing ACF JSON load paths.
 * @return array
 */
function past_acf_json_load_point( $paths ) {
	$paths[] = get_stylesheet_directory() . '/acf-json';
	return $paths;
}
add_filter( 'acf/settings/load_json', 'past_acf_json_load_point' );
