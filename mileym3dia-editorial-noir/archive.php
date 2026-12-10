<?php
/**
 * MILEYM3DIA Editorial Noir — Archive & Taxonomy Template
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
			'eyebrow' => __( 'Archive', 'mileym3dia-editorial-noir' ),
			'title'   => wp_strip_all_tags( get_the_archive_title() ),
			'lead'    => wp_strip_all_tags( get_the_archive_description() ),
		)
	);
	?>

	<section class="en-section">
		<div class="en-container">
			<?php if ( have_posts() ) : ?>
				<div class="en-grid-3">
					<?php
					$idx = 0;
					while ( have_posts() ) :
						the_post();
						$pid = get_the_ID();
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
								<h2 class="type-h4">
									<a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
								</h2>
								<p class="en-card-excerpt"><?php echo esc_html( wp_strip_all_tags( get_the_excerpt() ) ); ?></p>
								<div class="en-card-foot">
									<time datetime="<?php echo esc_attr( get_the_date( 'c' ) ); ?>">
										<?php echo esc_html( strtoupper( get_the_date( 'M j, Y' ) ) ); ?>
									</time>
									<a class="en-arrow-link" href="<?php the_permalink(); ?>">
										<?php esc_html_e( 'Open →', 'mileym3dia-editorial-noir' ); ?>
									</a>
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
				<div class="en-tool-card">
					<h2 class="type-h3"><?php esc_html_e( 'Nothing archived here yet.', 'mileym3dia-editorial-noir' ); ?></h2>
					<div>
						<a class="btn btn-primary btn-sm" href="<?php echo esc_url( home_url( '/' ) ); ?>">
							<?php esc_html_e( 'Return Home →', 'mileym3dia-editorial-noir' ); ?>
						</a>
					</div>
				</div>
			<?php endif; ?>
		</div>
	</section>
</main>

<?php
get_footer();
