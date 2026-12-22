<?php
/**
 * Project type taxonomy archive.
 *
 * @package RiyaCreative
 */
get_header();
$term = get_queried_object();
?>
<main id="main-content"><section class="archive-hero section-shell"><p class="section-label"><?php esc_html_e( 'PROJECT CATEGORY', 'riya-creative' ); ?></p><h1><?php echo esc_html( $term->name ); ?><br><span class="heading-italic"><?php esc_html_e( 'in practice.', 'riya-creative' ); ?></span></h1><?php if ( ! empty( $term->description ) ) : ?><p><?php echo esc_html( $term->description ); ?></p><?php endif; ?></section><section class="section-shell archive-projects"><div class="project-grid"><?php if ( have_posts() ) : while ( have_posts() ) : the_post(); get_template_part( 'template-parts/project', 'card' ); endwhile; else : ?><p><?php esc_html_e( 'No projects in this category yet.', 'riya-creative' ); ?></p><?php endif; ?></div><div class="pagination"><?php the_posts_pagination(); ?></div></section></main>
<?php get_footer(); ?>
