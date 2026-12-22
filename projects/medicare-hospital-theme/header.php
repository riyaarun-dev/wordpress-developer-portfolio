<?php
/**
 * Site header.
 *
 * @package MediCareHospital
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
$phone = get_theme_mod( 'medicare_phone', '+1 (800) 555-0199' );
?>
<!doctype html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<a class="skip-link screen-reader-text" href="#main-content"><?php esc_html_e( 'Skip to content', 'medicare-hospital' ); ?></a>
<div class="topbar">
	<div class="container topbar__inner">
		<p><?php echo esc_html( get_theme_mod( 'medicare_emergency', __( 'Emergency care available 24/7', 'medicare-hospital' ) ) ); ?></p>
		<a href="<?php echo esc_url( 'tel:' . preg_replace( '/[^0-9+]/', '', $phone ) ); ?>"><?php echo esc_html( $phone ); ?></a>
	</div>
</div>
<header class="site-header">
	<div class="container site-header__inner">
		<div class="site-branding">
			<?php if ( has_custom_logo() ) : ?>
				<?php the_custom_logo(); ?>
			<?php else : ?>
				<a class="site-branding__link" href="<?php echo esc_url( home_url( '/' ) ); ?>" rel="home">
					<span class="brand-mark" aria-hidden="true">+</span>
					<span class="brand-copy"><strong><?php bloginfo( 'name' ); ?></strong><small><?php esc_html_e( 'CARE THAT MOVES YOU FORWARD', 'medicare-hospital' ); ?></small></span>
				</a>
			<?php endif; ?>
		</div>
		<button class="menu-toggle" type="button" aria-controls="primary-navigation" aria-expanded="false">
			<span class="screen-reader-text"><?php esc_html_e( 'Toggle navigation', 'medicare-hospital' ); ?></span>
			<span></span><span></span><span></span>
		</button>
		<nav class="primary-navigation" id="primary-navigation" aria-label="<?php esc_attr_e( 'Primary navigation', 'medicare-hospital' ); ?>">
			<?php
			wp_nav_menu( array(
				'theme_location' => 'primary',
				'container'      => false,
				'menu_class'     => 'menu',
				'fallback_cb'    => false,
				'depth'          => 2,
			) );
			?>
		</nav>
		<a class="button button--small header-cta" href="<?php echo esc_url( home_url( '/#appointment' ) ); ?>"><?php esc_html_e( 'Book an Appointment', 'medicare-hospital' ); ?></a>
	</div>
</header>
