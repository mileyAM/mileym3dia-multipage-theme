<?php
/**
 * Template Name: Full-Bleed Hero Page
 *
 * Reusable full-bleed hero template for any WordPress page.
 *
 * @package mileym3dia-royal-restrained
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
		$m3_backdrop = has_post_thumbnail( $m3_pid ) ? get_the_post_thumbnail_url( $m3_pid, 'full' ) : m3_royal_hero_image_url();
		?>
		<section class="rs-hero-fullbleed" style="min-height: clamp(440px, 62vh, 620px);">
			<div class="rs-hero-fullbleed-media">
				<img src="<?php echo esc_url( $m3_backdrop ); ?>" alt="<?php the_title_attribute(); ?>" fetchpriority="high" />
			</div>
			<div class="rs-hero-fullbleed-body">
				<div class="rs-container">
					<div class="rs-hero-fullbleed-copy">
						<span class="eyebrow" style="color: #A6B3CC;"><?php bloginfo( 'name' ); ?></span>
						<h1 class="type-h1" style="color: #FFFFFF; margin-bottom: 1rem;"><?php the_title(); ?></h1>
						<?php if ( has_excerpt() ) : ?>
							<p style="color: #A6B3CC; font-size: 1.05rem;"><?php echo esc_html( wp_strip_all_tags( get_the_excerpt() ) ); ?></p>
						<?php endif; ?>
					</div>
				</div>
			</div>
		</section>

		<section class="rs-dark-band">
			<div class="rs-container">
				<div class="rs-prose"><?php the_content(); ?></div>
			</div>
		</section>
	<?php endwhile; ?>
</main>

<?php
get_footer();
