<?php
/**
 * Blog Archive & Fallback Index Template
 *
 * @package mileym3dia-hud
 */

get_header();
get_template_part(
	'template-parts/subpage-hud-header',
	null,
	array(
		'eyebrow'     => 'BLOG',
		'headline'    => 'IDEAS. TOOLS.',
		'accent_word' => 'INSIGHTS.',
		'lead'        => 'Practical guides, studio workflows, and real talk for creators and independent artists.',
	)
);
?>

<main id="primary" class="m3-section-dark">
	<div class="m3-wrap">
		<?php if ( have_posts() ) : ?>
			<div class="m3-grid-3">
				<?php
				$fallbacks = array( 'cinema', 'web', 'music' );
				$idx       = 0;
				while ( have_posts() ) :
					the_post();
					$cats    = get_the_category();
					$img_key = get_post_meta( get_the_ID(), '_m3_card_img_key', true );
					if ( ! $img_key ) {
						$img_key = $fallbacks[ $idx % 3 ];
					}
					$idx++;
					?>
					<article id="post-<?php the_ID(); ?>" <?php post_class( 'm3-card' ); ?>>
						<a href="<?php the_permalink(); ?>" class="m3-card-media">
							<?php if ( has_post_thumbnail() ) : ?>
								<?php the_post_thumbnail( 'medium_large' ); ?>
							<?php else : ?>
								<img src="<?php echo esc_url( m3_hud_card_image( $img_key ) ); ?>" alt="<?php the_title_attribute(); ?>" />
							<?php endif; ?>
							<span class="m3-badge"><?php echo esc_html( ! empty( $cats ) ? $cats[0]->name : 'STUDIO' ); ?></span>
						</a>
						<div class="m3-card-body">
							<h2 class="m3-card-title">
								<a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
							</h2>
							<p class="m3-card-excerpt"><?php echo esc_html( wp_trim_words( get_the_excerpt(), 22 ) ); ?></p>
							<div class="m3-card-foot">
								<span><?php echo esc_html( get_the_date( 'M j, Y' ) ); ?></span>
								<a href="<?php the_permalink(); ?>" class="m3-card-link">READ →</a>
							</div>
						</div>
					</article>
				<?php endwhile; ?>
			</div>

			<div style="margin-top: 2.5rem;">
				<?php the_posts_pagination(); ?>
			</div>
		<?php else : ?>
			<div class="m3-feature-box">
				<p style="color: var(--m3-text-sec);">No articles published yet.</p>
			</div>
		<?php endif; ?>
	</div>
</main>

<?php
get_footer();
