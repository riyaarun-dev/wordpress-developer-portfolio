<?php
/**
 * Single doctor profile.
 *
 * @package MediCareHospital
 */
get_header();
while ( have_posts() ) :
	the_post();
	$specialty   = medicare_field( 'doctor_specialty', get_the_ID(), __( 'Medical Specialist', 'medicare-hospital' ) );
	$credentials = medicare_field( 'doctor_credentials', get_the_ID(), '' );
	$experience  = medicare_field( 'doctor_experience', get_the_ID(), '' );
	$schedule    = medicare_field( 'doctor_schedule', get_the_ID(), '' );
	?>
	<main id="main-content" class="single-profile">
		<section class="page-hero page-hero--compact"><div class="container"><a class="back-link" href="<?php echo esc_url( get_post_type_archive_link( 'doctor' ) ); ?>">← <?php esc_html_e( 'All doctors', 'medicare-hospital' ); ?></a><span class="eyebrow"><?php echo esc_html( $specialty ); ?></span><h1><?php the_title(); ?></h1></div></section>
		<section class="section"><div class="container profile-layout">
			<div class="profile-image"><?php if ( has_post_thumbnail() ) { the_post_thumbnail( 'large' ); } else { ?><div class="profile-placeholder">+</div><?php } ?></div>
			<div class="profile-content">
				<?php if ( $credentials ) : ?><p class="profile-credentials"><?php echo esc_html( $credentials ); ?></p><?php endif; ?>
				<?php if ( $experience ) : ?><p class="profile-meta"><strong><?php esc_html_e( 'Experience', 'medicare-hospital' ); ?>:</strong> <?php echo esc_html( $experience ); ?> <?php esc_html_e( 'years', 'medicare-hospital' ); ?></p><?php endif; ?>
				<div class="entry-content"><?php the_content(); ?></div>
				<?php if ( $schedule ) : ?><div class="schedule-card"><h2><?php esc_html_e( 'Clinic schedule', 'medicare-hospital' ); ?></h2><?php echo wp_kses_post( wpautop( $schedule ) ); ?></div><?php endif; ?>
				<a class="button button--primary" href="<?php echo esc_url( home_url( '/#appointment' ) ); ?>"><?php esc_html_e( 'Request an appointment', 'medicare-hospital' ); ?> <span aria-hidden="true">→</span></a>
			</div>
		</div></section>
	</main>
	<?php
endwhile;
get_footer();
