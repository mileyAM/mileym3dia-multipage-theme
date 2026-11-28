<?php
/**
 * 35mm Film Sprocket Track Divider
 *
 * @package mileym3dia
 */

$label = isset( $args['label'] ) ? $args['label'] : 'EASTMAN 500T • 7219 • M3-STUDIO • 24.00 FPS • LATENT #1024';
?>
<div class="sprocket-seam" aria-hidden="true">
	<div class="sprocket-holes"><span></span><span></span><span></span></div>
	<span><?php echo esc_html( $label ); ?></span>
	<div class="sprocket-holes"><span></span><span></span><span></span></div>
</div>
