<?php
/**
 * Doctor card.
 *
 * @package MediCareHospital
 */
$specialty   = medicare_field( 'doctor_specialty', get_the_ID(), __( 'Medical Specialist', 'medicare-hospital' ) );
$credentials = medicare_field( 'doctor_credentials', get_the_ID(), '' );
?>
<article <?php post_class( 'doctor-card' ); ?>>
	<a class="doctor-card__image" href="<?php the_permalink(); ?>" aria-label="<?php echo esc_attr( sprintf( __( 'View profile of %s', 'medicare-hospital' ), get_the_title() ) ); ?>">
		<?php if ( has_post_thumbnail() ) : ?>
			<?php the_post_thumbnail( 'medicare-doctor', array( 'loading' => 'lazy' ) ); ?>
		<?php else : ?>
			<span class="doctor-placeholder" aria-hidden="true">+</span>
		<?php endif; ?>
	</a>
	<div class="doctor-card__body">
		<p class="doctor-card__specialty"><?php echo esc_html( $specialty ); ?></p>
		<h3><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
		<?php if ( $credentials ) : ?><p class="doctor-card__credentials"><?php echo esc_html( $credentials ); ?></p><?php endif; ?>
		<a class="text-link" href="<?php the_permalink(); ?>"><?php esc_html_e( 'View profile', 'medicare-hospital' ); ?> <span aria-hidden="true">→</span></a>
	</div>
</article>
