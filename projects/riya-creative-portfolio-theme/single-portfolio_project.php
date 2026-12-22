<?php
/**
 * Project case study.
 *
 * @package RiyaCreative
 */
get_header();
while ( have_posts() ) : the_post();
	$stack = riya_get_project_stack();
	$role = get_post_meta( get_the_ID(), 'project_role', true );
	$github = get_post_meta( get_the_ID(), 'project_github_url', true );
	$demo = get_post_meta( get_the_ID(), 'project_demo_url', true );
	$year = get_post_meta( get_the_ID(), 'project_year', true );
	$terms = riya_get_project_terms();
	?>
	<main id="main-content" class="case-study"><section class="case-study__hero section-shell"><a class="back-link" href="<?php echo esc_url( get_post_type_archive_link( 'portfolio_project' ) ); ?>">← <?php esc_html_e( 'Back to all work', 'riya-creative' ); ?></a><p class="section-label"><?php echo $terms ? esc_html( $terms[0]->name ) : esc_html__( 'PROJECT CASE STUDY', 'riya-creative' ); ?><?php if ( $year ) : ?> · <?php echo esc_html( $year ); ?><?php endif; ?></p><h1><?php the_title(); ?></h1><?php if ( has_excerpt() ) : ?><p class="case-study__excerpt"><?php echo esc_html( get_the_excerpt() ); ?></p><?php endif; ?><div class="case-study__actions"><?php if ( $github ) : ?><a class="button button--dark" href="<?php echo esc_url( $github ); ?>" target="_blank" rel="noopener noreferrer"><?php esc_html_e( 'View source code', 'riya-creative' ); ?> ↗</a><?php endif; ?><?php if ( $demo ) : ?><a class="button button--outline" href="<?php echo esc_url( $demo ); ?>" target="_blank" rel="noopener noreferrer"><?php esc_html_e( 'View live project', 'riya-creative' ); ?> ↗</a><?php endif; ?></div></section>
	<?php if ( has_post_thumbnail() ) : ?><div class="case-study__featured section-shell"><?php the_post_thumbnail( 'riya-project-feature' ); ?></div><?php else : ?><div class="case-study__placeholder section-shell"><div class="project-art project-art--2"><span class="project-art__shape project-art__shape--one"></span><span class="project-art__shape project-art__shape--two"></span><span class="project-art__label"><?php the_title(); ?></span></div></div><?php endif; ?>
	<section class="case-study__body section-shell"><aside class="case-study__sidebar"><?php if ( $role ) : ?><div><span><?php esc_html_e( 'MY ROLE', 'riya-creative' ); ?></span><p><?php echo esc_html( $role ); ?></p></div><?php endif; ?><?php if ( $stack ) : ?><div><span><?php esc_html_e( 'TECHNOLOGIES', 'riya-creative' ); ?></span><ul class="stack-list stack-list--vertical"><?php foreach ( $stack as $item ) : ?><li><?php echo esc_html( $item ); ?></li><?php endforeach; ?></ul></div><?php endif; ?><?php if ( $github ) : ?><div><span><?php esc_html_e( 'SOURCE', 'riya-creative' ); ?></span><a href="<?php echo esc_url( $github ); ?>" target="_blank" rel="noopener noreferrer">GitHub ↗</a></div><?php endif; ?></aside><article class="case-study__content entry-content"><?php the_content(); ?></article></section>
	<nav class="case-study__navigation section-shell" aria-label="<?php esc_attr_e( 'Project navigation', 'riya-creative' ); ?>"><?php previous_post_link( '%link', '← ' . esc_html__( 'Previous project', 'riya-creative' ) ); ?><?php next_post_link( '%link', esc_html__( 'Next project', 'riya-creative' ) . ' →' ); ?></nav></main>
	<?php
endwhile;
get_footer();
