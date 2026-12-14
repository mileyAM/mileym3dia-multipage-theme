<?php
/**
 * Single Blog Post (with Blog Sidebar + Previous/Next Post Cards) & Single Portfolio Project Template
 * (Single Services use single-m3_service.php; Single Resources use single-m3_resource.php)
 *
 * @package mileym3dia-hud
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();
?>

<main id="primary">
	<?php
	while ( have_posts() ) :
		the_post();
		$m3_pid     = get_the_ID();
		$m3_ptype   = get_post_type( $m3_pid );
		$m3_is_post = ( 'post' === $m3_ptype );

		if ( 'm3_portfolio' === $m3_ptype ) {
			$m3_back_url = m3_hud_page_url( 'portfolio' );
			$m3_back_lbl = __( '← BACK TO PORTFOLIO', 'mileym3dia-hud' );
			$m3_terms    = get_the_terms( $m3_pid, 'project_type' );
			$m3_eyebrow  = ( is_array( $m3_terms ) && ! empty( $m3_terms ) ) ? $m3_terms[0]->name : __( 'CASE STUDY', 'mileym3dia-hud' );
		} else {
			$m3_back_url = m3_hud_page_url( 'blog' );
			$m3_back_lbl = __( '← BACK TO BLOG', 'mileym3dia-hud' );
			$m3_cats     = get_the_category( $m3_pid );
			$m3_eyebrow  = ! empty( $m3_cats ) ? $m3_cats[0]->name : __( 'BLOG', 'mileym3dia-hud' );
		}

		$m3_sidebar_pos = $m3_is_post ? m3_hud_blog_sidebar_layout( true ) : 'none';
		$m3_layout_cls  = 'm3-blog-layout';
		if ( 'left' === $m3_sidebar_pos ) {
			$m3_layout_cls .= ' m3-blog-layout--left';
		} elseif ( 'none' === $m3_sidebar_pos ) {
			$m3_layout_cls .= ' m3-blog-layout--none';
		}

		$m3_proj_spec = ( 'm3_portfolio' === $m3_ptype ) ? get_post_meta( $m3_pid, '_m3_project_spec', true ) : '';
		$m3_proj_url  = ( 'm3_portfolio' === $m3_ptype ) ? get_post_meta( $m3_pid, '_m3_project_url', true ) : '';
		?>

		<section class="m3-page-hero">
			<div class="m3-wrap">
				<div style="margin-bottom: 1.15rem;">
					<a class="m3-meta-mono" href="<?php echo esc_url( $m3_back_url ); ?>" style="color: var(--m3-text-sec);">
						<?php echo esc_html( $m3_back_lbl ); ?>
					</a>
				</div>
				<span class="m3-eyebrow"><?php echo esc_html( $m3_eyebrow ); ?></span>
				<h1 class="m3-h1" style="max-width: 24ch;"><?php the_title(); ?></h1>
				<div class="m3-meta-mono" style="margin-top: 0.9rem;">
					<?php if ( ! empty( $m3_proj_spec ) ) : ?>
						<span><?php echo wp_kses_post( m3_hud_brand_text( $m3_proj_spec ) ); ?></span> &bull;
					<?php endif; ?>
					<time datetime="<?php echo esc_attr( get_the_date( 'c' ) ); ?>"><?php echo esc_html( get_the_date( 'F j, Y' ) ); ?></time>
				</div>
			</div>
		</section>

		<section class="m3-section-dark">
			<div class="m3-wrap">
				<div class="<?php echo esc_attr( $m3_layout_cls ); ?>">
					<article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>
						<div class="m3-hero-media" style="margin-bottom: 2.25rem; max-width: 880px; width: 100%;">
							<img src="<?php echo esc_url( m3_hud_card_image( $m3_pid, 0 ) ); ?>" alt="<?php the_title_attribute(); ?>" />
						</div>

						<div class="m3-prose">
							<?php
							the_content();

							wp_link_pages(
								array(
									'before' => '<div class="m3-meta-mono" style="margin-top: 1.5rem;">' . esc_html__( 'Pages:', 'mileym3dia-hud' ),
									'after'  => '</div>',
								)
							);
							?>
						</div>

						<?php if ( $m3_is_post ) : ?>
							<?php
							// Previous Post / Next Post Navigation (with wrap-around fallback so both directions are always rich & navigable).
							$m3_prev_post = get_previous_post();
							$m3_next_post = get_next_post();

							if ( ! ( $m3_prev_post instanceof WP_Post ) ) {
								$latest_wrap = get_posts(
									array(
										'post_type'      => 'post',
										'post_status'    => 'publish',
										'posts_per_page' => 1,
										'post__not_in'   => array( $m3_pid ),
										'orderby'        => 'date',
										'order'          => 'DESC',
									)
								);
								if ( ! empty( $latest_wrap ) ) {
									$m3_prev_post = $latest_wrap[0];
								}
							}

							if ( ! ( $m3_next_post instanceof WP_Post ) ) {
								$oldest_wrap = get_posts(
									array(
										'post_type'      => 'post',
										'post_status'    => 'publish',
										'posts_per_page' => 1,
										'post__not_in'   => array( $m3_pid, ( $m3_prev_post instanceof WP_Post ) ? $m3_prev_post->ID : 0 ),
										'orderby'        => 'date',
										'order'          => 'ASC',
									)
								);
								if ( ! empty( $oldest_wrap ) ) {
									$m3_next_post = $oldest_wrap[0];
								}
							}
							?>
							<?php if ( ( $m3_prev_post instanceof WP_Post ) || ( $m3_next_post instanceof WP_Post ) ) : ?>
								<nav class="m3-post-nav" aria-label="<?php esc_attr_e( 'Previous and Next Articles', 'mileym3dia-hud' ); ?>">
									<?php if ( $m3_prev_post instanceof WP_Post ) : ?>
										<a href="<?php echo esc_url( get_permalink( $m3_prev_post->ID ) ); ?>" class="m3-post-nav-card m3-post-nav-card--prev" rel="prev">
											<div class="m3-post-nav-thumb">
												<img src="<?php echo esc_url( m3_hud_card_image( $m3_prev_post->ID, 1 ) ); ?>" alt="<?php echo esc_attr( get_the_title( $m3_prev_post->ID ) ); ?>" loading="lazy" />
											</div>
											<div class="m3-post-nav-body">
												<span class="m3-post-nav-kicker"><?php esc_html_e( '← PREVIOUS POST', 'mileym3dia-hud' ); ?></span>
												<strong class="m3-post-nav-title"><?php echo esc_html( get_the_title( $m3_prev_post->ID ) ); ?></strong>
											</div>
										</a>
									<?php endif; ?>

									<?php if ( $m3_next_post instanceof WP_Post ) : ?>
										<a href="<?php echo esc_url( get_permalink( $m3_next_post->ID ) ); ?>" class="m3-post-nav-card m3-post-nav-card--next" rel="next">
											<div class="m3-post-nav-body">
												<span class="m3-post-nav-kicker"><?php esc_html_e( 'NEXT POST →', 'mileym3dia-hud' ); ?></span>
												<strong class="m3-post-nav-title"><?php echo esc_html( get_the_title( $m3_next_post->ID ) ); ?></strong>
											</div>
											<div class="m3-post-nav-thumb">
												<img src="<?php echo esc_url( m3_hud_card_image( $m3_next_post->ID, 2 ) ); ?>" alt="<?php echo esc_attr( get_the_title( $m3_next_post->ID ) ); ?>" loading="lazy" />
											</div>
										</a>
									<?php endif; ?>
								</nav>
							<?php endif; ?>
						<?php else : ?>
							<div style="margin-top: 2.75rem; padding-top: 1.75rem; border-top: 1px solid var(--m3-border); display: flex; flex-wrap: wrap; justify-content: space-between; gap: 1rem;">
								<a class="m3-btn m3-btn-outline" href="<?php echo esc_url( $m3_back_url ); ?>">
									<?php echo esc_html( $m3_back_lbl ); ?>
								</a>
								<div style="display: flex; flex-wrap: wrap; gap: 0.65rem;">
									<?php if ( ! empty( $m3_proj_url ) ) : ?>
										<a class="m3-btn m3-btn-outline" href="<?php echo esc_url( $m3_proj_url ); ?>" target="_blank" rel="noopener">
											<?php esc_html_e( 'VISIT LIVE PROJECT ↗', 'mileym3dia-hud' ); ?>
										</a>
									<?php endif; ?>
									<a class="m3-btn m3-btn-primary" href="<?php echo esc_url( m3_hud_page_url( 'contact' ) ); ?>">
										<?php esc_html_e( 'START A PROJECT ›', 'mileym3dia-hud' ); ?>
									</a>
								</div>
							</div>
						<?php endif; ?>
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
