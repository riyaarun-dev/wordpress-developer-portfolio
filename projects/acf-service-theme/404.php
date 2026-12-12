<?php
/**
 * Not-found template.
 *
 * @package PortfolioACFServiceTheme
 */

get_header();
?>
<section class="site-container content-list">
	<h1><?php esc_html_e( 'Page not found', 'portfolio-acf-service-theme' ); ?></h1>
	<p><?php esc_html_e( 'The page you are looking for may have moved or no longer exists.', 'portfolio-acf-service-theme' ); ?></p>
	<?php get_search_form(); ?>
	<p><a class="button button--primary" href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'Back to homepage', 'portfolio-acf-service-theme' ); ?></a></p>
</section>
<?php
get_footer();
