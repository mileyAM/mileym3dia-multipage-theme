<?php
/**
 * Template Name: M3 Resources — Downloads
 *
 * @package mileym3dia-hud
 */

get_header();
get_template_part(
	'template-parts/subpage-hud-header',
	null,
	array(
		'eyebrow'     => 'RESOURCES',
		'headline'    => 'TOOLS, TEMPLATES &',
		'accent_word' => 'FREE DOWNLOADS.',
		'lead'        => 'Presets, LUTs, templates, and practical guides built to speed up your creative workflow.',
	)
);
?>

<main id="primary" class="m3-section-dark">
	<div class="m3-wrap">
		<div class="m3-filters" data-m3-filters="hudResGrid">
			<button type="button" class="m3-filter-btn is-active" data-filter="all">All</button>
			<button type="button" class="m3-filter-btn" data-filter="presets">Presets &amp; LUTs</button>
			<button type="button" class="m3-filter-btn" data-filter="templates">Templates</button>
			<button type="button" class="m3-filter-btn" data-filter="guides">Checklists</button>
		</div>

		<div class="m3-grid-3" id="hudResGrid">
			<?php
			$items = array(
				array( 'presets', 'FREE DOWNLOAD', 'Video LUT Pack', '12 signature cinema color grading LUTs for Premiere, Resolve, and FCP.', 'cinema' ),
				array( 'templates', 'FREE DOWNLOAD', 'Social Media Templates', 'Vertical reel title frames, YouTube thumbnails, and cover layouts.', 'branding' ),
				array( 'templates', 'STARTER KIT', 'Brand Identity Starter Kit', 'Clean presentation deck and logo layout grids for client projects.', 'web' ),
				array( 'presets', 'AUDIO PRESETS', 'Vocal & Mix Chain Presets', 'Studio vocal chains, drum bus racks, and transition SFX.', 'music' ),
				array( 'guides', 'CHECKLIST', 'Production Shoot Checklist', 'Complete pre-shoot gear, lighting, and call-sheet checklist.', 'cinema' ),
				array( 'guides', 'TEMPLATE', 'Content Planning Calendar', '30-day multi-platform release and content planning sheet.', 'web' ),
			);
			foreach ( $items as $it ) :
				?>
				<article class="m3-card" data-cat="<?php echo esc_attr( $it[0] ); ?>">
					<div class="m3-card-media">
						<img src="<?php echo esc_url( m3_hud_card_image( $it[4] ) ); ?>" alt="<?php echo esc_attr( $it[2] ); ?>" />
						<span class="m3-badge"><span class="m3-badge-dot"></span> <?php echo esc_html( $it[1] ); ?></span>
					</div>
					<div class="m3-card-body">
						<h2 class="m3-card-title"><?php echo esc_html( $it[2] ); ?></h2>
						<p class="m3-card-excerpt"><?php echo esc_html( $it[3] ); ?></p>
						<div class="m3-card-foot">
							<span>FREE RESOURCE</span>
							<a href="<?php echo esc_url( home_url( '/creator-hub/' ) ); ?>" class="m3-card-link">DOWNLOAD →</a>
						</div>
					</div>
				</article>
			<?php endforeach; ?>
		</div>
	</div>
</main>

<?php
get_footer();
