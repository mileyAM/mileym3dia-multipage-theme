<?php
/**
 * Template Name: Resources
 *
 * MILEYM3DIA Royal Studio — Creator Resources Library
 *
 * @package mileym3dia-royal-restrained
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();

$m3_terms = get_terms( array( 'taxonomy' => 'resource_category', 'hide_empty' => true ) );
?>

<main id="primary">
	<?php
	get_template_part(
		'template-parts/subpage-header',
		null,
		array(
			'eyebrow'   => get_theme_mod( 'm3_royal_res_eyebrow', 'BUILT FOR CREATORS' ),
			'title'     => get_theme_mod( 'm3_royal_res_title', 'TOOLS. RESOURCES. COMMUNITY.' ),
			'lead'      => __( 'LUT packs, templates, audio presets, and practical guides built for creators and independent teams.', 'mileym3dia-royal-restrained' ),
			'cta_url'   => m3_royal_page_url( 'creator-hub' ),
			'cta_label' => __( 'Join Creator Hub ›', 'mileym3dia-royal-restrained' ),
		)
	);
	?>

	<section class="rs-dark-band">
		<div class="rs-container">
			<?php if ( ! is_wp_error( $m3_terms ) && ! empty( $m3_terms ) ) : ?>
				<div class="filter-bar" style="margin-bottom: 2rem;" data-rs-filters="#rs-resources-grid" role="group" aria-label="<?php esc_attr_e( 'Filter creator resources', 'mileym3dia-royal-restrained' ); ?>">
					<button type="button" class="filter-tab is-active" data-filter="all" aria-pressed="true"><?php esc_html_e( 'All', 'mileym3dia-royal-restrained' ); ?></button>
					<?php foreach ( $m3_terms as $rt ) : ?>
						<button type="button" class="filter-tab" data-filter="<?php echo esc_attr( $rt->slug ); ?>" aria-pressed="false"><?php echo esc_html( $rt->name ); ?></button>
					<?php endforeach; ?>
				</div>
			<?php endif; ?>

			<?php
			$m3_res = new WP_Query( array( 'post_type' => 'm3_resource', 'post_status' => 'publish', 'posts_per_page' => 12, 'orderby' => 'ID', 'order' => 'ASC' ) );
			?>

			<div class="rs-grid-3" id="rs-resources-grid">
				<?php
				if ( $m3_res->have_posts() ) :
					$idx = 0;
					while ( $m3_res->have_posts() ) :
						$m3_res->the_post();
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
								<img src="<?php echo esc_url( m3_royal_card_image_url( $rid, $idx ) ); ?>" alt="<?php the_title_attribute(); ?>" loading="lazy" />
								<span class="tag-neutral">
									<?php if ( $spark ) : ?><span class="spark-dot"></span><?php endif; ?>
									<?php echo esc_html( $badge ? $badge : 'RESOURCE' ); ?>
								</span>
							</a>
							<div class="rs-card-body">
								<h2 class="type-h4"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>
								<p class="rs-card-excerpt"><?php echo esc_html( wp_strip_all_tags( get_the_excerpt() ) ); ?></p>
								<div class="rs-card-foot">
									<span><?php echo esc_html( $format ? $format : 'CREATOR KIT' ); ?></span>
									<a class="rs-card-arrow" href="<?php the_permalink(); ?>">→</a>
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

	<?php get_template_part( 'template-parts/cta-royal' ); ?>
</main>

<?php
get_footer();
