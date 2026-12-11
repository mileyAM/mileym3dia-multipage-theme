<?php
/**
 * Search Results Template with Blog Sidebar
 *
 * @package mileym3dia-hud
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();

$m3_sidebar_pos = m3_hud_blog_sidebar_layout( false );
$m3_layout_cls  = 'm3-blog-layout';
if ( 'left' === $m3_sidebar_pos ) {
	$m3_layout_cls .= ' m3-blog-layout--left';
} elseif ( 'none' === $m3_sidebar_pos ) {
	$m3_layout_cls .= ' m3-blog-layout--none';
}

get_template_part(
	'template-parts/subpage-hud-header',
	null,
	array(
		'eyebrow'     => 'SEARCH RESULTS',
		'headline'    => sprintf( 'RESULTS FOR "%s"', get_search_query() ),
		'accent_word' => '',
	)
);
?>

<main id="primary" class="m3-section-dark">
	<div class="m3-wrap">
		<div class="<?php echo esc_attr( $m3_layout_cls ); ?>">
			<div>
				<?php if ( have_posts() ) : ?>
					<div class="m3-blog-stories">
						<?php
						$idx = 0;
						while ( have_posts() ) :
							the_post();
							$pid   = get_the_ID();
							$ptype = get_post_type_object( get_post_type( $pid ) );
							$plbl  = ( $ptype && ! empty( $ptype->labels->singular_name ) ) ? $ptype->labels->singular_name : 'Entry';
							?>
							<article <?php post_class( 'm3-blog-story' ); ?>>
								<a href="<?php the_permalink(); ?>" class="m3-blog-story-media">
									<img src="<?php echo esc_url( m3_hud_card_image( $pid, $idx ) ); ?>" alt="<?php the_title_attribute(); ?>" loading="lazy" />
								</a>
								<div class="m3-blog-story-body">
									<div>
										<span class="m3-badge" style="margin-bottom: 0.45rem;"><?php echo esc_html( $plbl ); ?></span>
										<h2 class="m3-card-title" style="font-size: 1.18rem;"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>
										<p class="m3-card-excerpt"><?php echo wp_kses_post( m3_hud_brand_text( wp_strip_all_tags( get_the_excerpt() ) ) ); ?></p>
									</div>
									<div style="display: flex; justify-content: flex-end; padding-top: 0.75rem; border-top: 1px solid var(--m3-border);">
										<a href="<?php the_permalink(); ?>" class="m3-card-link" style="font-size: 0.78rem; text-transform: uppercase;"><?php esc_html_e( 'OPEN →', 'mileym3dia-hud' ); ?></a>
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
					<div class="m3-feature-box">
						<div>
							<h2 class="m3-h3" style="margin-bottom: 0.45rem;"><?php esc_html_e( 'NO MATCHING RESULTS', 'mileym3dia-hud' ); ?></h2>
							<p style="color: var(--m3-text-sec);"><?php esc_html_e( 'Try another keyword, or browse our Resources, Portfolio, or Services.', 'mileym3dia-hud' ); ?></p>
						</div>
						<div style="display: flex; flex-wrap: wrap; gap: 0.75rem;">
							<a class="m3-btn m3-btn-primary m3-btn-sm" href="<?php echo esc_url( m3_hud_page_url( 'resources' ) ); ?>"><?php esc_html_e( 'RESOURCES ›', 'mileym3dia-hud' ); ?></a>
							<a class="m3-btn m3-btn-outline m3-btn-sm" href="<?php echo esc_url( m3_hud_page_url( 'services' ) ); ?>"><?php esc_html_e( 'SERVICES ›', 'mileym3dia-hud' ); ?></a>
						</div>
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
