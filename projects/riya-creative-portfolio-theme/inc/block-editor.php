<?php
/**
 * Gutenberg refinements.
 *
 * @package RiyaCreative
 */
if ( ! defined( 'ABSPATH' ) ) { exit; }
function riya_register_block_styles() {
	register_block_style( 'core/group', array( 'name' => 'riya-soft-card', 'label' => __( 'Soft portfolio card', 'riya-creative' ) ) );
	register_block_style( 'core/button', array( 'name' => 'riya-arrow-button', 'label' => __( 'Arrow button', 'riya-creative' ) ) );
}
add_action( 'init', 'riya_register_block_styles' );
function riya_register_pattern_category() {
	if ( function_exists( 'register_block_pattern_category' ) ) {
		register_block_pattern_category( 'riya-creative', array( 'label' => __( 'Riya Portfolio', 'riya-creative' ) ) );
	}
}
add_action( 'init', 'riya_register_pattern_category' );
