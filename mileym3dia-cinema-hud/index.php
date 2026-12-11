<?php
/**
 * Blog Archive & Fallback Index Template with Dedicated Blog Sidebar
 *
 * Distinct Architecture: Horizontal Editorial Story Cards beside the Sticky Blog Sidebar
 * (switchable to 2-Column Stacked Magazine Cards in Customizer).
 *
 * @package mileym3dia-hud
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();

$m3_sidebar_pos = m3_hud_blog_sidebar_layout( false );
$m3_card_layout = get_theme_mod( 'm3_blog_card_layout', 'editorial-list' );

$m3_layout_cls = 'm3-blog-layout';
if ( 'left' === $m3_sidebar_pos ) {
	$m3_layout_cls .= ' m3-blog-layout--left';
} elseif ( 'none' === $m3_sidebar_pos ) {
	$m3_layout_cls .= ' m3-blog-layout--none';
}

get_template_part(
	'template-parts/subpage-hud-header',
	null,
	array(
		'eyebrow'     => 'BLOG',
		'headline'    => get_theme_mod( 'm3_blog_headline', 'IDEAS. TOOLS.' ),
		'accent_word' => get_theme_mod( 'm3_blog_accent', 'INSIGHTS.' ),
		'lead'        => get_theme_mod( 'm3_blog_lead', 'Practical guides, studio workflows, and straightforward advice for creators and independent artists.' ),
	)
);
?>

<main id="primary" class="m3-section-dark">
	<div class="m3-wrap">
		<div class="<?php echo esc_attr( $m3_layout_cls ); ?>">
			<div>
				<?php if ( 'none' === $m3_sidebar_pos ) : ?>
					<div style="max-width: 460px; margin-bottom: 2rem;">
						<?php get_search_form(); ?>
					</div>
				<?php endif; ?>

				<?php if ( have_posts() ) : ?>
					<?php if ( 'two-col-grid' === $m3_card_layout ) : ?>
						<div class="m3-blog-grid-2">
							<?php
							$idx = 0;
							while ( have_posts() ) :
								the_post();
								$pid  = get_the_ID();
								$cats = get_the_category( $pid );
								?>
								<article id="post-<?php the_ID(); ?>" <?php post_class( 'm3-card' ); ?>>
									<a href="<?php the_permalink(); ?>" class="m3-card-media">
										<img src="<?php echo esc_url( m3_hud_card_image( $pid, $idx ) ); ?>" alt="<?php the_title_attribute(); ?>" loading="lazy" />
										<span class="m3-badge"><?php echo esc_html( ! empty( $cats ) ? $cats[0]->name : 'STUDIO' ); ?></span>
									</a>
									<div class="m3-card-body">
										<h2 class="m3-card-title"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>
										<p class="m3-card-excerpt"><?php echo wp_kses_post( m3_hud_brand_text( wp_trim_words( wp_strip_all_tags( get_the_excerpt() ), 22 ) ) ); ?></p>
										<div class="m3-card-foot">
											<span><?php echo esc_html( get_the_date( 'M j, Y' ) ); ?></span>
											<a href="<?php the_permalink(); ?>" class="m3-card-link"><?php esc_html_e( 'READ →', 'mileym3dia-hud' ); ?></a>
										</div>
									</div>
								</article>
								<?php
								$idx++;
							endwhile;
							?>
						</div>
					<?php else : ?>
						<!-- DEFAULT DISTINCT ARCHITECTURE: Horizontal Editorial Story Cards -->
						<div class="m3-blog-stories">
							<?php
							$idx = 0;
							while ( have_posts() ) :
								the_post();
								$pid  = get_the_ID();
								$cats = get_the_category( $pid );
								$cat  = ! empty( $cats ) ? $cats[0]->name : 'STUDIO';
								?>
								<article id="post-<?php the_ID(); ?>" <?php post_class( 'm3-blog-story' ); ?>>
									<a href="<?php the_permalink(); ?>" class="m3-blog-story-media">
										<img src="<?php echo esc_url( m3_hud_card_image( $pid, $idx ) ); ?>" alt="<?php the_title_attribute(); ?>" loading="lazy" />
									</a>
									<div class="m3-blog-story-body">
										<div>
											<div style="display: flex; flex-wrap: wrap; align-items: center; gap: 0.65rem; margin-bottom: 0.55rem;">
												<span class="m3-badge"><span class="m3-badge-dot"></span> <?php echo esc_html( $cat ); ?></span>
												<time class="m3-meta-mono" datetime="<?php echo esc_attr( get_the_date( 'c' ) ); ?>">
													<?php echo esc_html( get_the_date( 'M j, Y' ) ); ?>
												</time>
											</div>
											<h2 class="m3-card-title" style="font-size: 1.2rem;">
												<a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
											</h2>
											<p class="m3-card-excerpt" style="margin-top: 0.45rem;">
												<?php echo wp_kses_post( m3_hud_brand_text( wp_trim_words( wp_strip_all_tags( get_the_excerpt() ), 26 ) ) ); ?>
											</p>
										</div>

										<div style="display: flex; justify-content: space-between; align-items: center; padding-top: 0.85rem; border-top: 1px solid var(--m3-border);">
											<span class="m3-meta-mono"><?php echo wp_kses_post( m3_hud_brand_text( 'MILEYM3DIA JOURNAL' ) ); ?></span>
											<a href="<?php the_permalink(); ?>" class="m3-card-link" style="font-size: 0.78rem; text-transform: uppercase; letter-spacing: 0.08em;">
												<?php esc_html_e( 'READ ARTICLE →', 'mileym3dia-hud' ); ?>
											</a>
										</div>
									</div>
								</article>
								<?php
								$idx++;
							endwhile;
							?>
						</div>
					<?php endif; ?>

					<?php
					the_posts_pagination(
						array(
							'mid_size'  => 1,
							'prev_text' => __( '← Prev', 'mileym3dia-hud' ),
							'next_text' => __( 'Next →', 'mileym3dia-hud' ),
						)
					);
					?>
				<?php else : ?>
					<div class="m3-feature-box">
						<p style="color: var(--m3-text-sec);"><?php esc_html_e( 'No articles published yet.', 'mileym3dia-hud' ); ?></p>
					</div>
				<?php endif; ?>
			</div>

			<?php if ( 'none' !== $m3_sidebar_pos ) : ?>
				<?php get_sidebar(); ?>
			<?php endif; ?>
		</div>
	</div>
</main>

<?php
get_footer();
