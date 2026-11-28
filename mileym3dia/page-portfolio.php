<?php
/**
 * Template Name: M3 Portfolio — Purple
 *
 * Uses Original Purple Banner 2 (#9D2BFF) + Interactive Project Category Filters
 *
 * @package mileym3dia
 */

get_header();
get_template_part( 'template-parts/m3-banner' );
get_template_part( 'template-parts/sprocket-divider', null, array( 'label' => '[ PORTFOLIO ARCHIVE ] • VISUALS THAT SPEAK • BRANDING THAT STICKS' ) );
?>

<main id="primary" class="m3-section">
	<div class="m3-container">
		<div class="section-head">
			<div>
				<span class="eyebrow">SELECTED WORK</span>
				<h1 class="type-h2">REAL PROJECTS. REAL RESULTS.</h1>
			</div>
			<a href="<?php echo esc_url( home_url( '/contact/' ) ); ?>" class="btn-m3 btn-accent btn-sm">BOOK A PROJECT ›</a>
		</div>

		<div class="filter-bar" data-m3-filter-group="portfolioGrid">
			<button type="button" class="filter-btn is-active" data-filter="all">All</button>
			<button type="button" class="filter-btn" data-filter="video">Video</button>
			<button type="button" class="filter-btn" data-filter="websites">Websites</button>
			<button type="button" class="filter-btn" data-filter="branding">Branding</button>
			<button type="button" class="filter-btn" data-filter="music">Music</button>
		</div>

		<div class="grid-3" id="portfolioGrid">
			<?php
			$projects = new WP_Query(
				array(
					'post_type'      => 'm3_portfolio',
					'posts_per_page' => 12,
				)
			);

			if ( $projects->have_posts() ) :
				while ( $projects->have_posts() ) :
					$projects->the_post();
					$terms      = get_the_terms( get_the_ID(), 'project_type' );
					$slug_list  = $terms && ! is_wp_error( $terms ) ? implode( ' ', wp_list_pluck( $terms, 'slug' ) ) : 'all';
					$first_name = $terms && ! is_wp_error( $terms ) ? $terms[0]->name : 'Project';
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
							<span>CASE STUDY</span>
							<a href="<?php the_permalink(); ?>" style="color: var(--page-accent);">VIEW →</a>
						</div>
					</article>
					<?php
				endwhile;
				wp_reset_postdata();
			else :
				$starter_work = array(
					array( 'video', 'MUSIC VIDEO', 'Nightfall Street Cinema Visual', 'Anamorphic lens package, night exterior lighting & custom neon color grade.' ),
					array( 'websites', 'WEB DESIGN', 'Independent Artist Flagship Site', 'Custom dark WordPress architecture with tour dates, merch & audio player.' ),
					array( 'branding', 'BRAND IDENTITY', 'Crown Streetwear Capsule Identity', 'Logo lockup, hoodie graphics, packaging & launch lookbook.' ),
					array( 'video', 'COMMERCIAL', 'Performance Automotive Promo', 'High-speed gimbal tracking, sound design & 4K theatrical finish.' ),
					array( 'music', 'MUSIC PRODUCTION', 'Visualizer & Album Sonic Direction', 'Full beat production, vocal mix chain, mastering & motion visualizer.' ),
					array( 'websites', 'CREATIVE BUSINESS', 'Studio Resource Directory Redesign', 'Fast taxonomy filtering, digital downloads & creator membership hub.' ),
				);
				foreach ( $starter_work as $item ) :
					?>
					<article class="m3-card" data-m3-cat="<?php echo esc_attr( $item[0] ); ?>">
						<div>
							<span class="m3-pill"><?php echo esc_html( $item[1] ); ?></span>
							<h2 class="type-h4" style="margin-top: 0.85rem;"><?php echo esc_html( $item[2] ); ?></h2>
							<p style="font-size: 0.88rem; color: var(--text-secondary); margin-top: 0.4rem;"><?php echo esc_html( $item[3] ); ?></p>
						</div>
						<div class="m3-card-footer mono-tag">
							<span>MILEYM3DIA</span>
							<span style="color: var(--page-accent);">→</span>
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
