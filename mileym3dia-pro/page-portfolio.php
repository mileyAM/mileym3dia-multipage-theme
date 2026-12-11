<?php
/**
 * Template Name: Portfolio
 *
 * MILEYM3DIA Pro — Portfolio Showcase (Studio Red #EE242B)
 *
 * @package mileym3dia-pro
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();

$m3_terms = get_terms(
	array(
		'taxonomy'   => 'project_type',
		'hide_empty' => true,
	)
);
?>

<main id="primary" class="zone-red">
	<div class="m3-banner-stage">
		<img
			src="<?php echo esc_url( m3_pro_banner_url( 2 ) ); ?>"
			alt="<?php esc_attr_e( 'Visuals That Speak — Sound That Moves.', 'mileym3dia-pro' ); ?>"
			width="1024"
			height="167"
		/>
	</div>

	<?php
	get_template_part(
		'template-parts/subpage-header',
		null,
		array(
			'eyebrow'   => __( 'Selected Work', 'mileym3dia-pro' ),
			'title'     => __( 'Films, Websites & Brand Launches.', 'mileym3dia-pro' ),
			'lead'      => __( 'Explore recent commercial productions, custom WordPress platforms, original scores, and identity systems produced by MILEYM3DIA.', 'mileym3dia-pro' ),
			'cta_url'   => m3_pro_page_url( 'contact' ),
			'cta_label' => __( 'Start Your Project ›', 'mileym3dia-pro' ),
		)
	);
	?>

	<section class="m3-section">
		<div class="m3-container">
			<?php if ( ! is_wp_error( $m3_terms ) && ! empty( $m3_terms ) ) : ?>
				<div class="m3-filters" data-m3-filters="#m3-portfolio-grid" role="toolbar" aria-label="<?php esc_attr_e( 'Filter projects by discipline', 'mileym3dia-pro' ); ?>">
					<button type="button" class="m3-filter-btn is-active" data-filter="all" aria-pressed="true">
						<?php esc_html_e( 'All Work', 'mileym3dia-pro' ); ?>
					</button>
					<?php foreach ( $m3_terms as $term_obj ) : ?>
						<button type="button" class="m3-filter-btn" data-filter="<?php echo esc_attr( $term_obj->slug ); ?>" aria-pressed="false">
							<?php echo esc_html( $term_obj->name ); ?>
						</button>
					<?php endforeach; ?>
				</div>
			<?php endif; ?>

			<?php
			$m3_work_query = new WP_Query(
				array(
					'post_type'      => 'm3_portfolio',
					'post_status'    => 'publish',
					'posts_per_page' => 12,
				)
			);
			?>

			<div id="m3-portfolio-grid" class="m3-grid-3">
				<?php
				if ( $m3_work_query->have_posts() ) :
					$p_idx = 0;
					while ( $m3_work_query->have_posts() ) :
						$m3_work_query->the_post();
						$p_id    = get_the_ID();
						$p_terms = get_the_terms( $p_id, 'project_type' );
						$p_slugs = array();
						$p_label = __( 'Studio Project', 'mileym3dia-pro' );

						if ( is_array( $p_terms ) && ! empty( $p_terms ) ) {
							$p_label = $p_terms[0]->name;
							foreach ( $p_terms as $pt ) {
								$p_slugs[] = $pt->slug;
							}
						}

						$p_spec = get_post_meta( $p_id, '_m3_project_spec', true );
						if ( empty( $p_spec ) ) {
							$p_spec = __( 'MILEYM3DIA Production', 'mileym3dia-pro' );
						}
						?>
						<article class="m3-card" data-category="<?php echo esc_attr( implode( ' ', $p_slugs ) ); ?>">
							<a class="m3-card-media" href="<?php the_permalink(); ?>">
								<img
									src="<?php echo esc_url( m3_pro_card_image_url( $p_id, $p_idx ) ); ?>"
									alt="<?php the_title_attribute(); ?>"
									loading="lazy"
								/>
								<span class="m3-pill"><?php echo esc_html( $p_label ); ?></span>
							</a>
							<div class="m3-card-body">
								<h2 class="m3-card-heading">
									<a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
								</h2>
								<p class="m3-card-excerpt"><?php echo esc_html( wp_strip_all_tags( get_the_excerpt() ) ); ?></p>
								<div class="m3-card-foot">
									<span><?php echo wp_kses_post( m3_pro_brand_text( $p_spec ) ); ?></span>
									<a class="m3-card-action" href="<?php the_permalink(); ?>">
										<?php esc_html_e( 'Case Study →', 'mileym3dia-pro' ); ?>
									</a>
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
		</div>
	</section>
</main>

<?php
get_footer();
