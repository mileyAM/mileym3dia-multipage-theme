<?php
/**
 * MILEYM3DIA Pro — Architectural 35mm Film Divider Seam
 *
 * Separates color-harmonized scroll zones cleanly without color clash.
 *
 * @package mileym3dia-pro
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$m3_left_text  = isset( $args['left'] ) ? $args['left'] : 'MILEYM3DIA STUDIO';
$m3_highlight  = isset( $args['highlight'] ) ? $args['highlight'] : 'CREATE · CAPTURE · ELEVATE';
$m3_accent_var = isset( $args['color'] ) ? $args['color'] : 'var(--zone-color)';
?>
<div class="m3-sprocket-seam" aria-hidden="true">
	<div class="m3-sprocket-holes"><span></span><span></span><span></span></div>
	<div>
		<?php echo wp_kses_post( m3_pro_brand_text( $m3_left_text ) ); ?> &bull;
		<strong style="color: <?php echo esc_attr( $m3_accent_var ); ?>;"><?php echo wp_kses_post( m3_pro_brand_text( $m3_highlight ) ); ?></strong>
	</div>
	<div class="m3-sprocket-holes"><span></span><span></span><span></span></div>
</div>
