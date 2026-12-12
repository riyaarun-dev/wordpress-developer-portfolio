<?php
/**
 * Single department page.
 *
 * @package MediCareHospital
 */
get_header();
while ( have_posts() ) :
	the_post();
	$intro = medicare_field( 'department_intro', get_the_ID(), '' );
	?>
	<main id="main-content">
		<section class="page-hero page-hero--compact"><div class="container"><a class="back-link" href="<?php echo esc_url( get_post_type_archive_link( 'department' ) ); ?>">← <?php esc_html_e( 'All departments', 'medicare-hospital' ); ?></a><span class="eyebrow"><?php esc_html_e( 'SPECIALIST CARE', 'medicare-hospital' ); ?></span><h1><?php the_title(); ?></h1><?php if ( $intro ) : ?><p><?php echo esc_html( $intro ); ?></p><?php endif; ?></div></section>
		<section class="section"><div class="container single-department-content">
			<?php if ( has_post_thumbnail() ) : ?><div class="department-feature-image"><?php the_post_thumbnail( 'large' ); ?></div><?php endif; ?>
			<div class="entry-content"><?php the_content(); ?></div>
			<div class="department-cta"><h2><?php esc_html_e( 'Would you like to speak with our team?', 'medicare-hospital' ); ?></h2><a class="button button--primary" href="<?php echo esc_url( home_url( '/#appointment' ) ); ?>"><?php esc_html_e( 'Request an appointment', 'medicare-hospital' ); ?> <span aria-hidden="true">→</span></a></div>
		</div></section>
	</main>
	<?php
endwhile;
get_footer();
