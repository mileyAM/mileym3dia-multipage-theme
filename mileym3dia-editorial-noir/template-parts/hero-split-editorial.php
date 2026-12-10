<?php
/**
 * MILEYM3DIA Editorial Noir — Hero Configuration 2: Split Editorial + Directory Search
 *
 * Faithful realization of Section A in design-system-v1-editorial-noir.html:
 * 1.18fr / 0.82fr split with live WordPress search strip, 3-column metrics row,
 * and 4:3 Spotlight Feature showcase card.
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
<section class="en-hero-split" aria-label="<?php esc_attr_e( 'Studio Introduction', 'mileym3dia-editorial-noir' ); ?>">
	<div class="en-container en-hero-split-grid">
		<div class="en-hero-split-copy">
			<div>
				<span class="sg-index" style="margin-bottom: 0.85rem;"><?php echo esc_html( $m3_eyebrow ); ?></span>
				<h1 class="type-h1" style="margin-bottom: 1.15rem;">
					<?php echo esc_html( $m3_start ); ?>
					<span class="editorial-serif"><?php echo esc_html( $m3_serif ); ?></span>
					<?php echo esc_html( $m3_end ); ?>
				</h1>
				<p class="type-lead" style="max-width: 52ch; margin-bottom: 1.75rem;">
					<?php echo esc_html( $m3_summary ); ?>
				</p>

				<form class="en-search-strip" role="search" method="get" action="<?php echo esc_url( home_url( '/' ) ); ?>">
					<label class="screen-reader-text" for="en-hero-search">
						<?php esc_html_e( 'Search tools, case studies, or essays', 'mileym3dia-editorial-noir' ); ?>
					</label>
					<input
						type="search"
						id="en-hero-search"
						name="s"
						placeholder="<?php esc_attr_e( 'Search tools, case studies, or essays...', 'mileym3dia-editorial-noir' ); ?>"
					/>
					<button type="submit" class="btn btn-primary btn-sm">
						<?php esc_html_e( 'Explore Index →', 'mileym3dia-editorial-noir' ); ?>
					</button>
				</form>
			</div>

			<div class="en-stats-row">
				<div>
					<div class="en-stat-num"><?php echo esc_html( get_theme_mod( 'm3_noir_hero_stat1_val', 'Film · Web · Sound' ) ); ?></div>
					<span class="meta-label"><?php echo esc_html( get_theme_mod( 'm3_noir_hero_stat1_lbl', 'Full-Service Production' ) ); ?></span>
				</div>
				<div>
					<div class="en-stat-num"><?php echo esc_html( get_theme_mod( 'm3_noir_hero_stat2_val', 'Custom WP' ) ); ?></div>
					<span class="meta-label"><?php echo esc_html( get_theme_mod( 'm3_noir_hero_stat2_lbl', 'Fast, Responsive Builds' ) ); ?></span>
				</div>
				<div>
					<div class="en-stat-num"><?php echo esc_html( gmdate( 'Y' ) ); ?></div>
					<span class="meta-label" style="color: var(--color-accent);">&bull; <?php echo esc_html( $m3_booking ); ?></span>
				</div>
			</div>
		</div>

		<aside class="en-spotlight-card" aria-label="<?php esc_attr_e( 'Featured Studio Work', 'mileym3dia-editorial-noir' ); ?>">
			<div class="en-card-top-meta" style="margin-bottom: 0;">
				<span class="meta-label"><?php esc_html_e( 'Spotlight Feature', 'mileym3dia-editorial-noir' ); ?></span>
				<span class="badge badge-curated"><?php esc_html_e( 'Featured Work', 'mileym3dia-editorial-noir' ); ?></span>
			</div>

			<a class="en-spotlight-frame" href="<?php echo esc_url( m3_noir_page_url( 'portfolio' ) ); ?>">
				<img
					src="<?php echo esc_url( m3_noir_hero_image_url() ); ?>"
					alt="<?php esc_attr_e( 'MILEYM3DIA Studio Spotlight', 'mileym3dia-editorial-noir' ); ?>"
					fetchpriority="high"
				/>
			</a>

			<div style="display: flex; justify-content: space-between; align-items: flex-end; gap: 1rem;">
				<div>
					<div class="type-h4"><?php echo esc_html( get_theme_mod( 'm3_noir_hero_spotlight_title', 'Commercial Film, Web Design & Original Sound' ) ); ?></div>
					<span class="meta-label"><?php echo esc_html( get_theme_mod( 'm3_noir_hero_spotlight_sub', 'Explore recent client projects and studio releases' ) ); ?></span>
				</div>
				<a class="en-arrow-link" href="<?php echo esc_url( m3_noir_page_url( 'portfolio' ) ); ?>">
					<?php esc_html_e( 'Open →', 'mileym3dia-editorial-noir' ); ?>
				</a>
			</div>
		</aside>
	</div>
</section>
