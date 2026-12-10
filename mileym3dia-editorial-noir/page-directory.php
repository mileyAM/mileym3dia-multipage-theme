<?php
/**
 * Template Name: Tool Index
 *
 * MILEYM3DIA Editorial Noir — Curated Tool Directory Page
 *
 * @package mileym3dia-editorial-noir
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();

$m3_terms = get_terms(
	array(
		'taxonomy'   => 'tool_category',
		'hide_empty' => true,
	)
);
?>

<main id="primary">
	<?php
	get_template_part(
		'template-parts/subpage-header',
		null,
		array(
			'eyebrow'   => __( 'Curated Utility Directory', 'mileym3dia-editorial-noir' ),
			'title'     => __( 'Tools & kits for independent', 'mileym3dia-editorial-noir' ),
			'serif'     => __( 'builders.', 'mileym3dia-editorial-noir' ),
			'lead'      => __( 'Every LUT pack, design token calculator, sound stem kit, and WordPress utility in our index is benchmarked on real client productions.', 'mileym3dia-editorial-noir' ),
			'cta_url'   => m3_noir_page_url( 'contact', array( 'topic' => 'Submit a Resource' ) ),
			'cta_label' => __( 'Submit a Resource →', 'mileym3dia-editorial-noir' ),
		)
	);
	?>

	<section class="en-section">
		<div class="en-container">
			<div class="en-section-head">
				<div class="filter-bar" data-en-filters="#en-directory-grid" data-en-search="#en-directory-filter-input" role="group" aria-label="<?php esc_attr_e( 'Filter directory categories', 'mileym3dia-editorial-noir' ); ?>">
					<button type="button" class="filter-tag is-active" data-filter="all" aria-pressed="true">
						<?php esc_html_e( 'All Resources', 'mileym3dia-editorial-noir' ); ?>
					</button>
					<?php if ( ! is_wp_error( $m3_terms ) ) : ?>
						<?php foreach ( $m3_terms as $trm ) : ?>
							<button type="button" class="filter-tag" data-filter="<?php echo esc_attr( $trm->slug ); ?>" aria-pressed="false">
								<?php echo esc_html( $trm->name ); ?>
							</button>
						<?php endforeach; ?>
					<?php endif; ?>
				</div>

				<div style="min-width: min(100%, 310px);">
					<label class="screen-reader-text" for="en-directory-filter-input">
						<?php esc_html_e( 'Instant filter directory', 'mileym3dia-editorial-noir' ); ?>
					</label>
					<input
						type="search"
						id="en-directory-filter-input"
						class="en-input"
						placeholder="<?php esc_attr_e( 'Filter by keyword, license, or stack...', 'mileym3dia-editorial-noir' ); ?>"
					/>
				</div>
			</div>

			<?php
			$m3_dir_query = new WP_Query(
				array(
					'post_type'      => 'm3_tool',
					'post_status'    => 'publish',
					'posts_per_page' => 24,
					'orderby'        => 'ID',
					'order'          => 'ASC',
				)
			);
			?>

			<div class="en-grid-3" id="en-directory-grid">
				<?php
				if ( $m3_dir_query->have_posts() ) :
					$idx = 1;
					while ( $m3_dir_query->have_posts() ) :
						$m3_dir_query->the_post();
						$tid         = get_the_ID();
						$code        = get_post_meta( $tid, '_m3_tool_code', true );
						$badge_style = get_post_meta( $tid, '_m3_tool_badge_style', true );
						$spec        = get_post_meta( $tid, '_m3_tool_spec', true );
						$terms       = get_the_terms( $tid, 'tool_category' );
						$slugs       = array();
						$cat_name    = __( 'Utility', 'mileym3dia-editorial-noir' );

						if ( is_array( $terms ) && ! empty( $terms ) ) {
							$cat_name = $terms[0]->name;
							foreach ( $terms as $t_item ) {
								$slugs[] = $t_item->slug;
							}
						}
						if ( empty( $code ) ) {
							$code = sprintf( 'T%02d', $idx );
						}
						if ( ! in_array( $badge_style, array( 'badge-curated', 'badge-verified', 'badge-editorial' ), true ) ) {
							$badge_style = 'badge-curated';
						}
						?>
						<article class="en-tool-card" data-category="<?php echo esc_attr( implode( ' ', $slugs ) ); ?>">
							<div>
								<div class="en-card-top-meta" style="margin-bottom: 1rem;">
									<div class="en-tool-icon"><?php echo esc_html( $code ); ?></div>
									<span class="badge <?php echo esc_attr( $badge_style ); ?>"><?php echo esc_html( $cat_name ); ?></span>
								</div>
								<h2 class="type-h4">
									<a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
								</h2>
								<p class="en-card-excerpt"><?php echo esc_html( wp_strip_all_tags( get_the_excerpt() ) ); ?></p>
							</div>
							<div class="en-card-foot">
								<span><?php echo esc_html( $spec ? $spec : 'VERIFIED UTILITY' ); ?></span>
								<a class="en-arrow-link" href="<?php the_permalink(); ?>">
									<?php esc_html_e( 'Inspect →', 'mileym3dia-editorial-noir' ); ?>
								</a>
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

	<?php get_template_part( 'template-parts/cta-paper' ); ?>
</main>

<?php
get_footer();
