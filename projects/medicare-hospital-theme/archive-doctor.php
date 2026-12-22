<?php
/**
 * Doctor directory archive.
 *
 * @package MediCareHospital
 */
get_header();
?>
<main id="main-content" class="archive-page">
	<section class="page-hero page-hero--compact">
		<div class="container"><span class="eyebrow"><?php esc_html_e( 'OUR PEOPLE', 'medicare-hospital' ); ?></span><h1><?php esc_html_e( 'Meet our doctors.', 'medicare-hospital' ); ?></h1><p><?php esc_html_e( 'Get to know the experienced professionals who make your care personal.', 'medicare-hospital' ); ?></p></div>
	</section>
	<section class="section">
		<div class="container">
			<?php if ( have_posts() ) : ?>
				<div class="doctor-grid">
					<?php while ( have_posts() ) : the_post(); get_template_part( 'template-parts/card', 'doctor' ); endwhile; ?>
				</div>
				<div class="pagination"><?php the_posts_pagination( array( 'mid_size' => 2, 'prev_text' => __( 'Previous', 'medicare-hospital' ), 'next_text' => __( 'Next', 'medicare-hospital' ) ) ); ?></div>
			<?php else : ?>
				<div class="empty-state"><h2><?php esc_html_e( 'No doctor profiles yet', 'medicare-hospital' ); ?></h2><p><?php esc_html_e( 'Please check back soon.', 'medicare-hospital' ); ?></p></div>
			<?php endif; ?>
		</div>
	</section>
</main>
<?php get_footer(); ?>
