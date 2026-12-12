<?php
/**
 * Site footer.
 *
 * @package RiyaCreative
 */
if ( ! defined( 'ABSPATH' ) ) { exit; }
$github = get_theme_mod( 'github_url', 'https://github.com/riyaarun-dev' );
$linkedin = get_theme_mod( 'linkedin_url', '' );
?>
<footer class="site-footer">
	<div class="footer-top"><div><p class="footer-kicker"><?php esc_html_e( 'HAVE A PROJECT IN MIND?', 'riya-creative' ); ?></p><h2><?php esc_html_e( 'Let’s make something', 'riya-creative' ); ?> <span><?php esc_html_e( 'meaningful.', 'riya-creative' ); ?></span></h2></div><a class="footer-contact-link" href="<?php echo esc_url( home_url( '/contact/' ) ); ?>"><?php esc_html_e( 'Start a conversation', 'riya-creative' ); ?> ↗</a></div>
	<div class="footer-bottom"><a class="footer-signature" href="<?php echo esc_url( home_url( '/' ) ); ?>">Riya Arun<span> · WordPress Developer</span></a><p>&copy; <?php echo esc_html( gmdate( 'Y' ) ); ?> <?php esc_html_e( 'Designed and built with care.', 'riya-creative' ); ?></p><div class="footer-socials"><?php if ( $github ) : ?><a href="<?php echo esc_url( $github ); ?>" target="_blank" rel="noopener noreferrer">GitHub ↗</a><?php endif; ?><?php if ( $linkedin ) : ?><a href="<?php echo esc_url( $linkedin ); ?>" target="_blank" rel="noopener noreferrer">LinkedIn ↗</a><?php endif; ?></div></div>
</footer>
<?php wp_footer(); ?>
</body></html>
