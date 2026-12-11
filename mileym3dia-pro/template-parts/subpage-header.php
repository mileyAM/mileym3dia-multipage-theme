<?php
/**
 * MILEYM3DIA Pro — Reusable Subpage Header Band
 *
 * @package mileym3dia-pro
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$m3_eyebrow = isset( $args['eyebrow'] ) ? $args['eyebrow'] : get_bloginfo( 'name' );
$m3_title   = isset( $args['title'] ) ? $args['title'] : get_the_title();
$m3_lead    = isset( $args['lead'] ) ? $args['lead'] : '';
$m3_cta_url = isset( $args['cta_url'] ) ? $args['cta_url'] : '';
$m3_cta_lbl = isset( $args['cta_label'] ) ? $args['cta_label'] : '';
?>
<section class="m3-subpage-hero">
	<div class="m3-container">
		<div class="m3-sec-head" style="margin-bottom: 0;">
			<div style="max-width: 68ch;">
				<?php if ( ! empty( $m3_eyebrow ) ) : ?>
					<span class="m3-eyebrow"><?php echo wp_kses_post( m3_pro_brand_text( $m3_eyebrow ) ); ?></span>
				<?php endif; ?>
				<h1 class="m3-h1"><?php echo wp_kses_post( m3_pro_brand_text( $m3_title ) ); ?></h1>
				<?php if ( ! empty( $m3_lead ) ) : ?>
					<p style="color: var(--text-secondary); font-size: 1.04rem; margin-top: 0.85rem; max-width: 60ch;">
						<?php echo wp_kses_post( m3_pro_brand_text( $m3_lead ) ); ?>
					</p>
				<?php endif; ?>
			</div>

			<?php if ( ! empty( $m3_cta_url ) && ! empty( $m3_cta_lbl ) ) : ?>
				<div>
					<a class="m3-btn m3-btn-zone" href="<?php echo esc_url( $m3_cta_url ); ?>">
						<?php echo esc_html( $m3_cta_lbl ); ?>
					</a>
				</div>
			<?php endif; ?>
		</div>
	</div>
</section>
