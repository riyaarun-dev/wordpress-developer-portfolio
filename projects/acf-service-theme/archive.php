<?php
/**
 * Archive template.
 *
 * @package PortfolioACFServiceTheme
 */

get_header();
?>
<div class="site-container content-list">
	<header class="archive-header">
		<h1><?php echo esc_html( get_the_archive_title() ); ?></h1>
		<?php the_archive_description( '<div class="archive-description">', '</div>' ); ?>
	</header>

	<?php if ( have_posts() ) : ?>
		<?php while ( have_posts() ) : ?>
			<?php the_post(); ?>
			<article <?php post_class( 'content-card' ); ?>>
				<h2 class="content-card__title">
					<a href="<?php echo esc_url( get_permalink() ); ?>"><?php echo esc_html( get_the_title() ); ?></a>
				</h2>
				<div class="content-card__excerpt"><?php the_excerpt(); ?></div>
			</article>
		<?php endwhile; ?>
		<?php the_posts_pagination(); ?>
	<?php else : ?>
		<p><?php esc_html_e( 'No posts were found.', 'portfolio-acf-service-theme' ); ?></p>
	<?php endif; ?>
</div>
<?php
get_footer();
