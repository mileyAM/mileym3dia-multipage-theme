<?php
/**
 * MILEYM3DIA Royal Studio — Reusable Subpage Masthead
 *
 * @package mileym3dia-royal-restrained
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
<section class="rs-subpage-hero">
	<div class="rs-container">
		<div class="rs-sec-head" style="margin-bottom: 0;">
			<div style="max-width: 68ch;">
				<?php if ( ! empty( $m3_eyebrow ) ) : ?>
					<span class="eyebrow"><?php echo esc_html( $m3_eyebrow ); ?></span>
				<?php endif; ?>
				<h1 class="type-h1"><?php echo esc_html( $m3_title ); ?></h1>
				<?php if ( ! empty( $m3_lead ) ) : ?>
					<p style="color: var(--text-secondary); font-size: 1.04rem; margin-top: 0.85rem; max-width: 58ch;">
						<?php echo esc_html( $m3_lead ); ?>
					</p>
				<?php endif; ?>
			</div>

			<?php if ( ! empty( $m3_cta_url ) && ! empty( $m3_cta_lbl ) ) : ?>
				<div>
					<a class="btn btn-primary" href="<?php echo esc_url( $m3_cta_url ); ?>">
						<?php echo esc_html( $m3_cta_lbl ); ?>
					</a>
				</div>
			<?php endif; ?>
		</div>
	</div>
</section>
