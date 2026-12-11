<?php
/**
 * Template Name: Resources
 *
 * MILEYM3DIA Pro — Creator Resources & Digital Downloads (Acid Volt #CCEA08)
 *
 * @package mileym3dia-pro
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();

$m3_res_terms = get_terms(
	array(
		'taxonomy'   => 'resource_type',
		'hide_empty' => true,
	)
);
?>

<main id="primary" class="zone-volt">
	<div class="m3-banner-stage">
		<img
			src="<?php echo esc_url( m3_pro_banner_url( 3 ) ); ?>"
			alt="<?php esc_attr_e( 'Big Ideas. Bold Content. Real Impact.', 'mileym3dia-pro' ); ?>"
			width="1024"
			height="162"
		/>
	</div>

	<?php
	get_template_part(
		'template-parts/subpage-header',
		null,
		array(
			'eyebrow'   => __( 'Resources & Downloads', 'mileym3dia-pro' ),
			'title'     => __( 'Production-Tested Tools For Creators.', 'mileym3dia-pro' ),
			'lead'      => __( 'Download our film-emulation LUTs, 4K grain overlays, sound packs, and pre-production templates built on real commercial timelines.', 'mileym3dia-pro' ),
			'cta_url'   => m3_pro_page_url( 'creator-hub' ),
			'cta_label' => __( 'Join Creator Hub ›', 'mileym3dia-pro' ),
		)
	);
	?>

	<section class="m3-section">
		<div class="m3-container">
			<?php if ( ! is_wp_error( $m3_res_terms ) && ! empty( $m3_res_terms ) ) : ?>
				<div class="m3-filters" data-m3-filters="#m3-resources-grid" role="toolbar" aria-label="<?php esc_attr_e( 'Filter resources by category', 'mileym3dia-pro' ); ?>">
					<button type="button" class="m3-filter-btn is-active" data-filter="all" aria-pressed="true">
						<?php esc_html_e( 'All Resources', 'mileym3dia-pro' ); ?>
					</button>
					<?php foreach ( $m3_res_terms as $rt ) : ?>
						<button type="button" class="m3-filter-btn" data-filter="<?php echo esc_attr( $rt->slug ); ?>" aria-pressed="false">
							<?php echo esc_html( $rt->name ); ?>
						</button>
					<?php endforeach; ?>
				</div>
			<?php endif; ?>

			<?php
			$m3_res_query = new WP_Query(
				array(
					'post_type'      => 'm3_resource',
					'post_status'    => 'publish',
					'posts_per_page' => 12,
				)
			);
			?>

			<div id="m3-resources-grid" class="m3-grid-3">
				<?php
				if ( $m3_res_query->have_posts() ) :
					$idx = 0;
					while ( $m3_res_query->have_posts() ) :
						$m3_res_query->the_post();
						$rid     = get_the_ID();
						$r_terms = get_the_terms( $rid, 'resource_type' );
						$r_slugs = array();
						$r_cat   = __( 'Creator Tool', 'mileym3dia-pro' );

						if ( is_array( $r_terms ) && ! empty( $r_terms ) ) {
							$r_cat = $r_terms[0]->name;
							foreach ( $r_terms as $term_item ) {
								$r_slugs[] = $term_item->slug;
							}
						}

						$r_badge  = get_post_meta( $rid, '_m3_resource_badge', true );
						$r_format = get_post_meta( $rid, '_m3_resource_format', true );
						?>
						<article class="m3-card" data-category="<?php echo esc_attr( implode( ' ', $r_slugs ) ); ?>">
							<a class="m3-card-media" href="<?php the_permalink(); ?>">
								<img
									src="<?php echo esc_url( m3_pro_card_image_url( $rid, $idx ) ); ?>"
									alt="<?php the_title_attribute(); ?>"
									loading="lazy"
								/>
								<span class="m3-pill"><?php echo esc_html( $r_badge ? $r_badge : $r_cat ); ?></span>
							</a>
							<div class="m3-card-body">
								<h2 class="m3-card-heading">
									<a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
								</h2>
								<p class="m3-card-excerpt"><?php echo wp_kses_post( m3_pro_brand_text( wp_strip_all_tags( get_the_excerpt() ) ) ); ?></p>
								<div class="m3-card-foot">
									<span><?php echo esc_html( $r_format ? $r_format : $r_cat ); ?></span>
									<a class="m3-card-action" href="<?php the_permalink(); ?>">
										<?php esc_html_e( 'Open Item →', 'mileym3dia-pro' ); ?>
									</a>
								</div>
							</div>
						</article>
						<?php
						$idx++;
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
