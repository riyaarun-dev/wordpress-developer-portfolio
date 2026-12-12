<?php
/**
 * Theme footer.
 *
 * @package PortfolioACFServiceTheme
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
</main>
<footer class="site-footer">
	<div class="site-container">
		<p>&copy; <?php echo esc_html( gmdate( 'Y' ) ); ?> <?php echo esc_html( get_bloginfo( 'name' ) ); ?>.</p>
	</div>
</footer>
<?php wp_footer(); ?>
</body>
</html>
