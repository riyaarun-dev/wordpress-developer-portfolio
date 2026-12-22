<?php
/**
 * Single post template.
 *
 * @package RiyaCreative
 */
get_header();
?>
<main id="main-content" class="standard-page section-shell"><?php while ( have_posts() ) : the_post(); ?><header class="standard-page__header"><p class="section-label"><?php esc_html_e( 'NOTES & INSIGHTS', 'riya-creative' ); ?></p><h1><?php the_title(); ?></h1></header><article <?php post_class( 'entry-content standard-page__content' ); ?>><?php if ( has_post_thumbnail() ) : the_post_thumbnail( 'large' ); endif; ?><?php the_content(); ?></article><?php endwhile; ?></main>
<?php get_footer(); ?>
