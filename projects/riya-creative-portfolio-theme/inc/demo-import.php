<?php
/**
 * One-click import of starter portfolio projects.
 *
 * @package RiyaCreative
 */
if ( ! defined( 'ABSPATH' ) ) { exit; }
function riya_demo_projects() {
	$base = 'https://github.com/riyaarun-dev/wordpress-developer-portfolio';
	return array(
		array(
			'title' => 'MediCare Hospital — Custom WordPress Theme', 'slug' => 'medicare-hospital-theme',
			'excerpt' => 'A healthcare theme concept with custom doctor and department content, ACF integration, responsive templates, and a private appointment-request workflow.',
			'content' => '<h2>Project overview</h2><p>A self-initiated custom theme concept for a modern hospital website, built around reusable templates and editable structured content.</p><h2>Technical approach</h2><ul><li>Custom post types for doctors and departments, with archive and single templates.</li><li>ACF field groups registered in PHP.</li><li>Responsive PHP templates and reusable template parts.</li><li>Appointment request handler with nonce verification, validation, sanitization, a honeypot, and private admin records.</li></ul><h2>Current status</h2><p>Static PHP and JavaScript checks have passed. LocalWP functional testing and remaining manual QA are still required. This is a portfolio demonstration, not a production healthcare system.</p>',
			'role' => 'Concept, theme architecture, PHP development, frontend implementation', 'stack' => 'WordPress, PHP, ACF, JavaScript, CSS, MySQL',
			'github' => $base . '/tree/feat/medicare-hospital-theme/projects/medicare-hospital-theme', 'type' => 'Theme Development',
		),
		array(
			'title' => 'Portfolio Gutenberg Blocks', 'slug' => 'portfolio-gutenberg-blocks',
			'excerpt' => 'A custom Gutenberg plugin with configurable Hero, Testimonial, and FAQ blocks, editor controls, Media Library integration, and responsive styles.',
			'content' => '<h2>Project overview</h2><p>A self-initiated block plugin for building flexible service-business and agency pages directly in the WordPress editor.</p><h2>What it includes</h2><ul><li>Hero block with multiple layouts, calls to action, image selection, and visual controls.</li><li>Testimonial block with author details, optional avatar, rating, and layout variations.</li><li>FAQ block with repeatable items and native disclosure behavior.</li></ul><h2>Technical approach</h2><p>Blocks use block metadata, PHP registration, WordPress editor packages, and separated editor/frontend styles. The plugin does not bundle a separate React runtime.</p><h2>Validation</h2><p>See the repository README and LocalWP checklist for setup and manual testing. Static checks do not replace testing in WordPress.</p>',
			'role' => 'Block architecture, PHP registration, editor controls, frontend styling', 'stack' => 'WordPress, Gutenberg, PHP, JavaScript, React APIs, CSS',
			'github' => $base . '/tree/main/projects/custom-gutenberg-blocks', 'type' => 'Gutenberg Development',
		),
		array(
			'title' => 'ACF Service Theme', 'slug' => 'acf-service-theme',
			'excerpt' => 'A lightweight custom WordPress theme with ACF-powered homepage fields, JSON field-group synchronization, and dedicated page, post, archive, and 404 templates.',
			'content' => '<h2>Project overview</h2><p>A service-business theme concept combining custom PHP templates with editable homepage content.</p><h2>Technical approach</h2><ul><li>Front-page template with editable hero title, description, button, and image fields.</li><li>ACF JSON save/load workflow for version-controlled field definitions.</li><li>Separate page, post, archive, index, and 404 templates.</li><li>Escaped text and URL output with responsive styling.</li></ul><h2>Validation</h2><p>Use the project README and LocalWP checklist to install the theme, configure ACF, and verify the homepage fields and navigation.</p>',
			'role' => 'Custom theme development and ACF integration', 'stack' => 'WordPress, PHP, ACF, CSS, MySQL',
			'github' => $base . '/tree/main/projects/acf-service-theme', 'type' => 'Theme Development',
		),
		array(
			'title' => 'WooCommerce Delivery Message', 'slug' => 'woocommerce-delivery-message',
			'excerpt' => 'A WooCommerce extension with an admin settings screen and configurable delivery message on single product pages.',
			'content' => '<h2>Project overview</h2><p>A focused WooCommerce plugin demonstrating a maintainable extension of the product-page experience.</p><h2>Technical approach</h2><ul><li>Settings screen registered through the WordPress Settings API.</li><li>Sanitization of the saved delivery message.</li><li>Output through the WooCommerce single-product summary action.</li><li>Escaped frontend output and conditional stylesheet loading.</li></ul><h2>Validation</h2><p>Install with WooCommerce active and follow the repository checklist to verify the settings screen and product-page output.</p>',
			'role' => 'WooCommerce plugin development', 'stack' => 'WordPress, PHP, WooCommerce, CSS',
			'github' => $base . '/tree/main/projects/woocommerce-delivery-message', 'type' => 'Plugin Development',
		),
	);
}
function riya_add_demo_import_page() {
	add_submenu_page( 'edit.php?post_type=portfolio_project', __( 'Portfolio Starter Content', 'riya-creative' ), __( 'Import Starter Projects', 'riya-creative' ), 'manage_options', 'riya-portfolio-starter', 'riya_render_demo_import_page' );
}
add_action( 'admin_menu', 'riya_add_demo_import_page' );
function riya_render_demo_import_page() {
	if ( ! current_user_can( 'manage_options' ) ) { return; }
	?>
	<div class="wrap"><h1><?php esc_html_e( 'Portfolio Starter Projects', 'riya-creative' ); ?></h1>
	<p><?php esc_html_e( 'Import four editable entries based on your GitHub portfolio. Existing project slugs are skipped.', 'riya-creative' ); ?></p>
	<?php if ( isset( $_GET['imported'] ) ) : ?><div class="notice notice-success is-dismissible"><p><?php printf( esc_html__( 'Imported: %1$d · Already existed: %2$d', 'riya-creative' ), absint( $_GET['imported'] ), absint( $_GET['skipped'] ?? 0 ) ); ?></p></div><?php endif; ?>
	<ul><li>MediCare Hospital — Custom WordPress Theme</li><li>Portfolio Gutenberg Blocks</li><li>ACF Service Theme</li><li>WooCommerce Delivery Message</li></ul>
	<p><?php esc_html_e( 'These are self-initiated demonstrations. Add real screenshots and complete the manual tests before presenting them as fully tested live projects.', 'riya-creative' ); ?></p>
	<form action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" method="post"><input type="hidden" name="action" value="riya_import_demo_projects"><?php wp_nonce_field( 'riya_import_demo_projects', 'riya_import_nonce' ); ?><?php submit_button( __( 'Import Starter Projects', 'riya-creative' ) ); ?></form></div>
	<?php
}
function riya_handle_demo_import() {
	if ( ! current_user_can( 'manage_options' ) ) { wp_die( esc_html__( 'Not allowed.', 'riya-creative' ), '', array( 'response' => 403 ) ); }
	check_admin_referer( 'riya_import_demo_projects', 'riya_import_nonce' );
	$imported = 0; $skipped = 0;
	foreach ( riya_demo_projects() as $project ) {
		if ( get_page_by_path( $project['slug'], OBJECT, 'portfolio_project' ) ) { ++$skipped; continue; }
		$id = wp_insert_post( array( 'post_type' => 'portfolio_project', 'post_status' => 'publish', 'post_title' => $project['title'], 'post_name' => $project['slug'], 'post_excerpt' => $project['excerpt'], 'post_content' => $project['content'] ), true );
		if ( is_wp_error( $id ) ) { continue; }
		update_post_meta( $id, 'project_role', $project['role'] );
		update_post_meta( $id, 'project_stack', $project['stack'] );
		update_post_meta( $id, 'project_github_url', $project['github'] );
		update_post_meta( $id, 'project_demo_url', '' );
		update_post_meta( $id, 'project_year', '2026' );
		update_post_meta( $id, 'project_featured', '1' );
		wp_set_object_terms( $id, $project['type'], 'project_type', false );
		++$imported;
	}
	$url = add_query_arg( array( 'page' => 'riya-portfolio-starter', 'imported' => $imported, 'skipped' => $skipped ), admin_url( 'edit.php?post_type=portfolio_project' ) );
	wp_safe_redirect( $url ); exit;
}
add_action( 'admin_post_riya_import_demo_projects', 'riya_handle_demo_import' );
