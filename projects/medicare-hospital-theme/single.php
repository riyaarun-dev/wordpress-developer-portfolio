<?php
/**
 * Single post template.
 *
 * @package MediCareHospital
 */
get_header();
?>
<main id="main-content" class="content-page">
	<?php while ( have_posts() ) : the_post(); ?>
		<section class="page-hero page-hero--compact"><div class="container"><span class="eyebrow"><?php esc_html_e( 'NEWS & INSIGHTS', 'medicare-hospital' ); ?></span><h1><?php the_title(); ?></h1><p><?php medicare_posted_on(); ?></p></div></section>
		<article <?php post_class( 'section' ); ?>><div class="container content-container">
			<?php if ( has_post_thumbnail() ) : ?><div class="post-feature-image"><?php the_post_thumbnail( 'large' ); ?></div><?php endif; ?>
			<div class="entry-content"><?php the_content(); ?></div>
			<?php the_post_navigation(); ?>
		</div></article>
	<?php endwhile; ?>
</main>
<?php get_footer(); ?>
