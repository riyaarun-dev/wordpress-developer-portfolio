<?php
/**
 * Appointment request form.
 *
 * @package MediCareHospital
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
$departments = get_posts( array(
	'post_type'      => 'department',
	'post_status'    => 'publish',
	'posts_per_page' => -1,
	'orderby'        => 'title',
	'order'          => 'ASC',
) );
$doctors = get_posts( array(
	'post_type'      => 'doctor',
	'post_status'    => 'publish',
	'posts_per_page' => -1,
	'orderby'        => 'title',
	'order'          => 'ASC',
) );
?>
<section class="appointment-section" id="appointment">
	<div class="container appointment-layout">
		<div class="appointment-copy">
			<span class="eyebrow eyebrow--light"><?php esc_html_e( 'WE ARE HERE FOR YOU', 'medicare-hospital' ); ?></span>
			<h2><?php esc_html_e( 'Let’s plan your next step to better health.', 'medicare-hospital' ); ?></h2>
			<p><?php esc_html_e( 'Send an appointment request and our team will contact you to confirm availability. This form is for non-emergency requests only.', 'medicare-hospital' ); ?></p>
			<div class="appointment-assurance"><span aria-hidden="true">✓</span><?php esc_html_e( 'Your request is reviewed by our care team.', 'medicare-hospital' ); ?></div>
			<div class="appointment-assurance"><span aria-hidden="true">✓</span><?php esc_html_e( 'No medical or diagnostic information is requested here.', 'medicare-hospital' ); ?></div>
		</div>
		<div class="appointment-panel">
			<?php medicare_appointment_notice(); ?>
			<form class="appointment-form" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" method="post">
				<input type="hidden" name="action" value="medicare_submit_appointment">
				<?php wp_nonce_field( 'medicare_appointment', 'medicare_appointment_nonce' ); ?>
				<div class="form-field form-field--trap" aria-hidden="true">
					<label for="company-website"><?php esc_html_e( 'Leave this field empty', 'medicare-hospital' ); ?></label>
					<input id="company-website" type="text" name="company_website" tabindex="-1" autocomplete="off">
				</div>
				<div class="form-grid">
					<div class="form-field">
						<label for="patient-name"><?php esc_html_e( 'Full name', 'medicare-hospital' ); ?> <span>*</span></label>
						<input id="patient-name" name="patient_name" type="text" autocomplete="name" maxlength="120" required>
					</div>
					<div class="form-field">
						<label for="patient-email"><?php esc_html_e( 'Email address', 'medicare-hospital' ); ?> <span>*</span></label>
						<input id="patient-email" name="patient_email" type="email" autocomplete="email" maxlength="190" required>
					</div>
					<div class="form-field">
						<label for="patient-phone"><?php esc_html_e( 'Phone number', 'medicare-hospital' ); ?> <span>*</span></label>
						<input id="patient-phone" name="patient_phone" type="tel" autocomplete="tel" maxlength="40" required>
					</div>
					<div class="form-field">
						<label for="appointment-date"><?php esc_html_e( 'Preferred date', 'medicare-hospital' ); ?> <span>*</span></label>
						<input id="appointment-date" name="appointment_date" type="date" min="<?php echo esc_attr( current_time( 'Y-m-d' ) ); ?>" required>
					</div>
					<div class="form-field">
						<label for="department-id"><?php esc_html_e( 'Department', 'medicare-hospital' ); ?> <span>*</span></label>
						<select id="department-id" name="department_id" required>
							<option value=""><?php esc_html_e( 'Select a department', 'medicare-hospital' ); ?></option>
							<?php foreach ( $departments as $department ) : ?>
								<option value="<?php echo esc_attr( $department->ID ); ?>"><?php echo esc_html( get_the_title( $department ) ); ?></option>
							<?php endforeach; ?>
						</select>
					</div>
					<div class="form-field">
						<label for="doctor-id"><?php esc_html_e( 'Preferred doctor', 'medicare-hospital' ); ?></label>
						<select id="doctor-id" name="doctor_id">
							<option value=""><?php esc_html_e( 'No preference', 'medicare-hospital' ); ?></option>
							<?php foreach ( $doctors as $doctor ) : ?>
								<option value="<?php echo esc_attr( $doctor->ID ); ?>"><?php echo esc_html( get_the_title( $doctor ) ); ?></option>
							<?php endforeach; ?>
						</select>
					</div>
				</div>
				<button class="button button--primary button--full" type="submit"><?php esc_html_e( 'Request an Appointment', 'medicare-hospital' ); ?><span aria-hidden="true">→</span></button>
				<p class="form-disclaimer"><?php esc_html_e( 'By submitting, you agree that the hospital may contact you about this request. Do not include urgent or sensitive medical information.', 'medicare-hospital' ); ?></p>
			</form>
		</div>
	</div>
</section>
