<?php
/**
 * Local ACF field groups. Works with the free ACF plugin.
 *
 * @package MediCareHospital
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function medicare_register_acf_fields() {
	if ( ! function_exists( 'acf_add_local_field_group' ) ) {
		return;
	}

	acf_add_local_field_group( array(
		'key'    => 'group_medicare_doctor_profile',
		'title'  => __( 'Doctor Profile', 'medicare-hospital' ),
		'fields' => array(
			array(
				'key' => 'field_medicare_doctor_specialty',
				'label' => __( 'Specialty', 'medicare-hospital' ),
				'name' => 'doctor_specialty',
				'type' => 'text',
				'instructions' => __( 'Example: Cardiologist, Pediatrician, Neurologist.', 'medicare-hospital' ),
				'required' => 1,
			),
			array(
				'key' => 'field_medicare_doctor_credentials',
				'label' => __( 'Credentials', 'medicare-hospital' ),
				'name' => 'doctor_credentials',
				'type' => 'text',
				'instructions' => __( 'Professional credentials displayed below the doctor name.', 'medicare-hospital' ),
			),
			array(
				'key' => 'field_medicare_doctor_experience',
				'label' => __( 'Years of Experience', 'medicare-hospital' ),
				'name' => 'doctor_experience',
				'type' => 'number',
				'min' => 0,
				'max' => 70,
			),
			array(
				'key' => 'field_medicare_doctor_schedule',
				'label' => __( 'Clinic Schedule', 'medicare-hospital' ),
				'name' => 'doctor_schedule',
				'type' => 'textarea',
				'rows' => 3,
				'new_lines' => 'br',
			),
		),
		'location' => array(
			array(
				array(
					'param' => 'post_type',
					'operator' => '==',
					'value' => 'doctor',
				),
			),
		),
		'position' => 'normal',
		'style' => 'default',
		'active' => true,
	) );

	acf_add_local_field_group( array(
		'key'    => 'group_medicare_department_details',
		'title'  => __( 'Department Details', 'medicare-hospital' ),
		'fields' => array(
			array(
				'key' => 'field_medicare_department_intro',
				'label' => __( 'Short Introduction', 'medicare-hospital' ),
				'name' => 'department_intro',
				'type' => 'textarea',
				'rows' => 3,
				'new_lines' => 'br',
			),
			array(
				'key' => 'field_medicare_department_icon',
				'label' => __( 'Icon Character', 'medicare-hospital' ),
				'name' => 'department_icon',
				'type' => 'text',
				'instructions' => __( 'Use a short symbol or emoji, for example +, ♥, or ✚.', 'medicare-hospital' ),
				'maxlength' => 4,
			),
		),
		'location' => array(
			array(
				array(
					'param' => 'post_type',
					'operator' => '==',
					'value' => 'department',
				),
			),
		),
		'position' => 'normal',
		'style' => 'default',
		'active' => true,
	) );
}
add_action( 'acf/init', 'medicare_register_acf_fields' );
