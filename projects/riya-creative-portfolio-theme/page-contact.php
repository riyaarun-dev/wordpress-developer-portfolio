<?php
/**
 * Template Name: Contact
 * Template Post Type: page
 *
 * @package RiyaCreative
 */
get_header();
$email = get_theme_mod( 'contact_email', '' );
?>
<main id="main-content" class="contact-page section-shell">
<header class="contact-page__intro"><p class="section-label"><?php esc_html_e( 'SAY HELLO', 'riya-creative' ); ?></p><h1><?php esc_html_e( 'Have a good one', 'riya-creative' ); ?><br><span class="heading-italic"><?php esc_html_e( 'in mind?', 'riya-creative' ); ?></span></h1><p><?php esc_html_e( 'Whether you have a project, an opportunity, or simply want to talk WordPress, I’d love to hear from you.', 'riya-creative' ); ?></p></header>
<div class="contact-page__layout"><div class="contact-page__details"><span><?php esc_html_e( 'THE BEST WAY TO REACH ME', 'riya-creative' ); ?></span><h2><?php esc_html_e( 'Send me a note.', 'riya-creative' ); ?></h2><p><?php esc_html_e( 'Share a little about what you have in mind. I’ll get back to you as soon as I can.', 'riya-creative' ); ?></p><?php if ( is_email( $email ) ) : ?><a class="contact-email" href="<?php echo esc_url( 'mailto:' . antispambot( $email ) ); ?>"><?php echo esc_html( antispambot( $email ) ); ?> ↗</a><?php endif; ?></div><div class="contact-page__form"><?php echo do_shortcode( '[riya_contact_form]' ); ?></div></div>
</main>
<?php get_footer(); ?>
