<?php
/**
 * MILEYM3DIA Royal Studio — 404 Not Found Template
 *
 * @package mileym3dia-royal-restrained
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();
?>

<main id="primary">
	<section class="rs-dark-band" style="padding: clamp(4.5rem, 9vw, 7rem) 0;">
		<div class="rs-container">
			<span class="eyebrow"><?php esc_html_e( 'ERROR 404', 'mileym3dia-royal-restrained' ); ?></span>
			<h1 class="type-h1" style="margin-bottom: 0.85rem;"><?php esc_html_e( 'PAGE NOT FOUND.', 'mileym3dia-royal-restrained' ); ?></h1>
			<p style="color: var(--text-secondary); max-width: 50ch; margin-bottom: 1.85rem;">
				<?php esc_html_e( 'The page you requested moved or does not exist. Jump back to one of our main sections below.', 'mileym3dia-royal-restrained' ); ?>
			</p>
			<div style="display: flex; flex-wrap: wrap; gap: 0.75rem;">
				<a class="btn btn-primary" href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'Back to Home ›', 'mileym3dia-royal-restrained' ); ?></a>
				<a class="btn btn-secondary" href="<?php echo esc_url( m3_royal_page_url( 'services' ) ); ?>"><?php esc_html_e( 'Services', 'mileym3dia-royal-restrained' ); ?></a>
				<a class="btn btn-secondary" href="<?php echo esc_url( m3_royal_page_url( 'portfolio' ) ); ?>"><?php esc_html_e( 'Portfolio', 'mileym3dia-royal-restrained' ); ?></a>
				<a class="btn btn-secondary" href="<?php echo esc_url( m3_royal_page_url( 'resources' ) ); ?>"><?php esc_html_e( 'Resources', 'mileym3dia-royal-restrained' ); ?></a>
			</div>
		</div>
	</section>
</main>

<?php
get_footer();
