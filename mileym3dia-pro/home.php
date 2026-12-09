<?php
/**
 * MILEYM3DIA Pro — Blog Posts Index (home.php)
 *
 * @package mileym3dia-pro
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();
?>

<main id="primary" class="zone-blue">
	<?php
	get_template_part(
		'template-parts/subpage-header',
		null,
		array(
			'eyebrow'   => __( 'Studio Journal', 'mileym3dia-pro' ),
			'title'     => __( 'Ideas. Tools. Insights.', 'mileym3dia-pro' ),
			'lead'      => __( 'Field notes on commercial cinematography, high-performance WordPress engineering, sound design, and creative workflows.', 'mileym3dia-pro' ),
			'cta_url'   => m3_pro_page_url( 'creator-hub' ),
			'cta_label' => __( 'Explore Creator Hub ›', 'mileym3dia-pro' ),
		)
	);
	?>

	<section class="m3-section m3-section-blue-bg">
		<div class="m3-container">
			<div style="max-width: 460px; margin-bottom: 2rem;">
				<?php get_search_form(); ?>
			</div>

			<?php if ( have_posts() ) : ?>
				<div class="m3-grid-3">
					<?php
					$idx = 0;
					while ( have_posts() ) :
						the_post();
						$pid  = get_the_ID();
						$cats = get_the_category( $pid );
						$cat  = ! empty( $cats ) ? $cats[0]->name : __( 'Article', 'mileym3dia-pro' );
						?>
						<article <?php post_class( 'm3-card' ); ?>>
							<a class="m3-card-media" href="<?php the_permalink(); ?>">
								<img
									src="<?php echo esc_url( m3_pro_card_image_url( $pid, $idx ) ); ?>"
									alt="<?php the_title_attribute(); ?>"
									loading="lazy"
								/>
								<span class="m3-pill"><?php echo esc_html( $cat ); ?></span>
							</a>
							<div class="m3-card-body">
								<h2 class="m3-card-heading">
									<a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
								</h2>
								<p class="m3-card-excerpt"><?php echo esc_html( wp_strip_all_tags( get_the_excerpt() ) ); ?></p>
								<div class="m3-card-foot">
									<time datetime="<?php echo esc_attr( get_the_date( 'c' ) ); ?>">
										<?php echo esc_html( get_the_date( 'M j, Y' ) ); ?>
									</time>
									<a class="m3-card-action" href="<?php the_permalink(); ?>">
										<?php esc_html_e( 'Read →', 'mileym3dia-pro' ); ?>
									</a>
								</div>
							</div>
						</article>
						<?php
						$idx++;
					endwhile;
					?>
				</div>

				<?php
				the_posts_pagination(
					array(
						'mid_size'  => 1,
						'prev_text' => __( '← Prev', 'mileym3dia-pro' ),
						'next_text' => __( 'Next →', 'mileym3dia-pro' ),
					)
				);
				?>
			<?php else : ?>
				<div class="m3-panel">
					<h2 class="m3-h3"><?php esc_html_e( 'No articles published yet.', 'mileym3dia-pro' ); ?></h2>
					<p style="color: var(--text-secondary);">
						<?php esc_html_e( 'Check back soon for new studio breakdowns and guides.', 'mileym3dia-pro' ); ?>
					</p>
				</div>
			<?php endif; ?>
		</div>
	</section>
</main>

<?php
get_footer();
