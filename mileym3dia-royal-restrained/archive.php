<?php
/**
 * MILEYM3DIA Royal Studio — Archive & Taxonomy Template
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
			'eyebrow' => __( 'ARCHIVE', 'mileym3dia-royal-restrained' ),
			'title'   => wp_strip_all_tags( get_the_archive_title() ),
			'lead'    => wp_strip_all_tags( get_the_archive_description() ),
		)
	);
	?>

	<section class="rs-dark-band">
		<div class="rs-container">
			<?php if ( have_posts() ) : ?>
				<div class="rs-grid-3">
					<?php
					$idx = 0;
					while ( have_posts() ) :
						the_post();
						$pid = get_the_ID();
						?>
						<article <?php post_class( 'rs-card' ); ?>>
							<a class="rs-card-thumb" href="<?php the_permalink(); ?>">
								<img src="<?php echo esc_url( m3_royal_card_image_url( $pid, $idx ) ); ?>" alt="<?php the_title_attribute(); ?>" loading="lazy" />
							</a>
							<div class="rs-card-body">
								<h2 class="type-h4"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>
								<p class="rs-card-excerpt"><?php echo esc_html( wp_strip_all_tags( get_the_excerpt() ) ); ?></p>
								<div class="rs-card-foot">
									<time datetime="<?php echo esc_attr( get_the_date( 'c' ) ); ?>"><?php echo esc_html( strtoupper( get_the_date( 'M j, Y' ) ) ); ?></time>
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
				<div class="rs-panel"><h2 class="type-h3"><?php esc_html_e( 'Nothing found here yet.', 'mileym3dia-royal-restrained' ); ?></h2></div>
			<?php endif; ?>
		</div>
	</section>
</main>

<?php
get_footer();
