<?php
/**
 * Section Template: Closing Call-To-Action Banner
 *
 * @package mileym3dia-hud
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$m3_contact_url = m3_hud_page_url( 'contact' );
?>
<section class="m3-cta" data-m3-section="cta">
	<div class="m3-wrap m3-cta-inner">
		<div>
			<span class="m3-eyebrow"><?php esc_html_e( "LET'S WORK TOGETHER", 'mileym3dia-hud' ); ?></span>
			<h2 class="m3-h2"><?php echo wp_kses_post( m3_hud_motto_text( get_theme_mod( 'm3_cta_heading', 'BRING YOUR VISION TO LIFE.' ) ) ); ?></h2>
			<p style="color: var(--m3-text-sec); margin-top: 0.5rem; max-width: 52ch;">
				<?php echo wp_kses_post( m3_hud_motto_text( get_theme_mod( 'm3_cta_sub', "From single projects to ongoing creative partnerships, we're here to help you CREATE. CAPTURE. ELEVATE." ) ) ); ?>
			</p>
		</div>
		<a href="<?php echo esc_url( $m3_contact_url ); ?>" class="m3-btn m3-btn-primary"><?php echo esc_html( get_theme_mod( 'm3_header_cta_text', 'GET A QUOTE ›' ) ); ?></a>
	</div>
</section>
