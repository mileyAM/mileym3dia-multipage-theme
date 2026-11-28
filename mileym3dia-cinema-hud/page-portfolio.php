<?php
/**
 * Template Name: M3 Portfolio — Showreel Archive
 *
 * @package mileym3dia-hud
 */

get_header();
get_template_part(
	'template-parts/subpage-hud-header',
	null,
	array(
		'eyebrow'     => 'PORTFOLIO',
		'headline'    => 'REAL PROJECTS.',
		'accent_word' => 'REAL RESULTS.',
		'lead'        => 'A look at recent projects across video, web design, branding, music production, and content.',
	)
);
?>

<main id="primary" class="m3-section-dark">
	<div class="m3-wrap">
		<div class="m3-filters" data-m3-filters="hudPortfolioGrid">
			<button type="button" class="m3-filter-btn is-active" data-filter="all">All</button>
			<button type="button" class="m3-filter-btn" data-filter="video">Video</button>
			<button type="button" class="m3-filter-btn" data-filter="websites">Websites</button>
			<button type="button" class="m3-filter-btn" data-filter="branding">Branding</button>
			<button type="button" class="m3-filter-btn" data-filter="music">Music</button>
		</div>

		<div class="m3-grid-3" id="hudPortfolioGrid">
			<?php
			$defaults = array(
				array( 'video', 'VIDEO', 'Artist Music Video', 'Night exterior shoot, anamorphic lenses, and custom film color grade.', 'cinema' ),
				array( 'websites', 'WEBSITES', 'Brand Flagship Website', 'Custom responsive WordPress design built for speed and conversions.', 'web' ),
				array( 'branding', 'BRANDING', 'Streetwear Brand Identity', 'Logo lockup, apparel graphics, packaging, and campaign direction.', 'branding' ),
				array( 'video', 'VIDEO', 'Commercial Product Launch', 'Studio lighting, gimbal cinematography, and sound design.', 'cinema' ),
				array( 'music', 'MUSIC', 'Album Production & Mix', 'Original beat production, vocal tracking, mixing, and mastering.', 'music' ),
				array( 'websites', 'WEBSITES', 'Creator Hub Redesign', 'Resource library, member downloads, and clean dark-mode UI.', 'web' ),
			);
			foreach ( $defaults as $d ) :
				?>
				<article class="m3-card" data-cat="<?php echo esc_attr( $d[0] ); ?>">
					<div class="m3-card-media">
						<img src="<?php echo esc_url( m3_hud_card_image( $d[4] ) ); ?>" alt="<?php echo esc_attr( $d[2] ); ?>" />
						<span class="m3-badge"><?php echo esc_html( $d[1] ); ?></span>
					</div>
					<div class="m3-card-body">
						<h2 class="m3-card-title"><?php echo esc_html( $d[2] ); ?></h2>
						<p class="m3-card-excerpt"><?php echo esc_html( $d[3] ); ?></p>
						<div class="m3-card-foot">
							<span>CASE STUDY</span>
							<a href="<?php echo esc_url( home_url( '/contact/' ) ); ?>" class="m3-card-link">VIEW →</a>
						</div>
					</div>
				</article>
			<?php endforeach; ?>
		</div>
	</div>
</main>

<?php
get_footer();
