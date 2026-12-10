<?php
/**
 * MILEYM3DIA Royal Studio — Closing Royal CTA Band
 *
 * @package mileym3dia-royal-restrained
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
<section class="rs-cta" aria-labelledby="rs-cta-heading">
	<div class="rs-container" style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 2rem;">
		<div>
			<span class="eyebrow"><?php echo esc_html( get_theme_mod( 'm3_royal_cta_eyebrow', "LET'S WORK TOGETHER" ) ); ?></span>
			<h2 id="rs-cta-heading" class="type-h2" style="margin-bottom: 0.55rem;">
				<?php echo esc_html( get_theme_mod( 'm3_royal_cta_title', 'BRING YOUR VISION TO LIFE.' ) ); ?>
			</h2>
			<p style="color: var(--text-secondary); max-width: 52ch;">
				<?php echo esc_html( get_theme_mod( 'm3_royal_cta_desc', "From one-off shoots and custom websites to long-term collaborations, we're here to help you create, capture and elevate your ideas." ) ); ?>
			</p>
		</div>

		<div style="display: flex; flex-direction: column; align-items: flex-start; gap: 0.65rem;">
			<a class="btn btn-primary btn-lg" href="<?php echo esc_url( m3_royal_page_url( 'contact' ) ); ?>">
				<?php echo esc_html( get_theme_mod( 'm3_royal_header_cta', 'Get a Quote ›' ) ); ?>
			</a>
			<a class="meta-mono" style="color: var(--text-secondary);" href="<?php echo esc_url( m3_royal_page_url( 'contact' ) ); ?>">
				<?php esc_html_e( 'Or talk with us →', 'mileym3dia-royal-restrained' ); ?>
			</a>
		</div>
	</div>
</section>
