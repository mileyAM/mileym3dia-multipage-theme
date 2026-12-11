<?php
/**
 * MILEYM3DIA Pro — Single Blog Post & Portfolio Project Template
 * (Single Creator Resources are handled by single-m3_resource.php)
 *
 * @package mileym3dia-pro
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();

$m3_zone = m3_pro_active_zone();
?>

<main id="primary" class="<?php echo esc_attr( $m3_zone ); ?>">
	<?php
	while ( have_posts() ) :
		the_post();
		$m3_post_id   = get_the_ID();
		$m3_post_type = get_post_type( $m3_post_id );
		$m3_is_post   = ( 'post' === $m3_post_type );

		if ( 'm3_portfolio' === $m3_post_type ) {
			$m3_back_url   = m3_pro_page_url( 'portfolio' );
			$m3_back_label = __( '← Back to Portfolio', 'mileym3dia-pro' );
			$m3_terms      = get_the_terms( $m3_post_id, 'project_type' );
			$m3_eyebrow    = ( is_array( $m3_terms ) && ! empty( $m3_terms ) ) ? $m3_terms[0]->name : __( 'Case Study', 'mileym3dia-pro' );
		} else {
			$m3_back_url   = m3_pro_page_url( 'blog' );
			$m3_back_label = __( '← Back to Blog', 'mileym3dia-pro' );
			$m3_cats       = get_the_category( $m3_post_id );
			$m3_eyebrow    = ! empty( $m3_cats ) ? $m3_cats[0]->name : __( 'Studio Journal', 'mileym3dia-pro' );
		}

		$m3_sidebar_pos = $m3_is_post ? m3_pro_blog_sidebar_layout( true ) : 'none';
		$m3_layout_cls  = 'm3-blog-layout';
		if ( 'left' === $m3_sidebar_pos ) {
			$m3_layout_cls .= ' m3-blog-layout--left';
		} elseif ( 'none' === $m3_sidebar_pos ) {
			$m3_layout_cls .= ' m3-blog-layout--none';
		}

		$m3_project_spec = ( 'm3_portfolio' === $m3_post_type ) ? get_post_meta( $m3_post_id, '_m3_project_spec', true ) : '';
		$m3_project_url  = ( 'm3_portfolio' === $m3_post_type ) ? get_post_meta( $m3_post_id, '_m3_project_url', true ) : '';
		?>
		<section class="m3-subpage-hero">
			<div class="m3-container">
				<div style="margin-bottom: 1.2rem;">
					<a class="m3-meta" href="<?php echo esc_url( $m3_back_url ); ?>" style="color: var(--text-secondary);">
						<?php echo esc_html( $m3_back_label ); ?>
					</a>
				</div>
				<span class="m3-eyebrow"><?php echo esc_html( $m3_eyebrow ); ?></span>
				<h1 class="m3-h1" style="max-width: 24ch;"><?php the_title(); ?></h1>
				<div class="m3-meta" style="margin-top: 0.9rem;">
					<?php if ( ! empty( $m3_project_spec ) ) : ?>
						<span><?php echo wp_kses_post( m3_pro_brand_text( $m3_project_spec ) ); ?></span> &bull;
					<?php endif; ?>
					<time datetime="<?php echo esc_attr( get_the_date( 'c' ) ); ?>">
						<?php echo esc_html( get_the_date( 'F j, Y' ) ); ?>
					</time>
				</div>
			</div>
		</section>

		<section class="m3-section">
			<div class="m3-container">
				<div class="<?php echo esc_attr( $m3_layout_cls ); ?>">
					<article <?php post_class( 'm3-blog-main' ); ?>>
						<div class="m3-media-frame" style="max-width: 900px; margin-bottom: 2.25rem;">
							<img
								src="<?php echo esc_url( m3_pro_card_image_url( $m3_post_id, 0 ) ); ?>"
								alt="<?php the_title_attribute(); ?>"
							/>
						</div>

						<div class="m3-prose">
							<?php
							the_content();

							wp_link_pages(
								array(
									'before' => '<div class="m3-meta" style="margin-top: 1.5rem;">' . esc_html__( 'Pages:', 'mileym3dia-pro' ),
									'after'  => '</div>',
								)
							);
							?>
						</div>

						<div style="margin-top: 2.75rem; padding-top: 1.75rem; border-top: 1px solid var(--border-dark); display: flex; flex-wrap: wrap; justify-content: space-between; gap: 1rem;">
							<a class="m3-btn m3-btn-ghost" href="<?php echo esc_url( $m3_back_url ); ?>">
								<?php echo esc_html( $m3_back_label ); ?>
							</a>
							<div style="display: flex; flex-wrap: wrap; gap: 0.65rem;">
								<?php if ( ! empty( $m3_project_url ) ) : ?>
									<a class="m3-btn m3-btn-ghost" href="<?php echo esc_url( $m3_project_url ); ?>" target="_blank" rel="noopener">
										<?php esc_html_e( 'Visit Live Project ↗', 'mileym3dia-pro' ); ?>
									</a>
								<?php endif; ?>
								<a class="m3-btn m3-btn-zone" href="<?php echo esc_url( m3_pro_page_url( 'contact' ) ); ?>">
									<?php esc_html_e( 'Start a Project With Us ›', 'mileym3dia-pro' ); ?>
								</a>
							</div>
						</div>
					</article>

					<?php if ( 'none' !== $m3_sidebar_pos ) : ?>
						<?php get_sidebar(); ?>
					<?php endif; ?>
				</div>
			</div>
		</section>
	<?php endwhile; ?>
</main>

<?php
get_footer();
