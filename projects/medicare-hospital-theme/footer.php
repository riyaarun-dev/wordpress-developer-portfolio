<?php
/**
 * Site footer.
 *
 * @package MediCareHospital
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
$phone   = get_theme_mod( 'medicare_phone', '+1 (800) 555-0199' );
$address = get_theme_mod( 'medicare_address', __( '123 Wellness Avenue, Your City', 'medicare-hospital' ) );
?>
<footer class="site-footer">
	<div class="container footer-grid">
		<div class="footer-brand">
			<a class="site-branding__link site-branding__link--light" href="<?php echo esc_url( home_url( '/' ) ); ?>">
				<span class="brand-mark" aria-hidden="true">+</span>
				<span class="brand-copy"><strong><?php bloginfo( 'name' ); ?></strong><small><?php esc_html_e( 'CARE THAT MOVES YOU FORWARD', 'medicare-hospital' ); ?></small></span>
			</a>
			<p><?php esc_html_e( 'Thoughtful care, experienced teams, and a commitment to better health at every stage of life.', 'medicare-hospital' ); ?></p>
		</div>
		<div>
			<h2 class="footer-heading"><?php esc_html_e( 'Explore', 'medicare-hospital' ); ?></h2>
			<?php
			wp_nav_menu( array(
				'theme_location' => 'footer',
				'container'      => false,
				'menu_class'     => 'footer-menu',
				'fallback_cb'    => false,
			) );
			?>
		</div>
		<div>
			<h2 class="footer-heading"><?php esc_html_e( 'Contact', 'medicare-hospital' ); ?></h2>
			<p><?php echo esc_html( $address ); ?></p>
			<p><a href="<?php echo esc_url( 'tel:' . preg_replace( '/[^0-9+]/', '', $phone ) ); ?>"><?php echo esc_html( $phone ); ?></a></p>
			<p><?php esc_html_e( 'For emergencies, contact your local emergency service.', 'medicare-hospital' ); ?></p>
		</div>
	</div>
	<div class="container footer-bottom">
		<p>&copy; <?php echo esc_html( gmdate( 'Y' ) ); ?> <?php bloginfo( 'name' ); ?>. <?php esc_html_e( 'All rights reserved.', 'medicare-hospital' ); ?></p>
		<p><?php esc_html_e( 'A demonstration theme. Replace sample content and contact details before production use.', 'medicare-hospital' ); ?></p>
	</div>
</footer>
<?php wp_footer(); ?>
</body>
</html>
