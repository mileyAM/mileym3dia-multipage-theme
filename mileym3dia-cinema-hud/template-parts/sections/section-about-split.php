<?php
/**
 * Section Template: Light-Contrast Studio Story Split
 *
 * @package mileym3dia-hud
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$m3_about_url = m3_hud_page_url( 'about' );
?>
<section class="m3-section-light" data-m3-section="about">
	<div class="m3-wrap m3-grid-2">
		<div class="m3-hero-media" style="width: 100%;">
			<img src="<?php echo esc_url( m3_hud_card_image( 'branding' ) ); ?>" alt="<?php esc_attr_e( 'About MILEYM3DIA', 'mileym3dia-hud' ); ?>" loading="lazy" />
		</div>

		<div>
			<span class="m3-eyebrow m3-eyebrow-dark"><?php echo wp_kses_post( m3_hud_brand_text( 'ABOUT MILEYM3DIA' ) ); ?></span>
			<h2 class="m3-h2">MORE THAN A STUDIO.<br />IT'S A MINDSET.</h2>
			<p style="color: var(--m3-text-dark-sec); margin: 1rem 0;">
				<?php echo wp_kses_post( m3_hud_brand_text( 'MILEYM3DIA is an independent creative studio focused on helping creators, brands, and businesses bring their ideas to life through high-quality visuals, sound, and digital tools.' ) ); ?>
			</p>
			<p style="color: var(--m3-text-dark-sec); margin-bottom: 1.65rem;">
				<?php echo wp_kses_post( m3_hud_motto_text( "Whether it's a music project, a brand identity, a custom website, or social content — we help you CREATE. CAPTURE. ELEVATE." ) ); ?>
			</p>
			<a href="<?php echo esc_url( $m3_about_url ); ?>" class="m3-btn m3-btn-dark-outline"><?php esc_html_e( 'LEARN MORE ›', 'mileym3dia-hud' ); ?></a>
		</div>
	</div>
</section>
