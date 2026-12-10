<?php
/**
 * Template Name: Portfolio
 *
 * MILEYM3DIA Editorial Noir — Portfolio Showcase (with Full-Bleed Cinema Hero)
 *
 * @package mileym3dia-editorial-noir
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();

$m3_work_terms = get_terms(
	array(
		'taxonomy'   => 'work_discipline',
		'hide_empty' => true,
	)
);
?>

<main id="primary">
	<section class="en-hero-fullbleed" style="min-height: clamp(440px, 60vh, 600px);">
		<div class="en-hero-fullbleed-media">
			<img
				src="<?php echo esc_url( m3_noir_asset_url( 'images/hero-cinema.jpg' ) ); ?>"
				alt="<?php esc_attr_e( 'MILEYM3DIA Selected Works', 'mileym3dia-editorial-noir' ); ?>"
				fetchpriority="high"
			/>
		</div>
		<div class="en-hero-fullbleed-body">
			<div class="en-container">
				<div class="en-hero-fullbleed-copy">
					<span class="meta-label" style="color: var(--color-primary); font-weight: 700; display: block; margin-bottom: 0.85rem;">
						<?php esc_html_e( 'Selected Commissions', 'mileym3dia-editorial-noir' ); ?>
					</span>
					<h1 class="type-h1" style="color: #F3EFE6; margin-bottom: 1rem;">
						<?php esc_html_e( 'Flagship films, platforms &', 'mileym3dia-editorial-noir' ); ?>
						<span class="editorial-serif" style="color: #E4A838;"><?php esc_html_e( 'identities.', 'mileym3dia-editorial-noir' ); ?></span>
					</h1>
					<p class="type-lead" style="max-width: 54ch;">
						<?php esc_html_e( 'A curated selection of commercial cinema, custom WordPress publishing architectures, and original sound commissions.', 'mileym3dia-editorial-noir' ); ?>
					</p>
				</div>
			</div>
		</div>
	</section>

	<section class="en-section">
		<div class="en-container">
			<?php if ( ! is_wp_error( $m3_work_terms ) && ! empty( $m3_work_terms ) ) : ?>
				<div class="filter-bar" style="margin-bottom: 2rem;" data-en-filters="#en-portfolio-grid" role="group" aria-label="<?php esc_attr_e( 'Filter portfolio by discipline', 'mileym3dia-editorial-noir' ); ?>">
					<button type="button" class="filter-tag is-active" data-filter="all" aria-pressed="true">
						<?php esc_html_e( 'All Commissions', 'mileym3dia-editorial-noir' ); ?>
					</button>
					<?php foreach ( $m3_work_terms as $wt ) : ?>
						<button type="button" class="filter-tag" data-filter="<?php echo esc_attr( $wt->slug ); ?>" aria-pressed="false">
							<?php echo esc_html( $wt->name ); ?>
						</button>
					<?php endforeach; ?>
				</div>
			<?php endif; ?>

			<?php
			$m3_work_query = new WP_Query(
				array(
					'post_type'      => 'm3_work',
					'post_status'    => 'publish',
					'posts_per_page' => 12,
					'orderby'        => 'ID',
					'order'          => 'ASC',
				)
			);
			?>

			<div class="en-grid-3" id="en-portfolio-grid">
				<?php
				if ( $m3_work_query->have_posts() ) :
					$w_idx = 0;
					while ( $m3_work_query->have_posts() ) :
						$m3_work_query->the_post();
						$wid     = get_the_ID();
						$w_terms = get_the_terms( $wid, 'work_discipline' );
						$w_slugs = array();
						$w_disc  = __( 'Commission', 'mileym3dia-editorial-noir' );

						if ( is_array( $w_terms ) && ! empty( $w_terms ) ) {
							$w_disc = $w_terms[0]->name;
							foreach ( $w_terms as $wtrm ) {
								$w_slugs[] = $wtrm->slug;
							}
						}

						$w_spec = get_post_meta( $wid, '_m3_work_spec', true );
						?>
						<article class="en-media-card" data-category="<?php echo esc_attr( implode( ' ', $w_slugs ) ); ?>">
							<a class="en-card-thumb" href="<?php the_permalink(); ?>">
								<img
									src="<?php echo esc_url( m3_noir_card_image_url( $wid, $w_idx ) ); ?>"
									alt="<?php the_title_attribute(); ?>"
									loading="lazy"
								/>
							</a>
							<div class="en-card-body">
								<div class="en-card-top-meta">
									<span class="badge badge-curated"><?php echo esc_html( $w_disc ); ?></span>
								</div>
								<h2 class="type-h4">
									<a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
								</h2>
								<p class="en-card-excerpt"><?php echo esc_html( wp_strip_all_tags( get_the_excerpt() ) ); ?></p>
								<div class="en-card-foot">
									<span><?php echo esc_html( $w_spec ? $w_spec : 'CASE STUDY' ); ?></span>
									<a class="en-arrow-link" href="<?php the_permalink(); ?>">
										<?php esc_html_e( 'Case Study →', 'mileym3dia-editorial-noir' ); ?>
									</a>
								</div>
							</div>
						</article>
						<?php
						$w_idx++;
					endwhile;
					wp_reset_postdata();
				endif;
				?>
			</div>
		</div>
	</section>

	<?php get_template_part( 'template-parts/cta-paper' ); ?>
</main>

<?php
get_footer();
