<?php
/**
 * Template helpers.
 *
 * @package MediCareHospital
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function medicare_posted_on() {
	printf(
		'<time class="entry-date" datetime="%1$s">%2$s</time>',
		esc_attr( get_the_date( DATE_W3C ) ),
		esc_html( get_the_date() )
	);
}

function medicare_appointment_notice() {
	if ( empty( $_GET['appointment'] ) ) {
		return;
	}

	$status = sanitize_key( wp_unslash( $_GET['appointment'] ) );
	$notices = array(
		'received' => array( 'success', __( 'Your appointment request has been received. Our team will contact you to confirm the details.', 'medicare-hospital' ) ),
		'invalid'  => array( 'error', __( 'Please check the form details and try again.', 'medicare-hospital' ) ),
		'error'    => array( 'error', __( 'We could not save your request. Please try again later.', 'medicare-hospital' ) ),
	);

	if ( isset( $notices[ $status ] ) ) {
		printf(
			'<div class="notice notice--%1$s" role="status">%2$s</div>',
			esc_attr( $notices[ $status ][0] ),
			esc_html( $notices[ $status ][1] )
		);
	}
}
