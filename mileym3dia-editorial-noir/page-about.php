<?php
/**
 * Template Name: About Studio
 *
 * MILEYM3DIA Editorial Noir — Studio Philosophy & Principles
 *
 * @package mileym3dia-editorial-noir
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();
?>

<main id="primary">
	<?php
	get_template_part(
		'template-parts/subpage-header',
		null,
		array(
			'eyebrow'   => __( 'About MILEYM3DIA', 'mileym3dia-editorial-noir' ),
			'title'     => __( 'A studio built for enduring', 'mileym3dia-editorial-noir' ),
			'serif'     => __( 'character.', 'mileym3dia-editorial-noir' ),
			'lead'      => __( 'We bridge commercial cinematography, custom WordPress engineering, original music composition, and open creator utilities under a single art-directed practice.', 'mileym3dia-editorial-noir' ),
			'cta_url'   => m3_noir_page_url( 'portfolio' ),
			'cta_label' => __( 'View Selected Work →', 'mileym3dia-editorial-noir' ),
		)
	);
	?>

	<section class="en-section">
		<div class="en-container en-grid-2">
			<div>
				<span class="sg-index"><?php esc_html_e( 'Studio Thesis', 'mileym3dia-editorial-noir' ); ?></span>
				<h2 class="type-h2" style="margin-bottom: 1rem;">
					<?php esc_html_e( 'Why Film, Web & Sound Belong Together', 'mileym3dia-editorial-noir' ); ?>
				</h2>
				<p class="type-body" style="margin-bottom: 1rem;">
					<?php esc_html_e( 'When cinematography, web engineering, and audio branding are split across disconnected vendors, the final launch loses coherence. Lighting doesn’t match the interface palette, and stock audio flattens the story.', 'mileym3dia-editorial-noir' ); ?>
				</p>
				<p class="type-body" style="margin-bottom: 1.6rem;">
					<?php esc_html_e( 'At MILEYM3DIA, the same art direction governs every frame, custom WordPress template, and audio stem—resulting in faster launches, sharper contrast, and zero technical debt.', 'mileym3dia-editorial-noir' ); ?>
				</p>
				<div style="display: flex; flex-wrap: wrap; gap: 0.8rem;">
					<a class="btn btn-primary" href="<?php echo esc_url( m3_noir_page_url( 'contact' ) ); ?>">
						<?php esc_html_e( 'Work With Us →', 'mileym3dia-editorial-noir' ); ?>
					</a>
					<a class="btn btn-secondary" href="<?php echo esc_url( m3_noir_page_url( 'directory' ) ); ?>">
						<?php esc_html_e( 'Explore Our Tool Index', 'mileym3dia-editorial-noir' ); ?>
					</a>
				</div>
			</div>

			<div class="en-spotlight-card">
				<div class="en-spotlight-frame" style="aspect-ratio: 16 / 10;">
					<img
						src="<?php echo esc_url( m3_noir_hero_image_url() ); ?>"
						alt="<?php esc_attr_e( 'MILEYM3DIA Studio Desk', 'mileym3dia-editorial-noir' ); ?>"
						loading="lazy"
					/>
				</div>
				<div style="display: flex; justify-content: space-between; align-items: center; gap: 1rem;">
					<span class="meta-label"><?php esc_html_e( 'MILEYM3DIA · Film, Web & Audio Desk', 'mileym3dia-editorial-noir' ); ?></span>
					<span class="badge badge-verified">&bull; <?php echo esc_html( get_theme_mod( 'm3_noir_booking_status', 'Studio Booking Open' ) ); ?></span>
				</div>
			</div>
		</div>
	</section>

	<section class="en-section">
		<div class="en-container">
			<div class="en-section-head">
				<div>
					<span class="sg-index"><?php esc_html_e( 'Operating Principles', 'mileym3dia-editorial-noir' ); ?></span>
					<h2 class="type-h2"><?php esc_html_e( 'Standards Behind Every Release', 'mileym3dia-editorial-noir' ); ?></h2>
				</div>
			</div>

			<div class="en-grid-4">
				<?php
				$m3_principles = array(
					array( '01', 'Restrained Palette', 'Warm smoked-obsidian surfaces and deliberate focal accents keep content legible and timeless.' ),
					array( '02', 'Resilient WordPress', 'Dynamic permalink lookups, self-hosted WOFF2 type, and native menus prevent fragile site breakage.' ),
					array( '03', 'Tactile Sound & Motion', 'Original scores, foley transitions, and calibrated color grades give every cut physical presence.' ),
					array( '04', 'Shared Creator Tools', 'When we build an internal calculator, LUT, or workflow script that saves hours, we publish it.' ),
				);
				foreach ( $m3_principles as $pr ) :
					?>
					<article class="en-tool-card">
						<div>
							<div class="en-tool-icon" style="margin-bottom: 1rem;"><?php echo esc_html( $pr[0] ); ?></div>
							<h3 class="type-h4" style="margin-bottom: 0.45rem;"><?php echo esc_html( $pr[1] ); ?></h3>
							<p class="type-body" style="font-size: 0.89rem;"><?php echo esc_html( $pr[2] ); ?></p>
						</div>
						<span class="meta-label"><?php esc_html_e( 'Studio Standard', 'mileym3dia-editorial-noir' ); ?></span>
					</article>
				<?php endforeach; ?>
			</div>
		</div>
	</section>

	<?php get_template_part( 'template-parts/cta-paper' ); ?>
</main>

<?php
get_footer();
