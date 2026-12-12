<?php
/**
 * Custom post types and appointment request handling.
 *
 * @package MediCareHospital
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function medicare_register_content_types() {
	register_post_type( 'doctor', array(
		'labels' => array(
			'name'               => __( 'Doctors', 'medicare-hospital' ),
			'singular_name'      => __( 'Doctor', 'medicare-hospital' ),
			'add_new_item'       => __( 'Add New Doctor', 'medicare-hospital' ),
			'edit_item'          => __( 'Edit Doctor', 'medicare-hospital' ),
			'view_item'          => __( 'View Doctor', 'medicare-hospital' ),
			'search_items'       => __( 'Search Doctors', 'medicare-hospital' ),
			'not_found'          => __( 'No doctors found.', 'medicare-hospital' ),
			'not_found_in_trash' => __( 'No doctors found in Trash.', 'medicare-hospital' ),
		),
		'public'       => true,
		'has_archive'  => true,
		'menu_icon'    => 'dashicons-businessperson',
		'rewrite'      => array( 'slug' => 'doctors' ),
		'show_in_rest' => true,
		'supports'     => array( 'title', 'editor', 'excerpt', 'thumbnail', 'revisions' ),
	) );

	register_post_type( 'department', array(
		'labels' => array(
			'name'               => __( 'Departments', 'medicare-hospital' ),
			'singular_name'      => __( 'Department', 'medicare-hospital' ),
			'add_new_item'       => __( 'Add New Department', 'medicare-hospital' ),
			'edit_item'          => __( 'Edit Department', 'medicare-hospital' ),
			'view_item'          => __( 'View Department', 'medicare-hospital' ),
			'search_items'       => __( 'Search Departments', 'medicare-hospital' ),
			'not_found'          => __( 'No departments found.', 'medicare-hospital' ),
			'not_found_in_trash' => __( 'No departments found in Trash.', 'medicare-hospital' ),
		),
		'public'       => true,
		'has_archive'  => true,
		'menu_icon'    => 'dashicons-heart',
		'rewrite'      => array( 'slug' => 'departments' ),
		'show_in_rest' => true,
		'supports'     => array( 'title', 'editor', 'excerpt', 'thumbnail', 'revisions' ),
	) );

	// Appointment requests are private admin records, not public content.
	register_post_type( 'appointment', array(
		'labels' => array(
			'name'          => __( 'Appointment Requests', 'medicare-hospital' ),
			'singular_name' => __( 'Appointment Request', 'medicare-hospital' ),
			'edit_item'     => __( 'Review Appointment Request', 'medicare-hospital' ),
		),
		'public'              => false,
		'publicly_queryable'  => false,
		'exclude_from_search' => true,
		'show_ui'             => true,
		'show_in_menu'        => true,
		'show_in_rest'        => false,
		'menu_icon'           => 'dashicons-calendar-alt',
		'supports'            => array( 'title' ),
		'capability_type'     => 'post',
		'map_meta_cap'        => true,
	) );
}
add_action( 'init', 'medicare_register_content_types' );

function medicare_handle_appointment_submission() {
	if ( 'POST' !== $_SERVER['REQUEST_METHOD'] ) {
		wp_die( esc_html__( 'Invalid request method.', 'medicare-hospital' ), '', array( 'response' => 405 ) );
	}

	$nonce = isset( $_POST['medicare_appointment_nonce'] )
		? sanitize_text_field( wp_unslash( $_POST['medicare_appointment_nonce'] ) )
		: '';

	if ( ! wp_verify_nonce( $nonce, 'medicare_appointment' ) ) {
		wp_die( esc_html__( 'The form session expired. Please go back and try again.', 'medicare-hospital' ), '', array( 'response' => 403 ) );
	}

	// Honeypot field: real visitors should leave this empty.
	if ( ! empty( $_POST['company_website'] ) ) {
		medicare_appointment_redirect( 'received' );
	}

	$name       = isset( $_POST['patient_name'] ) ? sanitize_text_field( wp_unslash( $_POST['patient_name'] ) ) : '';
	$email      = isset( $_POST['patient_email'] ) ? sanitize_email( wp_unslash( $_POST['patient_email'] ) ) : '';
	$phone      = isset( $_POST['patient_phone'] ) ? sanitize_text_field( wp_unslash( $_POST['patient_phone'] ) ) : '';
	$date       = isset( $_POST['appointment_date'] ) ? sanitize_text_field( wp_unslash( $_POST['appointment_date'] ) ) : '';
	$department = isset( $_POST['department_id'] ) ? absint( wp_unslash( $_POST['department_id'] ) ) : 0;
	$doctor     = isset( $_POST['doctor_id'] ) ? absint( wp_unslash( $_POST['doctor_id'] ) ) : 0;

	$date_object = DateTime::createFromFormat( 'Y-m-d', $date );
	$valid_date  = $date_object && $date_object->format( 'Y-m-d' ) === $date && $date >= current_time( 'Y-m-d' );

	if (
		'' === $name ||
		strlen( $name ) > 120 ||
		! is_email( $email ) ||
		strlen( $email ) > 190 ||
		'' === $phone ||
		strlen( $phone ) > 40 ||
		! preg_match( '/^[0-9+().\\s-]{6,40}$/', $phone ) ||
		! $valid_date ||
		! $department ||
		'department' !== get_post_type( $department ) ||
		( $doctor && 'doctor' !== get_post_type( $doctor ) )
	) {
		medicare_appointment_redirect( 'invalid' );
	}

	$post_id = wp_insert_post( array(
		'post_type'   => 'appointment',
		'post_status' => 'private',
		'post_title'  => sprintf(
			/* translators: 1: patient name, 2: appointment date */
			__( 'Request: %1$s — %2$s', 'medicare-hospital' ),
			$name,
			$date
		),
	), true );

	if ( is_wp_error( $post_id ) ) {
		medicare_appointment_redirect( 'error' );
	}

	update_post_meta( $post_id, '_medicare_patient_name', $name );
	update_post_meta( $post_id, '_medicare_patient_email', $email );
	update_post_meta( $post_id, '_medicare_patient_phone', $phone );
	update_post_meta( $post_id, '_medicare_appointment_date', $date );
	update_post_meta( $post_id, '_medicare_department_id', $department );
	update_post_meta( $post_id, '_medicare_doctor_id', $doctor );

	$admin_email = sanitize_email( get_option( 'admin_email' ) );
	if ( is_email( $admin_email ) ) {
		$subject = __( 'New appointment request received', 'medicare-hospital' );
		$message = sprintf(
			/* translators: 1: patient name, 2: date */
			__( 'A new appointment request was submitted by %1$s for %2$s. Please review it in the WordPress dashboard.', 'medicare-hospital' ),
			$name,
			$date
		);
		wp_mail( $admin_email, $subject, $message );
	}

	medicare_appointment_redirect( 'received' );
}
add_action( 'admin_post_nopriv_medicare_submit_appointment', 'medicare_handle_appointment_submission' );
add_action( 'admin_post_medicare_submit_appointment', 'medicare_handle_appointment_submission' );

function medicare_appointment_redirect( $status ) {
	$referer = wp_get_referer();
	$target  = $referer ? $referer : home_url( '/' );

	wp_safe_redirect( add_query_arg( 'appointment', sanitize_key( $status ), $target ) );
	exit;
}

function medicare_appointment_admin_columns( $columns ) {
	$columns['medicare_date']  = __( 'Requested Date', 'medicare-hospital' );
	$columns['medicare_email'] = __( 'Email', 'medicare-hospital' );
	return $columns;
}
add_filter( 'manage_appointment_posts_columns', 'medicare_appointment_admin_columns' );

function medicare_appointment_admin_column_content( $column, $post_id ) {
	if ( 'medicare_date' === $column ) {
		echo esc_html( get_post_meta( $post_id, '_medicare_appointment_date', true ) );
	}
	if ( 'medicare_email' === $column ) {
		echo esc_html( get_post_meta( $post_id, '_medicare_patient_email', true ) );
	}
}
add_action( 'manage_appointment_posts_custom_column', 'medicare_appointment_admin_column_content', 10, 2 );

function medicare_add_appointment_details_box() {
	add_meta_box(
		'medicare-appointment-details',
		__( 'Request Details', 'medicare-hospital' ),
		'medicare_render_appointment_details_box',
		'appointment',
		'normal',
		'high'
	);
}
add_action( 'add_meta_boxes_appointment', 'medicare_add_appointment_details_box' );

function medicare_render_appointment_details_box( $post ) {
	$department_id = absint( get_post_meta( $post->ID, '_medicare_department_id', true ) );
	$doctor_id     = absint( get_post_meta( $post->ID, '_medicare_doctor_id', true ) );
	$fields = array(
		__( 'Name', 'medicare-hospital' )       => get_post_meta( $post->ID, '_medicare_patient_name', true ),
		__( 'Email', 'medicare-hospital' )      => get_post_meta( $post->ID, '_medicare_patient_email', true ),
		__( 'Phone', 'medicare-hospital' )      => get_post_meta( $post->ID, '_medicare_patient_phone', true ),
		__( 'Preferred date', 'medicare-hospital' ) => get_post_meta( $post->ID, '_medicare_appointment_date', true ),
		__( 'Department', 'medicare-hospital' ) => $department_id ? get_the_title( $department_id ) : '',
		__( 'Doctor', 'medicare-hospital' )     => $doctor_id ? get_the_title( $doctor_id ) : '',
	);
	echo '<table class="widefat striped"><tbody>';
	foreach ( $fields as $label => $value ) {
		echo '<tr><th scope="row">' . esc_html( $label ) . '</th><td>' . esc_html( $value ? $value : '—' ) . '</td></tr>';
	}
	echo '</tbody></table>';
	echo '<p>' . esc_html__( 'Personal contact details: restrict dashboard access and apply a retention policy before using this workflow outside a local demo.', 'medicare-hospital' ) . '</p>';
}
