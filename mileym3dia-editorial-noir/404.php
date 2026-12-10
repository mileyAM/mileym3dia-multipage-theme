<?php
/**
 * MILEYM3DIA Editorial Noir — 404 Not Found Template
 *
 * @package mileym3dia-editorial-noir
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();
?>

<main id="primary">
	<section class="en-section" style="padding: clamp(4.5rem, 9vw, 7rem) 0;">
		<div class="en-container">
			<span class="sg-index"><?php esc_html_e( 'Error 404', 'mileym3dia-editorial-noir' ); ?></span>
			<h1 class="type-h1" style="margin-bottom: 0.95rem;">
				<?php esc_html_e( 'That entry moved or no longer', 'mileym3dia-editorial-noir' ); ?>
				<span class="editorial-serif"><?php esc_html_e( 'exists.', 'mileym3dia-editorial-noir' ); ?></span>
			</h1>
			<p class="type-lead" style="max-width: 52ch; margin-bottom: 1.9rem;">
				<?php esc_html_e( 'Check the URL or head directly to our main studio sections and tool index below.', 'mileym3dia-editorial-noir' ); ?>
			</p>
			<div style="display: flex; flex-wrap: wrap; gap: 0.8rem;">
				<a class="btn btn-primary" href="<?php echo esc_url( home_url( '/' ) ); ?>">
					<?php esc_html_e( 'Return Home →', 'mileym3dia-editorial-noir' ); ?>
				</a>
				<a class="btn btn-secondary" href="<?php echo esc_url( m3_noir_page_url( 'directory' ) ); ?>">
					<?php esc_html_e( 'Tool Index', 'mileym3dia-editorial-noir' ); ?>
				</a>
				<a class="btn btn-secondary" href="<?php echo esc_url( m3_noir_page_url( 'portfolio' ) ); ?>">
					<?php esc_html_e( 'Portfolio', 'mileym3dia-editorial-noir' ); ?>
				</a>
				<a class="btn btn-secondary" href="<?php echo esc_url( m3_noir_page_url( 'services' ) ); ?>">
					<?php esc_html_e( 'Services', 'mileym3dia-editorial-noir' ); ?>
				</a>
			</div>
		</div>
	</section>
</main>

<?php
get_footer();
