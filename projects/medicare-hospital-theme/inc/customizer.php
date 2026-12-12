<?php
/**
 * Theme Customizer settings.
 *
 * @package MediCareHospital
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function medicare_customize_register( $wp_customize ) {
	$wp_customize->add_section( 'medicare_contact', array(
		'title'       => __( 'Hospital Contact Details', 'medicare-hospital' ),
		'description' => __( 'Update the contact details shown in the header and footer.', 'medicare-hospital' ),
		'priority'    => 35,
	) );

	$settings = array(
		'medicare_phone' => array(
			'label'   => __( 'Main Phone Number', 'medicare-hospital' ),
			'default' => '+1 (800) 555-0199',
		),
		'medicare_address' => array(
			'label'   => __( 'Hospital Address', 'medicare-hospital' ),
			'default' => __( '123 Wellness Avenue, Your City', 'medicare-hospital' ),
		),
		'medicare_emergency' => array(
			'label'   => __( 'Emergency Notice', 'medicare-hospital' ),
			'default' => __( 'Emergency care available 24/7', 'medicare-hospital' ),
		),
	);

	foreach ( $settings as $id => $setting ) {
		$wp_customize->add_setting( $id, array(
			'default'           => $setting['default'],
			'sanitize_callback' => 'sanitize_text_field',
			'transport'         => 'refresh',
		) );

		$wp_customize->add_control( $id, array(
			'label'   => $setting['label'],
			'section' => 'medicare_contact',
			'type'    => 'text',
		) );
	}
}
add_action( 'customize_register', 'medicare_customize_register' );
