<?php
/**
 * Plugin Name: Portfolio Gutenberg Blocks
 * Description: Three reusable Gutenberg blocks demonstrating custom WordPress Block Editor development.
 * Version: 1.0.0
 * Requires at least: 6.4
 * Requires PHP: 7.4
 * Author: riyaarun-dev
 * License: MIT
 * License URI: https://opensource.org/license/mit/
 * Text Domain: custom-gutenberg-blocks
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'PGB_VERSION', '1.0.0' );
define( 'PGB_URL', plugin_dir_url( __FILE__ ) );
define( 'PGB_PATH', plugin_dir_path( __FILE__ ) );

/**
 * Register editor assets and custom block types.
 *
 * @return void
 */
function pgb_register_blocks() {
	$script_file = PGB_PATH . 'assets/js/blocks.js';
	$style_file  = PGB_PATH . 'assets/css/blocks.css';
	$editor_file = PGB_PATH . 'assets/css/editor.css';

	wp_register_script(
		'pgb-blocks-editor',
		PGB_URL . 'assets/js/blocks.js',
		array( 'wp-blocks', 'wp-element', 'wp-block-editor', 'wp-components', 'wp-i18n' ),
		file_exists( $script_file ) ? (string) filemtime( $script_file ) : PGB_VERSION,
		true
	);

	wp_register_style(
		'pgb-blocks-style',
		PGB_URL . 'assets/css/blocks.css',
		array(),
		file_exists( $style_file ) ? (string) filemtime( $style_file ) : PGB_VERSION
	);

	wp_register_style(
		'pgb-blocks-editor-style',
		PGB_URL . 'assets/css/editor.css',
		array( 'wp-edit-blocks' ),
		file_exists( $editor_file ) ? (string) filemtime( $editor_file ) : PGB_VERSION
	);

	$shared_args = array(
		'editor_script' => 'pgb-blocks-editor',
		'style'         => 'pgb-blocks-style',
		'editor_style'  => 'pgb-blocks-editor-style',
		'supports'      => array(
			'html'  => false,
			'align' => array( 'wide', 'full' ),
		),
	);

	register_block_type(
		'riyaarun/hero',
		array_merge(
			$shared_args,
			array(
				'attributes' => array(
					'heading'         => array( 'type' => 'string', 'default' => 'Build something remarkable.' ),
					'description'     => array( 'type' => 'string', 'default' => 'Introduce your service, product, or important page.' ),
					'buttonText'      => array( 'type' => 'string', 'default' => 'Get started' ),
					'buttonUrl'       => array( 'type' => 'string', 'default' => '#contact' ),
					'alignment'       => array( 'type' => 'string', 'default' => 'center' ),
					'backgroundColor' => array( 'type' => 'string', 'default' => '#172554' ),
					'textColor'       => array( 'type' => 'string', 'default' => '#ffffff' ),
				),
			)
		)
	);

	register_block_type(
		'riyaarun/testimonial',
		array_merge(
			$shared_args,
			array(
				'attributes' => array(
					'quote'  => array( 'type' => 'string', 'default' => 'The team made a real difference to our project.' ),
					'author' => array( 'type' => 'string', 'default' => 'Alex Morgan' ),
					'role'   => array( 'type' => 'string', 'default' => 'Customer' ),
					'rating' => array( 'type' => 'number', 'default' => 5 ),
				),
			)
		)
	);

	register_block_type(
		'riyaarun/faq',
		array_merge(
			$shared_args,
			array(
				'attributes' => array(
					'question'      => array( 'type' => 'string', 'default' => 'How does this work?' ),
					'answer'        => array( 'type' => 'string', 'default' => 'Add a clear answer to this frequently asked question.' ),
					'openByDefault' => array( 'type' => 'boolean', 'default' => false ),
				),
			)
		)
	);
}
add_action( 'init', 'pgb_register_blocks' );
