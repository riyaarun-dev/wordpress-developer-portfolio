<?php
/**
 * Not-found template.
 *
 * @package RiyaCreative
 */
get_header();
?>
<main id="main-content" class="not-found-page section-shell"><span class="not-found-page__number">404</span><p class="section-label"><?php esc_html_e( 'WRONG TURN, RIGHT PLACE', 'riya-creative' ); ?></p><h1><?php esc_html_e( 'This page wandered', 'riya-creative' ); ?><br><span class="heading-italic"><?php esc_html_e( 'off the map.', 'riya-creative' ); ?></span></h1><p><?php esc_html_e( 'The page may have moved or the link may be out of date.', 'riya-creative' ); ?></p><a class="button button--dark" href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'Back to home', 'riya-creative' ); ?> ↗</a></main>
<?php get_footer(); ?>
