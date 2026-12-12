<?php
/**
 * Default page template.
 *
 * @package MediCareHospital
 */
get_header();
?>
<main id="main-content" class="content-page">
	<?php while ( have_posts() ) : the_post(); ?>
		<section class="page-hero page-hero--compact"><div class="container"><span class="eyebrow"><?php esc_html_e( 'MEDICARE HOSPITAL', 'medicare-hospital' ); ?></span><h1><?php the_title(); ?></h1></div></section>
		<section class="section"><div class="container content-container entry-content"><?php the_content(); ?></div></section>
	<?php endwhile; ?>
</main>
<?php get_footer(); ?>
