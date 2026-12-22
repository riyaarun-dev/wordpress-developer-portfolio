<?php
/**
 * Portfolio project post type, taxonomy, and metadata.
 *
 * @package RiyaCreative
 */
if ( ! defined( 'ABSPATH' ) ) { exit; }
function riya_register_project_content() {
	register_post_type( 'portfolio_project', array(
		'labels' => array(
			'name' => __( 'Projects', 'riya-creative' ), 'singular_name' => __( 'Project', 'riya-creative' ),
			'add_new_item' => __( 'Add New Project', 'riya-creative' ), 'edit_item' => __( 'Edit Project', 'riya-creative' ),
			'menu_name' => __( 'Portfolio Projects', 'riya-creative' ), 'not_found' => __( 'No projects found.', 'riya-creative' ),
		),
		'public' => true, 'has_archive' => 'work', 'menu_icon' => 'dashicons-portfolio',
		'rewrite' => array( 'slug' => 'work', 'with_front' => false ), 'show_in_rest' => true,
		'supports' => array( 'title', 'editor', 'excerpt', 'thumbnail', 'revisions' ),
	) );
	register_taxonomy( 'project_type', array( 'portfolio_project' ), array(
		'labels' => array( 'name' => __( 'Project Types', 'riya-creative' ), 'singular_name' => __( 'Project Type', 'riya-creative' ) ),
		'public' => true, 'hierarchical' => true, 'show_in_rest' => true, 'rewrite' => array( 'slug' => 'project-type' ),
	) );
}
add_action( 'init', 'riya_register_project_content' );

function riya_project_meta_fields() {
	return array(
		'project_role' => array( 'label' => __( 'My role', 'riya-creative' ), 'type' => 'text' ),
		'project_stack' => array( 'label' => __( 'Technology stack (comma separated)', 'riya-creative' ), 'type' => 'text' ),
		'project_github_url' => array( 'label' => __( 'GitHub repository URL', 'riya-creative' ), 'type' => 'url' ),
		'project_demo_url' => array( 'label' => __( 'Live demo URL (optional)', 'riya-creative' ), 'type' => 'url' ),
		'project_year' => array( 'label' => __( 'Project year', 'riya-creative' ), 'type' => 'text' ),
		'project_featured' => array( 'label' => __( 'Feature on homepage', 'riya-creative' ), 'type' => 'checkbox' ),
	);
}
function riya_add_project_meta_box() {
	add_meta_box( 'riya-project-details', __( 'Project Details', 'riya-creative' ), 'riya_render_project_meta_box', 'portfolio_project', 'normal', 'high' );
}
add_action( 'add_meta_boxes_portfolio_project', 'riya_add_project_meta_box' );
function riya_render_project_meta_box( $post ) {
	wp_nonce_field( 'riya_save_project_details', 'riya_project_nonce' );
	foreach ( riya_project_meta_fields() as $key => $field ) {
		$value = get_post_meta( $post->ID, $key, true );
		echo '<p>';
		if ( 'checkbox' === $field['type'] ) {
			echo '<label><input type="checkbox" name="' . esc_attr( $key ) . '" value="1" ' . checked( $value, '1', false ) . '> ' . esc_html( $field['label'] ) . '</label>';
		} else {
			echo '<label for="' . esc_attr( $key ) . '"><strong>' . esc_html( $field['label'] ) . '</strong></label><br>';
			echo '<input class="widefat" id="' . esc_attr( $key ) . '" name="' . esc_attr( $key ) . '" type="' . esc_attr( $field['type'] ) . '" value="' . esc_attr( $value ) . '">';
		}
		echo '</p>';
	}
	echo '<p class="description">' . esc_html__( 'Add a featured image for the project card. Use the main editor for the case study.', 'riya-creative' ) . '</p>';
}
function riya_save_project_details( $post_id ) {
	if ( ! isset( $_POST['riya_project_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['riya_project_nonce'] ) ), 'riya_save_project_details' ) ) { return; }
	if ( ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) || ! current_user_can( 'edit_post', $post_id ) ) { return; }
	foreach ( riya_project_meta_fields() as $key => $field ) {
		if ( 'checkbox' === $field['type'] ) { update_post_meta( $post_id, $key, isset( $_POST[ $key ] ) ? '1' : '0' ); continue; }
		if ( ! isset( $_POST[ $key ] ) ) { delete_post_meta( $post_id, $key ); continue; }
		$value = wp_unslash( $_POST[ $key ] );
		update_post_meta( $post_id, $key, 'url' === $field['type'] ? esc_url_raw( $value ) : sanitize_text_field( $value ) );
	}
}
add_action( 'save_post_portfolio_project', 'riya_save_project_details' );
function riya_get_project_stack( $post_id = 0 ) {
	$raw = get_post_meta( $post_id ? $post_id : get_the_ID(), 'project_stack', true );
	return $raw ? array_filter( array_map( 'trim', explode( ',', $raw ) ) ) : array();
}
function riya_get_project_terms( $post_id = 0 ) {
	$terms = get_the_terms( $post_id ? $post_id : get_the_ID(), 'project_type' );
	return ( $terms && ! is_wp_error( $terms ) ) ? $terms : array();
}
