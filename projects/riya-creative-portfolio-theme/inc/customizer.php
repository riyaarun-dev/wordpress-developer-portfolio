<?php
/**
 * Portfolio identity settings.
 *
 * @package RiyaCreative
 */
if ( ! defined( 'ABSPATH' ) ) { exit; }
function riya_creative_customize_register( $wp_customize ) {
	$wp_customize->add_section( 'riya_portfolio_identity', array(
		'title' => __( 'Portfolio Identity', 'riya-creative' ),
		'description' => __( 'Edit the introduction and professional links shown on the portfolio.', 'riya-creative' ),
		'priority' => 28,
	) );
	$settings = array(
		'hero_eyebrow' => array( 'label' => __( 'Hero eyebrow', 'riya-creative' ), 'default' => 'WORDPRESS DEVELOPER · OPEN TO REMOTE CONVERSATIONS', 'type' => 'text' ),
		'hero_intro' => array( 'label' => __( 'Hero introduction', 'riya-creative' ), 'default' => 'I build thoughtful WordPress experiences — from custom themes and Gutenberg blocks to plugins and WooCommerce extensions.', 'type' => 'textarea' ),
		'about_intro' => array( 'label' => __( 'Short about text', 'riya-creative' ), 'default' => 'WordPress Developer with 5+ years of experience creating and maintaining websites, custom themes, plugins, and content-driven experiences for agency and business needs.', 'type' => 'textarea' ),
		'contact_email' => array( 'label' => __( 'Professional contact email', 'riya-creative' ), 'default' => '', 'type' => 'email' ),
		'github_url' => array( 'label' => __( 'GitHub URL', 'riya-creative' ), 'default' => 'https://github.com/riyaarun-dev', 'type' => 'url' ),
		'linkedin_url' => array( 'label' => __( 'LinkedIn URL', 'riya-creative' ), 'default' => '', 'type' => 'url' ),
		'resume_url' => array( 'label' => __( 'Resume URL (optional)', 'riya-creative' ), 'default' => '', 'type' => 'url' ),
	);
	foreach ( $settings as $key => $setting ) {
		$type = $setting['type'];
		$sanitize = 'url' === $type ? 'esc_url_raw' : ( 'email' === $type ? 'sanitize_email' : ( 'textarea' === $type ? 'sanitize_textarea_field' : 'sanitize_text_field' ) );
		$wp_customize->add_setting( $key, array( 'default' => $setting['default'], 'sanitize_callback' => $sanitize, 'transport' => 'refresh' ) );
		$wp_customize->add_control( $key, array( 'label' => $setting['label'], 'section' => 'riya_portfolio_identity', 'type' => $type ) );
	}
}
add_action( 'customize_register', 'riya_creative_customize_register' );
