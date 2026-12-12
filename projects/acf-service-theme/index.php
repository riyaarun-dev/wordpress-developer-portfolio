<?php
/**
 * Main posts template.
 *
 * @package PortfolioACFServiceTheme
 */
get_header();
?>
<div class="site-container content-list">
	<?php if ( have_posts() ) : ?>
		<?php while ( have_posts() ) : ?>
			<?php the_post(); ?>
			<article <?php post_class( 'content-card' ); ?>>
				<h1 class="content-card__title">
					<a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
				</h1>
				<div class="content-card__excerpt"><?php the_excerpt(); ?></div>
			</article>
		<?php endwhile; ?>
		<?php the_posts_pagination(); ?>
	<?php else : ?>
		<p><?php esc_html_e( 'No content found.', 'portfolio-acf-service-theme' ); ?></p>
	<?php endif; ?>
</div>
<?php
get_footer();
