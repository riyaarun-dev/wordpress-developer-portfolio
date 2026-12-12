<?php
/**
 * ACF-powered homepage template.
 *
 * @package PortfolioACFServiceTheme
 */
get_header();

$hero_title       = function_exists( 'get_field' ) ? get_field( 'hero_title' ) : '';
$hero_description = function_exists( 'get_field' ) ? get_field( 'hero_description' ) : '';
$hero_button_text = function_exists( 'get_field' ) ? get_field( 'hero_button_text' ) : '';
$hero_button_url  = function_exists( 'get_field' ) ? get_field( 'hero_button_url' ) : '';
$hero_image_id    = function_exists( 'get_field' ) ? get_field( 'hero_image' ) : 0;

if ( empty( $hero_title ) ) {
	$hero_title = get_bloginfo( 'name' );
}
if ( empty( $hero_description ) ) {
	$hero_description = get_bloginfo( 'description' );
}
?>
<section class="hero-section">
	<div class="site-container hero-section__grid">
		<div class="hero-section__content">
			<p class="eyebrow"><?php esc_html_e( 'Your trusted service partner', 'portfolio-acf-service-theme' ); ?></p>
			<h1><?php echo esc_html( $hero_title ); ?></h1>
			<?php if ( $hero_description ) : ?>
				<p class="hero-section__description"><?php echo esc_html( $hero_description ); ?></p>
			<?php endif; ?>

			<?php if ( $hero_button_text && $hero_button_url ) : ?>
				<a class="button button--primary" href="<?php echo esc_url( $hero_button_url ); ?>">
					<?php echo esc_html( $hero_button_text ); ?>
				</a>
			<?php endif; ?>
		</div>

		<?php if ( $hero_image_id ) : ?>
			<div class="hero-section__image">
				<?php
				echo wp_get_attachment_image(
					(int) $hero_image_id,
					'large',
					false,
					array(
						'loading' => 'eager',
						'alt'     => esc_attr( get_post_meta( (int) $hero_image_id, '_wp_attachment_image_alt', true ) ),
					)
				);
				?>
			</div>
		<?php else : ?>
			<div class="hero-section__placeholder" aria-hidden="true">
				<span><?php esc_html_e( 'Add a hero image in the Homepage Fields panel.', 'portfolio-acf-service-theme' ); ?></span>
			</div>
		<?php endif; ?>
	</div>
</section>

<section class="intro-section site-container">
	<h2><?php esc_html_e( 'A clear, simple way to work together', 'portfolio-acf-service-theme' ); ?></h2>
	<p><?php esc_html_e( 'Introduce your services, explain your process, and help visitors take the next step.', 'portfolio-acf-service-theme' ); ?></p>
</section>

<?php if ( have_posts() ) : ?>
	<?php while ( have_posts() ) : ?>
		<?php the_post(); ?>
		<?php if ( trim( get_the_content() ) ) : ?>
			<section class="homepage-content site-container">
				<?php the_content(); ?>
			</section>
		<?php endif; ?>
	<?php endwhile; ?>
<?php endif; ?>

<?php
get_footer();
