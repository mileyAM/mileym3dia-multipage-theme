<?php
/**
 * Template Name: M3 Portfolio — Showreel Archive
 *
 * Distinct Architecture: Always-Visible Search & Category Filter Toolbar +
 * Featured Widescreen Showcase Span + 2-Column Full-Bleed Cinema Overlay Plates.
 *
 * @package mileym3dia-hud
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();

$m3_card_layout = get_theme_mod( 'm3_portfolio_card_layout', 'cinema-bento' );
$m3_terms       = get_terms(
	array(
		'taxonomy'   => 'project_type',
		'hide_empty' => true,
	)
);

// Always guarantee filter buttons even on fresh/migrated databases before first term check.
$m3_filter_items = array();
if ( ! is_wp_error( $m3_terms ) && ! empty( $m3_terms ) ) {
	foreach ( $m3_terms as $term_obj ) {
		$m3_filter_items[ $term_obj->slug ] = $term_obj->name;
	}
}
if ( empty( $m3_filter_items ) ) {
	$m3_filter_items = array(
		'video'    => __( 'Video', 'mileym3dia-hud' ),
		'websites' => __( 'Websites', 'mileym3dia-hud' ),
		'branding' => __( 'Branding', 'mileym3dia-hud' ),
		'music'    => __( 'Music', 'mileym3dia-hud' ),
	);
}

get_template_part(
	'template-parts/subpage-hud-header',
	null,
	array(
		'eyebrow'     => 'PORTFOLIO',
		'headline'    => 'REAL PROJECTS.',
		'accent_word' => 'REAL RESULTS.',
		'lead'        => 'A look at recent projects across commercial video, custom WordPress web design, branding, music production, and creator visuals.',
	)
);
?>

<main id="primary" class="m3-section-dark">
	<div class="m3-wrap">
		<!-- Always-Visible Search & Category Filter Toolbar -->
		<div class="m3-filter-toolbar" data-m3-filter-toolbar="hudPortfolioScope">
			<div class="m3-filters" role="toolbar" aria-label="<?php esc_attr_e( 'Filter portfolio projects', 'mileym3dia-hud' ); ?>">
				<button type="button" class="m3-filter-btn is-active" data-filter="all" aria-pressed="true"><?php esc_html_e( 'All Work', 'mileym3dia-hud' ); ?></button>
				<?php foreach ( $m3_filter_items as $f_slug => $f_name ) : ?>
					<button type="button" class="m3-filter-btn" data-filter="<?php echo esc_attr( $f_slug ); ?>" aria-pressed="false">
						<?php echo esc_html( $f_name ); ?>
					</button>
				<?php endforeach; ?>
			</div>

			<div class="m3-filter-search-wrap">
				<label class="screen-reader-text" for="m3-portfolio-search"><?php esc_html_e( 'Search projects', 'mileym3dia-hud' ); ?></label>
				<input
					type="search"
					id="m3-portfolio-search"
					class="m3-filter-search"
					placeholder="<?php esc_attr_e( 'Search projects...', 'mileym3dia-hud' ); ?>"
					autocomplete="off"
				/>
			</div>
		</div>

		<?php
		$m3_work_q = new WP_Query(
			array(
				'post_type'      => 'm3_portfolio',
				'post_status'    => 'publish',
				'posts_per_page' => 24,
				'orderby'        => 'ID',
				'order'          => 'ASC',
			)
		);
		?>

		<div id="hudPortfolioScope">
			<?php if ( 'classic-grid' === $m3_card_layout ) : ?>
				<div class="m3-grid-3" id="hudPortfolioGrid">
					<?php
					if ( $m3_work_q->have_posts() ) :
						$p_idx = 0;
						while ( $m3_work_q->have_posts() ) :
							$m3_work_q->the_post();
							$pid     = get_the_ID();
							$p_terms = get_the_terms( $pid, 'project_type' );
							$p_slugs = array();
							$p_cat   = 'PROJECT';
							if ( is_array( $p_terms ) && ! empty( $p_terms ) ) {
								$p_cat = $p_terms[0]->name;
								foreach ( $p_terms as $pt ) {
									$p_slugs[] = $pt->slug;
								}
							} else {
								$hay = strtolower( get_the_title() . ' ' . get_post_meta( $pid, '_m3_project_spec', true ) );
								if ( preg_match( '/(web|wordpress|website|storefront)/', $hay ) ) {
									$p_slugs[] = 'websites';
									$p_cat     = 'Websites';
								} elseif ( preg_match( '/(video|film|anamorphic|gimbal|commercial|reel)/', $hay ) ) {
									$p_slugs[] = 'video';
									$p_cat     = 'Video';
								} elseif ( preg_match( '/(music|audio|score|mix|ep|beat|vocal)/', $hay ) ) {
									$p_slugs[] = 'music';
									$p_cat     = 'Music';
								} elseif ( preg_match( '/(brand|identity|packaging|streetwear)/', $hay ) ) {
									$p_slugs[] = 'branding';
									$p_cat     = 'Branding';
								} else {
									$p_slugs[] = 'video';
									$p_cat     = 'Video';
								}
							}
							$p_spec = get_post_meta( $pid, '_m3_project_spec', true );
							?>
							<article class="m3-card" data-cat="<?php echo esc_attr( implode( ' ', $p_slugs ) ); ?>">
								<a href="<?php the_permalink(); ?>" class="m3-card-media">
									<img src="<?php echo esc_url( m3_hud_card_image( $pid, $p_idx ) ); ?>" alt="<?php the_title_attribute(); ?>" loading="lazy" />
									<span class="m3-badge"><?php echo esc_html( $p_cat ); ?></span>
								</a>
								<div class="m3-card-body">
									<h2 class="m3-card-title"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>
									<p class="m3-card-excerpt"><?php echo wp_kses_post( m3_hud_brand_text( wp_strip_all_tags( get_the_excerpt() ) ) ); ?></p>
									<div class="m3-card-foot">
										<span><?php echo esc_html( $p_spec ? $p_spec : 'CASE STUDY' ); ?></span>
										<a href="<?php the_permalink(); ?>" class="m3-card-link"><?php esc_html_e( 'CASE STUDY →', 'mileym3dia-hud' ); ?></a>
									</div>
								</div>
							</article>
							<?php
							$p_idx++;
						endwhile;
						wp_reset_postdata();
					endif;
					?>
				</div>
			<?php else : ?>
				<!-- DEFAULT DISTINCT ARCHITECTURE: Widescreen Featured Span + 2-Column Cinema Overlay Plates -->
				<div class="m3-portfolio-bento" id="hudPortfolioGrid">
					<?php
					if ( $m3_work_q->have_posts() ) :
						$p_idx = 0;
						while ( $m3_work_q->have_posts() ) :
							$m3_work_q->the_post();
							$pid     = get_the_ID();
							$p_terms = get_the_terms( $pid, 'project_type' );
							$p_slugs = array();
							$p_cat   = 'PROJECT';
							if ( is_array( $p_terms ) && ! empty( $p_terms ) ) {
								$p_cat = $p_terms[0]->name;
								foreach ( $p_terms as $pt ) {
									$p_slugs[] = $pt->slug;
								}
							} else {
								$hay = strtolower( get_the_title() . ' ' . get_post_meta( $pid, '_m3_project_spec', true ) );
								if ( preg_match( '/(web|wordpress|website|storefront)/', $hay ) ) {
									$p_slugs[] = 'websites';
									$p_cat     = 'Websites';
								} elseif ( preg_match( '/(video|film|anamorphic|gimbal|commercial|reel)/', $hay ) ) {
									$p_slugs[] = 'video';
									$p_cat     = 'Video';
								} elseif ( preg_match( '/(music|audio|score|mix|ep|beat|vocal)/', $hay ) ) {
									$p_slugs[] = 'music';
									$p_cat     = 'Music';
								} elseif ( preg_match( '/(brand|identity|packaging|streetwear)/', $hay ) ) {
									$p_slugs[] = 'branding';
									$p_cat     = 'Branding';
								} else {
									$p_slugs[] = 'video';
									$p_cat     = 'Video';
								}
							}
							$p_spec = get_post_meta( $pid, '_m3_project_spec', true );

							if ( 0 === $p_idx ) :
								?>
								<article class="m3-portfolio-featured" data-cat="<?php echo esc_attr( implode( ' ', $p_slugs ) ); ?>">
									<a href="<?php the_permalink(); ?>" class="m3-portfolio-featured-media">
										<img src="<?php echo esc_url( m3_hud_card_image( $pid, $p_idx ) ); ?>" alt="<?php the_title_attribute(); ?>" />
									</a>
									<div class="m3-portfolio-featured-body">
										<div style="display: flex; flex-wrap: wrap; align-items: center; gap: 0.6rem;">
											<span class="m3-badge"><span class="m3-badge-dot"></span> <?php esc_html_e( 'FEATURED PROJECT', 'mileym3dia-hud' ); ?></span>
											<span class="m3-meta-mono"><?php echo esc_html( $p_cat ); ?></span>
										</div>
										<h2 class="m3-h2" style="font-size: clamp(1.9rem, 3vw, 2.55rem);">
											<a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
										</h2>
										<p style="color: var(--m3-text-sec); font-size: 0.96rem;">
											<?php echo wp_kses_post( m3_hud_brand_text( wp_strip_all_tags( get_the_excerpt() ) ) ); ?>
										</p>
										<?php if ( ! empty( $p_spec ) ) : ?>
											<div class="m3-meta-mono" style="color: var(--m3-white);"><?php echo esc_html( $p_spec ); ?></div>
										<?php endif; ?>
										<div style="padding-top: 0.35rem;">
											<a href="<?php the_permalink(); ?>" class="m3-btn m3-btn-primary m3-btn-sm">
												<?php esc_html_e( 'VIEW CASE STUDY ›', 'mileym3dia-hud' ); ?>
											</a>
										</div>
									</div>
								</article>
							<?php else : ?>
								<a href="<?php the_permalink(); ?>" class="m3-cinema-plate" data-cat="<?php echo esc_attr( implode( ' ', $p_slugs ) ); ?>">
									<img src="<?php echo esc_url( m3_hud_card_image( $pid, $p_idx ) ); ?>" alt="<?php the_title_attribute(); ?>" loading="lazy" />
									<div class="m3-cinema-plate-top">
										<span class="m3-badge"><?php echo esc_html( $p_cat ); ?></span>
										<span class="m3-meta-mono" style="color: rgba(255,255,255,0.78);"><?php echo esc_html( sprintf( '%02d', $p_idx + 1 ) ); ?></span>
									</div>
									<div class="m3-cinema-plate-bottom">
										<div>
											<?php if ( ! empty( $p_spec ) ) : ?>
												<div class="m3-meta-mono" style="color: var(--m3-red); margin-bottom: 0.3rem; font-weight: 700;">
													<?php echo esc_html( $p_spec ); ?>
												</div>
											<?php endif; ?>
											<h2 class="m3-h3" style="font-size: clamp(1.35rem, 2vw, 1.65rem);"><?php the_title(); ?></h2>
										</div>
										<span class="m3-arrow-circle" aria-hidden="true">→</span>
									</div>
								</a>
								<?php
							endif;
							$p_idx++;
						endwhile;
						wp_reset_postdata();
					endif;
					?>
				</div>
			<?php endif; ?>

			<div class="m3-filter-empty" role="status">
				<?php esc_html_e( 'No matching projects found — try clearing your search or selecting All Work.', 'mileym3dia-hud' ); ?>
			</div>
		</div>
	</div>
</main>

<?php
get_footer();
