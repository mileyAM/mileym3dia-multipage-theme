<?php
/**
 * MILEYM3DIA Royal Studio — Hero Configuration 2: Split Royal Studio Hero
 *
 * Faithful realization of Section [A] in design-system-v2-restrained.html.
 *
 * @package mileym3dia-royal-restrained
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$m3_eyebrow = get_theme_mod( 'm3_royal_hero_eyebrow', 'CREATIVE STUDIO' );
$m3_line1   = get_theme_mod( 'm3_royal_hero_title_line1', 'WE CREATE VISUALS THAT HIT' );
$m3_accent  = get_theme_mod( 'm3_royal_hero_title_accent', 'DIFFERENT.' );
$m3_summary = get_theme_mod(
	'm3_royal_hero_summary',
	'Video production, web design, branding, music production and digital tools for creators, businesses and independent artists.'
);
?>
<section class="rs-hero-split" aria-label="<?php esc_attr_e( 'Studio Introduction', 'mileym3dia-royal-restrained' ); ?>">
	<div class="rs-container rs-split-2">
		<div>
			<span class="eyebrow"><?php echo esc_html( $m3_eyebrow ); ?></span>

			<h1 class="type-h1" style="margin-bottom: 1.1rem;">
				<?php echo esc_html( $m3_line1 ); ?>
				<span style="color: var(--accent-primary);"><?php echo esc_html( $m3_accent ); ?></span>
			</h1>

			<p style="color: var(--text-secondary); max-width: 48ch; margin-bottom: 1.75rem;">
				<?php echo esc_html( $m3_summary ); ?>
			</p>

			<div style="display: flex; flex-wrap: wrap; gap: 0.85rem;">
				<a class="btn btn-primary" href="<?php echo esc_url( m3_royal_page_url( 'services' ) ); ?>">
					<?php esc_html_e( 'Our Services ›', 'mileym3dia-royal-restrained' ); ?>
				</a>
				<a class="btn btn-secondary" href="<?php echo esc_url( m3_royal_page_url( 'portfolio' ) ); ?>">
					<?php esc_html_e( 'View Work ›', 'mileym3dia-royal-restrained' ); ?>
				</a>
			</div>
		</div>

		<div class="rs-media-frame">
			<span class="tag-neutral"><span class="spark-dot"></span> <?php echo esc_html( get_theme_mod( 'm3_royal_hero_caption_title', 'Full-Service Creative Studio & Creator Hub' ) ); ?></span>
			<img
				src="<?php echo esc_url( m3_royal_hero_image_url() ); ?>"
				alt="<?php echo esc_attr( get_bloginfo( 'name' ) ); ?>"
				fetchpriority="high"
			/>
		</div>
	</div>
</section>
