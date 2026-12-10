<?php
/**
 * MILEYM3DIA Editorial Noir — Hero Configuration 1: Full-Bleed Cinema Hero (100vw)
 *
 * Edge-to-edge widescreen studio backdrop with directional Smoked Obsidian vignette,
 * Instrument Serif italic headline accent, dual CTAs, and anchored bottom ledger bar.
 *
 * @package mileym3dia-editorial-noir
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$m3_eyebrow = get_theme_mod( 'm3_noir_hero_eyebrow', 'CREATIVE MEDIA STUDIO & CURATED INDEX' );
$m3_start   = get_theme_mod( 'm3_noir_hero_title_start', 'Where creative' );
$m3_serif   = get_theme_mod( 'm3_noir_hero_title_serif', 'studios' );
$m3_end     = get_theme_mod( 'm3_noir_hero_title_end', '& essential tools converge.' );
$m3_summary = get_theme_mod(
	'm3_noir_hero_summary',
	'MILEYM3DIA crafts cinema-grade video productions, custom WordPress platforms, original sound design, and field-tested digital utilities for independent builders.'
);
$m3_booking = get_theme_mod( 'm3_noir_booking_status', 'Studio Booking Open' );
?>
<section class="en-hero-fullbleed" aria-label="<?php esc_attr_e( 'Studio Introduction', 'mileym3dia-editorial-noir' ); ?>">
	<div class="en-hero-fullbleed-media">
		<img
			src="<?php echo esc_url( m3_noir_hero_image_url() ); ?>"
			alt="<?php echo esc_attr( get_bloginfo( 'name' ) ); ?>"
			width="1440"
			height="810"
			fetchpriority="high"
		/>
	</div>

	<div class="en-hero-fullbleed-body">
		<div class="en-container">
			<div class="en-hero-fullbleed-copy">
				<div style="display: flex; flex-wrap: wrap; align-items: center; gap: 0.75rem; margin-bottom: 1.1rem;">
					<span class="meta-label" style="color: var(--color-primary); font-weight: 700;">
						<?php echo esc_html( $m3_eyebrow ); ?>
					</span>
					<?php if ( ! empty( $m3_booking ) ) : ?>
						<span class="badge badge-verified">&bull; <?php echo esc_html( $m3_booking ); ?></span>
					<?php endif; ?>
				</div>

				<h1 class="type-h1" style="color: #F3EFE6; margin-bottom: 1.2rem;">
					<?php echo esc_html( $m3_start ); ?>
					<span class="editorial-serif" style="color: #E4A838;"><?php echo esc_html( $m3_serif ); ?></span>
					<?php echo esc_html( $m3_end ); ?>
				</h1>

				<p class="type-lead" style="max-width: 54ch; margin-bottom: 2rem;">
					<?php echo esc_html( $m3_summary ); ?>
				</p>

				<div style="display: flex; flex-wrap: wrap; gap: 0.85rem;">
					<a class="btn btn-primary btn-lg" href="<?php echo esc_url( m3_noir_page_url( 'portfolio' ) ); ?>">
						<?php esc_html_e( 'Explore Selected Work →', 'mileym3dia-editorial-noir' ); ?>
					</a>
					<a class="btn btn-glass btn-lg" href="<?php echo esc_url( m3_noir_page_url( 'directory' ) ); ?>">
						<?php esc_html_e( 'Browse Tool Index', 'mileym3dia-editorial-noir' ); ?>
					</a>
				</div>
			</div>
		</div>
	</div>

	<div class="en-hero-fullbleed-ledger">
		<div class="en-container en-hero-ledger-grid">
			<div>
				<div class="en-ledger-num"><?php echo esc_html( get_theme_mod( 'm3_noir_hero_stat1_val', 'Film · Web · Sound' ) ); ?></div>
				<span class="meta-label" style="color: #B5AFA2;"><?php echo esc_html( get_theme_mod( 'm3_noir_hero_stat1_lbl', 'Full-Service Production' ) ); ?></span>
			</div>
			<div>
				<div class="en-ledger-num"><?php echo esc_html( get_theme_mod( 'm3_noir_hero_stat2_val', 'Custom WP' ) ); ?></div>
				<span class="meta-label" style="color: #B5AFA2;"><?php echo esc_html( get_theme_mod( 'm3_noir_hero_stat2_lbl', 'Fast, Responsive Builds' ) ); ?></span>
			</div>
			<div>
				<div class="en-ledger-num"><?php echo esc_html( get_theme_mod( 'm3_noir_hero_stat3_val', 'Creator Hub' ) ); ?></div>
				<span class="meta-label" style="color: #45C486;">&bull; <?php echo esc_html( get_theme_mod( 'm3_noir_hero_stat3_lbl', 'LUTs, Kits & Templates' ) ); ?></span>
			</div>
		</div>
	</div>
</section>
