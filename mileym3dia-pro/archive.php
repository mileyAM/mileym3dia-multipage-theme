<?php
/**
 * MILEYM3DIA Pro — Archive & Taxonomy Template
 *
 * @package mileym3dia-pro
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();
?>

<main id="primary" class="<?php echo esc_attr( m3_pro_active_zone() ); ?>">
	<?php
	get_template_part(
		'template-parts/subpage-header',
		null,
		array(
			'eyebrow' => __( 'Archive', 'mileym3dia-pro' ),
			'title'   => wp_strip_all_tags( get_the_archive_title() ),
			'lead'    => wp_strip_all_tags( get_the_archive_description() ),
		)
	);
	?>

	<section class="m3-section">
		<div class="m3-container">
			<?php if ( have_posts() ) : ?>
				<div class="m3-grid-3">
					<?php
					$idx = 0;
					while ( have_posts() ) :
						the_post();
						$pid = get_the_ID();
						?>
						<article <?php post_class( 'm3-card' ); ?>>
							<a class="m3-card-media" href="<?php the_permalink(); ?>">
								<img
									src="<?php echo esc_url( m3_pro_card_image_url( $pid, $idx ) ); ?>"
									alt="<?php the_title_attribute(); ?>"
									loading="lazy"
								/>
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
										<?php esc_html_e( 'View →', 'mileym3dia-pro' ); ?>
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
				<div class="m3-panel">
					<h2 class="m3-h3"><?php esc_html_e( 'Nothing found in this archive yet.', 'mileym3dia-pro' ); ?></h2>
					<div>
						<a class="m3-btn m3-btn-zone" href="<?php echo esc_url( home_url( '/' ) ); ?>">
							<?php esc_html_e( 'Return Home ›', 'mileym3dia-pro' ); ?>
						</a>
					</div>
				</div>
			<?php endif; ?>
		</div>
	</section>
</main>

<?php
get_footer();
