<?php
/**
 * Template Name: Portfolio
 *
 * MILEYM3DIA Royal Studio — Portfolio Showcase
 *
 * @package mileym3dia-royal-restrained
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();

$m3_terms = get_terms( array( 'taxonomy' => 'project_category', 'hide_empty' => true ) );
?>

<main id="primary">
	<?php
	get_template_part(
		'template-parts/subpage-header',
		null,
		array(
			'eyebrow'   => __( 'PORTFOLIO', 'mileym3dia-royal-restrained' ),
			'title'     => __( 'SELECTED WORK.', 'mileym3dia-royal-restrained' ),
			'lead'      => __( 'Recent commercial video productions, custom WordPress websites, original music, and brand launches.', 'mileym3dia-royal-restrained' ),
			'cta_url'   => m3_royal_page_url( 'contact' ),
			'cta_label' => get_theme_mod( 'm3_royal_header_cta', 'Get a Quote ›' ),
		)
	);
	?>

	<section class="rs-dark-band">
		<div class="rs-container">
			<?php if ( ! is_wp_error( $m3_terms ) && ! empty( $m3_terms ) ) : ?>
				<div class="filter-bar" style="margin-bottom: 2rem;" data-rs-filters="#rs-portfolio-grid" role="group" aria-label="<?php esc_attr_e( 'Filter portfolio projects', 'mileym3dia-royal-restrained' ); ?>">
					<button type="button" class="filter-tab is-active" data-filter="all" aria-pressed="true"><?php esc_html_e( 'All', 'mileym3dia-royal-restrained' ); ?></button>
					<?php foreach ( $m3_terms as $trm ) : ?>
						<button type="button" class="filter-tab" data-filter="<?php echo esc_attr( $trm->slug ); ?>" aria-pressed="false"><?php echo esc_html( $trm->name ); ?></button>
					<?php endforeach; ?>
				</div>
			<?php endif; ?>

			<?php
			$m3_port = new WP_Query( array( 'post_type' => 'm3_portfolio', 'post_status' => 'publish', 'posts_per_page' => 12, 'orderby' => 'ID', 'order' => 'ASC' ) );
			?>

			<div class="rs-grid-3" id="rs-portfolio-grid">
				<?php
				if ( $m3_port->have_posts() ) :
					$idx = 0;
					while ( $m3_port->have_posts() ) :
						$m3_port->the_post();
						$pid   = get_the_ID();
						$terms = get_the_terms( $pid, 'project_category' );
						$slugs = array();
						$label = __( 'Project', 'mileym3dia-royal-restrained' );
						if ( is_array( $terms ) && ! empty( $terms ) ) {
							$label = $terms[0]->name;
							foreach ( $terms as $t_obj ) {
								$slugs[] = $t_obj->slug;
							}
						}
						$spec = get_post_meta( $pid, '_m3_proj_spec', true );
						?>
						<article class="rs-card" data-category="<?php echo esc_attr( implode( ' ', $slugs ) ); ?>">
							<a class="rs-card-thumb" href="<?php the_permalink(); ?>">
								<img src="<?php echo esc_url( m3_royal_card_image_url( $pid, $idx ) ); ?>" alt="<?php the_title_attribute(); ?>" loading="lazy" />
								<span class="tag-neutral"><span class="spark-dot"></span> <?php echo esc_html( $label ); ?></span>
							</a>
							<div class="rs-card-body">
								<h2 class="type-h4"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>
								<p class="rs-card-excerpt"><?php echo esc_html( wp_strip_all_tags( get_the_excerpt() ) ); ?></p>
								<div class="rs-card-foot">
									<span><?php echo esc_html( $spec ? $spec : 'STUDIO PROJECT' ); ?></span>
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
