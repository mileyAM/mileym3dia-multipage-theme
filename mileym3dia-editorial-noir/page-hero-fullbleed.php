<?php
/**
 * Template Name: Custom Page — Full-Bleed Hero
 *
 * Reusable full-bleed hero page template for any WordPress page (uses Featured Image
 * as the full-bleed 100vw cinema backdrop, falling back to the studio hero backdrop).
 *
 * @package mileym3dia-editorial-noir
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
		$m3_pid      = get_the_ID();
		$m3_backdrop = has_post_thumbnail( $m3_pid ) ? get_the_post_thumbnail_url( $m3_pid, 'full' ) : m3_noir_hero_image_url();
		?>
		<section class="en-hero-fullbleed" style="min-height: clamp(460px, 64vh, 640px);">
			<div class="en-hero-fullbleed-media">
				<img src="<?php echo esc_url( $m3_backdrop ); ?>" alt="<?php the_title_attribute(); ?>" fetchpriority="high" />
			</div>
			<div class="en-hero-fullbleed-body">
				<div class="en-container">
					<div class="en-hero-fullbleed-copy">
						<span class="meta-label" style="color: var(--color-primary); font-weight: 700; display: block; margin-bottom: 0.8rem;">
							<?php bloginfo( 'name' ); ?>
						</span>
						<h1 class="type-h1" style="color: #F3EFE6; margin-bottom: 1rem;"><?php the_title(); ?></h1>
						<?php if ( has_excerpt() ) : ?>
							<p class="type-lead"><?php echo esc_html( wp_strip_all_tags( get_the_excerpt() ) ); ?></p>
						<?php endif; ?>
					</div>
				</div>
			</div>
		</section>

		<section class="en-section">
			<div class="en-container">
				<div class="en-prose">
					<?php the_content(); ?>
				</div>
			</div>
		</section>
	<?php endwhile; ?>
</main>

<?php
get_footer();
