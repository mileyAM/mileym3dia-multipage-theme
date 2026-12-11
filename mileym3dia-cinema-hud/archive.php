<?php
/**
 * Archive & Category Template with Blog Sidebar
 *
 * @package mileym3dia-hud
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();

$m3_is_cpt_tax  = is_tax( array( 'project_type', 'resource_type' ) );
$m3_sidebar_pos = $m3_is_cpt_tax ? 'none' : m3_hud_blog_sidebar_layout( false );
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
		'eyebrow'     => 'ARCHIVE',
		'headline'    => wp_strip_all_tags( get_the_archive_title() ),
		'accent_word' => '',
		'lead'        => wp_strip_all_tags( get_the_archive_description() ),
	)
);
?>

<main id="primary" class="m3-section-dark">
	<div class="m3-wrap">
		<div class="<?php echo esc_attr( $m3_layout_cls ); ?>">
			<div>
				<?php if ( have_posts() ) : ?>
					<div class="<?php echo 'none' === $m3_sidebar_pos ? 'm3-grid-3' : 'm3-blog-stories'; ?>">
						<?php
						$idx = 0;
						while ( have_posts() ) :
							the_post();
							$pid = get_the_ID();
							if ( 'none' === $m3_sidebar_pos ) :
								?>
								<article <?php post_class( 'm3-card' ); ?>>
									<a href="<?php the_permalink(); ?>" class="m3-card-media">
										<img src="<?php echo esc_url( m3_hud_card_image( $pid, $idx ) ); ?>" alt="<?php the_title_attribute(); ?>" loading="lazy" />
									</a>
									<div class="m3-card-body">
										<h2 class="m3-card-title"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>
										<p class="m3-card-excerpt"><?php echo wp_kses_post( m3_hud_brand_text( wp_strip_all_tags( get_the_excerpt() ) ) ); ?></p>
										<div class="m3-card-foot">
											<span><?php echo esc_html( get_the_date( 'M j, Y' ) ); ?></span>
											<a href="<?php the_permalink(); ?>" class="m3-card-link"><?php esc_html_e( 'OPEN →', 'mileym3dia-hud' ); ?></a>
										</div>
									</div>
								</article>
							<?php else : ?>
								<article <?php post_class( 'm3-blog-story' ); ?>>
									<a href="<?php the_permalink(); ?>" class="m3-blog-story-media">
										<img src="<?php echo esc_url( m3_hud_card_image( $pid, $idx ) ); ?>" alt="<?php the_title_attribute(); ?>" loading="lazy" />
									</a>
									<div class="m3-blog-story-body">
										<div>
											<time class="m3-meta-mono" datetime="<?php echo esc_attr( get_the_date( 'c' ) ); ?>"><?php echo esc_html( get_the_date( 'M j, Y' ) ); ?></time>
											<h2 class="m3-card-title" style="font-size: 1.18rem; margin-top: 0.35rem;">
												<a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
											</h2>
											<p class="m3-card-excerpt"><?php echo wp_kses_post( m3_hud_brand_text( wp_strip_all_tags( get_the_excerpt() ) ) ); ?></p>
										</div>
										<div style="display: flex; justify-content: flex-end; padding-top: 0.75rem; border-top: 1px solid var(--m3-border);">
											<a href="<?php the_permalink(); ?>" class="m3-card-link" style="font-size: 0.78rem; text-transform: uppercase;"><?php esc_html_e( 'READ ARTICLE →', 'mileym3dia-hud' ); ?></a>
										</div>
									</div>
								</article>
								<?php
							endif;
							$idx++;
						endwhile;
						?>
					</div>
					<?php the_posts_pagination(); ?>
				<?php else : ?>
					<div class="m3-feature-box">
						<p style="color: var(--m3-text-sec);"><?php esc_html_e( 'Nothing found in this archive yet.', 'mileym3dia-hud' ); ?></p>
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
