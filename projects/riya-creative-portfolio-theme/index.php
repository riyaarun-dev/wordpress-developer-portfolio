<?php
/**
 * Fallback template.
 *
 * @package RiyaCreative
 */
get_header();
?>
<main id="main-content" class="standard-page section-shell"><header class="standard-page__header"><p class="section-label"><?php esc_html_e( 'FROM THE JOURNAL', 'riya-creative' ); ?></p><h1><?php esc_html_e( 'Notes from the workbench.', 'riya-creative' ); ?></h1></header><div class="post-list"><?php if ( have_posts() ) : while ( have_posts() ) : the_post(); ?><article <?php post_class( 'post-list__item' ); ?>><p class="post-date"><?php echo esc_html( get_the_date() ); ?></p><h2><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2><p><?php echo esc_html( get_the_excerpt() ); ?></p><a class="text-button" href="<?php the_permalink(); ?>"><?php esc_html_e( 'Read article', 'riya-creative' ); ?> ↗</a></article><?php endwhile; the_posts_pagination(); else : ?><p><?php esc_html_e( 'Nothing published here yet.', 'riya-creative' ); ?></p><?php endif; ?></div></main>
<?php get_footer(); ?>
