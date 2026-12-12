<?php
/**
 * Fallback template required by the WordPress theme hierarchy.
 *
 * @package MediCareHospital
 */
get_header();
?>
<main id="main-content" class="section">
	<div class="container">
		<?php if ( have_posts() ) : ?>
			<div class="search-results">
				<?php while ( have_posts() ) : the_post(); ?>
					<article <?php post_class( 'search-result' ); ?>>
						<h2><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>
						<p><?php echo esc_html( medicare_get_summary( get_the_ID(), 32 ) ); ?></p>
						<a class="text-link" href="<?php the_permalink(); ?>"><?php esc_html_e( 'Read more', 'medicare-hospital' ); ?> →</a>
					</article>
				<?php endwhile; ?>
			</div>
			<div class="pagination"><?php the_posts_pagination(); ?></div>
		<?php else : ?>
			<div class="empty-state"><h1><?php esc_html_e( 'Nothing to display yet', 'medicare-hospital' ); ?></h1><p><?php esc_html_e( 'Please check back soon.', 'medicare-hospital' ); ?></p></div>
		<?php endif; ?>
	</div>
</main>
<?php get_footer(); ?>
