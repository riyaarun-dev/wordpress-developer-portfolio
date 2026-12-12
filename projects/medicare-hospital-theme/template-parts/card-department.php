<?php
/**
 * Department card.
 *
 * @package MediCareHospital
 */
$icon  = medicare_field( 'department_icon', get_the_ID(), '+' );
$intro = medicare_field( 'department_intro', get_the_ID(), medicare_get_summary( get_the_ID(), 18 ) );
?>
<article <?php post_class( 'department-card' ); ?>>
	<a class="department-card__link" href="<?php the_permalink(); ?>">
		<span class="department-card__icon" aria-hidden="true"><?php echo esc_html( $icon ); ?></span>
		<h3><?php the_title(); ?></h3>
		<p><?php echo esc_html( $intro ); ?></p>
		<span class="text-link"><?php esc_html_e( 'Explore department', 'medicare-hospital' ); ?> <span aria-hidden="true">→</span></span>
	</a>
</article>
