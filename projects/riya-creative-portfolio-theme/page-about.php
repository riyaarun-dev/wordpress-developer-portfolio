<?php
/**
 * Template Name: About
 * Template Post Type: page
 *
 * @package RiyaCreative
 */
get_header();
?>
<main id="main-content" class="about-page">
<section class="archive-hero section-shell"><p class="section-label"><?php esc_html_e( 'A LITTLE ABOUT ME', 'riya-creative' ); ?></p><h1><?php esc_html_e( 'Curious by nature.', 'riya-creative' ); ?><br><span class="heading-italic"><?php esc_html_e( 'Developer by craft.', 'riya-creative' ); ?></span></h1><p><?php echo esc_html( get_theme_mod( 'about_intro', 'WordPress Developer with 5+ years of experience creating and maintaining websites, custom themes, plugins, and content-driven experiences.' ) ); ?></p></section>
<section class="section-shell about-content"><div class="about-statement"><span class="about-statement__mark">R.</span><p><?php esc_html_e( 'I enjoy turning complex requirements into digital experiences that feel clear, useful, and considered.', 'riya-creative' ); ?></p></div><div class="entry-content about-editor-content"><?php while ( have_posts() ) : the_post(); the_content(); endwhile; ?></div></section>
<section class="section-shell about-facts"><div><strong>5+</strong><span><?php esc_html_e( 'Years of WordPress experience', 'riya-creative' ); ?></span></div><div><strong>01</strong><span><?php esc_html_e( 'Focus: custom WordPress development', 'riya-creative' ); ?></span></div><div><strong>∞</strong><span><?php esc_html_e( 'Curiosity for better ways to build', 'riya-creative' ); ?></span></div></section>
<section class="section-shell about-skills"><p class="section-label"><?php esc_html_e( 'AREAS OF PRACTICE', 'riya-creative' ); ?></p><div class="about-skill-grid"><span>Custom Themes</span><span>Plugin Development</span><span>Gutenberg Blocks</span><span>ACF</span><span>WooCommerce</span><span>PHP & JavaScript</span><span>Elementor</span><span>Responsive UI</span></div></section>
</main>
<?php get_footer(); ?>
