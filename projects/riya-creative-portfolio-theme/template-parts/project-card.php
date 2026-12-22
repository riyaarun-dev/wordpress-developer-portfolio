<?php
/**
 * Reusable project card.
 *
 * @package RiyaCreative
 */
$id = get_the_ID();
$stack = riya_get_project_stack( $id );
$terms = riya_get_project_terms( $id );
$github = get_post_meta( $id, 'project_github_url', true );
$demo = get_post_meta( $id, 'project_demo_url', true );
$year = get_post_meta( $id, 'project_year', true );
$art = absint( $id ) % 4;
?>
<article <?php post_class( 'project-card project-card--art-' . $art ); ?>>
	<a class="project-card__visual" href="<?php the_permalink(); ?>" aria-label="<?php echo esc_attr( sprintf( __( 'Read the %s case study', 'riya-creative' ), get_the_title() ) ); ?>">
		<?php if ( has_post_thumbnail() ) : the_post_thumbnail( 'riya-project-card', array( 'loading' => 'lazy' ) ); else : ?>
			<span class="project-art project-art--<?php echo esc_attr( $art ); ?>" aria-hidden="true"><span class="project-art__shape project-art__shape--one"></span><span class="project-art__shape project-art__shape--two"></span><span class="project-art__label"><?php echo esc_html( strtoupper( get_the_title() ) ); ?></span><span class="project-art__corner">R<span>.</span></span></span>
		<?php endif; ?><span class="project-card__view"><?php esc_html_e( 'View case study', 'riya-creative' ); ?> ↗</span>
	</a>
	<div class="project-card__body"><div class="project-card__meta"><?php if ( $terms ) : ?><span><?php echo esc_html( $terms[0]->name ); ?></span><?php endif; ?><?php if ( $year ) : ?><span><?php echo esc_html( $year ); ?></span><?php endif; ?></div>
		<h3><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3><p class="project-card__excerpt"><?php echo esc_html( get_the_excerpt() ); ?></p>
		<?php if ( $stack ) : ?><ul class="stack-list" aria-label="<?php esc_attr_e( 'Technology stack', 'riya-creative' ); ?>"><?php foreach ( array_slice( $stack, 0, 4 ) as $technology ) : ?><li><?php echo esc_html( $technology ); ?></li><?php endforeach; ?></ul><?php endif; ?>
		<div class="project-card__links"><a href="<?php the_permalink(); ?>"><?php esc_html_e( 'Case study', 'riya-creative' ); ?> ↗</a><?php if ( $github ) : ?><a href="<?php echo esc_url( $github ); ?>" target="_blank" rel="noopener noreferrer"><?php esc_html_e( 'Source code', 'riya-creative' ); ?> ↗</a><?php endif; ?><?php if ( $demo ) : ?><a href="<?php echo esc_url( $demo ); ?>" target="_blank" rel="noopener noreferrer"><?php esc_html_e( 'Live demo', 'riya-creative' ); ?> ↗</a><?php endif; ?></div>
	</div>
</article>
