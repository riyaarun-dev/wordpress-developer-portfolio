<?php
/**
 * Theme setup, assets, and shared helpers.
 *
 * @package MediCareHospital
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function medicare_theme_setup() {
	load_theme_textdomain( 'medicare-hospital', MEDICARE_DIR . '/languages' );

	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'automatic-feed-links' );
	add_theme_support( 'custom-logo', array(
		'height'      => 72,
		'width'       => 220,
		'flex-height' => true,
		'flex-width'  => true,
	) );
	add_theme_support( 'html5', array( 'search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script' ) );
	add_theme_support( 'responsive-embeds' );
	add_theme_support( 'align-wide' );
	add_theme_support( 'editor-styles' );
	add_theme_support( 'wp-block-styles' );

	register_nav_menus( array(
		'primary' => __( 'Primary Navigation', 'medicare-hospital' ),
		'footer'  => __( 'Footer Navigation', 'medicare-hospital' ),
	) );

	add_image_size( 'medicare-card', 720, 520, true );
	add_image_size( 'medicare-doctor', 640, 760, true );
}
add_action( 'after_setup_theme', 'medicare_theme_setup' );

function medicare_enqueue_assets() {
	wp_enqueue_style( 'medicare-style', get_stylesheet_uri(), array(), MEDICARE_VERSION );
	wp_enqueue_style( 'medicare-main', MEDICARE_URI . '/assets/css/main.css', array( 'medicare-style' ), MEDICARE_VERSION );
	wp_enqueue_script( 'medicare-main', MEDICARE_URI . '/assets/js/main.js', array(), MEDICARE_VERSION, true );
}
add_action( 'wp_enqueue_scripts', 'medicare_enqueue_assets' );

function medicare_content_width() {
	$GLOBALS['content_width'] = apply_filters( 'medicare_content_width', 1200 );
}
add_action( 'after_setup_theme', 'medicare_content_width', 0 );

/**
 * Safely retrieve an ACF field, with a fallback when ACF is not active.
 *
 * @param string   $key     Field name.
 * @param int|null $post_id Optional post ID.
 * @param mixed    $default Fallback value.
 * @return mixed
 */
function medicare_field( $key, $post_id = null, $default = '' ) {
	if ( function_exists( 'get_field' ) ) {
		$value = get_field( $key, $post_id );
		return ( null !== $value && '' !== $value && false !== $value ) ? $value : $default;
	}

	return $default;
}

/**
 * Return a short excerpt without relying on editor-entered markup.
 *
 * @param int $post_id Post ID.
 * @param int $length  Word count.
 * @return string
 */
function medicare_get_summary( $post_id, $length = 24 ) {
	$excerpt = get_the_excerpt( $post_id );

	if ( ! $excerpt ) {
		$excerpt = get_post_field( 'post_content', $post_id );
	}

	return wp_trim_words( wp_strip_all_tags( $excerpt ), $length );
}
