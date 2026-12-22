<?php
/**
 * Search results.
 *
 * @package MediCareHospital
 */
get_header();
?>
<main id="main-content" class="content-page">
	<section class="page-hero page-hero--compact"><div class="container"><span class="eyebrow"><?php esc_html_e( 'SEARCH', 'medicare-hospital' ); ?></span><h1><?php printf( esc_html__( 'Results for: %s', 'medicare-hospital' ), '<span>' . esc_html( get_search_query() ) . '</span>' ); ?></h1></div></section>
	<section class="section"><div class="container content-container">
		<?php if ( have_posts() ) : ?>
			<div class="search-results"><?php while ( have_posts() ) : the_post(); ?><article class="search-result"><p class="eyebrow"><?php echo esc_html( get_post_type_object( get_post_type() )->labels->singular_name ?? get_post_type() ); ?></p><h2><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2><p><?php echo esc_html( medicare_get_summary( get_the_ID(), 30 ) ); ?></p><a class="text-link" href="<?php the_permalink(); ?>"><?php esc_html_e( 'Read more', 'medicare-hospital' ); ?> →</a></article><?php endwhile; ?></div>
			<div class="pagination"><?php the_posts_pagination(); ?></div>
		<?php else : ?>
			<div class="empty-state"><h2><?php esc_html_e( 'No results found', 'medicare-hospital' ); ?></h2><p><?php esc_html_e( 'Try another search term.', 'medicare-hospital' ); ?></p><?php get_search_form(); ?></div>
		<?php endif; ?>
	</div></section>
</main>
<?php get_footer(); ?>
