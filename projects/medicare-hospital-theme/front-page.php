<?php
/**
 * Front page template.
 *
 * @package MediCareHospital
 */
get_header();
?>
<main id="main-content">
	<section class="hero">
		<div class="container hero__layout">
			<div class="hero__content">
				<span class="eyebrow"><?php esc_html_e( 'COMPASSIONATE CARE. CONFIDENT FUTURES.', 'medicare-hospital' ); ?></span>
				<h1><?php esc_html_e( 'Your health deserves thoughtful care.', 'medicare-hospital' ); ?></h1>
				<p><?php esc_html_e( 'From everyday checkups to specialized treatment, our experienced teams put people first at every step of the journey.', 'medicare-hospital' ); ?></p>
				<div class="hero__actions">
					<a class="button button--primary" href="#appointment"><?php esc_html_e( 'Book an Appointment', 'medicare-hospital' ); ?><span aria-hidden="true">→</span></a>
					<a class="button button--outline" href="<?php echo esc_url( get_post_type_archive_link( 'department' ) ); ?>"><?php esc_html_e( 'Explore Services', 'medicare-hospital' ); ?></a>
				</div>
				<div class="hero-proof">
					<div class="hero-proof__avatars" aria-hidden="true"><span>+</span><span>♥</span><span>✚</span></div>
					<p><strong><?php esc_html_e( 'Care built around you', 'medicare-hospital' ); ?></strong><br><?php esc_html_e( 'A team you can trust.', 'medicare-hospital' ); ?></p>
				</div>
			</div>
			<div class="hero__visual">
				<div class="hero-art">
					<div class="hero-art__sun"></div>
					<div class="hero-art__cross">+</div>
					<div class="hero-art__card hero-art__card--top"><span class="hero-art__pulse">⌁</span><span><strong><?php esc_html_e( 'Expert team', 'medicare-hospital' ); ?></strong><small><?php esc_html_e( 'Here for every step', 'medicare-hospital' ); ?></small></span></div>
					<div class="hero-art__person"><div class="hero-art__head"></div><div class="hero-art__body"></div><div class="hero-art__coat"></div></div>
					<div class="hero-art__card hero-art__card--bottom"><span class="hero-art__heart">♥</span><span><strong><?php esc_html_e( 'People first', 'medicare-hospital' ); ?></strong><small><?php esc_html_e( 'Care with compassion', 'medicare-hospital' ); ?></small></span></div>
				</div>
				<div class="hero-note"><span aria-hidden="true">✦</span><?php esc_html_e( 'A healthier tomorrow starts today.', 'medicare-hospital' ); ?></div>
			</div>
		</div>
	</section>

	<section class="trust-strip" aria-label="<?php esc_attr_e( 'Hospital highlights', 'medicare-hospital' ); ?>">
		<div class="container trust-strip__grid">
			<div><strong>24/7</strong><span><?php esc_html_e( 'Emergency support', 'medicare-hospital' ); ?></span></div>
			<div><strong><?php esc_html_e( 'Expert', 'medicare-hospital' ); ?></strong><span><?php esc_html_e( 'Multidisciplinary teams', 'medicare-hospital' ); ?></span></div>
			<div><strong><?php esc_html_e( 'Modern', 'medicare-hospital' ); ?></strong><span><?php esc_html_e( 'Care environments', 'medicare-hospital' ); ?></span></div>
			<div><strong><?php esc_html_e( 'You', 'medicare-hospital' ); ?></strong><span><?php esc_html_e( 'At the center of care', 'medicare-hospital' ); ?></span></div>
		</div>
	</section>

	<section class="section section--soft">
		<div class="container">
			<div class="section-heading">
				<div><span class="eyebrow"><?php esc_html_e( 'OUR SPECIALTIES', 'medicare-hospital' ); ?></span><h2><?php esc_html_e( 'Care for every chapter of life.', 'medicare-hospital' ); ?></h2></div>
				<a class="text-link" href="<?php echo esc_url( get_post_type_archive_link( 'department' ) ); ?>"><?php esc_html_e( 'All departments', 'medicare-hospital' ); ?> <span aria-hidden="true">→</span></a>
			</div>
			<div class="department-grid">
				<?php
				$departments = new WP_Query( array(
					'post_type' => 'department',
					'post_status' => 'publish',
					'posts_per_page' => 6,
					'no_found_rows' => true,
				) );
				if ( $departments->have_posts() ) :
					while ( $departments->have_posts() ) :
						$departments->the_post();
						get_template_part( 'template-parts/card', 'department' );
					endwhile;
					wp_reset_postdata();
				else :
					?>
					<div class="empty-state"><p><?php esc_html_e( 'Add department entries in Dashboard → Departments to populate this section.', 'medicare-hospital' ); ?></p></div>
				<?php endif; ?>
			</div>
		</div>
	</section>

	<section class="section">
		<div class="container">
			<div class="section-heading">
				<div><span class="eyebrow"><?php esc_html_e( 'MEET YOUR CARE TEAM', 'medicare-hospital' ); ?></span><h2><?php esc_html_e( 'People who put your health first.', 'medicare-hospital' ); ?></h2></div>
				<a class="text-link" href="<?php echo esc_url( get_post_type_archive_link( 'doctor' ) ); ?>"><?php esc_html_e( 'Meet all doctors', 'medicare-hospital' ); ?> <span aria-hidden="true">→</span></a>
			</div>
			<div class="doctor-grid">
				<?php
				$doctors = new WP_Query( array(
					'post_type' => 'doctor',
					'post_status' => 'publish',
					'posts_per_page' => 3,
					'no_found_rows' => true,
				) );
				if ( $doctors->have_posts() ) :
					while ( $doctors->have_posts() ) :
						$doctors->the_post();
						get_template_part( 'template-parts/card', 'doctor' );
					endwhile;
					wp_reset_postdata();
				else :
					?>
					<div class="empty-state"><p><?php esc_html_e( 'Add doctor profiles in Dashboard → Doctors to populate this section.', 'medicare-hospital' ); ?></p></div>
				<?php endif; ?>
			</div>
		</div>
	</section>

	<section class="care-banner">
		<div class="container care-banner__inner">
			<div><span class="eyebrow eyebrow--light"><?php esc_html_e( 'CARE THAT CONNECTS', 'medicare-hospital' ); ?></span><h2><?php esc_html_e( 'The right care begins with a conversation.', 'medicare-hospital' ); ?></h2><p><?php esc_html_e( 'Tell us what you need. We’ll help you find the right place to start.', 'medicare-hospital' ); ?></p></div>
			<a class="button button--light" href="#appointment"><?php esc_html_e( 'Talk to our team', 'medicare-hospital' ); ?> <span aria-hidden="true">→</span></a>
		</div>
	</section>

	<?php get_template_part( 'template-parts/appointment', 'form' ); ?>
</main>
<?php
get_footer();
