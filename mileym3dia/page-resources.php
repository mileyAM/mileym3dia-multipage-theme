<?php
/**
 * Template Name: M3 Resources — Acid Volt
 *
 * Uses Original Volt Banner 3 (#CCEA08) + Filterable Downloads & M3FIRST10 Promo
 *
 * @package mileym3dia
 */

get_header();
get_template_part( 'template-parts/m3-banner' );
get_template_part( 'template-parts/sprocket-divider', null, array( 'label' => '[ CREATOR RESOURCES ] • PROMO CODE: M3FIRST10 • 10% OFF FIRST PROJECT' ) );
?>

<main id="primary" class="m3-section" style="border-bottom: none;">
	<div class="m3-container">
		<div class="section-head">
			<div>
				<span class="eyebrow">DIGITAL TOOLKIT</span>
				<h1 class="type-h2">FREE DOWNLOADS, TEMPLATES &amp; PRESETS.</h1>
			</div>
			<a href="<?php echo esc_url( home_url( '/creator-hub/' ) ); ?>" class="btn-m3 btn-accent btn-sm">JOIN CREATOR HUB ›</a>
		</div>

		<div class="filter-bar" data-m3-filter-group="resourcesGrid">
			<button type="button" class="filter-btn is-active" data-filter="all">All</button>
			<button type="button" class="filter-btn" data-filter="luts">LUTs &amp; Presets</button>
			<button type="button" class="filter-btn" data-filter="templates">Templates</button>
			<button type="button" class="filter-btn" data-filter="audio">Audio</button>
			<button type="button" class="filter-btn" data-filter="guides">Checklists</button>
		</div>

		<div class="grid-3" id="resourcesGrid">
			<?php
			$resources = new WP_Query(
				array(
					'post_type'      => 'm3_resource',
					'posts_per_page' => 12,
				)
			);

			if ( $resources->have_posts() ) :
				while ( $resources->have_posts() ) :
					$resources->the_post();
					$terms      = get_the_terms( get_the_ID(), 'resource_type' );
					$slug_list  = $terms && ! is_wp_error( $terms ) ? implode( ' ', wp_list_pluck( $terms, 'slug' ) ) : 'all';
					$first_name = $terms && ! is_wp_error( $terms ) ? $terms[0]->name : 'Free Download';
					?>
					<article class="m3-card" data-m3-cat="<?php echo esc_attr( $slug_list ); ?>">
						<div>
							<span class="m3-pill"><?php echo esc_html( $first_name ); ?></span>
							<h2 class="type-h4" style="margin-top: 0.85rem;"><?php the_title(); ?></h2>
							<p style="font-size: 0.88rem; color: var(--text-secondary); margin-top: 0.4rem;">
								<?php echo esc_html( wp_trim_words( get_the_excerpt(), 20 ) ); ?>
							</p>
						</div>
						<div class="m3-card-footer mono-tag">
							<span>INSTANT ACCESS</span>
							<a href="<?php the_permalink(); ?>" style="color: var(--page-accent);">DOWNLOAD ↓</a>
						</div>
					</article>
					<?php
				endwhile;
				wp_reset_postdata();
			else :
				$starter_res = array(
					array( 'luts', 'FREE DOWNLOAD', 'Video LUT Pack (500T Edition)', '12 signature cinema color grading LUTs for Premiere, Resolve & FCP.' ),
					array( 'templates', 'FREE DOWNLOAD', 'Social Media & Reel Templates', 'Vertical safe-zone motion titles, YouTube thumbnails & cover art.' ),
					array( 'templates', 'STARTER KIT', 'Brand & Logo Presentation Deck', 'Clean dark-mode brand guidelines template for client handoffs.' ),
					array( 'audio', 'AUDIO PRESETS', 'Studio Vocal & Drum Bus Chains', 'Punchy vocal presets and analog saturation racks for Ableton & Logic.' ),
					array( 'guides', 'CHECKLIST', ' Commercial Shoot Production Checklist', 'Pre-shoot gear list, lighting plan, and budget sheet.' ),
					array( 'guides', 'PLANNER', '30-Day Creator Content Calendar', 'Plan reels, releases, and launches across every platform.' ),
				);
				foreach ( $starter_res as $r ) :
					?>
					<article class="m3-card" data-m3-cat="<?php echo esc_attr( $r[0] ); ?>">
						<div>
							<span class="m3-pill"><?php echo esc_html( $r[1] ); ?></span>
							<h2 class="type-h4" style="margin-top: 0.85rem;"><?php echo esc_html( $r[2] ); ?></h2>
							<p style="font-size: 0.88rem; color: var(--text-secondary); margin-top: 0.4rem;"><?php echo esc_html( $r[3] ); ?></p>
						</div>
						<div class="m3-card-footer mono-tag">
							<span>FREE DOWNLOAD</span>
							<span style="color: var(--page-accent);">↓</span>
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
