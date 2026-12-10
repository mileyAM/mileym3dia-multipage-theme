<?php
/**
 * MILEYM3DIA Royal Studio — Search Results Template
 *
 * @package mileym3dia-royal-restrained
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
			'eyebrow' => __( 'SEARCH', 'mileym3dia-royal-restrained' ),
			/* translators: %s: search query */
			'title'   => sprintf( __( 'RESULTS FOR "%s"', 'mileym3dia-royal-restrained' ), get_search_query() ),
		)
	);
	?>

	<section class="rs-dark-band">
		<div class="rs-container">
			<div style="max-width: 480px; margin-bottom: 2rem;">
				<?php get_search_form(); ?>
			</div>

			<?php if ( have_posts() ) : ?>
				<div class="rs-grid-3">
					<?php
					$idx = 0;
					while ( have_posts() ) :
						the_post();
						$pid   = get_the_ID();
						$ptobj = get_post_type_object( get_post_type( $pid ) );
						$plbl  = ( $ptobj && ! empty( $ptobj->labels->singular_name ) ) ? $ptobj->labels->singular_name : __( 'Entry', 'mileym3dia-royal-restrained' );
						?>
						<article <?php post_class( 'rs-card' ); ?>>
							<a class="rs-card-thumb" href="<?php the_permalink(); ?>">
								<img src="<?php echo esc_url( m3_royal_card_image_url( $pid, $idx ) ); ?>" alt="<?php the_title_attribute(); ?>" loading="lazy" />
								<span class="tag-neutral"><?php echo esc_html( $plbl ); ?></span>
							</a>
							<div class="rs-card-body">
								<h2 class="type-h4"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>
								<p class="rs-card-excerpt"><?php echo esc_html( wp_strip_all_tags( get_the_excerpt() ) ); ?></p>
								<div class="rs-card-foot">
									<span><?php echo esc_html( $plbl ); ?></span>
									<a class="rs-card-arrow" href="<?php the_permalink(); ?>">→</a>
								</div>
							</div>
						</article>
						<?php
						$idx++;
					endwhile;
					?>
				</div>
				<?php the_posts_pagination(); ?>
			<?php else : ?>
				<div class="rs-panel">
					<h2 class="type-h3"><?php esc_html_e( 'No matching results found.', 'mileym3dia-royal-restrained' ); ?></h2>
					<div style="display: flex; flex-wrap: wrap; gap: 0.75rem;">
						<a class="btn btn-primary btn-sm" href="<?php echo esc_url( m3_royal_page_url( 'services' ) ); ?>"><?php esc_html_e( 'Services ›', 'mileym3dia-royal-restrained' ); ?></a>
						<a class="btn btn-secondary btn-sm" href="<?php echo esc_url( m3_royal_page_url( 'resources' ) ); ?>"><?php esc_html_e( 'Resources ›', 'mileym3dia-royal-restrained' ); ?></a>
					</div>
				</div>
			<?php endif; ?>
		</div>
	</section>
</main>

<?php
get_footer();
