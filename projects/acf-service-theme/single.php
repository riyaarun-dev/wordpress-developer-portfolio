<?php
/**
 * Single post template.
 *
 * @package PortfolioACFServiceTheme
 */

get_header();
?>
<div class="site-container content-list">
	<?php
	while ( have_posts() ) :
		the_post();
		?>
		<article <?php post_class( 'content-card' ); ?>>
			<p class="eyebrow"><?php echo esc_html( get_the_date() ); ?></p>
			<h1 class="content-card__title"><?php echo esc_html( get_the_title() ); ?></h1>
			<?php if ( has_post_thumbnail() ) : ?>
				<div class="content-card__image"><?php the_post_thumbnail( 'large' ); ?></div>
			<?php endif; ?>
			<div class="entry-content">
				<?php
				the_content();
				wp_link_pages();
				?>
			</div>
		</article>
		<?php
		the_post_navigation();
		if ( comments_open() || get_comments_number() ) {
			comments_template();
		}
	endwhile;
	?>
</div>
<?php
get_footer();
