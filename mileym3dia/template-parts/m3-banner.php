<?php
/**
 * Reusable M3 Hero Banner Part
 * Automatically renders either the uploaded graphic banner OR the live HTML/CSS
 * M3 Tactical Banner Engine matched to the active page's --page-accent!
 *
 * @package mileym3dia
 */

$m3_cfg = mileym3dia_get_page_config();

if ( 'none' === $m3_cfg['banner_mode'] ) {
	return;
}

if ( 'image' === $m3_cfg['banner_mode'] ) :
	$banner_url = get_template_directory_uri() . '/assets/images/' . $m3_cfg['banner_img'];
	?>
	<section class="m3-graphic-banner-wrap" aria-label="<?php esc_attr_e( 'Page Hero Banner', 'mileym3dia' ); ?>">
		<img src="<?php echo esc_url( $banner_url ); ?>" alt="<?php echo esc_attr( get_the_title() ?: get_bloginfo( 'name' ) ); ?>" class="m3-graphic-banner" />
	</section>
<?php else : ?>
	<section class="m3-banner-engine" aria-label="<?php esc_attr_e( 'Page Hero Banner', 'mileym3dia' ); ?>">
		<div class="m3-engine-watermark" aria-hidden="true">M3</div>
		<div class="m3-container m3-banner-engine-grid">
			<!-- Left Tactical HUD Column -->
			<div class="m3-hud-left" aria-hidden="true">
				<svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="#FFFFFF" stroke-width="1.3">
					<circle cx="12" cy="12" r="9"/><ellipse cx="12" cy="12" rx="4" ry="9"/><line x1="3" y1="12" x2="21" y2="12"/>
				</svg>
				<div style="font-family: var(--font-mono); font-size: 7px; letter-spacing: 0.14em; line-height: 1.35;">
					CREATE<br/>CAPTURE<br/>ELEVATE
				</div>
				<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#FFFFFF" stroke-width="1.3">
					<circle cx="12" cy="12" r="6"/><line x1="12" y1="2" x2="12" y2="22"/><line x1="2" y1="12" x2="22" y2="12"/>
				</svg>
				<div style="font-family: var(--font-mono); font-weight: 700; font-size: 0.72rem;">MM3</div>
				<div class="m3-barcode-v"></div>
			</div>

			<!-- Center Stacked Headline -->
			<div>
				<span style="display: inline-block; padding: 0.22rem 0.65rem; border: 1px solid var(--page-accent); font-family: var(--font-mono); font-size: 0.72rem; font-weight: 700; letter-spacing: 0.08em; margin-bottom: 0.75rem;">
					MILEYM<span style="color: var(--page-accent);">3</span>DIA
				</span>
				<h1 class="type-h1" style="margin-bottom: 0.6rem;">
					<?php echo esc_html( $m3_cfg['title_line_1'] ); ?><br/>
					<span style="color: var(--page-accent);"><?php echo esc_html( $m3_cfg['title_accent'] ); ?></span>
				</h1>
				<p class="mono-tag" style="color: var(--text-secondary);">
					<?php echo esc_html( $m3_cfg['subtitle'] ); ?>
				</p>
			</div>

			<!-- Right Tactical HUD Callout -->
			<aside class="m3-hud-right-box">
				<div class="mono-tag" style="color: var(--text-white); font-weight: 700;"><?php echo esc_html( $m3_cfg['hud_line_1'] ); ?></div>
				<div class="mono-tag" style="color: var(--page-accent); font-weight: 700; margin-top: 0.25rem;"><?php echo esc_html( $m3_cfg['hud_line_2'] ); ?></div>
				<div class="mono-tag" style="margin-top: 0.35rem;"><?php echo esc_html( $m3_cfg['hud_line_3'] ); ?></div>
			</aside>
		</div>
	</section>
<?php endif; ?>
