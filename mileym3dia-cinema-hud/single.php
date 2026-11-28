<?php
/**
 * Single Dispatch / Project / Resource Reader
 *
 * @package mileym3dia-hud
 */

get_header();
?>

<main id="primary" class="m3-zone-section">
	<div class="m3-wrap">
		<?php
		while ( have_posts() ) :
			the_post();
			?>
			<article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>
				<header style="margin-bottom: 2.25rem; padding-bottom: 1.5rem; border-bottom: 1px solid var(--m3-border);">
					<div class="m3-eyebrow">
						<span class="m3-eyebrow-bar"></span>
						<span><?php echo esc_html( get_the_date( 'M j, Y' ) ); ?></span>
					</div>
					<h1 class="m3-h1" style="max-width: 24ch;"><?php the_title(); ?></h1>
				</header>

				<?php if ( has_post_thumbnail() ) : ?>
					<div style="margin-bottom: 2.25rem; border-radius: var(--radius-md); overflow: hidden; border: 1px solid var(--m3-border);">
						<?php the_post_thumbnail( 'large' ); ?>
					</div>
				<?php endif; ?>

				<div class="m3-prose">
					<?php the_content(); ?>
				</div>
			</article>
		<?php endwhile; ?>
	</div>
</main>

<?php
get_footer();
