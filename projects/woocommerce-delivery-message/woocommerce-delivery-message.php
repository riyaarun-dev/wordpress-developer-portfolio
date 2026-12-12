<?php
/**
 * Plugin Name: Portfolio WooCommerce Delivery Message
 * Description: Adds an editable delivery message to WooCommerce single product pages.
 * Version: 1.0.0
 * Requires at least: 6.0
 * Requires PHP: 7.4
 * Author: riyaarun-dev
 * License: MIT
 * License URI: https://opensource.org/license/mit/
 * Text Domain: woocommerce-delivery-message
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Register the plugin setting.
 *
 * @return void
 */
function pwdm_register_setting() {
	register_setting(
		'pwdm_settings',
		'pwdm_delivery_message',
		array(
			'type'              => 'string',
			'sanitize_callback' => 'sanitize_text_field',
			'default'           => __( 'Delivery options are shown at checkout.', 'woocommerce-delivery-message' ),
		)
	);
}
add_action( 'admin_init', 'pwdm_register_setting' );

/**
 * Add a settings screen under WooCommerce when it is available.
 *
 * @return void
 */
function pwdm_add_settings_page() {
	if ( ! class_exists( 'WooCommerce' ) ) {
		return;
	}

	add_submenu_page(
		'woocommerce',
		__( 'Delivery Message', 'woocommerce-delivery-message' ),
		__( 'Delivery Message', 'woocommerce-delivery-message' ),
		'manage_woocommerce',
		'pwdm-delivery-message',
		'pwdm_render_settings_page'
	);
}
add_action( 'admin_menu', 'pwdm_add_settings_page' );

/**
 * Render the settings screen.
 *
 * @return void
 */
function pwdm_render_settings_page() {
	if ( ! current_user_can( 'manage_woocommerce' ) ) {
		return;
	}

	$message = get_option(
		'pwdm_delivery_message',
		__( 'Delivery options are shown at checkout.', 'woocommerce-delivery-message' )
	);
	?>
	<div class="wrap">
		<h1><?php esc_html_e( 'Product Delivery Message', 'woocommerce-delivery-message' ); ?></h1>
		<p><?php esc_html_e( 'Set the message displayed on single product pages.', 'woocommerce-delivery-message' ); ?></p>
		<form method="post" action="options.php">
			<?php settings_fields( 'pwdm_settings' ); ?>
			<table class="form-table" role="presentation">
				<tr>
					<th scope="row">
						<label for="pwdm_delivery_message"><?php esc_html_e( 'Delivery message', 'woocommerce-delivery-message' ); ?></label>
					</th>
					<td>
						<input
							type="text"
							class="regular-text"
							id="pwdm_delivery_message"
							name="pwdm_delivery_message"
							value="<?php echo esc_attr( $message ); ?>"
						>
						<p class="description"><?php esc_html_e( 'This message appears in the product summary area.', 'woocommerce-delivery-message' ); ?></p>
					</td>
				</tr>
			</table>
			<?php submit_button(); ?>
		</form>
	</div>
	<?php
}

/**
 * Output the delivery message on a single product page.
 *
 * @return void
 */
function pwdm_display_delivery_message() {
	if ( ! function_exists( 'is_product' ) || ! is_product() ) {
		return;
	}

	$message = get_option(
		'pwdm_delivery_message',
		__( 'Delivery options are shown at checkout.', 'woocommerce-delivery-message' )
	);

	if ( '' === trim( (string) $message ) ) {
		return;
	}

	echo '<aside class="pwdm-delivery-message">';
	echo '<strong class="pwdm-delivery-message__title">' . esc_html__( 'Delivery information', 'woocommerce-delivery-message' ) . '</strong>';
	echo '<p>' . esc_html( $message ) . '</p>';
	echo '</aside>';
}
add_action( 'woocommerce_single_product_summary', 'pwdm_display_delivery_message', 35 );

/**
 * Load the notice stylesheet only on product pages.
 *
 * @return void
 */
function pwdm_enqueue_styles() {
	if ( ! function_exists( 'is_product' ) || ! is_product() ) {
		return;
	}

	wp_enqueue_style(
		'pwdm-delivery-message',
		plugin_dir_url( __FILE__ ) . 'assets/css/delivery-message.css',
		array(),
		'1.0.0'
	);
}
add_action( 'wp_enqueue_scripts', 'pwdm_enqueue_styles' );
