<?php
/**
 * MILEYM3DIA Editorial Noir — Journal / Blog Index (home.php)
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
			'eyebrow'   => __( 'Editorial Journal', 'mileym3dia-editorial-noir' ),
			'title'     => __( 'Field dispatches & studio', 'mileym3dia-editorial-noir' ),
			'serif'     => __( 'teardowns.', 'mileym3dia-editorial-noir' ),
			'lead'      => __( 'Essays on design token architecture, dark-mode typography, high-speed WordPress engineering, cinematography, and tactile sound.', 'mileym3dia-editorial-noir' ),
			'cta_url'   => m3_noir_page_url( 'directory' ),
			'cta_label' => __( 'Browse Tool Index →', 'mileym3dia-editorial-noir' ),
		)
	);
	?>

	<section class="en-section">
		<div class="en-container">
			<div style="max-width: 480px; margin-bottom: 2rem;">
				<?php get_search_form(); ?>
			</div>

			<?php if ( have_posts() ) : ?>
				<div class="en-grid-3">
					<?php
					$idx    = 0;
					$colors = array( 'var(--color-primary)', 'var(--color-secondary)', 'var(--color-accent)' );
					while ( have_posts() ) :
						the_post();
						$pid       = get_the_ID();
						$cats      = get_the_category( $pid );
						$cat       = ! empty( $cats ) ? $cats[0]->name : __( 'Dispatch', 'mileym3dia-editorial-noir' );
						$read_time = get_post_meta( $pid, '_m3_read_time', true );
						$cat_color = $colors[ $idx % count( $colors ) ];
						?>
						<article <?php post_class( 'en-media-card' ); ?>>
							<a class="en-card-thumb" href="<?php the_permalink(); ?>">
								<img
									src="<?php echo esc_url( m3_noir_card_image_url( $pid, $idx ) ); ?>"
									alt="<?php the_title_attribute(); ?>"
									loading="lazy"
								/>
							</a>
							<div class="en-card-body">
								<div class="en-card-top-meta">
									<span class="meta-label" style="color: <?php echo esc_attr( $cat_color ); ?>; font-weight: 700;">
										<?php echo esc_html( $cat ); ?>
									</span>
									<span class="meta-label"><?php echo esc_html( $read_time ? $read_time : '5 MIN READ' ); ?></span>
								</div>
								<h2 class="type-h4">
									<a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
								</h2>
								<p class="en-card-excerpt"><?php echo esc_html( wp_strip_all_tags( get_the_excerpt() ) ); ?></p>
								<div class="en-card-foot">
									<time datetime="<?php echo esc_attr( get_the_date( 'c' ) ); ?>">
										<?php echo esc_html( strtoupper( get_the_date( 'M j, Y' ) ) ); ?>
									</time>
									<a class="en-arrow-link" href="<?php the_permalink(); ?>">
										<?php esc_html_e( 'Read →', 'mileym3dia-editorial-noir' ); ?>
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
						'prev_text' => __( '← Prev', 'mileym3dia-editorial-noir' ),
						'next_text' => __( 'Next →', 'mileym3dia-editorial-noir' ),
					)
				);
				?>
			<?php else : ?>
				<div class="en-tool-card">
					<h2 class="type-h3"><?php esc_html_e( 'No essays published yet.', 'mileym3dia-editorial-noir' ); ?></h2>
				</div>
			<?php endif; ?>
		</div>
	</section>

	<?php get_template_part( 'template-parts/cta-paper' ); ?>
</main>

<?php
get_footer();
