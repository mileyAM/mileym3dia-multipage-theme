<?php
/**
 * MILEYM3DIA Pro — Archive & Taxonomy Template (Includes Blog Sidebar on Post Archives)
 *
 * @package mileym3dia-pro
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();

$m3_is_cpt_tax  = is_tax( array( 'project_type', 'resource_type' ) );
$m3_sidebar_pos = $m3_is_cpt_tax ? 'none' : m3_pro_blog_sidebar_layout( false );
$m3_layout_cls  = 'm3-blog-layout';
if ( 'left' === $m3_sidebar_pos ) {
	$m3_layout_cls .= ' m3-blog-layout--left';
} elseif ( 'none' === $m3_sidebar_pos ) {
	$m3_layout_cls .= ' m3-blog-layout--none';
}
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
			<div class="<?php echo esc_attr( $m3_layout_cls ); ?>">
				<div class="m3-blog-main">
					<?php if ( have_posts() ) : ?>
						<div class="<?php echo 'none' === $m3_sidebar_pos ? 'm3-grid-3' : 'm3-blog-grid'; ?>">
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
										<p class="m3-card-excerpt"><?php echo wp_kses_post( m3_pro_brand_text( wp_strip_all_tags( get_the_excerpt() ) ) ); ?></p>
										<div class="m3-card-foot">
											<time datetime="<?php echo esc_attr( get_the_date( 'c' ) ); ?>">
												<?php echo esc_html( get_the_date( 'M j, Y' ) ); ?>
											</time>
											<a class="m3-card-action" href="<?php the_permalink(); ?>">
												<?php esc_html_e( 'Open →', 'mileym3dia-pro' ); ?>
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

				<?php if ( 'none' !== $m3_sidebar_pos ) : ?>
					<?php get_sidebar(); ?>
				<?php endif; ?>
			</div>
		</div>
	</section>
</main>

<?php
get_footer();
