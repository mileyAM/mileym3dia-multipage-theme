<?php
/**
 * Section Template: 3-Step Studio Process Band (CREATE. CAPTURE. ELEVATE.)
 *
 * @package mileym3dia-hud
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
<section class="m3-section-light" data-m3-section="process">
	<div class="m3-wrap">
		<div class="m3-sec-header">
			<div>
				<span class="m3-eyebrow m3-eyebrow-dark"><?php esc_html_e( 'HOW WE WORK', 'mileym3dia-hud' ); ?></span>
				<h2 class="m3-h2"><?php echo wp_kses_post( m3_hud_motto_text( 'CREATE. CAPTURE. ELEVATE.' ) ); ?></h2>
			</div>
		</div>

		<div class="m3-grid-3">
			<div class="m3-process-card">
				<span class="m3-pillar-num">01 · CREATE</span>
				<h3 class="m3-h3" style="margin: 0.45rem 0;"><?php esc_html_e( 'Scope & Direction', 'mileym3dia-hud' ); ?></h3>
				<p style="color: var(--m3-text-dark-sec); font-size: 0.93rem;">
					<?php esc_html_e( 'Pick a focused mini-job or full project scope. We align on deliverables, references, timeline, and clear flat-rate pricing upfront.', 'mileym3dia-hud' ); ?>
				</p>
			</div>
			<div class="m3-process-card">
				<span class="m3-pillar-num">02 · CAPTURE</span>
				<h3 class="m3-h3" style="margin: 0.45rem 0;"><?php esc_html_e( 'Production & Build', 'mileym3dia-hud' ); ?></h3>
				<p style="color: var(--m3-text-dark-sec); font-size: 0.93rem;">
					<?php esc_html_e( 'Hands-on filming, WordPress engineering, audio production, or visual identity design with milestone previews.', 'mileym3dia-hud' ); ?>
				</p>
			</div>
			<div class="m3-process-card">
				<span class="m3-pillar-num">03 · <span class="m3-elevate-word">ELEVATE</span></span>
				<h3 class="m3-h3" style="margin: 0.45rem 0;"><?php esc_html_e( 'Polish & Launch', 'mileym3dia-hud' ); ?></h3>
				<p style="color: var(--m3-text-dark-sec); font-size: 0.93rem;">
					<?php esc_html_e( 'Final color/audio mastering, mobile QA, and organized master deliverables ready to publish across every platform.', 'mileym3dia-hud' ); ?>
				</p>
			</div>
		</div>
	</div>
</section>
