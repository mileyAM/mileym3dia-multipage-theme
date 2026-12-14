<?php
/**
 * Clean, Purposeful Subpage Hero Header with Strict Red-3 MILEYM3DIA Styling
 *
 * @package mileym3dia-hud
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$eyebrow  = isset( $args['eyebrow'] ) ? $args['eyebrow'] : 'MILEYM3DIA';
$headline = isset( $args['headline'] ) ? $args['headline'] : get_the_title();
$accent   = isset( $args['accent_word'] ) ? $args['accent_word'] : '';
$lead     = isset( $args['lead'] ) ? $args['lead'] : '';
?>
<section class="m3-page-hero">
	<div class="m3-wrap">
		<span class="m3-eyebrow"><?php echo wp_kses_post( m3_hud_brand_text( $eyebrow ) ); ?></span>
		<h1 class="m3-h1">
			<?php echo wp_kses_post( m3_hud_motto_text( $headline ) ); ?>
			<?php if ( $accent ) : ?>
				<?php $is_elevate = ( 0 === stripos( trim( $accent ), 'ELEVATE' ) ); ?>
				<span class="<?php echo esc_attr( $is_elevate ? 'm3-elevate-word' : 'm3-accent-red' ); ?>"><?php echo esc_html( $accent ); ?></span>
			<?php endif; ?>
		</h1>
		<?php if ( $lead ) : ?>
			<p style="color: var(--m3-text-sec); max-width: 58ch; margin-top: 1rem; font-size: 1.04rem;">
				<?php echo wp_kses_post( m3_hud_brand_text( $lead ) ); ?>
			</p>
		<?php endif; ?>
	</div>
</section>
