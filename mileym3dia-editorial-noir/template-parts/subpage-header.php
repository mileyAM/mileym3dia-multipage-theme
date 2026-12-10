<?php
/**
 * MILEYM3DIA Editorial Noir — Subpage Architectural Masthead
 *
 * @package mileym3dia-editorial-noir
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$m3_eyebrow = isset( $args['eyebrow'] ) ? $args['eyebrow'] : '';
$m3_title   = isset( $args['title'] ) ? $args['title'] : get_the_title();
$m3_serif   = isset( $args['serif'] ) ? $args['serif'] : '';
$m3_lead    = isset( $args['lead'] ) ? $args['lead'] : '';
$m3_cta_url = isset( $args['cta_url'] ) ? $args['cta_url'] : '';
$m3_cta_lbl = isset( $args['cta_label'] ) ? $args['cta_label'] : '';
?>
<section class="en-subpage-hero">
	<div class="en-container">
		<div class="en-section-head" style="margin-bottom: 0;">
			<div style="max-width: 68ch;">
				<?php if ( ! empty( $m3_eyebrow ) ) : ?>
					<span class="sg-index"><?php echo esc_html( $m3_eyebrow ); ?></span>
				<?php endif; ?>
				<h1 class="type-h1">
					<?php echo esc_html( $m3_title ); ?>
					<?php if ( ! empty( $m3_serif ) ) : ?>
						<span class="editorial-serif"><?php echo esc_html( $m3_serif ); ?></span>
					<?php endif; ?>
				</h1>
				<?php if ( ! empty( $m3_lead ) ) : ?>
					<p class="type-lead" style="margin-top: 0.95rem; max-width: 60ch;">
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
