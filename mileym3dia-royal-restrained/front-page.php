<?php
/**
 * MILEYM3DIA Royal Studio — Front Page Template
 *
 * Implements the 60-30-10 Restrained System from design-system-v2-restrained.html:
 * - Multi-Hero Configuration (Full-Bleed Cinema, Split Royal, Centered Stage)
 * - Alternating Contrast Band: Services Offered (4 uniform Dark-Royal cards)
 * - Dark Royal Canvas: 3-Column Creator Resources Grid with Volt spark dots & filters
 * - Deep Royal-Obsidian Band: 3-Column Blog / Article Grid
 * - Closing Royal CTA Band
 *
 * @package mileym3dia-royal-restrained
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();

$m3_hero_variant = m3_royal_active_hero_variant();
$m3_services_url = m3_royal_page_url( 'services' );
$m3_res_url      = m3_royal_page_url( 'resources' );
$m3_blog_url     = m3_royal_page_url( 'blog' );
?>

<main id="primary">
	<?php
	// 1. Multi-Hero Configuration (Switchable in Appearance -> Customize).
	get_template_part( 'template-parts/hero-' . $m3_hero_variant );
	?>

	<!-- 2. High-Contrast Services Band (Alternates Light on Dark Themes, Dark on Light Themes) -->
	<section class="rs-contrast-band" id="services-overview" aria-labelledby="rs-services-heading">
		<div class="rs-container rs-services-layout">
			<div style="display: flex; flex-direction: column; justify-content: space-between; gap: 1.35rem;">
				<div>
					<span class="eyebrow" style="color: var(--text-on-contrast-muted);">
						<?php echo esc_html( get_theme_mod( 'm3_royal_svc_eyebrow', 'WHAT WE DO' ) ); ?>
					</span>
					<h2 id="rs-services-heading" class="type-h2" style="margin-bottom: 0.8rem;">
						<?php echo esc_html( get_theme_mod( 'm3_royal_svc_title', 'CREATE. CAPTURE. ELEVATE.' ) ); ?>
					</h2>
					<p style="color: var(--text-on-contrast-muted); font-size: 0.94rem;">
						<?php echo esc_html( get_theme_mod( 'm3_royal_svc_desc', 'A full-service creative studio built to help you bring ideas to life — from visuals and websites to sound, branding and beyond.' ) ); ?>
					</p>
				</div>

				<div>
					<a class="btn btn-contrast-outline" href="<?php echo esc_url( $m3_services_url ); ?>">
						<?php esc_html_e( 'Explore All Services →', 'mileym3dia-royal-restrained' ); ?>
					</a>
				</div>
			</div>

			<div class="rs-service-grid">
				<?php
				$m3_svc_defaults = array(
					1 => 'VIDEO PRODUCTION',
					2 => 'WEB DESIGN',
					3 => 'MUSIC PRODUCTION',
					4 => 'BRANDING & CONTENT',
				);
				foreach ( $m3_svc_defaults as $num => $def_title ) :
					$title = get_theme_mod( "m3_royal_svc_{$num}_title", $def_title );
					?>
					<a class="rs-service-card" href="<?php echo esc_url( $m3_services_url . '#service-' . $num ); ?>">
						<span class="meta-mono"><?php echo esc_html( sprintf( '%02d', $num ) ); ?></span>
						<div style="display: flex; justify-content: space-between; align-items: flex-end; gap: 0.65rem;">
							<h3 class="type-h3" style="font-size: 1.2rem;"><?php echo esc_html( $title ); ?></h3>
							<span style="color: var(--accent-spark); font-weight: 700;" aria-hidden="true">→</span>
						</div>
					</a>
				<?php endforeach; ?>
			</div>
		</div>
	</section>

	<!-- 3. 3-Column Creator Resources Grid -->
	<section class="rs-dark-band" id="creator-resources" aria-labelledby="rs-resources-heading">
		<div class="rs-container">
			<?php
			$m3_res_terms = get_terms(
				array(
					'taxonomy'   => 'resource_category',
					'hide_empty' => true,
				)
			);
			?>
			<div class="rs-sec-head">
				<div>
					<span class="eyebrow"><?php echo esc_html( get_theme_mod( 'm3_royal_res_eyebrow', 'BUILT FOR CREATORS' ) ); ?></span>
					<h2 id="rs-resources-heading" class="type-h2"><?php echo esc_html( get_theme_mod( 'm3_royal_res_title', 'TOOLS. RESOURCES. COMMUNITY.' ) ); ?></h2>
				</div>

				<?php if ( ! is_wp_error( $m3_res_terms ) && ! empty( $m3_res_terms ) ) : ?>
					<div class="filter-bar" data-rs-filters="#rs-home-resources-grid" role="group" aria-label="<?php esc_attr_e( 'Filter creator resources', 'mileym3dia-royal-restrained' ); ?>">
						<button type="button" class="filter-tab is-active" data-filter="all" aria-pressed="true">
							<?php esc_html_e( 'All', 'mileym3dia-royal-restrained' ); ?>
						</button>
						<?php foreach ( $m3_res_terms as $rt ) : ?>
							<button type="button" class="filter-tab" data-filter="<?php echo esc_attr( $rt->slug ); ?>" aria-pressed="false">
								<?php echo esc_html( $rt->name ); ?>
							</button>
						<?php endforeach; ?>
					</div>
				<?php endif; ?>
			</div>

			<?php
			$m3_res_query = new WP_Query(
				array(
					'post_type'           => 'm3_resource',
					'post_status'         => 'publish',
					'posts_per_page'      => 3,
					'orderby'             => 'ID',
					'order'               => 'ASC',
					'ignore_sticky_posts' => true,
				)
			);
			?>

			<div class="rs-grid-3" id="rs-home-resources-grid">
				<?php
				if ( $m3_res_query->have_posts() ) :
					$r_idx = 0;
					while ( $m3_res_query->have_posts() ) :
						$m3_res_query->the_post();
						$rid    = get_the_ID();
						$badge  = get_post_meta( $rid, '_m3_res_badge', true );
						$spark  = get_post_meta( $rid, '_m3_res_spark', true );
						$format = get_post_meta( $rid, '_m3_res_format', true );
						$terms  = get_the_terms( $rid, 'resource_category' );
						$slugs  = array();
						if ( is_array( $terms ) ) {
							foreach ( $terms as $trm ) {
								$slugs[] = $trm->slug;
							}
						}
						?>
						<article class="rs-card" data-category="<?php echo esc_attr( implode( ' ', $slugs ) ); ?>">
							<a class="rs-card-thumb" href="<?php the_permalink(); ?>">
								<img
									src="<?php echo esc_url( m3_royal_card_image_url( $rid, $r_idx ) ); ?>"
									alt="<?php the_title_attribute(); ?>"
									loading="lazy"
								/>
								<span class="tag-neutral">
									<?php if ( $spark ) : ?><span class="spark-dot"></span><?php endif; ?>
									<?php echo esc_html( $badge ? $badge : 'RESOURCE' ); ?>
								</span>
							</a>
							<div class="rs-card-body">
								<h3 class="type-h4">
									<a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
								</h3>
								<p class="rs-card-excerpt"><?php echo esc_html( wp_strip_all_tags( get_the_excerpt() ) ); ?></p>
								<div class="rs-card-foot">
									<span><?php echo esc_html( $format ? $format : 'CREATOR KIT' ); ?></span>
									<a class="rs-card-arrow" href="<?php the_permalink(); ?>">→</a>
								</div>
							</div>
						</article>
						<?php
						$r_idx++;
					endwhile;
					wp_reset_postdata();
				endif;
				?>
			</div>
		</div>
	</section>

	<!-- 4. 3-Column Blog / Article Grid -->
	<section class="rs-void-band" id="latest-articles" aria-labelledby="rs-blog-heading">
		<div class="rs-container">
			<div class="rs-sec-head">
				<div>
					<span class="eyebrow"><?php echo esc_html( get_theme_mod( 'm3_royal_blog_eyebrow', 'LATEST FROM THE BLOG' ) ); ?></span>
					<h2 id="rs-blog-heading" class="type-h2"><?php echo esc_html( get_theme_mod( 'm3_royal_blog_title', 'IDEAS. TOOLS. INSIGHTS.' ) ); ?></h2>
				</div>
				<a class="btn btn-secondary btn-sm" href="<?php echo esc_url( $m3_blog_url ); ?>">
					<?php esc_html_e( 'View All Posts →', 'mileym3dia-royal-restrained' ); ?>
				</a>
			</div>

			<?php
			$m3_blog_query = new WP_Query(
				array(
					'post_type'           => 'post',
					'post_status'         => 'publish',
					'posts_per_page'      => 3,
					'ignore_sticky_posts' => true,
				)
			);
			?>

			<div class="rs-grid-3">
				<?php
				if ( $m3_blog_query->have_posts() ) :
					$b_idx = 0;
					while ( $m3_blog_query->have_posts() ) :
						$m3_blog_query->the_post();
						$bid  = get_the_ID();
						$cats = get_the_category( $bid );
						$cat  = ! empty( $cats ) ? $cats[0]->name : __( 'Studio Note', 'mileym3dia-royal-restrained' );
						?>
						<article <?php post_class( 'rs-card' ); ?>>
							<a class="rs-card-thumb" href="<?php the_permalink(); ?>">
								<img
									src="<?php echo esc_url( m3_royal_card_image_url( $bid, $b_idx ) ); ?>"
									alt="<?php the_title_attribute(); ?>"
									loading="lazy"
								/>
								<span class="tag-neutral"><?php echo esc_html( $cat ); ?></span>
							</a>
							<div class="rs-card-body">
								<h3 class="type-h4">
									<a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
								</h3>
								<p class="rs-card-excerpt"><?php echo esc_html( wp_strip_all_tags( get_the_excerpt() ) ); ?></p>
								<div class="rs-card-foot">
									<time datetime="<?php echo esc_attr( get_the_date( 'c' ) ); ?>">
										<?php echo esc_html( strtoupper( get_the_date( 'M j, Y' ) ) ); ?>
									</time>
									<a class="rs-card-arrow" href="<?php the_permalink(); ?>">→</a>
								</div>
							</div>
						</article>
						<?php
						$b_idx++;
					endwhile;
					wp_reset_postdata();
				endif;
				?>
			</div>
		</div>
	</section>

	<?php get_template_part( 'template-parts/cta-royal' ); ?>
</main>

<?php
get_footer();
