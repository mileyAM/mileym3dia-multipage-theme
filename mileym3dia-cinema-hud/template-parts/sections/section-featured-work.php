<?php
/**
 * Section Template: Featured Work / Portfolio Showreel Split
 *
 * @package mileym3dia-hud
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$m3_work_url = m3_hud_page_url( 'portfolio' );
?>
<section class="m3-section-dark" data-m3-section="work">
	<div class="m3-wrap m3-grid-2">
		<div>
			<span class="m3-eyebrow"><?php esc_html_e( 'FEATURED WORK', 'mileym3dia-hud' ); ?></span>
			<h2 class="m3-h2"><?php echo wp_kses_post( m3_hud_motto_text( get_theme_mod( 'm3_work_heading', 'REAL PROJECTS. REAL RESULTS.' ) ) ); ?></h2>
			<p style="color: var(--m3-text-sec); margin: 0.9rem 0 1.65rem; max-width: 44ch;">
				<?php echo wp_kses_post( m3_hud_brand_text( get_theme_mod( 'm3_work_sub', 'A look at recent projects across commercial video, custom web design, branding, music production, and creator visuals.' ) ) ); ?>
			</p>
			<a href="<?php echo esc_url( $m3_work_url ); ?>" class="m3-btn m3-btn-outline">
				<?php esc_html_e( 'VIEW FULL PORTFOLIO →', 'mileym3dia-hud' ); ?>
			</a>
		</div>

		<a href="<?php echo esc_url( $m3_work_url ); ?>" class="m3-hero-media" style="display: block; width: 100%;">
			<img src="<?php echo esc_url( m3_hud_card_image( 'cinema' ) ); ?>" alt="<?php esc_attr_e( 'Featured Brand Showreel', 'mileym3dia-hud' ); ?>" loading="lazy" />
			<div style="position: absolute; inset: 0; z-index: 2; display: grid; place-items: center;">
				<span style="width: 62px; height: 62px; border-radius: 50%; background: var(--m3-btn-bg); color: var(--m3-btn-text); display: grid; place-items: center; font-size: 1.15rem; box-shadow: 0 12px 30px rgba(0,0,0,0.5);">▶</span>
			</div>
			<div class="m3-hero-caption">
				<span><?php echo wp_kses_post( m3_hud_brand_text( 'MILEYM3DIA SHOWREEL' ) ); ?></span>
				<span><?php echo wp_kses_post( m3_hud_motto_text( 'CREATE • CAPTURE • ELEVATE' ) ); ?></span>
			</div>
		</a>
	</div>
</section>
