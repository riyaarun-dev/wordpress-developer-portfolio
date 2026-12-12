<?php
/**
 * Site header.
 *
 * @package RiyaCreative
 */
if ( ! defined( 'ABSPATH' ) ) { exit; }
?>
<!doctype html>
<html <?php language_attributes(); ?>>
<head><meta charset="<?php bloginfo( 'charset' ); ?>"><meta name="viewport" content="width=device-width, initial-scale=1"><?php wp_head(); ?></head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<a class="skip-link" href="#main-content"><?php esc_html_e( 'Skip to content', 'riya-creative' ); ?></a>
<header class="site-header"><div class="site-header__inner">
	<a class="site-logo" href="<?php echo esc_url( home_url( '/' ) ); ?>" rel="home" aria-label="<?php echo esc_attr( get_bloginfo( 'name' ) ); ?>">
		<?php if ( has_custom_logo() ) : the_custom_logo(); else : ?><span class="site-logo__mark">R<span>.</span></span><span class="site-logo__name">riya<span>arun</span></span><?php endif; ?>
	</a>
	<button class="nav-toggle" type="button" aria-controls="primary-navigation" aria-expanded="false"><span class="screen-reader-text"><?php esc_html_e( 'Toggle navigation', 'riya-creative' ); ?></span><span></span><span></span></button>
	<nav class="primary-navigation" id="primary-navigation" aria-label="<?php esc_attr_e( 'Primary navigation', 'riya-creative' ); ?>"><?php wp_nav_menu( array( 'theme_location' => 'primary', 'container' => false, 'menu_class' => 'primary-menu', 'fallback_cb' => false ) ); ?></nav>
	<a class="header-cta" href="<?php echo esc_url( home_url( '/contact/' ) ); ?>"><?php esc_html_e( 'Let’s talk', 'riya-creative' ); ?><span aria-hidden="true">↗</span></a>
</div></header>
