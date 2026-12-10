<?php
/**
 * MILEYM3DIA Editorial Noir — Hero Configuration 3: Centered Editorial Masthead + 21:9 Stage
 *
 * Magazine-style centered masthead paired with a panoramic 21:9 widescreen studio frame.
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
<section class="en-hero-stage" aria-label="<?php esc_attr_e( 'Studio Introduction', 'mileym3dia-editorial-noir' ); ?>">
	<div class="en-container">
		<div class="en-hero-stage-head">
			<div style="display: flex; flex-wrap: wrap; justify-content: center; align-items: center; gap: 0.65rem; margin-bottom: 1rem;">
				<span class="badge badge-editorial"><?php echo esc_html( $m3_eyebrow ); ?></span>
				<?php if ( ! empty( $m3_booking ) ) : ?>
					<span class="badge badge-verified">&bull; <?php echo esc_html( $m3_booking ); ?></span>
				<?php endif; ?>
			</div>

			<h1 class="type-h1" style="margin-bottom: 1.1rem;">
				<?php echo esc_html( $m3_start ); ?>
				<span class="editorial-serif"><?php echo esc_html( $m3_serif ); ?></span>
				<?php echo esc_html( $m3_end ); ?>
			</h1>

			<p class="type-lead" style="max-width: 58ch; margin-bottom: 1.85rem;">
				<?php echo esc_html( $m3_summary ); ?>
			</p>

			<div style="display: flex; flex-wrap: wrap; justify-content: center; gap: 0.85rem;">
				<a class="btn btn-primary btn-lg" href="<?php echo esc_url( m3_noir_page_url( 'contact' ) ); ?>">
					<?php esc_html_e( 'Commission the Studio →', 'mileym3dia-editorial-noir' ); ?>
				</a>
				<a class="btn btn-secondary btn-lg" href="<?php echo esc_url( m3_noir_page_url( 'directory' ) ); ?>">
					<?php esc_html_e( 'Explore Curated Directory', 'mileym3dia-editorial-noir' ); ?>
				</a>
			</div>
		</div>

		<div class="en-widescreen-frame">
			<img
				src="<?php echo esc_url( m3_noir_hero_image_url() ); ?>"
				alt="<?php esc_attr_e( 'MILEYM3DIA Editorial Stage', 'mileym3dia-editorial-noir' ); ?>"
				fetchpriority="high"
			/>
			<div class="en-widescreen-caption">
				<div>
					<span class="meta-label" style="color: #E4A838; display: block;">
						<?php esc_html_e( 'Featured Studio Practice', 'mileym3dia-editorial-noir' ); ?>
					</span>
					<strong style="font-family: var(--font-display); font-size: 1.02rem;">
						<?php esc_html_e( 'Commercial Film Direction, Custom WordPress Systems & Original Sound', 'mileym3dia-editorial-noir' ); ?>
					</strong>
				</div>
				<a class="btn btn-primary btn-sm" href="<?php echo esc_url( m3_noir_page_url( 'portfolio' ) ); ?>">
					<?php esc_html_e( 'View Case Studies →', 'mileym3dia-editorial-noir' ); ?>
				</a>
			</div>
		</div>
	</div>
</section>
