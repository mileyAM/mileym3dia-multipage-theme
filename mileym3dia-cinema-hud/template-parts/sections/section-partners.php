<?php
/**
 * Section Template: Partner & Workflow Strip
 *
 * @package mileym3dia-hud
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$m3_partners_lbl = get_theme_mod( 'm3_partners_label', 'TRUSTED BY CREATORS & BRANDS' );
$m3_partners_raw = get_theme_mod( 'm3_partners_list', 'SONY, Adobe, DJI, RØDE, GoPro, Splice, Ableton, YouTube' );
$m3_partners     = array_values( array_filter( array_map( 'trim', explode( ',', (string) $m3_partners_raw ) ) ) );

if ( empty( $m3_partners ) ) {
	return;
}
?>
<div class="m3-partners" data-m3-section="partners">
	<div class="m3-wrap m3-partners-inner">
		<span class="m3-partners-label"><?php echo esc_html( $m3_partners_lbl ); ?></span>
		<div class="m3-partners-logos">
			<?php foreach ( $m3_partners as $p_item ) : ?>
				<span><?php echo esc_html( $p_item ); ?></span>
			<?php endforeach; ?>
		</div>
	</div>
</div>
