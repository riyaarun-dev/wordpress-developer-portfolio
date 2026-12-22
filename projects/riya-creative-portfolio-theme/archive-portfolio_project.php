<?php
/**
 * Project archive.
 *
 * @package RiyaCreative
 */
get_header();
?>
<main id="main-content"><section class="archive-hero section-shell"><p class="section-label"><?php esc_html_e( 'THE PORTFOLIO', 'riya-creative' ); ?></p><h1><?php esc_html_e( 'Selected work,', 'riya-creative' ); ?><br><span class="heading-italic"><?php esc_html_e( 'built with intention.', 'riya-creative' ); ?></span></h1><p><?php esc_html_e( 'A collection of WordPress themes, plugins, Gutenberg experiences, and experiments. Each project is a chance to solve a problem with thoughtful engineering.', 'riya-creative' ); ?></p></section>
<section class="section-shell archive-projects"><?php $terms = get_terms( array( 'taxonomy' => 'project_type', 'hide_empty' => true ) ); if ( $terms && ! is_wp_error( $terms ) ) : ?><div class="project-filter" aria-label="<?php esc_attr_e( 'Project categories', 'riya-creative' ); ?>"><a class="is-active" href="<?php echo esc_url( get_post_type_archive_link( 'portfolio_project' ) ); ?>"><?php esc_html_e( 'All work', 'riya-creative' ); ?></a><?php foreach ( $terms as $term ) : ?><a href="<?php echo esc_url( get_term_link( $term ) ); ?>"><?php echo esc_html( $term->name ); ?></a><?php endforeach; ?></div><?php endif; ?>
<div class="project-grid"><?php if ( have_posts() ) : while ( have_posts() ) : the_post(); get_template_part( 'template-parts/project', 'card' ); endwhile; else : ?><div class="empty-project-state"><h2><?php esc_html_e( 'Projects are on their way.', 'riya-creative' ); ?></h2><p><?php esc_html_e( 'Add a project from Portfolio Projects in the dashboard.', 'riya-creative' ); ?></p></div><?php endif; ?></div><div class="pagination"><?php the_posts_pagination( array( 'mid_size' => 2, 'prev_text' => __( 'Previous', 'riya-creative' ), 'next_text' => __( 'Next', 'riya-creative' ) ) ); ?></div></section></main>
<?php get_footer(); ?>
