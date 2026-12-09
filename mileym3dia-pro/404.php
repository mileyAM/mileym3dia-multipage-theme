<?php
/**
 * MILEYM3DIA Pro — 404 Not Found Template
 *
 * @package mileym3dia-pro
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();
?>

<main id="primary" class="zone-red">
	<section class="m3-section" style="padding: clamp(4.5rem, 9vw, 7rem) 0;">
		<div class="m3-container">
			<span class="m3-eyebrow"><?php esc_html_e( 'Error 404', 'mileym3dia-pro' ); ?></span>
			<h1 class="m3-h1" style="margin-bottom: 0.85rem;">
				<?php esc_html_e( 'That Page Moved Or No Longer Exists.', 'mileym3dia-pro' ); ?>
			</h1>
			<p style="color: var(--text-secondary); max-width: 54ch; margin-bottom: 1.85rem;">
				<?php esc_html_e( 'Check the address or head directly to one of our main studio sections below.', 'mileym3dia-pro' ); ?>
			</p>

			<div style="display: flex; flex-wrap: wrap; gap: 0.75rem;">
				<a class="m3-btn m3-btn-red" href="<?php echo esc_url( home_url( '/' ) ); ?>">
					<?php esc_html_e( 'Back to Home ›', 'mileym3dia-pro' ); ?>
				</a>
				<a class="m3-btn m3-btn-ghost" href="<?php echo esc_url( m3_pro_page_url( 'services' ) ); ?>">
					<?php esc_html_e( 'Services ›', 'mileym3dia-pro' ); ?>
				</a>
				<a class="m3-btn m3-btn-ghost" href="<?php echo esc_url( m3_pro_page_url( 'portfolio' ) ); ?>">
					<?php esc_html_e( 'Portfolio ›', 'mileym3dia-pro' ); ?>
				</a>
				<a class="m3-btn m3-btn-ghost" href="<?php echo esc_url( m3_pro_page_url( 'creator-hub' ) ); ?>">
					<?php esc_html_e( 'Creator Hub ›', 'mileym3dia-pro' ); ?>
				</a>
			</div>
		</div>
	</section>
</main>

<?php
get_footer();
