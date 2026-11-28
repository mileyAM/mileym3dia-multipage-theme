<?php
/**
 * Clean Architectural Cinema HUD Subpage Header
 *
 * @package mileym3dia-hud
 */

$m3_zone  = m3_hud_get_zone();
$headline = isset( $args['headline'] ) ? $args['headline'] : get_the_title();
$accent   = isset( $args['accent_word'] ) ? $args['accent_word'] : '';
$lead     = isset( $args['lead'] ) ? $args['lead'] : '';
?>
<section class="m3-subhero">
	<div class="m3-wrap m3-subhero-grid">
		<div>
			<div class="m3-eyebrow">
				<span class="m3-eyebrow-bar"></span>
				<span><?php echo esc_html( $m3_zone['label'] ); ?></span>
			</div>
			<h1 class="m3-h1">
				<?php echo esc_html( $headline ); ?>
				<?php if ( $accent ) : ?>
					<span class="m3-tilt-accent"><?php echo esc_html( $accent ); ?></span>
				<?php endif; ?>
			</h1>
			<?php if ( $lead ) : ?>
				<p style="color: var(--m3-sec); max-width: 54ch; margin-top: 0.9rem; font-size: 1rem;">
					<?php echo esc_html( $lead ); ?>
				</p>
			<?php endif; ?>
		</div>

		<aside class="m3-card" style="gap: 0.75rem;">
			<div style="display: flex; justify-content: space-between; align-items: center;" class="m3-mono">
				<span style="color: var(--zone-accent);"><span class="m3-rec-dot"></span>REC 00:24:19:02</span>
				<span>24.00 FPS</span>
			</div>
			<div style="font-family: var(--f-mono); font-size: 0.82rem; font-weight: 700;">
				<?php echo esc_html( $m3_zone['slate'] ); ?>
			</div>
			<div style="display: flex; justify-content: space-between; align-items: center; padding-top: 0.6rem; border-top: 1px solid var(--m3-border);">
				<span class="m3-mono">M3-SPEC-84920</span>
				<div class="m3-barcode" aria-hidden="true"></div>
			</div>
		</aside>
	</div>
</section>
<?php get_template_part( 'template-parts/sprocket-seam' ); ?>
