<?php
/**
 * Secure contact form.
 *
 * @package RiyaCreative
 */
if ( ! defined( 'ABSPATH' ) ) { exit; }
function riya_contact_form_shortcode() {
	$status = isset( $_GET['contact'] ) ? sanitize_key( wp_unslash( $_GET['contact'] ) ) : '';
	ob_start();
	?>
	<div class="contact-form-wrap">
		<?php if ( 'sent' === $status ) : ?><p class="form-notice form-notice--success" role="status"><?php esc_html_e( 'Thanks for reaching out. Your message has been sent.', 'riya-creative' ); ?></p><?php elseif ( 'error' === $status ) : ?><p class="form-notice form-notice--error" role="alert"><?php esc_html_e( 'Your message could not be sent. Please check the details and try again.', 'riya-creative' ); ?></p><?php endif; ?>
		<form class="contact-form" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" method="post">
			<input type="hidden" name="action" value="riya_send_contact">
			<?php wp_nonce_field( 'riya_contact_form', 'riya_contact_nonce' ); ?>
			<div class="contact-trap" aria-hidden="true"><label for="riya-company"><?php esc_html_e( 'Leave this field empty', 'riya-creative' ); ?></label><input id="riya-company" type="text" name="company" tabindex="-1" autocomplete="off"></div>
			<div class="contact-form__grid">
				<p><label for="riya-name"><?php esc_html_e( 'Your name', 'riya-creative' ); ?> *</label><input id="riya-name" name="sender_name" type="text" maxlength="100" autocomplete="name" required></p>
				<p><label for="riya-email"><?php esc_html_e( 'Email address', 'riya-creative' ); ?> *</label><input id="riya-email" name="sender_email" type="email" maxlength="190" autocomplete="email" required></p>
			</div>
			<p><label for="riya-subject"><?php esc_html_e( 'Subject', 'riya-creative' ); ?></label><input id="riya-subject" name="sender_subject" type="text" maxlength="150"></p>
			<p><label for="riya-message"><?php esc_html_e( 'Your message', 'riya-creative' ); ?> *</label><textarea id="riya-message" name="sender_message" rows="6" maxlength="5000" required></textarea></p>
			<button class="button button--dark" type="submit"><?php esc_html_e( 'Send message', 'riya-creative' ); ?> <span aria-hidden="true">↗</span></button>
			<p class="contact-form__privacy"><?php esc_html_e( 'Your details are used only to respond to this enquiry.', 'riya-creative' ); ?></p>
		</form>
	</div>
	<?php
	return ob_get_clean();
}
add_shortcode( 'riya_contact_form', 'riya_contact_form_shortcode' );

function riya_handle_contact_submission() {
	if ( 'POST' !== $_SERVER['REQUEST_METHOD'] ) { wp_die( esc_html__( 'Invalid request method.', 'riya-creative' ), '', array( 'response' => 405 ) ); }
	$nonce = isset( $_POST['riya_contact_nonce'] ) ? sanitize_text_field( wp_unslash( $_POST['riya_contact_nonce'] ) ) : '';
	if ( ! wp_verify_nonce( $nonce, 'riya_contact_form' ) ) { wp_die( esc_html__( 'The form session expired. Please return and try again.', 'riya-creative' ), '', array( 'response' => 403 ) ); }
	if ( ! empty( $_POST['company'] ) ) { riya_contact_redirect( 'sent' ); }
	$name = isset( $_POST['sender_name'] ) ? sanitize_text_field( wp_unslash( $_POST['sender_name'] ) ) : '';
	$email = isset( $_POST['sender_email'] ) ? sanitize_email( wp_unslash( $_POST['sender_email'] ) ) : '';
	$subject = isset( $_POST['sender_subject'] ) ? sanitize_text_field( wp_unslash( $_POST['sender_subject'] ) ) : '';
	$message = isset( $_POST['sender_message'] ) ? sanitize_textarea_field( wp_unslash( $_POST['sender_message'] ) ) : '';
	if ( '' === $name || strlen( $name ) > 100 || ! is_email( $email ) || strlen( $email ) > 190 || '' === $message || strlen( $message ) > 5000 ) { riya_contact_redirect( 'error' ); }
	$recipient = get_theme_mod( 'contact_email', '' );
	if ( ! is_email( $recipient ) ) { $recipient = sanitize_email( get_option( 'admin_email' ) ); }
	if ( ! is_email( $recipient ) ) { riya_contact_redirect( 'error' ); }
	$mail_subject = $subject ? '[Portfolio] ' . $subject : __( 'New portfolio enquiry', 'riya-creative' );
	$mail_body = sprintf( "Name: %1$s\nEmail: %2$s\n\nMessage:\n%3$s", $name, $email, $message );
	$sent = wp_mail( $recipient, $mail_subject, $mail_body, array( 'Reply-To: ' . $name . ' <' . $email . '>' ) );
	riya_contact_redirect( $sent ? 'sent' : 'error' );
}
add_action( 'admin_post_nopriv_riya_send_contact', 'riya_handle_contact_submission' );
add_action( 'admin_post_riya_send_contact', 'riya_handle_contact_submission' );
function riya_contact_redirect( $status ) {
	$referer = wp_get_referer();
	wp_safe_redirect( add_query_arg( 'contact', sanitize_key( $status ), $referer ? $referer : home_url( '/contact/' ) ) );
	exit;
}
