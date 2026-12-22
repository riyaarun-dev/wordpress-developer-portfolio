<?php
/**
 * Search results.
 *
 * @package RiyaCreative
 */
get_header();
?>
<main id="main-content" class="standard-page section-shell"><header class="standard-page__header"><p class="section-label"><?php esc_html_e( 'SEARCH', 'riya-creative' ); ?></p><h1><?php printf( esc_html__( 'Results for “%s”', 'riya-creative' ), esc_html( get_search_query() ) ); ?></h1></header><div class="post-list"><?php if ( have_posts() ) : while ( have_posts() ) : the_post(); ?><article class="post-list__item"><p class="post-date"><?php echo esc_html( get_post_type_object( get_post_type() )->labels->singular_name ); ?></p><h2><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2><p><?php echo esc_html( get_the_excerpt() ); ?></p></article><?php endwhile; the_posts_pagination(); else : ?><p><?php esc_html_e( 'No results found. Try another search.', 'riya-creative' ); ?></p><?php endif; ?></div></main>
<?php get_footer(); ?>
