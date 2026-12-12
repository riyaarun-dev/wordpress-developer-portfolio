<?php
/**
 * Not found template.
 *
 * @package MediCareHospital
 */
get_header();
?>
<main id="main-content" class="not-found section">
	<div class="container not-found__inner"><span class="not-found__code">404</span><span class="eyebrow"><?php esc_html_e( 'PAGE NOT FOUND', 'medicare-hospital' ); ?></span><h1><?php esc_html_e( 'We can’t find that page.', 'medicare-hospital' ); ?></h1><p><?php esc_html_e( 'The page may have moved or the link may be incorrect. Let’s help you find your way.', 'medicare-hospital' ); ?></p><a class="button button--primary" href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'Back to homepage', 'medicare-hospital' ); ?> <span aria-hidden="true">→</span></a></div>
</main>
<?php get_footer(); ?>
