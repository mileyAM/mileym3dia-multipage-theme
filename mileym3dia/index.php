<?php
/**
 * Main Blog / Insights Archive & Fallback Index Template
 *
 * @package mileym3dia
 */

get_header();
get_template_part( 'template-parts/m3-banner' );
get_template_part( 'template-parts/sprocket-divider', null, array( 'label' => '[ EDITORIAL DISPATCHES ] • IDEAS • TOOLS • INSIGHTS' ) );
?>

<main id="primary" class="m3-section" style="border-bottom: none;">
	<div class="m3-container">
		<div class="section-head">
			<div>
				<span class="eyebrow">FIELD NOTES &amp; GUIDES</span>
				<h2 class="type-h2">LATEST ARTICLES.</h2>
			</div>
		</div>

		<?php if ( have_posts() ) : ?>
			<div class="grid-3">
				<?php
				while ( have_posts() ) :
					the_post();
					$cats = get_the_category();
					?>
					<article id="post-<?php the_ID(); ?>" <?php post_class( 'm3-card' ); ?>>
						<div>
							<?php if ( ! empty( $cats ) ) : ?>
								<span class="m3-pill"><?php echo esc_html( $cats[0]->name ); ?></span>
							<?php endif; ?>
							<h3 class="type-h4" style="margin-top: 0.85rem;">
								<a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
							</h3>
							<p style="font-size: 0.9rem; color: var(--text-secondary); margin-top: 0.45rem;">
								<?php echo esc_html( wp_trim_words( get_the_excerpt(), 22 ) ); ?>
							</p>
						</div>
						<div class="m3-card-footer mono-tag">
							<span><?php echo esc_html( get_the_date( 'M j, Y' ) ); ?></span>
							<a href="<?php the_permalink(); ?>" style="color: var(--page-accent);">READ MORE →</a>
						</div>
					</article>
				<?php endwhile; ?>
			</div>

			<div style="margin-top: 2.5rem;" class="mono-tag">
				<?php the_posts_pagination(); ?>
			</div>
		<?php else : ?>
			<div class="m3-card">
				<p style="color: var(--text-secondary);"><?php esc_html_e( 'No posts published yet — publish your first dispatch in WordPress Admin → Posts!', 'mileym3dia' ); ?></p>
			</div>
		<?php endif; ?>
	</div>
</main>

<?php
get_footer();
