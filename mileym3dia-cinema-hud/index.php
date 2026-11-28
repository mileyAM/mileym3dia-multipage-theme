<?php
/**
 * Insights / Blog Archive & Index Fallback
 *
 * Zone 03: Insights (#00DF59 Signal Neon Green ONLY)
 *
 * @package mileym3dia-hud
 */

get_header();
get_template_part(
	'template-parts/subpage-hud-header',
	null,
	array(
		'headline'    => 'IDEAS. BREAKDOWNS.',
		'accent_word' => 'FIELD NOTES.',
		'lead'        => 'Zone 03 dispatches covering indie film production, AI & WordPress workflows, and studio sound design.',
	)
);
?>

<main id="primary" class="m3-zone-section m3-zone-insights">
	<div class="m3-wrap">
		<?php if ( have_posts() ) : ?>
			<div class="m3-grid-3">
				<?php
				while ( have_posts() ) :
					the_post();
					$cats = get_the_category();
					?>
					<article id="post-<?php the_ID(); ?>" <?php post_class( 'm3-card card-green' ); ?>>
						<div>
							<span class="m3-tag m3-tag-green"><?php echo esc_html( ! empty( $cats ) ? $cats[0]->name : 'DISPATCH' ); ?></span>
							<h2 class="m3-h4" style="margin-top: 0.75rem;">
								<a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
							</h2>
							<p style="font-size: 0.88rem; color: var(--m3-sec); margin-top: 0.4rem;">
								<?php echo esc_html( wp_trim_words( get_the_excerpt(), 20 ) ); ?>
							</p>
						</div>
						<div class="m3-card-foot m3-mono">
							<span><?php echo esc_html( get_the_date( 'M j, Y' ) ); ?></span>
							<a href="<?php the_permalink(); ?>" style="color: var(--m3-green);">→</a>
						</div>
					</article>
				<?php endwhile; ?>
			</div>

			<div style="margin-top: 2.25rem;" class="m3-mono">
				<?php the_posts_pagination(); ?>
			</div>
		<?php else : ?>
			<div class="m3-card card-green">
				<p style="color: var(--m3-sec);"><?php esc_html_e( 'No field notes published yet.', 'mileym3dia-hud' ); ?></p>
			</div>
		<?php endif; ?>
	</div>
</main>

<?php
get_footer();
