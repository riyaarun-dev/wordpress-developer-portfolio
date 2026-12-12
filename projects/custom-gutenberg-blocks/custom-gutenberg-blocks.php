<?php
/**
 * Plugin Name: Portfolio Gutenberg Blocks
 * Description: Three polished, configurable Gutenberg blocks for agency-style websites.
 * Version: 2.0.0
 * Requires at least: 6.4
 * Requires PHP: 7.4
 * Author: riyaarun-dev
 * License: MIT
 * License URI: https://opensource.org/license/mit/
 * Text Domain: custom-gutenberg-blocks
 *
 * @package PortfolioGutenbergBlocks
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'PGB_VERSION', '2.0.0' );
define( 'PGB_PATH', plugin_dir_path( __FILE__ ) );
define( 'PGB_URL', plugin_dir_url( __FILE__ ) );

/**
 * Register shared styles and individual editor scripts.
 *
 * @return void
 */
function pgb_register_blocks() {
	$scripts = array(
		'pgb-hero-editor'        => 'assets/js/hero.js',
		'pgb-testimonial-editor' => 'assets/js/testimonial.js',
		'pgb-faq-editor'         => 'assets/js/faq.js',
	);

	foreach ( $scripts as $handle => $relative_path ) {
		$path = PGB_PATH . $relative_path;

		wp_register_script(
			$handle,
			PGB_URL . $relative_path,
			array(
				'wp-blocks',
				'wp-element',
				'wp-block-editor',
				'wp-components',
				'wp-i18n',
			),
			file_exists( $path ) ? (string) filemtime( $path ) : PGB_VERSION,
			true
		);

		wp_set_script_translations( $handle, 'custom-gutenberg-blocks' );
	}

	$style_path  = PGB_PATH . 'assets/css/blocks.css';
	$editor_path = PGB_PATH . 'assets/css/editor.css';

	wp_register_style(
		'pgb-blocks-style',
		PGB_URL . 'assets/css/blocks.css',
		array(),
		file_exists( $style_path ) ? (string) filemtime( $style_path ) : PGB_VERSION
	);

	wp_register_style(
		'pgb-blocks-editor-style',
		PGB_URL . 'assets/css/editor.css',
		array( 'wp-edit-blocks' ),
		file_exists( $editor_path ) ? (string) filemtime( $editor_path ) : PGB_VERSION
	);

	register_block_type( PGB_PATH . 'blocks/hero' );
	register_block_type( PGB_PATH . 'blocks/testimonial' );
	register_block_type( PGB_PATH . 'blocks/faq' );
}
add_action( 'init', 'pgb_register_blocks' );
