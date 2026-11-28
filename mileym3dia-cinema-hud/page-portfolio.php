<?php
/**
 * Template Name: M3 Portfolio — Showreel Archive
 *
 * Zone 01: M3 Studio (#FF2825)
 *
 * @package mileym3dia-hud
 */

get_header();
get_template_part(
	'template-parts/subpage-hud-header',
	null,
	array(
		'headline'    => 'REAL PROJECTS.',
		'accent_word' => 'REAL RESULTS.',
		'lead'        => 'Selected film productions, custom websites, brand identities, and sonic releases.',
	)
);
?>

<main id="primary" class="m3-zone-section">
	<div class="m3-wrap">
		<div class="m3-filters" data-m3-filters="hudPortfolioGrid">
			<button type="button" class="m3-filter-btn is-active" data-filter="all">All</button>
			<button type="button" class="m3-filter-btn" data-filter="video">Video</button>
			<button type="button" class="m3-filter-btn" data-filter="web">Web</button>
			<button type="button" class="m3-filter-btn" data-filter="branding">Branding</button>
			<button type="button" class="m3-filter-btn" data-filter="music">Sound</button>
		</div>

		<div class="m3-grid-3" id="hudPortfolioGrid">
			<?php
			$reels = new WP_Query(
				array(
					'post_type'      => 'm3_portfolio',
					'posts_per_page' => 12,
				)
			);

			if ( $reels->have_posts() ) :
				while ( $reels->have_posts() ) :
					$reels->the_post();
					$terms = get_the_terms( get_the_ID(), 'project_type' );
					$slugs = $terms && ! is_wp_error( $terms ) ? implode( ' ', wp_list_pluck( $terms, 'slug' ) ) : 'all';
					$badge = $terms && ! is_wp_error( $terms ) ? $terms[0]->name : 'REEL';
					?>
					<article class="m3-card" data-cat="<?php echo esc_attr( $slugs ); ?>">
						<div>
							<span class="m3-tag"><?php echo esc_html( $badge ); ?></span>
							<h2 class="m3-h4" style="margin-top: 0.75rem;"><?php the_title(); ?></h2>
							<p style="font-size: 0.88rem; color: var(--m3-sec); margin-top: 0.35rem;"><?php echo esc_html( wp_trim_words( get_the_excerpt(), 18 ) ); ?></p>
						</div>
						<div class="m3-card-foot m3-mono">
							<span>16MM / 4K</span>
							<a href="<?php the_permalink(); ?>" style="color: var(--m3-red);">WATCH →</a>
						</div>
					</article>
					<?php
				endwhile;
				wp_reset_postdata();
			else :
				$defaults = array(
					array( 'video', 'MUSIC VIDEO', 'Nightfall Anamorphic Visual', 'Night exterior cinema package & 500T color grade.' ),
					array( 'web', 'WEB DESIGN', 'Independent Artist Flagship', 'Custom WordPress build with tour dates, audio & merch.' ),
					array( 'branding', 'IDENTITY', 'Street Crown Capsule System', 'Logo mark, apparel graphics & campaign lookbook.' ),
					array( 'video', 'COMMERCIAL', 'Performance Spec Commercial', 'Gimbal tracking, sound design & theatrical finish.' ),
					array( 'music', 'SOUND SCORE', 'Album Mix & Motion Visualizer', 'Analog vocal chain, mastering & 35mm loop reel.' ),
					array( 'web', 'PLATFORM', 'Creator Resource Hub Build', 'Fast taxonomy filtering & instant digital downloads.' ),
				);
				foreach ( $defaults as $d ) :
					?>
					<article class="m3-card" data-cat="<?php echo esc_attr( $d[0] ); ?>">
						<div>
							<span class="m3-tag"><?php echo esc_html( $d[1] ); ?></span>
							<h2 class="m3-h4" style="margin-top: 0.75rem;"><?php echo esc_html( $d[2] ); ?></h2>
							<p style="font-size: 0.88rem; color: var(--m3-sec); margin-top: 0.35rem;"><?php echo esc_html( $d[3] ); ?></p>
						</div>
						<div class="m3-card-foot m3-mono">
							<span>M3 STUDIO</span>
							<span style="color: var(--m3-red);">→</span>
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
