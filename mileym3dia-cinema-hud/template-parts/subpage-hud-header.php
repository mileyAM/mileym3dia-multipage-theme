<?php
/**
 * Clean, Purposeful Subpage Hero Header
 *
 * @package mileym3dia-hud
 */

$eyebrow  = isset( $args['eyebrow'] ) ? $args['eyebrow'] : 'MILEYM3DIA';
$headline = isset( $args['headline'] ) ? $args['headline'] : get_the_title();
$accent   = isset( $args['accent_word'] ) ? $args['accent_word'] : '';
$lead     = isset( $args['lead'] ) ? $args['lead'] : '';
?>
<section class="m3-page-hero">
	<div class="m3-wrap">
		<span class="m3-eyebrow"><?php echo esc_html( $eyebrow ); ?></span>
		<h1 class="m3-h1">
			<?php echo esc_html( $headline ); ?>
			<?php if ( $accent ) : ?>
				<span class="m3-accent-red"><?php echo esc_html( $accent ); ?></span>
			<?php endif; ?>
		</h1>
		<?php if ( $lead ) : ?>
			<p style="color: var(--m3-text-sec); max-width: 56ch; margin-top: 1rem; font-size: 1.04rem;">
				<?php echo esc_html( $lead ); ?>
			</p>
		<?php endif; ?>
	</div>
</section>
