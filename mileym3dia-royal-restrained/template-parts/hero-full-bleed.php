<?php
/**
 * MILEYM3DIA Royal Studio — Hero Configuration 1: Full-Bleed Cinema Hero (100vw)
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
<section class="rs-hero-fullbleed" aria-label="<?php esc_attr_e( 'Studio Introduction', 'mileym3dia-royal-restrained' ); ?>">
	<div class="rs-hero-fullbleed-media">
		<img
			src="<?php echo esc_url( m3_royal_hero_image_url() ); ?>"
			alt="<?php echo esc_attr( get_bloginfo( 'name' ) ); ?>"
			width="1440"
			height="810"
			fetchpriority="high"
		/>
	</div>

	<div class="rs-hero-fullbleed-body">
		<div class="rs-container">
			<div class="rs-hero-fullbleed-copy">
				<span class="eyebrow" style="color: #A6B3CC;"><?php echo esc_html( $m3_eyebrow ); ?></span>

				<h1 class="type-h1" style="color: #FFFFFF; margin-bottom: 1.15rem;">
					<?php echo esc_html( $m3_line1 ); ?>
					<span style="color: var(--accent-primary);"><?php echo esc_html( $m3_accent ); ?></span>
				</h1>

				<p style="color: #A6B3CC; max-width: 50ch; margin-bottom: 1.9rem; font-size: 1.05rem;">
					<?php echo esc_html( $m3_summary ); ?>
				</p>

				<div style="display: flex; flex-wrap: wrap; gap: 0.85rem;">
					<a class="btn btn-primary btn-lg" href="<?php echo esc_url( m3_royal_page_url( 'services' ) ); ?>">
						<?php esc_html_e( 'Our Services ›', 'mileym3dia-royal-restrained' ); ?>
					</a>
					<a class="btn btn-glass btn-lg" href="<?php echo esc_url( m3_royal_page_url( 'portfolio' ) ); ?>">
						<?php esc_html_e( 'View Work ›', 'mileym3dia-royal-restrained' ); ?>
					</a>
				</div>
			</div>
		</div>
	</div>

	<div class="rs-hero-fullbleed-bar">
		<div class="rs-container rs-hero-bar-grid">
			<div>
				<div class="rs-bar-val"><?php echo esc_html( get_theme_mod( 'm3_royal_hero_bar1_val', 'Video & Film' ) ); ?></div>
				<span class="meta-mono" style="color: #A6B3CC;"><?php echo esc_html( get_theme_mod( 'm3_royal_hero_bar1_lbl', 'Commercials, Reels & Brand Stories' ) ); ?></span>
			</div>
			<div>
				<div class="rs-bar-val"><?php echo esc_html( get_theme_mod( 'm3_royal_hero_bar2_val', 'Web & Brand' ) ); ?></div>
				<span class="meta-mono" style="color: #A6B3CC;"><?php echo esc_html( get_theme_mod( 'm3_royal_hero_bar2_lbl', 'Custom WordPress & Visual Systems' ) ); ?></span>
			</div>
			<div>
				<div class="rs-bar-val"><?php echo esc_html( get_theme_mod( 'm3_royal_hero_bar3_val', 'Creator Hub' ) ); ?></div>
				<span class="meta-mono" style="color: var(--accent-spark);">&bull; <?php echo esc_html( get_theme_mod( 'm3_royal_hero_bar3_lbl', 'LUTs, Templates & Audio Tools' ) ); ?></span>
			</div>
		</div>
	</div>
</section>
