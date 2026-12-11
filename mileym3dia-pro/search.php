<?php
/**
 * MILEYM3DIA Pro — Search Results Template with Blog Sidebar
 *
 * @package mileym3dia-pro
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();

$m3_sidebar_pos = m3_pro_blog_sidebar_layout( false );
$m3_layout_cls  = 'm3-blog-layout';
if ( 'left' === $m3_sidebar_pos ) {
	$m3_layout_cls .= ' m3-blog-layout--left';
} elseif ( 'none' === $m3_sidebar_pos ) {
	$m3_layout_cls .= ' m3-blog-layout--none';
}
?>

<main id="primary" class="zone-blue">
	<?php
	get_template_part(
		'template-parts/subpage-header',
		null,
		array(
			'eyebrow' => __( 'Search Results', 'mileym3dia-pro' ),
			/* translators: %s: search query */
			'title'   => sprintf( __( 'Results For "%s"', 'mileym3dia-pro' ), get_search_query() ),
		)
	);
	?>

	<section class="m3-section m3-section-blue-bg">
		<div class="m3-container">
			<div class="<?php echo esc_attr( $m3_layout_cls ); ?>">
				<div class="m3-blog-main">
					<?php if ( 'none' === $m3_sidebar_pos ) : ?>
						<div style="max-width: 500px; margin-bottom: 2rem;">
							<?php get_search_form(); ?>
						</div>
					<?php endif; ?>

					<?php if ( have_posts() ) : ?>
						<div class="m3-blog-grid">
							<?php
							$idx = 0;
							while ( have_posts() ) :
								the_post();
								$pid   = get_the_ID();
								$ptype = get_post_type_object( get_post_type( $pid ) );
								$plbl  = ( $ptype && ! empty( $ptype->labels->singular_name ) ) ? $ptype->labels->singular_name : __( 'Entry', 'mileym3dia-pro' );
								?>
								<article <?php post_class( 'm3-card' ); ?>>
									<a class="m3-card-media" href="<?php the_permalink(); ?>">
										<img
											src="<?php echo esc_url( m3_pro_card_image_url( $pid, $idx ) ); ?>"
											alt="<?php the_title_attribute(); ?>"
											loading="lazy"
										/>
										<span class="m3-pill"><?php echo esc_html( $plbl ); ?></span>
									</a>
									<div class="m3-card-body">
										<h2 class="m3-card-heading">
											<a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
										</h2>
										<p class="m3-card-excerpt"><?php echo wp_kses_post( m3_pro_brand_text( wp_strip_all_tags( get_the_excerpt() ) ) ); ?></p>
										<div class="m3-card-foot">
											<span><?php echo esc_html( $plbl ); ?></span>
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
							<div>
								<h2 class="m3-h3" style="margin-bottom: 0.45rem;"><?php esc_html_e( 'No matching results', 'mileym3dia-pro' ); ?></h2>
								<p style="color: var(--text-secondary);">
									<?php esc_html_e( 'Try another keyword, or jump straight to our Portfolio, Resources, or Services.', 'mileym3dia-pro' ); ?>
								</p>
							</div>
							<div style="display: flex; flex-wrap: wrap; gap: 0.75rem;">
								<a class="m3-btn m3-btn-blue" href="<?php echo esc_url( m3_pro_page_url( 'services' ) ); ?>"><?php esc_html_e( 'Services ›', 'mileym3dia-pro' ); ?></a>
								<a class="m3-btn m3-btn-ghost" href="<?php echo esc_url( m3_pro_page_url( 'resources' ) ); ?>"><?php esc_html_e( 'Resources ›', 'mileym3dia-pro' ); ?></a>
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
