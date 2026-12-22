<?php
/**
 * Theme setup.
 *
 * @package RiyaCreative
 */
if ( ! defined( 'ABSPATH' ) ) { exit; }
function riya_creative_setup() {
	load_theme_textdomain( 'riya-creative', get_template_directory() . '/languages' );
	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'automatic-feed-links' );
	add_theme_support( 'custom-logo', array( 'height' => 90, 'width' => 260, 'flex-height' => true, 'flex-width' => true ) );
	add_theme_support( 'html5', array( 'search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script' ) );
	add_theme_support( 'align-wide' );
	add_theme_support( 'responsive-embeds' );
	add_theme_support( 'wp-block-styles' );
	add_theme_support( 'editor-styles' );
	add_editor_style( 'assets/css/editor.css' );
	add_image_size( 'riya-project-card', 900, 680, true );
	add_image_size( 'riya-project-feature', 1600, 1000, true );
	register_nav_menus( array( 'primary' => __( 'Primary Navigation', 'riya-creative' ), 'footer' => __( 'Footer Navigation', 'riya-creative' ) ) );
}
add_action( 'after_setup_theme', 'riya_creative_setup' );
