<?php
/**
 * MILEYM3DIA Royal Studio — Hero Configuration 3: Centered Masthead + 21:9 Stage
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
<section class="rs-hero-stage" aria-label="<?php esc_attr_e( 'Studio Introduction', 'mileym3dia-royal-restrained' ); ?>">
	<div class="rs-container">
		<div class="rs-hero-stage-head">
			<span class="eyebrow" style="justify-content: center;"><?php echo esc_html( $m3_eyebrow ); ?></span>

			<h1 class="type-h1" style="margin-bottom: 1.05rem;">
				<?php echo esc_html( $m3_line1 ); ?>
				<span style="color: var(--accent-primary);"><?php echo esc_html( $m3_accent ); ?></span>
			</h1>

			<p style="color: var(--text-secondary); max-width: 56ch; margin-bottom: 1.75rem;">
				<?php echo esc_html( $m3_summary ); ?>
			</p>

			<div style="display: flex; flex-wrap: wrap; justify-content: center; gap: 0.85rem;">
				<a class="btn btn-primary btn-lg" href="<?php echo esc_url( m3_royal_page_url( 'services' ) ); ?>">
					<?php esc_html_e( 'Our Services ›', 'mileym3dia-royal-restrained' ); ?>
				</a>
				<a class="btn btn-secondary btn-lg" href="<?php echo esc_url( m3_royal_page_url( 'portfolio' ) ); ?>">
					<?php esc_html_e( 'View Work ›', 'mileym3dia-royal-restrained' ); ?>
				</a>
			</div>
		</div>

		<div class="rs-widescreen-frame">
			<img
				src="<?php echo esc_url( m3_royal_hero_image_url() ); ?>"
				alt="<?php echo esc_attr( get_bloginfo( 'name' ) ); ?>"
				fetchpriority="high"
			/>
			<div class="rs-widescreen-caption">
				<div>
					<span class="tag-neutral" style="margin-bottom: 0.35rem;"><span class="spark-dot"></span> <?php esc_html_e( 'MILEYM3DIA STUDIO', 'mileym3dia-royal-restrained' ); ?></span>
					<div style="font-family: var(--font-display); font-size: 1.25rem; font-weight: 700; text-transform: uppercase;">
						<?php echo esc_html( get_theme_mod( 'm3_royal_hero_caption_title', 'Full-Service Creative Studio & Creator Hub' ) ); ?>
					</div>
				</div>
				<a class="btn btn-primary btn-sm" href="<?php echo esc_url( m3_royal_page_url( 'contact' ) ); ?>">
					<?php echo esc_html( get_theme_mod( 'm3_royal_header_cta', 'Get a Quote ›' ) ); ?>
				</a>
			</div>
		</div>
	</div>
</section>
