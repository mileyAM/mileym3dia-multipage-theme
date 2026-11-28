<?php
/**
 * Template Name: M3 Resources — Vault Downloads
 *
 * Zone 02: Creator Hub (#0088FF Electric Blue ONLY)
 *
 * @package mileym3dia-hud
 */

get_header();
get_template_part(
	'template-parts/subpage-hud-header',
	null,
	array(
		'headline'    => 'TACTICAL FILM &',
		'accent_word' => 'DIGITAL ASSETS.',
		'lead'        => 'Free LUTs, 35mm sprocket overlays, templates, and studio audio racks ready to drop into your timeline.',
	)
);
?>

<main id="primary" class="m3-zone-section m3-zone-hub">
	<div class="m3-wrap">
		<div class="m3-filters" data-m3-filters="hudResGrid">
			<button type="button" class="m3-filter-btn is-active" data-filter="all">All</button>
			<button type="button" class="m3-filter-btn" data-filter="luts">LUTs</button>
			<button type="button" class="m3-filter-btn" data-filter="hud">HUD Overlays</button>
			<button type="button" class="m3-filter-btn" data-filter="audio">Audio</button>
		</div>

		<div class="m3-grid-3" id="hudResGrid">
			<?php
			$res = new WP_Query(
				array(
					'post_type'      => 'm3_resource',
					'posts_per_page' => 12,
				)
			);

			if ( $res->have_posts() ) :
				while ( $res->have_posts() ) :
					$res->the_post();
					$terms = get_the_terms( get_the_ID(), 'resource_type' );
					$slugs = $terms && ! is_wp_error( $terms ) ? implode( ' ', wp_list_pluck( $terms, 'slug' ) ) : 'all';
					$badge = $terms && ! is_wp_error( $terms ) ? $terms[0]->name : 'FREE ASSET';
					?>
					<article class="m3-card card-blue" data-cat="<?php echo esc_attr( $slugs ); ?>">
						<div>
							<span class="m3-tag m3-tag-blue"><?php echo esc_html( $badge ); ?></span>
							<h2 class="m3-h4" style="margin-top: 0.75rem;"><?php the_title(); ?></h2>
							<p style="font-size: 0.88rem; color: var(--m3-sec); margin-top: 0.35rem;"><?php echo esc_html( wp_trim_words( get_the_excerpt(), 18 ) ); ?></p>
						</div>
						<div class="m3-card-foot m3-mono">
							<span>INSTANT DL</span>
							<a href="<?php the_permalink(); ?>" style="color: var(--m3-blue);">↓</a>
						</div>
					</article>
					<?php
				endwhile;
				wp_reset_postdata();
			else :
				$items = array(
					array( 'luts', 'FREE LUTS', '500T Cinema Color LUTs', '12 film-emulation grading LUTs for Premiere & Resolve.', '.CUBE' ),
					array( 'hud', 'MOTION HUD', '35mm Sprocket & Slate Overlays', '4K grain scans, REC viewfinders & barcode mattes.', 'PRORES' ),
					array( 'audio', 'AUDIO KIT', 'Vocal Chain & Riser SFX', 'Cinema hits, vocal chains & transition textures.', '24-BIT WAV' ),
				);
				foreach ( $items as $it ) :
					?>
					<article class="m3-card card-blue" data-cat="<?php echo esc_attr( $it[0] ); ?>">
						<div>
							<span class="m3-tag m3-tag-blue"><?php echo esc_html( $it[1] ); ?></span>
							<h2 class="m3-h4" style="margin-top: 0.75rem;"><?php echo esc_html( $it[2] ); ?></h2>
							<p style="font-size: 0.88rem; color: var(--m3-sec); margin-top: 0.35rem;"><?php echo esc_html( $it[3] ); ?></p>
						</div>
						<div class="m3-card-foot m3-mono">
							<span><?php echo esc_html( $it[4] ); ?></span>
							<span style="color: var(--m3-blue);">↓</span>
						</div>
					</article>
					<?php
				endforeach;
			endif;
			?>
		</div>
	</div>
</main>

<?php
get_footer();
