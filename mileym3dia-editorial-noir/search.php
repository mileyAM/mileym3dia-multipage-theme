<?php
/**
 * MILEYM3DIA Editorial Noir — Search Results Template
 *
 * @package mileym3dia-editorial-noir
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();
?>

<main id="primary">
	<?php
	get_template_part(
		'template-parts/subpage-header',
		null,
		array(
			'eyebrow' => __( 'Index Search', 'mileym3dia-editorial-noir' ),
			/* translators: %s: search query */
			'title'   => sprintf( __( 'Results for "%s"', 'mileym3dia-editorial-noir' ), get_search_query() ),
		)
	);
	?>

	<section class="en-section">
		<div class="en-container">
			<div style="max-width: 520px; margin-bottom: 2.25rem;">
				<?php get_search_form(); ?>
			</div>

			<?php if ( have_posts() ) : ?>
				<div class="en-grid-3">
					<?php
					while ( have_posts() ) :
						the_post();
						$pid   = get_the_ID();
						$ptobj = get_post_type_object( get_post_type( $pid ) );
						$plbl  = ( $ptobj && ! empty( $ptobj->labels->singular_name ) ) ? $ptobj->labels->singular_name : __( 'Entry', 'mileym3dia-editorial-noir' );
						?>
						<article <?php post_class( 'en-tool-card' ); ?>>
							<div>
								<div class="en-card-top-meta">
									<span class="badge badge-curated"><?php echo esc_html( $plbl ); ?></span>
								</div>
								<h2 class="type-h4">
									<a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
								</h2>
								<p class="en-card-excerpt"><?php echo esc_html( wp_strip_all_tags( get_the_excerpt() ) ); ?></p>
							</div>
							<div class="en-card-foot">
								<span><?php echo esc_html( strtoupper( get_the_date( 'M j, Y' ) ) ); ?></span>
								<a class="en-arrow-link" href="<?php the_permalink(); ?>">
									<?php esc_html_e( 'Open →', 'mileym3dia-editorial-noir' ); ?>
								</a>
							</div>
						</article>
					<?php endwhile; ?>
				</div>

				<?php the_posts_pagination(); ?>
			<?php else : ?>
				<div class="en-tool-card">
					<div>
						<h2 class="type-h3" style="margin-bottom: 0.45rem;"><?php esc_html_e( 'No matching entries found', 'mileym3dia-editorial-noir' ); ?></h2>
						<p class="type-body">
							<?php esc_html_e( 'Try another keyword, or browse our Tool Index, Portfolio, and Services directly.', 'mileym3dia-editorial-noir' ); ?>
						</p>
					</div>
					<div style="display: flex; flex-wrap: wrap; gap: 0.75rem;">
						<a class="btn btn-primary btn-sm" href="<?php echo esc_url( m3_noir_page_url( 'directory' ) ); ?>"><?php esc_html_e( 'Tool Index →', 'mileym3dia-editorial-noir' ); ?></a>
						<a class="btn btn-secondary btn-sm" href="<?php echo esc_url( m3_noir_page_url( 'portfolio' ) ); ?>"><?php esc_html_e( 'Portfolio →', 'mileym3dia-editorial-noir' ); ?></a>
					</div>
				</div>
			<?php endif; ?>
		</div>
	</section>
</main>

<?php
get_footer();
